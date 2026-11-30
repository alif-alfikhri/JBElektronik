@extends('layouts.auth')

@section('title', 'Masuk - Jualin PCR')

@section('content')
<div class="max-w-5xl w-full bg-white rounded-3xl border border-orange-100 shadow-xl overflow-hidden grid grid-cols-1 lg:grid-cols-2">

    <!-- KOLOM KIRI: Gambar / Ilustrasi dengan Overlay Modern -->
    <div class="hidden lg:flex relative bg-gradient-to-br from-orange-500 via-amber-500 to-orange-600 h-full min-h-[520px] p-8 flex-col justify-between text-white">
        <img src="{{ asset('images/gambarlogin.jpg') }}" alt="Ilustrasi Jualin PCR" class="absolute inset-0 w-full h-full object-cover opacity-35 mix-blend-multiply">
        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/75 via-orange-950/35 to-orange-500/20"></div>

        <div class="relative z-10 inline-flex items-center gap-2 self-start px-3.5 py-1.5 rounded-full bg-white/15 backdrop-blur-md border border-white/25 text-xs font-semibold tracking-wide">
            <span class="w-2 h-2 rounded-full bg-amber-300"></span>
            <span>Jualin PCR &bull; Marketplace Kampus</span>
        </div>

        <div class="relative z-10 space-y-2.5">
            <h2 class="text-2xl font-extrabold leading-snug">
                Jual beli barang bekas mahasiswa lebih aman &amp; praktis.
            </h2>
            <p class="text-xs sm:text-sm text-orange-50/90 leading-relaxed">
                Terhubung langsung dengan sesama mahasiswa Politeknik Caltex Riau untuk transaksi cepat di sekitar kampus.
            </p>
        </div>
    </div>

    <!-- KOLOM KANAN: Header & Form Login -->
    <div class="p-7 sm:p-11 flex flex-col justify-center bg-gradient-to-b from-white via-white to-orange-50/30">
        <!-- Header Form -->
        <div class="mb-7 pb-5 border-b border-orange-100 flex flex-col items-center text-center">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider bg-gradient-to-r from-orange-100 via-amber-100 to-orange-100 text-orange-700 border border-orange-200/80 mb-3">
                Portal Masuk Akun
            </span>
            <img src="{{ asset('images/logologin.png') }}" alt="Logo Jualin PCR" class="w-44 h-auto object-contain mx-auto">
            <h1 class="text-xl font-extrabold text-gray-900 mt-3">Selamat Datang Kembali</h1>
            <p class="text-xs text-gray-500 mt-1">Masuk menggunakan akun kampus Anda untuk melanjutkan.</p>
        </div>

        <!-- Notifikasi Sukses Registrasi -->
        @if (session('success'))
            <div class="mb-4 p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs sm:text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif

        <!-- Notifikasi Error Login -->
        @if ($errors->any())
            <div class="mb-4 p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-600 text-xs sm:text-sm font-medium">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-gray-600 mb-1.5">Email Kampus</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                    placeholder="nama@mahasiswa.pcr.ac.id"
                    class="w-full px-4 py-2.5 text-sm text-gray-800 bg-orange-50/30 border border-orange-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all">
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-gray-600 mb-1.5">Password</label>
                <input type="password" name="password" id="password" required
                    placeholder="••••••••"
                    class="w-full px-4 py-2.5 text-sm text-gray-800 bg-orange-50/30 border border-orange-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-all">
            </div>

            <div class="flex items-center justify-between text-xs sm:text-sm pt-0.5">
                <label class="flex items-center gap-2 text-gray-600 cursor-pointer select-none">
                    <input type="checkbox" name="remember" class="rounded border-orange-300 text-orange-500 focus:ring-orange-500">
                    <span>Ingat saya</span>
                </label>
            </div>

            <button type="submit"
                class="w-full py-3 px-4 bg-gradient-to-r from-orange-400 via-orange-500 to-amber-600 hover:from-amber-400 hover:via-orange-500 hover:to-orange-600 text-white font-bold text-sm rounded-xl shadow-sm hover:shadow-md transition-all duration-200 cursor-pointer">
                Masuk ke Jualin
            </button>
        </form>

        <div class="mt-6 pt-5 border-t border-orange-100 text-center text-xs sm:text-sm text-gray-600">
            Belum punya akun?
            <a href="{{ route('register') }}" class="font-bold text-orange-600 hover:text-orange-700 underline underline-offset-2 transition-colors">
                Daftar sekarang
            </a>
        </div>
    </div>

</div>
@endsection