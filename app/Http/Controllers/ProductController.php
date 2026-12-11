<?php

namespace App\Http\Controllers;

use App\Models\AffiliateLink;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        $products = Product::with(['affiliateLinks', 'contentGenerations' => function ($query) {
            $query->latest();
        }])->latest()->get();

        return view('products.index', compact('products'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'sku' => ['nullable', 'string', 'max:100', 'unique:products,sku'],
            'name' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:120'],
            'estimated_price' => ['nullable', 'numeric', 'min:0'],
            'key_selling_points' => ['nullable', 'string'],
            'raw_description' => ['nullable', 'string'],
            'media_files.*' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,mp4,mov', 'max:51200'],
            'links' => ['nullable', 'array'],
            'links.*.url' => ['nullable', 'url', 'max:2048'],
            'links.*.commission_rate' => ['nullable', 'numeric', 'min:0', 'max:100'],
        ]);

        DB::transaction(function () use ($request, $validated) {
            $mediaPaths = [];

            if ($request->hasFile('media_files')) {
                foreach ($request->file('media_files') as $file) {
                    $mediaPaths[] = $file->store('raw-media', 'public');
                }
            }

            $product = Product::create([
                'sku' => $validated['sku'] ?? null,
                'name' => $validated['name'],
                'category' => $validated['category'] ?? null,
                'estimated_price' => $validated['estimated_price'] ?? null,
                'key_selling_points' => $validated['key_selling_points'] ?? null,
                'raw_description' => $validated['raw_description'] ?? null,
                'media_assets' => $mediaPaths,
                'status' => 'ready',
            ]);

            $platforms = ['tiktok', 'shopee', 'tokopedia', 'facebook'];
            $linksInput = $validated['links'] ?? [];

            foreach ($platforms as $platform) {
                $url = trim((string) data_get($linksInput, "{$platform}.url", ''));
                if ($url !== '') {
                    AffiliateLink::create([
                        'product_id' => $product->id,
                        'platform' => $platform,
                        'url' => $url,
                        'commission_rate' => data_get($linksInput, "{$platform}.commission_rate"),
                        'is_active' => true,
                    ]);
                }
            }
        });

        return redirect()->route('products.index')->with('status', 'Produk dan link affiliate berhasil disimpan.');
    }
}