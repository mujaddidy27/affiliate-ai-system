<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Affiliate AI System — Command Center</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-950 text-slate-100 antialiased">
<div class="min-h-screen flex flex-col md:flex-row">
    {{-- Sidebar Navigasi --}}
    <aside class="w-full md:w-64 bg-slate-900 border-b md:border-b-0 md:border-r border-slate-800 p-5 flex flex-col justify-between">
        <div>
            <div class="mb-8">
                <span class="text-xs uppercase tracking-widest text-emerald-400 font-semibold">Internal Ops</span>
                <h1 class="text-xl font-bold text-white mt-1">Affiliate AI</h1>
                <p class="text-xs text-slate-400 mt-1">TikTok · Shopee · Tokopedia · FB</p>
            </div>

            <nav class="space-y-1.5 text-sm">
                <a href="{{ route('products.index') }}" class="flex items-center justify-between px-3 py-2.5 rounded-lg bg-emerald-500/15 text-emerald-300 font-medium border border-emerald-500/30">
                    <span>Katalog &amp; AI Generator</span>
                    <span class="text-xs bg-emerald-500/20 px-2 py-0.5 rounded">{{ $products->count() }}</span>
                </a>
                <div class="px-3 py-2 rounded-lg text-slate-500 cursor-not-allowed flex items-center justify-between">
                    <span>Media Render (Tahap Berikutnya)</span>
                    <span class="text-[11px] bg-slate-800 px-1.5 py-0.5 rounded">Soon</span>
                </div>
                <div class="px-3 py-2 rounded-lg text-slate-500 cursor-not-allowed flex items-center justify-between">
                    <span>Akun &amp; Publikasi</span>
                    <span class="text-[11px] bg-slate-800 px-1.5 py-0.5 rounded">Soon</span>
                </div>
            </nav>
        </div>

        <div class="mt-8 pt-4 border-t border-slate-800 text-xs text-slate-400 space-y-1">
            <div>Queue Driver: <span class="text-slate-200 font-mono">database</span></div>
            <div>AI Engine: <span class="text-slate-200 font-mono">Gemini API</span></div>
        </div>
    </aside>

    {{-- Konten Utama --}}
    <main class="flex-1 p-5 md:p-8 space-y-8 max-w-6xl">
        <header class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="text-2xl font-bold text-white">Manajemen Produk &amp; Generator Skrip AI</h2>
                <p class="text-sm text-slate-400">Input data produk, tautan 4 platform, lalu jalankan antrean pembuatan naskah &amp; caption.</p>
            </div>
        </header>

        {{-- Notifikasi Sukses / Error --}}
        @if (session('status'))
            <div class="rounded-xl bg-emerald-500/15 border border-emerald-500/40 px-4 py-3 text-sm text-emerald-200">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="rounded-xl bg-rose-500/15 border border-rose-500/40 px-4 py-3 text-sm text-rose-200">
                <p class="font-semibold mb-1">Periksa kembali input Anda:</p>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Form Tambah Produk + 4 Link Affiliate --}}
        <section class="rounded-2xl bg-slate-900/80 border border-slate-800 p-6">
            <h3 class="text-base font-semibold text-white mb-4">Tambah Produk Baru</h3>

            <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">SKU (Opsional)</label>
                        <input type="text" name="sku" value="{{ old('sku') }}" placeholder="PRD-001"
                               class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-sm text-white focus:border-emerald-400 focus:outline-none">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-xs text-slate-400 mb-1">Nama Produk *</label>
                        <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Vacuum Cleaner Cordless Mini"
                               class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-sm text-white focus:border-emerald-400 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">Kategori</label>
                        <input type="text" name="category" value="{{ old('category') }}" placeholder="Rumah Tangga"
                               class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-sm text-white focus:border-emerald-400 focus:outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">Perkiraan Harga (Rp)</label>
                        <input type="number" step="0.01" name="estimated_price" value="{{ old('estimated_price') }}" placeholder="149000"
                               class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-sm text-white focus:border-emerald-400 focus:outline-none">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-xs text-slate-400 mb-1">Upload Media Mentah (Foto / MP4, maks 50MB/file)</label>
                        <input type="file" name="media_files[]" multiple accept=".jpg,.jpeg,.png,.webp,.mp4,.mov"
                               class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-1.5 text-sm text-slate-300 file:mr-3 file:rounded-md file:border-0 file:bg-slate-800 file:px-3 file:py-1.5 file:text-xs file:text-white hover:file:bg-slate-700">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">Keunggulan Utama (Key Selling Points)</label>
                        <textarea name="key_selling_points" rows="3" placeholder="Daya hisap kuat, baterai tahan 30 menit, ringan satu tangan, ada HEPA filter"
                                  class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-sm text-white focus:border-emerald-400 focus:outline-none">{{ old('key_selling_points') }}</textarea>
                    </div>
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">Deskripsi Mentah / Catatan Riset</label>
                        <textarea name="raw_description" rows="3" placeholder="Cocok untuk membersihkan debu meja kerja, sofa, dan interior mobil..."
                                  class="w-full rounded-lg bg-slate-950 border border-slate-700 px-3 py-2 text-sm text-white focus:border-emerald-400 focus:outline-none">{{ old('raw_description') }}</textarea>
                    </div>
                </div>

                {{-- 4 Link Affiliate --}}
                <div>
                    <h4 class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-3">Tautan Affiliate 4 Platform</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach (['tiktok' => 'TikTok', 'shopee' => 'Shopee', 'tokopedia' => 'Tokopedia', 'facebook' => 'Facebook'] as $platformKey => $platformLabel)
                            <div class="rounded-xl bg-slate-950/80 border border-slate-800 p-3.5 space-y-2.5">
                                <div class="text-xs font-semibold text-white">{{ $platformLabel }}</div>
                                <input type="url" name="links[{{ $platformKey }}][url]"
                                       value="{{ old("links.$platformKey.url") }}"
                                       placeholder="https://... link affiliate {{ $platformLabel }}"
                                       class="w-full rounded-lg bg-slate-900 border border-slate-700 px-3 py-1.5 text-xs text-white focus:border-emerald-400 focus:outline-none">
                                <input type="number" step="0.01" name="links[{{ $platformKey }}][commission_rate]"
                                       value="{{ old("links.$platformKey.commission_rate") }}"
                                       placeholder="Komisi (%) misal: 10.5"
                                       class="w-full rounded-lg bg-slate-900 border border-slate-700 px-3 py-1.5 text-xs text-white focus:border-emerald-400 focus:outline-none">
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-semibold text-sm transition">
                        Simpan Produk
                    </button>
                </div>
            </form>
        </section>

        {{-- Daftar Produk & Hasil Generasi AI --}}
        <section class="space-y-4">
            <h3 class="text-base font-semibold text-white">Daftar Produk &amp; Antrean Konten AI</h3>

            @forelse ($products as $product)
                @php
                    $latestGen = $product->contentGenerations->first();
                @endphp

                <div class="rounded-2xl bg-slate-900/80 border border-slate-800 p-5 space-y-4">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                        <div>
                            <div class="flex items-center gap-2 flex-wrap">
                                @if ($product->sku)
                                    <span class="text-xs font-mono bg-slate-800 text-slate-300 px-2 py-0.5 rounded">{{ $product->sku }}</span>
                                @endif
                                @if ($product->category)
                                    <span class="text-xs bg-indigo-500/15 text-indigo-300 border border-indigo-500/30 px-2 py-0.5 rounded">{{ $product->category }}</span>
                                @endif
                                @if ($latestGen)
                                    <span class="text-xs font-mono bg-amber-500/15 text-amber-300 border border-amber-500/30 px-2 py-0.5 rounded">
                                        Status AI: {{ $latestGen->status }}
                                    </span>
                                @endif
                            </div>
                            <h4 class="text-lg font-bold text-white mt-1.5">{{ $product->name }}</h4>
                            @if ($product->estimated_price)
                                <p class="text-xs text-slate-400">Estimasi Harga: Rp {{ number_format((float) $product->estimated_price, 0, ',', '.') }}</p>
                            @endif
                        </div>

                        <form action="{{ route('products.generate-content', $product) }}" method="POST">
                            @csrf
                            <button type="submit" class="px-4 py-2 rounded-xl bg-sky-500 hover:bg-sky-400 text-slate-950 font-semibold text-xs sm:text-sm transition">
                                Generate Content (AI)
                            </button>
                        </form>
                    </div>

                    {{-- Ringkasan Link Affiliate Tersimpan --}}
                    @if ($product->affiliateLinks->isNotEmpty())
                        <div class="flex flex-wrap gap-2 text-xs">
                            @foreach ($product->affiliateLinks as $link)
                                <a href="{{ $link->url }}" target="_blank" rel="noopener noreferrer"
                                   class="px-2.5 py-1 rounded-lg bg-slate-950 border border-slate-800 text-slate-300 hover:border-emerald-500/50">
                                    <span class="uppercase font-semibold text-emerald-400">{{ $link->platform }}</span>
                                    @if (!is_null($link->commission_rate))
                                        <span class="text-slate-400">({{ $link->commission_rate }}%)</span>
                                    @endif
                                </a>
                            @endforeach
                        </div>
                    @endif

                    {{-- Hasil Generasi AI Terbaru --}}
                    @if ($latestGen)
                        <div class="rounded-xl bg-slate-950 border border-slate-800 p-4 space-y-3 text-xs">
                            @if ($latestGen->error_log)
                                <div class="rounded-lg bg-rose-500/15 border border-rose-500/40 p-3 text-rose-200 font-mono">
                                    {{ $latestGen->error_log }}
                                </div>
                            @endif

                            @if ($latestGen->hook_text)
                                <div>
                                    <span class="text-slate-400 font-semibold uppercase">Hook (3 Detik Pertama):</span>
                                    <p class="text-white text-sm font-medium mt-0.5">{{ $latestGen->hook_text }}</p>
                                </div>
                            @endif

                            @if ($latestGen->voiceover_script)
                                <div>
                                    <span class="text-slate-400 font-semibold uppercase">Naskah Voiceover:</span>
                                    <p class="text-slate-200 leading-relaxed mt-0.5 whitespace-pre-line">{{ $latestGen->voiceover_script }}</p>
                                </div>
                            @endif

                            @if ($latestGen->caption_tiktok || $latestGen->caption_shopee || $latestGen->caption_tokopedia || $latestGen->caption_facebook)
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-3 pt-2 border-t border-slate-800">
                                    <div>
                                        <span class="text-slate-400 font-semibold">Caption TikTok</span>
                                        <p class="text-slate-300 mt-1 whitespace-pre-line">{{ $latestGen->caption_tiktok ?? '-' }}</p>
                                    </div>
                                    <div>
                                        <span class="text-slate-400 font-semibold">Caption Shopee</span>
                                        <p class="text-slate-300 mt-1 whitespace-pre-line">{{ $latestGen->caption_shopee ?? '-' }}</p>
                                    </div>
                                    <div>
                                        <span class="text-slate-400 font-semibold">Caption Tokopedia</span>
                                        <p class="text-slate-300 mt-1 whitespace-pre-line">{{ $latestGen->caption_tokopedia ?? '-' }}</p>
                                    </div>
                                    <div>
                                        <span class="text-slate-400 font-semibold">Caption Facebook</span>
                                        <p class="text-slate-300 mt-1 whitespace-pre-line">{{ $latestGen->caption_facebook ?? '-' }}</p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
            @empty
                <div class="rounded-2xl bg-slate-900/60 border border-dashed border-slate-800 p-8 text-center text-sm text-slate-400">
                    Belum ada produk tersimpan. Tambahkan produk pertama Anda pada form di atas.
                </div>
            @endforelse
        </section>
    </main>
</div>
</body>
</html>