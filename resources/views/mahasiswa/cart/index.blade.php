@extends('layouts.app')

@section('title', 'Keranjang Belanja - Jualin PCR')

@push('styles')
    <style>
        @keyframes popIn { from { opacity: 0; transform: translateY(14px) scale(.97); } to { opacity: 1; transform: none; } }
        @keyframes floaty { 0%,100% { transform: translateY(0) rotate(var(--r,0deg)); } 50% { transform: translateY(-10px) rotate(var(--r,0deg)); } }
        @keyframes blob { 0%,100% { transform: translate(0,0) scale(1); } 50% { transform: translate(16px,-12px) scale(1.05); } }

        .pop-in { animation: popIn .5s cubic-bezier(.22, 1, .36, 1) both; }
        .cart-card.is-off { opacity: .58; }
        .cart-card.is-off img { filter: grayscale(.65); }

        #cart-confirm.open #cart-confirm-box { transform: none; opacity: 1; }

        .floaty { animation: floaty 7s ease-in-out infinite; }
        .blob { animation: blob 12s ease-in-out infinite; }

        .grain::before {
            content: ""; position: absolute; inset: 0; pointer-events: none;
            opacity: .1; mix-blend-mode: overlay;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 240 240' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.85' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
        }
        .dots-w { background-image: radial-gradient(circle, rgba(255,255,255,.28) 1px, transparent 1px); background-size: 20px 20px; }

        .img-shine::after {
            content: ""; position: absolute; inset: 0; pointer-events: none; z-index: 2;
            background: linear-gradient(120deg, transparent 40%, rgba(255,255,255,.55) 50%, transparent 60%);
            transform: translateX(-120%);
            transition: transform .9s cubic-bezier(.22,1,.36,1);
        }
        .cart-card:hover .img-shine::after { transform: translateX(120%); }

        input[type="checkbox"].cart-check,
        input[type="checkbox"]#select-all { accent-color: #f97316; }

        .cart-scroll { scrollbar-width: thin; scrollbar-color: #fdba74 transparent; }

        .progress-track { transition: width .4s cubic-bezier(.22,1,.36,1); }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation: none !important; transition: none !important; }
        }
    </style>
@endpush

@section('content')
@php
    $cartTotal = $carts->sum(fn ($c) => (int) ($c->product->harga ?? 0));
@endphp

