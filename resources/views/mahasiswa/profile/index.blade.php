@extends('layouts.app')

@section('title', 'Akun Saya - Jualin PCR')

@push('styles')
    <style>
        @keyframes popIn { from { opacity: 0; transform: translateY(12px) scale(.98); } to { opacity: 1; transform: none; } }
        .pop-in { animation: popIn .5s cubic-bezier(.22, 1, .36, 1) both; }
        #profileAvatarModal.is-open #profileAvatarBox { opacity: 1; transform: none; }
        .ring-progress { transition: stroke-dashoffset .9s cubic-bezier(.22, 1, .36, 1); }
    </style>
@endpush

@section('content')
@php
    $bulanIndo = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];

    $formatTanggalWaktu = function ($timestamp) use ($bulanIndo) {
        if (!$timestamp) {
            return '-';
        }

        $dt = \Carbon\Carbon::parse($timestamp)->timezone(config('app.timezone', 'Asia/Jakarta'));
        $namaBulan = $bulanIndo[$dt->month] ?? $dt->format('F');

        return $dt->day . ' ' . $namaBulan . ' ' . $dt->year . ' • ' . $dt->format('H:i');
    };

    $avatarUrl = !empty($user->avatar) ? asset('storage/' . $user->avatar) : null;
    $userInitial = mb_strtoupper(mb_substr(trim((string) ($user->name ?? 'M')), 0, 1));

    // Kelengkapan profil dihitung dari data yang sudah terisi
    $checks = [
        ['label' => 'Nama lengkap', 'done' => !empty($user->name), 'action' => null],
        ['label' => 'Email kampus', 'done' => !empty($user->email), 'action' => null],
        ['label' => 'Nomor WhatsApp', 'done' => !empty($user->no_whatsapp), 'action' => 'wa'],
        ['label' => 'Foto profil', 'done' => !empty($user->avatar), 'action' => 'avatar'],
    ];
    $doneCount = collect($checks)->where('done', true)->count();
    $percent = (int) round($doneCount / count($checks) * 100);
    $circ = 2 * pi() * 34;
@endphp

