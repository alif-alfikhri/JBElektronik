@extends('layouts.app')

@section('title', 'Edit Barang - Jualin PCR')

@push('styles')
<style>
    @keyframes popIn { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: none; } }
    .pop-in { animation: popIn .5s cubic-bezier(.22,1,.36,1) both; }

    .grain::before {
        content: ""; position: absolute; inset: 0; pointer-events: none;
        opacity: .1; mix-blend-mode: overlay;
        background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 240 240' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.85' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
    }
    .dots-w { background-image: radial-gradient(circle, rgba(255,255,255,.30) 1px, transparent 1px); background-size: 20px 20px; }

    .section-card { transition: box-shadow .3s ease, ring-color .3s ease; }
    .section-card:focus-within { box-shadow: 0 4px 8px rgba(28,25,23,.04), 0 20px 40px -20px rgba(249,115,22,.25); }

    .field:focus { box-shadow: 0 0 0 4px rgba(249,115,22,.12); }

    /* Custom Category Dropdown */
    .cat-menu {
        opacity: 0;
        transform: translateY(-6px) scale(.97);
        pointer-events: none;
        transition: opacity .2s cubic-bezier(.22,1,.36,1), transform .24s cubic-bezier(.22,1,.36,1);
    }
    .cat-menu.is-open {
        opacity: 1;
        transform: translateY(0) scale(1);
        pointer-events: auto;
    }
    #cat-menu::-webkit-scrollbar { width: 4px; }
    #cat-menu::-webkit-scrollbar-thumb { background: #fdba74; border-radius: 999px; }

    /* Preview shake on change */
    @keyframes previewPulse { 0% { transform: scale(1); } 50% { transform: scale(1.02); } 100% { transform: scale(1); } }
    .pv-update { animation: previewPulse .35s ease-out; }

    #fotosDropzone.drag-on { background: linear-gradient(135deg, #ffedd5, #fef3c7); border-color: #f97316; transform: scale(1.01); }

    /* Editor Deskripsi Hashtag Oranye */
    .hashtag-editor {
        position: relative;
        border-radius: 1rem;
        background-color: rgba(255, 247, 237, 0.5);
        border: 1px solid rgba(254, 215, 170, 0.9);
        transition: background-color .2s ease, border-color .2s ease, box-shadow .2s ease;
    }
    .hashtag-editor:focus-within {
        background-color: #ffffff;
        border-color: #f97316;
        box-shadow: 0 0 0 4px rgba(254, 215, 170, 0.65);
    }
    .hashtag-backdrop,
    .hashtag-textarea {
        font-family: inherit;
        font-size: 0.875rem;
        line-height: 1.5rem;
        padding: 0.75rem 1rem;
        letter-spacing: normal;
        word-spacing: normal;
        white-space: pre-wrap;
        word-wrap: break-word;
        overflow-wrap: break-word;
        tab-size: 4;
    }
    .hashtag-backdrop {
        position: absolute;
        inset: 0;
        color: #292524;
        pointer-events: none;
        overflow: hidden;
        user-select: none;
        border-radius: inherit;
    }
    .hashtag-backdrop .hashtag-token {
        color: #f97316;
        font-weight: inherit;
        text-shadow: 0.35px 0 0 currentColor;
    }
    .hashtag-textarea {
        position: relative;
        display: block;
        width: 100%;
        background: transparent !important;
        border: 0 !important;
        box-shadow: none !important;
        outline: none !important;
        color: transparent;
        -webkit-text-fill-color: transparent;
        caret-color: #f97316;
    }
    .hashtag-textarea::placeholder {
        color: #a8a29e;
        -webkit-text-fill-color: #a8a29e;
    }
    .hashtag-textarea::selection {
        background: rgba(249, 115, 22, 0.22);
    }

    @media (prefers-reduced-motion: reduce) {
        *, *::before, *::after { animation: none !important; transition: none !important; }
    }
</style>
@endpush

@section('content')
@php
    $isEdit = isset($product) && $product;
    $formAction = route('mahasiswa.toko.update', $product->id);
    $safeSpots = ['Kantin PCR', 'Gedung Utama', 'Lobi gedung kampus', 'Dekat pos satpam'];

    $existingPhotos = collect();
    if ($isEdit) {
        if ($product->relationLoaded('photos') && $product->photos->isNotEmpty()) {
            $existingPhotos = $product->photos->map(fn ($p) => asset('storage/' . $p->path));
        } elseif ($product->foto) {
            $existingPhotos = collect([asset('storage/' . $product->foto)]);
        }
    }

    $usedKostBefore = $isEdit && in_array($product->metode_serah_terima, ['Antar ke Kost', 'Jemput di Kost'], true);
    $currentStatus  = $isEdit && $product->status === 'terjual' ? 'terjual' : 'tersedia';

    $selectedCategoryId = (string) old('category_id', $product->category_id ?? '');
    $selectedCategory = $categories->first(fn ($c) => (string) $c->id === $selectedCategoryId);
    $selectedCategoryLabel = $selectedCategory ? $selectedCategory->nama_kategori : 'Pilih kategori';

    $fieldCls   = 'field w-full px-4 py-3 text-sm text-stone-800 bg-orange-50/50 border border-orange-200/80 rounded-2xl placeholder:text-stone-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-orange-300 focus:border-orange-500 transition-all';
    $sectionCls = 'section-card pop-in bg-white rounded-[2rem] shadow-sm ring-1 ring-orange-100/60 p-5 sm:p-7 space-y-5';
