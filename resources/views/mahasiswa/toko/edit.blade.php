@extends('layouts.app')

@section('title', 'Edit Barang - Jualin PCR')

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
    $fieldCls = 'w-full px-4 py-3 text-sm text-stone-800 bg-orange-50/50 border border-orange-200 rounded-2xl placeholder:text-stone-400 focus:bg-white focus:outline-none focus:ring-4 focus:ring-orange-200 focus:border-orange-500 transition-all';
    $sectionCls = 'bg-white ring-1 ring-orange-100 rounded-3xl shadow-sm p-5 sm:p-6 space-y-5';
@endphp

<div class="max-w-6xl mx-auto space-y-6">

    <section class="relative overflow-hidden rounded-[2rem] bg-gradient-to-br from-orange-500 via-orange-500 to-amber-500 text-white px-6 py-7 sm:px-9 sm:py-8">
        <div class="pointer-events-none absolute -right-14 -top-20 w-64 h-64 rounded-full bg-amber-200/40 blur-3xl"></div>
        <div class="relative flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
            <div class="min-w-0">
                <h1 class="font-display text-3xl sm:text-4xl font-extrabold tracking-tight">Edit barang dagangan</h1>
                <p class="text-sm text-orange-50/95 mt-1.5 truncate">{{ $product->nama_barang }}</p>
            </div>
            <a href="{{ route('mahasiswa.toko.index') }}" class="self-start sm:self-auto inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-white/15 hover:bg-white/25 ring-1 ring-white/30 text-xs font-bold transition-all">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
                Kembali ke toko
            </a>
        </div>
    </section>

    @if($product->status === 'rejected')
        <div class="p-4 rounded-2xl bg-red-50 ring-1 ring-red-200 text-sm text-red-800 space-y-1">
            <p class="font-bold">Barang ini ditolak oleh Super Admin dan tidak tampil di katalog.</p>
            @if($product->rejection_reason)
                <p>Alasan: {{ $product->rejection_reason }}</p>
            @endif
        </div>
    @elseif($product->status === 'pending')
        <div class="p-4 rounded-2xl bg-amber-50 ring-1 ring-amber-200 text-sm text-amber-800">
            Menunggu konfirmasi Super Admin. Barang belum tampil di katalog.
        </div>
    @endif

    @if ($errors->any())
        <div class="p-4 bg-red-50 ring-1 ring-red-200 text-red-700 rounded-2xl text-sm">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form id="product-form" action="{{ $formAction }}" method="POST" enctype="multipart/form-data" class="grid lg:grid-cols-3 gap-6 items-start">
        @csrf
        @method('PUT')

        <div class="lg:col-span-2 space-y-6">

            <!-- 1. Info barang -->
            <section class="{{ $sectionCls }}">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-full bg-gradient-to-br from-orange-500 to-amber-500 text-white text-sm font-extrabold flex items-center justify-center">1</span>
                    <h2 class="font-display text-lg font-extrabold text-stone-900">Info barang</h2>
                </div>

                <div>
                    <label for="nama_barang" class="block text-sm font-semibold text-stone-700 mb-1.5">Nama barang</label>
                    <input type="text" id="nama_barang" name="nama_barang" value="{{ old('nama_barang', $product->nama_barang ?? '') }}" required maxlength="120"
                        class="{{ $fieldCls }}" placeholder="Contoh: Mouse Logitech G102 Bekas">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="category_id" class="block text-sm font-semibold text-stone-700 mb-1.5">Kategori</label>
                        <select id="category_id" name="category_id" required class="{{ $fieldCls }} cursor-pointer">
                            <option value="">Pilih kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ (string) old('category_id', $product->category_id ?? '') === (string) $category->id ? 'selected' : '' }}>
                                    {{ $category->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="harga" class="block text-sm font-semibold text-stone-700 mb-1.5">Harga (Rp)</label>
                        <input type="number" id="harga" name="harga" value="{{ old('harga', $product->harga ?? '') }}" required min="0" step="1" inputmode="numeric"
                            class="{{ $fieldCls }}" placeholder="Contoh: 150000">
                        <p id="harga-hint" class="text-xs text-stone-400 mt-1.5 min-h-[1rem]"></p>
                    </div>
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="deskripsi" class="block text-sm font-semibold text-stone-700">Deskripsi &amp; kondisi barang</label>
                        <span id="deskripsi-count" class="text-xs text-stone-400 tabular-nums">0 karakter</span>
                    </div>
                    <textarea id="deskripsi" name="deskripsi" rows="5" required class="{{ $fieldCls }} resize-y"
                        placeholder="Jelaskan kondisi fisik, kelengkapan, dan minus barang...">{{ old('deskripsi', $product->deskripsi ?? '') }}</textarea>
                    <div class="flex flex-wrap gap-2 mt-2.5">
                        <span class="text-xs text-stone-500 self-center">Tambahkan:</span>
                        @foreach(['Kondisi: ', 'Kelengkapan: ', 'Minus: ', 'Alasan dijual: ', 'Lama pemakaian: '] as $starter)
                            <button type="button" data-starter="{{ $starter }}" class="starter px-3 py-1 rounded-full bg-orange-50 hover:bg-orange-100 text-orange-700 text-xs font-semibold transition-colors cursor-pointer">{{ trim($starter, ': ') }}</button>
                        @endforeach
                    </div>
                </div>
            </section>

            <!-- 2. Foto & video -->
            <section class="{{ $sectionCls }}">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-full bg-gradient-to-br from-orange-500 to-amber-500 text-white text-sm font-extrabold flex items-center justify-center">2</span>
                    <h2 class="font-display text-lg font-extrabold text-stone-900">Foto &amp; video</h2>
                </div>

                @if($existingPhotos->isNotEmpty())
                    <div>
                        <p class="text-sm font-semibold text-stone-700 mb-2">Foto saat ini</p>
                        <div class="flex flex-wrap gap-2.5">
                            @foreach($existingPhotos as $photoUrl)
                                <img src="{{ $photoUrl }}" alt="Foto Barang" class="w-20 h-20 object-cover rounded-2xl ring-1 ring-orange-100 shadow-sm">
                            @endforeach
                        </div>
                    </div>
                @endif

                <div>
                    <label for="fotosInput" class="block text-sm font-semibold text-stone-700 mb-1.5">
                        Foto barang
                        <span class="text-xs font-normal text-stone-500">(Opsional &middot; maksimal 3 foto, maks 2MB per foto)</span>
                    </label>

                    <div id="fotosDropzone" role="button" tabindex="0" aria-label="Unggah foto barang baru"
                        class="rounded-3xl border-2 border-dashed border-orange-300 bg-orange-50/50 hover:bg-orange-100/50 px-5 py-6 text-center transition-colors cursor-pointer">
                        <div class="w-12 h-12 mx-auto rounded-2xl bg-white text-orange-500 ring-1 ring-orange-200 flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                        <p class="text-sm font-semibold text-stone-700 mt-3">Seret foto ke sini atau klik untuk memilih</p>
                        <p class="text-xs text-stone-400 mt-1">JPG, PNG, atau WEBP</p>
                    </div>
                    <input type="file" id="fotosInput" name="fotos[]" accept="image/jpeg,image/png,image/jpg,image/webp" multiple class="sr-only">

                    <p id="fotosError" class="hidden mt-2 text-xs font-semibold text-red-600"></p>
                    <div id="fotosPreview" class="mt-3 flex flex-wrap gap-3"></div>
                </div>

                <div>
                    <label for="video_review" class="block text-sm font-semibold text-stone-700 mb-1.5">
                        Video review baru
                        <span class="text-xs font-normal text-stone-500">(Opsional, maks 10MB)</span>
                    </label>
                    <input type="file" id="video_review" name="video_review" accept="video/mp4,video/quicktime,video/x-matroska"
                        class="w-full text-sm text-stone-500 file:mr-4 file:py-2.5 file:px-5 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-orange-50 file:text-orange-600 hover:file:bg-orange-100 transition-all cursor-pointer">
                    <p id="videoInfo" class="mt-1.5 text-xs text-stone-500"></p>
                </div>
            </section>

            <!-- 3. Serah terima aman -->
            <section class="{{ $sectionCls }}">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-full bg-gradient-to-br from-orange-500 to-amber-500 text-white text-sm font-extrabold flex items-center justify-center">3</span>
                    <h2 class="font-display text-lg font-extrabold text-stone-900">Serah terima yang aman</h2>
                </div>

                @if($usedKostBefore)
                    <div class="p-3.5 rounded-2xl bg-amber-50 ring-1 ring-amber-200 text-sm text-amber-800">
                        Barang ini sebelumnya memakai metode "{{ $product->metode_serah_terima }}". Demi keamanan, kini hanya tersedia COD di area kampus. Simpan perubahan untuk memperbarui.
                    </div>
                @endif

                <input type="hidden" name="metode_serah_terima" value="COD di Kampus">
                <div class="flex items-start gap-4 p-4 rounded-2xl bg-gradient-to-r from-emerald-50 to-teal-50/60 ring-1 ring-emerald-200">
                    <span class="w-11 h-11 shrink-0 rounded-2xl bg-white text-emerald-600 ring-1 ring-emerald-200 flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </span>
                    <div>
                        <p class="font-display font-bold text-emerald-900">COD di area kampus</p>
                        <p class="text-sm text-emerald-800/90 mt-0.5 leading-relaxed">Bertemu di titik umum yang ramai, lalu cek barang bersama sebelum membayar. Serah terima di kost atau rumah tidak tersedia demi keamanan penjual dan pembeli.</p>
                    </div>
                </div>

                <div>
                    <label for="titik_lokasi" class="block text-sm font-semibold text-stone-700 mb-1.5">Titik lokasi pertemuan</label>
                    <div class="flex flex-wrap gap-2 mb-2.5" id="spot-chips">
                        @foreach($safeSpots as $spot)
                            <button type="button" data-spot="{{ $spot }}" class="spot px-3.5 py-1.5 rounded-full bg-orange-50 hover:bg-gradient-to-r hover:from-orange-500 hover:to-amber-500 text-orange-700 hover:text-white text-xs font-semibold transition-all cursor-pointer">{{ $spot }}</button>
                        @endforeach
                    </div>
                    <input type="text" id="titik_lokasi" name="titik_lokasi" value="{{ old('titik_lokasi', $product->titik_lokasi ?? '') }}" required maxlength="120"
                        class="{{ $fieldCls }}" placeholder="Contoh: Gedung Utama / Kantin PCR">
                    <p id="lokasi-hint" class="text-xs mt-1.5 text-stone-400 min-h-[1rem]">Pilih titik umum di kampus, atau ketik sendiri.</p>
                </div>

                <div class="rounded-2xl bg-orange-50/60 ring-1 ring-orange-100 p-4">
                    <p class="text-sm font-bold text-orange-700 mb-2.5">Tips bertransaksi aman</p>
                    <ul class="space-y-2 text-sm text-stone-600">
                        @foreach([
                            'Bertemu siang hari di area ramai, sebaiknya ditemani teman.',
                            'Coba barang sampai berfungsi sebelum membayar.',
                            'Jangan transfer di muka sebelum bertemu dan memeriksa barang.',
                            'Simpan percakapan di chat Jualin sebagai bukti kesepakatan.',
                        ] as $tip)
                            <li class="flex items-start gap-2.5">
                                <svg class="w-4 h-4 mt-0.5 shrink-0 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                {{ $tip }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            </section>

            <!-- Status barang (hanya saat edit) -->
            <section class="{{ $sectionCls }}">
                <h2 class="font-display text-lg font-extrabold text-stone-900">Status ketersediaan barang</h2>
                @php $currentStatus = $product->status === 'terjual' ? 'terjual' : 'tersedia'; @endphp
                <div class="grid grid-cols-2 gap-3" role="radiogroup" aria-label="Status barang">
                    @foreach(['tersedia' => ['Tersedia', 'Masih dijual'], 'terjual' => ['Terjual', 'Sudah laku']] as $val => [$label, $sub])
                        <label class="status-opt relative cursor-pointer">
                            <input type="radio" name="status" value="{{ $val }}" {{ old('status', $currentStatus) === $val ? 'checked' : '' }} required class="peer sr-only">
                            <span class="block p-4 rounded-2xl ring-1 ring-orange-200 bg-orange-50/40 peer-checked:ring-2 peer-checked:ring-orange-500 peer-checked:bg-gradient-to-br peer-checked:from-orange-50 peer-checked:to-amber-50 peer-focus-visible:ring-4 peer-focus-visible:ring-orange-200 transition-all">
                                <span class="block font-display font-bold text-stone-900">{{ $label }}</span>
                                <span class="block text-xs text-stone-500 mt-0.5">{{ $sub }}</span>
                            </span>
                        </label>
                    @endforeach
                </div>
            </section>

            <div class="flex flex-col-reverse sm:flex-row sm:justify-end items-stretch sm:items-center gap-3">
                <a href="{{ route('mahasiswa.toko.index') }}" class="text-center px-6 py-3 rounded-full ring-1 ring-orange-200 text-orange-600 hover:bg-orange-50 text-sm font-bold transition-colors">Batal</a>
                <button type="submit" id="submit-product"
                    class="px-8 py-3 rounded-full bg-gradient-to-r from-orange-500 to-amber-500 hover:from-orange-600 hover:to-amber-600 text-white text-sm font-bold shadow-lg shadow-orange-300/50 hover:-translate-y-0.5 transition-all cursor-pointer">
                    Simpan perubahan
                </button>
            </div>
        </div>

        <!-- Pratinjau langsung -->
        <aside class="lg:sticky lg:top-28 space-y-3">
            <p class="text-sm font-bold text-stone-700 px-1">Pratinjau di katalog</p>
            <div class="bg-white rounded-3xl ring-1 ring-orange-100 overflow-hidden shadow-lg shadow-orange-200/40">
                <div class="relative aspect-square bg-orange-50/50 overflow-hidden">
                    <img id="pv-img" src="{{ $existingPhotos->first() ?? '' }}" alt="" class="w-full h-full object-cover {{ $existingPhotos->isEmpty() ? 'hidden' : '' }}">
                    <div id="pv-empty" class="absolute inset-0 flex flex-col items-center justify-center gap-1 text-orange-300 {{ $existingPhotos->isEmpty() ? '' : 'hidden' }}">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <span class="text-xs">Foto akan tampil di sini</span>
                    </div>
                    <span id="pv-cat" class="absolute top-3 left-3 px-2.5 py-1 text-[10px] font-bold bg-white/90 backdrop-blur text-orange-600 rounded-full shadow-sm max-w-[80%] truncate">Kategori</span>
                </div>
                <div class="p-4 space-y-2">
                    <p id="pv-name" class="text-sm font-semibold text-stone-800 leading-snug line-clamp-2">Nama barang</p>
                    <p id="pv-price" class="font-display text-lg font-extrabold text-orange-600">Rp 0</p>
                    <div class="flex items-center gap-1.5 text-xs text-stone-500 pt-2 border-t border-orange-100">
                        <svg class="w-3.5 h-3.5 text-amber-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span id="pv-loc" class="truncate">Titik lokasi</span>
                    </div>
                </div>
            </div>
            <p class="text-xs text-stone-400 px-1">Tampilan ini diperbarui otomatis saat Anda mengisi form.</p>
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
        function pv() {
            $('pv-name').textContent = nameEl.value.trim() || 'Nama barang';
            $('pv-price').textContent = rupiah(priceEl.value);
            $('pv-loc').textContent = locEl.value.trim() || 'Titik lokasi';
            const opt = catEl.options[catEl.selectedIndex];
            $('pv-cat').textContent = opt && opt.value ? opt.text.trim() : 'Kategori';
            $('harga-hint').textContent = Number(priceEl.value) > 0 ? rupiah(priceEl.value) : '';
        }
        [nameEl, priceEl, locEl, catEl].forEach(el => el.addEventListener('input', pv));
        catEl.addEventListener('change', pv);
        pv();

        const desc = $('deskripsi');
        const countDesc = () => { $('deskripsi-count').textContent = desc.value.length + ' karakter'; };
        desc.addEventListener('input', countDesc);
        countDesc();
        document.querySelectorAll('.starter').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const add = btn.dataset.starter;
                desc.value = desc.value.replace(/\s+$/, '') + (desc.value.trim() ? '\n' : '') + add;
                desc.focus();
                desc.setSelectionRange(desc.value.length, desc.value.length);
                countDesc();
            });
        });

        const hint = $('lokasi-hint');
        const unsafe = /\b(kost|kos|kosan|rumah|asrama|kontrakan|kamar)\b/i;
        function checkLokasi() {
            const v = locEl.value.trim();
            if (v && unsafe.test(v)) {
                locEl.setCustomValidity('Pilih titik umum di kampus, bukan kost atau rumah.');
                hint.textContent = 'Hindari kost atau rumah. Pilih titik umum yang ramai di kampus.';
                hint.className = 'text-xs mt-1.5 text-red-500 min-h-[1rem]';
            } else {
                locEl.setCustomValidity('');
                hint.textContent = 'Pilih titik umum di kampus, atau ketik sendiri.';
                hint.className = 'text-xs mt-1.5 text-stone-400 min-h-[1rem]';
            }
        }
        locEl.addEventListener('input', checkLokasi);
        checkLokasi();
        document.querySelectorAll('.spot').forEach(function (btn) {
            btn.addEventListener('click', function () {
                locEl.value = btn.dataset.spot;
                checkLokasi();
                pv();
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
                    $('pv-img').src = '';
                    $('pv-img').classList.add('hidden');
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
                    }
                };
                reader.readAsDataURL(file);

                const rm = document.createElement('button');
                rm.type = 'button';
                rm.setAttribute('aria-label', 'Hapus foto');
                rm.className = 'absolute -top-2 -right-2 w-6 h-6 rounded-full bg-red-500 text-white text-sm leading-none flex items-center justify-center shadow-md hover:bg-red-600 cursor-pointer';
                rm.innerHTML = '&times;';
                rm.addEventListener('click', function () {
                    files.splice(i, 1);
                    syncInput();
                    renderThumbs();
                });

                wrap.appendChild(img);
                wrap.appendChild(rm);

                if (i === 0) {
                    const tag = document.createElement('span');
                    tag.className = 'absolute bottom-1.5 left-1.5 px-2 py-0.5 rounded-full bg-orange-500 text-white text-[10px] font-bold';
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
                showErr('Maksimal hanya boleh melampirkan 3 foto. Hapus salah satu atau pilih ulang.');
                syncInput();
                return;
            }
            const tooBig = incoming.filter(f => f.size > MAX_PHOTO);
            if (tooBig.length) {
                showErr(tooBig.map(f => f.name).join(', ') + ' melebihi 2MB dan dilewati.');
            }
            files = files.concat(incoming.filter(f => f.size <= MAX_PHOTO));
            syncInput();
            renderThumbs();
        }

        input.addEventListener('change', () => addFiles(input.files));
        zone.addEventListener('click', () => input.click());
        zone.addEventListener('keydown', e => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                input.click();
            }
        });
        ['dragenter', 'dragover'].forEach(ev => zone.addEventListener(ev, e => {
            e.preventDefault();
            zone.classList.add('bg-orange-100', 'border-orange-500');
        }));
        ['dragleave', 'drop'].forEach(ev => zone.addEventListener(ev, e => {
            e.preventDefault();
            zone.classList.remove('bg-orange-100', 'border-orange-500');
        }));
        zone.addEventListener('drop', e => addFiles(e.dataTransfer.files));

        const video = $('video_review'), vInfo = $('videoInfo');
        video.addEventListener('change', function () {
            const f = this.files && this.files[0];
            if (!f) {
                vInfo.textContent = '';
                return;
            }
            if (f.size > MAX_VIDEO) {
                vInfo.textContent = f.name + ' berukuran ' + fmtSize(f.size) + ' dan melebihi 10MB.';
                vInfo.className = 'mt-1.5 text-xs font-semibold text-red-600';
                this.value = '';
            } else {
                vInfo.textContent = 'Dipilih: ' + f.name + ' (' + fmtSize(f.size) + ')';
                vInfo.className = 'mt-1.5 text-xs text-stone-500';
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