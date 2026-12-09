@extends('layouts.app')

@section('title', 'Toko Saya - Jualin PCR')

@push('styles')
<style>
    @keyframes popIn { from { opacity: 0; transform: translateY(12px) scale(.98); } to { opacity: 1; transform: none; } }
    .pop-in { animation: popIn .45s cubic-bezier(.22,1,.36,1) both; }

    .grain::before {
        content: ""; position: absolute; inset: 0; pointer-events: none;
        opacity: .1; mix-blend-mode: overlay;
        background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 240 240' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.85' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
    }
    .dots-w { background-image: radial-gradient(circle, rgba(255,255,255,.30) 1px, transparent 1px); background-size: 20px 20px; }

    #shop-confirm.open #shop-confirm-box,
    #status-confirm.open #status-confirm-box { opacity: 1; transform: none; }

    .card-shine::after {
        content: ""; position: absolute; inset: 0; pointer-events: none; z-index: 2;
        background: linear-gradient(120deg, transparent 40%, rgba(255,255,255,.35) 50%, transparent 60%);
        transform: translateX(-120%);
        transition: transform .9s cubic-bezier(.22,1,.36,1);
    }
    .shop-card:hover .card-shine::after { transform: translateX(120%); }

    /* ── Filter chips ───────────────────────────── */
    .stat-tile {
        position: relative;
        border: 1px solid #fed7aa;
        background: #fff;
        -webkit-tap-highlight-color: transparent;
        transition: transform .25s cubic-bezier(.22,1,.36,1),
                    box-shadow .25s,
                    border-color .25s;
    }
    .stat-tile::before {
        content: "";
        position: absolute;
        inset: -1px;
        border-radius: inherit;
        opacity: 0;
        transition: opacity .25s;
        pointer-events: none;
        z-index: 0;
    }
    .stat-tile > * { position: relative; z-index: 1; }

    .stat-tile:not(.is-active):hover {
        border-color: #fdba74;
        transform: translateY(-1px);
        box-shadow: 0 8px 16px -6px rgba(249,115,22,.18);
    }
    .stat-tile:not(.is-active):active {
        transform: translateY(0) scale(.97);
    }

    .stat-tile .stat-icon,
    .stat-tile .stat-label,
    .stat-tile .stat-count { transition: color .2s, background-color .2s; }

    .stat-tile.is-active {
        border-color: transparent;
        box-shadow: 0 10px 22px -6px var(--chip-glow),
                    0 2px 4px -1px rgba(0,0,0,.06);
    }
    .stat-tile.is-active::before { opacity: 1; }
    .stat-tile.is-active .stat-icon,
    .stat-tile.is-active .stat-label { color: #fff; }
    .stat-tile.is-active .stat-count {
        background: rgba(255,255,255,.22);
        color: #fff;
    }

    .stat-tile[data-filter="all"]      { --chip-glow: rgba(249,115,22,.45); }
    .stat-tile[data-filter="approved"] { --chip-glow: rgba(16,185,129,.45); }
    .stat-tile[data-filter="pending"]  { --chip-glow: rgba(251,191,36,.45); }
    .stat-tile[data-filter="rejected"] { --chip-glow: rgba(239,68,68,.45); }
    .stat-tile[data-filter="other"]    { --chip-glow: rgba(120,113,108,.45); }

    .stat-tile[data-filter="all"]::before      { background: linear-gradient(135deg, #f97316, #f59e0b); }
    .stat-tile[data-filter="approved"]::before { background: linear-gradient(135deg, #10b981, #14b8a6); }
    .stat-tile[data-filter="pending"]::before  { background: linear-gradient(135deg, #fbbf24, #f59e0b); }
    .stat-tile[data-filter="rejected"]::before { background: linear-gradient(135deg, #ef4444, #f43f5e); }
    .stat-tile[data-filter="other"]::before    { background: linear-gradient(135deg, #78716c, #57534e); }

    .stat-tile[data-filter="pending"].is-active .stat-icon,
    .stat-tile[data-filter="pending"].is-active .stat-label { color: #451a03; }
    .stat-tile[data-filter="pending"].is-active .stat-count {
        background: rgba(69,26,3,.18);
        color: #451a03;
    }

    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    .no-scrollbar::-webkit-scrollbar { display: none; }

    @media (prefers-reduced-motion: reduce) {
        *, *::before, *::after { animation: none !important; transition: none !important; }
    }
</style>
@endpush

@section('content')
@php
    $groupOf = function ($status) {
        if (in_array($status, ['approved', 'tersedia'], true)) return 'approved';
        if ($status === 'pending') return 'pending';
        if ($status === 'rejected') return 'rejected';
        return 'other';
    };
    $counts = ['approved' => 0, 'pending' => 0, 'rejected' => 0, 'other' => 0];
    foreach ($products as $p) { $counts[$groupOf($p->status)]++; }

    $stats = [
        ['key' => 'all',      'label' => 'Semua',     'count' => $products->count(),     'text' => 'text-orange-600',  'bg' => 'bg-orange-50',
         'icon' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4'],
        ['key' => 'approved', 'label' => 'Disetujui', 'count' => $counts['approved'],   'text' => 'text-emerald-600', 'bg' => 'bg-emerald-50',
         'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
        ['key' => 'pending',  'label' => 'Menunggu',  'count' => $counts['pending'],    'text' => 'text-amber-600',   'bg' => 'bg-amber-50',
         'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
        ['key' => 'rejected', 'label' => 'Ditolak',   'count' => $counts['rejected'],   'text' => 'text-red-600',     'bg' => 'bg-red-50',
         'icon' => 'M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z'],
        ['key' => 'other',    'label' => 'Terjual',   'count' => $counts['other'],      'text' => 'text-stone-600',   'bg' => 'bg-stone-50',
         'icon' => 'M5 13l4 4L19 7'],
    ];
@endphp

<div class="max-w-7xl mx-auto space-y-6">

    <!-- Banner -->
    <section class="relative overflow-hidden rounded-[2rem] bg-gradient-to-br from-orange-500 via-orange-500 to-amber-500 text-white px-6 py-8 sm:px-10 sm:py-10 grain">
        <div class="pointer-events-none absolute inset-0 dots-w opacity-40"></div>
        <div class="pointer-events-none absolute -right-16 -top-20 w-72 h-72 rounded-full bg-amber-200/40 blur-3xl"></div>
        <div class="pointer-events-none absolute -left-10 -bottom-24 w-64 h-64 rounded-full bg-orange-700/25 blur-3xl"></div>

        <div class="relative flex flex-col sm:flex-row sm:items-end sm:justify-between gap-5">
            <div>
                <p class="inline-flex items-center gap-2 text-xs font-semibold bg-white/15 backdrop-blur ring-1 ring-white/25 px-3 py-1.5 rounded-full">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9l1.5-4.5A2 2 0 016.4 3h11.2a2 2 0 011.9 1.5L21 9M3 9h18M4 9v10a2 2 0 002 2h12a2 2 0 002-2V9M9 21v-6h6v6"/></svg>
                    Toko saya
                </p>
                <h1 class="font-display text-3xl sm:text-4xl font-extrabold tracking-tight mt-3 leading-tight">
                    Kelola
                    <span class="relative inline-block">
                        <span class="relative z-10">daganganmu.</span>
                        <span class="absolute inset-x-0 bottom-1 h-2.5 bg-amber-300/45 -skew-x-6 rounded"></span>
                    </span>
                </h1>
                <p class="text-sm text-orange-50/95 mt-2 max-w-md">Daftar barang elektronik yang sedang kamu iklankan di kampus.</p>
            </div>
            <a href="{{ route('mahasiswa.toko.create') }}"
               class="self-start sm:self-auto inline-flex items-center gap-2 px-6 py-3 rounded-full bg-white text-orange-600 text-sm font-bold shadow-xl shadow-orange-900/20 hover:-translate-y-0.5 hover:shadow-2xl transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"/></svg>
                Tambah barang baru
            </a>
        </div>
    </section>

    @if(session('success'))
        <div data-autodismiss class="flex items-start gap-3 p-4 bg-emerald-50 ring-1 ring-emerald-200 text-emerald-800 rounded-2xl text-sm font-medium transition-all duration-500">
            <svg class="w-5 h-5 shrink-0 text-emerald-500 mt-px" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
            <span class="flex-1">{{ session('success') }}</span>
            <button type="button" data-dismiss class="text-emerald-500 hover:text-emerald-700 cursor-pointer" aria-label="Tutup">&times;</button>
        </div>
    @endif

    @if($products->isEmpty())
        <div class="relative overflow-hidden bg-white ring-1 ring-orange-100 rounded-[2rem] px-6 py-16 text-center shadow-sm">
            <div class="pointer-events-none absolute -top-32 -right-32 w-96 h-96 rounded-full bg-orange-100/60 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-32 -left-32 w-96 h-96 rounded-full bg-amber-100/60 blur-3xl"></div>
            <div class="relative">
                <div class="w-20 h-20 mx-auto mb-5 rounded-3xl bg-gradient-to-br from-orange-400 via-orange-500 to-amber-500 text-white flex items-center justify-center shadow-lg shadow-orange-300/50 -rotate-3">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 9l1.5-4.5A2 2 0 016.4 3h11.2a2 2 0 011.9 1.5L21 9M3 9h18M4 9v10a2 2 0 002 2h12a2 2 0 002-2V9M9 21v-6h6v6"/></svg>
                </div>
                <h2 class="font-display text-2xl font-extrabold text-stone-900">Belum ada barang yang dijual</h2>
                <p class="text-sm text-stone-500 mt-1.5 mb-6 max-w-md mx-auto">Mulai dengan menambahkan barang elektronik pertamamu dan biarkan teman-teman kampus menemukannya.</p>
                <a href="{{ route('mahasiswa.toko.create') }}" class="inline-flex items-center gap-2 px-7 py-3 rounded-full bg-gradient-to-r from-orange-500 to-amber-500 text-white text-sm font-bold shadow-lg shadow-orange-300/50 hover:-translate-y-0.5 transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"/></svg>
                    Tambah barang baru
                </a>
            </div>
        </div>
    @else
        <!-- Filter chips -->
        <div class="no-scrollbar flex items-center gap-2 overflow-x-auto pb-1 -mx-1 px-1 sm:flex-wrap sm:overflow-visible"
             role="group" aria-label="Filter status">
            @foreach($stats as $stat)
                <button type="button" data-filter="{{ $stat['key'] }}" aria-pressed="false"
                    class="stat-tile pop-in shrink-0 inline-flex items-center gap-2 pl-3 pr-2 py-2 rounded-full cursor-pointer"
                    style="animation-delay: {{ $loop->index * 50 }}ms">
                    <span class="stat-icon w-5 h-5 {{ $stat['text'] }} flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="{{ $stat['icon'] }}"/>
                        </svg>
                    </span>
                    <span class="stat-label text-[13px] font-bold text-stone-600 whitespace-nowrap">{{ $stat['label'] }}</span>
                    <span class="stat-count min-w-[1.75rem] h-6 px-1.5 rounded-full {{ $stat['bg'] }} {{ $stat['text'] }} text-[11px] font-extrabold tabular-nums flex items-center justify-center">
                        {{ $stat['count'] }}
                    </span>
                </button>
            @endforeach
        </div>

        <!-- Search -->
        <div class="relative">
            <svg class="w-5 h-5 absolute left-4 top-1/2 -translate-y-1/2 text-orange-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/></svg>
            <input id="shop-search" type="search" autocomplete="off" placeholder="Cari nama barang, kategori, atau lokasi"
                class="w-full pl-12 pr-4 py-3.5 text-sm bg-white ring-1 ring-orange-100 rounded-full placeholder:text-stone-400 focus:outline-none focus:ring-4 focus:ring-orange-200/70 focus:border-orange-300 transition-all shadow-sm">
        </div>

        <!-- Grid (compact) -->
        <div id="shop-grid" class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-2.5 sm:gap-3 lg:gap-4">
            @foreach($products as $product)
                @php
                    $group  = $groupOf($product->status);
                    $catName = $product->category->nama_kategori ?? '-';
                    $isSold = $product->status === 'terjual';
                @endphp
                <article class="shop-card pop-in group bg-white ring-1 ring-orange-100 rounded-2xl overflow-hidden shadow-sm hover:shadow-lg hover:shadow-orange-200/50 hover:ring-orange-300 hover:-translate-y-0.5 transition-all duration-300 flex flex-col"
                         style="animation-delay: {{ min($loop->index, 8) * 50 }}ms"
                         data-group="{{ $group }}"
                         data-search="{{ \Illuminate\Support\Str::lower($product->nama_barang . ' ' . $catName . ' ' . $product->titik_lokasi) }}">

                    <div class="card-shine relative aspect-square bg-gradient-to-br from-orange-50 to-amber-50/60 overflow-hidden">
                        @if($product->foto)
                            <img src="{{ asset('storage/' . $product->foto) }}" alt="{{ $product->nama_barang }}" loading="lazy"
                                 class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105 {{ $group === 'rejected' || $isSold ? 'grayscale-[.35]' : '' }}">
                        @else
                            <div class="w-full h-full flex flex-col items-center justify-center text-orange-300 text-[10px] font-semibold gap-1">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <span>Tanpa foto</span>
                            </div>
                        @endif

                        @if($group === 'approved')
                            <span class="absolute top-2 left-2 inline-flex items-center gap-0.5 px-1.5 py-0.5 text-[9px] font-bold rounded-full bg-emerald-500 text-white shadow-md ring-1 ring-white/40">
                                <svg class="w-2 h-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3.5" d="M5 13l4 4L19 7"/></svg>
                                Disetujui
                            </span>
                        @elseif($group === 'pending')
                            <span class="absolute top-2 left-2 inline-flex items-center gap-0.5 px-1.5 py-0.5 text-[9px] font-bold rounded-full bg-amber-400 text-amber-950 shadow-md ring-1 ring-white/40">
                                <span class="w-1 h-1 rounded-full bg-amber-900 animate-pulse"></span>
                                Menunggu
                            </span>
                        @elseif($group === 'rejected')
                            <span class="absolute top-2 left-2 inline-flex items-center gap-0.5 px-1.5 py-0.5 text-[9px] font-bold rounded-full bg-red-500 text-white shadow-md ring-1 ring-white/40">
                                <svg class="w-2 h-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3.5" d="M6 18L18 6M6 6l12 12"/></svg>
                                Ditolak
                            </span>
                        @else
                            <span class="absolute top-2 left-2 inline-flex items-center gap-0.5 px-1.5 py-0.5 text-[9px] font-bold rounded-full bg-stone-700 text-white shadow-md ring-1 ring-white/40">
                                <svg class="w-2 h-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3.5" d="M5 13l4 4L19 7"/></svg>
                                {{ ucfirst($product->status) }}
                            </span>
                        @endif

                        <span class="absolute top-2 right-2 px-1.5 py-0.5 text-[9px] font-bold bg-white/95 backdrop-blur text-orange-600 rounded-full shadow-sm max-w-[50%] truncate ring-1 ring-orange-100">{{ $catName }}</span>
                    </div>

                    <div class="p-2.5 sm:p-3 flex-1 flex flex-col gap-2">
                        <div class="min-w-0">
                            <h2 class="text-[13px] sm:text-sm font-bold text-stone-900 line-clamp-2 leading-snug group-hover:text-orange-700 transition-colors">{{ $product->nama_barang }}</h2>
                            <div class="flex items-baseline gap-0.5 mt-1">
                                <span class="text-[9px] font-semibold text-orange-500/80">Rp</span>
                                <span class="font-display text-base sm:text-lg font-extrabold text-orange-600 tabular-nums leading-none">{{ number_format($product->harga, 0, ',', '.') }}</span>
                            </div>
                            <p class="flex items-center gap-1 text-[10px] sm:text-[11px] text-stone-500 mt-1 truncate">
                                <svg class="w-3 h-3 text-amber-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <span class="truncate">{{ $product->titik_lokasi }}</span>
                            </p>
                        </div>

                        @if($group === 'pending')
                            <div class="p-1.5 rounded-lg bg-amber-50 ring-1 ring-amber-200 text-[10px] sm:text-[11px] text-amber-800 leading-relaxed">
                                Menunggu konfirmasi Super Admin.
                            </div>
                        @elseif($group === 'rejected')
                            <div class="p-1.5 rounded-lg bg-red-50 ring-1 ring-red-200 text-[10px] sm:text-[11px] text-red-800 space-y-0.5 leading-relaxed">
                                <p class="font-bold">Ditolak.</p>
                                @if($product->rejection_reason)<p class="line-clamp-2">Alasan: {{ $product->rejection_reason }}</p>@endif
                            </div>
                        @endif

                        <!-- Tombol status toggle -->
                        @if($group === 'approved' && !$isSold)
                            <form action="{{ route('mahasiswa.toko.update', $product->id) }}" method="POST" class="status-toggle-form m-0" data-name="{{ $product->nama_barang }}" data-action="sold">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="nama_barang" value="{{ $product->nama_barang }}">
                                <input type="hidden" name="category_id" value="{{ $product->category_id }}">
                                <input type="hidden" name="harga" value="{{ $product->harga }}">
                                <input type="hidden" name="deskripsi" value="{{ $product->deskripsi }}">
                                <input type="hidden" name="metode_serah_terima" value="COD di Kampus">
                                <input type="hidden" name="titik_lokasi" value="{{ $product->titik_lokasi }}">
                                <input type="hidden" name="status" value="terjual">
                                <button type="submit" class="w-full inline-flex items-center justify-center gap-1 px-2 py-1.5 rounded-full text-[10px] sm:text-[11px] font-bold bg-stone-100 text-stone-700 hover:bg-stone-200 ring-1 ring-stone-200/70 transition-colors cursor-pointer">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                    Tandai terjual
                                </button>
                            </form>
                        @elseif($isSold)
                            <form action="{{ route('mahasiswa.toko.update', $product->id) }}" method="POST" class="status-toggle-form m-0" data-name="{{ $product->nama_barang }}" data-action="available">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="nama_barang" value="{{ $product->nama_barang }}">
                                <input type="hidden" name="category_id" value="{{ $product->category_id }}">
                                <input type="hidden" name="harga" value="{{ $product->harga }}">
                                <input type="hidden" name="deskripsi" value="{{ $product->deskripsi }}">
                                <input type="hidden" name="metode_serah_terima" value="COD di Kampus">
                                <input type="hidden" name="titik_lokasi" value="{{ $product->titik_lokasi }}">
                                <input type="hidden" name="status" value="tersedia">
                                <button type="submit" class="w-full inline-flex items-center justify-center gap-1 px-2 py-1.5 rounded-full text-[10px] sm:text-[11px] font-bold bg-emerald-50 text-emerald-700 hover:bg-emerald-100 ring-1 ring-emerald-200 transition-colors cursor-pointer">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                    Aktifkan lagi
                                </button>
                            </form>
                        @endif

                        <div class="mt-auto pt-2 border-t border-orange-100 flex items-center gap-1.5">
                            <a href="{{ route('mahasiswa.toko.show', $product->id) }}" title="Lihat"
                               class="px-2 py-1.5 rounded-full text-[10px] sm:text-[11px] font-bold bg-stone-100 text-stone-600 hover:bg-stone-200 transition-colors">Lihat</a>
                            <a href="{{ route('mahasiswa.toko.edit', $product->id) }}"
                               class="flex-1 text-center px-2 py-1.5 rounded-full text-[10px] sm:text-[11px] font-bold bg-gradient-to-r from-orange-500 to-amber-500 hover:from-orange-600 hover:to-amber-600 text-white shadow-sm shadow-orange-300/40 hover:-translate-y-0.5 transition-all">Edit</a>
                            <form action="{{ route('mahasiswa.toko.destroy', $product->id) }}" method="POST" class="shop-delete-form m-0" data-name="{{ $product->nama_barang }}">
                                @csrf @method('DELETE')
                                <button type="submit" class="px-2 py-1.5 rounded-full text-[10px] sm:text-[11px] font-bold bg-red-50 text-red-600 hover:bg-red-100 ring-1 ring-red-200/80 transition-colors cursor-pointer">Hapus</button>
                            </form>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <div id="shop-empty" class="hidden relative overflow-hidden text-center py-14 bg-white ring-1 ring-orange-100 rounded-3xl">
            <div class="pointer-events-none absolute -top-24 -right-24 w-64 h-64 rounded-full bg-orange-100/60 blur-3xl"></div>
            <div class="relative">
                <div class="w-14 h-14 mx-auto rounded-2xl bg-orange-100 text-orange-500 flex items-center justify-center mb-3">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/></svg>
                </div>
                <p class="font-display text-lg font-bold text-stone-800">Tidak ada barang yang cocok</p>
                <p class="text-sm text-stone-500 mt-1">Ubah kata kunci atau pilih status lain.</p>
            </div>
        </div>
    @endif
</div>

<!-- Konfirmasi hapus -->
<div id="shop-confirm" class="hidden fixed inset-0 z-[60] flex items-center justify-center p-4 bg-stone-950/60 backdrop-blur-md" role="dialog" aria-modal="true" aria-labelledby="shop-confirm-title">
    <div id="shop-confirm-box" class="bg-white rounded-3xl max-w-sm w-full p-6 shadow-2xl text-center opacity-0 translate-y-4 scale-95 transition-all duration-300">
        <div class="relative w-16 h-16 mx-auto">
            <div class="absolute inset-0 rounded-2xl bg-red-50 rotate-6"></div>
            <div class="relative w-full h-full rounded-2xl bg-gradient-to-br from-red-500 to-rose-500 text-white flex items-center justify-center shadow-lg shadow-red-300/50">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
            </div>
        </div>
        <h3 id="shop-confirm-title" class="font-display text-xl font-extrabold text-stone-900 mt-5">Yakin ingin menghapus barang ini?</h3>
        <p id="shop-confirm-name" class="text-sm text-stone-500 mt-1.5 truncate px-2"></p>
        <div class="flex gap-2.5 mt-6">
            <button type="button" id="shop-confirm-cancel" class="flex-1 px-4 py-3 rounded-full ring-1 ring-stone-200 text-stone-700 hover:bg-stone-50 text-sm font-bold transition-colors cursor-pointer">Batal</button>
            <button type="button" id="shop-confirm-ok" class="flex-1 px-4 py-3 rounded-full bg-gradient-to-r from-red-600 to-rose-500 hover:from-red-700 hover:to-rose-600 text-white text-sm font-bold shadow-md shadow-red-300/50 transition-all cursor-pointer">Ya, hapus</button>
        </div>
    </div>
</div>

<!-- Konfirmasi ubah status -->
<div id="status-confirm" class="hidden fixed inset-0 z-[60] flex items-center justify-center p-4 bg-stone-950/60 backdrop-blur-md" role="dialog" aria-modal="true" aria-labelledby="status-confirm-title">
    <div id="status-confirm-box" class="bg-white rounded-3xl max-w-sm w-full p-6 shadow-2xl text-center opacity-0 translate-y-4 scale-95 transition-all duration-300">
        <div class="relative w-16 h-16 mx-auto">
            <div id="status-confirm-bg" class="absolute inset-0 rounded-2xl bg-amber-50 rotate-6"></div>
            <div id="status-confirm-icon" class="relative w-full h-full rounded-2xl bg-gradient-to-br from-amber-400 to-orange-500 text-white flex items-center justify-center shadow-lg shadow-amber-300/50">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            </div>
        </div>
        <h3 id="status-confirm-title" class="font-display text-xl font-extrabold text-stone-900 mt-5">Ubah status barang?</h3>
        <p id="status-confirm-name" class="text-sm text-stone-500 mt-1.5 truncate px-2"></p>
        <p id="status-confirm-msg" class="text-xs text-stone-400 mt-1 leading-relaxed"></p>
        <div class="flex gap-2.5 mt-6">
            <button type="button" id="status-confirm-cancel" class="flex-1 px-4 py-3 rounded-full ring-1 ring-stone-200 text-stone-700 hover:bg-stone-50 text-sm font-bold transition-colors cursor-pointer">Batal</button>
            <button type="button" id="status-confirm-ok" class="flex-1 px-4 py-3 rounded-full bg-gradient-to-r from-orange-500 to-amber-500 hover:from-orange-600 hover:to-amber-600 text-white text-sm font-bold shadow-md shadow-orange-300/50 transition-all cursor-pointer">Ya, ubah</button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Auto-dismiss success
        document.querySelectorAll('[data-autodismiss]').forEach(function (el) {
            const close = () => { el.style.opacity = '0'; el.style.transform = 'translateY(-6px)'; setTimeout(() => el.remove(), 500); };
            el.querySelector('[data-dismiss]')?.addEventListener('click', close);
            setTimeout(close, 5000);
        });

        // Filter + search
        const cards = Array.from(document.querySelectorAll('.shop-card'));
        const tiles = Array.from(document.querySelectorAll('.stat-tile'));
        const search = document.getElementById('shop-search');
        const emptyEl = document.getElementById('shop-empty');
        let active = 'all';

        function paintTiles() {
            tiles.forEach(function (t) {
                const on = t.dataset.filter === active;
                t.setAttribute('aria-pressed', on);
                t.classList.toggle('is-active', on);
            });
        }

        function apply() {
            const q = (search?.value || '').trim().toLowerCase();
            let shown = 0;
            cards.forEach(function (c) {
                const ok = (active === 'all' || c.dataset.group === active) && (!q || c.dataset.search.indexOf(q) !== -1);
                c.classList.toggle('hidden', !ok);
                if (ok) shown++;
            });
            emptyEl?.classList.toggle('hidden', shown !== 0);
            paintTiles();
        }

        tiles.forEach(t => t.addEventListener('click', function () {
            active = (active === t.dataset.filter && active !== 'all') ? 'all' : t.dataset.filter;
            apply();
        }));
        search?.addEventListener('input', apply);
        apply();

        // --- Modal hapus ---
        const modal = document.getElementById('shop-confirm');
        const nameEl = document.getElementById('shop-confirm-name');
        let pending = null;

        function openConfirm(form) {
            pending = form;
            nameEl.textContent = form.dataset.name || '';
            modal.classList.remove('hidden');
            requestAnimationFrame(() => modal.classList.add('open'));
            document.getElementById('shop-confirm-cancel').focus();
        }
        function closeConfirm() {
            modal.classList.remove('open');
            setTimeout(() => modal.classList.add('hidden'), 250);
            pending = null;
        }

        document.querySelectorAll('.shop-delete-form').forEach(f => f.addEventListener('submit', function (e) { e.preventDefault(); openConfirm(f); }));
        document.getElementById('shop-confirm-cancel')?.addEventListener('click', closeConfirm);
        document.getElementById('shop-confirm-ok')?.addEventListener('click', function () {
            if (pending) { const f = pending; this.disabled = true; this.textContent = 'Menghapus...'; f.submit(); }
        });
        modal?.addEventListener('click', e => { if (e.target === modal) closeConfirm(); });

        // --- Modal ubah status (terjual / tersedia) ---
        const statusModal = document.getElementById('status-confirm');
        const statusNameEl = document.getElementById('status-confirm-name');
        const statusMsgEl = document.getElementById('status-confirm-msg');
        const statusTitleEl = document.getElementById('status-confirm-title');
        let pendingStatusForm = null;

        function openStatusConfirm(form) {
            pendingStatusForm = form;
            const isSold = form.dataset.action === 'sold';
            statusNameEl.textContent = form.dataset.name || '';
            statusTitleEl.textContent = isSold ? 'Tandai barang sebagai terjual?' : 'Aktifkan kembali barang ini?';
            statusMsgEl.textContent = isSold
                ? 'Barang akan ditandai terjual dan tidak tampil di katalog pencarian.'
                : 'Barang akan kembali tersedia dan tampil di katalog.';
            statusModal.classList.remove('hidden');
            requestAnimationFrame(() => statusModal.classList.add('open'));
            document.getElementById('status-confirm-cancel').focus();
        }
        function closeStatusConfirm() {
            statusModal.classList.remove('open');
            setTimeout(() => statusModal.classList.add('hidden'), 250);
            pendingStatusForm = null;
        }

        document.querySelectorAll('.status-toggle-form').forEach(f => f.addEventListener('submit', function (e) {
            e.preventDefault();
            openStatusConfirm(f);
        }));
        document.getElementById('status-confirm-cancel')?.addEventListener('click', closeStatusConfirm);
        document.getElementById('status-confirm-ok')?.addEventListener('click', function () {
            if (pendingStatusForm) {
                const f = pendingStatusForm;
                this.disabled = true;
                this.textContent = 'Memproses...';
                f.submit();
            }
        });
        statusModal?.addEventListener('click', e => { if (e.target === statusModal) closeStatusConfirm(); });

        // Escape tutup semua modal
        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') {
                if (modal && !modal.classList.contains('hidden')) closeConfirm();
                if (statusModal && !statusModal.classList.contains('hidden')) closeStatusConfirm();
            }
        });
    });
</script>
@endpush