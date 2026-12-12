@extends('layouts.app')

@section('title', 'Katalog Barang - Jualin PCR')

@push('styles')
    <style>
        /* ===== Entrance & micro animations ===== */
        @keyframes cardIn {
            from { opacity: 0; transform: translateY(16px) scale(.97); }
            to   { opacity: 1; transform: none; }
        }
        .card-in { animation: cardIn .55s cubic-bezier(.22, 1, .36, 1) both; }

        @keyframes floaty {
            0%, 100% { transform: translateY(0) rotate(var(--r, 0deg)); }
            50%      { transform: translateY(-10px) rotate(var(--r, 0deg)); }
        }
        .floaty { animation: floaty 7s ease-in-out infinite; }

        @keyframes blob {
            0%, 100% { transform: translate(0, 0) scale(1); }
            50%      { transform: translate(22px, -14px) scale(1.08); }
        }
        .blob { animation: blob 14s ease-in-out infinite; }

        /* ===== Cursor spotlight on product cards ===== */
        .spot::after {
            content: ""; position: absolute; inset: 0; pointer-events: none; opacity: 0; z-index: 1;
            background: radial-gradient(320px circle at var(--mx, 50%) var(--my, 50%), rgba(251, 146, 60, .18), transparent 60%);
            transition: opacity .3s ease;
        }
        .spot:hover::after { opacity: 1; }

        /* ===== Shine sweep on card image ===== */
        .card-img::after {
            content: ""; position: absolute; inset: 0; pointer-events: none; z-index: 3;
            background: linear-gradient(120deg, transparent 40%, rgba(255,255,255,.5) 50%, transparent 60%);
            transform: translateX(-120%);
            transition: transform 1.1s cubic-bezier(.22,1,.36,1);
        }
        .product-card:hover .card-img::after { transform: translateX(120%); }

        /* ===== Grain & dot textures ===== */
        .grain::before {
            content: ""; position: absolute; inset: 0; pointer-events: none;
            opacity: .13; mix-blend-mode: overlay;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 240 240' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.85' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
        }
        .dots-w { background-image: radial-gradient(circle, rgba(255,255,255,.28) 1px, transparent 1px); background-size: 22px 22px; }

        /* ===== Chips scroll ===== */
        .chips-scroll { scrollbar-width: none; -ms-overflow-style: none; }
        .chips-scroll::-webkit-scrollbar { display: none; }

        .chip { letter-spacing: -.01em; }
        .chip-count { font-variant-numeric: tabular-nums; line-height: 1; }

        #result-count { font-variant-numeric: tabular-nums; }

        /* ===== Chip fade edges ===== */
        .chips-wrap { position: relative; }
        .chips-wrap::before, .chips-wrap::after {
            content: ""; position: absolute; top: 0; bottom: 0; width: 24px; pointer-events: none; z-index: 1;
        }
        .chips-wrap::before { left: 0; background: linear-gradient(to right, rgba(255,255,255,.98), transparent); }
        .chips-wrap::after  { right: 0; background: linear-gradient(to left,  rgba(255,255,255,.98), transparent); }

        /* ===== Custom Sort Dropdown ===== */
        .sort-menu {
            opacity: 0;
            transform: translateY(-6px) scale(.97);
            pointer-events: none;
            transition: opacity .2s cubic-bezier(.22,1,.36,1), transform .24s cubic-bezier(.22,1,.36,1);
        }
        .sort-menu.is-open {
            opacity: 1;
            transform: translateY(0) scale(1);
            pointer-events: auto;
        }

        /* ===== Hero parallax wrapper ===== */
        .hero-float-wrap {
            transition: transform .55s cubic-bezier(.22, 1, .36, 1);
            transform: translate(var(--px, 0), var(--py, 0));
            will-change: transform;
        }

        /* ===== Sticky filter dock ===== */
        .filter-dock { transition: box-shadow .35s ease, border-color .35s ease; }
        .filter-dock.is-stuck {
            box-shadow: 0 12px 40px -12px rgba(251, 146, 60, .35);
            border-color: rgba(251, 146, 60, .3);
        }

        /* ===== Batch progress bar ===== */
        #batch-progress { transition: width .45s cubic-bezier(.22,1,.36,1); }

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
        $heroProducts = $products->filter(fn ($p) => !empty($p->foto))->take(3);

        $sortOptions = [
            ['value' => 'default',    'label' => 'Urutan awal',    'icon' => 'M4 6h16M4 12h10M4 18h6'],
            ['value' => 'price-asc',  'label' => 'Harga termurah', 'icon' => 'M3 4h13M3 8h9m-9 4h6m4 0l4 4m0 0l4-4m-4 4V4'],
            ['value' => 'price-desc', 'label' => 'Harga termahal', 'icon' => 'M3 4h13M3 8h9m-9 4h9m5-4v12m0 0l-4-4m4 4l4-4'],
            ['value' => 'name',       'label' => 'Nama A–Z',       'icon' => 'M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129'],
        ];
    @endphp

    <div class="max-w-7xl mx-auto w-full space-y-6">

        {{-- ================= HERO ================= --}}
        <section id="hero-section"
            class="relative overflow-hidden rounded-[2.25rem] bg-gradient-to-br from-orange-600 via-orange-500 to-amber-500 text-white px-6 py-10 sm:px-10 sm:py-12 grain">
            <div class="pointer-events-none absolute inset-0">
                <div class="absolute -top-20 -right-16 w-80 h-80 rounded-full bg-amber-300/35 blur-3xl blob"></div>
                <div class="absolute -bottom-24 -left-16 w-80 h-80 rounded-full bg-orange-800/30 blur-3xl blob" style="animation-delay:-7s;"></div>
                <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[520px] h-[520px] rounded-full bg-amber-300/15 blur-3xl"></div>
                <div class="absolute inset-0 dots-w opacity-30"></div>
            </div>

            <div class="relative grid lg:grid-cols-[1.15fr,1fr] gap-8 lg:gap-12 items-center">
                {{-- Left: copy + stats --}}
                <div class="relative z-10">
                    <span class="inline-flex items-center gap-2 text-xs font-semibold bg-white/15 backdrop-blur ring-1 ring-white/25 px-3 py-1.5 rounded-full">
                        <span class="relative flex w-2 h-2">
                            <span class="absolute inset-0 rounded-full bg-amber-200 animate-ping"></span>
                            <span class="relative w-2 h-2 rounded-full bg-amber-100"></span>
                        </span>
                        Halo, {{ $firstName }}
                    </span>

                    <h1 class="font-display text-4xl sm:text-5xl lg:text-[3.25rem] font-extrabold tracking-tight mt-4 leading-[1.05]">
                        Cari elektronik<br>
                        <span class="relative inline-block">
                            <span class="relative z-10">berkualitas dari kampus.</span>
                            <span class="absolute inset-x-0 bottom-1.5 h-3 bg-amber-300/50 -skew-x-6 rounded"></span>
                        </span>
                    </h1>

                    <p class="text-sm sm:text-base text-orange-50/95 mt-4 leading-relaxed max-w-md">
                        Barang bekas pilihan dari sesama mahasiswa PCR — saring, urutkan, dan temukan dalam hitungan detik.
                    </p>

                    {{-- Stat cards --}}
                    <div class="mt-7 grid grid-cols-3 gap-2.5 sm:gap-3 max-w-md">
                        <div class="rounded-2xl bg-white/15 backdrop-blur ring-1 ring-white/30 px-3 py-2.5 sm:px-4 sm:py-3">
                            <div class="flex items-center gap-1.5 text-orange-50/90 text-[10px] sm:text-xs font-medium">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                <span>Barang</span>
                            </div>
                            <p class="font-display text-xl sm:text-2xl font-extrabold tabular-nums mt-1" data-countup="{{ $products->count() }}">{{ $products->count() }}</p>
                        </div>
                        <div class="rounded-2xl bg-white/15 backdrop-blur ring-1 ring-white/30 px-3 py-2.5 sm:px-4 sm:py-3">
                            <div class="flex items-center gap-1.5 text-orange-50/90 text-[10px] sm:text-xs font-medium">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5a1.99 1.99 0 011.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.99 1.99 0 013 12V7a4 4 0 014-4z"/></svg>
                                <span>Kategori</span>
                            </div>
                            <p class="font-display text-xl sm:text-2xl font-extrabold tabular-nums mt-1" data-countup="{{ $categoryCounts->count() }}">{{ $categoryCounts->count() }}</p>
                        </div>
                        <div class="rounded-2xl bg-white/15 backdrop-blur ring-1 ring-white/30 px-3 py-2.5 sm:px-4 sm:py-3">
                            <div class="flex items-center gap-1.5 text-orange-50/90 text-[10px] sm:text-xs font-medium">
                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path d="M6.3 2.841A1.5 1.5 0 004 4.11V15.89a1.5 1.5 0 002.3 1.269l9.344-5.89a1.5 1.5 0 000-2.538L6.3 2.84z"/></svg>
                                <span>Video</span>
                            </div>
                            <p class="font-display text-xl sm:text-2xl font-extrabold tabular-nums mt-1" data-countup="{{ $videoCount }}">{{ $videoCount }}</p>
                        </div>
                    </div>
                </div>
                {{-- Right: floating product previews --}}
                @if($heroProducts->count() > 0)
                    <div class="relative h-64 lg:h-80 hidden md:block">
                        <span class="absolute top-0 right-0 text-[10px] font-bold text-orange-100/90 uppercase tracking-widest z-40 pointer-events-none">
                            ✦ Produk terbaru
                        </span>

                        @php
                            $heroPositions = [
                                'top-2 left-2 lg:left-4 z-20',
                                'top-14 left-36 lg:left-48 z-10',
                                'bottom-0 left-16 lg:left-24 z-30',
                            ];
                            $heroRotations = ['-6deg', '3deg', '-2deg'];
                        @endphp

                        @foreach($heroProducts as $i => $hp)
                            <div class="hero-float-wrap absolute {{ $heroPositions[$i] ?? '' }}" style="--px:0px; --py:0px;">
                                <a href="{{ route('mahasiswa.toko.show', $hp->id) }}"
                                   class="hero-float floaty block w-36 lg:w-40 rounded-2xl bg-white/95 backdrop-blur ring-1 ring-white/60 shadow-2xl shadow-orange-900/30 overflow-hidden hover:ring-white hover:scale-[1.03] transition-all"
                                   style="--r: {{ $heroRotations[$i] ?? '0deg' }}; animation-delay: -{{ $i * 2.3 }}s;">
                                    <div class="aspect-square bg-orange-50 overflow-hidden">
                                        <img src="{{ asset('storage/' . $hp->foto) }}" alt="{{ $hp->nama_barang }}" loading="lazy" class="w-full h-full object-cover">
                                    </div>
                                    <div class="p-2.5">
                                        <p class="text-[10px] font-bold text-stone-800 truncate">{{ $hp->nama_barang }}</p>
                                        <p class="text-[11px] font-extrabold text-orange-600 mt-0.5 tabular-nums">Rp {{ number_format($hp->harga, 0, ',', '.') }}</p>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>

        {{-- ================= FILTER DOCK ================= --}}
        <section id="filter-dock"
            class="filter-dock sticky top-3 z-30 rounded-3xl bg-white/95 backdrop-blur-xl ring-1 ring-orange-100 shadow-lg shadow-orange-200/25 p-3 sm:p-4 space-y-3">
            <div class="flex flex-col md:flex-row gap-2.5">
                <div class="relative flex-1 group">
                    <svg class="w-5 h-5 absolute left-4 top-1/2 -translate-y-1/2 text-orange-400 pointer-events-none transition-colors duration-200 group-focus-within:text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/></svg>
                    <input id="quick-filter" type="search" autocomplete="off" placeholder="Cari barang, penjual, atau lokasi"
                        class="w-full pl-12 pr-16 py-3 text-sm bg-orange-50/60 border border-orange-200 rounded-2xl placeholder:text-stone-400 focus:bg-white focus:outline-none focus:ring-4 focus:ring-orange-200/70 focus:border-orange-500 transition-all">
                    <kbd class="hidden sm:flex absolute right-4 top-1/2 -translate-y-1/2 text-[11px] font-semibold text-stone-400 border border-stone-200 rounded-md px-1.5 py-0.5 bg-white items-center justify-center h-6 min-w-[22px]">/</kbd>
                </div>

                <div class="flex items-center gap-2">
                    {{-- Custom Dropdown Urutkan --}}
                    <div id="sort-dropdown" class="relative flex-1 md:flex-none">
                        <label for="sort-select" class="sr-only">Urutkan</label>
                        <select id="sort-select" class="sr-only" tabindex="-1" aria-hidden="true">
                            @foreach($sortOptions as $opt)
                                <option value="{{ $opt['value'] }}">{{ $opt['label'] }}</option>
                            @endforeach
                        </select>

                        <button type="button" id="sort-trigger" aria-haspopup="listbox" aria-expanded="false" aria-controls="sort-menu"
                            class="w-full md:min-w-[184px] inline-flex items-center justify-between gap-2.5 px-4 py-3 text-sm font-semibold text-stone-700 bg-orange-50/60 hover:bg-orange-100/70 border border-orange-200 rounded-2xl focus:bg-white focus:outline-none focus:ring-4 focus:ring-orange-200/70 focus:border-orange-500 transition-all cursor-pointer">
                            <span class="inline-flex items-center gap-2 min-w-0">
                                <svg class="w-4 h-4 text-orange-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h13M3 8h9m-9 4h6m4 0l4 4m0 0l4-4m-4 4V4"/>
                                </svg>
                                <span id="sort-label" class="truncate">Urutan awal</span>
                            </span>
                            <svg id="sort-chevron" class="w-4 h-4 text-orange-500 shrink-0 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                        <div id="sort-menu" role="listbox" aria-label="Urutkan produk"
                             class="sort-menu absolute left-0 right-0 md:left-auto md:right-0 md:w-56 mt-2 p-1.5 rounded-2xl bg-white/95 backdrop-blur-xl ring-1 ring-orange-200/80 shadow-xl shadow-orange-950/10 z-40">
                            @foreach($sortOptions as $idx => $opt)
                                @php $isDefault = $idx === 0; @endphp
                                <button type="button" role="option" data-sort-value="{{ $opt['value'] }}" data-sort-label="{{ $opt['label'] }}"
                                        aria-selected="{{ $isDefault ? 'true' : 'false' }}"
                                        class="sort-option w-full flex items-center justify-between gap-2.5 px-3 py-2.5 rounded-xl text-left text-sm transition-colors cursor-pointer {{ $isDefault ? 'bg-orange-50 text-orange-600 font-bold' : 'text-stone-700 font-medium hover:bg-orange-50/70 hover:text-orange-700' }}">
                                    <span class="inline-flex items-center gap-2.5 min-w-0">
                                        <svg class="sort-opt-icon w-4 h-4 shrink-0 {{ $isDefault ? 'text-orange-500' : 'text-stone-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $opt['icon'] }}"/>
                                        </svg>
                                        <span class="truncate">{{ $opt['label'] }}</span>
                                    </span>
                                    <svg class="sort-check w-4 h-4 text-orange-500 shrink-0 {{ $isDefault ? '' : 'opacity-0' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                    </svg>
                                </button>
                            @endforeach
                        </div>
                    </div>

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
                <div class="chips-wrap flex-1 min-w-0">
                    <div id="category-chips" class="chips-scroll flex gap-2 overflow-x-auto -mx-1 px-1 py-0.5" role="group" aria-label="Kategori">
                        <button type="button" data-cat="all" class="chip">Semua <span class="chip-count">{{ $products->count() }}</span></button>
                        @foreach($categoryCounts as $label => $count)
                            <button type="button" data-cat="{{ \Illuminate\Support\Str::lower($label) }}" class="chip">
                                {{ $label }} <span class="chip-count">{{ $count }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>
                <div class="shrink-0 flex items-center gap-2">
                    @if(request('search') || request('category'))
                        <a href="{{ route('mahasiswa.dashboard') }}"
                           title="Hapus filter pencarian"
                           class="inline-flex items-center gap-1.5 text-xs font-bold text-orange-600 bg-orange-50 hover:bg-orange-100 border border-orange-200 px-3 py-1.5 rounded-full transition-colors">
                            <span>{{ request('search') ?: 'Reset' }}</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                        </a>
                    @endif
                    <p id="result-count" class="text-xs font-semibold text-orange-700 bg-orange-50 border border-orange-100 px-3 py-1.5 rounded-full" aria-live="polite"></p>
                </div>
            </div>
        </section>

        {{-- ================= GRID ================= --}}
        @if($products->count() > 0)
            <div id="catalog-grid" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-4">
                @foreach($products as $product)
                    @php
                        $hasVideo = $product->video_review && $product->video_review !== '-';
                        $tagsText = $product->tags
                            ->map(fn ($t) => $t->name . ' #' . $t->name)
                            ->implode(' ');
                        $searchBlob = \Illuminate\Support\Str::lower(
                            $product->nama_barang . ' ' .
                            ($product->user->name ?? '') . ' ' .
                            ($product->titik_lokasi ?? '') . ' ' .
                            $catLabel($product) . ' ' .
                            $tagsText . ' ' .
                            ($product->deskripsi ?? '')
                        );
                        $sellerName = $product->user->name ?? 'Mahasiswa';                        $sellerAvatar = !empty($product->user->avatar ?? null)
                            ? asset('storage/' . $product->user->avatar)
                            : null;
                    @endphp
                    <a
                        href="{{ route('mahasiswa.toko.show', $product->id) }}"
                        class="product-card spot group relative bg-white rounded-3xl ring-1 ring-orange-100 overflow-hidden shadow-sm hover:shadow-2xl hover:shadow-orange-300/50 hover:ring-orange-300 hover:-translate-y-1.5 transition-all duration-300 flex flex-col"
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

                            <div class="pointer-events-none absolute inset-x-0 bottom-0 h-20 bg-gradient-to-t from-orange-950/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300" style="z-index:2;"></div>

                            <span class="absolute top-2.5 left-2.5 px-2.5 py-1 text-[10px] font-bold bg-white/95 backdrop-blur text-orange-600 rounded-full shadow-sm max-w-[75%] truncate ring-1 ring-orange-100" style="z-index:4;">
                                {{ $catLabel($product) }}
                            </span>

                            @if($hasVideo)
                                <span class="absolute top-2.5 right-2.5 w-7 h-7 text-white rounded-full shadow-md inline-flex items-center justify-center bg-gradient-to-br from-orange-500 to-amber-500 ring-2 ring-white/60" style="z-index:4;">
                                    <svg class="w-3.5 h-3.5 ml-0.5" fill="currentColor" viewBox="0 0 20 20"><path d="M6.3 2.841A1.5 1.5 0 004 4.11V15.89a1.5 1.5 0 002.3 1.269l9.344-5.89a1.5 1.5 0 000-2.538L6.3 2.84z"/></svg>
                                </span>
                            @endif

                            <div class="absolute inset-x-0 bottom-0 p-3 translate-y-full group-hover:translate-y-0 transition-transform duration-300 hidden sm:block" style="z-index:4;">
                                <span class="flex items-center justify-center gap-1.5 w-full bg-white text-orange-600 text-xs font-bold py-2 rounded-full shadow-lg">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    Lihat detail
                                </span>
                            </div>
                        </div>

                        <div class="p-3.5 flex-1 flex flex-col justify-between gap-3 bg-white relative z-1">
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
                                    @if($sellerAvatar)
                                        <img src="{{ $sellerAvatar }}" alt="{{ $sellerName }}" loading="lazy"
                                             class="w-5 h-5 rounded-full object-cover shrink-0 ring-1 ring-orange-200 shadow-sm">
                                    @else
                                        <span class="w-5 h-5 rounded-full bg-gradient-to-br from-orange-400 to-amber-500 text-white text-[9px] font-extrabold flex items-center justify-center shrink-0 shadow-sm">
                                            {{ strtoupper(mb_substr($sellerName, 0, 1)) }}
                                        </span>
                                    @endif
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

        {{-- ================= EMPTY STATE ================= --}}
        <div id="empty-state" class="{{ $products->count() > 0 ? 'hidden' : '' }} relative overflow-hidden text-center py-16 px-6 bg-white rounded-3xl ring-1 ring-orange-100 shadow-sm">
            <div class="pointer-events-none absolute -top-24 -right-24 w-64 h-64 rounded-full bg-orange-100/60 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-24 -left-24 w-64 h-64 rounded-full bg-amber-100/60 blur-3xl"></div>
            <div class="relative">
                <div class="mx-auto w-16 h-16 rounded-2xl bg-gradient-to-br from-orange-100 to-amber-100 text-orange-500 flex items-center justify-center shadow-inner floaty" style="--r: 0deg;">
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

        {{-- ================= BATCH NAV ================= --}}
        @if($products->count() > 0)
            <div id="batch-nav" class="pt-3 pb-2 flex flex-col items-center justify-center gap-3">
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

                <div class="w-40 h-1 rounded-full bg-orange-100 overflow-hidden" aria-hidden="true">
                    <div id="batch-progress" class="h-full w-full bg-gradient-to-r from-orange-500 to-amber-500 rounded-full"></div>
                </div>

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
            const sortDropdown = document.getElementById('sort-dropdown');
            const sortTrigger = document.getElementById('sort-trigger');
            const sortMenu = document.getElementById('sort-menu');
            const sortLabel = document.getElementById('sort-label');
            const sortChevron = document.getElementById('sort-chevron');
            const sortOptions = Array.from(document.querySelectorAll('.sort-option'));
            const videoBtn = document.getElementById('video-toggle');
            const chipsWrap = document.getElementById('category-chips');
            const countEl = document.getElementById('result-count');
            const emptyEl = document.getElementById('empty-state');
            const navEl = document.getElementById('batch-nav');
            const refreshBtn = document.getElementById('catalog-refresh-up-btn');
            const refreshIcon = document.getElementById('catalog-refresh-up-icon');
            const infoEl = document.getElementById('catalog-batch-info');
            const dotsEl = document.getElementById('batch-dots');
            const progressEl = document.getElementById('batch-progress');

            const state = { q: '', cat: 'all', sort: 'default', video: false, page: 0, density: 'compact' };
            let rotation = 0;

            function toggleSortMenu(forceState) {
                if (!sortMenu || !sortTrigger) return;
                const open = typeof forceState === 'boolean' ? forceState : !sortMenu.classList.contains('is-open');
                sortMenu.classList.toggle('is-open', open);
                sortTrigger.setAttribute('aria-expanded', open);
                sortTrigger.classList.toggle('bg-white', open);
                sortTrigger.classList.toggle('ring-4', open);
                sortTrigger.classList.toggle('ring-orange-200/70', open);
                sortTrigger.classList.toggle('border-orange-500', open);
                if (sortChevron) sortChevron.style.transform = open ? 'rotate(180deg)' : 'rotate(0deg)';
            }

            function setSortOption(value, shouldRender) {
                state.sort = value;
                if (sortSel) sortSel.value = value;

                sortOptions.forEach(function (opt) {
                    const active = opt.dataset.sortValue === value;
                    opt.setAttribute('aria-selected', active);
                    opt.className = 'sort-option w-full flex items-center justify-between gap-2.5 px-3 py-2.5 rounded-xl text-left text-sm transition-colors cursor-pointer ' +
                        (active ? 'bg-orange-50 text-orange-600 font-bold' : 'text-stone-700 font-medium hover:bg-orange-50/70 hover:text-orange-700');

                    const icon = opt.querySelector('.sort-opt-icon');
                    if (icon) {
                        icon.classList.toggle('text-orange-500', active);
                        icon.classList.toggle('text-stone-400', !active);
                    }
                    const check = opt.querySelector('.sort-check');
                    if (check) check.classList.toggle('opacity-0', !active);

                    if (active && sortLabel) sortLabel.textContent = opt.dataset.sortLabel;
                });

                toggleSortMenu(false);
                if (shouldRender) render(true);
            }

            if (sortTrigger) {
                sortTrigger.addEventListener('click', function (e) {
                    e.stopPropagation();
                    toggleSortMenu();
                });
            }

            sortOptions.forEach(function (opt) {
                opt.addEventListener('click', function () {
                    setSortOption(opt.dataset.sortValue, true);
                });
            });

            document.addEventListener('click', function (e) {
                if (sortDropdown && !sortDropdown.contains(e.target)) {
                    toggleSortMenu(false);
                }
            });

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
                    card.style.animationDelay = Math.min(i, 18) * 28 + 'ms';
                    card.classList.add('card-in');
                    grid.appendChild(card);
                });
                cards.forEach(function (card) { if (!shown.has(card)) { card.classList.add('hidden'); grid.appendChild(card); } });

                const none = list.length === 0;
                emptyEl.classList.toggle('hidden', !none);
                grid.classList.toggle('hidden', none);
                if (navEl) navEl.classList.toggle('hidden', none);

                countEl.textContent = list.length === cards.length
                    ? cards.length + ' barang'
                    : list.length + ' dari ' + cards.length + ' barang';

                if (refreshBtn) refreshBtn.disabled = pages <= 1;
                if (infoEl) infoEl.textContent = pages > 1
                    ? 'Batch ' + (state.page + 1) + ' dari ' + pages + ' \u2022 Klik panah ke atas untuk produk lainnya'
                    : 'Semua barang sudah tampil';

                if (progressEl) progressEl.style.width = pages > 1 ? (((state.page + 1) / pages) * 100) + '%' : '100%';

                if (dotsEl) {
                    dotsEl.innerHTML = '';
                    if (pages > 1) {
                        for (let i = 0; i < pages; i++) {
                            const dot = document.createElement('span');
                            dot.className = 'h-1.5 rounded-full transition-all duration-300 ' + (i === state.page ? 'w-6 bg-orange-500' : 'w-1.5 bg-orange-200');
                            dotsEl.appendChild(dot);
                        }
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

            sortSel.addEventListener('change', function () { setSortOption(sortSel.value, true); });
            videoBtn.addEventListener('click', function () { state.video = !state.video; render(true); });
            document.querySelectorAll('.density-btn').forEach(function (btn) {
                btn.addEventListener('click', function () { state.density = btn.dataset.density; render(false); });
            });

            const clearBtn = document.getElementById('clear-filters');
            if (clearBtn) {
                clearBtn.addEventListener('click', function () {
                    input.value = '';
                    setSortOption('default', false);
                    Object.assign(state, { q: '', cat: 'all', sort: 'default', video: false });
                    render(true);
                });
            }

            document.addEventListener('keydown', function (e) {
                const typing = /^(input|textarea|select)$/i.test(document.activeElement.tagName);
                if (e.key === '/' && !typing) { e.preventDefault(); input.focus(); }
                if (e.key === 'Escape') {
                    toggleSortMenu(false);
                    if (document.activeElement === input) {
                        input.value = ''; state.q = ''; input.blur(); render(true);
                    }
                }
            });

            if (refreshBtn) {
                refreshBtn.addEventListener('click', function () {
                    rotation += 360;
                    if (refreshIcon) refreshIcon.style.transform = 'rotate(' + rotation + 'deg)';
                    state.page += 1;
                    render(false);
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                });
            }

            // Cursor spotlight on product cards
            grid.addEventListener('pointermove', function (e) {
                const card = e.target.closest('.product-card');
                if (!card) return;
                const r = card.getBoundingClientRect();
                card.style.setProperty('--mx', (e.clientX - r.left) + 'px');
                card.style.setProperty('--my', (e.clientY - r.top) + 'px');
            });

            // Hero parallax on floating previews
            const hero = document.getElementById('hero-section');
            const heroWraps = hero ? hero.querySelectorAll('.hero-float-wrap') : [];
            if (hero && heroWraps.length && window.matchMedia('(hover: hover)').matches) {
                hero.addEventListener('mousemove', function (e) {
                    const rect = hero.getBoundingClientRect();
                    const cx = (e.clientX - rect.left) / rect.width - 0.5;
                    const cy = (e.clientY - rect.top) / rect.height - 0.5;
                    heroWraps.forEach(function (wrap, i) {
                        const depth = (i + 1) * 12;
                        wrap.style.setProperty('--px', (cx * depth) + 'px');
                        wrap.style.setProperty('--py', (cy * depth) + 'px');
                    });
                });
                hero.addEventListener('mouseleave', function () {
                    heroWraps.forEach(function (wrap) {
                        wrap.style.setProperty('--px', '0px');
                        wrap.style.setProperty('--py', '0px');
                    });
                });
            }

            // Sticky filter dock shadow state
            const filterDock = document.getElementById('filter-dock');
            if (filterDock) {
                const onScroll = function () {
                    const r = filterDock.getBoundingClientRect();
                    filterDock.classList.toggle('is-stuck', r.top <= 12 && r.bottom > 0);
                };
                window.addEventListener('scroll', onScroll, { passive: true });
                onScroll();
            }

            // Count-up numbers in hero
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