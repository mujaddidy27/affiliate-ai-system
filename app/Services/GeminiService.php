<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class GeminiService
{
    private string $apiKey;
    private string $model;

    public function __construct()
    {
        $this->apiKey = (string) config('services.gemini.api_key');
        $this->model = (string) config('services.gemini.model', 'gemini-2.5-flash');

        if ($this->apiKey === '') {
            throw new RuntimeException('GEMINI_API_KEY belum dikonfigurasi.');
        }
    }

    /**
     * Menghasilkan hook, naskah voiceover, dan 4 caption platform dari data produk.
     *
     * @return array<string, mixed>
     */
    public function generateContentForProduct(Product $product): array
    {
        $endpoint = sprintf(
            'https://generativelanguage.googleapis.com/v1beta/models/%s:generateContent',
            $this->model
        );

        $prompt = $this->buildPrompt($product);

        $response = Http::timeout(60)
            ->withHeaders([
                'x-goog-api-key' => $this->apiKey,
                'Content-Type' => 'application/json',
            ])
            ->post($endpoint, [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt],
                        ],
                    ],
                ],
                'generationConfig' => [
                    'temperature' => 0.7,
                    'responseMimeType' => 'application/json',
                    'responseSchema' => [
                        'type' => 'OBJECT',
                        'properties' => [
                            'hook_text' => ['type' => 'STRING'],
                            'voiceover_script' => ['type' => 'STRING'],
                            'caption_tiktok' => ['type' => 'STRING'],
                            'caption_shopee' => ['type' => 'STRING'],
                            'caption_tokopedia' => ['type' => 'STRING'],
                            'caption_facebook' => ['type' => 'STRING'],
                        ],
                        'required' => [
                            'hook_text',
                            'voiceover_script',
                            'caption_tiktok',
                            'caption_shopee',
                            'caption_tokopedia',
                            'caption_facebook',
                        ],
                    ],
                ],
            ]);

        if ($response->failed()) {
            throw new RuntimeException('Gagal memanggil Gemini API: ' . $response->body());
        }

        $rawText = data_get($response->json(), 'candidates.0.content.parts.0.text');

        if (! is_string($rawText) || $rawText === '') {
            throw new RuntimeException('Respons Gemini API kosong atau tidak valid.');
        }

        $decoded = json_decode($rawText, true);

        if (! is_array($decoded)) {
            throw new RuntimeException('Gagal mengurai JSON dari respons Gemini API.');
        }

        return $decoded;
    }

    private function buildPrompt(Product $product): string
    {
        $priceFormatted = $product->estimated_price
            ? 'Rp ' . number_format((float) $product->estimated_price, 0, ',', '.')
            : 'Tidak disebutkan';

        return <<<PROMPT
Anda adalah copywriter affiliate marketing profesional untuk pasar Indonesia.
Buat materi promosi video pendek vertikal (durasi baca 20-35 detik) berdasarkan data produk berikut:

- Nama Produk: {$product->name}
- Kategori: {$product->category}
- Harga Perkiraan: {$priceFormatted}
- Keunggulan Utama: {$product->key_selling_points}
- Deskripsi Mentah: {$product->raw_description}

Aturan output:
1. hook_text: Kalimat pembuka singkat dan tajam (maksimal 12 kata) untuk 3 detik pertama agar penonton tidak scroll.
2. voiceover_script: Naskah narasi natural berbahasa Indonesia (tanpa arahan kamera/stage direction), mengalir dari masalah -> solusi produk -> ajakan cek keranjang/link.
3. caption_tiktok: Gaya santai, ringkas, memicu diskusi/komentar, sertakan 3-5 hashtag relevan.
4. caption_shopee: Fokus pada manfaat praktis, promo/keunggulan produk, dan ajakan cek keranjang oranye.
5. caption_tokopedia: Informatif, jelas, menonjolkan fungsi dan nilai produk.
6. caption_facebook: Sedikit lebih bercerita (storytelling singkat) agar relevan untuk Facebook Reels & penonton umum.
PROMPT;
    }
}