@extends('layouts.app')

@section('title', 'Akun Saya - Jualin PCR')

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
@endphp

<div class="max-w-3xl mx-auto space-y-6">
    <!-- Header Halaman -->
    <div class="bg-white rounded-2xl border border-orange-100 shadow-sm px-6 py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-xl sm:text-2xl font-extrabold bg-gradient-to-r from-orange-500 via-amber-500 to-orange-600 bg-clip-text text-transparent">
                Akun &amp; Data Diri
            </h1>
            <p class="text-xs sm:text-sm text-gray-500 mt-0.5">
                Lihat dan perbarui informasi profil akun Jualin PCR Anda
            </p>
        </div>
        <a
            href="{{ route('mahasiswa.dashboard') }}"
            class="inline-flex items-center justify-center px-4 py-2 rounded-xl border border-orange-200 bg-gradient-to-r from-orange-50 via-amber-50/70 to-orange-50 hover:from-orange-100 hover:to-amber-100/80 text-orange-600 text-xs font-bold transition-all self-start sm:self-auto"
        >
            Kembali ke Katalog
        </a>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-sm font-medium text-emerald-800 shadow-2xs">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="p-4 rounded-2xl bg-red-50 border border-red-200 text-sm text-red-700 space-y-1 shadow-2xs">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <!-- Ringkasan Profil (Mode Lihat Data Diri) -->
    <div class="bg-white rounded-2xl border border-orange-100 shadow-sm overflow-hidden">
        <div class="px-6 py-5 bg-gradient-to-r from-orange-50/90 via-amber-50/60 to-orange-100/50 border-b border-orange-100 flex items-center gap-4">
            <button
                type="button"
                onclick="openProfileAvatarModal()"
                title="Klik untuk memperbesar atau mengganti foto profil"
                aria-label="Perbesar atau ganti foto profil"
                class="group relative w-16 h-16 rounded-full bg-gradient-to-br from-orange-400 via-orange-500 to-amber-600 text-white font-bold text-xl flex items-center justify-center shrink-0 shadow-md ring-2 ring-orange-200/80 overflow-hidden cursor-pointer transition-transform hover:scale-105 focus:outline-none focus:ring-2 focus:ring-orange-500"
            >
                @if($avatarUrl)
                    <img
                        src="{{ $avatarUrl }}"
                        alt="Foto Profil {{ $user->name }}"
                        class="w-full h-full object-cover"
                    >
                @else
                    <span class="select-none">{{ $userInitial }}</span>
                @endif

                <span class="absolute inset-x-0 bottom-0 bg-slate-900/65 text-white text-[9px] font-semibold py-0.5 opacity-0 group-hover:opacity-100 transition-opacity">
                    Ganti
                </span>
            </button>

            <div class="min-w-0">
                <h2 class="text-base font-bold text-gray-900 truncate">{{ $user->name }}</h2>
                <p class="text-xs text-gray-500 truncate">{{ $user->email }}</p>
                <div class="flex flex-wrap items-center gap-2 mt-1.5">
                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-gradient-to-r from-orange-100 via-amber-100 to-orange-100 text-orange-700 border border-orange-200/80">
                        {{ strtoupper($user->role ?? 'MAHASISWA') }} • Jualin PCR
                    </span>
                    <button
                        type="button"
                        onclick="openProfileAvatarModal()"
                        class="text-[11px] font-semibold text-orange-600 hover:text-orange-700 underline underline-offset-2 cursor-pointer"
                    >
                        Lihat / Ganti Foto
                    </button>
                </div>
            </div>
        </div>

        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 p-6 text-sm">
            <div class="p-3.5 rounded-xl bg-orange-50/35 border border-orange-100">
                <dt class="text-[11px] font-semibold uppercase tracking-wider text-orange-600/80">Nama Lengkap</dt>
                <dd class="font-semibold text-gray-800 mt-1">{{ $user->name }}</dd>
            </div>

            <div class="p-3.5 rounded-xl bg-orange-50/35 border border-orange-100">
                <dt class="text-[11px] font-semibold uppercase tracking-wider text-orange-600/80">Email Kampus</dt>
                <dd class="font-semibold text-gray-800 mt-1 break-all">{{ $user->email }}</dd>
            </div>

            <div class="p-3.5 rounded-xl bg-orange-50/35 border border-orange-100 sm:col-span-2">
                <dt class="text-[11px] font-semibold uppercase tracking-wider text-orange-600/80">No. WhatsApp</dt>
                <dd class="font-semibold text-gray-800 mt-1">{{ $user->no_whatsapp ?: 'Belum diisi' }}</dd>
            </div>

            <div class="p-3.5 rounded-xl bg-gradient-to-r from-orange-50/70 to-amber-50/50 border border-orange-200/70">
                <dt class="text-[11px] font-semibold uppercase tracking-wider text-orange-600">Tanggal Bergabung</dt>
                <dd class="font-semibold text-gray-800 mt-1">{{ $formatTanggalWaktu($user->created_at) }}</dd>
            </div>

            <div class="p-3.5 rounded-xl bg-gradient-to-r from-orange-50/70 to-amber-50/50 border border-orange-200/70">
                <dt class="text-[11px] font-semibold uppercase tracking-wider text-orange-600">Terakhir Update</dt>
                <dd class="font-semibold text-gray-800 mt-1">{{ $formatTanggalWaktu($user->updated_at) }}</dd>
            </div>
        </dl>
    </div>

    <!-- Form Edit Data Diri -->
    <form action="{{ route('mahasiswa.profile.update') }}" method="POST" class="bg-white rounded-2xl border border-orange-100 shadow-sm p-6 space-y-4">
        @csrf
        @method('PUT')

        <h3 class="text-base font-bold text-gray-900 border-b border-orange-100 pb-3">Edit Data Diri</h3>

        <div>
            <label for="name" class="block text-xs font-semibold text-gray-700 mb-1.5">Nama Lengkap</label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name', $user->name) }}"
                required
                class="w-full px-4 py-2.5 text-sm text-gray-800 bg-orange-50/20 border border-orange-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all"
            >
        </div>

        <div>
            <label for="email" class="block text-xs font-semibold text-gray-700 mb-1.5">Email Kampus</label>
            <input
                type="email"
                id="email"
                value="{{ $user->email }}"
                disabled
                class="w-full px-4 py-2.5 text-sm border border-gray-200 bg-gray-100 text-gray-500 rounded-xl cursor-not-allowed"
            >
            <p class="text-[11px] text-gray-400 mt-1">Email institusi dikunci untuk keamanan identitas akun.</p>
        </div>

        <div>
            <label for="no_whatsapp" class="block text-xs font-semibold text-gray-700 mb-1.5">No. WhatsApp</label>
            <input
                type="text"
                id="no_whatsapp"
                name="no_whatsapp"
                value="{{ old('no_whatsapp', $user->no_whatsapp) }}"
                placeholder="Contoh: 081234567890"
                class="w-full px-4 py-2.5 text-sm text-gray-800 bg-orange-50/20 border border-orange-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all"
            >
        </div>

        <div class="pt-2 flex justify-end">
            <button
                type="submit"
                class="px-5 py-2.5 bg-gradient-to-r from-orange-400 via-orange-500 to-amber-600 hover:from-amber-400 hover:via-orange-500 hover:to-orange-600 text-white text-sm font-semibold rounded-xl shadow-xs hover:shadow transition-all duration-300 cursor-pointer"
            >
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>

