@extends('layouts.app')

@section('title', 'Katalog Barang - Jualin PCR')

@push('styles')
    <style>
        @keyframes cardIn {
            from { opacity: 0; transform: translateY(14px) scale(.98); }
            to   { opacity: 1; transform: none; }
        }
        .card-in { animation: cardIn .5s cubic-bezier(.22, 1, .36, 1) both; }

        @keyframes floaty {
            0%, 100% { transform: translateY(0) rotate(var(--r, 0deg)); }
            50%      { transform: translateY(-9px) rotate(var(--r, 0deg)); }
        }
        .floaty { animation: floaty 7s ease-in-out infinite; }

        @keyframes blob {
            0%, 100% { transform: translate(0, 0) scale(1); }
            50%      { transform: translate(18px, -12px) scale(1.06); }
        }
        .blob { animation: blob 12s ease-in-out infinite; }

        /* Spotlight kursor */
        .spot::after {
            content: ""; position: absolute; inset: 0; pointer-events: none; opacity: 0;
            background: radial-gradient(280px circle at var(--mx, 50%) var(--my, 50%), rgba(251, 146, 60, .20), transparent 60%);
            transition: opacity .3s ease;
        }
        .spot:hover::after { opacity: 1; }

        /* Shine sweep di gambar produk */
        .card-img::after {
            content: ""; position: absolute; inset: 0; pointer-events: none; z-index: 2;
            background: linear-gradient(120deg, transparent 40%, rgba(255,255,255,.45) 50%, transparent 60%);
            transform: translateX(-120%);
            transition: transform 1s cubic-bezier(.22,1,.36,1);
        }
        .product-card:hover .card-img::after { transform: translateX(120%); }

        /* Grain overlay */
        .grain::before {
            content: ""; position: absolute; inset: 0; pointer-events: none;
            opacity: .12; mix-blend-mode: overlay;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 240 240' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.85' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
        }
        .dots-w { background-image: radial-gradient(circle, rgba(255,255,255,.30) 1px, transparent 1px); background-size: 20px 20px; }

        .chips-scroll { scrollbar-width: none; }
        .chips-scroll::-webkit-scrollbar { display: none; }

        .chip { letter-spacing: -.01em; }
        .chip-count { font-variant-numeric: tabular-nums; line-height: 1; }

        #result-count { font-variant-numeric: tabular-nums; }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation: none !important; transition: none !important; }
        }
    </style>
@endpush

