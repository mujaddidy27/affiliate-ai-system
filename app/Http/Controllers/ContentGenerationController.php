<?php

namespace App\Http\Controllers;

use App\Jobs\GenerateProductContentJob;
use App\Models\ContentGeneration;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class ContentGenerationController extends Controller
{
    public function store(Product $product): RedirectResponse
    {
        $generation = ContentGeneration::create([
            'product_id' => $product->id,
            'status' => 'pending',
        ]);

        GenerateProductContentJob::dispatch($generation->id);

        return back()->with('status', 'Antrean pembuatan skrip AI untuk "' . $product->name . '" berhasil dijalankan.');
    }

    public function show(ContentGeneration $contentGeneration): JsonResponse
    {
        return response()->json([
            'id' => $contentGeneration->id,
            'product_id' => $contentGeneration->product_id,
            'status' => $contentGeneration->status,
            'hook_text' => $contentGeneration->hook_text,
            'voiceover_script' => $contentGeneration->voiceover_script,
            'caption_tiktok' => $contentGeneration->caption_tiktok,
            'caption_shopee' => $contentGeneration->caption_shopee,
            'caption_tokopedia' => $contentGeneration->caption_tokopedia,
            'caption_facebook' => $contentGeneration->caption_facebook,
            'error_log' => $contentGeneration->error_log,
        ]);
    }
}