<!-- Modal Pembesaran Foto Profil & Tombol Ganti Foto -->
<div
    id="profileAvatarModal"
    class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/65 backdrop-blur-xs"
>
    <div class="bg-white rounded-2xl max-w-md w-full border border-orange-100 shadow-2xl overflow-hidden">
        <div class="px-6 py-4 bg-gradient-to-r from-orange-50/90 via-amber-50/60 to-orange-100/50 border-b border-orange-100 flex items-center justify-between">
            <div>
                <h3 class="text-base font-bold text-gray-900">Foto Profil</h3>
                <p class="text-xs text-gray-500">{{ $user->name }}</p>
            </div>
            <button
                type="button"
                onclick="closeProfileAvatarModal()"
                aria-label="Tutup modal foto profil"
                class="p-1.5 rounded-lg text-gray-400 hover:text-gray-700 hover:bg-white/80 transition-colors cursor-pointer"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <div class="p-6 flex flex-col items-center space-y-5">
            <div class="w-52 h-52 rounded-full overflow-hidden border-4 border-orange-100 shadow-md bg-gradient-to-br from-orange-400 via-orange-500 to-amber-600 flex items-center justify-center">
                @if($avatarUrl)
                    <img
                        id="profileAvatarModalImg"
                        src="{{ $avatarUrl }}"
                        alt="Foto Profil {{ $user->name }}"
                        class="w-full h-full object-cover"
                    >
                @else
                    <img
                        id="profileAvatarModalImg"
                        src=""
                        alt="Preview Foto Profil"
                        class="w-full h-full object-cover hidden"
                    >
                    <span
                        id="profileAvatarModalInitial"
                        class="text-white text-7xl font-extrabold select-none"
                    >
                        {{ $userInitial }}
                    </span>
                @endif
            </div>

            <form
                action="{{ route('mahasiswa.profile.avatar.update') }}"
                method="POST"
                enctype="multipart/form-data"
                class="w-full space-y-3"
            >
                @csrf
                <input
                    type="file"
                    id="profileAvatarFileInput"
                    name="avatar"
                    accept="image/jpeg,image/png,image/jpg,image/webp"
                    required
                    class="hidden"
                >

                <div class="flex flex-col sm:flex-row items-center justify-center gap-2.5">
                    <button
                        type="button"
                        id="triggerPickAvatarBtn"
                        class="w-full sm:w-auto px-4 py-2 rounded-xl border border-orange-300 bg-orange-50/60 hover:bg-orange-100/70 text-orange-700 text-xs font-bold transition-colors cursor-pointer"
                    >
                        Ganti Foto
                    </button>

                    <button
                        type="submit"
                        id="submitAvatarBtn"
                        class="hidden w-full sm:w-auto px-4 py-2 rounded-xl bg-gradient-to-r from-orange-400 via-orange-500 to-amber-600 hover:from-amber-400 hover:via-orange-500 hover:to-orange-600 text-white text-xs font-bold shadow-xs transition-all cursor-pointer"
                    >
                        Simpan Foto
                    </button>
                </div>

                <p id="profileAvatarFileName" class="text-center text-xs text-gray-500 truncate"></p>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    const profileAvatarModal = document.getElementById('profileAvatarModal');
    const profileAvatarFileInput = document.getElementById('profileAvatarFileInput');
    const triggerPickAvatarBtn = document.getElementById('triggerPickAvatarBtn');
    const submitAvatarBtn = document.getElementById('submitAvatarBtn');
    const profileAvatarModalImg = document.getElementById('profileAvatarModalImg');
    const profileAvatarModalInitial = document.getElementById('profileAvatarModalInitial');
    const profileAvatarFileName = document.getElementById('profileAvatarFileName');

    function openProfileAvatarModal() {
        profileAvatarModal?.classList.remove('hidden');
    }

    function closeProfileAvatarModal() {
        profileAvatarModal?.classList.add('hidden');
    }

    triggerPickAvatarBtn?.addEventListener('click', () => {
        profileAvatarFileInput?.click();
    });

    profileAvatarFileInput?.addEventListener('change', function () {
        const file = this.files && this.files[0];
        if (!file) return;

        if (profileAvatarFileName) {
            profileAvatarFileName.textContent = `Dipilih: ${file.name}`;
        }

        const reader = new FileReader();
        reader.onload = function (e) {
            if (profileAvatarModalImg) {
                profileAvatarModalImg.src = e.target.result;
                profileAvatarModalImg.classList.remove('hidden');
            }
            if (profileAvatarModalInitial) {
                profileAvatarModalInitial.classList.add('hidden');
            }
            if (submitAvatarBtn) {
                submitAvatarBtn.classList.remove('hidden');
            }
        };
        reader.readAsDataURL(file);
    });

    profileAvatarModal?.addEventListener('click', function (e) {
        if (e.target === profileAvatarModal) closeProfileAvatarModal();
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && profileAvatarModal && !profileAvatarModal.classList.contains('hidden')) {
            closeProfileAvatarModal();
        }
    });
</script>
@endpush
@endsection