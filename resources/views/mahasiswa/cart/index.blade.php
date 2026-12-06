@extends('layouts.app')

@section('title', 'Keranjang Belanja - Jualin PCR')

@push('styles')
    <style>
        @keyframes popIn { from { opacity: 0; transform: translateY(12px) scale(.98); } to { opacity: 1; transform: none; } }
        @keyframes fadeOutUp { to { opacity: 0; transform: translateY(-8px) scale(.97); } }
        .pop-in { animation: popIn .45s cubic-bezier(.22, 1, .36, 1) both; }
        .cart-card.is-off { opacity: .62; }
        .cart-card.is-off img { filter: grayscale(.5); }
        #cart-confirm.open #cart-confirm-box { transform: none; opacity: 1; }
    </style>
@endpush

@section('content')
@php
    $cartTotal = $carts->sum(fn ($c) => (int) ($c->product->harga ?? 0));
@endphp

<div class="max-w-5xl mx-auto space-y-6">

    <!-- Banner -->
    <section class="relative overflow-hidden rounded-[2rem] bg-gradient-to-br from-orange-500 via-orange-500 to-amber-500 text-white px-6 py-7 sm:px-9 sm:py-8">
        <div class="pointer-events-none absolute -right-14 -top-20 w-64 h-64 rounded-full bg-amber-200/40 blur-3xl"></div>
        <div class="relative flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
            <div>
                <h1 class="font-display text-3xl sm:text-4xl font-extrabold tracking-tight">Keranjang belanja</h1>
                <p class="text-sm text-orange-50/95 mt-1.5 max-w-md">Barang pilihanmu, siap ditinjau lagi atau dilanjutkan ke detail produk.</p>
            </div>
            @unless($carts->isEmpty())
                <span class="self-start sm:self-auto inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/15 backdrop-blur ring-1 ring-white/30 text-sm font-bold">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    {{ $carts->count() }} item
                </span>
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
        <div class="bg-white ring-1 ring-orange-100 rounded-[2rem] px-6 py-14 text-center shadow-sm">
            <div class="w-20 h-20 mx-auto mb-5 rounded-3xl bg-gradient-to-br from-orange-400 via-orange-500 to-amber-500 text-white flex items-center justify-center shadow-lg shadow-orange-300/50 rotate-3">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
            </div>
            <h2 class="font-display text-2xl font-extrabold text-stone-900">Keranjangmu masih kosong</h2>
            <p class="text-sm text-stone-500 mt-1.5 mb-6">Telusuri katalog dan tambahkan barang yang kamu butuhkan.</p>
            <a href="{{ route('mahasiswa.dashboard') }}" class="inline-block px-7 py-3 rounded-full bg-gradient-to-r from-orange-500 to-amber-500 hover:from-orange-600 hover:to-amber-600 text-white text-sm font-bold shadow-lg shadow-orange-300/50 hover:-translate-y-0.5 transition-all">
                Cari barang di katalog
            </a>
        </div>
    @else
        <div class="grid lg:grid-cols-3 gap-6 items-start">

            <!-- Daftar -->
            <div class="lg:col-span-2 space-y-4">
                <div class="flex items-center justify-between px-1">
                    <label class="inline-flex items-center gap-2.5 text-sm font-semibold text-stone-700 cursor-pointer select-none">
                        <input type="checkbox" id="select-all" checked class="w-[18px] h-[18px] rounded-md border-orange-300 text-orange-500 focus:ring-orange-500 cursor-pointer">
                        Pilih semua
                    </label>
                    <span class="text-xs text-stone-500">Centang barang untuk menghitung estimasi</span>
                </div>

                @foreach($carts as $cart)
                    <article class="cart-card pop-in group bg-white ring-1 ring-orange-100 rounded-3xl p-4 sm:p-5 shadow-sm hover:shadow-xl hover:shadow-orange-200/50 hover:ring-orange-300 transition-all duration-300"
                             style="animation-delay: {{ min($loop->index, 8) * 60 }}ms"
                             data-price="{{ (int) $cart->product->harga }}">
                        <div class="flex items-start gap-3.5 sm:gap-4">
                            <input type="checkbox" checked aria-label="Pilih {{ $cart->product->nama_barang }}"
                                   class="cart-check mt-1 w-[18px] h-[18px] rounded-md border-orange-300 text-orange-500 focus:ring-orange-500 cursor-pointer shrink-0">

                            <a href="{{ route('mahasiswa.toko.show', $cart->product->id) }}" class="shrink-0 w-20 h-20 sm:w-24 sm:h-24 rounded-2xl overflow-hidden bg-orange-50 ring-1 ring-orange-100">
                                @if($cart->product->foto)
                                    <img src="{{ asset('storage/' . $cart->product->foto) }}" alt="{{ $cart->product->nama_barang }}" loading="lazy"
                                         class="w-full h-full object-cover transition-all duration-500 group-hover:scale-110">
                                @else
                                    <span class="w-full h-full flex items-center justify-center text-orange-300 text-[11px] font-semibold">Tanpa foto</span>
                                @endif
                            </a>

                            <div class="min-w-0 flex-1">
                                <span class="inline-block px-2.5 py-0.5 bg-orange-50 text-orange-700 text-[11px] font-bold rounded-full mb-1">
                                    {{ $cart->product->category->nama_kategori ?? 'Kategori' }}
                                </span>
                                <h3 class="text-base font-bold text-stone-900 truncate">{{ $cart->product->nama_barang }}</h3>
                                <p class="font-display text-lg font-extrabold text-orange-600">Rp {{ number_format($cart->product->harga, 0, ',', '.') }}</p>
                                <p class="flex items-center gap-1.5 text-xs text-stone-500 mt-1 truncate">
                                    <svg class="w-3.5 h-3.5 text-amber-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    Lokasi COD: <span class="font-semibold text-stone-700 truncate">{{ $cart->product->titik_lokasi }}</span>
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-2.5 mt-4 pt-3.5 border-t border-orange-100">
                            <a href="{{ route('mahasiswa.toko.show', $cart->product->id) }}"
                               class="px-4 py-2 rounded-full bg-gradient-to-r from-orange-500 to-amber-500 hover:from-orange-600 hover:to-amber-600 text-white text-xs font-bold shadow-md shadow-orange-300/40 hover:-translate-y-0.5 transition-all">
                                Lihat detail
                            </a>

                            <form action="{{ route('mahasiswa.cart.destroy', $cart->id) }}" method="POST" class="cart-delete-form inline-block m-0" data-name="{{ $cart->product->nama_barang }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-4 py-2 rounded-full bg-red-50 hover:bg-red-100 ring-1 ring-red-200/70 text-red-600 text-xs font-bold transition-colors cursor-pointer">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>

            <!-- Ringkasan -->
            <aside class="lg:sticky lg:top-28 bg-white ring-1 ring-orange-100 rounded-3xl p-6 shadow-sm space-y-5">
                <h2 class="font-display text-xl font-extrabold text-stone-900">Ringkasan</h2>

                <dl class="space-y-3 text-sm">
                    <div class="flex items-center justify-between">
                        <dt class="text-stone-500">Barang dipilih</dt>
                        <dd id="sum-count" class="font-bold text-stone-800">{{ $carts->count() }}</dd>
                    </div>
                    <div class="pt-3 border-t border-orange-100 flex items-end justify-between">
                        <dt class="text-stone-500">Estimasi total</dt>
                        <dd id="sum-total" class="font-display text-2xl font-extrabold text-orange-600" data-initial="{{ $cartTotal }}">Rp {{ number_format($cartTotal, 0, ',', '.') }}</dd>
                    </div>
                </dl>

                <p class="text-xs text-stone-400 leading-relaxed">Dihitung dari harga di katalog. Detail dan kesepakatan akhir dibicarakan langsung dengan penjual.</p>

                <a href="{{ route('mahasiswa.dashboard') }}"
                   class="block text-center px-5 py-3 rounded-full ring-2 ring-orange-300 text-orange-600 hover:bg-orange-50 text-sm font-bold transition-colors">
                    &larr; Lanjut belanja
                </a>
            </aside>
        </div>
    @endif