@section('content')
    @php
        $catLabel = fn ($p) => $p->category->nama_kategori ?? $p->category->name ?? 'Elektronik';
        $categoryCounts = $products->groupBy($catLabel)->map->count()->sortDesc();
        $videoCount = $products->filter(fn ($p) => $p->video_review && $p->video_review !== '-')->count();
        $firstName = \Illuminate\Support\Str::before(auth()->user()->name ?? 'Mahasiswa', ' ');
    @endphp

    <div class="max-w-7xl mx-auto w-full space-y-6">

        <!-- BANNER SAMBUTAN -->
        <section class="relative overflow-hidden rounded-[2rem] bg-gradient-to-br from-orange-500 via-orange-500 to-amber-500 text-white px-6 py-8 sm:px-10 sm:py-10 grain">
            <div class="pointer-events-none absolute inset-0 dots-w opacity-40"></div>
            <div class="pointer-events-none absolute -right-16 -top-20 w-72 h-72 rounded-full bg-amber-200/40 blur-3xl blob"></div>
            <div class="pointer-events-none absolute -left-10 -bottom-24 w-64 h-64 rounded-full bg-orange-700/30 blur-3xl"></div>
            <div class="pointer-events-none absolute top-1/2 left-1/2 -translate-x-1/2 w-[420px] h-[420px] rounded-full bg-amber-300/20 blur-3xl"></div>

            <div class="relative flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6">
                <div class="max-w-xl">
                    <p class="inline-flex items-center gap-2 text-xs font-semibold bg-white/15 backdrop-blur ring-1 ring-white/25 px-3 py-1.5 rounded-full">
                        <span class="relative flex w-1.5 h-1.5">
                            <span class="absolute inset-0 rounded-full bg-amber-200 animate-ping"></span>
                            <span class="relative w-1.5 h-1.5 rounded-full bg-amber-100"></span>
                        </span>
                        Halo, {{ $firstName }}
                    </p>
                    <h1 class="font-display text-3xl sm:text-4xl font-extrabold tracking-tight mt-3 leading-tight">
                        Cari elektronik
                        <span class="relative inline-block">
                            <span class="relative z-10">dari sesama mahasiswa PCR.</span>
                            <span class="absolute inset-x-0 bottom-1 h-2.5 bg-amber-300/45 -skew-x-6 rounded"></span>
                        </span>
                    </h1>
                    <p class="text-sm text-orange-50/95 mt-2 leading-relaxed">
                        Ketik nama barang, penjual, atau lokasi untuk menyaring katalog seketika.
                    </p>
                </div>

                <div class="grid grid-cols-3 gap-2.5 sm:gap-3">
                    <div class="rounded-2xl bg-white/15 backdrop-blur ring-1 ring-white/30 px-3 sm:px-5 py-3">
                        <div class="flex items-center justify-center sm:justify-start gap-1.5 text-orange-50/90 text-[10px] sm:text-xs">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                            <span>Barang</span>
                        </div>
                        <p class="font-display text-2xl sm:text-3xl font-extrabold tabular-nums mt-0.5" data-countup="{{ $products->count() }}">{{ $products->count() }}</p>
                    </div>
                    <div class="rounded-2xl bg-white/15 backdrop-blur ring-1 ring-white/30 px-3 sm:px-5 py-3">
                        <div class="flex items-center justify-center sm:justify-start gap-1.5 text-orange-50/90 text-[10px] sm:text-xs">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5a1.99 1.99 0 011.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.99 1.99 0 013 12V7a4 4 0 014-4z"/></svg>
                            <span>Kategori</span>
                        </div>
                        <p class="font-display text-2xl sm:text-3xl font-extrabold tabular-nums mt-0.5" data-countup="{{ $categoryCounts->count() }}">{{ $categoryCounts->count() }}</p>
                    </div>
                    <div class="rounded-2xl bg-white/15 backdrop-blur ring-1 ring-white/30 px-3 sm:px-5 py-3">
                        <div class="flex items-center justify-center sm:justify-start gap-1.5 text-orange-50/90 text-[10px] sm:text-xs">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path d="M6.3 2.841A1.5 1.5 0 004 4.11V15.89a1.5 1.5 0 002.3 1.269l9.344-5.89a1.5 1.5 0 000-2.538L6.3 2.84z"/></svg>
                            <span>Video</span>
                        </div>
                        <p class="font-display text-2xl sm:text-3xl font-extrabold tabular-nums mt-0.5" data-countup="{{ $videoCount }}">{{ $videoCount }}</p>
                    </div>
                </div>
            </div>

            @if(request('search') || request('category'))
                <a href="{{ route('mahasiswa.dashboard') }}"
                   class="relative mt-5 inline-flex items-center gap-1.5 text-xs font-bold text-orange-600 bg-white hover:bg-orange-50 px-4 py-2 rounded-full shadow-md hover:-translate-y-0.5 transition-all">
                    Reset filter pencarian <span aria-hidden="true">&times;</span>
                </a>
            @endif
        </section>

        <!-- TOOLBAR FILTER -->
        <section class="rounded-3xl bg-white/90 backdrop-blur ring-1 ring-orange-100 shadow-sm p-4 sm:p-5 space-y-4">
            <div class="flex flex-col md:flex-row gap-3">
                <div class="relative flex-1 group">
                    <svg class="w-5 h-5 absolute left-4 top-1/2 -translate-y-1/2 text-orange-400 pointer-events-none transition-colors duration-200 group-focus-within:text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/></svg>
                    <input id="quick-filter" type="search" autocomplete="off" placeholder="Saring barang, penjual, atau lokasi"
                        class="w-full pl-12 pr-16 py-3 text-sm bg-orange-50/60 border border-orange-200 rounded-2xl placeholder:text-stone-400 focus:bg-white focus:outline-none focus:ring-4 focus:ring-orange-200/70 focus:border-orange-500 transition-all">
                    <kbd class="hidden sm:flex absolute right-4 top-1/2 -translate-y-1/2 text-[11px] font-semibold text-stone-400 border border-stone-200 rounded-md px-1.5 py-0.5 bg-white items-center justify-center h-6 min-w-[22px]">/</kbd>
                </div>

                <div class="flex items-center gap-2">
                    <label for="sort-select" class="sr-only">Urutkan</label>
                    <select id="sort-select" class="flex-1 md:flex-none px-4 py-3 text-sm font-semibold text-stone-700 bg-orange-50/60 border border-orange-200 rounded-2xl focus:outline-none focus:ring-4 focus:ring-orange-200/70 focus:border-orange-500 cursor-pointer transition-all">
                        <option value="default">Urutan awal</option>
                        <option value="price-asc">Harga termurah</option>
                        <option value="price-desc">Harga termahal</option>
                        <option value="name">Nama A-Z</option>
                    </select>

                    <button type="button" id="video-toggle" aria-pressed="false"
                        class="shrink-0 inline-flex items-center gap-1.5 px-4 py-3 rounded-2xl text-sm font-semibold border border-orange-200 bg-orange-50/60 text-orange-700 hover:bg-orange-100 transition-all cursor-pointer">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M6.3 2.841A1.5 1.5 0 004 4.11V15.89a1.5 1.5 0 002.3 1.269l9.344-5.89a1.5 1.5 0 000-2.538L6.3 2.84z"/></svg>
                        Ada video
                    </button>

                    <div class="hidden sm:inline-flex p-1 rounded-2xl bg-orange-50/60 border border-orange-200" role="group" aria-label="Ukuran kartu">
                        <button type="button" data-density="compact" aria-label="Kartu kecil" class="density-btn w-9 h-9 rounded-xl flex items-center justify-center text-orange-600 cursor-pointer transition-all">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M2 2h4v4H2V2zm6 0h4v4H8V2zm6 0h4v4h-4V2zM2 8h4v4H2V8zm6 0h4v4H8V8zm6 0h4v4h-4V8zM2 14h4v4H2v-4zm6 0h4v4H8v-4zm6 0h4v4h-4v-4z"/></svg>
                        </button>
                        <button type="button" data-density="large" aria-label="Kartu besar" class="density-btn w-9 h-9 rounded-xl flex items-center justify-center text-orange-600 cursor-pointer transition-all">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M2 2h7v7H2V2zm9 0h7v7h-7V2zM2 11h7v7H2v-7zm9 0h7v7h-7v-7z"/></svg>
                        </button>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <div id="category-chips" class="chips-scroll flex gap-2 overflow-x-auto flex-1 -mx-1 px-1 py-0.5" role="group" aria-label="Kategori">
                    <button type="button" data-cat="all" class="chip">Semua <span class="chip-count">{{ $products->count() }}</span></button>
                    @foreach($categoryCounts as $label => $count)
                        <button type="button" data-cat="{{ \Illuminate\Support\Str::lower($label) }}" class="chip">
                            {{ $label }} <span class="chip-count">{{ $count }}</span>
                        </button>
                    @endforeach
                </div>
                <p id="result-count" class="shrink-0 text-xs font-semibold text-orange-700 bg-orange-50 border border-orange-100 px-3 py-1.5 rounded-full" aria-live="polite"></p>
            </div>
        </section>

        <!-- GRID KATALOG -->
        @if($products->count() > 0)
            <div id="catalog-grid" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-4">
                @foreach($products as $product)
                    @php
                        $hasVideo = $product->video_review && $product->video_review !== '-';
                        $searchBlob = \Illuminate\Support\Str::lower(
                            $product->nama_barang . ' ' . ($product->user->name ?? '') . ' ' . ($product->titik_lokasi ?? '') . ' ' . $catLabel($product)
                        );
                        $sellerName = $product->user->name ?? 'Mahasiswa';
                    @endphp
                    <a
                        href="{{ route('mahasiswa.toko.show', $product->id) }}"
                        class="product-card spot group relative bg-white rounded-3xl ring-1 ring-orange-100 overflow-hidden shadow-sm hover:shadow-2xl hover:shadow-orange-300/40 hover:ring-orange-300 hover:-translate-y-2 transition-all duration-300 flex flex-col"
                        data-index="{{ $loop->index }}"
                        data-name="{{ \Illuminate\Support\Str::lower($product->nama_barang) }}"
                        data-price="{{ (int) $product->harga }}"
                        data-cat="{{ \Illuminate\Support\Str::lower($catLabel($product)) }}"
                        data-video="{{ $hasVideo ? '1' : '0' }}"
                        data-search="{{ $searchBlob }}"
                    >
                        <div class="card-img relative aspect-square bg-gradient-to-br from-orange-50 to-amber-50/60 overflow-hidden">
                            @if($product->foto)
                                <img
                                    src="{{ asset('storage/' . $product->foto) }}"
                                    alt="{{ $product->nama_barang }}"
                                    loading="lazy"
                                    class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"
                                >
                            @else
                                <div class="w-full h-full flex flex-col items-center justify-center text-orange-300 gap-1.5">
                                    <svg class="w-9 h-9" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <span class="text-[11px] text-stone-400 font-medium">Tidak ada foto</span>
                                </div>
                            @endif

                            <!-- gradient bawah saat hover -->
                            <div class="pointer-events-none absolute inset-x-0 bottom-0 h-20 bg-gradient-to-t from-orange-950/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>

                            <!-- badge kategori -->
                            <span class="absolute top-2.5 left-2.5 px-2.5 py-1 text-[10px] font-bold bg-white/95 backdrop-blur text-orange-600 rounded-full shadow-sm max-w-[75%] truncate ring-1 ring-orange-100">
                                {{ $catLabel($product) }}
                            </span>

                            <!-- badge video -->
                            @if($hasVideo)
                                <span class="absolute top-2.5 right-2.5 w-7 h-7 text-white rounded-full shadow-md inline-flex items-center justify-center bg-gradient-to-br from-orange-500 to-amber-500 ring-2 ring-white/60">
                                    <svg class="w-3.5 h-3.5 ml-0.5" fill="currentColor" viewBox="0 0 20 20"><path d="M6.3 2.841A1.5 1.5 0 004 4.11V15.89a1.5 1.5 0 002.3 1.269l9.344-5.89a1.5 1.5 0 000-2.538L6.3 2.84z"/></svg>
                                </span>
                            @endif

                            <!-- CTA hover -->
                            <div class="absolute inset-x-0 bottom-0 p-3 translate-y-full group-hover:translate-y-0 transition-transform duration-300 hidden sm:block">
                                <span class="flex items-center justify-center gap-1.5 w-full bg-white text-orange-600 text-xs font-bold py-2 rounded-full shadow-lg">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    Lihat detail
                                </span>
                            </div>
                        </div>

                        <div class="p-3.5 flex-1 flex flex-col justify-between gap-3 bg-white">
                            <div>
                                <h2 class="text-sm font-semibold text-stone-800 group-hover:text-orange-600 line-clamp-2 leading-snug transition-colors min-h-[2.5rem]">
                                    {{ $product->nama_barang }}
                                </h2>
                                <div class="flex items-baseline gap-1 mt-1.5">
                                    <span class="text-[11px] font-semibold text-orange-500/80">Rp</span>
                                    <span class="font-display text-base sm:text-lg font-extrabold text-orange-600 tabular-nums leading-none">
                                        {{ number_format($product->harga, 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>

                            <div class="pt-2.5 border-t border-orange-100 flex items-center justify-between gap-2 text-[11px] text-stone-500">
                                <div class="flex items-center gap-1.5 min-w-0">
                                    <span class="w-5 h-5 rounded-full bg-gradient-to-br from-orange-400 to-amber-500 text-white text-[9px] font-extrabold flex items-center justify-center shrink-0 shadow-sm">
                                        {{ strtoupper(mb_substr($sellerName, 0, 1)) }}
                                    </span>
                                    <span class="truncate">{{ $sellerName }}</span>
                                </div>
                                @if($product->titik_lokasi)
                                    <span class="inline-flex items-center gap-1 shrink-0 text-stone-400 max-w-[45%]">
                                        <svg class="w-3 h-3 text-amber-500/80 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                        <span class="truncate">{{ $product->titik_lokasi }}</span>
                                    </span>
                                @endif
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif

        <!-- KOSONG (dari server atau dari filter) -->
        <div id="empty-state" class="{{ $products->count() > 0 ? 'hidden' : '' }} relative overflow-hidden text-center py-16 px-6 bg-white rounded-3xl ring-1 ring-orange-100 shadow-sm">
            <div class="pointer-events-none absolute -top-24 -right-24 w-64 h-64 rounded-full bg-orange-100/60 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-24 -left-24 w-64 h-64 rounded-full bg-amber-100/60 blur-3xl"></div>
            <div class="relative">
                <div class="mx-auto w-16 h-16 rounded-2xl bg-gradient-to-br from-orange-100 to-amber-100 text-orange-500 flex items-center justify-center shadow-inner">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/></svg>
                </div>
                @if($products->count() === 0)
                    @if(request('search') || request('category'))
                        <p class="font-display text-lg font-bold text-stone-800 mt-4">Barang tidak ditemukan untuk "{{ request('search') }}".</p>
                        <p class="text-sm text-stone-500 mt-1">
                            Coba kata kunci lain atau
                            <a href="{{ route('mahasiswa.dashboard') }}" class="text-orange-600 hover:underline font-semibold">tampilkan semua barang</a>.
                        </p>
                    @else
                        <p class="font-display text-lg font-bold text-stone-800 mt-4">Belum ada barang yang dijual.</p>
                        <p class="text-sm text-stone-500 mt-1">Barang baru akan muncul di sini setelah disetujui admin.</p>
                    @endif
                @else
                    <p class="font-display text-lg font-bold text-stone-800 mt-4">Tidak ada barang yang cocok dengan saringanmu.</p>
                    <p class="text-sm text-stone-500 mt-1">Ubah kata kunci atau kategori, lalu coba lagi.</p>
                    <button type="button" id="clear-filters"
                        class="mt-5 px-5 py-2.5 rounded-full bg-gradient-to-r from-orange-500 to-amber-500 text-white text-sm font-bold shadow-md shadow-orange-300/50 hover:shadow-lg hover:-translate-y-0.5 transition-all cursor-pointer">
                        Hapus semua saringan
                    </button>
                @endif
            </div>
        </div>

        @if($products->count() > 0)
            <!-- PINDAH BATCH -->
            <div id="batch-nav" class="pt-3 pb-2 flex flex-col items-center justify-center gap-2.5">
                <button
                    type="button"
                    id="catalog-refresh-up-btn"
                    title="Tampilkan produk lainnya"
                    aria-label="Tampilkan produk lainnya"
                    class="w-14 h-14 rounded-full bg-gradient-to-br from-orange-400 via-orange-500 to-amber-600 hover:from-amber-400 hover:via-orange-500 hover:to-orange-600 text-white shadow-lg shadow-orange-300/60 hover:shadow-xl hover:scale-105 active:scale-95 flex items-center justify-center transition-all duration-300 cursor-pointer group disabled:opacity-40 disabled:pointer-events-none disabled:cursor-not-allowed"
                >
                    <svg id="catalog-refresh-up-icon" class="w-6 h-6 transition-transform duration-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 10l7-7m0 0l7 7m-7-7v18" />
                    </svg>
                </button>
                <div id="batch-dots" class="flex items-center gap-1.5" aria-hidden="true"></div>
                <span id="catalog-batch-info" class="text-xs text-stone-500 font-medium"></span>
            </div>
        @endif
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const grid = document.getElementById('catalog-grid');
            if (!grid) return;

            const PER_PAGE = 30;
            const cards = Array.from(grid.querySelectorAll('.product-card'));
            const input = document.getElementById('quick-filter');
            const sortSel = document.getElementById('sort-select');
            const videoBtn = document.getElementById('video-toggle');
            const chipsWrap = document.getElementById('category-chips');
            const countEl = document.getElementById('result-count');
            const emptyEl = document.getElementById('empty-state');
            const navEl = document.getElementById('batch-nav');
            const refreshBtn = document.getElementById('catalog-refresh-up-btn');
            const refreshIcon = document.getElementById('catalog-refresh-up-icon');
            const infoEl = document.getElementById('catalog-batch-info');
            const dotsEl = document.getElementById('batch-dots');

            const state = { q: '', cat: 'all', sort: 'default', video: false, page: 0, density: 'compact' };
            let rotation = 0;

            const gridClasses = {
                compact: 'grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-4',
                large: 'grid grid-cols-1 min-[480px]:grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-5'
            };

            const chipBase = 'chip shrink-0 inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-sm font-semibold transition-all cursor-pointer whitespace-nowrap ';
            const chipOn = 'bg-gradient-to-r from-orange-500 to-amber-500 text-white shadow-md shadow-orange-300/50';
            const chipOff = 'bg-orange-50 text-orange-700 hover:bg-orange-100';

            function paintChips() {
                chipsWrap.querySelectorAll('.chip').forEach(function (chip) {
                    const on = chip.dataset.cat === state.cat;
                    chip.className = chipBase + (on ? chipOn : chipOff);
                    chip.setAttribute('aria-pressed', on);
                    const count = chip.querySelector('.chip-count');
                    if (count) count.className = 'chip-count text-[11px] font-bold px-1.5 py-0.5 rounded-full ' + (on ? 'bg-white/25' : 'bg-white text-orange-600');
                });
                videoBtn.setAttribute('aria-pressed', state.video);
                videoBtn.className = 'shrink-0 inline-flex items-center gap-1.5 px-4 py-3 rounded-2xl text-sm font-semibold border transition-all cursor-pointer ' +
                    (state.video ? 'bg-gradient-to-r from-orange-500 to-amber-500 text-white border-transparent shadow-md shadow-orange-300/50' : 'border-orange-200 bg-orange-50/60 text-orange-700 hover:bg-orange-100');
                document.querySelectorAll('.density-btn').forEach(function (btn) {
                    const on = btn.dataset.density === state.density;
                    btn.className = 'density-btn w-9 h-9 rounded-xl flex items-center justify-center cursor-pointer transition-all ' +
                        (on ? 'bg-white text-orange-600 shadow-sm' : 'text-orange-400 hover:text-orange-600');
                });
            }

            function matches(card) {
                if (state.cat !== 'all' && card.dataset.cat !== state.cat) return false;
                if (state.video && card.dataset.video !== '1') return false;
                if (state.q) {
                    const words = state.q.split(/\s+/).filter(Boolean);
                    return words.every(function (w) { return card.dataset.search.indexOf(w) !== -1; });
                }
                return true;
            }

            function sorter() {
                switch (state.sort) {
                    case 'price-asc':  return (a, b) => Number(a.dataset.price) - Number(b.dataset.price);
                    case 'price-desc': return (a, b) => Number(b.dataset.price) - Number(a.dataset.price);
                    case 'name':       return (a, b) => a.dataset.name.localeCompare(b.dataset.name, 'id');
                    default:           return (a, b) => Number(a.dataset.index) - Number(b.dataset.index);
                }
            }

            function render(resetPage) {
                const list = cards.filter(matches).sort(sorter());
                const pages = Math.max(1, Math.ceil(list.length / PER_PAGE));
                state.page = resetPage ? 0 : state.page % pages;

                const visible = list.slice(state.page * PER_PAGE, (state.page + 1) * PER_PAGE);
                const shown = new Set(visible);

                grid.className = gridClasses[state.density];

                visible.forEach(function (card, i) {
                    card.classList.remove('hidden', 'card-in');
                    void card.offsetWidth;
                    card.style.animationDelay = Math.min(i, 14) * 30 + 'ms';
                    card.classList.add('card-in');
                    grid.appendChild(card);
                });
                cards.forEach(function (card) { if (!shown.has(card)) { card.classList.add('hidden'); grid.appendChild(card); } });

                const none = list.length === 0;
                emptyEl.classList.toggle('hidden', !none);
                grid.classList.toggle('hidden', none);
                navEl.classList.toggle('hidden', none);

                countEl.textContent = list.length === cards.length
                    ? cards.length + ' barang'
                    : list.length + ' dari ' + cards.length + ' barang';

                refreshBtn.disabled = pages <= 1;
                infoEl.textContent = pages > 1
                    ? 'Batch ' + (state.page + 1) + ' dari ' + pages + ' \u2022 Klik panah ke atas untuk produk lainnya'
                    : 'Semua barang sudah tampil';

                dotsEl.innerHTML = '';
                if (pages > 1) {
                    for (let i = 0; i < pages; i++) {
                        const dot = document.createElement('span');
                        dot.className = 'h-1.5 rounded-full transition-all duration-300 ' + (i === state.page ? 'w-6 bg-orange-500' : 'w-1.5 bg-orange-200');
                        dotsEl.appendChild(dot);
                    }
                }
                paintChips();
            }

            let timer;
            input.addEventListener('input', function () {
                clearTimeout(timer);
                timer = setTimeout(function () {
                    state.q = input.value.trim().toLowerCase();
                    render(true);
                }, 120);
            });

            chipsWrap.addEventListener('click', function (e) {
                const chip = e.target.closest('.chip');
                if (!chip) return;
                state.cat = chip.dataset.cat;
                render(true);
            });

            sortSel.addEventListener('change', function () { state.sort = sortSel.value; render(true); });
            videoBtn.addEventListener('click', function () { state.video = !state.video; render(true); });
            document.querySelectorAll('.density-btn').forEach(function (btn) {
                btn.addEventListener('click', function () { state.density = btn.dataset.density; render(false); });
            });

            const clearBtn = document.getElementById('clear-filters');
            if (clearBtn) {
                clearBtn.addEventListener('click', function () {
                    input.value = '';
                    sortSel.value = 'default';
                    Object.assign(state, { q: '', cat: 'all', sort: 'default', video: false });
                    render(true);
                });
            }

            document.addEventListener('keydown', function (e) {
                const typing = /^(input|textarea|select)$/i.test(document.activeElement.tagName);
                if (e.key === '/' && !typing) { e.preventDefault(); input.focus(); }
                if (e.key === 'Escape' && document.activeElement === input) {
                    input.value = ''; state.q = ''; input.blur(); render(true);
                }
            });

            refreshBtn.addEventListener('click', function () {
                rotation += 360;
                if (refreshIcon) refreshIcon.style.transform = 'rotate(' + rotation + 'deg)';
                state.page += 1;
                render(false);
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });

            grid.addEventListener('pointermove', function (e) {
                const card = e.target.closest('.product-card');
                if (!card) return;
                const r = card.getBoundingClientRect();
                card.style.setProperty('--mx', (e.clientX - r.left) + 'px');
                card.style.setProperty('--my', (e.clientY - r.top) + 'px');
            });

            if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                document.querySelectorAll('[data-countup]').forEach(function (el) {
                    const target = parseInt(el.dataset.countup, 10);
                    if (!target) return;
                    let start = null;
                    el.textContent = '0';
                    requestAnimationFrame(function step(ts) {
                        if (start === null) start = ts;
                        const p = Math.min((ts - start) / 800, 1);
                        el.textContent = Math.round(target * (1 - Math.pow(1 - p, 3)));
                        if (p < 1) requestAnimationFrame(step); else el.textContent = target;
                    });
                });
            }

            render(true);
        });
    </script>
@endpush