<div class="max-w-6xl mx-auto space-y-6">

    <!-- Banner -->
    <section class="relative overflow-hidden rounded-[2rem] bg-gradient-to-br from-orange-500 via-orange-500 to-amber-500 text-white px-6 py-8 sm:px-10 sm:py-10 grain">
        <div class="pointer-events-none absolute inset-0 dots-w opacity-40"></div>
        <div class="pointer-events-none absolute -right-14 -top-20 w-64 h-64 rounded-full bg-amber-200/40 blur-3xl blob"></div>
        <div class="pointer-events-none absolute -left-10 -bottom-20 w-72 h-72 rounded-full bg-orange-700/25 blur-3xl"></div>

        <div class="relative flex flex-col sm:flex-row sm:items-end sm:justify-between gap-5">
            <div class="max-w-lg">
                <p class="inline-flex items-center gap-2 text-xs font-semibold bg-white/15 backdrop-blur ring-1 ring-white/25 px-3 py-1.5 rounded-full">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    Keranjang belanja
                </p>
                <h1 class="font-display text-3xl sm:text-4xl font-extrabold tracking-tight mt-3 leading-tight">
                    Barang pilihanmu,
                    <span class="relative inline-block">
                        <span class="relative z-10">siap ditinjau lagi.</span>
                        <span class="absolute inset-x-0 bottom-1 h-2.5 bg-amber-300/45 -skew-x-6 rounded"></span>
                    </span>
                </h1>
                <p class="text-sm text-orange-50/95 mt-2 leading-relaxed max-w-md">
                    Cek ulang item, atur pilihan, lalu lanjutkan ke detail produk untuk kesepakatan dengan penjual.
                </p>
            </div>

            @unless($carts->isEmpty())
                <div class="flex items-center gap-2.5 self-start sm:self-auto">
                    <div class="rounded-2xl bg-white/15 backdrop-blur ring-1 ring-white/30 px-4 py-3 min-w-[110px]">
                        <p class="font-display text-2xl font-extrabold tabular-nums">{{ $carts->count() }}</p>
                        <p class="text-[10px] text-orange-50/85 -mt-0.5 font-medium uppercase tracking-wider">Item</p>
                    </div>
                    <div class="rounded-2xl bg-white/15 backdrop-blur ring-1 ring-white/30 px-4 py-3 hidden sm:block">
                        <p class="font-display text-xl font-extrabold tabular-nums">Rp {{ number_format($cartTotal, 0, ',', '.') }}</p>
                        <p class="text-[10px] text-orange-50/85 -mt-0.5 font-medium uppercase tracking-wider">Estimasi</p>
                    </div>
                </div>
            @endunless
        </div>
    </section>

    @if(session('success'))
        <div data-autodismiss class="flex items-start gap-3 px-4 py-3.5 bg-emerald-50 ring-1 ring-emerald-200 text-emerald-800 rounded-2xl text-sm font-medium transition-all duration-500">
            <svg class="w-5 h-5 shrink-0 text-emerald-500 mt-px" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
            <span class="flex-1">{{ session('success') }}</span>
            <button type="button" data-dismiss class="text-emerald-500 hover:text-emerald-700 cursor-pointer" aria-label="Tutup">&times;</button>
        </div>
    @endif

    @if($carts->isEmpty())
        <!-- Empty state -->
        <div class="relative overflow-hidden bg-white ring-1 ring-orange-100 rounded-[2rem] px-6 py-16 text-center shadow-sm">
            <div class="pointer-events-none absolute -top-32 -right-32 w-96 h-96 rounded-full bg-orange-100/60 blur-3xl blob"></div>
            <div class="pointer-events-none absolute -bottom-32 -left-32 w-96 h-96 rounded-full bg-amber-100/60 blur-3xl"></div>

            <div class="relative">
                <div class="relative w-24 h-24 mx-auto mb-6">
                    <div class="floaty absolute inset-0 rounded-3xl bg-gradient-to-br from-orange-400 via-orange-500 to-amber-500 text-white flex items-center justify-center shadow-2xl shadow-orange-300/50" style="--r:3deg">
                        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    </div>
                    <span class="absolute -top-1 -right-1 w-6 h-6 rounded-full bg-amber-300 ring-4 ring-white"></span>
                    <span class="absolute bottom-0 -left-2 w-3 h-3 rounded-full bg-orange-300 ring-4 ring-white"></span>
                </div>
                <h2 class="font-display text-2xl font-extrabold text-stone-900">Keranjangmu masih kosong</h2>
                <p class="text-sm text-stone-500 mt-2 mb-7 max-w-md mx-auto">
                    Telusuri katalog dan tambahkan barang yang kamu butuhkan. Barang incaran dari sesama mahasiswa PCR menunggumu.
                </p>
                <a href="{{ route('mahasiswa.dashboard') }}" class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full bg-gradient-to-r from-orange-500 to-amber-500 hover:from-orange-600 hover:to-amber-600 text-white text-sm font-bold shadow-lg shadow-orange-300/50 hover:-translate-y-0.5 hover:shadow-xl transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/></svg>
                    Cari barang di katalog
                </a>
            </div>
        </div>
    @else
        <div class="grid lg:grid-cols-3 gap-6 items-start">

            <!-- Daftar -->
            <div class="lg:col-span-2 space-y-4">
                <div class="flex items-center justify-between gap-3 px-1 flex-wrap">
                    <label class="inline-flex items-center gap-2.5 text-sm font-semibold text-stone-700 cursor-pointer select-none">
                        <input type="checkbox" id="select-all" checked class="w-[18px] h-[18px] rounded-md border-orange-300 text-orange-500 focus:ring-orange-500 cursor-pointer">
                        Pilih semua
                    </label>
                    <span class="text-xs text-stone-500 inline-flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Centang barang untuk menghitung estimasi
                    </span>
                </div>

                <!-- Area gulir: tinggi dibatasi agar halaman tidak memanjang -->
                <div class="cart-scroll max-h-[34rem] overflow-y-auto space-y-4 p-1 pr-2" tabindex="0" role="region" aria-label="Daftar barang di keranjang">
                @foreach($carts as $cart)
                    <article class="cart-card pop-in group relative bg-white ring-1 ring-orange-100 rounded-3xl p-4 sm:p-5 shadow-sm hover:shadow-2xl hover:shadow-orange-300/40 hover:ring-orange-300 hover:-translate-y-0.5 transition-all duration-300 overflow-hidden"
                             style="animation-delay: {{ min($loop->index, 8) * 60 }}ms"
                             data-price="{{ (int) $cart->product->harga }}">
                        <!-- top accent -->
                        <span class="pointer-events-none absolute inset-x-8 top-0 h-px bg-gradient-to-r from-transparent via-orange-400 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></span>

                        <div class="flex items-start gap-3 sm:gap-4">
                            <input type="checkbox" checked aria-label="Pilih {{ $cart->product->nama_barang }}"
                                   class="cart-check mt-1.5 w-[18px] h-[18px] rounded-md border-orange-300 text-orange-500 focus:ring-orange-500 cursor-pointer shrink-0 transition-transform hover:scale-110">

                            <a href="{{ route('mahasiswa.toko.show', $cart->product->id) }}" class="img-shine relative shrink-0 w-20 h-20 sm:w-24 sm:h-24 rounded-2xl overflow-hidden bg-orange-50 ring-1 ring-orange-100">
                                @if($cart->product->foto)
                                    <img src="{{ asset('storage/' . $cart->product->foto) }}" alt="{{ $cart->product->nama_barang }}" loading="lazy"
                                         class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                                @else
                                    <span class="w-full h-full flex items-center justify-center text-orange-300 text-[11px] font-semibold">Tanpa foto</span>
                                @endif
                            </a>

                            <div class="min-w-0 flex-1">
                                <span class="inline-block px-2.5 py-0.5 bg-orange-50 text-orange-700 text-[10px] font-bold rounded-full mb-1 ring-1 ring-orange-100">
                                    {{ $cart->product->category->nama_kategori ?? 'Kategori' }}
                                </span>
                                <h3 class="text-base font-bold text-stone-900 truncate group-hover:text-orange-700 transition-colors">{{ $cart->product->nama_barang }}</h3>
                                <p class="font-display text-lg font-extrabold text-orange-600 tabular-nums mt-0.5">Rp {{ number_format($cart->product->harga, 0, ',', '.') }}</p>
                                <p class="flex items-center gap-1.5 text-xs text-stone-500 mt-1 truncate">
                                    <svg class="w-3.5 h-3.5 text-amber-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    Lokasi COD: <span class="font-semibold text-stone-700 truncate">{{ $cart->product->titik_lokasi }}</span>
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center justify-between gap-2 mt-4 pt-3.5 border-t border-orange-100">
                            <span class="hidden sm:inline-flex items-center gap-1.5 text-[11px] text-stone-400">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                Transaksi aman di kampus
                            </span>
                            <div class="flex items-center gap-2 ml-auto">
                                <a href="{{ route('mahasiswa.toko.show', $cart->product->id) }}"
                                   class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-gradient-to-r from-orange-500 to-amber-500 hover:from-orange-600 hover:to-amber-600 text-white text-xs font-bold shadow-md shadow-orange-300/40 hover:shadow-lg hover:-translate-y-0.5 transition-all">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    Lihat detail
                                </a>

                                <form action="{{ route('mahasiswa.cart.destroy', $cart->id) }}" method="POST" class="cart-delete-form inline-block m-0" data-name="{{ $cart->product->nama_barang }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" aria-label="Hapus {{ $cart->product->nama_barang }}"
                                        class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-red-50 hover:bg-red-100 ring-1 ring-red-200/70 text-red-600 text-xs font-bold transition-all hover:-translate-y-0.5 cursor-pointer">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </article>
                @endforeach
                </div>
            </div>

            <!-- Ringkasan -->
            <aside class="lg:sticky lg:top-28 space-y-4">
                <div class="relative overflow-hidden bg-white ring-1 ring-orange-100 rounded-3xl p-6 shadow-sm">
                    <div class="pointer-events-none absolute -top-16 -right-16 w-40 h-40 rounded-full bg-orange-100/60 blur-3xl"></div>

                    <div class="relative">
                        <div class="flex items-center justify-between mb-4">
                            <h2 class="font-display text-xl font-extrabold text-stone-900">Ringkasan</h2>
                            <span class="inline-flex items-center justify-center w-9 h-9 rounded-xl bg-orange-100 text-orange-600">
                                <svg style="width:18px;height:18px" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            </span>
                        </div>

                        <!-- Progress -->
                        <div class="mb-5">
                            <div class="flex items-center justify-between text-xs mb-1.5">
                                <span class="font-semibold text-stone-600">Dipilih</span>
                                <span class="tabular-nums font-bold text-orange-600"><span id="progress-text">{{ $carts->count() }}</span> / {{ $carts->count() }}</span>
                            </div>
                            <div class="h-1.5 rounded-full bg-orange-100 overflow-hidden">
                                <div id="progress-bar" class="progress-track h-full w-full bg-gradient-to-r from-orange-500 to-amber-500 rounded-full"></div>
                            </div>
                        </div>

                        <dl class="space-y-3 text-sm">
                            <div class="flex items-center justify-between">
                                <dt class="text-stone-500">Barang dipilih</dt>
                                <dd id="sum-count" class="font-bold text-stone-800 tabular-nums">{{ $carts->count() }}</dd>
                            </div>
                            <div class="flex items-center justify-between">
                                <dt class="text-stone-500">Biaya layanan</dt>
                                <dd class="font-bold text-emerald-600">Gratis</dd>
                            </div>
                            <div class="pt-3 border-t border-orange-100 flex items-end justify-between">
                                <dt class="text-stone-500">Estimasi total</dt>
                                <dd id="sum-total" class="font-display text-2xl font-extrabold text-orange-600 tabular-nums" data-initial="{{ $cartTotal }}">Rp {{ number_format($cartTotal, 0, ',', '.') }}</dd>
                            </div>
                        </dl>

                        <p class="text-[11px] text-stone-400 leading-relaxed mt-4">
                            Dihitung dari harga di katalog. Detail dan kesepakatan akhir dibicarakan langsung dengan penjual.
                        </p>
                    </div>
                </div>

                <a href="{{ route('mahasiswa.dashboard') }}"
                   class="group block text-center px-5 py-3.5 rounded-full bg-white ring-2 ring-orange-200 text-orange-600 hover:bg-orange-50 hover:ring-orange-300 text-sm font-bold transition-all">
                    <span class="inline-flex items-center gap-2">
                        <svg class="w-4 h-4 transition-transform group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                        Lanjut belanja
                    </span>
                </a>

                <div class="rounded-2xl bg-emerald-50 ring-1 ring-emerald-100 p-4 flex items-start gap-3">
                    <span class="w-9 h-9 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                        <svg style="width:18px;height:18px" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </span>
                    <div>
                        <p class="text-xs font-bold text-emerald-800">Transaksi aman</p>
                        <p class="text-[11px] text-emerald-700/80 mt-0.5 leading-relaxed">Semua penjual adalah civitas akademika PCR terverifikasi. Cek barang saat COD.</p>
                    </div>
                </div>
            </aside>
        </div>
    @endif