<div class="max-w-5xl mx-auto space-y-6">

    <!-- Banner -->
    <section class="relative overflow-hidden rounded-[2rem] bg-gradient-to-br from-orange-500 via-orange-500 to-amber-500 text-white px-6 py-7 sm:px-9 sm:py-8">
        <div class="pointer-events-none absolute -right-14 -top-20 w-64 h-64 rounded-full bg-amber-200/40 blur-3xl"></div>
        <div class="relative flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
            <div>
                <h1 class="font-display text-3xl sm:text-4xl font-extrabold tracking-tight">Akun &amp; data diri</h1>
                <p class="text-sm text-orange-50/95 mt-1.5">Lihat dan perbarui informasi profil akun Jualin PCR Anda.</p>
            </div>
            <a href="{{ route('mahasiswa.dashboard') }}"
               class="self-start sm:self-auto inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-white/15 hover:bg-white/25 ring-1 ring-white/30 text-xs font-bold transition-all">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
                Kembali ke katalog
            </a>
        </div>
    </section>

    @if(session('success'))
        <div data-autodismiss class="flex items-start gap-3 p-4 rounded-2xl bg-emerald-50 ring-1 ring-emerald-200 text-sm font-medium text-emerald-800 transition-all duration-500">
            <svg class="w-5 h-5 shrink-0 text-emerald-500 mt-px" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
            <span class="flex-1">{{ session('success') }}</span>
            <button type="button" data-dismiss class="text-emerald-500 hover:text-emerald-700 cursor-pointer" aria-label="Tutup">&times;</button>
        </div>
    @endif

    @if($errors->any())
        <div class="p-4 rounded-2xl bg-red-50 ring-1 ring-red-200 text-sm text-red-700 space-y-1">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="grid lg:grid-cols-3 gap-6 items-start">

        <!-- KOLOM KIRI: kartu profil -->
        <aside class="pop-in bg-white ring-1 ring-orange-100 rounded-3xl shadow-sm overflow-hidden lg:sticky lg:top-28">
            <div class="h-24 bg-gradient-to-br from-orange-400 via-orange-500 to-amber-500"></div>
            <div class="px-6 pb-6 -mt-14 text-center">
                <button
                    type="button"
                    onclick="openProfileAvatarModal()"
                    title="Klik untuk memperbesar atau mengganti foto profil"
                    aria-label="Perbesar atau ganti foto profil"
                    class="group relative w-28 h-28 rounded-full bg-gradient-to-br from-orange-400 via-orange-500 to-amber-600 text-white font-extrabold text-4xl flex items-center justify-center mx-auto shadow-xl ring-4 ring-white overflow-hidden cursor-pointer transition-transform duration-300 hover:scale-105 focus:outline-none focus-visible:ring-orange-500"
                >
                    @if($avatarUrl)
                        <img src="{{ $avatarUrl }}" alt="Foto Profil {{ $user->name }}" class="w-full h-full object-cover">
                    @else
                        <span class="select-none">{{ $userInitial }}</span>
                    @endif
                    <span class="absolute inset-0 bg-orange-950/55 flex flex-col items-center justify-center gap-1 text-white text-[11px] font-bold opacity-0 group-hover:opacity-100 transition-opacity">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        Ganti foto
                    </span>
                </button>

                <h2 class="font-display text-xl font-extrabold text-stone-900 mt-4 truncate">{{ $user->name }}</h2>
                <p class="text-xs text-stone-500 truncate">{{ $user->email }}</p>
                <span class="inline-block mt-2.5 px-3 py-1 rounded-full text-[11px] font-bold bg-gradient-to-r from-orange-100 via-amber-100 to-orange-100 text-orange-700 ring-1 ring-orange-200/80">
                    {{ strtoupper($user->role ?? 'MAHASISWA') }} • Jualin PCR
                </span>

                <!-- Kelengkapan profil -->
                <div class="mt-6 pt-5 border-t border-orange-100 text-left">
                    <div class="flex items-center gap-4">
                        <div class="relative w-20 h-20 shrink-0">
                            <svg class="w-20 h-20 -rotate-90" viewBox="0 0 80 80" aria-hidden="true">
                                <circle cx="40" cy="40" r="34" fill="none" stroke="#ffedd5" stroke-width="8"/>
                                <circle id="ring" class="ring-progress" cx="40" cy="40" r="34" fill="none" stroke="url(#ringGrad)" stroke-width="8" stroke-linecap="round"
                                        stroke-dasharray="{{ $circ }}" stroke-dashoffset="{{ $circ }}" data-target="{{ $circ * (1 - $percent / 100) }}"/>
                                <defs>
                                    <linearGradient id="ringGrad" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#f97316"/><stop offset="1" stop-color="#f59e0b"/></linearGradient>
                                </defs>
                            </svg>
                            <span class="absolute inset-0 flex items-center justify-center font-display text-lg font-extrabold text-orange-600">{{ $percent }}%</span>
                        </div>
                        <div class="min-w-0">
                            <p class="font-display font-bold text-stone-900">Kelengkapan profil</p>
                            <p class="text-xs text-stone-500">{{ $doneCount }} dari {{ count($checks) }} data terisi</p>
                        </div>
                    </div>

                    <ul class="mt-4 space-y-2 text-sm">
                        @foreach($checks as $check)
                            <li class="flex items-center gap-2.5">
                                @if($check['done'])
                                    <span class="w-5 h-5 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3.5" d="M5 13l4 4L19 7"/></svg>
                                    </span>
                                    <span class="text-stone-700">{{ $check['label'] }}</span>
                                @else
                                    <span class="w-5 h-5 rounded-full border-2 border-dashed border-orange-300 shrink-0"></span>
                                    <button type="button"
                                        @if($check['action'] === 'avatar') onclick="openProfileAvatarModal()" @else data-focus-wa @endif
                                        class="text-orange-600 font-semibold hover:underline underline-offset-2 text-left cursor-pointer">
                                        Tambahkan {{ strtolower($check['label']) }}
                                    </button>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </aside>

        <!-- KOLOM KANAN -->
        <div class="lg:col-span-2 space-y-6">

            <!-- Info akun -->
            <section class="pop-in bg-white ring-1 ring-orange-100 rounded-3xl shadow-sm p-5 sm:p-6" style="animation-delay:80ms">
                <h3 class="font-display text-lg font-extrabold text-stone-900 mb-4">Data diri</h3>
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
                    <div class="p-4 rounded-2xl bg-orange-50/50 ring-1 ring-orange-100">
                        <dt class="text-xs font-semibold text-orange-600/90">Nama lengkap</dt>
                        <dd class="font-semibold text-stone-800 mt-1">{{ $user->name }}</dd>
                    </div>

                    <div class="group p-4 rounded-2xl bg-orange-50/50 ring-1 ring-orange-100">
                        <dt class="flex items-center justify-between text-xs font-semibold text-orange-600/90">
                            Email kampus
                            <button type="button" data-copy="{{ $user->email }}" class="copy-btn opacity-60 group-hover:opacity-100 px-2 py-0.5 rounded-full bg-white ring-1 ring-orange-200 text-[10px] font-bold text-orange-600 hover:bg-orange-100 transition-all cursor-pointer">Salin</button>
                        </dt>
                        <dd class="font-semibold text-stone-800 mt-1 break-all">{{ $user->email }}</dd>
                    </div>

                    <div class="group p-4 rounded-2xl bg-orange-50/50 ring-1 ring-orange-100 sm:col-span-2">
                        <dt class="flex items-center justify-between text-xs font-semibold text-orange-600/90">
                            No. WhatsApp
                            @if($user->no_whatsapp)
                                <button type="button" data-copy="{{ $user->no_whatsapp }}" class="copy-btn opacity-60 group-hover:opacity-100 px-2 py-0.5 rounded-full bg-white ring-1 ring-orange-200 text-[10px] font-bold text-orange-600 hover:bg-orange-100 transition-all cursor-pointer">Salin</button>
                            @endif
                        </dt>
                        <dd class="font-semibold text-stone-800 mt-1">{{ $user->no_whatsapp ?: 'Belum diisi' }}</dd>
                    </div>

                    <div class="p-4 rounded-2xl bg-gradient-to-r from-orange-50 to-amber-50/60 ring-1 ring-orange-200/70">
                        <dt class="text-xs font-semibold text-orange-600">Tanggal bergabung</dt>
                        <dd class="font-semibold text-stone-800 mt-1">{{ $formatTanggalWaktu($user->created_at) }}</dd>
                    </div>

                    <div class="p-4 rounded-2xl bg-gradient-to-r from-orange-50 to-amber-50/60 ring-1 ring-orange-200/70">
                        <dt class="text-xs font-semibold text-orange-600">Terakhir update</dt>
                        <dd class="font-semibold text-stone-800 mt-1">{{ $formatTanggalWaktu($user->updated_at) }}</dd>
                    </div>
                </dl>
            </section>

            <!-- Form edit -->
            <form id="profile-form" action="{{ route('mahasiswa.profile.update') }}" method="POST" class="pop-in bg-white ring-1 ring-orange-100 rounded-3xl shadow-sm p-5 sm:p-6 space-y-5" style="animation-delay:140ms">
                @csrf
                @method('PUT')

                <div class="flex items-center justify-between gap-3 pb-3 border-b border-orange-100">
                    <h3 class="font-display text-lg font-extrabold text-stone-900">Edit data diri</h3>
                    <span id="dirty-badge" class="hidden items-center gap-1.5 px-3 py-1 rounded-full bg-amber-50 ring-1 ring-amber-200 text-[11px] font-bold text-amber-700">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                        Belum disimpan
                    </span>
                </div>

                <div>
                    <label for="name" class="block text-sm font-semibold text-stone-700 mb-1.5">Nama lengkap</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" data-original="{{ $user->name }}" required
                        class="w-full px-4 py-3 text-sm text-stone-800 bg-orange-50/50 border border-orange-200 rounded-2xl focus:bg-white focus:outline-none focus:ring-4 focus:ring-orange-200 focus:border-orange-500 transition-all">
                </div>

                <div>
                    <label for="email" class="block text-sm font-semibold text-stone-700 mb-1.5">Email kampus</label>
                    <div class="relative">
                        <input type="email" id="email" value="{{ $user->email }}" disabled
                            class="w-full pl-4 pr-11 py-3 text-sm border border-stone-200 bg-stone-100 text-stone-500 rounded-2xl cursor-not-allowed">
                        <svg class="w-4 h-4 absolute right-4 top-1/2 -translate-y-1/2 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    </div>
                    <p class="text-xs text-stone-400 mt-1.5">Email institusi dikunci untuk keamanan identitas akun.</p>
                </div>

                <div>
                    <label for="no_whatsapp" class="block text-sm font-semibold text-stone-700 mb-1.5">No. WhatsApp</label>
                    <input type="text" id="no_whatsapp" name="no_whatsapp" value="{{ old('no_whatsapp', $user->no_whatsapp) }}" data-original="{{ $user->no_whatsapp }}" inputmode="tel" placeholder="Contoh: 081234567890"
                        class="w-full px-4 py-3 text-sm text-stone-800 bg-orange-50/50 border border-orange-200 rounded-2xl placeholder:text-stone-400 focus:bg-white focus:outline-none focus:ring-4 focus:ring-orange-200 focus:border-orange-500 transition-all">
                </div>

                <div class="pt-1 flex items-center justify-end gap-3">
                    <button type="button" id="reset-form" class="hidden px-5 py-2.5 rounded-full ring-1 ring-orange-200 text-orange-600 hover:bg-orange-50 text-sm font-bold transition-colors cursor-pointer">Batalkan</button>
                    <button type="submit" id="save-profile"
                        class="px-6 py-2.5 rounded-full bg-gradient-to-r from-orange-500 to-amber-500 hover:from-orange-600 hover:to-amber-600 text-white text-sm font-bold shadow-lg shadow-orange-300/50 hover:-translate-y-0.5 disabled:opacity-40 disabled:pointer-events-none transition-all cursor-pointer">
                        Simpan perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal foto profil -->
