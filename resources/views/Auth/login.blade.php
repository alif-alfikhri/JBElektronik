@extends('layouts.auth')

@section('title', 'Masuk - Jualin PCR')

@section('content')
<div class="w-full max-w-5xl bg-white rounded-[2rem] shadow-2xl shadow-orange-300/40 ring-1 ring-orange-100 overflow-hidden grid grid-cols-1 lg:grid-cols-5">

    <!-- Panel kiri -->
    <div class="hidden lg:flex lg:col-span-2 relative bg-gradient-to-br from-orange-500 via-orange-500 to-amber-500 p-9 flex-col justify-between text-white min-h-[560px] overflow-hidden">
        <img src="{{ asset('images/gambarlogin.jpg') }}" alt="" class="absolute inset-0 w-full h-full object-cover opacity-25 mix-blend-multiply">
        <div class="absolute inset-0 bg-gradient-to-t from-orange-950/70 via-transparent to-transparent"></div>

        <a href="{{ route('beranda') }}" class="relative z-10 inline-flex items-center gap-2 self-start text-sm font-semibold text-white/90 hover:text-white transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
            Kembali ke beranda
        </a>

        <!-- Kartu melayang -->
        <div class="relative z-10 h-40">
            <div class="float-a absolute left-0 top-0 rounded-2xl bg-white/90 text-stone-800 shadow-xl px-4 py-3 w-48">
                <p class="text-xs text-stone-500">Laptop 14 inci</p>
                <p class="font-display font-extrabold text-orange-600">Rp 3.200.000</p>
            </div>
            <div class="float-b absolute right-0 top-10 rounded-2xl bg-white/90 text-stone-800 shadow-xl px-4 py-3 w-44">
                <p class="text-xs text-stone-500">Paket Arduino</p>
                <p class="font-display font-extrabold text-orange-600">Rp 180.000</p>
            </div>
            <div class="float-c absolute left-8 bottom-0 rounded-full bg-emerald-100 text-emerald-700 text-xs font-bold px-3 py-1.5 shadow-lg">Dicek admin</div>
        </div>

        <div class="relative z-10">
            <h2 class="font-display text-3xl font-extrabold leading-tight">Jual beli elektronik antar mahasiswa, lebih aman.</h2>
            <p class="mt-3 text-sm text-orange-50/95 leading-relaxed">Terhubung dengan sesama mahasiswa Politeknik Caltex Riau dan transaksi langsung di sekitar kampus.</p>
        </div>
    </div>

    <!-- Form -->
    <div class="lg:col-span-3 p-7 sm:p-12 flex flex-col justify-center">
        <img src="{{ asset('images/logologin.png') }}" alt="Logo Jualin PCR" class="w-36 h-auto object-contain">
        <h1 class="font-display text-3xl font-extrabold text-stone-900 mt-6">Selamat datang kembali</h1>
        <p class="text-sm text-stone-500 mt-1.5">Masuk dengan akun kampusmu untuk melanjutkan.</p>

        @if (session('success'))
            <div class="mt-5 p-3.5 rounded-xl bg-emerald-50 ring-1 ring-emerald-200 text-emerald-700 text-sm font-medium">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="mt-5 p-3.5 rounded-xl bg-red-50 ring-1 ring-red-200 text-red-600 text-sm font-medium">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" class="mt-6 space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-sm font-semibold text-stone-700 mb-1.5">Email kampus</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus placeholder="nama@mahasiswa.pcr.ac.id"
                    class="w-full px-4 py-3 text-sm bg-orange-50/50 border border-orange-200 rounded-2xl placeholder:text-stone-400 focus:bg-white focus:outline-none focus:ring-4 focus:ring-orange-200 focus:border-orange-500 transition-all">
            </div>

            <div>
                <label for="password" class="block text-sm font-semibold text-stone-700 mb-1.5">Password</label>
                <div class="relative">
                    <input type="password" name="password" id="password" required placeholder="Masukkan password"
                        class="w-full pl-4 pr-12 py-3 text-sm bg-orange-50/50 border border-orange-200 rounded-2xl placeholder:text-stone-400 focus:bg-white focus:outline-none focus:ring-4 focus:ring-orange-200 focus:border-orange-500 transition-all">
                    <button type="button" data-toggle="password" aria-label="Tampilkan password"
                        class="absolute right-2 top-1/2 -translate-y-1/2 w-9 h-9 rounded-xl text-stone-400 hover:text-orange-600 hover:bg-orange-100 flex items-center justify-center transition-colors cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    </button>
                </div>
            </div>

            <label class="flex items-center gap-2.5 text-sm text-stone-600 cursor-pointer select-none">
                <input type="checkbox" name="remember" class="w-4 h-4 rounded border-orange-300 text-orange-500 focus:ring-orange-500">
                Ingat saya
            </label>

            <button type="submit"
                class="w-full py-3.5 px-4 bg-gradient-to-r from-orange-500 via-orange-500 to-amber-500 hover:from-orange-600 hover:to-amber-600 text-white font-bold rounded-2xl shadow-lg shadow-orange-300/60 hover:shadow-xl hover:-translate-y-0.5 active:translate-y-0 transition-all cursor-pointer">
                Masuk
            </button>
        </form>

        <p class="mt-7 text-sm text-stone-600">
            Belum punya akun?
            <a href="{{ route('register') }}" class="font-bold text-orange-600 hover:text-orange-700 underline underline-offset-4">Daftar sekarang</a>
        </p>
    </div>
</div>

<script>
    document.querySelectorAll('[data-toggle="password"]').forEach(btn => {
        btn.addEventListener('click', () => {
            const input = btn.parentElement.querySelector('input');
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
        });
    });
</script>
@endsection