</div>

<!-- Konfirmasi hapus -->
<div id="cart-confirm" class="hidden fixed inset-0 z-[60] flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-md" role="dialog" aria-modal="true" aria-labelledby="cart-confirm-title">
    <div id="cart-confirm-box" class="bg-white rounded-3xl max-w-sm w-full p-6 shadow-2xl text-center opacity-0 translate-y-4 scale-95 transition-all duration-300">
        <div class="relative w-16 h-16 mx-auto">
            <div class="absolute inset-0 rounded-2xl bg-red-50 rotate-6"></div>
            <div class="relative w-full h-full rounded-2xl bg-gradient-to-br from-red-500 to-rose-500 text-white flex items-center justify-center shadow-lg shadow-red-300/50">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
            </div>
        </div>
        <h3 id="cart-confirm-title" class="font-display text-xl font-extrabold text-stone-900 mt-5">Hapus dari keranjang?</h3>
        <p id="cart-confirm-name" class="text-sm text-stone-500 mt-1.5 truncate px-2"></p>
        <div class="flex gap-2.5 mt-6">
            <button type="button" id="cart-confirm-cancel" class="flex-1 px-4 py-3 rounded-full ring-1 ring-stone-200 text-stone-700 hover:bg-stone-50 text-sm font-bold transition-colors cursor-pointer">Batal</button>
            <button type="button" id="cart-confirm-ok" class="flex-1 px-4 py-3 rounded-full bg-gradient-to-r from-red-600 to-rose-500 hover:from-red-700 hover:to-rose-600 text-white text-sm font-bold shadow-md shadow-red-300/50 hover:shadow-lg transition-all cursor-pointer">Ya, hapus</button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const rupiah = n => 'Rp ' + new Intl.NumberFormat('id-ID').format(n);

        // Pesan sukses menghilang sendiri
        document.querySelectorAll('[data-autodismiss]').forEach(function (el) {
            const close = () => { el.style.opacity = '0'; el.style.transform = 'translateY(-6px)'; setTimeout(() => el.remove(), 500); };
            el.querySelector('[data-dismiss]')?.addEventListener('click', close);
            setTimeout(close, 5000);
        });

        // Pilih barang & hitung estimasi total
        const cards = Array.from(document.querySelectorAll('.cart-card'));
        const selectAll = document.getElementById('select-all');
        const sumCount = document.getElementById('sum-count');
        const sumTotal = document.getElementById('sum-total');
        const progressBar = document.getElementById('progress-bar');
        const progressText = document.getElementById('progress-text');

        let shownTotal = Number(sumTotal?.dataset.initial || 0);
        let raf;
        function animateTotal(to) {
            if (!sumTotal) return;
            cancelAnimationFrame(raf);
            const from = shownTotal, start = performance.now(), dur = 350;
            const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            if (reduce) { shownTotal = to; sumTotal.textContent = rupiah(to); return; }
            (function step(now) {
                const p = Math.min((now - start) / dur, 1);
                shownTotal = Math.round(from + (to - from) * (1 - Math.pow(1 - p, 3)));
                sumTotal.textContent = rupiah(shownTotal);
                if (p < 1) raf = requestAnimationFrame(step);
            })(start);
        }

        function recalc() {
            let count = 0, total = 0;
            cards.forEach(function (card) {
                const on = card.querySelector('.cart-check').checked;
                card.classList.toggle('is-off', !on);
                if (on) { count++; total += Number(card.dataset.price || 0); }
            });
            if (sumCount) sumCount.textContent = count;
            if (sumTotal) animateTotal(total);
            if (selectAll) {
                selectAll.checked = count === cards.length;
                selectAll.indeterminate = count > 0 && count < cards.length;
            }
            if (progressBar && cards.length) {
                const pct = Math.round((count / cards.length) * 100);
                progressBar.style.width = pct + '%';
                if (progressText) progressText.textContent = count;
            }
        }
        cards.forEach(c => c.querySelector('.cart-check').addEventListener('change', recalc));
        selectAll?.addEventListener('change', function () {
            cards.forEach(c => { c.querySelector('.cart-check').checked = selectAll.checked; });
            recalc();
        });

        // Konfirmasi hapus
        const modal = document.getElementById('cart-confirm');
        const nameEl = document.getElementById('cart-confirm-name');
        let pendingForm = null;

        function openConfirm(form) {
            pendingForm = form;
            nameEl.textContent = form.dataset.name || '';
            modal.classList.remove('hidden');
            requestAnimationFrame(() => modal.classList.add('open'));
            document.getElementById('cart-confirm-cancel').focus();
        }
        function closeConfirm() {
            modal.classList.remove('open');
            setTimeout(() => modal.classList.add('hidden'), 250);
            pendingForm = null;
        }

        document.querySelectorAll('.cart-delete-form').forEach(function (form) {
            form.addEventListener('submit', function (e) { e.preventDefault(); openConfirm(form); });
        });
        document.getElementById('cart-confirm-cancel')?.addEventListener('click', closeConfirm);
        document.getElementById('cart-confirm-ok')?.addEventListener('click', function () {
            if (pendingForm) { const f = pendingForm; this.disabled = true; this.textContent = 'Menghapus...'; f.submit(); }
        });
        modal?.addEventListener('click', e => { if (e.target === modal) closeConfirm(); });
        document.addEventListener('keydown', e => { if (e.key === 'Escape' && modal && !modal.classList.contains('hidden')) closeConfirm(); });
    });
</script>
@endpush