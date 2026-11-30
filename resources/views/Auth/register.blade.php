@extends('layouts.auth')

@section('title', 'Daftar - Jualin PCR')

@section('content')
<div class="max-w-5xl w-full bg-white rounded-3xl border border-orange-100 shadow-xl overflow-hidden grid grid-cols-1 lg:grid-cols-2">

    <!-- KOLOM KIRI: Gambar / Ilustrasi dengan Overlay Modern -->
    <div class="hidden lg:flex relative bg-gradient-to-br from-orange-500 via-amber-500 to-orange-600 h-full min-h-[600px] p-8 flex-col justify-between text-white">
        <img src="{{ asset('images/gambarlogin.jpg') }}" alt="Ilustrasi Jualin PCR" class="absolute inset-0 w-full h-full object-cover opacity-35 mix-blend-multiply">
        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/75 via-orange-950/35 to-orange-500/20"></div>

        <div class="relative z-10 inline-flex items-center gap-2 self-start px-3.5 py-1.5 rounded-full bg-white/15 backdrop-blur-md border border-white/25 text-xs font-semibold tracking-wide">
            <span class="w-2 h-2 rounded-full bg-amber-300"></span>
            <span>Khusus Civitas Mahasiswa PCR</span>
        </div>

        <div class="relative z-10 space-y-2.5">
            <h2 class="text-2xl font-extrabold leading-snug">
                Mulai buka toko atau cari kebutuhan kuliahmu.
            </h2>
            <p class="text-xs sm:text-sm text-orange-50/90 leading-relaxed">
                Daftar menggunakan email resmi kampus untuk mulai mengunggah barang, berdiskusi lewat chat, dan atur COD dengan mudah.
            </p>
        </div>
    </div>

    <!-- KOLOM KANAN: Header & Form Registrasi -->
    <div class="p-7 sm:p-10 flex flex-col justify-center bg-gradient-to-b from-white via-white to-orange-50/30">
        <!-- Header Form -->
        <div class="mb-6 pb-4 border-b border-orange-100 flex flex-col items-center text-center">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider bg-gradient-to-r from-orange-100 via-amber-100 to-orange-100 text-orange-700 border border-orange-200/80 mb-2.5">
                Registrasi Mahasiswa
            </span>
            <img src="{{ asset('images/logologin.png') }}" alt="Logo Jualin PCR" class="w-36 h-auto object-contain mx-auto">
            <h1 class="text-lg sm:text-xl font-extrabold text-gray-900 mt-2.5">Buat Akun Jualin PCR</h1>
            <p class="text-xs text-gray-500 mt-1">Gunakan email resmi kampus (<strong class="text-orange-600">pcr.ac.id</strong>)</p>
        </div>

        <!-- Notifikasi Error -->
        @if ($errors->any())
            <div class="mb-4 p-3 rounded-xl bg-red-50 border border-red-200 text-red-600 text-xs sm:text-sm font-medium">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('register.post') }}" method="POST" class="space-y-3.5">
            @csrf

            <div>
                <label for="name" class="block text-xs font-semibold text-gray-700 mb-1">Nama Lengkap</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required autofocus
                    placeholder="Nama Asli"
                    class="w-full px-3.5 py-2 text-sm text-gray-800 bg-orange-50/30 border border-orange-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all">
            </div>

            <div>
                <label for="email" class="block text-xs font-semibold text-gray-700 mb-1">Email Resmi PCR</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required
                    placeholder="xxxxx@mahasiswa.pcr.ac.id"
                    class="w-full px-3.5 py-2 text-sm text-gray-800 bg-orange-50/30 border border-orange-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all">
            </div>

            <div>
                <label for="whatsapp" class="block text-xs font-semibold text-gray-700 mb-1">Nomor WhatsApp Aktif</label>
                <input type="text" name="whatsapp" id="whatsapp" value="{{ old('whatsapp') }}" required
                    placeholder="6281234567890 (Awali dengan 62)"
                    class="w-full px-3.5 py-2 text-sm text-gray-800 bg-orange-50/30 border border-orange-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label for="password" class="block text-xs font-semibold text-gray-700 mb-1">Password</label>
                    <input type="password" name="password" id="password" required
                        placeholder="Minimal 8 karakter"
                        class="w-full px-3.5 py-2 text-sm text-gray-800 bg-orange-50/30 border border-orange-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all">
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-semibold text-gray-700 mb-1">Ulangi Password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" required
                        placeholder="Ketik ulang password"
                        class="w-full px-3.5 py-2 text-sm text-gray-800 bg-orange-50/30 border border-orange-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all">
                </div>
            </div>

            <button type="submit"
                class="w-full py-2.5 px-4 bg-gradient-to-r from-orange-400 via-orange-500 to-amber-600 hover:from-amber-400 hover:via-orange-500 hover:to-orange-600 text-white font-bold text-sm rounded-xl shadow-sm hover:shadow-md transition-all duration-200 mt-2 cursor-pointer">
                Daftar Akun
            </button>
        </form>

        <div class="mt-5 pt-4 border-t border-orange-100 text-center text-xs text-gray-600">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-bold text-orange-600 hover:text-orange-700 underline underline-offset-2 transition-colors">
                Masuk di sini
            </a>
        </div>
    </div>

</div>
@endsection