<div
    id="profileAvatarModal"
    class="hidden fixed inset-0 z-[60] flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-sm"
    role="dialog" aria-modal="true" aria-labelledby="avatarModalTitle"
>
    <div id="profileAvatarBox" class="bg-white rounded-[2rem] max-w-md w-full shadow-2xl overflow-hidden opacity-0 translate-y-4 transition-all duration-300">
        <div class="px-6 py-4 bg-gradient-to-br from-orange-500 via-orange-500 to-amber-500 text-white flex items-center justify-between">
            <div>
                <h3 id="avatarModalTitle" class="font-display text-lg font-extrabold">Foto profil</h3>
                <p class="text-xs text-orange-50/95">{{ $user->name }}</p>
            </div>
            <button type="button" onclick="closeProfileAvatarModal()" aria-label="Tutup modal foto profil"
                class="w-9 h-9 rounded-full bg-white/15 hover:bg-white/25 flex items-center justify-center transition-colors cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>
        </div>

        <div class="p-6 flex flex-col items-center space-y-5">
            <div class="w-52 h-52 rounded-full overflow-hidden ring-4 ring-orange-100 shadow-lg bg-gradient-to-br from-orange-400 via-orange-500 to-amber-600 flex items-center justify-center">
                @if($avatarUrl)
                    <img id="profileAvatarModalImg" src="{{ $avatarUrl }}" alt="Foto Profil {{ $user->name }}" class="w-full h-full object-cover">
                @else
                    <img id="profileAvatarModalImg" src="" alt="Preview Foto Profil" class="w-full h-full object-cover hidden">
                    <span id="profileAvatarModalInitial" class="text-white text-7xl font-extrabold select-none">{{ $userInitial }}</span>
                @endif
            </div>

            <form id="avatarUploadForm" action="{{ route('mahasiswa.profile.avatar.update') }}" method="POST" enctype="multipart/form-data" class="w-full space-y-3">
                @csrf
                <input type="file" id="profileAvatarFileInput" name="avatar" accept="image/jpeg,image/png,image/jpg,image/webp" required class="hidden">

                <div id="avatarDropzone" class="rounded-2xl border-2 border-dashed border-orange-300 bg-orange-50/50 hover:bg-orange-100/60 px-4 py-4 text-center transition-colors">
                    <p class="text-sm font-semibold text-stone-700">Seret foto ke sini atau</p>
                    <button type="button" id="triggerPickAvatarBtn"
                        class="mt-2 px-5 py-2 rounded-full bg-white ring-1 ring-orange-300 hover:bg-orange-100 text-orange-700 text-xs font-bold transition-colors cursor-pointer">
                        Pilih foto
                    </button>
                    <p class="text-[11px] text-stone-400 mt-2">JPG, PNG, atau WEBP</p>
                </div>

                <p id="profileAvatarFileName" class="text-center text-xs text-stone-500 truncate"></p>

                <button type="submit" id="submitAvatarBtn"
                    class="hidden w-full px-4 py-3 rounded-full bg-gradient-to-r from-orange-500 to-amber-500 hover:from-orange-600 hover:to-amber-600 text-white text-sm font-bold shadow-lg shadow-orange-300/50 transition-all cursor-pointer">
                    Simpan foto
                </button>
            </form>

            @if($avatarUrl)
                <form id="deleteAvatarForm" action="{{ route('mahasiswa.profile.avatar.destroy') }}" method="POST" class="w-full">
                    @csrf
                    @method('DELETE')
                    <button type="submit" id="deleteAvatarBtn"
                        class="w-full px-4 py-2.5 rounded-full bg-red-50 hover:bg-red-100 text-red-600 ring-1 ring-red-200 text-xs font-bold transition-colors cursor-pointer">
                        Hapus foto profil
                    </button>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const profileAvatarModal = document.getElementById('profileAvatarModal');
    const profileAvatarFileInput = document.getElementById('profileAvatarFileInput');
    const triggerPickAvatarBtn = document.getElementById('triggerPickAvatarBtn');
    const submitAvatarBtn = document.getElementById('submitAvatarBtn');
    const profileAvatarModalImg = document.getElementById('profileAvatarModalImg');
    const profileAvatarModalInitial = document.getElementById('profileAvatarModalInitial');
    const profileAvatarFileName = document.getElementById('profileAvatarFileName');
    const avatarDropzone = document.getElementById('avatarDropzone');

    function openProfileAvatarModal() {
        if (!profileAvatarModal) return;
        profileAvatarModal.classList.remove('hidden');
        requestAnimationFrame(() => profileAvatarModal.classList.add('is-open'));
    }

    function closeProfileAvatarModal() {
        if (!profileAvatarModal) return;
        profileAvatarModal.classList.remove('is-open');
        setTimeout(() => profileAvatarModal.classList.add('hidden'), 250);
    }

    function previewAvatarFile(file) {
        if (!file) return;
        if (profileAvatarFileName) {
            const kb = file.size / 1024;
            const size = kb > 1024 ? (kb / 1024).toFixed(1) + ' MB' : Math.round(kb) + ' KB';
            profileAvatarFileName.textContent = `Dipilih: ${file.name} (${size})`;
        }

        const reader = new FileReader();
        reader.onload = function (e) {
            if (profileAvatarModalImg) {
                profileAvatarModalImg.src = e.target.result;
                profileAvatarModalImg.classList.remove('hidden');
            }
            if (profileAvatarModalInitial) profileAvatarModalInitial.classList.add('hidden');
            if (submitAvatarBtn) submitAvatarBtn.classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    }

    triggerPickAvatarBtn?.addEventListener('click', () => profileAvatarFileInput?.click());

    profileAvatarFileInput?.addEventListener('change', function () {
        previewAvatarFile(this.files && this.files[0]);
    });

    // Seret dan lepas foto
    ['dragenter', 'dragover'].forEach(ev => avatarDropzone?.addEventListener(ev, function (e) {
        e.preventDefault();
        avatarDropzone.classList.add('bg-orange-100', 'border-orange-500');
    }));
    ['dragleave', 'drop'].forEach(ev => avatarDropzone?.addEventListener(ev, function (e) {
        e.preventDefault();
        avatarDropzone.classList.remove('bg-orange-100', 'border-orange-500');
    }));
    avatarDropzone?.addEventListener('drop', function (e) {
        const file = e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files[0];
        if (!file || !/^image\//.test(file.type)) return;
        const dt = new DataTransfer();
        dt.items.add(file);
        profileAvatarFileInput.files = dt.files;
        previewAvatarFile(file);
    });

    profileAvatarModal?.addEventListener('click', function (e) {
        if (e.target === profileAvatarModal) closeProfileAvatarModal();
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && profileAvatarModal && !profileAvatarModal.classList.contains('hidden')) {
            closeProfileAvatarModal();
        }
    });

    document.addEventListener('DOMContentLoaded', function () {
        // Cincin kelengkapan terisi dengan animasi
        const ring = document.getElementById('ring');
        if (ring) requestAnimationFrame(() => setTimeout(() => { ring.style.strokeDashoffset = ring.dataset.target; }, 150));

        // Pesan sukses menghilang sendiri
        document.querySelectorAll('[data-autodismiss]').forEach(function (el) {
            const close = () => { el.style.opacity = '0'; el.style.transform = 'translateY(-6px)'; setTimeout(() => el.remove(), 500); };
            el.querySelector('[data-dismiss]')?.addEventListener('click', close);
            setTimeout(close, 5000);
        });

        // Tombol salin
        document.querySelectorAll('.copy-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const text = btn.dataset.copy;
                const done = function () {
                    const old = btn.textContent;
                    btn.textContent = 'Tersalin';
                    setTimeout(() => { btn.textContent = old; }, 1500);
                };
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(text).then(done);
                } else {
                    const ta = document.createElement('textarea');
                    ta.value = text; document.body.appendChild(ta); ta.select();
                    document.execCommand('copy'); document.body.removeChild(ta); done();
                }
            });
        });

        // Form edit: tombol simpan aktif hanya jika ada perubahan
        const form = document.getElementById('profile-form');
        const saveBtn = document.getElementById('save-profile');
        const resetBtn = document.getElementById('reset-form');
        const badge = document.getElementById('dirty-badge');
        const fields = form ? Array.from(form.querySelectorAll('input[name="name"], input[name="no_whatsapp"]')) : [];
        const initial = fields.map(f => f.dataset.original ?? f.defaultValue);

        function checkDirty() {
            const dirty = fields.some((f, i) => f.value !== initial[i]);
            saveBtn.disabled = !dirty;
            badge.classList.toggle('hidden', !dirty);
            badge.classList.toggle('inline-flex', dirty);
            resetBtn.classList.toggle('hidden', !dirty);
        }
        if (form && saveBtn) {
            fields.forEach(f => f.addEventListener('input', checkDirty));
            resetBtn.addEventListener('click', function () { fields.forEach((f, i) => { f.value = initial[i]; }); checkDirty(); });
            form.addEventListener('submit', function () { saveBtn.disabled = true; saveBtn.textContent = 'Menyimpan...'; });
            checkDirty();
        }

        // "Tambahkan nomor WhatsApp" membawa ke kolomnya
        document.querySelectorAll('[data-focus-wa]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const wa = document.getElementById('no_whatsapp');
                if (!wa) return;
                wa.scrollIntoView({ behavior: 'smooth', block: 'center' });
                setTimeout(() => wa.focus(), 350);
            });
        });

        document.getElementById('deleteAvatarForm')?.addEventListener('submit', function () {
            const delBtn = document.getElementById('deleteAvatarBtn');
            if (delBtn) {
                delBtn.disabled = true;
                delBtn.textContent = 'Menghapus...';
            }
        });
    });
</script>
@endpush