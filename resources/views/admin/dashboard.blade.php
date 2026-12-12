@extends('layouts.admin')

@section('title', 'Dashboard Admin - Jualin PCR')

@push('styles')
<style>
    /* Floating Toast Notification - Pure Smooth Transition */
    .admin-toast {
        will-change: transform, opacity;
    }
    .admin-toast.is-visible {
        opacity: 1;
        transform: translate3d(0, 0, 0) scale(1);
    }
    .admin-toast.is-hiding {
        opacity: 0;
        transform: translate3d(0, -28px, 0) scale(.97);
        pointer-events: none;
    }

    /* Aurora mesh background */
    .aurora-bg {
        background:
            radial-gradient(60% 50% at 10% 0%, rgba(167,139,250,.18) 0%, transparent 60%),
            radial-gradient(50% 40% at 90% 10%, rgba(244,114,182,.14) 0%, transparent 60%),
            radial-gradient(50% 50% at 50% 100%, rgba(52,211,153,.10) 0%, transparent 60%),
            #fafaff;
    }
    .aurora-blob {
        position: absolute; border-radius: 9999px; filter: blur(70px); pointer-events: none;
        opacity: .55; animation: auroraFloat 18s ease-in-out infinite;
    }
    .aurora-blob.b1 { top: -80px; left: -60px; width: 320px; height: 320px; background: linear-gradient(135deg, #c4b5fd, #f0abfc); }
    .aurora-blob.b2 { top: 40%; right: -100px; width: 380px; height: 380px; background: linear-gradient(135deg, #fbcfe8, #fde68a); animation-delay: -6s; }
    .aurora-blob.b3 { bottom: -120px; left: 30%; width: 340px; height: 340px; background: linear-gradient(135deg, #a7f3d0, #bfdbfe); animation-delay: -12s; }
    @keyframes auroraFloat {
        0%, 100% { transform: translate(0, 0) scale(1); }
        33%      { transform: translate(24px, -18px) scale(1.06); }
        66%      { transform: translate(-16px, 20px) scale(.98); }
    }

    /* Glass card */
    .glass-card {
        background: rgba(255,255,255,.72);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border: 1px solid rgba(255,255,255,.9);
        box-shadow: 0 1px 2px rgba(15,23,42,.03), 0 12px 32px -12px rgba(99,102,241,.12);
        transition: transform .35s cubic-bezier(.22,1,.36,1), box-shadow .35s ease;
    }
    .glass-card:hover {
        box-shadow: 0 2px 4px rgba(15,23,42,.04), 0 24px 48px -16px rgba(99,102,241,.18);
    }

    /* Bento KPI cards */
    .bento-card {
        position: relative; overflow: hidden; border-radius: 1.5rem;
        border: 1px solid rgba(255,255,255,.7);
        box-shadow: 0 1px 2px rgba(15,23,42,.03), 0 12px 28px -14px rgba(15,23,42,.10);
        transition: transform .35s cubic-bezier(.22,1,.36,1), box-shadow .35s ease;
    }
    .bento-card:hover { transform: translateY(-4px); box-shadow: 0 2px 4px rgba(15,23,42,.04), 0 28px 48px -20px rgba(15,23,42,.16); }
    .bento-card::after {
        content: ""; position: absolute; inset: 0; pointer-events: none; border-radius: inherit;
        background: radial-gradient(260px circle at var(--mx,50%) var(--my,50%), rgba(255,255,255,.35), transparent 60%);
        opacity: 0; transition: opacity .3s;
    }
    .bento-card:hover::after { opacity: 1; }

    /* Nav pill */
    .admin-nav-btn.is-active { position: relative; overflow: hidden; }
    .admin-nav-btn.is-active::after {
        content: ""; position: absolute; top: 0; left: 0; bottom: 0; width: 60%;
        background: linear-gradient(110deg, transparent 30%, rgba(255,255,255,.55) 50%, transparent 70%);
        animation: navShine 4.5s ease-in-out infinite; pointer-events: none; border-radius: inherit;
    }
    @keyframes navShine { 0%,70% { transform: translateX(-150%) skewX(-20deg); opacity: 0; } 75% { opacity: .5; } 100% { transform: translateX(280%) skewX(-20deg); opacity: 0; } }

    /* Badge pulse */
    @keyframes badgePulse {
        0%,100% { box-shadow: 0 0 0 0 rgba(244,63,94,.55); }
        60%     { box-shadow: 0 0 0 6px rgba(244,63,94,0); }
    }
    .badge-pulse { animation: badgePulse 2.4s ease-out infinite; }

    /* Panel fade */
    @keyframes panelIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: none; } }
    .admin-tab-panel:not(.hidden) > section { animation: panelIn .35s cubic-bezier(.22,1,.36,1) both; }

    /* Modal */
    @keyframes modalIn { from { opacity: 0; transform: translateY(20px) scale(.96); } to { opacity: 1; transform: none; } }
    #moderasiModal > div, #warningModal > div, #adminMessageModal > div { animation: modalIn .35s cubic-bezier(.22,1,.36,1) both; }

    /* Table row hover */
    .modern-table tbody tr { transition: background-color .2s ease; }

    /* Dot grid texture */
    .dot-grid {
        background-image: radial-gradient(circle, rgba(139,92,246,.16) 1px, transparent 1px);
        background-size: 18px 18px;
    }

    @media (prefers-reduced-motion: reduce) {
        *, *::before, *::after { animation: none !important; transition: none !important; }
    }
</style>
@endpush

@section('content')
@php
    $tz = config('app.timezone', 'Asia/Jakarta');

    $approvedProducts = $allProducts->where('moderation_status', 'approved');
    $rejectedProducts = $allProducts->where('moderation_status', 'rejected');

    $reportsList = isset($reports)
        ? $reports
        : \App\Models\Report::with(['reporter', 'product', 'reportedUser'])->latest()->get();
    $pendingReportsCount = $reportsList->where('status', 'pending')->count();

    $approvedProductsPayload = $approvedProducts->map(function ($p) use ($tz) {
        $dt = $p->created_at ? \Carbon\Carbon::parse($p->created_at)->timezone($tz) : null;
        return ['ts' => $dt ? $dt->timestamp : 0];
    })->values();

    $rejectedProductsPayload = $rejectedProducts->map(function ($p) use ($tz) {
        $dt = $p->created_at ? \Carbon\Carbon::parse($p->created_at)->timezone($tz) : null;
        return ['ts' => $dt ? $dt->timestamp : 0];
    })->values();

    $usersPayload = $users->map(function ($u) use ($tz) {
        $dt = $u->created_at ? \Carbon\Carbon::parse($u->created_at)->timezone($tz) : null;
        return ['ts' => $dt ? $dt->timestamp : 0];
    })->values();
@endphp

<div class="relative aurora-bg min-h-screen">
    {{-- Aurora blobs --}}
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="aurora-blob b1"></div>
        <div class="aurora-blob b2"></div>
        <div class="aurora-blob b3"></div>
    </div>

    <div class="relative max-w-6xl mx-auto w-full px-3 sm:px-4 py-6">

        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/70 backdrop-blur border border-violet-200/60 text-[10px] font-bold uppercase tracking-widest text-violet-700 mb-3">
                    <span class="w-1.5 h-1.5 rounded-full bg-violet-500 animate-pulse"></span>
                    Admin Panel
                </div>
                <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-slate-900">
                    Dashboard <span class="bg-gradient-to-r from-violet-600 to-fuchsia-600 bg-clip-text text-transparent">Admin</span>
                </h1>
                <p class="text-sm text-slate-500 mt-1.5">Moderasi barang, pantau pengguna, kelola barang, dan tinjau laporan.</p>
            </div>
            <div class="flex items-center gap-2">
                <div class="hidden sm:flex items-center gap-2 px-3 py-2 rounded-xl bg-white/70 backdrop-blur border border-white/80 shadow-sm">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 shadow-sm shadow-emerald-500/50"></span>
                    <span class="text-xs font-semibold text-slate-700">Live</span>
                </div>
            </div>
        </div>

        {{-- Floating Overlay Alerts (Gradasi + Smooth Slide) --}}
            @if(session('success') || $errors->any())
                <div id="admin-toast-container" class="absolute top-0 inset-x-0 z-40 space-y-2.5 pointer-events-none">
                    @if(session('success'))
                        <div data-admin-toast class="admin-toast pointer-events-auto flex items-start gap-3 p-4 rounded-2xl bg-gradient-to-r from-emerald-500 via-teal-500 to-cyan-500 text-white border border-white/25 text-sm font-medium shadow-xl shadow-emerald-500/25">
                            <svg class="w-5 h-5 shrink-0 mt-px text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            <span class="flex-1">{{ session('success') }}</span>
                            <button type="button" data-close-toast aria-label="Tutup notifikasi" class="shrink-0 p-1 rounded-lg text-white/80 hover:text-white hover:bg-white/20 transition-colors cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div data-admin-toast class="admin-toast pointer-events-auto flex items-start gap-3 p-4 rounded-2xl bg-gradient-to-r from-rose-500 via-pink-500 to-fuchsia-600 text-white border border-white/25 text-sm font-medium shadow-xl shadow-rose-500/25">
                            <svg class="w-5 h-5 shrink-0 mt-px text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <ul class="flex-1 list-disc list-inside space-y-1">
                                @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                            </ul>
                            <button type="button" data-close-toast aria-label="Tutup notifikasi" class="shrink-0 p-1 rounded-lg text-white/80 hover:text-white hover:bg-white/20 transition-colors cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                    @endif
                </div>
            @endif

        <div id="admin-panels-wrapper" class="relative">
            {{-- PANEL 0: RINGKASAN --}}
            <section id="ringkasan" data-admin-panel="ringkasan" data-admin-panel-index="0" class="admin-tab-panel space-y-5">

                {{-- Bento KPI Grid --}}
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
                    {{-- Pending --}}
                    <div class="bento-card p-5 bg-gradient-to-br from-amber-50 via-orange-50 to-rose-50">
                        <div class="pointer-events-none absolute -top-8 -right-8 w-24 h-24 rounded-full bg-amber-200/40 blur-2xl"></div>
                        <div class="relative flex items-center justify-between mb-3">
                            <p class="text-[10px] font-bold uppercase tracking-widest text-amber-800/80">Menunggu</p>
                            <span class="w-9 h-9 rounded-xl bg-white/80 backdrop-blur text-amber-600 flex items-center justify-center shadow-sm">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </span>
                        </div>
                        <p class="relative text-4xl font-extrabold text-slate-900 tabular-nums">{{ $pendingProducts->count() }}</p>
                        <p class="relative mt-1 text-[11px] text-amber-900/70 font-medium">Barang pending</p>
                    </div>

                    {{-- Approved --}}
                    <div class="bento-card p-5 bg-gradient-to-br from-emerald-50 via-teal-50 to-cyan-50">
                        <div class="pointer-events-none absolute -top-8 -right-8 w-24 h-24 rounded-full bg-emerald-200/40 blur-2xl"></div>
                        <div class="relative flex items-center justify-between mb-3">
                            <p class="text-[10px] font-bold uppercase tracking-widest text-emerald-800/80">Disetujui</p>
                            <span class="w-9 h-9 rounded-xl bg-white/80 backdrop-blur text-emerald-600 flex items-center justify-center shadow-sm">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            </span>
                        </div>
                        <p class="relative text-4xl font-extrabold text-emerald-600 tabular-nums">{{ $approvedProducts->count() }}</p>
                        <p class="relative mt-1 text-[11px] text-emerald-900/70 font-medium">Akumulasi disetujui</p>
                    </div>

                    {{-- Rejected --}}
                    <div class="bento-card p-5 bg-gradient-to-br from-rose-50 via-pink-50 to-fuchsia-50">
                        <div class="pointer-events-none absolute -top-8 -right-8 w-24 h-24 rounded-full bg-rose-200/40 blur-2xl"></div>
                        <div class="relative flex items-center justify-between mb-3">
                            <p class="text-[10px] font-bold uppercase tracking-widest text-rose-800/80">Ditolak</p>
                            <span class="w-9 h-9 rounded-xl bg-white/80 backdrop-blur text-rose-600 flex items-center justify-center shadow-sm">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                            </span>
                        </div>
                        <p class="relative text-4xl font-extrabold text-rose-600 tabular-nums">{{ $rejectedProducts->count() }}</p>
                        <p class="relative mt-1 text-[11px] text-rose-900/70 font-medium">Akumulasi ditolak</p>
                    </div>

                    {{-- Reports --}}
                    <div class="bento-card p-5 bg-gradient-to-br from-violet-50 via-purple-50 to-fuchsia-50">
                        <div class="pointer-events-none absolute -top-8 -right-8 w-24 h-24 rounded-full bg-violet-200/40 blur-2xl"></div>
                        <div class="relative flex items-center justify-between mb-3">
                            <p class="text-[10px] font-bold uppercase tracking-widest text-violet-800/80">Laporan</p>
                            <span class="w-9 h-9 rounded-xl bg-white/80 backdrop-blur text-violet-600 flex items-center justify-center shadow-sm">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9"/></svg>
                            </span>
                        </div>
                        <p class="relative text-4xl font-extrabold text-violet-700 tabular-nums">{{ $pendingReportsCount }}</p>
                        <p class="relative mt-1 text-[11px] text-violet-900/70 font-medium">Pending / {{ $reportsList->count() }} total</p>
                    </div>
                </div>

                {{-- Range filter --}}
                <div class="glass-card rounded-2xl px-5 py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <span class="w-10 h-10 rounded-xl bg-gradient-to-br from-violet-500 to-fuchsia-500 text-white flex items-center justify-center shrink-0 shadow-lg shadow-violet-500/25">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 13h2l2-6 4 12 4-9 2 3h4"/></svg>
                        </span>
                        <div>
                            <h2 class="text-sm font-bold text-slate-900">Grafik Akumulasi Pertumbuhan</h2>
                            <p class="text-xs text-slate-500">Filter rentang waktu akumulasi barang dan pengguna.</p>
                        </div>
                    </div>
                    <div class="inline-flex items-center gap-1 p-1 rounded-xl bg-slate-100/70 border border-slate-200/60" role="group" aria-label="Filter rentang waktu line chart">
                        <button type="button" data-chart-range="day" class="chart-range-btn px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-violet-700 transition-all cursor-pointer">Sehari</button>
                        <button type="button" data-chart-range="week" class="chart-range-btn px-3 py-1.5 rounded-lg text-xs font-semibold bg-gradient-to-r from-violet-600 to-fuchsia-600 text-white shadow-md shadow-violet-500/25 transition-all cursor-pointer">Seminggu</button>
                        <button type="button" data-chart-range="month" class="chart-range-btn px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-violet-700 transition-all cursor-pointer">Sebulan</button>
                        <button type="button" data-chart-range="year" class="chart-range-btn px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:text-violet-700 transition-all cursor-pointer">Setahun</button>
                    </div>
                </div>

                {{-- Charts --}}
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                    <div class="glass-card rounded-2xl p-5">
                        <div class="flex items-start justify-between gap-2 mb-4">
                            <div>
                                <h3 class="text-base font-bold text-slate-900 flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-gradient-to-r from-emerald-500 to-teal-500"></span>
                                    Akumulasi Barang
                                </h3>
                                <p id="productsChartSubtitle" class="text-xs text-slate-500 mt-0.5">Rentang: Seminggu (7 hari terakhir)</p>
                            </div>
                            <div class="flex items-center gap-3 text-xs font-semibold shrink-0">
                                <span class="inline-flex items-center gap-1.5 text-emerald-700">
                                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 inline-block shadow-sm shadow-emerald-500/40"></span>Disetujui
                                </span>
                                <span class="inline-flex items-center gap-1.5 text-rose-700">
                                    <span class="w-2.5 h-2.5 rounded-full bg-rose-500 inline-block shadow-sm shadow-rose-500/40"></span>Ditolak
                                </span>
                            </div>
                        </div>
                        <div class="relative h-64 w-full"><canvas id="productsAccumulationChart"></canvas></div>
                    </div>

                    <div class="glass-card rounded-2xl p-5">
                        <div class="flex items-start justify-between gap-2 mb-4">
                            <div>
                                <h3 class="text-base font-bold text-slate-900 flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-gradient-to-r from-violet-500 to-fuchsia-500"></span>
                                    Akumulasi Pengguna
                                </h3>
                                <p id="usersChartSubtitle" class="text-xs text-slate-500 mt-0.5">Rentang: Seminggu (7 hari terakhir)</p>
                            </div>
                            <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-violet-700 shrink-0">
                                <span class="w-2.5 h-2.5 rounded-full bg-gradient-to-br from-violet-600 to-fuchsia-600 inline-block shadow-sm shadow-violet-500/30"></span>
                                Total: {{ $users->count() }}
                            </span>
                        </div>
                        <div class="relative h-64 w-full"><canvas id="usersAccumulationChart"></canvas></div>
                    </div>
                </div>
            </section>

            {{-- PANEL 1: MODERASI --}}
            <section id="moderasi-barang" data-admin-panel="moderasi" data-admin-panel-index="1" class="admin-tab-panel hidden glass-card rounded-2xl overflow-hidden">
                <div class="relative px-6 py-4 border-b border-slate-200/60 bg-gradient-to-r from-violet-50/60 via-fuchsia-50/40 to-transparent">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-start gap-3">
                            <span class="w-10 h-10 rounded-xl bg-gradient-to-br from-violet-600 to-fuchsia-600 text-white flex items-center justify-center shrink-0 shadow-lg shadow-violet-500/25">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            </span>
                            <div>
                                <h2 class="text-lg font-bold text-slate-900">Antrean Moderasi Barang</h2>
                                <p class="text-xs text-slate-600 mt-0.5">Klik Detail untuk memeriksa barang sebelum konfirmasi atau menolak.</p>
                            </div>
                        </div>
                        <span class="px-3 py-1 text-xs font-bold rounded-full bg-gradient-to-r from-violet-600 to-fuchsia-600 text-white shadow-md shadow-violet-500/25 shrink-0 tabular-nums">
                            {{ $pendingProducts->count() }} Pending
                        </span>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="modern-table min-w-full divide-y divide-slate-200/60 text-sm">
                        <thead class="bg-slate-50/70 text-slate-500 text-xs">
                            <tr>
                                <th class="px-6 py-3 text-left font-semibold">Barang</th>
                                <th class="px-6 py-3 text-left font-semibold">ID User</th>
                                <th class="px-6 py-3 text-left font-semibold">Kategori &amp; Harga</th>
                                <th class="px-6 py-3 text-right font-semibold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200/60 bg-white/60">
                            @forelse($pendingProducts as $product)
                                @php $sellerCode = $product->user->code ?? ($product->user_id ? 'US-' . $product->user_id : '-'); @endphp
                                <tr class="hover:bg-violet-50/40">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            @if($product->foto)
                                                <img src="{{ asset('storage/' . $product->foto) }}" alt="{{ $product->nama_barang }}" class="h-12 w-12 rounded-xl object-cover border border-slate-200 flex-shrink-0">
                                            @else
                                                <div class="h-12 w-12 rounded-xl bg-slate-100 border border-slate-200 flex items-center justify-center text-[10px] text-slate-400 flex-shrink-0">No Img</div>
                                            @endif
                                            <div class="min-w-0">
                                                <div class="font-bold text-slate-900 truncate">{{ $product->nama_barang }}</div>
                                                <div class="text-xs text-slate-500 truncate">{{ $product->titik_lokasi }} &middot; {{ $product->metode_serah_terima }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2.5 py-1 rounded-lg text-xs font-bold bg-violet-50 text-violet-700 border border-violet-200">{{ $sellerCode }}</span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-xs font-medium text-slate-600">{{ $product->category->nama_kategori ?? $product->category->name ?? '-' }}</div>
                                        <div class="font-bold text-slate-900 mt-0.5">Rp {{ number_format($product->harga, 0, ',', '.') }}</div>
                                    </td>
                                    <td class="px-6 py-4 text-right whitespace-nowrap">
                                        <button type="button" onclick="openModerasiModal(this)"
                                            data-nama="{{ $product->nama_barang }}"
                                            data-harga="Rp {{ number_format($product->harga, 0, ',', '.') }}"
                                            data-kategori="{{ $product->category->nama_kategori ?? $product->category->name ?? '-' }}"
                                            data-id-user="{{ $sellerCode }}"
                                            data-penjual="{{ $product->user->name ?? '-' }}"
                                            data-email="{{ $product->user->email ?? '-' }}"
                                            data-wa="{{ $product->user->no_whatsapp ?? '-' }}"
                                            data-lokasi="{{ $product->titik_lokasi ?? '-' }}"
                                            data-metode="{{ $product->metode_serah_terima ?? '-' }}"
                                            data-deskripsi="{{ $product->deskripsi ?? '-' }}"
                                            data-foto="{{ $product->foto ? asset('storage/' . $product->foto) : '' }}"
                                            data-video="{{ ($product->video_review && $product->video_review !== '-') ? asset('storage/' . $product->video_review) : '' }}"
                                            data-approve-url="{{ route('admin.products.approve', $product->id) }}"
                                            data-reject-url="{{ route('admin.products.reject', $product->id) }}"
                                            class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-gradient-to-r from-violet-600 to-fuchsia-600 hover:from-violet-700 hover:to-fuchsia-700 text-white text-xs font-semibold shadow-md shadow-violet-500/25 hover:-translate-y-0.5 transition-all cursor-pointer">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                            Detail
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-14 text-center">
                                        <div class="w-12 h-12 mx-auto rounded-2xl bg-emerald-50 text-emerald-500 flex items-center justify-center mb-3">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                        </div>
                                        <p class="text-sm font-semibold text-slate-700">Tidak ada barang menunggu konfirmasi.</p>
                                        <p class="text-xs text-slate-500 mt-0.5">Antrean bersih, semua sudah ditinjau.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            {{-- PANEL 2: DAFTAR PENGGUNA --}}
            <section id="daftar-pengguna" data-admin-panel="pengguna" data-admin-panel-index="2" class="admin-tab-panel hidden glass-card rounded-2xl overflow-visible">
                <div class="px-6 py-4 border-b border-slate-200/60 bg-gradient-to-r from-violet-50/60 via-fuchsia-50/40 to-transparent rounded-t-2xl">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-start gap-3">
                            <span class="w-10 h-10 rounded-xl bg-gradient-to-br from-violet-600 to-fuchsia-600 text-white flex items-center justify-center shrink-0 shadow-lg shadow-violet-500/25">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </span>
                            <div>
                                <h2 class="text-lg font-bold text-slate-900">Daftar Pengguna</h2>
                                <p class="text-xs text-slate-600 mt-0.5">Akun mahasiswa terdaftar beserta tanggal bergabung &amp; status.</p>
                            </div>
                        </div>
                        <span id="usersFilteredCountBadge" class="px-3 py-1 text-xs font-bold rounded-full bg-gradient-to-r from-violet-600 to-fuchsia-600 text-white shadow-md shadow-violet-500/25 shrink-0 tabular-nums">
                            {{ $users->count() }} pengguna
                        </span>
                    </div>
                </div>

                <div class="relative z-20 px-6 py-3.5 border-b border-slate-200/60 bg-white/40 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
                    <div class="relative flex-1">
                        <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                        <input type="search" id="userSearchInput" placeholder="Cari ID user (US-1), nama, email, atau nomor WhatsApp..."
                            class="w-full pl-10 pr-4 py-2 text-xs sm:text-sm text-slate-800 placeholder-slate-400 bg-white/80 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-violet-500 focus:border-violet-400 transition-all">
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <label id="userSortLabelTitle" for="userSortTrigger" class="text-xs font-semibold text-slate-600 whitespace-nowrap">Urutkan:</label>

                        <div id="userSortDropdown" class="relative">
                            <select id="userSortField" class="sr-only" tabindex="-1" aria-hidden="true">
                                <option value="code">ID User</option>
                                <option value="name">Nama Pengguna</option>
                                <option value="products_count">Jumlah Barang</option>
                                <option value="joined" selected>Tanggal Bergabung</option>
                            </select>

                            <button type="button" id="userSortTrigger" aria-haspopup="listbox" aria-expanded="false" aria-labelledby="userSortLabelTitle userSortLabel"
                                class="min-w-[185px] inline-flex items-center justify-between gap-2.5 px-3.5 py-2 text-xs sm:text-sm font-semibold text-slate-800 bg-white/85 hover:bg-violet-50/70 border border-slate-200 hover:border-violet-300 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-violet-500/40 focus:border-violet-500 transition-all cursor-pointer">
                                <span class="inline-flex items-center gap-2 min-w-0">
                                    <svg class="w-4 h-4 text-violet-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h13M3 8h9m-9 4h6m4 0l4 4m0 0l4-4m-4 4V4"/></svg>
                                    <span id="userSortLabel" class="truncate">Tanggal Bergabung</span>
                                </span>
                                <svg id="userSortChevron" class="w-4 h-4 text-violet-500 shrink-0 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M19 9l-7 7-7-7"/></svg>
                            </button>

                            <div id="userSortMenu" role="listbox" aria-labelledby="userSortLabelTitle"
                                 style="opacity: 0; pointer-events: none; transform: translateY(-6px) scale(.97); transition: opacity .2s cubic-bezier(.22,1,.36,1), transform .24s cubic-bezier(.22,1,.36,1);"
                                 class="absolute right-0 mt-2 w-52 p-1.5 rounded-2xl bg-white/95 backdrop-blur-xl border border-violet-100 shadow-xl shadow-violet-950/10 z-50">
                                @foreach([
                                    ['value' => 'code',           'label' => 'ID User'],
                                    ['value' => 'name',           'label' => 'Nama Pengguna'],
                                    ['value' => 'products_count', 'label' => 'Jumlah Barang'],
                                    ['value' => 'joined',         'label' => 'Tanggal Bergabung'],
                                ] as $opt)
                                    @php $isSel = $opt['value'] === 'joined'; @endphp
                                    <button type="button" role="option" data-sort-value="{{ $opt['value'] }}" data-sort-label="{{ $opt['label'] }}"
                                            aria-selected="{{ $isSel ? 'true' : 'false' }}"
                                            class="admin-sort-option w-full flex items-center justify-between gap-2 px-3 py-2 rounded-xl text-left text-xs sm:text-sm transition-colors cursor-pointer {{ $isSel ? 'bg-gradient-to-r from-violet-50 to-fuchsia-50/80 text-violet-700 font-bold' : 'text-slate-700 font-medium hover:bg-violet-50/60 hover:text-violet-700' }}">
                                        <span class="inline-flex items-center gap-2 min-w-0">
                                            <span class="opt-dot w-1.5 h-1.5 rounded-full shrink-0 {{ $isSel ? 'bg-violet-600' : 'bg-slate-300' }}"></span>
                                            <span class="truncate">{{ $opt['label'] }}</span>
                                        </span>
                                        <svg class="opt-check w-4 h-4 text-violet-600 shrink-0 {{ $isSel ? '' : 'opacity-0' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <button type="button" id="userSortDirectionBtn" data-direction="desc" title="Urutan: Menurun (DESC)"
                            aria-label="Ubah arah urutan ASC atau DESC"
                            class="w-9 h-9 rounded-xl bg-gradient-to-br from-violet-600 to-fuchsia-600 hover:from-violet-700 hover:to-fuchsia-700 text-white flex items-center justify-center transition-all cursor-pointer shrink-0 shadow-md shadow-violet-500/25">
                            <svg id="userSortArrowIcon" class="w-4 h-4 transition-transform duration-200 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" /></svg>
                        </button>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="modern-table min-w-full divide-y divide-slate-200/60 text-sm">
                        <thead class="bg-slate-50/70 text-slate-500 text-xs">
                            <tr>
                                <th class="px-5 py-3 text-left font-semibold">ID User</th>
                                <th class="px-5 py-3 text-left font-semibold">Nama</th>
                                <th class="px-5 py-3 text-left font-semibold">Email</th>
                                <th class="px-5 py-3 text-left font-semibold">No. WhatsApp</th>
                                <th class="px-5 py-3 text-left font-semibold">Tanggal Bergabung</th>
                                <th class="px-5 py-3 text-left font-semibold">Barang</th>
                                <th class="px-5 py-3 text-right font-semibold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="usersTableBody" class="divide-y divide-slate-200/60 bg-white/60">
                            @forelse($users as $user)
                                @php
                                    $userCode = $user->code ?? ('US-' . $user->id);
                                    $isUserSuspended = method_exists($user, 'isSuspended')
                                        ? $user->isSuspended()
                                        : ($user->suspended_until && now()->lt(\Carbon\Carbon::parse($user->suspended_until)));
                                    $suspendedUntilLabel = ($isUserSuspended && $user->suspended_until)
                                        ? \Carbon\Carbon::parse($user->suspended_until)->timezone($tz)->format('d M Y H:i') : '';
                                    $joinedDt = $user->created_at ? \Carbon\Carbon::parse($user->created_at)->timezone($tz) : null;
                                    $joinedFormatted = $joinedDt
                                        ? ($joinedDt->day . ' ' . ($bulanIndoShort[$joinedDt->month] ?? $joinedDt->format('M')) . ' ' . $joinedDt->year) : '-';
                                    $joinedTimestamp = $joinedDt ? $joinedDt->timestamp : 0;
                                @endphp
                                <tr class="user-data-row hover:bg-violet-50/40"
                                    data-code="{{ mb_strtolower($userCode) }}"
                                    data-id-num="{{ (int) $user->id }}"
                                    data-name="{{ mb_strtolower($user->name ?? '') }}"
                                    data-email="{{ mb_strtolower($user->email ?? '') }}"
                                    data-wa="{{ mb_strtolower($user->no_whatsapp ?? '') }}"
                                    data-products-count="{{ (int) ($user->products_count ?? 0) }}"
                                    data-joined="{{ $joinedTimestamp }}">
                                    <td class="px-5 py-3.5 whitespace-nowrap">
                                        <span class="px-2.5 py-0.5 rounded-lg text-xs font-bold bg-violet-50 text-violet-700 border border-violet-200">{{ $userCode }}</span>
                                    </td>
                                    <td class="px-5 py-3.5 font-semibold text-slate-900 whitespace-nowrap">
                                        <div class="flex items-center gap-2">
                                            <span>{{ $user->name }}</span>
                                            @if($isUserSuspended)
                                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-700 border border-rose-200">Disuspend</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-5 py-3.5 text-slate-600">{{ $user->email }}</td>
                                    <td class="px-5 py-3.5 text-slate-600 whitespace-nowrap">{{ $user->no_whatsapp ?? '-' }}</td>
                                    <td class="px-5 py-3.5 text-slate-600 whitespace-nowrap text-xs">{{ $joinedFormatted }}</td>
                                    <td class="px-5 py-3.5 whitespace-nowrap">
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-fuchsia-50 text-fuchsia-700 border border-fuchsia-100">{{ $user->products_count ?? 0 }} barang</span>
                                    </td>
                                    <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center gap-1.5">
                                            <button type="button" onclick="openWarningModal(this)"
                                                data-user-name="{{ $user->name }}"
                                                data-user-email="{{ $user->email }}"
                                                data-suspended="{{ $isUserSuspended ? '1' : '0' }}"
                                                data-suspended-until-label="{{ $suspendedUntilLabel }}"
                                                data-warn-url="{{ route('admin.users.warn', $user->id) }}"
                                                data-unsuspend-url="{{ route('admin.users.unsuspend', $user->id) }}"
                                                title="{{ $isUserSuspended ? 'Peringatan / Kelola Suspend' : 'Beri Peringatan / Suspend' }}"
                                                aria-label="Beri Peringatan Pelanggaran"
                                                class="p-2 rounded-xl {{ $isUserSuspended ? 'text-rose-700 bg-rose-50 hover:bg-rose-100 border-rose-300' : 'text-violet-700 hover:bg-violet-50 border-slate-200' }} border transition-colors cursor-pointer">
                                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path fill-rule="evenodd" d="M9.401 3.003c1.155-2 4.043-2 5.197 0l7.355 12.748c1.154 2-.29 4.5-2.599 4.5H4.645c-2.309 0-3.752-2.5-2.598-4.5L9.4 3.003zM12 8.25a.75.75 0 01.75.75v3.75a.75.75 0 01-1.5 0V9a.75.75 0 01.75-.75zm0 8.25a.75.75 0 100-1.5.75.75 0 000 1.5z" clip-rule="evenodd" /></svg>
                                            </button>
                                            <button type="button" onclick="openAdminMessageModal(this)"
                                                data-user-name="{{ $user->name }}"
                                                data-user-email="{{ $user->email }}"
                                                data-message-url="{{ route('admin.users.message', $user->id) }}"
                                                title="Kirim Pesan Admin"
                                                aria-label="Kirim Pesan Admin"
                                                class="p-2 rounded-xl text-violet-700 hover:bg-violet-50 border border-slate-200 transition-colors cursor-pointer">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" /></svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr id="usersInitialEmptyRow">
                                    <td colspan="7" class="px-6 py-10 text-center text-sm text-slate-500">Belum ada pengguna terdaftar.</td>
                                </tr>
                            @endforelse
                            <tr id="usersSearchEmptyRow" class="hidden">
                                <td colspan="7" class="px-6 py-10 text-center text-sm text-slate-500">Tidak ada pengguna yang cocok dengan kata kunci pencarian.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div id="usersPaginationBar" class="px-6 py-3.5 border-t border-slate-200/60 bg-white/40 rounded-b-2xl flex flex-col sm:flex-row items-center justify-between gap-3">
                    <p id="usersPaginationInfo" class="text-xs text-slate-600">Menampilkan 0 - 0 dari 0 pengguna</p>
                    <div class="flex items-center gap-1.5">
                        <button type="button" id="usersPrevPageBtn" class="px-3 py-1.5 rounded-xl border border-slate-200 bg-white text-xs font-semibold text-slate-700 hover:bg-violet-50 disabled:opacity-40 disabled:pointer-events-none transition-colors cursor-pointer">&larr; Sebelumnya</button>
                        <div id="usersPageNumbers" class="flex items-center gap-1"></div>
                        <button type="button" id="usersNextPageBtn" class="px-3 py-1.5 rounded-xl border border-slate-200 bg-white text-xs font-semibold text-slate-700 hover:bg-violet-50 disabled:opacity-40 disabled:pointer-events-none transition-colors cursor-pointer">Selanjutnya &rarr;</button>
                    </div>
                </div>
            </section>

            {{-- PANEL 3: DAFTAR BARANG --}}
            <section id="daftar-barang" data-admin-panel="barang" data-admin-panel-index="3" class="admin-tab-panel hidden glass-card rounded-2xl overflow-visible">
                <div class="px-6 py-4 border-b border-slate-200/60 bg-gradient-to-r from-violet-50/60 via-fuchsia-50/40 to-transparent rounded-t-2xl">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-start gap-3">
                            <span class="w-10 h-10 rounded-xl bg-gradient-to-br from-violet-600 to-fuchsia-600 text-white flex items-center justify-center shrink-0 shadow-lg shadow-violet-500/25">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                            </span>
                            <div>
                                <h2 class="text-lg font-bold text-slate-900">Daftar Barang</h2>
                                <p class="text-xs text-slate-600 mt-0.5">Seluruh barang yang diunggah beserta status moderasi &amp; waktu upload.</p>
                            </div>
                        </div>
                        <span id="productsFilteredCountBadge" class="px-3 py-1 text-xs font-bold rounded-full bg-gradient-to-r from-violet-600 to-fuchsia-600 text-white shadow-md shadow-violet-500/25 shrink-0 tabular-nums">
                            {{ $allProducts->count() }} barang
                        </span>
                    </div>
                </div>

                <div class="px-6 pt-3.5 pb-2 bg-white/40 flex flex-wrap items-center justify-between gap-2">
                    <span class="text-xs font-semibold text-slate-600">Filter Status:</span>
                    <div class="inline-flex flex-wrap items-center gap-1.5" role="group" aria-label="Filter status barang">
                        <button type="button" data-product-status-filter="all" class="product-status-filter-btn px-3 py-1.5 rounded-xl text-xs font-semibold bg-gradient-to-r from-violet-600 to-fuchsia-600 text-white shadow-md shadow-violet-500/25 transition-all cursor-pointer">Semua Status</button>
                        <button type="button" data-product-status-filter="approved" class="product-status-filter-btn px-3 py-1.5 rounded-xl text-xs font-semibold bg-white/80 text-slate-600 hover:bg-emerald-50 hover:text-emerald-700 border border-slate-200 transition-all cursor-pointer">Disetujui</button>
                        <button type="button" data-product-status-filter="rejected" class="product-status-filter-btn px-3 py-1.5 rounded-xl text-xs font-semibold bg-white/80 text-slate-600 hover:bg-rose-50 hover:text-rose-700 border border-slate-200 transition-all cursor-pointer">Ditolak</button>
                        <button type="button" data-product-status-filter="dihapus" class="product-status-filter-btn px-3 py-1.5 rounded-xl text-xs font-semibold bg-white/80 text-slate-600 hover:bg-slate-100 hover:text-slate-800 border border-slate-200 transition-all cursor-pointer">Dihapus</button>
                    </div>
                </div>

                <div class="relative z-20 px-6 py-3 border-b border-slate-200/60 bg-white/40 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
                    <div class="relative flex-1">
                        <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                        <input type="search" id="productUserSearchInput" placeholder="Cari ID product (PR-1), nama produk, atau nama pengguna..."
                            class="w-full pl-10 pr-4 py-2 text-xs sm:text-sm text-slate-800 placeholder-slate-400 bg-white/80 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-violet-500 focus:border-violet-400 transition-all">
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <label id="productSortLabelTitle" for="productSortTrigger" class="text-xs font-semibold text-slate-600 whitespace-nowrap">Urutkan:</label>

                        <div id="productSortDropdown" class="relative">
                            <select id="productSortField" class="sr-only" tabindex="-1" aria-hidden="true">
                                <option value="code">ID Product</option>
                                <option value="product_name">Nama Produk</option>
                                <option value="user_name">Nama Pengguna</option>
                                <option value="price">Harga Produk</option>
                                <option value="uploaded_at" selected>Tanggal Upload</option>
                            </select>

                            <button type="button" id="productSortTrigger" aria-haspopup="listbox" aria-expanded="false" aria-labelledby="productSortLabelTitle productSortLabel"
                                class="min-w-[185px] inline-flex items-center justify-between gap-2.5 px-3.5 py-2 text-xs sm:text-sm font-semibold text-slate-800 bg-white/85 hover:bg-violet-50/70 border border-slate-200 hover:border-violet-300 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-violet-500/40 focus:border-violet-500 transition-all cursor-pointer">
                                <span class="inline-flex items-center gap-2 min-w-0">
                                    <svg class="w-4 h-4 text-violet-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h13M3 8h9m-9 4h6m4 0l4 4m0 0l4-4m-4 4V4"/></svg>
                                    <span id="productSortLabel" class="truncate">Tanggal Upload</span>
                                </span>
                                <svg id="productSortChevron" class="w-4 h-4 text-violet-500 shrink-0 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M19 9l-7 7-7-7"/></svg>
                            </button>

                            <div id="productSortMenu" role="listbox" aria-labelledby="productSortLabelTitle"
                                 style="opacity: 0; pointer-events: none; transform: translateY(-6px) scale(.97); transition: opacity .2s cubic-bezier(.22,1,.36,1), transform .24s cubic-bezier(.22,1,.36,1);"
                                 class="absolute right-0 mt-2 w-52 p-1.5 rounded-2xl bg-white/95 backdrop-blur-xl border border-violet-100 shadow-xl shadow-violet-950/10 z-50">
                                @foreach([
                                    ['value' => 'code',         'label' => 'ID Product'],
                                    ['value' => 'product_name', 'label' => 'Nama Produk'],
                                    ['value' => 'user_name',    'label' => 'Nama Pengguna'],
                                    ['value' => 'price',        'label' => 'Harga Produk'],
                                    ['value' => 'uploaded_at',  'label' => 'Tanggal Upload'],
                                ] as $opt)
                                    @php $isSel = $opt['value'] === 'uploaded_at'; @endphp
                                    <button type="button" role="option" data-sort-value="{{ $opt['value'] }}" data-sort-label="{{ $opt['label'] }}"
                                            aria-selected="{{ $isSel ? 'true' : 'false' }}"
                                            class="admin-sort-option w-full flex items-center justify-between gap-2 px-3 py-2 rounded-xl text-left text-xs sm:text-sm transition-colors cursor-pointer {{ $isSel ? 'bg-gradient-to-r from-violet-50 to-fuchsia-50/80 text-violet-700 font-bold' : 'text-slate-700 font-medium hover:bg-violet-50/60 hover:text-violet-700' }}">
                                        <span class="inline-flex items-center gap-2 min-w-0">
                                            <span class="opt-dot w-1.5 h-1.5 rounded-full shrink-0 {{ $isSel ? 'bg-violet-600' : 'bg-slate-300' }}"></span>
                                            <span class="truncate">{{ $opt['label'] }}</span>
                                        </span>
                                        <svg class="opt-check w-4 h-4 text-violet-600 shrink-0 {{ $isSel ? '' : 'opacity-0' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <button type="button" id="productSortDirectionBtn" data-direction="desc" title="Urutan: Menurun (DESC)"
                            aria-label="Ubah arah urutan barang ASC atau DESC"
                            class="w-9 h-9 rounded-xl bg-gradient-to-br from-violet-600 to-fuchsia-600 hover:from-violet-700 hover:to-fuchsia-700 text-white flex items-center justify-center transition-all cursor-pointer shrink-0 shadow-md shadow-violet-500/25">
                            <svg id="productSortArrowIcon" class="w-4 h-4 transition-transform duration-200 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" /></svg>
                        </button>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="modern-table min-w-full divide-y divide-slate-200/60 text-sm">
                        <thead class="bg-slate-50/70 text-slate-500 text-xs">
                            <tr>
                                <th class="px-5 py-3 text-left font-semibold">ID Product</th>
                                <th class="px-5 py-3 text-left font-semibold">Nama Produk</th>
                                <th class="px-5 py-3 text-left font-semibold">Nama Pengguna</th>
                                <th class="px-5 py-3 text-left font-semibold">Harga</th>
                                <th class="px-5 py-3 text-left font-semibold">Status</th>
                                <th class="px-5 py-3 text-left font-semibold">Tgl. Upload</th>
                            </tr>
                        </thead>
                        <tbody id="productsTableBody" class="divide-y divide-slate-200/60 bg-white/60">
                            @forelse($allProducts as $product)
                                @php
                                    $productCode = $product->code ?? ('PR-' . $product->id);
                                    $uploadDt = $product->created_at ? \Carbon\Carbon::parse($product->created_at)->timezone($tz) : null;
                                    $uploadFormatted = $uploadDt
                                        ? ($uploadDt->day . ' ' . ($bulanIndoShort[$uploadDt->month] ?? $uploadDt->format('M')) . ' ' . $uploadDt->year . ' ' . $uploadDt->format('H:i')) : '-';
                                    $uploadTimestamp = $uploadDt ? $uploadDt->timestamp : 0;
                                    $normalizedStatus = in_array($product->status, ['tersedia', 'approved'])
                                        ? 'approved' : ($product->status ?? '');
                                @endphp
                                <tr class="product-data-row hover:bg-violet-50/40"
                                    data-code="{{ mb_strtolower($productCode) }}"
                                    data-id-num="{{ (int) $product->id }}"
                                    data-product-name="{{ mb_strtolower($product->nama_barang ?? '') }}"
                                    data-user-name="{{ mb_strtolower($product->user->name ?? '') }}"
                                    data-price="{{ (int) ($product->harga ?? 0) }}"
                                    data-status="{{ $normalizedStatus }}"
                                    data-uploaded-at="{{ $uploadTimestamp }}">
                                    <td class="px-5 py-3.5 whitespace-nowrap">
                                        <span class="px-2.5 py-0.5 rounded-lg text-xs font-bold bg-violet-50 text-violet-700 border border-violet-200">{{ $productCode }}</span>
                                    </td>
                                    <td class="px-5 py-3.5 font-semibold text-slate-900">
                                        <div>{{ $product->nama_barang }}</div>
                                        @if($product->status === 'rejected' && $product->rejection_reason)
                                            <div class="text-[11px] font-normal text-rose-600 mt-0.5">Alasan: {{ $product->rejection_reason }}</div>
                                        @endif
                                    </td>
                                    <td class="px-5 py-3.5 text-slate-700 whitespace-nowrap">{{ $product->user->name ?? '-' }}</td>
                                    <td class="px-5 py-3.5 font-semibold text-slate-900 whitespace-nowrap">Rp {{ number_format($product->harga, 0, ',', '.') }}</td>
                                    <td class="px-5 py-3.5 whitespace-nowrap">
                                        @if(in_array($product->status, ['tersedia', 'approved']))
                                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">Disetujui</span>
                                        @elseif($product->status === 'pending')
                                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">Pending</span>
                                        @elseif($product->status === 'rejected')
                                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-100 text-rose-800">Ditolak</span>
                                        @elseif($product->status === 'dihapus')
                                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-200 text-slate-700">Dihapus</span>
                                        @else
                                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-800">{{ ucfirst($product->status) }}</span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-3.5 text-slate-600 whitespace-nowrap text-xs">{{ $uploadFormatted }}</td>
                                </tr>
                            @empty
                                <tr id="productsInitialEmptyRow">
                                    <td colspan="6" class="px-6 py-10 text-center text-sm text-slate-500">Belum ada data barang.</td>
                                </tr>
                            @endforelse
                            <tr id="productsSearchEmptyRow" class="hidden">
                                <td colspan="6" class="px-6 py-10 text-center text-sm text-slate-500">Tidak ada barang yang cocok dengan filter atau kata kunci tersebut.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div id="productsPaginationBar" class="px-6 py-3.5 border-t border-slate-200/60 bg-white/40 rounded-b-2xl flex flex-col sm:flex-row items-center justify-between gap-3">
                    <p id="productsPaginationInfo" class="text-xs text-slate-600">Menampilkan 0 - 0 dari 0 barang</p>
                    <div class="flex items-center gap-1.5">
                        <button type="button" id="productsPrevPageBtn" class="px-3 py-1.5 rounded-xl border border-slate-200 bg-white text-xs font-semibold text-slate-700 hover:bg-violet-50 disabled:opacity-40 disabled:pointer-events-none transition-colors cursor-pointer">&larr; Sebelumnya</button>
                        <div id="productsPageNumbers" class="flex items-center gap-1"></div>
                        <button type="button" id="productsNextPageBtn" class="px-3 py-1.5 rounded-xl border border-slate-200 bg-white text-xs font-semibold text-slate-700 hover:bg-violet-50 disabled:opacity-40 disabled:pointer-events-none transition-colors cursor-pointer">Selanjutnya &rarr;</button>
                    </div>
                </div>
            </section>

            {{-- PANEL 4: LAPORAN --}}
            <section id="laporan-masuk" data-admin-panel="laporan" data-admin-panel-index="4" class="admin-tab-panel hidden glass-card rounded-2xl overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200/60 bg-gradient-to-r from-violet-50/60 via-fuchsia-50/40 to-transparent">
                    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
                        <div class="flex items-start gap-3">
                            <span class="w-10 h-10 rounded-xl bg-gradient-to-br from-violet-600 to-fuchsia-600 text-white flex items-center justify-center shrink-0 shadow-lg shadow-violet-500/25">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9"/></svg>
                            </span>
                            <div>
                                <h2 class="text-lg font-bold text-slate-900">Laporan Barang &amp; Pengguna</h2>
                                <p class="text-xs text-slate-600 mt-0.5">Laporan yang dikirim mahasiswa dari halaman detail barang.</p>
                            </div>
                        </div>
                        <span id="reportsFilteredCountBadge" class="self-start sm:self-auto px-3 py-1 text-xs font-bold rounded-full bg-gradient-to-r from-violet-600 to-fuchsia-600 text-white shadow-md shadow-violet-500/25 tabular-nums">
                            {{ $pendingReportsCount }} Pending &middot; {{ $reportsList->count() }} Total
                        </span>
                    </div>
                </div>

                <div class="px-6 py-3.5 border-b border-slate-200/60 bg-white/40 flex flex-wrap items-center justify-between gap-3">
                    <div class="inline-flex flex-wrap items-center gap-1.5" role="group" aria-label="Filter jenis target laporan">
                        <button type="button" data-report-target-filter="all" class="report-target-filter-btn px-3 py-1.5 rounded-xl text-xs font-semibold bg-gradient-to-r from-violet-600 to-fuchsia-600 text-white shadow-md shadow-violet-500/25 transition-all cursor-pointer">Semua Jenis</button>
                        <button type="button" data-report-target-filter="product" class="report-target-filter-btn px-3 py-1.5 rounded-xl text-xs font-semibold bg-white/80 text-slate-600 hover:bg-violet-50 hover:text-violet-700 border border-slate-200 transition-all cursor-pointer">Barang</button>
                        <button type="button" data-report-target-filter="user" class="report-target-filter-btn px-3 py-1.5 rounded-xl text-xs font-semibold bg-white/80 text-slate-600 hover:bg-fuchsia-50 hover:text-fuchsia-700 border border-slate-200 transition-all cursor-pointer">Pengguna</button>
                    </div>
                    <div class="inline-flex flex-wrap items-center gap-1.5" role="group" aria-label="Filter status laporan">
                        <button type="button" data-report-status-filter="all" class="report-status-filter-btn px-3 py-1.5 rounded-xl text-xs font-semibold bg-gradient-to-r from-violet-600 to-fuchsia-600 text-white shadow-md shadow-violet-500/25 transition-all cursor-pointer">Semua Status</button>
                        <button type="button" data-report-status-filter="pending" class="report-status-filter-btn px-3 py-1.5 rounded-xl text-xs font-semibold bg-white/80 text-slate-600 hover:bg-amber-50 hover:text-amber-700 border border-slate-200 transition-all cursor-pointer">Menunggu</button>
                        <button type="button" data-report-status-filter="resolved" class="report-status-filter-btn px-3 py-1.5 rounded-xl text-xs font-semibold bg-white/80 text-slate-600 hover:bg-emerald-50 hover:text-emerald-700 border border-slate-200 transition-all cursor-pointer">Selesai</button>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="modern-table min-w-full divide-y divide-slate-200/60 text-sm">
                        <thead class="bg-slate-50/70 text-slate-500 text-xs">
                            <tr>
                                <th class="px-5 py-3 text-left font-semibold">Target Laporan</th>
                                <th class="px-5 py-3 text-left font-semibold">Pelapor</th>
                                <th class="px-5 py-3 text-left font-semibold">Alasan</th>
                                <th class="px-5 py-3 text-left font-semibold">Status</th>
                                <th class="px-5 py-3 text-right font-semibold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="reportsTableBody" class="divide-y divide-slate-200/60 bg-white/60">
                            @forelse($reportsList as $report)
                                @php
                                    $repDt = $report->created_at ? \Carbon\Carbon::parse($report->created_at)->timezone($tz) : null;
                                    $repTimeFormatted = $repDt
                                        ? ($repDt->day . ' ' . ($bulanIndoShort[$repDt->month] ?? $repDt->format('M')) . ' ' . $repDt->year . ' • ' . $repDt->format('H:i')) : '-';
                                    $reportedUser = $report->reportedUser;
                                    $isReportedSuspended = $reportedUser
                                        ? (method_exists($reportedUser, 'isSuspended')
                                            ? $reportedUser->isSuspended()
                                            : ($reportedUser->suspended_until && now()->lt(\Carbon\Carbon::parse($reportedUser->suspended_until)))) : false;
                                    $reportedSuspendedLabel = ($isReportedSuspended && $reportedUser && $reportedUser->suspended_until)
                                        ? \Carbon\Carbon::parse($reportedUser->suspended_until)->timezone($tz)->format('d M Y H:i') : '';
                                    $reporterReasonText = trim(($report->reason_option ?? '') . (!empty($report->custom_reason) ? ' — ' . trim($report->custom_reason) : ''));
                                    $alreadyWarned = (bool) ($report->warning_sent ?? false);
                                @endphp
                                <tr class="report-data-row hover:bg-violet-50/40"
                                    data-report-id="{{ $report->id }}"
                                    data-report-target="{{ $report->target_type }}"
                                    data-report-status="{{ $report->status }}">
                                    <td class="px-5 py-3.5 align-top">
                                        @if($report->target_type === 'product')
                                            <span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-violet-100 text-violet-700 mb-1">Barang</span>
                                            <div class="font-bold text-slate-900">{{ $report->product->nama_barang ?? 'Barang telah dihapus' }}</div>
                                            @if($reportedUser)<div class="text-xs text-slate-500 mt-0.5">Penjual: {{ $reportedUser->name }}</div>@endif
                                        @else
                                            <span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-fuchsia-100 text-fuchsia-700 mb-1">Pengguna</span>
                                            <div class="font-bold text-slate-900">{{ $reportedUser->name ?? 'Pengguna tidak ditemukan' }}</div>
                                            @if($reportedUser)<div class="text-xs text-slate-500 mt-0.5">{{ $reportedUser->email }}</div>@endif
                                        @endif
                                    </td>
                                    <td class="px-5 py-3.5 align-top whitespace-nowrap">
                                        <div class="font-medium text-slate-900">{{ $report->reporter->name ?? '-' }}</div>
                                        <div class="text-xs text-slate-500">{{ $repTimeFormatted }}</div>
                                    </td>
                                    <td class="px-5 py-3.5 align-top max-w-xs">
                                        <div class="font-semibold text-slate-800">{{ $report->reason_option }}</div>
                                        @if(!empty($report->custom_reason))
                                            <p class="text-xs text-slate-600 mt-1 bg-slate-50 border border-slate-200 rounded-xl p-2 whitespace-pre-line">{{ $report->custom_reason }}</p>
                                        @endif
                                    </td>
                                    <td class="px-5 py-3.5 align-top whitespace-nowrap">
                                        @if($report->status === 'resolved')
                                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">Selesai</span>
                                        @else
                                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">Menunggu</span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-3.5 align-top text-right whitespace-nowrap">
                                        <div class="inline-flex items-center gap-1.5">
                                            @if($reportedUser && !$alreadyWarned && $report->status !== 'resolved')
                                                <button type="button" onclick="openWarningModal(this)"
                                                    data-report-id="{{ $report->id }}"
                                                    data-resolve-url="{{ route('admin.reports.resolve', $report->id) }}"
                                                    data-user-name="{{ $reportedUser->name }}"
                                                    data-user-email="{{ $reportedUser->email }}"
                                                    data-report-reason="{{ $reporterReasonText }}"
                                                    data-suspended="{{ $isReportedSuspended ? '1' : '0' }}"
                                                    data-suspended-until-label="{{ $reportedSuspendedLabel }}"
                                                    data-warn-url="{{ route('admin.users.warn', $reportedUser->id) }}"
                                                    data-unsuspend-url="{{ route('admin.users.unsuspend', $reportedUser->id) }}"
                                                    title="Beri Peringatan / Suspend"
                                                    aria-label="Beri Peringatan Pelanggaran"
                                                    class="report-warn-btn p-2 rounded-xl text-violet-700 hover:bg-violet-50 border border-slate-200 transition-colors cursor-pointer">
                                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path fill-rule="evenodd" d="M9.401 3.003c1.155-2 4.043-2 5.197 0l7.355 12.748c1.154 2-.29 4.5-2.599 4.5H4.645c-2.309 0-3.752-2.5-2.598-4.5L9.4 3.003zM12 8.25a.75.75 0 01.75.75v3.75a.75.75 0 01-1.5 0V9a.75.75 0 01.75-.75zm0 8.25a.75.75 0 100-1.5.75.75 0 000 1.5z" clip-rule="evenodd" /></svg>
                                                </button>
                                            @endif

                                            @if($reportedUser && $isReportedSuspended)
                                                <form action="{{ route('admin.users.unsuspend', $reportedUser->id) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="px-3 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-semibold transition-colors cursor-pointer">
                                                        Batalkan
                                                    </button>
                                                </form>
                                            @endif

                                            @if($report->status === 'resolved')
                                                <span class="text-xs text-slate-400 px-2">Ditinjau</span>
                                            @elseif(!$reportedUser)
                                                <form action="{{ route('admin.reports.resolve', $report->id) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="px-3 py-1.5 rounded-xl bg-gradient-to-r from-violet-600 to-fuchsia-600 hover:from-violet-700 hover:to-fuchsia-700 text-white text-xs font-semibold shadow-md shadow-violet-500/25 hover:-translate-y-0.5 transition-all cursor-pointer">Tandai Selesai</button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr id="reportsInitialEmptyRow">
                                    <td colspan="5" class="px-6 py-12 text-center">
                                        <div class="w-12 h-12 mx-auto rounded-2xl bg-emerald-50 text-emerald-500 flex items-center justify-center mb-3">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                        </div>
                                        <p class="text-sm font-semibold text-slate-700">Belum ada laporan yang masuk.</p>
                                        <p class="text-xs text-slate-500 mt-0.5">Laporan baru akan muncul di sini.</p>
                                    </td>
                                </tr>
                            @endforelse
                            <tr id="reportsFilterEmptyRow" class="hidden">
                                <td colspan="5" class="px-6 py-8 text-center text-sm text-slate-500">Tidak ada laporan yang cocok dengan filter tersebut.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

        </div>
    </div>
</div>
@endsection

@push('modals')
    {{-- MODAL DETAIL & MODERASI BARANG --}}
    <div id="moderasiModal" style="display: none;" class="hidden items-center justify-center p-4">
        <div class="bg-white/95 backdrop-blur-2xl rounded-3xl shadow-2xl shadow-violet-500/20 max-w-2xl w-full max-h-[90vh] overflow-y-auto border border-white/80">
            <div class="relative px-6 py-4 border-b border-slate-200/60 flex items-center justify-between sticky top-0 bg-white/80 backdrop-blur z-10">
                <div class="flex items-center gap-2.5">
                    <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-violet-600 to-fuchsia-600 text-white flex items-center justify-center shadow-md shadow-violet-500/25">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    </span>
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-widest text-violet-700">Moderasi Produk</span>
                        <h3 id="modalNamaBarang" class="text-lg font-bold text-slate-900 leading-tight">Detail Barang</h3>
                    </div>
                </div>
                <button type="button" onclick="closeModerasiModal()" aria-label="Tutup" class="p-2 rounded-xl text-slate-400 hover:text-slate-700 hover:bg-slate-100 cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="p-6 space-y-5">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="rounded-2xl border border-slate-200 bg-slate-50 overflow-hidden flex items-center justify-center h-56">
                        <img id="modalFoto" src="" alt="Foto Produk" class="w-full h-full object-cover hidden">
                        <span id="modalNoFoto" class="text-xs text-slate-400">Tidak ada foto produk</span>
                    </div>
                    <div class="space-y-3 text-sm">
                        <div>
                            <span id="modalKategori" class="inline-block px-2.5 py-0.5 text-xs font-semibold rounded-full bg-violet-50 text-violet-700 border border-violet-200">Kategori</span>
                            <p id="modalHarga" class="mt-2 text-2xl font-extrabold bg-gradient-to-r from-violet-600 to-fuchsia-600 bg-clip-text text-transparent tabular-nums">Rp 0</p>
                        </div>
                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 space-y-1 text-xs">
                            <p class="font-semibold text-slate-800">ID User: <span id="modalIdUser" class="font-bold text-violet-700">-</span></p>
                            <p class="font-semibold text-slate-800">Penjual: <span id="modalPenjual" class="font-normal text-slate-600">-</span></p>
                            <p class="font-semibold text-slate-800">Email: <span id="modalEmail" class="font-normal text-slate-600">-</span></p>
                            <p class="font-semibold text-slate-800">WhatsApp: <span id="modalWa" class="font-normal text-slate-600">-</span></p>
                        </div>
                        <div class="text-xs text-slate-600 space-y-1">
                            <p><span class="font-semibold text-slate-800">Serah Terima:</span> <span id="modalMetode">-</span></p>
                            <p><span class="font-semibold text-slate-800">Titik Lokasi:</span> <span id="modalLokasi">-</span></p>
                        </div>
                    </div>
                </div>

                <div>
                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Deskripsi Barang</h4>
                    <div id="modalDeskripsi" class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-700 whitespace-pre-line">-</div>
                </div>

                <div id="modalVideoWrapper" class="hidden">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Video Review</h4>
                    <video id="modalVideo" controls class="w-full max-h-64 rounded-xl border border-slate-200 bg-black"></video>
                </div>

                <div class="pt-4 border-t border-slate-200/60 space-y-4">
                    <form id="modalApproveForm" action="" method="POST">
                        @csrf
                        <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-gradient-to-r from-emerald-500 to-teal-500 hover:from-emerald-600 hover:to-teal-600 text-white text-sm font-bold shadow-md shadow-emerald-500/25 hover:-translate-y-0.5 transition-all cursor-pointer">
                            Konfirmasi &amp; Tampilkan ke Katalog
                        </button>
                    </form>
                    <form id="modalRejectForm" action="" method="POST" class="p-4 rounded-xl bg-rose-50/70 border border-rose-200 space-y-2.5">
                        @csrf
                        <label for="modalRejectionReason" class="block text-xs font-bold text-rose-800">
                            Alasan Penolakan <span class="font-normal text-rose-600">(Wajib diisi jika menolak barang)</span>
                        </label>
                        <textarea id="modalRejectionReason" name="rejection_reason" rows="2" required
                            placeholder="Contoh: Barang termasuk kategori terlarang di lingkungan kampus..."
                            class="w-full px-3 py-2 rounded-xl border border-rose-300 bg-white text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-rose-500"></textarea>
                        <button type="submit" class="w-full py-2 px-4 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-sm font-bold transition-colors cursor-pointer">Tolak Barang</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL PERINGATAN PELANGGARAN & SUSPEND --}}
    <div id="warningModal" style="display: none;" class="hidden items-center justify-center p-4">
        <div class="bg-white/95 backdrop-blur-2xl rounded-3xl shadow-2xl shadow-violet-500/20 max-w-md w-full border border-white/80 overflow-visible">
            <div class="relative px-6 py-4 bg-gradient-to-r from-violet-50/70 via-fuchsia-50/50 to-transparent border-b border-slate-200/60 flex items-center justify-between rounded-t-3xl">
                <div class="flex items-center gap-2.5">
                    <span class="w-9 h-9 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path fill-rule="evenodd" d="M9.401 3.003c1.155-2 4.043-2 5.197 0l7.355 12.748c1.154 2-.29 4.5-2.599 4.5H4.645c-2.309 0-3.752-2.5-2.598-4.5L9.4 3.003zM12 8.25a.75.75 0 01.75.75v3.75a.75.75 0 01-1.5 0V9a.75.75 0 01.75-.75zm0 8.25a.75.75 0 100-1.5.75.75 0 000 1.5z" clip-rule="evenodd" /></svg>
                    </span>
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Peringatan &amp; Suspend</h3>
                        <p id="warningTargetUser" class="text-xs text-slate-600">-</p>
                    </div>
                </div>
                <button type="button" onclick="closeWarningModal()" aria-label="Tutup" class="p-1.5 rounded-xl text-slate-400 hover:text-slate-700 hover:bg-slate-100 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>

            <div class="p-6 space-y-4">
                <div id="activeSuspendBanner" class="hidden p-3 rounded-xl bg-amber-50 border border-amber-200 flex items-center justify-between gap-2.5">
                    <div class="text-xs text-amber-900">
                        <p class="font-bold">Akun sedang disuspend</p>
                        <p id="activeSuspendUntilText" class="text-[11px] text-amber-800 mt-0.5">-</p>
                    </div>
                    <button type="button" id="btnUnsuspendUser" class="px-3 py-1.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold shrink-0 cursor-pointer transition-colors">Batalkan</button>
                </div>

                <form id="warningForm" action="" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label for="warningReasonInput" class="block text-xs font-bold text-slate-700 mb-1.5">Alasan Pelanggaran <span class="text-rose-600">*</span></label>
                        <textarea id="warningReasonInput" name="reason" rows="3" required placeholder="Tuliskan alasan pelanggaran pengguna..."
                            class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-violet-50/30 text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-violet-500 focus:border-violet-400 transition-all"></textarea>
                    </div>

                    <div class="relative z-20">
                        <label id="warningDurationLabelTitle" for="warningSuspendTrigger" class="block text-xs font-bold text-slate-700 mb-1.5">Durasi Suspend</label>

                        <div id="warningSuspendDropdown" class="relative">
                            <select id="warningSuspendDuration" name="suspend_duration" class="sr-only" tabindex="-1" aria-hidden="true">
                                <option value="none" selected>Tidak Disuspend (Peringatan saja)</option>
                                <option value="1_day">Sehari (24 Jam)</option>
                                <option value="1_week">Seminggu (7 Hari)</option>
                                <option value="1_month">Sebulan (30 Hari)</option>
                            </select>

                            <button type="button" id="warningSuspendTrigger" aria-haspopup="listbox" aria-expanded="false" aria-labelledby="warningDurationLabelTitle warningSuspendLabel"
                                class="w-full inline-flex items-center justify-between gap-2.5 px-3.5 py-2.5 text-sm font-semibold text-slate-800 bg-white/90 hover:bg-violet-50/70 border border-slate-200 hover:border-violet-300 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-violet-500/40 focus:border-violet-500 transition-all cursor-pointer">
                                <span class="inline-flex items-center gap-2 min-w-0">
                                    <svg class="w-4 h-4 text-violet-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    <span id="warningSuspendLabel" class="truncate">Tidak Disuspend (Peringatan saja)</span>
                                </span>
                                <svg id="warningSuspendChevron" class="w-4 h-4 text-violet-500 shrink-0 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M19 9l-7 7-7-7"/></svg>
                            </button>

                            <div id="warningSuspendMenu" role="listbox" aria-labelledby="warningDurationLabelTitle"
                                 style="opacity: 0; pointer-events: none; transform: translateY(-6px) scale(.97); transition: opacity .2s cubic-bezier(.22,1,.36,1), transform .24s cubic-bezier(.22,1,.36,1);"
                                 class="absolute left-0 right-0 mt-2 p-1.5 rounded-2xl bg-white/95 backdrop-blur-xl border border-violet-100 shadow-xl shadow-violet-950/10 z-50">
                                @foreach([
                                    ['value' => 'none',    'label' => 'Tidak Disuspend (Peringatan saja)'],
                                    ['value' => '1_day',   'label' => 'Sehari (24 Jam)'],
                                    ['value' => '1_week',  'label' => 'Seminggu (7 Hari)'],
                                    ['value' => '1_month', 'label' => 'Sebulan (30 Hari)'],
                                ] as $opt)
                                    @php $isSel = $opt['value'] === 'none'; @endphp
                                    <button type="button" role="option" data-sort-value="{{ $opt['value'] }}" data-sort-label="{{ $opt['label'] }}"
                                            aria-selected="{{ $isSel ? 'true' : 'false' }}"
                                            class="admin-sort-option w-full flex items-center justify-between gap-2 px-3 py-2 rounded-xl text-left text-sm transition-colors cursor-pointer {{ $isSel ? 'bg-gradient-to-r from-violet-50 to-fuchsia-50/80 text-violet-700 font-bold' : 'text-slate-700 font-medium hover:bg-violet-50/60 hover:text-violet-700' }}">
                                        <span class="inline-flex items-center gap-2 min-w-0">
                                            <span class="opt-dot w-1.5 h-1.5 rounded-full shrink-0 {{ $isSel ? 'bg-violet-600' : 'bg-slate-300' }}"></span>
                                            <span class="truncate">{{ $opt['label'] }}</span>
                                        </span>
                                        <svg class="opt-check w-4 h-4 text-violet-600 shrink-0 {{ $isSel ? '' : 'opacity-0' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-2">
                        <button type="button" onclick="closeWarningModal()" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50 cursor-pointer">Batal</button>
                        <button type="submit" class="px-4 py-2 rounded-xl bg-gradient-to-r from-violet-600 to-fuchsia-600 hover:from-violet-700 hover:to-fuchsia-700 text-white text-xs font-bold shadow-md shadow-violet-500/25 hover:-translate-y-0.5 transition-all cursor-pointer">Simpan &amp; Kirim</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- MODAL KIRIM PESAN ADMIN --}}
    <div id="adminMessageModal" style="display: none;" class="hidden items-center justify-center p-4">
        <div class="bg-white/95 backdrop-blur-2xl rounded-3xl shadow-2xl shadow-violet-500/20 max-w-md w-full border border-white/80 overflow-hidden">
            <div class="relative px-6 py-4 bg-gradient-to-r from-violet-50/70 via-fuchsia-50/50 to-transparent border-b border-slate-200/60 flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <span class="w-9 h-9 rounded-xl bg-violet-100 text-violet-700 flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                    </span>
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Pesan Resmi Admin</h3>
                        <p id="messageTargetUser" class="text-xs text-slate-600">-</p>
                    </div>
                </div>
                <button type="button" onclick="closeAdminMessageModal()" aria-label="Tutup" class="p-1.5 rounded-xl text-slate-400 hover:text-slate-700 hover:bg-slate-100 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>
            <form id="adminMessageForm" action="" method="POST" class="p-6 space-y-4">
                @csrf
                <div>
                    <label for="adminMessageBody" class="block text-xs font-bold text-slate-700 mb-1.5">Isi Pesan <span class="text-rose-600">*</span></label>
                    <textarea id="adminMessageBody" name="body" rows="3" required placeholder="Tulis pesan untuk pengguna..."
                        class="w-full px-3 py-2 rounded-xl border border-slate-200 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-violet-500"></textarea>
                    <p class="mt-1.5 text-[11px] text-slate-500">Pesan ini tampil di halaman chat mahasiswa dan tidak dapat dibalas.</p>
                </div>
                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" onclick="closeAdminMessageModal()" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50 cursor-pointer">Batal</button>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-gradient-to-r from-violet-600 to-fuchsia-600 hover:from-violet-700 hover:to-fuchsia-700 text-white text-xs font-bold shadow-md shadow-violet-500/25 hover:-translate-y-0.5 transition-all cursor-pointer">Kirim Pesan</button>
                </div>
            </form>
        </div>
    </div>
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
    <script>
        function attachModalToBody(modalEl) {
            if (!modalEl) return;
            if (modalEl.parentElement !== document.body) document.body.appendChild(modalEl);
            modalEl.style.position = 'fixed';
            modalEl.style.top = '0'; modalEl.style.left = '0';
            modalEl.style.right = '0'; modalEl.style.bottom = '0';
            modalEl.style.width = '100vw'; modalEl.style.height = '100vh';
            modalEl.style.zIndex = '2147483647';
            modalEl.style.backgroundColor = 'rgba(15, 23, 42, 0.55)';
            modalEl.style.backdropFilter = 'blur(8px)';
            modalEl.style.webkitBackdropFilter = 'blur(8px)';
        }
        function showOverlayModal(modalEl) {
            if (!modalEl) return;
            attachModalToBody(modalEl);
            modalEl.classList.remove('hidden');
            modalEl.classList.add('flex');
            modalEl.style.display = 'flex';
        }
        function hideOverlayModal(modalEl) {
            if (!modalEl) return;
            modalEl.classList.add('hidden');
            modalEl.classList.remove('flex');
            modalEl.style.display = 'none';
        }

        document.addEventListener('DOMContentLoaded', function () {
            ['moderasiModal', 'warningModal', 'adminMessageModal'].forEach(function (id) {
                const el = document.getElementById(id);
                if (el) { attachModalToBody(el); hideOverlayModal(el); }
            });

            // 1. TAB TRANSITION
            const navButtons = Array.from(document.querySelectorAll('.admin-nav-btn'));
            const panels = Array.from(document.querySelectorAll('.admin-tab-panel'));

            if (navButtons.length && panels.length) {
                let currentIndex = 0;
                let transitionTimer = null;
                const outDuration = 140;
                const inDuration = 180;

                const activeClasses = ['bg-gradient-to-r','from-violet-600','to-fuchsia-600','text-white','hover:text-white','font-semibold','shadow-md','shadow-violet-500/25'];
                const inactiveClasses = ['text-slate-600','font-medium','hover:bg-violet-50','hover:text-violet-700'];
                const legacyClasses = ['bg-slate-900','hover:bg-slate-100'];

                function setActiveNav(targetIndex) {
                    navButtons.forEach((btn, idx) => {
                        const rawIndex = Number(btn.dataset.adminTabIndex);
                        const btnIndex = Number.isFinite(rawIndex) ? rawIndex : idx;
                        const isActive = btnIndex === targetIndex;
                        const badge = btn.querySelector('.admin-badge-count');

                        btn.classList.toggle('is-active', isActive);
                        if (isActive) btn.setAttribute('aria-current', 'page');
                        else btn.removeAttribute('aria-current');

                        btn.classList.remove(...activeClasses, ...inactiveClasses, ...legacyClasses);
                        btn.classList.add(...(isActive ? activeClasses : inactiveClasses));

                        if (badge) {
                            badge.classList.remove('bg-white','text-violet-700','text-slate-900','bg-slate-900','bg-gradient-to-r','from-violet-600','to-fuchsia-600','text-white');
                            if (isActive) badge.classList.add('bg-white','text-violet-700');
                            else badge.classList.add('bg-gradient-to-r','from-violet-600','to-fuchsia-600','text-white');
                        }
                    });
                }

                function switchToTab(nextIndex, instant = false) {
                    if (nextIndex < 0 || nextIndex >= panels.length) return;
                    if (nextIndex === currentIndex && !instant) return;
                    if (transitionTimer) { clearTimeout(transitionTimer); transitionTimer = null; }

                    const currentPanel = panels[currentIndex];
                    const nextPanel = panels[nextIndex];
                    const movingForward = nextIndex > currentIndex;
                    setActiveNav(nextIndex);

                    if (instant) {
                        panels.forEach((panel, idx) => {
                            panel.classList.toggle('hidden', idx !== nextIndex);
                            panel.style.transition = ''; panel.style.transform = ''; panel.style.opacity = '';
                        });
                        currentIndex = nextIndex;
                        return;
                    }

                    panels.forEach((panel, idx) => {
                        if (idx !== currentIndex) {
                            panel.classList.add('hidden');
                            panel.style.transition = ''; panel.style.transform = ''; panel.style.opacity = '';
                        }
                    });

                    currentPanel.style.transition = `transform ${outDuration}ms ease-out, opacity ${outDuration}ms ease-out`;
                    currentPanel.style.opacity = '0';
                    currentPanel.style.transform = movingForward ? 'translateX(-14px)' : 'translateX(14px)';

                    transitionTimer = setTimeout(() => {
                        currentPanel.classList.add('hidden');
                        currentPanel.style.transition = ''; currentPanel.style.transform = ''; currentPanel.style.opacity = '';

                        nextPanel.classList.remove('hidden');
                        nextPanel.style.transition = 'none';
                        nextPanel.style.opacity = '0';
                        nextPanel.style.transform = movingForward ? 'translateX(14px)' : 'translateX(-14px)';
                        void nextPanel.offsetWidth;
                        nextPanel.style.transition = `transform ${inDuration}ms cubic-bezier(0.22, 1, 0.36, 1), opacity ${inDuration}ms ease-out`;
                        nextPanel.style.opacity = '1';
                        nextPanel.style.transform = 'translateX(0)';
                        currentIndex = nextIndex;

                        transitionTimer = setTimeout(() => {
                            nextPanel.style.transition = ''; nextPanel.style.transform = ''; nextPanel.style.opacity = '';
                            transitionTimer = null;
                        }, inDuration);
                    }, outDuration);
                }

                const hashMap = {'#ringkasan':0,'#moderasi-barang':1,'#daftar-pengguna':2,'#daftar-barang':3,'#laporan-masuk':4};

                document.querySelectorAll('[data-admin-tab-index]').forEach((trigger) => {
                    trigger.addEventListener('click', function (e) {
                        const targetIndex = Number(this.dataset.adminTabIndex);
                        const href = this.getAttribute('href') || '';
                        const hashIndex = href.indexOf('#');
                        const hash = hashIndex !== -1 ? href.slice(hashIndex) : '#ringkasan';
                        if (window.location.pathname === new URL(this.href, window.location.origin).pathname) {
                            e.preventDefault();
                            history.replaceState(null, '', hash);
                            try { sessionStorage.setItem('admin-active-tab', hash); } catch (err) {}
                            switchToTab(targetIndex, false);
                        }
                    });
                });

                let initialHash = window.location.hash;
                if (!initialHash || !Object.prototype.hasOwnProperty.call(hashMap, initialHash)) {
                    try { initialHash = sessionStorage.getItem('admin-active-tab') || ''; } catch (err) { initialHash = ''; }
                }

                if (initialHash && Object.prototype.hasOwnProperty.call(hashMap, initialHash)) {
                    history.replaceState(null, '', initialHash);
                    switchToTab(hashMap[initialHash], true);
                } else {
                    setActiveNav(0);
                }
            }

            // 2. CHARTS
            const approvedItems = @json($approvedProductsPayload);
            const rejectedItems = @json($rejectedProductsPayload);
            const userItems = @json($usersPayload);
            const productsCanvas = document.getElementById('productsAccumulationChart');
            const usersCanvas = document.getElementById('usersAccumulationChart');
            const rangeButtons = Array.from(document.querySelectorAll('.chart-range-btn'));
            const productsSubtitle = document.getElementById('productsChartSubtitle');
            const usersSubtitle = document.getElementById('usersChartSubtitle');

            if (productsCanvas && usersCanvas && typeof Chart !== 'undefined') {
                const bulanShort = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];

                function buildBuckets(rangeKey) {
                    const now = new Date();
                    const buckets = [];
                    if (rangeKey === 'day') {
                        const endOfHour = new Date(now.getFullYear(), now.getMonth(), now.getDate(), now.getHours(), 0, 0, 0);
                        for (let i = 11; i >= 0; i--) {
                            const end = new Date(endOfHour.getTime() - i * 2 * 3600 * 1000);
                            buckets.push({ label: `${String(end.getHours()).padStart(2, '0')}:00`, endTs: Math.floor(end.getTime() / 1000) });
                        }
                        return { buckets, labelText: 'Rentang: Sehari (24 jam terakhir)' };
                    }
                    if (rangeKey === 'month') {
                        const todayEnd = new Date(now.getFullYear(), now.getMonth(), now.getDate(), 23, 59, 59, 999);
                        for (let i = 9; i >= 0; i--) {
                            const end = new Date(todayEnd.getTime() - i * 3 * 86400 * 1000);
                            buckets.push({ label: `${end.getDate()} ${bulanShort[end.getMonth()]}`, endTs: Math.floor(end.getTime() / 1000) });
                        }
                        return { buckets, labelText: 'Rentang: Sebulan (30 hari terakhir)' };
                    }
                    if (rangeKey === 'year') {
                        const currentYear = now.getFullYear();
                        for (let m = 0; m < 12; m++) {
                            const endOfMonth = new Date(currentYear, m + 1, 0, 23, 59, 59, 999);
                            buckets.push({ label: bulanShort[m], endTs: Math.floor(endOfMonth.getTime() / 1000) });
                        }
                        return { buckets, labelText: 'Rentang: Setahun (Jan – Des)' };
                    }
                    const todayEnd = new Date(now.getFullYear(), now.getMonth(), now.getDate(), 23, 59, 59, 999);
                    for (let i = 6; i >= 0; i--) {
                        const dayEnd = new Date(todayEnd.getTime() - i * 86400 * 1000);
                        buckets.push({ label: `${dayEnd.getDate()} ${bulanShort[dayEnd.getMonth()]}`, endTs: Math.floor(dayEnd.getTime() / 1000) });
                    }
                    return { buckets, labelText: 'Rentang: Seminggu (7 hari terakhir)' };
                }

                function computeCumulativeSeries(items, buckets) {
                    return buckets.map((b) => items.reduce((acc, item) => (item.ts > 0 && item.ts <= b.endTs ? acc + 1 : acc), 0));
                }

                function createVioletLineGradient(ctx, chartArea) {
                    if (!chartArea) return '#7c3aed';
                    const grad = ctx.createLinearGradient(chartArea.left, 0, chartArea.right, 0);
                    grad.addColorStop(0, '#8b5cf6'); grad.addColorStop(0.5, '#a855f7'); grad.addColorStop(1, '#d946ef');
                    return grad;
                }
                function createVioletAreaGradient(ctx, chartArea) {
                    if (!chartArea) return 'rgba(139, 92, 246, 0.14)';
                    const grad = ctx.createLinearGradient(0, chartArea.top, 0, chartArea.bottom);
                    grad.addColorStop(0, 'rgba(168, 85, 247, 0.28)'); grad.addColorStop(1, 'rgba(217, 70, 239, 0.02)');
                    return grad;
                }

                const initial = buildBuckets('week');

                const productsChart = new Chart(productsCanvas.getContext('2d'), {
                    type: 'line',
                    data: {
                        labels: initial.buckets.map((b) => b.label),
                        datasets: [
                            { label: 'Barang Disetujui', data: computeCumulativeSeries(approvedItems, initial.buckets),
                              borderColor: '#10b981', backgroundColor: 'rgba(16, 185, 129, 0.10)', borderWidth: 2.5, tension: 0.4, pointRadius: 3.5, pointHoverRadius: 6, pointBackgroundColor: '#10b981', pointBorderColor: '#fff', pointBorderWidth: 2, fill: false },
                            { label: 'Barang Ditolak', data: computeCumulativeSeries(rejectedItems, initial.buckets),
                              borderColor: '#f43f5e', backgroundColor: 'rgba(244, 63, 94, 0.10)', borderWidth: 2.5, tension: 0.4, pointRadius: 3.5, pointHoverRadius: 6, pointBackgroundColor: '#f43f5e', pointBorderColor: '#fff', pointBorderWidth: 2, fill: false },
                        ],
                    },
                    options: {
                        responsive: true, maintainAspectRatio: false,
                        interaction: { mode: 'index', intersect: false },
                        plugins: { legend: { display: false } },
                        scales: {
                            y: { beginAtZero: true, ticks: { precision: 0, color: '#64748b', font: { size: 11 } }, grid: { color: 'rgba(148,163,184,0.15)' } },
                            x: { ticks: { color: '#64748b', font: { size: 11 } }, grid: { display: false } },
                        },
                    },
                });

                const usersChart = new Chart(usersCanvas.getContext('2d'), {
                    type: 'line',
                    data: {
                        labels: initial.buckets.map((b) => b.label),
                        datasets: [{
                            label: 'Akumulasi Pengguna',
                            data: computeCumulativeSeries(userItems, initial.buckets),
                            borderColor: function (context) { const chart = context.chart; return createVioletLineGradient(chart.ctx, chart.chartArea); },
                            backgroundColor: function (context) { const chart = context.chart; return createVioletAreaGradient(chart.ctx, chart.chartArea); },
                            borderWidth: 2.5, tension: 0.4, pointRadius: 3.5, pointBackgroundColor: '#a855f7', pointBorderColor: '#fff', pointBorderWidth: 2, pointHoverRadius: 6, fill: true,
                        }],
                    },
                    options: {
                        responsive: true, maintainAspectRatio: false,
                        interaction: { mode: 'index', intersect: false },
                        plugins: { legend: { display: false } },
                        scales: {
                            y: { beginAtZero: true, ticks: { precision: 0, color: '#64748b', font: { size: 11 } }, grid: { color: 'rgba(148,163,184,0.15)' } },
                            x: { ticks: { color: '#64748b', font: { size: 11 } }, grid: { display: false } },
                        },
                    },
                });

                const activeRangeClasses = ['bg-gradient-to-r','from-violet-600','to-fuchsia-600','text-white','shadow-md','shadow-violet-500/25'];

                function applyChartRange(rangeKey) {
                    const { buckets, labelText } = buildBuckets(rangeKey);
                    const labels = buckets.map((b) => b.label);
                    productsChart.data.labels = labels;
                    productsChart.data.datasets[0].data = computeCumulativeSeries(approvedItems, buckets);
                    productsChart.data.datasets[1].data = computeCumulativeSeries(rejectedItems, buckets);
                    productsChart.update();
                    usersChart.data.labels = labels;
                    usersChart.data.datasets[0].data = computeCumulativeSeries(userItems, buckets);
                    usersChart.update();
                    if (productsSubtitle) productsSubtitle.textContent = labelText;
                    if (usersSubtitle) usersSubtitle.textContent = labelText;
                    rangeButtons.forEach((btn) => {
                        const active = btn.dataset.chartRange === rangeKey;
                        btn.classList.remove(...activeRangeClasses, 'text-slate-600', 'hover:text-violet-700');
                        if (active) btn.classList.add(...activeRangeClasses);
                        else btn.classList.add('text-slate-600', 'hover:text-violet-700');
                    });
                }

                rangeButtons.forEach((btn) => btn.addEventListener('click', () => applyChartRange(btn.dataset.chartRange)));
            }

            // CUSTOM SORT DROPDOWNS (PENGGUNA, BARANG & DURASI SUSPEND)
            const adminDropdownControllers = [];
            function initAdminSortDropdown(config) {
                const wrap = document.getElementById(config.wrapId);
                const selectEl = document.getElementById(config.selectId);
                const trigger = document.getElementById(config.triggerId);
                const menu = document.getElementById(config.menuId);
                const labelEl = document.getElementById(config.labelId);
                const chevronEl = document.getElementById(config.chevronId);
                if (!wrap || !selectEl || !trigger || !menu) return;

                const options = Array.from(menu.querySelectorAll('.admin-sort-option'));
                const activeCls = ['bg-gradient-to-r', 'from-violet-50', 'to-fuchsia-50/80', 'text-violet-700', 'font-bold'];
                const inactiveCls = ['text-slate-700', 'font-medium', 'hover:bg-violet-50/60', 'hover:text-violet-700'];
                let isOpen = false;

                function setOpen(open) {
                    isOpen = open;
                    if (open) {
                        adminDropdownControllers.forEach((ctrl) => { if (ctrl.wrap !== wrap) ctrl.close(); });
                    }
                    menu.style.opacity = open ? '1' : '0';
                    menu.style.pointerEvents = open ? 'auto' : 'none';
                    menu.style.transform = open ? 'translateY(0) scale(1)' : 'translateY(-6px) scale(.97)';
                    trigger.setAttribute('aria-expanded', open);
                    trigger.classList.toggle('bg-white', open);
                    trigger.classList.toggle('ring-2', open);
                    trigger.classList.toggle('ring-violet-500/40', open);
                    trigger.classList.toggle('border-violet-500', open);
                    if (chevronEl) chevronEl.style.transform = open ? 'rotate(180deg)' : 'rotate(0deg)';
                }

                trigger.addEventListener('click', (e) => {
                    e.stopPropagation();
                    setOpen(!isOpen);
                });

                options.forEach((opt) => {
                    opt.addEventListener('click', () => {
                        const val = opt.dataset.sortValue;
                        const lbl = opt.dataset.sortLabel;
                        selectEl.value = val;
                        if (labelEl) labelEl.textContent = lbl;

                        options.forEach((item) => {
                            const isSelected = item === opt;
                            item.setAttribute('aria-selected', isSelected);
                            item.classList.remove(...activeCls, ...inactiveCls);
                            item.classList.add(...(isSelected ? activeCls : inactiveCls));
                            const dot = item.querySelector('.opt-dot');
                            if (dot) {
                                dot.classList.toggle('bg-violet-600', isSelected);
                                dot.classList.toggle('bg-slate-300', !isSelected);
                            }
                            const check = item.querySelector('.opt-check');
                            if (check) check.classList.toggle('opacity-0', !isSelected);
                        });

                        setOpen(false);
                        selectEl.dispatchEvent(new Event('change'));
                    });
                });

                adminDropdownControllers.push({ wrap, close: () => setOpen(false) });
            }

            initAdminSortDropdown({
                wrapId: 'userSortDropdown',
                selectId: 'userSortField',
                triggerId: 'userSortTrigger',
                menuId: 'userSortMenu',
                labelId: 'userSortLabel',
                chevronId: 'userSortChevron',
            });

            initAdminSortDropdown({
                wrapId: 'productSortDropdown',
                selectId: 'productSortField',
                triggerId: 'productSortTrigger',
                menuId: 'productSortMenu',
                labelId: 'productSortLabel',
                chevronId: 'productSortChevron',
            });

            initAdminSortDropdown({
                wrapId: 'warningSuspendDropdown',
                selectId: 'warningSuspendDuration',
                triggerId: 'warningSuspendTrigger',
                menuId: 'warningSuspendMenu',
                labelId: 'warningSuspendLabel',
                chevronId: 'warningSuspendChevron',
            });

            document.addEventListener('click', (e) => {
                adminDropdownControllers.forEach((ctrl) => {
                    if (!ctrl.wrap.contains(e.target)) ctrl.close();
                });
            });

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    adminDropdownControllers.forEach((ctrl) => ctrl.close());
                }
            });

            const warningFormEl = document.getElementById('warningForm');
            if (warningFormEl) {
                warningFormEl.addEventListener('submit', async function (e) {
                    const resolveUrl = warningFormEl.dataset.resolveUrl || '';
                    const reportId = warningFormEl.dataset.reportId || '';
                    const sourceRow = reportId
                        ? document.querySelector(`.report-data-row[data-report-id="${reportId}"]`)
                        : null;

                    if (!resolveUrl && !sourceRow) return;

                    e.preventDefault();
                    const submitBtn = warningFormEl.querySelector('button[type="submit"]');
                    if (submitBtn) {
                        submitBtn.disabled = true;
                        submitBtn.textContent = 'Mengirim...';
                    }

                    try {
                        const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
                        const warnRes = await fetch(warningFormEl.action, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': csrf,
                                'X-Requested-With': 'XMLHttpRequest',
                                'Accept': 'application/json, text/html',
                            },
                            body: new FormData(warningFormEl),
                        });

                        if (warnRes.ok && resolveUrl) {
                            const patchData = new FormData();
                            patchData.append('_token', csrf);
                            patchData.append('_method', 'PATCH');
                            await fetch(resolveUrl, {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': csrf,
                                    'X-Requested-With': 'XMLHttpRequest',
                                    'Accept': 'application/json, text/html',
                                },
                                body: patchData,
                            });
                        }

                        if (sourceRow) {
                            sourceRow.dataset.reportStatus = 'resolved';
                            sourceRow.querySelector('.report-warn-btn')?.remove();
                            sourceRow.querySelector('form[action*="/reports/"]')?.remove();

                            const statusCell = sourceRow.querySelectorAll('td')[3];
                            if (statusCell) {
                                statusCell.innerHTML = '<span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">Selesai</span>';
                            }

                            const actionWrapper = sourceRow.querySelector('td:last-child > div');
                            if (actionWrapper && !actionWrapper.textContent.includes('Ditinjau')) {
                                const doneSpan = document.createElement('span');
                                doneSpan.className = 'text-xs text-slate-400 px-2';
                                doneSpan.textContent = 'Ditinjau';
                                actionWrapper.appendChild(doneSpan);
                            }
                        }

                        closeWarningModal();
                        if (typeof fetchLiveReports === 'function') fetchLiveReports();
                    } catch (err) {
                        warningFormEl.submit();
                    } finally {
                        if (submitBtn) {
                            submitBtn.disabled = false;
                            submitBtn.textContent = 'Simpan & Kirim';
                        }
                    }
                });
            }

            // 3. USERS TABLE
            const usersTableBody = document.getElementById('usersTableBody');
            const userSearchInput = document.getElementById('userSearchInput');
            const userSortFieldSelect = document.getElementById('userSortField');
            const userSortDirBtn = document.getElementById('userSortDirectionBtn');
            const userSortArrowIcon = document.getElementById('userSortArrowIcon');
            const usersSearchEmptyRow = document.getElementById('usersSearchEmptyRow');
            const usersCountBadge = document.getElementById('usersFilteredCountBadge');
            const usersPaginationInfo = document.getElementById('usersPaginationInfo');
            const usersPrevBtn = document.getElementById('usersPrevPageBtn');
            const usersNextBtn = document.getElementById('usersNextPageBtn');
            const usersPageNumbers = document.getElementById('usersPageNumbers');

            if (usersTableBody && userSearchInput && userSortFieldSelect && userSortDirBtn) {
                const allUserRows = Array.from(usersTableBody.querySelectorAll('.user-data-row'));
                const perPage = 10;
                let currentPage = 1;
                let sortDirection = userSortDirBtn.dataset.direction === 'asc' ? 'asc' : 'desc';

                function syncUserDirectionUI() {
                    const isAsc = sortDirection === 'asc';
                    userSortDirBtn.dataset.direction = sortDirection;
                    userSortDirBtn.title = isAsc ? 'Urutan: Menaik (ASC)' : 'Urutan: Menurun (DESC)';
                    if (userSortArrowIcon) userSortArrowIcon.classList.toggle('rotate-180', !isAsc);
                }

                function renderUsersTable() {
                    const keyword = userSearchInput.value.trim().toLowerCase();
                    const sortField = userSortFieldSelect.value;
                    syncUserDirectionUI();

                    const filteredRows = allUserRows.filter((row) => {
                        if (!keyword) return true;
                        const code = row.dataset.code || '';
                        const name = row.dataset.name || '';
                        const email = row.dataset.email || '';
                        const wa = row.dataset.wa || '';
                        return code.includes(keyword) || name.includes(keyword) || email.includes(keyword) || wa.includes(keyword);
                    });

                    filteredRows.sort((a, b) => {
                        let comparison = 0;
                        if (sortField === 'code') comparison = Number(a.dataset.idNum || 0) - Number(b.dataset.idNum || 0);
                        else if (sortField === 'name') comparison = (a.dataset.name || '').localeCompare(b.dataset.name || '', 'id');
                        else if (sortField === 'products_count') comparison = Number(a.dataset.productsCount || 0) - Number(b.dataset.productsCount || 0);
                        else comparison = Number(a.dataset.joined || 0) - Number(b.dataset.joined || 0);
                        return sortDirection === 'asc' ? comparison : -comparison;
                    });

                    filteredRows.forEach((row) => usersTableBody.insertBefore(row, usersSearchEmptyRow));

                    const totalItems = filteredRows.length;
                    const totalPages = Math.max(1, Math.ceil(totalItems / perPage));
                    if (currentPage > totalPages) currentPage = totalPages;

                    const startIdx = (currentPage - 1) * perPage;
                    const endIdx = Math.min(startIdx + perPage, totalItems);

                    allUserRows.forEach((row) => row.classList.add('hidden'));
                    filteredRows.slice(startIdx, endIdx).forEach((row) => row.classList.remove('hidden'));

                    if (usersSearchEmptyRow) usersSearchEmptyRow.classList.toggle('hidden', !(allUserRows.length > 0 && totalItems === 0));
                    if (usersCountBadge) usersCountBadge.textContent = `${totalItems} pengguna`;
                    if (usersPaginationInfo) usersPaginationInfo.textContent = totalItems === 0 ? 'Menampilkan 0 dari 0 pengguna' : `Menampilkan ${startIdx + 1} - ${endIdx} dari ${totalItems} pengguna`;
                    if (usersPrevBtn) usersPrevBtn.disabled = currentPage <= 1;
                    if (usersNextBtn) usersNextBtn.disabled = currentPage >= totalPages || totalItems === 0;

                    if (usersPageNumbers) {
                        usersPageNumbers.innerHTML = '';
                        for (let page = 1; page <= totalPages; page++) {
                            const btn = document.createElement('button');
                            btn.type = 'button';
                            btn.textContent = String(page);
                            btn.className = page === currentPage
                                ? 'w-8 h-8 rounded-xl bg-gradient-to-r from-violet-600 to-fuchsia-600 text-white text-xs font-bold shadow-md shadow-violet-500/25 cursor-pointer'
                                : 'w-8 h-8 rounded-xl border border-slate-200 bg-white text-slate-700 hover:bg-violet-50 text-xs font-semibold cursor-pointer';
                            btn.addEventListener('click', () => { currentPage = page; renderUsersTable(); });
                            usersPageNumbers.appendChild(btn);
                        }
                    }
                }

                userSearchInput.addEventListener('input', () => { currentPage = 1; renderUsersTable(); });
                userSortFieldSelect.addEventListener('change', () => { currentPage = 1; renderUsersTable(); });
                userSortDirBtn.addEventListener('click', () => { sortDirection = sortDirection === 'asc' ? 'desc' : 'asc'; currentPage = 1; renderUsersTable(); });
                if (usersPrevBtn) usersPrevBtn.addEventListener('click', () => { if (currentPage > 1) { currentPage--; renderUsersTable(); } });
                if (usersNextBtn) usersNextBtn.addEventListener('click', () => { currentPage++; renderUsersTable(); });
                renderUsersTable();
            }

            // 4. PRODUCTS TABLE
            const productsTableBody = document.getElementById('productsTableBody');
            const productSearchInput = document.getElementById('productUserSearchInput');
            const productSortFieldSelect = document.getElementById('productSortField');
            const productSortDirBtn = document.getElementById('productSortDirectionBtn');
            const productSortArrowIcon = document.getElementById('productSortArrowIcon');
            const productStatusButtons = Array.from(document.querySelectorAll('.product-status-filter-btn'));
            const productsSearchEmptyRow = document.getElementById('productsSearchEmptyRow');
            const productsCountBadge = document.getElementById('productsFilteredCountBadge');
            const productsPaginationInfo = document.getElementById('productsPaginationInfo');
            const productsPrevBtn = document.getElementById('productsPrevPageBtn');
            const productsNextBtn = document.getElementById('productsNextPageBtn');
            const productsPageNumbers = document.getElementById('productsPageNumbers');

            if (productsTableBody && productSearchInput && productSortFieldSelect && productSortDirBtn) {
                const allProductRows = Array.from(productsTableBody.querySelectorAll('.product-data-row'));
                const perPage = 10;
                let currentPage = 1;
                let selectedStatusFilter = 'all';
                let productSortDirection = productSortDirBtn.dataset.direction === 'asc' ? 'asc' : 'desc';

                function syncStatusFilterButtonsUI() {
                    const activeBtnClasses = ['bg-gradient-to-r','from-violet-600','to-fuchsia-600','text-white','shadow-md','shadow-violet-500/25'];
                    productStatusButtons.forEach((btn) => {
                        const filterVal = btn.dataset.productStatusFilter;
                        const isActive = filterVal === selectedStatusFilter;
                        btn.classList.remove(...activeBtnClasses,'bg-white/80','text-slate-600','border','border-slate-200','hover:bg-emerald-50','hover:text-emerald-700','hover:bg-rose-50','hover:text-rose-700','hover:bg-slate-100','hover:text-slate-800');
                        if (isActive) {
                            btn.classList.add(...activeBtnClasses);
                        } else {
                            btn.classList.add('bg-white/80','text-slate-600','border','border-slate-200');
                            if (filterVal === 'approved') btn.classList.add('hover:bg-emerald-50','hover:text-emerald-700');
                            else if (filterVal === 'rejected') btn.classList.add('hover:bg-rose-50','hover:text-rose-700');
                            else btn.classList.add('hover:bg-slate-100','hover:text-slate-800');
                        }
                    });
                }

                function syncProductDirectionUI() {
                    const isAsc = productSortDirection === 'asc';
                    productSortDirBtn.dataset.direction = productSortDirection;
                    productSortDirBtn.title = isAsc ? 'Urutan: Menaik (ASC)' : 'Urutan: Menurun (DESC)';
                    if (productSortArrowIcon) productSortArrowIcon.classList.toggle('rotate-180', !isAsc);
                }

                function renderProductsTable() {
                    const keyword = productSearchInput.value.trim().toLowerCase();
                    const sortField = productSortFieldSelect.value;
                    syncStatusFilterButtonsUI();
                    syncProductDirectionUI();

                    const filteredRows = allProductRows.filter((row) => {
                        const rowStatus = row.dataset.status || '';
                        const matchesStatus = selectedStatusFilter === 'all' || rowStatus === selectedStatusFilter;
                        if (!matchesStatus) return false;
                        if (!keyword) return true;
                        const code = row.dataset.code || '';
                        const productName = row.dataset.productName || '';
                        const userName = row.dataset.userName || '';
                        return code.includes(keyword) || productName.includes(keyword) || userName.includes(keyword);
                    });

                    filteredRows.sort((a, b) => {
                        let comparison = 0;
                        if (sortField === 'code') comparison = Number(a.dataset.idNum || 0) - Number(b.dataset.idNum || 0);
                        else if (sortField === 'product_name') comparison = (a.dataset.productName || '').localeCompare(b.dataset.productName || '', 'id');
                        else if (sortField === 'user_name') comparison = (a.dataset.userName || '').localeCompare(b.dataset.userName || '', 'id');
                        else if (sortField === 'price') comparison = Number(a.dataset.price || 0) - Number(b.dataset.price || 0);
                        else comparison = Number(a.dataset.uploadedAt || 0) - Number(b.dataset.uploadedAt || 0);
                        return productSortDirection === 'asc' ? comparison : -comparison;
                    });

                    filteredRows.forEach((row) => productsTableBody.insertBefore(row, productsSearchEmptyRow));

                    const totalItems = filteredRows.length;
                    const totalPages = Math.max(1, Math.ceil(totalItems / perPage));
                    if (currentPage > totalPages) currentPage = totalPages;

                    const startIdx = (currentPage - 1) * perPage;
                    const endIdx = Math.min(startIdx + perPage, totalItems);

                    allProductRows.forEach((row) => row.classList.add('hidden'));
                    filteredRows.slice(startIdx, endIdx).forEach((row) => row.classList.remove('hidden'));

                    if (productsSearchEmptyRow) productsSearchEmptyRow.classList.toggle('hidden', !(allProductRows.length > 0 && totalItems === 0));
                    if (productsCountBadge) productsCountBadge.textContent = `${totalItems} barang`;
                    if (productsPaginationInfo) productsPaginationInfo.textContent = totalItems === 0 ? 'Menampilkan 0 dari 0 barang' : `Menampilkan ${startIdx + 1} - ${endIdx} dari ${totalItems} barang`;
                    if (productsPrevBtn) productsPrevBtn.disabled = currentPage <= 1;
                    if (productsNextBtn) productsNextBtn.disabled = currentPage >= totalPages || totalItems === 0;

                    if (productsPageNumbers) {
                        productsPageNumbers.innerHTML = '';
                        for (let page = 1; page <= totalPages; page++) {
                            const btn = document.createElement('button');
                            btn.type = 'button';
                            btn.textContent = String(page);
                            btn.className = page === currentPage
                                ? 'w-8 h-8 rounded-xl bg-gradient-to-r from-violet-600 to-fuchsia-600 text-white text-xs font-bold shadow-md shadow-violet-500/25 cursor-pointer'
                                : 'w-8 h-8 rounded-xl border border-slate-200 bg-white text-slate-700 hover:bg-violet-50 text-xs font-semibold cursor-pointer';
                            btn.addEventListener('click', () => { currentPage = page; renderProductsTable(); });
                            productsPageNumbers.appendChild(btn);
                        }
                    }
                }

                productStatusButtons.forEach((btn) => btn.addEventListener('click', () => {
                    selectedStatusFilter = btn.dataset.productStatusFilter || 'all';
                    currentPage = 1;
                    renderProductsTable();
                }));
                productSearchInput.addEventListener('input', () => { currentPage = 1; renderProductsTable(); });
                productSortFieldSelect.addEventListener('change', () => { currentPage = 1; renderProductsTable(); });
                productSortDirBtn.addEventListener('click', () => {
                    productSortDirection = productSortDirection === 'asc' ? 'desc' : 'asc';
                    currentPage = 1;
                    renderProductsTable();
                });
                if (productsPrevBtn) productsPrevBtn.addEventListener('click', () => { if (currentPage > 1) { currentPage--; renderProductsTable(); } });
                if (productsNextBtn) productsNextBtn.addEventListener('click', () => { currentPage++; renderProductsTable(); });
                renderProductsTable();
            }

            // 5. REPORTS FILTER + LIVE POLLING
            const reportsTableBody = document.getElementById('reportsTableBody');
            const reportTargetBtns = Array.from(document.querySelectorAll('.report-target-filter-btn'));
            const reportStatusBtns = Array.from(document.querySelectorAll('.report-status-filter-btn'));
            const reportsFilterEmptyRow = document.getElementById('reportsFilterEmptyRow');
            const reportsCountBadge = document.getElementById('reportsFilteredCountBadge');

            if (reportsTableBody && (reportTargetBtns.length || reportStatusBtns.length)) {
                let selectedTarget = 'all';
                let selectedStatus = 'all';
                let lastReportsSignature = '';
                const csrfToken = @json(csrf_token());
                const liveReportsUrl = @json(route('admin.reports.live'));
                const activeVioletBtn = ['bg-gradient-to-r','from-violet-600','to-fuchsia-600','text-white','shadow-md','shadow-violet-500/25'];

                function escapeHtml(str) {
                    return String(str ?? '')
                        .replace(/&/g, '&amp;')
                        .replace(/</g, '&lt;')
                        .replace(/>/g, '&gt;')
                        .replace(/"/g, '&quot;')
                        .replace(/'/g, '&#039;');
                }

                function syncReportFilterUI() {
                    reportTargetBtns.forEach((btn) => {
                        const filterVal = btn.dataset.reportTargetFilter;
                        const isActive = filterVal === selectedTarget;
                        btn.classList.remove(...activeVioletBtn,'bg-white/80','text-slate-600','border','border-slate-200','hover:bg-violet-50','hover:text-violet-700','hover:bg-fuchsia-50','hover:text-fuchsia-700');
                        if (isActive) btn.classList.add(...activeVioletBtn);
                        else {
                            btn.classList.add('bg-white/80','text-slate-600','border','border-slate-200');
                            if (filterVal === 'product') btn.classList.add('hover:bg-violet-50','hover:text-violet-700');
                            else if (filterVal === 'user') btn.classList.add('hover:bg-fuchsia-50','hover:text-fuchsia-700');
                        }
                    });
                    reportStatusBtns.forEach((btn) => {
                        const filterVal = btn.dataset.reportStatusFilter;
                        const isActive = filterVal === selectedStatus;
                        btn.classList.remove(...activeVioletBtn,'bg-white/80','text-slate-600','border','border-slate-200','hover:bg-amber-50','hover:text-amber-700','hover:bg-emerald-50','hover:text-emerald-700');
                        if (isActive) btn.classList.add(...activeVioletBtn);
                        else {
                            btn.classList.add('bg-white/80','text-slate-600','border','border-slate-200');
                            if (filterVal === 'pending') btn.classList.add('hover:bg-amber-50','hover:text-amber-700');
                            else if (filterVal === 'resolved') btn.classList.add('hover:bg-emerald-50','hover:text-emerald-700');
                        }
                    });
                }

                function renderReportsTable() {
                    syncReportFilterUI();
                    const currentRows = Array.from(reportsTableBody.querySelectorAll('.report-data-row'));
                    let visibleCount = 0;
                    currentRows.forEach((row) => {
                        const matchTarget = selectedTarget === 'all' || row.dataset.reportTarget === selectedTarget;
                        const matchStatus = selectedStatus === 'all' || row.dataset.reportStatus === selectedStatus;
                        const isVisible = matchTarget && matchStatus;
                        row.classList.toggle('hidden', !isVisible);
                        if (isVisible) visibleCount++;
                    });
                    if (reportsFilterEmptyRow) reportsFilterEmptyRow.classList.toggle('hidden', !(currentRows.length > 0 && visibleCount === 0));
                }

                function buildReportRowHtml(r) {
                    const u = r.reported_user;
                    const alreadyWarned = Boolean(r.warning_sent);
                    const targetCell = r.target_type === 'product'
                        ? `<span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-violet-100 text-violet-700 mb-1">Barang</span>
                           <div class="font-bold text-slate-900">${escapeHtml(r.product_name)}</div>
                           ${u ? `<div class="text-xs text-slate-500 mt-0.5">Penjual: ${escapeHtml(u.name)}</div>` : ''}`
                        : `<span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-bold uppercase bg-fuchsia-100 text-fuchsia-700 mb-1">Pengguna</span>
                           <div class="font-bold text-slate-900">${u ? escapeHtml(u.name) : 'Pengguna tidak ditemukan'}</div>
                           ${u ? `<div class="text-xs text-slate-500 mt-0.5">${escapeHtml(u.email)}</div>` : ''}`;

                    const customReasonHtml = r.custom_reason
                        ? `<p class="text-xs text-slate-600 mt-1 bg-slate-50 border border-slate-200 rounded-xl p-2 whitespace-pre-line">${escapeHtml(r.custom_reason)}</p>` : '';

                    const statusBadge = r.status === 'resolved'
                        ? `<span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">Selesai</span>`
                        : `<span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">Menunggu</span>`;

                    const warnBtnHtml = (u && !alreadyWarned && r.status !== 'resolved')
                        ? `<button type="button" onclick="openWarningModal(this)"
                                data-report-id="${escapeHtml(r.id)}"
                                data-resolve-url="${escapeHtml(r.resolve_url)}"
                                data-user-name="${escapeHtml(u.name)}"
                                data-user-email="${escapeHtml(u.email)}"
                                data-report-reason="${escapeHtml(r.reporter_reason_text)}"
                                data-suspended="${u.is_suspended ? '1' : '0'}"
                                data-suspended-until-label="${escapeHtml(u.suspended_label)}"
                                data-warn-url="${escapeHtml(u.warn_url)}"
                                data-unsuspend-url="${escapeHtml(u.unsuspend_url)}"
                                title="Beri Peringatan / Suspend"
                                aria-label="Beri Peringatan Pelanggaran"
                                class="report-warn-btn p-2 rounded-xl text-violet-700 hover:bg-violet-50 border border-slate-200 transition-colors cursor-pointer">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><path fill-rule="evenodd" d="M9.401 3.003c1.155-2 4.043-2 5.197 0l7.355 12.748c1.154 2-.29 4.5-2.599 4.5H4.645c-2.309 0-3.752-2.5-2.598-4.5L9.4 3.003zM12 8.25a.75.75 0 01.75.75v3.75a.75.75 0 01-1.5 0V9a.75.75 0 01.75-.75zm0 8.25a.75.75 0 100-1.5.75.75 0 000 1.5z" clip-rule="evenodd" /></svg>
                           </button>` : '';

                    const unsuspendBtnHtml = (u && u.is_suspended)
                        ? `<form action="${escapeHtml(u.unsuspend_url)}" method="POST" class="inline">
                                <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}">
                                <input type="hidden" name="_method" value="PATCH">
                                <button type="submit" class="px-3 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-semibold transition-colors cursor-pointer">Batalkan</button>
                           </form>` : '';

                    const resolveHtml = r.status === 'resolved'
                        ? `<span class="text-xs text-slate-400 px-2">Ditinjau</span>`
                        : (!u
                            ? `<form action="${escapeHtml(r.resolve_url)}" method="POST" class="inline">
                                    <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}">
                                    <input type="hidden" name="_method" value="PATCH">
                                    <button type="submit" class="px-3 py-1.5 rounded-xl bg-gradient-to-r from-violet-600 to-fuchsia-600 hover:from-violet-700 hover:to-fuchsia-700 text-white text-xs font-semibold shadow-md shadow-violet-500/25 hover:-translate-y-0.5 transition-all cursor-pointer">Tandai Selesai</button>
                               </form>`
                            : '');

                    return `<tr class="report-data-row hover:bg-violet-50/40"
                                data-report-id="${escapeHtml(r.id)}"
                                data-report-target="${escapeHtml(r.target_type)}"
                                data-report-status="${escapeHtml(r.status)}">
                                <td class="px-5 py-3.5 align-top">${targetCell}</td>
                                <td class="px-5 py-3.5 align-top whitespace-nowrap">
                                    <div class="font-medium text-slate-900">${escapeHtml(r.reporter_name)}</div>
                                    <div class="text-xs text-slate-500">${escapeHtml(r.time_formatted)}</div>
                                </td>
                                <td class="px-5 py-3.5 align-top max-w-xs">
                                    <div class="font-semibold text-slate-800">${escapeHtml(r.reason_option)}</div>
                                    ${customReasonHtml}
                                </td>
                                <td class="px-5 py-3.5 align-top whitespace-nowrap">${statusBadge}</td>
                                <td class="px-5 py-3.5 align-top text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">${warnBtnHtml}${unsuspendBtnHtml}${resolveHtml}</div>
                                </td>
                            </tr>`;
                }

                async function fetchLiveReports() {
                    if (document.hidden) return;
                    try {
                        const res = await fetch(liveReportsUrl, {
                            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                        });
                        if (!res.ok) return;
                        const data = await res.json();
                        const signature = JSON.stringify(data);
                        if (signature === lastReportsSignature) return;
                        lastReportsSignature = signature;

                        if (reportsCountBadge) {
                            reportsCountBadge.innerHTML = `${data.pending_count} Pending &middot; ${data.total_count} Total`;
                        }

                        reportsTableBody.querySelectorAll('.report-data-row').forEach((row) => row.remove());
                        const initialEmptyRow = document.getElementById('reportsInitialEmptyRow');

                        if (Array.isArray(data.reports) && data.reports.length > 0) {
                            if (initialEmptyRow) initialEmptyRow.classList.add('hidden');
                            const html = data.reports.map(buildReportRowHtml).join('');
                            if (reportsFilterEmptyRow) {
                                reportsFilterEmptyRow.insertAdjacentHTML('beforebegin', html);
                            } else {
                                reportsTableBody.insertAdjacentHTML('beforeend', html);
                            }
                        } else if (initialEmptyRow) {
                            initialEmptyRow.classList.remove('hidden');
                        }

                        renderReportsTable();
                    } catch (e) { /* ignore */ }
                }

                reportTargetBtns.forEach((btn) => btn.addEventListener('click', () => { selectedTarget = btn.dataset.reportTargetFilter || 'all'; renderReportsTable(); }));
                reportStatusBtns.forEach((btn) => btn.addEventListener('click', () => { selectedStatus = btn.dataset.reportStatusFilter || 'all'; renderReportsTable(); }));
                renderReportsTable();
                setInterval(fetchLiveReports, 5000);
            }

            // 6. BENTO SPOTLIGHT
            document.querySelectorAll('.bento-card').forEach((card) => {
                card.addEventListener('pointermove', (e) => {
                    const r = card.getBoundingClientRect();
                    card.style.setProperty('--mx', (e.clientX - r.left) + 'px');
                    card.style.setProperty('--my', (e.clientY - r.top) + 'px');
                });
            });

            // Floating toast smooth slide down & slide up (Web Animations API)
            document.querySelectorAll('[data-admin-toast]').forEach((toast, idx) => {
                // Animasi masuk (turun dari atas)
                toast.animate(
                    [
                        { opacity: 0, transform: 'translate3d(0, -32px, 0) scale(0.97)' },
                        { opacity: 1, transform: 'translate3d(0, 0, 0) scale(1)' }
                    ],
                    {
                        duration: 500,
                        delay: idx * 80,
                        easing: 'cubic-bezier(0.16, 1, 0.3, 1)',
                        fill: 'both'
                    }
                );

                let closed = false;
                const dismiss = () => {
                    if (closed) return;
                    closed = true;

                    // Animasi keluar (naik ke atas)
                    const exitAnim = toast.animate(
                        [
                            { opacity: 1, transform: 'translate3d(0, 0, 0) scale(1)' },
                            { opacity: 0, transform: 'translate3d(0, -32px, 0) scale(0.97)' }
                        ],
                        {
                            duration: 450,
                            easing: 'cubic-bezier(0.4, 0, 0.2, 1)',
                            fill: 'forwards'
                        }
                    );

                    exitAnim.onfinish = () => toast.remove();
                };

                toast.querySelector('[data-close-toast]')?.addEventListener('click', dismiss);
                setTimeout(dismiss, 4500);
            });

            // Hapus state tab & scroll saat logout; simpan posisi scroll untuk aksi lainnya
            document.addEventListener('submit', function (e) {
                const form = e.target;
                const logoutUrl = @json(route('logout'));
                const isLogout = form && (form.action === logoutUrl || form.getAttribute('action')?.includes('/logout'));

                try {
                    if (isLogout) {
                        sessionStorage.removeItem('admin-active-tab');
                        sessionStorage.removeItem('admin-scroll-y');
                    } else {
                        sessionStorage.setItem('admin-scroll-y', String(window.scrollY || 0));
                    }
                } catch (err) {}
            });

            // Kembalikan posisi scroll setelah halaman selesai reload
            try {
                const savedScrollY = sessionStorage.getItem('admin-scroll-y');
                if (savedScrollY !== null) {
                    sessionStorage.removeItem('admin-scroll-y');
                    const targetY = parseInt(savedScrollY, 10);
                    if (!Number.isNaN(targetY) && targetY > 0) {
                        requestAnimationFrame(() => {
                            window.scrollTo({ top: targetY, behavior: 'instant' });
                        });
                    }
                }
            } catch (err) {}
        });

        // MODAL HELPERS
        function openModerasiModal(btn) {
            document.getElementById('modalNamaBarang').textContent = btn.dataset.nama;
            document.getElementById('modalHarga').textContent = btn.dataset.harga;
            document.getElementById('modalKategori').textContent = btn.dataset.kategori;
            document.getElementById('modalIdUser').textContent = btn.dataset.idUser || '-';
            document.getElementById('modalPenjual').textContent = btn.dataset.penjual;
            document.getElementById('modalEmail').textContent = btn.dataset.email;
            document.getElementById('modalWa').textContent = btn.dataset.wa;
            document.getElementById('modalLokasi').textContent = btn.dataset.lokasi;
            document.getElementById('modalMetode').textContent = btn.dataset.metode;
            document.getElementById('modalDeskripsi').textContent = btn.dataset.deskripsi;

            const fotoEl = document.getElementById('modalFoto');
            const noFotoEl = document.getElementById('modalNoFoto');
            if (btn.dataset.foto) { fotoEl.src = btn.dataset.foto; fotoEl.classList.remove('hidden'); noFotoEl.classList.add('hidden'); }
            else { fotoEl.src = ''; fotoEl.classList.add('hidden'); noFotoEl.classList.remove('hidden'); }

            const videoWrapper = document.getElementById('modalVideoWrapper');
            const videoEl = document.getElementById('modalVideo');
            if (btn.dataset.video) { videoEl.src = btn.dataset.video; videoWrapper.classList.remove('hidden'); }
            else { videoEl.src = ''; videoWrapper.classList.add('hidden'); }

            document.getElementById('modalApproveForm').action = btn.dataset.approveUrl;
            document.getElementById('modalRejectForm').action = btn.dataset.rejectUrl;
            document.getElementById('modalRejectionReason').value = '';
            showOverlayModal(document.getElementById('moderasiModal'));
        }
        function closeModerasiModal() { hideOverlayModal(document.getElementById('moderasiModal')); }

        function openWarningModal(btn) {
            document.getElementById('warningTargetUser').textContent = `${btn.dataset.userName} — ${btn.dataset.userEmail}`;
            const warningForm = document.getElementById('warningForm');
            warningForm.action = btn.dataset.warnUrl;
            warningForm.dataset.reportId = btn.dataset.reportId || '';
            warningForm.dataset.resolveUrl = btn.dataset.resolveUrl || '';
            document.getElementById('warningReasonInput').value = btn.dataset.reportReason || '';
            document.getElementById('warningSuspendDuration').value = 'none';
            const durLabel = document.getElementById('warningSuspendLabel');
            if (durLabel) durLabel.textContent = 'Tidak Disuspend (Peringatan saja)';

            const banner = document.getElementById('activeSuspendBanner');
            const unsuspendBtn = document.getElementById('btnUnsuspendUser');
            const isSuspended = btn.dataset.suspended === '1';
            if (isSuspended) {
                banner.classList.remove('hidden');
                document.getElementById('activeSuspendUntilText').textContent = btn.dataset.suspendedUntilLabel ? `Hingga ${btn.dataset.suspendedUntilLabel}` : '';
                unsuspendBtn.onclick = function () {
                    const form = document.createElement('form');
                    form.method = 'POST'; form.action = btn.dataset.unsuspendUrl;
                    const csrf = document.createElement('input');
                    csrf.type = 'hidden'; csrf.name = '_token';
                    csrf.value = document.querySelector('meta[name="csrf-token"]')?.content || '';
                    const method = document.createElement('input');
                    method.type = 'hidden'; method.name = '_method'; method.value = 'PATCH';
                    form.appendChild(csrf); form.appendChild(method);
                    document.body.appendChild(form); form.submit();
                };
            } else {
                banner.classList.add('hidden');
            }
            showOverlayModal(document.getElementById('warningModal'));
        }
        function closeWarningModal() { hideOverlayModal(document.getElementById('warningModal')); }

        function openAdminMessageModal(btn) {
            document.getElementById('messageTargetUser').textContent = `${btn.dataset.userName} — ${btn.dataset.userEmail}`;
            document.getElementById('adminMessageForm').action = btn.dataset.messageUrl;
            document.getElementById('adminMessageBody').value = '';
            showOverlayModal(document.getElementById('adminMessageModal'));
        }
        function closeAdminMessageModal() { hideOverlayModal(document.getElementById('adminMessageModal')); }
    </script>
@endpush