@endphp

<div class="max-w-6xl mx-auto space-y-6">

    <!-- Banner -->
    <section class="relative overflow-hidden rounded-[2rem] bg-gradient-to-br from-orange-500 via-orange-500 to-amber-500 text-white px-6 py-8 sm:px-10 sm:py-10 grain">
        <div class="pointer-events-none absolute inset-0 dots-w opacity-40"></div>
        <div class="pointer-events-none absolute -right-16 -top-20 w-72 h-72 rounded-full bg-amber-200/40 blur-3xl"></div>
        <div class="pointer-events-none absolute -left-10 -bottom-24 w-64 h-64 rounded-full bg-orange-700/25 blur-3xl"></div>

        <div class="relative flex flex-col sm:flex-row sm:items-end sm:justify-between gap-5">
            <div class="min-w-0">
                <p class="inline-flex items-center gap-2 text-xs font-semibold bg-white/15 backdrop-blur ring-1 ring-white/25 px-3 py-1.5 rounded-full">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    Mode edit
                </p>
                <h1 class="font-display text-3xl sm:text-4xl font-extrabold tracking-tight mt-3 leading-tight">
                    Perbarui info barang
                </h1>
                <p class="text-sm text-orange-50/95 mt-1.5 max-w-md truncate">{{ $product->nama_barang }}</p>
            </div>
            <a href="{{ route('mahasiswa.toko.index') }}"
               class="self-start sm:self-auto inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-white/15 hover:bg-white/25 ring-1 ring-white/30 text-sm font-bold transition-all backdrop-blur">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
                Kembali ke toko
            </a>
        </div>
    </section>

    @if($product->status === 'rejected')
        <div class="flex items-start gap-3 p-4 rounded-2xl bg-red-50 ring-1 ring-red-200 text-sm text-red-800">
            <svg class="w-5 h-5 shrink-0 text-red-500 mt-px" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M5.07 19h13.86c1.54 0 2.5-1.67 1.73-3L13.73 4c-.77-1.33-2.69-1.33-3.46 0L3.34 16c-.77 1.33.19 3 1.73 3z"/></svg>
            <div class="flex-1">
                <p class="font-bold">Barang ditolak Super Admin, tidak tampil di katalog.</p>
                @if($product->rejection_reason)<p class="mt-0.5">Alasan: {{ $product->rejection_reason }}</p>@endif
            </div>
        </div>
    @elseif($product->status === 'pending')
        <div class="flex items-start gap-3 p-4 rounded-2xl bg-amber-50 ring-1 ring-amber-200 text-sm text-amber-800">
            <span class="relative flex w-2.5 h-2.5 mt-1 shrink-0"><span class="absolute inset-0 rounded-full bg-amber-500 animate-ping"></span><span class="relative w-2.5 h-2.5 rounded-full bg-amber-500"></span></span>
            <span class="flex-1">Menunggu konfirmasi Super Admin. Barang belum tampil di katalog.</span>
        </div>
    @endif

    @if ($errors->any())
        <div class="p-4 bg-red-50 ring-1 ring-red-200 text-red-700 rounded-2xl text-sm">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
    @endif

    <form id="product-form" action="{{ $formAction }}" method="POST" enctype="multipart/form-data" class="grid lg:grid-cols-3 gap-6 items-start">
        @csrf
        @method('PUT')
        <input type="hidden" name="status" value="{{ old('status', $currentStatus) }}">

        <div class="lg:col-span-2 space-y-5">

            <!-- 1. Info barang -->
            <section class="{{ $sectionCls }}">
                <div class="flex items-center gap-3 pb-1">
                    <span class="w-9 h-9 rounded-2xl bg-gradient-to-br from-orange-500 to-amber-500 text-white text-sm font-extrabold flex items-center justify-center shadow-md shadow-orange-300/40">1</span>
                    <div>
                        <h2 class="font-display text-lg font-extrabold text-stone-900 leading-tight">Info barang</h2>
                        <p class="text-xs text-stone-500 mt-0.5">Nama, kategori, harga, dan kondisi barang.</p>
                    </div>
                </div>

                <div>
                    <label for="nama_barang" class="block text-sm font-semibold text-stone-700 mb-1.5">Nama barang <span class="text-red-400">*</span></label>
                    <input type="text" id="nama_barang" name="nama_barang" value="{{ old('nama_barang', $product->nama_barang ?? '') }}" required maxlength="120"
                        class="{{ $fieldCls }}" placeholder="Contoh: Mouse Logitech G102 Bekas">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label id="category-label" for="cat-trigger" class="block text-sm font-semibold text-stone-700 mb-1.5">Kategori <span class="text-red-400">*</span></label>
                        <div id="cat-dropdown" class="relative">
                            <select id="category_id" name="category_id" required class="sr-only" tabindex="-1" aria-hidden="true">
                                <option value="">Pilih kategori</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ $selectedCategoryId === (string) $category->id ? 'selected' : '' }}>{{ $category->nama_kategori }}</option>
                                @endforeach
                            </select>

                            <button type="button" id="cat-trigger" aria-haspopup="listbox" aria-expanded="false" aria-labelledby="category-label cat-label-text"
                                class="field w-full px-4 py-3 text-sm bg-orange-50/50 hover:bg-orange-100/60 border border-orange-200/80 rounded-2xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-orange-300 focus:border-orange-500 transition-all flex items-center justify-between gap-2.5 cursor-pointer">
                                <span class="inline-flex items-center gap-2.5 min-w-0">
                                    <svg class="w-4 h-4 text-orange-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5a1.99 1.99 0 011.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.99 1.99 0 013 12V7a4 4 0 014-4z"/>
                                    </svg>
                                    <span id="cat-label-text" class="truncate {{ $selectedCategory ? 'text-stone-800 font-medium' : 'text-stone-400' }}">{{ $selectedCategoryLabel }}</span>
                                </span>
                                <svg id="cat-chevron" class="w-4 h-4 text-orange-500 shrink-0 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>

                            <div id="cat-menu" role="listbox" aria-labelledby="category-label"
                                 class="cat-menu absolute left-0 right-0 mt-2 p-1.5 max-h-60 overflow-y-auto rounded-2xl bg-white/95 backdrop-blur-xl ring-1 ring-orange-200/80 shadow-xl shadow-orange-950/10 z-40">
                                @foreach($categories as $category)
                                    @php $isCatSelected = $selectedCategoryId === (string) $category->id; @endphp
                                    <button type="button" role="option"
                                            data-cat-value="{{ $category->id }}"
                                            data-cat-label="{{ $category->nama_kategori }}"
                                            aria-selected="{{ $isCatSelected ? 'true' : 'false' }}"
                                            class="cat-option w-full flex items-center justify-between gap-2.5 px-3 py-2.5 rounded-xl text-left text-sm transition-colors cursor-pointer {{ $isCatSelected ? 'bg-orange-50 text-orange-600 font-bold' : 'text-stone-700 font-medium hover:bg-orange-50/70 hover:text-orange-700' }}">
                                        <span class="inline-flex items-center gap-2.5 min-w-0">
                                            <span class="cat-dot w-2 h-2 rounded-full shrink-0 transition-colors {{ $isCatSelected ? 'bg-orange-500' : 'bg-orange-200' }}"></span>
                                            <span class="truncate">{{ $category->nama_kategori }}</span>
                                        </span>
                                        <svg class="cat-check w-4 h-4 text-orange-500 shrink-0 {{ $isCatSelected ? '' : 'opacity-0' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                        </svg>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div>
                        <label for="harga" class="block text-sm font-semibold text-stone-700 mb-1.5">Harga (Rp) <span class="text-red-400">*</span></label>
                        <input type="number" id="harga" name="harga" value="{{ old('harga', $product->harga ?? '') }}" required min="0" step="1" inputmode="numeric"
                            class="{{ $fieldCls }}" placeholder="Contoh: 150000">
                        <p id="harga-hint" class="text-xs text-orange-600 font-semibold mt-1.5 min-h-[1rem]"></p>
                    </div>
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="deskripsi" class="block text-sm font-semibold text-stone-700">Deskripsi &amp; kondisi <span class="text-red-400">*</span></label>
                        <span id="deskripsi-count" class="text-xs text-stone-400 tabular-nums">0 karakter</span>
                    </div>
                    <div class="relative">
                        <div class="hashtag-editor">
                            <div id="deskripsi-backdrop" class="hashtag-backdrop" aria-hidden="true"></div>
                            <textarea id="deskripsi" name="deskripsi" rows="5" required class="hashtag-textarea resize-y"
                                placeholder="Jelaskan kondisi fisik, kelengkapan, minus, dan ketik # untuk menambah tagar (contoh: #laptop #mulus)...">{{ old('deskripsi', $product->deskripsi ?? '') }}</textarea>
                        </div>
                        <div id="hashtag-menu"
                             class="hidden absolute left-0 right-0 mt-1.5 z-40 rounded-2xl bg-white/95 backdrop-blur-xl ring-1 ring-orange-200/80 shadow-xl shadow-orange-950/10 p-1.5 max-h-52 overflow-y-auto">
                        </div>
                    </div>
                    <div class="flex flex-wrap gap-1.5 mt-3">
                        <span class="text-[11px] text-stone-500 self-center mr-1 font-semibold">Tambah cepat:</span>
                        @foreach(['Kondisi: ', 'Kelengkapan: ', 'Minus: ', 'Alasan dijual: ', 'Lama pemakaian: '] as $starter)
                            <button type="button" data-starter="{{ $starter }}" class="starter px-3 py-1 rounded-full bg-orange-50 hover:bg-orange-100 text-orange-700 text-[11px] font-semibold transition-colors cursor-pointer border border-orange-100 hover:border-orange-200">{{ trim($starter, ': ') }}</button>
                        @endforeach
                    </div>
                </div>
            </section>

            <!-- 2. Foto & video -->
            <section class="{{ $sectionCls }}">
                <div class="flex items-center gap-3 pb-1">
                    <span class="w-9 h-9 rounded-2xl bg-gradient-to-br from-orange-500 to-amber-500 text-white text-sm font-extrabold flex items-center justify-center shadow-md shadow-orange-300/40">2</span>
                    <div>
                        <h2 class="font-display text-lg font-extrabold text-stone-900 leading-tight">Foto &amp; video</h2>
                        <p class="text-xs text-stone-500 mt-0.5">Foto jelas membantu pembeli memutuskan.</p>
                    </div>
                </div>

                @if($existingPhotos->isNotEmpty())
                    <div>
                        <p class="text-xs font-bold text-stone-500 uppercase tracking-widest mb-2.5">Foto saat ini</p>
                        <div class="flex flex-wrap gap-2">
                            @foreach($existingPhotos as $photoUrl)
                                <div class="relative group">
                                    <img src="{{ $photoUrl }}" alt="Foto Barang" class="w-20 h-20 object-cover rounded-2xl ring-1 ring-orange-100 shadow-sm transition-transform duration-300 group-hover:scale-105">
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div>
                    <label for="fotosInput" class="block text-sm font-semibold text-stone-700 mb-2">
                        Foto barang
                        <span class="text-xs font-normal text-stone-500">&middot; maks 3 foto, 2MB/foto</span>
                    </label>

                    <div id="fotosDropzone" role="button" tabindex="0" aria-label="Unggah foto barang baru"
                        class="group rounded-3xl border-2 border-dashed border-orange-300 bg-gradient-to-br from-orange-50/60 to-amber-50/40 hover:from-orange-100/60 hover:to-amber-100/40 px-5 py-7 text-center transition-all cursor-pointer">
                        <div class="w-14 h-14 mx-auto rounded-2xl bg-white text-orange-500 ring-1 ring-orange-200 flex items-center justify-center shadow-sm transition-transform duration-300 group-hover:-translate-y-0.5 group-hover:shadow-md">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                        <p class="text-sm font-semibold text-stone-700 mt-3">Seret foto atau klik untuk memilih</p>
                        <p class="text-xs text-stone-400 mt-1">JPG, PNG, atau WEBP</p>
                    </div>
                    <input type="file" id="fotosInput" name="fotos[]" accept="image/jpeg,image/png,image/jpg,image/webp" multiple class="sr-only">

                    <p id="fotosError" class="hidden mt-2 text-xs font-semibold text-red-600"></p>
                    <div id="fotosPreview" class="mt-3 flex flex-wrap gap-3"></div>
                </div>

                <div>
                    <label for="video_review" class="block text-sm font-semibold text-stone-700 mb-1.5">
                        Video review baru
                        <span class="text-xs font-normal text-stone-500">&middot; maks 10MB</span>
                    </label>
                    <input type="file" id="video_review" name="video_review" accept="video/mp4,video/quicktime,video/x-matroska"
                        class="w-full text-sm text-stone-500 file:mr-4 file:py-2.5 file:px-5 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-orange-50 file:text-orange-600 hover:file:bg-orange-100 transition-all cursor-pointer">
                    <p id="videoInfo" class="mt-1.5 text-xs text-stone-500"></p>
                </div>
            </section>

            <!-- 3. Serah terima -->
            <section class="{{ $sectionCls }}">
                <div class="flex items-center gap-3 pb-1">
                    <span class="w-9 h-9 rounded-2xl bg-gradient-to-br from-orange-500 to-amber-500 text-white text-sm font-extrabold flex items-center justify-center shadow-md shadow-orange-300/40">3</span>
                    <div>
                        <h2 class="font-display text-lg font-extrabold text-stone-900 leading-tight">Serah terima yang aman</h2>
                        <p class="text-xs text-stone-500 mt-0.5">COD di area kampus, tanpa kost atau rumah.</p>
                    </div>
                </div>

                @if($usedKostBefore)
                    <div class="p-3.5 rounded-2xl bg-amber-50 ring-1 ring-amber-200 text-sm text-amber-800 flex gap-2.5">
                        <svg class="w-4 h-4 shrink-0 mt-0.5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span class="flex-1">Barang ini sebelumnya memakai "{{ $product->metode_serah_terima }}". Demi keamanan, kini hanya COD di area kampus.</span>
                    </div>
                @endif

                <input type="hidden" name="metode_serah_terima" value="COD di Kampus">
                <div class="flex items-start gap-4 p-4 rounded-2xl bg-gradient-to-r from-emerald-50 to-teal-50/60 ring-1 ring-emerald-200">
                    <span class="w-11 h-11 shrink-0 rounded-2xl bg-white text-emerald-600 ring-1 ring-emerald-200 flex items-center justify-center shadow-sm">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </span>
                    <div>
                        <p class="font-display font-bold text-emerald-900">COD di area kampus</p>
                        <p class="text-sm text-emerald-800/90 mt-0.5 leading-relaxed">Bertemu di titik ramai, cek barang bersama sebelum membayar.</p>
                    </div>
                </div>

                <div>
                    <label for="titik_lokasi" class="block text-sm font-semibold text-stone-700 mb-1.5">Titik lokasi pertemuan <span class="text-red-400">*</span></label>
                    <div class="flex flex-wrap gap-1.5 mb-2.5" id="spot-chips">
                        @foreach($safeSpots as $spot)
                            <button type="button" data-spot="{{ $spot }}" class="spot px-3.5 py-1.5 rounded-full bg-orange-50 hover:bg-gradient-to-r hover:from-orange-500 hover:to-amber-500 text-orange-700 hover:text-white text-xs font-semibold transition-all cursor-pointer border border-orange-100 hover:border-transparent">{{ $spot }}</button>
                        @endforeach
                    </div>
                    <input type="text" id="titik_lokasi" name="titik_lokasi" value="{{ old('titik_lokasi', $product->titik_lokasi ?? '') }}" required maxlength="120"
                        class="{{ $fieldCls }}" placeholder="Contoh: Gedung Utama / Kantin PCR">
                    <p id="lokasi-hint" class="text-xs mt-1.5 text-stone-400 min-h-[1rem]">Pilih titik umum di kampus, atau ketik sendiri.</p>
                </div>

                <div class="rounded-2xl bg-orange-50/50 ring-1 ring-orange-100 p-4">
                    <p class="text-sm font-bold text-orange-700 mb-2.5 flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/></svg>
                        Tips bertransaksi aman
                    </p>
                    <ul class="space-y-2 text-sm text-stone-600">
                        @foreach([
                            'Bertemu siang hari di area ramai, sebaiknya ditemani teman.',
                            'Coba barang sampai berfungsi sebelum membayar.',
                            'Jangan transfer di muka sebelum bertemu.',
                            'Simpan percakapan di chat Jualin sebagai bukti.',
                        ] as $tip)
                            <li class="flex items-start gap-2.5">
                                <svg class="w-4 h-4 mt-0.5 shrink-0 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                {{ $tip }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            </section>

            <!-- Actions -->
            <div class="flex flex-col-reverse sm:flex-row sm:justify-end items-stretch sm:items-center gap-3 pt-1">
                <a href="{{ route('mahasiswa.toko.index') }}" class="text-center px-6 py-3 rounded-2xl ring-1 ring-stone-200 text-stone-600 hover:bg-stone-50 hover:ring-stone-300 text-sm font-bold transition-all">Batal</a>
                <button type="submit" id="submit-product"
                    class="px-8 py-3 rounded-2xl bg-gradient-to-r from-orange-500 to-amber-500 hover:from-orange-600 hover:to-amber-600 text-white text-sm font-bold shadow-lg shadow-orange-500/25 hover:shadow-xl hover:-translate-y-0.5 active:translate-y-0 transition-all cursor-pointer">
                    Simpan perubahan
                </button>
            </div>
        </div>

        <!-- Preview sidebar -->
        <aside class="lg:sticky lg:top-28 space-y-3">
            <p class="text-xs font-bold text-stone-500 uppercase tracking-widest px-1">Pratinjau katalog</p>
            <div id="pv-card" class="bg-white rounded-3xl ring-1 ring-orange-100/70 overflow-hidden shadow-lg shadow-orange-100/60 transition-shadow">
                <div class="relative aspect-square bg-gradient-to-br from-orange-50 to-amber-50/60 overflow-hidden">
                    <img id="pv-img" src="{{ $existingPhotos->first() ?? '' }}" alt="" class="w-full h-full object-cover {{ $existingPhotos->isEmpty() ? 'hidden' : '' }}">
                    <div id="pv-empty" class="absolute inset-0 flex flex-col items-center justify-center gap-1.5 text-orange-300 {{ $existingPhotos->isEmpty() ? '' : 'hidden' }}">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <span class="text-xs font-medium">Foto akan tampil di sini</span>
                    </div>
                    <span id="pv-cat" class="absolute top-3 left-3 px-2.5 py-1 text-[10px] font-bold bg-white/90 backdrop-blur text-orange-600 rounded-full shadow-sm max-w-[80%] truncate ring-1 ring-orange-100">Kategori</span>
                </div>
                <div class="p-4 space-y-2">
                    <p id="pv-name" class="text-sm font-semibold text-stone-800 leading-snug line-clamp-2 min-h-[2.5rem]">Nama barang</p>
                    <div class="flex items-baseline gap-1">
                        <span class="text-[11px] font-semibold text-orange-500/80">Rp</span>
                        <p id="pv-price" class="font-display text-lg font-extrabold text-orange-600 tabular-nums">0</p>
                    </div>
                    <div class="flex items-center gap-1.5 text-xs text-stone-500 pt-2 border-t border-orange-100">
                        <svg class="w-3.5 h-3.5 text-amber-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span id="pv-loc" class="truncate">Titik lokasi</span>
                    </div>
                </div>
            </div>
            <p class="text-[11px] text-stone-400 px-1 flex items-center gap-1.5">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                Pratinjau otomatis diperbarui
            </p>
        </aside>
    </form>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const $ = id => document.getElementById(id);
        const form = $('product-form');
        const MAX_FILES = 3, MAX_PHOTO = 2 * 1024 * 1024, MAX_VIDEO = 10 * 1024 * 1024;
        const rupiah = n => 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.max(0, Number(n) || 0));
        const fmtSize = b => b > 1048576 ? (b / 1048576).toFixed(1) + ' MB' : Math.round(b / 1024) + ' KB';

        const nameEl = $('nama_barang'), priceEl = $('harga'), locEl = $('titik_lokasi'), catEl = $('category_id');
        const pvCard = $('pv-card');
        let pvTimer;
        function pulsePreview() {
            pvCard.classList.remove('pv-update');
            void pvCard.offsetWidth;
            pvCard.classList.add('pv-update');
        }
        function pv(animate) {
            $('pv-name').textContent = nameEl.value.trim() || 'Nama barang';
            $('pv-price').textContent = new Intl.NumberFormat('id-ID').format(Math.max(0, Number(priceEl.value) || 0));
            $('pv-loc').textContent = locEl.value.trim() || 'Titik lokasi';
            const opt = catEl.options[catEl.selectedIndex];
            $('pv-cat').textContent = opt && opt.value ? opt.text.trim() : 'Kategori';
            $('harga-hint').textContent = Number(priceEl.value) > 0 ? rupiah(priceEl.value) : '';
            if (animate) { clearTimeout(pvTimer); pvTimer = setTimeout(pulsePreview, 80); }
        }
        [nameEl, priceEl, locEl].forEach(el => el.addEventListener('input', () => pv(true)));
        catEl.addEventListener('change', () => pv(true));
        pv(false);

        // Custom Category Dropdown
        const catDropdown = $('cat-dropdown');
        const catTrigger = $('cat-trigger');
        const catMenu = $('cat-menu');
        const catLabelText = $('cat-label-text');
        const catChevron = $('cat-chevron');
        const catOptions = Array.from(document.querySelectorAll('.cat-option'));

        function toggleCatMenu(forceState) {
            if (!catMenu || !catTrigger) return;
            const open = typeof forceState === 'boolean' ? forceState : !catMenu.classList.contains('is-open');
            catMenu.classList.toggle('is-open', open);
            catTrigger.setAttribute('aria-expanded', open);
            catTrigger.classList.toggle('bg-white', open);
            catTrigger.classList.toggle('ring-2', open);
            catTrigger.classList.toggle('ring-orange-300', open);
            catTrigger.classList.toggle('border-orange-500', open);
            if (catChevron) catChevron.style.transform = open ? 'rotate(180deg)' : 'rotate(0deg)';
        }

        function setCategoryOption(value, label) {
            if (catEl) {
                catEl.value = value;
                catEl.dispatchEvent(new Event('change'));
            }
            if (catLabelText) {
                catLabelText.textContent = label || 'Pilih kategori';
                catLabelText.classList.toggle('text-stone-800', Boolean(value));
                catLabelText.classList.toggle('font-medium', Boolean(value));
                catLabelText.classList.toggle('text-stone-400', !value);
            }
            catOptions.forEach(opt => {
                const active = opt.dataset.catValue === String(value);
                opt.setAttribute('aria-selected', active);
                opt.className = 'cat-option w-full flex items-center justify-between gap-2.5 px-3 py-2.5 rounded-xl text-left text-sm transition-colors cursor-pointer ' +
                    (active ? 'bg-orange-50 text-orange-600 font-bold' : 'text-stone-700 font-medium hover:bg-orange-50/70 hover:text-orange-700');
                const dot = opt.querySelector('.cat-dot');
                if (dot) {
                    dot.classList.toggle('bg-orange-500', active);
                    dot.classList.toggle('bg-orange-200', !active);
                }
                const check = opt.querySelector('.cat-check');
                if (check) check.classList.toggle('opacity-0', !active);
            });
            toggleCatMenu(false);
        }

        catTrigger?.addEventListener('click', e => {
            e.stopPropagation();
            toggleCatMenu();
        });

        catOptions.forEach(opt => {
            opt.addEventListener('click', () => {
                setCategoryOption(opt.dataset.catValue, opt.dataset.catLabel);
            });
        });

        catEl?.addEventListener('invalid', e => {
            e.preventDefault();
            toggleCatMenu(true);
            catTrigger?.focus();
        });

        document.addEventListener('click', e => {
            if (catDropdown && !catDropdown.contains(e.target)) {
                toggleCatMenu(false);
            }
        });

        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') toggleCatMenu(false);
        });

        const desc = $('deskripsi');
        const descBackdrop = $('deskripsi-backdrop');
        const hashtagMenu = $('hashtag-menu');
        const tagSuggestUrl = @json(route('mahasiswa.tags.suggest'));

        const escapeHtml = str => String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');

        let activeTagMatch = null;
        let tagOptions = [];
        let tagActiveIdx = 0;
        let tagFetchController = null;

        function syncBackdrop() {
            if (!desc || !descBackdrop) return;
            const val = desc.value;
            const highlighted = escapeHtml(val).replace(
                /(^|\s)(#[\p{L}\p{N}_-]+)/gu,
                '$1<span class="hashtag-token">$2</span>'
            );
            descBackdrop.innerHTML = highlighted + (val.endsWith('\n') ? '\n ' : '');
            descBackdrop.scrollTop = desc.scrollTop;
            descBackdrop.scrollLeft = desc.scrollLeft;
        }

        function getActiveHashtag() {
            const pos = desc.selectionStart ?? 0;
            const before = desc.value.slice(0, pos);
            const match = before.match(/(?:^|\s)#([\p{L}\p{N}_-]*)$/u);
            if (!match) return null;

            const query = match[1].toLowerCase();
            const start = pos - (query.length + 1);
            return { query, start, end: pos };
        }

        function hideHashtagMenu() {
            if (!hashtagMenu) return;
            hashtagMenu.classList.add('hidden');
            hashtagMenu.innerHTML = '';
            activeTagMatch = null;
            tagOptions = [];
            tagActiveIdx = 0;
        }

        function updateMenuHighlight() {
            if (!hashtagMenu) return;
            hashtagMenu.querySelectorAll('button[data-tag-idx]').forEach((btn, idx) => {
                const isOn = idx === tagActiveIdx;
                btn.className = 'w-full flex items-center justify-between gap-2 px-3 py-2 rounded-xl text-left text-xs font-semibold transition-colors cursor-pointer ' +
                    (isOn ? 'bg-orange-50 text-orange-600' : 'text-stone-700 hover:bg-orange-50/70 hover:text-orange-600');
            });
        }

        function applyHashtag(tagName) {
            if (!activeTagMatch) return;
            const clean = String(tagName).replace(/^#+/, '').trim().toLowerCase();
            if (!clean) return;

            const before = desc.value.slice(0, activeTagMatch.start);
            const after = desc.value.slice(activeTagMatch.end);
            const spacer = after.startsWith(' ') ? '' : ' ';
            const inserted = '#' + clean + spacer;

            desc.value = before + inserted + after;
            const cursor = before.length + inserted.length;
            desc.focus();
            desc.setSelectionRange(cursor, cursor);

            hideHashtagMenu();
            countDesc();
            syncBackdrop();
        }

        function renderHashtagMenu(serverTags, query) {
            if (!hashtagMenu) return;
            const q = (query || '').toLowerCase();
            const exactFound = serverTags.some(t => t.name.toLowerCase() === q);

            const items = serverTags.map(t => ({
                value: t.name,
                label: '#' + t.name,
                badge: t.count > 0 ? t.count + ' barang' : 'Tagar',
                isNew: false,
            }));

            if (q && !exactFound) {
                items.push({
                    value: q,
                    label: '#' + q,
                    badge: 'Buat baru',
                    isNew: true,
                });
            }

            if (!items.length) {
                hideHashtagMenu();
                return;
            }

            tagOptions = items;
            tagActiveIdx = 0;

            hashtagMenu.innerHTML = items.map((item, idx) => `
                <button type="button" data-tag-idx="${idx}"
                    class="w-full flex items-center justify-between gap-2 px-3 py-2 rounded-xl text-left text-xs font-semibold transition-colors cursor-pointer ${idx === 0 ? 'bg-orange-50 text-orange-600' : 'text-stone-700 hover:bg-orange-50/70 hover:text-orange-600'}">
                    <span class="truncate">
                        <span class="text-orange-500 font-bold">${escapeHtml(item.label)}</span>
                    </span>
                    <span class="shrink-0 text-[10px] px-2 py-0.5 rounded-full ${item.isNew ? 'bg-amber-100 text-amber-800' : 'bg-orange-100/70 text-orange-700'}">
                        ${escapeHtml(item.badge)}
                    </span>
                </button>
            `).join('');

            hashtagMenu.querySelectorAll('button[data-tag-idx]').forEach(btn => {
                btn.addEventListener('mousedown', function (e) {
                    e.preventDefault();
                    const picked = tagOptions[Number(this.dataset.tagIdx)];
                    if (picked) applyHashtag(picked.value);
                });
            });

            hashtagMenu.classList.remove('hidden');
        }

        async function handleHashtagInput() {
            syncBackdrop();
            const match = getActiveHashtag();
            if (!match) {
                hideHashtagMenu();
                return;
            }

            activeTagMatch = match;
            if (tagFetchController) tagFetchController.abort();
            tagFetchController = new AbortController();

            try {
                const res = await fetch(`${tagSuggestUrl}?q=${encodeURIComponent(match.query)}`, {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                    signal: tagFetchController.signal,
                });
                if (!res.ok) return;
                const data = await res.json();
                if (!activeTagMatch || activeTagMatch.start !== match.start) return;
                renderHashtagMenu(Array.isArray(data.tags) ? data.tags : [], match.query);
            } catch (e) {
                if (e.name !== 'AbortError') hideHashtagMenu();
            }
        }

        const countDesc = () => { $('deskripsi-count').textContent = desc.value.length + ' karakter'; };
        desc.addEventListener('input', () => { countDesc(); handleHashtagInput(); });
        desc.addEventListener('click', handleHashtagInput);
        desc.addEventListener('scroll', syncBackdrop);
        desc.addEventListener('keydown', function (e) {
            if (!hashtagMenu || hashtagMenu.classList.contains('hidden') || !tagOptions.length) return;
            if (e.key === 'ArrowDown') {
                e.preventDefault();
                tagActiveIdx = (tagActiveIdx + 1) % tagOptions.length;
                updateMenuHighlight();
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                tagActiveIdx = (tagActiveIdx - 1 + tagOptions.length) % tagOptions.length;
                updateMenuHighlight();
            } else if (e.key === 'Enter' || e.key === 'Tab') {
                e.preventDefault();
                applyHashtag(tagOptions[tagActiveIdx].value);
            } else if (e.key === 'Escape') {
                hideHashtagMenu();
            }
        });
        desc.addEventListener('blur', () => setTimeout(hideHashtagMenu, 150));

        if (typeof ResizeObserver !== 'undefined') {
            new ResizeObserver(syncBackdrop).observe(desc);
        }

        countDesc();
        syncBackdrop();

        document.querySelectorAll('.starter').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const add = btn.dataset.starter;
                desc.value = desc.value.replace(/\s+$/, '') + (desc.value.trim() ? '\n' : '') + add;
                desc.focus();
                desc.setSelectionRange(desc.value.length, desc.value.length);
                countDesc();
                syncBackdrop();
            });
        });

        const hint = $('lokasi-hint');
        const unsafe = /\b(kost|kos|kosan|rumah|asrama|kontrakan|kamar)\b/i;
        function checkLokasi() {
            const v = locEl.value.trim();
            if (v && unsafe.test(v)) {
                locEl.setCustomValidity('Pilih titik umum di kampus, bukan kost atau rumah.');
                hint.textContent = 'Hindari kost atau rumah. Pilih titik umum yang ramai di kampus.';
                hint.className = 'text-xs mt-1.5 text-red-500 font-semibold min-h-[1rem]';
            } else {
                locEl.setCustomValidity('');
                hint.textContent = 'Pilih titik umum di kampus, atau ketik sendiri.';
                hint.className = 'text-xs mt-1.5 text-stone-400 min-h-[1rem]';
            }
        }
        locEl.addEventListener('input', checkLokasi); checkLokasi();
        document.querySelectorAll('.spot').forEach(function (btn) {
            btn.addEventListener('click', function () {
                locEl.value = btn.dataset.spot;
                checkLokasi();
                pv(true);
            });
        });

        const input = $('fotosInput'), zone = $('fotosDropzone'), prev = $('fotosPreview'), err = $('fotosError');
        const initialExistingPhoto = @json($existingPhotos->first() ?? '');
        let files = [];
        const showErr = m => { err.textContent = m; err.classList.toggle('hidden', !m); };

        function syncInput() {
            const dt = new DataTransfer();
            files.forEach(f => dt.items.add(f));
            input.files = dt.files;
        }

        function renderThumbs() {
            prev.innerHTML = '';
            if (!files.length) {
                if (initialExistingPhoto) {
                    $('pv-img').src = initialExistingPhoto;
                    $('pv-img').classList.remove('hidden');
                    $('pv-empty').classList.add('hidden');
                } else {
                    $('pv-img').src = ''; $('pv-img').classList.add('hidden');
                    $('pv-empty').classList.remove('hidden');
                }
                return;
            }
            files.forEach(function (file, i) {
                const wrap = document.createElement('div');
                wrap.className = 'relative group';
                const img = document.createElement('img');
                img.alt = file.name;
                img.className = 'w-24 h-24 object-cover rounded-2xl ring-1 ring-orange-200 shadow-sm';
                const reader = new FileReader();
                reader.onload = e => {
                    img.src = e.target.result;
                    if (i === 0) {
                        $('pv-img').src = e.target.result;
                        $('pv-img').classList.remove('hidden');
                        $('pv-empty').classList.add('hidden');
                        pulsePreview();
                    }
                };
                reader.readAsDataURL(file);

                const rm = document.createElement('button');
                rm.type = 'button';
                rm.setAttribute('aria-label', 'Hapus foto');
                rm.className = 'absolute -top-2 -right-2 w-6 h-6 rounded-full bg-red-500 text-white text-sm leading-none flex items-center justify-center shadow-md hover:bg-red-600 cursor-pointer transition-transform hover:scale-110';
                rm.innerHTML = '&times;';
                rm.addEventListener('click', function () {
                    files.splice(i, 1); syncInput(); renderThumbs();
                });
                wrap.appendChild(img); wrap.appendChild(rm);
                if (i === 0) {
                    const tag = document.createElement('span');
                    tag.className = 'absolute bottom-1.5 left-1.5 px-2 py-0.5 rounded-full bg-gradient-to-r from-orange-500 to-amber-500 text-white text-[10px] font-bold shadow-sm';
                    tag.textContent = 'Sampul';
                    wrap.appendChild(tag);
                }
                prev.appendChild(wrap);
            });
        }

        function addFiles(list) {
            showErr('');
            const incoming = Array.from(list).filter(f => /^image\/(jpeg|png|jpg|webp)$/i.test(f.type));
            if (files.length + incoming.length > MAX_FILES) {
                showErr('Maksimal 3 foto. Hapus salah satu atau pilih ulang.');
                syncInput(); return;
            }
            const tooBig = incoming.filter(f => f.size > MAX_PHOTO);
            if (tooBig.length) showErr(tooBig.map(f => f.name).join(', ') + ' melebihi 2MB dan dilewati.');
            files = files.concat(incoming.filter(f => f.size <= MAX_PHOTO));
            syncInput(); renderThumbs();
        }

        input.addEventListener('change', () => addFiles(input.files));
        zone.addEventListener('click', () => input.click());
        zone.addEventListener('keydown', e => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); input.click(); } });
        ['dragenter', 'dragover'].forEach(ev => zone.addEventListener(ev, e => {
            e.preventDefault(); zone.classList.add('drag-on');
        }));
        ['dragleave', 'drop'].forEach(ev => zone.addEventListener(ev, e => {
            e.preventDefault(); zone.classList.remove('drag-on');
        }));
        zone.addEventListener('drop', e => addFiles(e.dataTransfer.files));

        const video = $('video_review'), vInfo = $('videoInfo');
        video.addEventListener('change', function () {
            const f = this.files && this.files[0];
            if (!f) { vInfo.textContent = ''; return; }
            if (f.size > MAX_VIDEO) {
                vInfo.textContent = f.name + ' berukuran ' + fmtSize(f.size) + ' dan melebihi 10MB.';
                vInfo.className = 'mt-1.5 text-xs font-semibold text-red-600';
                this.value = '';
            } else {
                vInfo.textContent = 'Dipilih: ' + f.name + ' (' + fmtSize(f.size) + ')';
                vInfo.className = 'mt-1.5 text-xs text-emerald-600 font-semibold';
            }
        });

        form.addEventListener('submit', function () {
            checkLokasi();
            const btn = $('submit-product');
            if (form.checkValidity() && btn) {
                btn.disabled = true;
                btn.textContent = 'Menyimpan...';
                btn.classList.add('opacity-60');
            }
        });
    });
</script>
@endpush
@endsection