</div>

<!-- Konfirmasi hapus -->
<div id="cart-confirm" class="hidden fixed inset-0 z-[60] flex items-center justify-center p-4 bg-slate-950/55 backdrop-blur-sm" role="dialog" aria-modal="true" aria-labelledby="cart-confirm-title">
    <div id="cart-confirm-box" class="bg-white rounded-3xl max-w-sm w-full p-6 shadow-2xl text-center opacity-0 translate-y-3 transition-all duration-300">
        <div class="w-14 h-14 mx-auto rounded-2xl bg-red-50 text-red-500 flex items-center justify-center">
            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
        </div>
        <h3 id="cart-confirm-title" class="font-display text-xl font-extrabold text-stone-900 mt-4">Hapus dari keranjang?</h3>
        <p id="cart-confirm-name" class="text-sm text-stone-500 mt-1.5 truncate"></p>
        <div class="flex gap-2.5 mt-6">
            <button type="button" id="cart-confirm-cancel" class="flex-1 px-4 py-2.5 rounded-full ring-1 ring-stone-200 text-stone-600 hover:bg-stone-50 text-sm font-bold transition-colors cursor-pointer">Batal</button>
            <button type="button" id="cart-confirm-ok" class="flex-1 px-4 py-2.5 rounded-full bg-gradient-to-r from-red-600 to-rose-500 hover:from-red-700 hover:to-rose-600 text-white text-sm font-bold shadow-md shadow-red-300/50 transition-all cursor-pointer">Ya, hapus</button>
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

        // Pilih barang dan hitung estimasi total
        const cards = Array.from(document.querySelectorAll('.cart-card'));
        const selectAll = document.getElementById('select-all');
        const sumCount = document.getElementById('sum-count');
        const sumTotal = document.getElementById('sum-total');

        let shownTotal = Number(sumTotal?.dataset.initial || 0);
        let raf;
        function animateTotal(to) {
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
        }
        cards.forEach(c => c.querySelector('.cart-check').addEventListener('change', recalc));
        selectAll?.addEventListener('change', function () {
            cards.forEach(c => { c.querySelector('.cart-check').checked = selectAll.checked; });
            recalc();
        });

        // Konfirmasi hapus dengan dialog sendiri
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