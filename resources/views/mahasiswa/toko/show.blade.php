@extends('layouts.app')

@section('title', 'Detail Barang - Jualin PCR')

@push('styles')
    <style>
        @keyframes popIn { from { opacity: 0; transform: translateY(12px) scale(.98); } to { opacity: 1; transform: none; } }
        .pop-in { animation: popIn .5s cubic-bezier(.22, 1, .36, 1) both; }
        #reportModal.open #reportBox, #lightbox.open #lightboxImg { opacity: 1; transform: none; }
        #detailMainPhoto { transition: opacity .2s ease; }
        .desc-clamped { max-height: 7.5rem; overflow: hidden; -webkit-mask-image: linear-gradient(#000 60%, transparent); mask-image: linear-gradient(#000 60%, transparent); }
    </style>
@endpush

@section('content')
@php
    $galleryPhotos = collect();

    if ($product->relationLoaded('photos') && $product->photos->isNotEmpty()) {
        $galleryPhotos = $product->photos->map(function ($photo) {
            return asset('storage/' . $photo->path);
        })->values();
    }

    if ($galleryPhotos->isEmpty() && !empty($product->foto)) {
        $galleryPhotos = collect([asset('storage/' . $product->foto)]);
    }

    $productReasons = [
        'Barang tidak sesuai deskripsi atau foto',
        'Harga tidak wajar atau terindikasi penipuan',
        'Barang sudah terjual namun belum diperbarui',
        'Barang terlarang atau melanggar aturan kampus',
        'Lainnya',
    ];

    $userReasons = [
        'Penjual tidak responsif atau mempersulit transaksi',
        'Terindikasi penipuan atau perilaku tidak jujur',
        'Menggunakan bahasa tidak sopan atau spam',
        'Informasi lokasi atau metode COD tidak sesuai',
        'Lainnya',
    ];

    $sellerName = $product->user->name ?? 'Penjual';
    $sellerInitial = mb_strtoupper(mb_substr(trim((string) $sellerName), 0, 1));
    $sellerAvatar = !empty($product->user->avatar ?? null) ? asset('storage/' . $product->user->avatar) : null;
    $isAvailable = $product->status == 'tersedia';
    $hasVideo = $product->video_review && $product->video_review != '-';
    $descLong = mb_strlen((string) $product->deskripsi) > 220;
@endphp

<div class="max-w-6xl mx-auto space-y-5">

    <!-- Navigasi atas -->
    <div class="flex items-center justify-between gap-3">
        <a href="{{ route('mahasiswa.dashboard') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-white ring-1 ring-orange-200 text-orange-600 hover:bg-orange-50 text-xs font-bold transition-all hover:-translate-x-0.5">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
            Kembali
        </a>
        <button type="button" id="share-btn" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-white ring-1 ring-orange-200 text-orange-600 hover:bg-orange-50 text-xs font-bold transition-all cursor-pointer">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/></svg>
            <span id="share-label">Salin tautan</span>
        </button>
    </div>

    @if(session('success'))
        <div data-autodismiss class="flex items-start gap-3 p-4 bg-emerald-50 ring-1 ring-emerald-200 text-emerald-800 rounded-2xl text-sm font-medium transition-all duration-500">
            <svg class="w-5 h-5 shrink-0 text-emerald-500 mt-px" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
            <span class="flex-1">{{ session('success') }}</span>
            <button type="button" data-dismiss class="text-emerald-500 hover:text-emerald-700 cursor-pointer" aria-label="Tutup">&times;</button>
        </div>
    @endif

    <!-- Notifikasi Peringatan (Barang sudah ada di keranjang / laporan) -->
    @if(session('warning'))
        <div class="p-4 bg-amber-50 ring-1 ring-amber-200 text-amber-800 rounded-2xl text-sm font-medium">{{ session('warning') }}</div>
    @endif

    @if($errors->any())
        <div class="p-4 bg-red-50 ring-1 ring-red-200 text-red-700 rounded-2xl text-sm font-medium space-y-1">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="grid lg:grid-cols-5 gap-6 items-start">

        <!-- KIRI: galeri & video -->
        <div class="lg:col-span-3 space-y-5 lg:sticky lg:top-28">
            <div class="pop-in bg-white ring-1 ring-orange-100 rounded-[2rem] shadow-sm p-3 sm:p-4">
                @if($galleryPhotos->isNotEmpty())
                    <div id="gallery" class="relative rounded-3xl overflow-hidden bg-orange-50/50 aspect-[4/3] group touch-pan-y">
                        <img id="detailMainPhoto" src="{{ $galleryPhotos->first() }}" alt="{{ $product->nama_barang }}" class="w-full h-full object-cover cursor-zoom-in">

                        <button type="button" id="zoom-btn" aria-label="Perbesar foto"
                            class="absolute top-3 right-3 w-10 h-10 rounded-full bg-white/90 backdrop-blur text-stone-700 shadow-md flex items-center justify-center opacity-0 group-hover:opacity-100 focus:opacity-100 transition-opacity cursor-pointer">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-5h-4m4 0v4m0-4l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5h-4m4 0v-4m0 4l-5-5"/></svg>
                        </button>

                        @if($galleryPhotos->count() > 1)
                            <span id="detailPhotoCounter" class="absolute top-3 left-3 px-3 py-1 rounded-full bg-black/55 backdrop-blur text-white text-xs font-bold tabular-nums">1 / {{ $galleryPhotos->count() }}</span>

                            <button type="button" id="detailPrevPhotoBtn" aria-label="Foto sebelumnya"
                                class="absolute left-3 top-1/2 -translate-y-1/2 w-11 h-11 rounded-full bg-white/90 hover:bg-white text-stone-800 shadow-lg flex items-center justify-center transition-all hover:scale-105 cursor-pointer">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
                            </button>
                            <button type="button" id="detailNextPhotoBtn" aria-label="Foto berikutnya"
                                class="absolute right-3 top-1/2 -translate-y-1/2 w-11 h-11 rounded-full bg-white/90 hover:bg-white text-stone-800 shadow-lg flex items-center justify-center transition-all hover:scale-105 cursor-pointer">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                            </button>

                            <div id="detailPhotoDots" class="absolute bottom-3 inset-x-0 flex items-center justify-center gap-1.5">
                                @foreach($galleryPhotos as $idx => $url)
                                    <button type="button" data-photo-index="{{ $idx }}" aria-label="Lihat foto {{ $idx + 1 }}"
                                        class="detail-photo-dot h-2 rounded-full transition-all cursor-pointer {{ $idx === 0 ? 'w-6 bg-white' : 'w-2 bg-white/60 hover:bg-white/90' }}"></button>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    @if($galleryPhotos->count() > 1)
                        <div id="detailPhotoThumbs" class="mt-3 flex items-center gap-2.5 overflow-x-auto pb-1">
                            @foreach($galleryPhotos as $idx => $url)
                                <button type="button" data-photo-index="{{ $idx }}" aria-label="Thumbnail foto {{ $idx + 1 }}"
                                    class="detail-photo-thumb w-20 h-20 rounded-2xl overflow-hidden shrink-0 transition-all cursor-pointer {{ $idx === 0 ? 'ring-2 ring-orange-500 ring-offset-2' : 'ring-1 ring-orange-100 opacity-70 hover:opacity-100' }}">
                                    <img src="{{ $url }}" alt="{{ $product->nama_barang }} {{ $idx + 1 }}" class="w-full h-full object-cover">
                                </button>
                            @endforeach
                        </div>
                    @endif
                @else
                    <div class="bg-orange-50/50 rounded-3xl aspect-[4/3] flex items-center justify-center text-sm text-stone-400">Tidak ada foto produk</div>
                @endif
            </div>

            <!-- Video review -->
            @if($hasVideo)
                <div class="pop-in bg-white ring-1 ring-orange-100 rounded-[2rem] shadow-sm p-3 sm:p-4" style="animation-delay:80ms">
                    <h3 class="font-display font-bold text-stone-900 px-2 pt-1 pb-2.5">Video review produk</h3>
                    <div class="rounded-3xl overflow-hidden bg-black">
                        <video controls preload="metadata" class="w-full max-h-72 object-contain">
                            <source src="{{ asset('storage/' . $product->video_review) }}" type="video/mp4">
                            Browser Anda tidak mendukung pemutaran video.
                        </video>
                    </div>
                </div>
            @endif
        </div>

        <!-- KANAN: detail -->
        <div class="lg:col-span-2 space-y-5">
            <div class="pop-in bg-white ring-1 ring-orange-100 rounded-[2rem] shadow-sm p-6 space-y-5" style="animation-delay:60ms">

                <div class="flex flex-wrap items-center gap-2">
                    <span class="px-3 py-1 text-xs font-bold rounded-full {{ $isAvailable ? 'bg-emerald-100 text-emerald-700' : 'bg-stone-100 text-stone-700' }}">
                        {{ ucfirst($product->status) }}
                    </span>
                    <span class="text-xs font-bold text-white bg-gradient-to-r from-orange-500 to-amber-500 px-3 py-1 rounded-full shadow-sm">
                        {{ $product->category->nama_kategori ?? 'Tanpa Kategori' }}
                    </span>
                </div>

                <div>
                    <h1 class="font-display text-2xl sm:text-3xl font-extrabold text-stone-900 leading-tight">{{ $product->nama_barang }}</h1>
                    <p class="font-display text-3xl sm:text-4xl font-extrabold text-orange-600 mt-2">Rp {{ number_format($product->harga, 0, ',', '.') }}</p>
                </div>

                <!-- Penjual -->
                <div class="flex items-center gap-3 p-3 rounded-2xl bg-orange-50/60 ring-1 ring-orange-100">
                    <div class="w-11 h-11 rounded-full bg-gradient-to-br from-orange-400 via-orange-500 to-amber-600 text-white font-bold flex items-center justify-center overflow-hidden ring-2 ring-white shadow-sm shrink-0">
                        @if($sellerAvatar)
                            <img src="{{ $sellerAvatar }}" alt="{{ $sellerName }}" class="w-full h-full object-cover">
                        @else
                            <span class="select-none">{{ $sellerInitial }}</span>
                        @endif
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs text-stone-500">Dijual oleh</p>
                        <p class="text-sm font-bold text-stone-900 truncate">{{ $sellerName }}</p>
                    </div>
                </div>

                <!-- Deskripsi -->
                <div>
                    <h4 class="font-display font-bold text-stone-900 mb-1.5">Deskripsi barang</h4>
                    <div id="desc-box" class="text-sm text-stone-600 whitespace-pre-line leading-relaxed {{ $descLong ? 'desc-clamped' : '' }}">{{ $product->deskripsi }}</div>
                    @if($descLong)
                        <button type="button" id="desc-toggle" class="mt-1.5 text-xs font-bold text-orange-600 hover:text-orange-700 underline underline-offset-2 cursor-pointer">Baca selengkapnya</button>
                    @endif
                </div>

                <!-- Serah terima -->
                <div class="rounded-2xl bg-gradient-to-r from-emerald-50 to-teal-50/60 ring-1 ring-emerald-200 p-4 space-y-3">
                    <div class="flex items-center gap-2 text-emerald-800">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        <p class="text-sm font-bold">Serah terima aman</p>
                    </div>
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
                        <div>
                            <dt class="text-xs text-emerald-700/80">Metode serah terima</dt>
                            <dd class="font-semibold text-stone-800">{{ $product->metode_serah_terima }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-emerald-700/80">Titik lokasi pertemuan</dt>
                            <dd class="font-semibold text-stone-800 flex items-center gap-2">
                                <span class="truncate" id="lokasi-text">{{ $product->titik_lokasi }}</span>
                                <button type="button" id="copy-lokasi" class="shrink-0 px-2 py-0.5 rounded-full bg-white ring-1 ring-emerald-200 text-[10px] font-bold text-emerald-700 hover:bg-emerald-100 transition-colors cursor-pointer">Salin</button>
                            </dd>
                        </div>
                    </dl>
                    <ul class="text-xs text-emerald-900/80 space-y-1 pt-3 border-t border-emerald-200/70">
                        <li>&bull; Bertemu di tempat ramai, sebaiknya siang hari dan bersama teman.</li>
                        <li>&bull; Periksa dan coba barang sebelum membayar.</li>
                        <li>&bull; Jangan transfer di muka sebelum bertemu.</li>
                    </ul>
                </div>
            </div>

            <!-- Aksi -->
            <div class="pop-in bg-white ring-1 ring-orange-100 rounded-[2rem] shadow-sm p-5 space-y-3" style="animation-delay:120ms">
                <!-- Tombol Masukkan ke Keranjang -->
                <form action="{{ route('mahasiswa.cart.store', $product->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full px-5 py-3.5 bg-gradient-to-r from-orange-500 to-amber-500 hover:from-orange-600 hover:to-amber-600 text-white text-sm font-bold rounded-full shadow-lg shadow-orange-300/50 hover:-translate-y-0.5 active:translate-y-0 transition-all flex items-center justify-center gap-2 cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        Masukkan ke keranjang
                    </button>
                </form>

                @if(auth()->id() != $product->user_id)
                    <a href="{{ route('mahasiswa.chat.show', ['user' => $product->user_id, 'product_id' => $product->id]) }}"
                       class="flex items-center justify-center gap-2 w-full py-3 px-5 ring-2 ring-orange-300 text-orange-600 hover:bg-orange-50 font-bold text-sm rounded-full transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                        Chat penjual
                    </a>

                    <button type="button" onclick="openReportModal()"
                        class="w-full py-2.5 px-5 bg-red-50/60 hover:bg-red-50 text-red-600 font-semibold text-sm rounded-full transition-colors flex items-center justify-center gap-1.5 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M5.07 19h13.86c1.54 0 2.5-1.67 1.73-3L13.73 4c-.77-1.33-2.69-1.33-3.46 0L3.34 16c-.77 1.33.19 3 1.73 3z" /></svg>
                        Laporkan
                    </button>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Lightbox -->
<div id="lightbox" class="hidden fixed inset-0 z-[70] bg-slate-950/90 backdrop-blur-sm flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-label="Foto barang diperbesar">
    <button type="button" id="lightbox-close" aria-label="Tutup" class="absolute top-4 right-4 w-11 h-11 rounded-full bg-white/15 hover:bg-white/25 text-white flex items-center justify-center cursor-pointer transition-colors">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
    </button>
    <img id="lightboxImg" src="" alt="" class="max-w-full max-h-[88vh] rounded-2xl shadow-2xl object-contain opacity-0 scale-95 transition-all duration-300 cursor-zoom-in">
</div>

<!-- Pop-up Laporkan Barang atau Pengguna -->
@if(auth()->id() != $product->user_id)
<div id="reportModal" class="hidden fixed inset-0 z-[60] flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-sm" role="dialog" aria-modal="true" aria-labelledby="reportTitle">
    <div id="reportBox" class="bg-white rounded-[2rem] max-w-md w-full shadow-2xl overflow-hidden opacity-0 translate-y-4 transition-all duration-300">
        <div class="px-6 py-4 bg-gradient-to-br from-orange-500 via-orange-500 to-amber-500 text-white flex items-center justify-between">
            <div>
                <h3 id="reportTitle" class="font-display text-lg font-extrabold">Laporkan</h3>
                <p class="text-xs text-orange-50/95">Pilih target dan alasan laporan tanpa perlu mengetik</p>
            </div>
            <button type="button" onclick="closeReportModal()" aria-label="Tutup pop-up laporan"
                class="w-9 h-9 rounded-full bg-white/15 hover:bg-white/25 flex items-center justify-center transition-colors cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>
        </div>

        <form action="{{ route('mahasiswa.reports.store') }}" method="POST" class="p-6 space-y-5">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product->id }}">
            <input type="hidden" name="target_type" id="reportTargetTypeInput" value="">

            <div>
                <span class="block text-sm font-bold text-stone-700 mb-2">1. Apa yang ingin dilaporkan?</span>
                <div class="grid grid-cols-2 gap-2.5">
                    <button type="button" id="selectTargetProductBtn" onclick="chooseReportTarget('product')"
                        class="p-3.5 rounded-2xl border border-orange-200 bg-orange-50/30 hover:bg-orange-50 text-left transition-all cursor-pointer">
                        <div class="text-sm font-bold text-stone-900">Laporkan barang</div>
                        <div class="text-xs text-stone-500 truncate mt-0.5">{{ $product->nama_barang }}</div>
                    </button>

                    <button type="button" id="selectTargetUserBtn" onclick="chooseReportTarget('user')"
                        class="p-3.5 rounded-2xl border border-orange-200 bg-orange-50/30 hover:bg-orange-50 text-left transition-all cursor-pointer">
                        <div class="text-sm font-bold text-stone-900">Laporkan pengguna</div>
                        <div class="text-xs text-stone-500 truncate mt-0.5">{{ $product->user->name ?? 'Penjual' }}</div>
                    </button>
                </div>
            </div>

            <div id="reportReasonSection" class="hidden space-y-3">
                <span class="block text-sm font-bold text-stone-700">2. Pilih alasan laporan</span>
                <div id="reportReasonOptionsList" class="space-y-2 max-h-56 overflow-y-auto pr-1"></div>

                <div id="reportOtherInputWrapper" class="hidden pt-1">
                    <label for="reportCustomReason" class="block text-xs font-semibold text-stone-700 mb-1">Tuliskan alasan lainnya</label>
                    <textarea id="reportCustomReason" name="custom_reason" rows="3" placeholder="Jelaskan alasan laporan Anda..."
                        class="w-full px-4 py-3 text-sm text-stone-800 bg-orange-50/50 border border-orange-200 rounded-2xl focus:bg-white focus:outline-none focus:ring-4 focus:ring-orange-200 focus:border-orange-500 transition-all"></textarea>
                </div>
            </div>

            <div class="pt-3 border-t border-orange-100 flex items-center justify-end gap-2">
                <button type="button" onclick="closeReportModal()" class="px-5 py-2.5 rounded-full ring-1 ring-stone-200 text-stone-600 hover:bg-stone-50 text-sm font-bold transition-colors cursor-pointer">Batal</button>
                <button type="submit" id="submitReportBtn" disabled
                    class="px-6 py-2.5 rounded-full bg-gradient-to-r from-orange-500 to-amber-500 hover:from-orange-600 hover:to-amber-600 disabled:opacity-45 disabled:cursor-not-allowed text-white text-sm font-bold shadow-md transition-all cursor-pointer">
                    Kirim laporan
                </button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Pesan sukses menghilang sendiri
        document.querySelectorAll('[data-autodismiss]').forEach(function (el) {
            const close = () => { el.style.opacity = '0'; el.style.transform = 'translateY(-6px)'; setTimeout(() => el.remove(), 500); };
            el.querySelector('[data-dismiss]')?.addEventListener('click', close);
            setTimeout(close, 5000);
        });

        // Salin helper
        function copyText(text, onDone) {
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(text).then(onDone);
            } else {
                const ta = document.createElement('textarea');
                ta.value = text; document.body.appendChild(ta); ta.select();
                document.execCommand('copy'); document.body.removeChild(ta); onDone();
            }
        }

        // Bagikan (salin tautan) dan salin lokasi
        const shareBtn = document.getElementById('share-btn');
        shareBtn?.addEventListener('click', function () {
            copyText(window.location.href, function () {
                const label = document.getElementById('share-label');
                label.textContent = 'Tautan tersalin';
                setTimeout(() => { label.textContent = 'Salin tautan'; }, 1800);
            });
        });
        const copyLokasi = document.getElementById('copy-lokasi');
        copyLokasi?.addEventListener('click', function () {
            copyText(document.getElementById('lokasi-text').textContent.trim(), function () {
                copyLokasi.textContent = 'Tersalin';
                setTimeout(() => { copyLokasi.textContent = 'Salin'; }, 1500);
            });
        });

        // Deskripsi: baca selengkapnya
        const descBox = document.getElementById('desc-box');
        const descToggle = document.getElementById('desc-toggle');
        descToggle?.addEventListener('click', function () {
            const open = descBox.classList.toggle('desc-clamped');
            descToggle.textContent = open ? 'Baca selengkapnya' : 'Tampilkan lebih sedikit';
        });

        // --- Galeri foto: tombol, titik, thumbnail, keyboard, geser (swipe), lightbox ---
        @if($galleryPhotos->isNotEmpty())
            const photos = @json($galleryPhotos->values());
            const mainPhoto = document.getElementById('detailMainPhoto');
            const counterEl = document.getElementById('detailPhotoCounter');
            const prevBtn = document.getElementById('detailPrevPhotoBtn');
            const nextBtn = document.getElementById('detailNextPhotoBtn');
            const dots = Array.from(document.querySelectorAll('.detail-photo-dot'));
            const thumbs = Array.from(document.querySelectorAll('.detail-photo-thumb'));
            const lightbox = document.getElementById('lightbox');
            const lightboxImg = document.getElementById('lightboxImg');
            let activeIndex = 0;

            function renderSlide(nextIdx) {
                activeIndex = (nextIdx + photos.length) % photos.length;
                mainPhoto.style.opacity = '0';
                setTimeout(function () { mainPhoto.src = photos[activeIndex]; mainPhoto.style.opacity = '1'; }, 120);
                if (counterEl) counterEl.textContent = `${activeIndex + 1} / ${photos.length}`;

                dots.forEach((dot, idx) => {
                    dot.classList.remove('w-6', 'bg-white', 'w-2', 'bg-white/60', 'hover:bg-white/90');
                    dot.classList.add(...(idx === activeIndex ? ['w-6', 'bg-white'] : ['w-2', 'bg-white/60', 'hover:bg-white/90']));
                });

                thumbs.forEach((thumb, idx) => {
                    thumb.classList.remove('ring-2', 'ring-orange-500', 'ring-offset-2', 'ring-1', 'ring-orange-100', 'opacity-70', 'hover:opacity-100');
                    thumb.classList.add(...(idx === activeIndex ? ['ring-2', 'ring-orange-500', 'ring-offset-2'] : ['ring-1', 'ring-orange-100', 'opacity-70', 'hover:opacity-100']));
                });

                if (!lightbox.classList.contains('hidden')) lightboxImg.src = photos[activeIndex];
            }

            prevBtn?.addEventListener('click', () => renderSlide(activeIndex - 1));
            nextBtn?.addEventListener('click', () => renderSlide(activeIndex + 1));
            dots.forEach(dot => dot.addEventListener('click', () => renderSlide(Number(dot.dataset.photoIndex))));
            thumbs.forEach(thumb => thumb.addEventListener('click', () => renderSlide(Number(thumb.dataset.photoIndex))));

            // Geser di layar sentuh
            let startX = null;
            const gallery = document.getElementById('gallery');
            gallery.addEventListener('touchstart', e => { startX = e.touches[0].clientX; }, { passive: true });
            gallery.addEventListener('touchend', function (e) {
                if (startX === null || photos.length < 2) return;
                const dx = e.changedTouches[0].clientX - startX;
                if (Math.abs(dx) > 50) renderSlide(activeIndex + (dx < 0 ? 1 : -1));
                startX = null;
            }, { passive: true });

            // Lightbox
            function openLightbox() {
                lightboxImg.src = photos[activeIndex];
                lightbox.classList.remove('hidden');
                requestAnimationFrame(() => lightbox.classList.add('open'));
                document.body.style.overflow = 'hidden';
            }
            function closeLightbox() {
                lightbox.classList.remove('open');
                lightboxImg.classList.remove('scale-150');
                document.body.style.overflow = '';
                setTimeout(() => lightbox.classList.add('hidden'), 250);
            }
            mainPhoto.addEventListener('click', openLightbox);
            document.getElementById('zoom-btn')?.addEventListener('click', openLightbox);
            document.getElementById('lightbox-close').addEventListener('click', closeLightbox);
            lightbox.addEventListener('click', e => { if (e.target === lightbox) closeLightbox(); });
            lightboxImg.addEventListener('click', () => lightboxImg.classList.toggle('scale-150'));

            document.addEventListener('keydown', function (e) {
                const typing = /^(input|textarea|select)$/i.test(document.activeElement.tagName);
                if (e.key === 'Escape' && !lightbox.classList.contains('hidden')) closeLightbox();
                if (typing || photos.length < 2) return;
                if (e.key === 'ArrowLeft') renderSlide(activeIndex - 1);
                if (e.key === 'ArrowRight') renderSlide(activeIndex + 1);
            });
        @endif

        // --- Pop-up Laporan Barang / Pengguna ---
        @if(auth()->id() != $product->user_id)
            const reasonsByTarget = {
                product: @json($productReasons),
                user: @json($userReasons),
            };

            const reportModal = document.getElementById('reportModal');
            const targetInput = document.getElementById('reportTargetTypeInput');
            const productBtn = document.getElementById('selectTargetProductBtn');
            const userBtn = document.getElementById('selectTargetUserBtn');
            const reasonSection = document.getElementById('reportReasonSection');
            const reasonOptionsList = document.getElementById('reportReasonOptionsList');
            const otherWrapper = document.getElementById('reportOtherInputWrapper');
            const customReasonInput = document.getElementById('reportCustomReason');
            const submitReportBtn = document.getElementById('submitReportBtn');

            function resetReasonSelection() {
                if (reasonOptionsList) reasonOptionsList.innerHTML = '';
                if (otherWrapper) otherWrapper.classList.add('hidden');
                if (customReasonInput) {
                    customReasonInput.value = '';
                    customReasonInput.required = false;
                }
                if (submitReportBtn) submitReportBtn.disabled = true;
            }

            window.openReportModal = function () {
                if (!reportModal) return;
                if (targetInput) targetInput.value = '';
                productBtn?.classList.remove('border-orange-500', 'bg-orange-100/70', 'ring-2', 'ring-orange-200');
                userBtn?.classList.remove('border-orange-500', 'bg-orange-100/70', 'ring-2', 'ring-orange-200');
                reasonSection?.classList.add('hidden');
                resetReasonSelection();
                reportModal.classList.remove('hidden');
                requestAnimationFrame(() => reportModal.classList.add('open'));
            };

            window.closeReportModal = function () {
                if (!reportModal) return;
                reportModal.classList.remove('open');
                setTimeout(() => reportModal.classList.add('hidden'), 250);
            };

            function handleReasonChange(selectedText) {
                const isOther = selectedText === 'Lainnya';
                if (otherWrapper) {
                    otherWrapper.classList.toggle('hidden', !isOther);
                }
                if (customReasonInput) {
                    customReasonInput.required = isOther;
                    if (!isOther) customReasonInput.value = '';
                }
                if (submitReportBtn) {
                    submitReportBtn.disabled = false;
                }
            }

            window.chooseReportTarget = function (type) {
                if (!reasonsByTarget[type]) return;

                if (targetInput) targetInput.value = type;

                productBtn?.classList.toggle('border-orange-500', type === 'product');
                productBtn?.classList.toggle('bg-orange-100/70', type === 'product');
                productBtn?.classList.toggle('ring-2', type === 'product');
                productBtn?.classList.toggle('ring-orange-200', type === 'product');

                userBtn?.classList.toggle('border-orange-500', type === 'user');
                userBtn?.classList.toggle('bg-orange-100/70', type === 'user');
                userBtn?.classList.toggle('ring-2', type === 'user');
                userBtn?.classList.toggle('ring-orange-200', type === 'user');

                resetReasonSelection();
                reasonSection?.classList.remove('hidden');

                reasonsByTarget[type].forEach((reasonText, idx) => {
                    const label = document.createElement('label');
                    label.className = 'flex items-center gap-2.5 p-3 rounded-2xl border border-orange-100 hover:border-orange-300 hover:bg-orange-50/40 text-sm text-stone-800 cursor-pointer transition-colors';

                    const radio = document.createElement('input');
                    radio.type = 'radio';
                    radio.name = 'reason_option';
                    radio.value = reasonText;
                    radio.required = true;
                    radio.className = 'text-orange-500 focus:ring-orange-500 border-orange-300';
                    radio.addEventListener('change', () => handleReasonChange(reasonText));

                    const span = document.createElement('span');
                    span.className = reasonText === 'Lainnya' ? 'font-semibold text-orange-700' : 'font-medium';
                    span.textContent = reasonText;

                    label.appendChild(radio);
                    label.appendChild(span);
                    reasonOptionsList?.appendChild(label);
                });
            };

            reportModal?.addEventListener('click', function (e) {
                if (e.target === reportModal) window.closeReportModal();
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && reportModal && !reportModal.classList.contains('hidden')) {
                    window.closeReportModal();
                }
            });
        @endif
    });
</script>
@endpush