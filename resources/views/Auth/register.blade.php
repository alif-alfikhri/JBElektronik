@extends('layouts.auth')

@section('title', 'Daftar - Jualin PCR')

@section('content')
@php
    $inputCls = 'w-full px-4 py-3 text-sm bg-orange-50/50 border border-orange-200 rounded-2xl placeholder:text-stone-400 focus:bg-white focus:outline-none focus:ring-4 focus:ring-orange-200 focus:border-orange-500 transition-all';
@endphp
<div class="w-full max-w-5xl bg-white rounded-[2rem] shadow-2xl shadow-orange-300/40 ring-1 ring-orange-100 overflow-hidden grid grid-cols-1 lg:grid-cols-5">

    <!-- Panel kiri -->
    <div class="hidden lg:flex lg:col-span-2 relative bg-gradient-to-br from-orange-500 via-orange-500 to-amber-500 p-9 flex-col justify-between text-white min-h-[680px] overflow-hidden">
        <img src="{{ asset('images/gambarlogin.jpg') }}" alt="" class="absolute inset-0 w-full h-full object-cover opacity-25 mix-blend-multiply">
        <div class="absolute inset-0 bg-gradient-to-t from-orange-950/70 via-transparent to-transparent"></div>

        <a href="{{ route('beranda') }}" class="relative z-10 inline-flex items-center gap-2 self-start text-sm font-semibold text-white/90 hover:text-white transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
            Kembali ke beranda
        </a>

        <ul class="relative z-10 space-y-3">
            @foreach (['Unggah barang dengan foto dan video review', 'Chat langsung dengan pembeli atau penjual', 'Atur COD di area kampus'] as $item)
                <li class="float-a flex items-center gap-3 rounded-2xl bg-white/15 backdrop-blur ring-1 ring-white/25 px-4 py-3 text-sm font-medium">
                    <span class="w-6 h-6 shrink-0 rounded-full bg-white text-orange-600 flex items-center justify-center">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                    </span>
                    {{ $item }}
                </li>
            @endforeach
        </ul>

        <div class="relative z-10">
            <h2 class="font-display text-3xl font-extrabold leading-tight">Buka tokomu atau cari kebutuhan kuliahmu.</h2>
            <p class="mt-3 text-sm text-orange-50/95 leading-relaxed">Daftar dengan email resmi kampus untuk mulai.</p>
        </div>
    </div>

    <!-- Form -->
    <div class="lg:col-span-3 p-7 sm:p-12 flex flex-col justify-center">
        <img src="{{ asset('images/logologin.png') }}" alt="Logo Jualin PCR" class="w-32 h-auto object-contain">
        <h1 class="font-display text-3xl font-extrabold text-stone-900 mt-5">Buat akun Jualin PCR</h1>
        <p class="text-sm text-stone-500 mt-1.5">Gunakan email resmi kampus (<strong class="text-orange-600">pcr.ac.id</strong>).</p>

        @if ($errors->any())
            <div class="mt-5 p-3.5 rounded-xl bg-red-50 ring-1 ring-red-200 text-red-600 text-sm font-medium">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('register.post') }}" method="POST" class="mt-6 space-y-4">
            @csrf

            <div>
                <label for="name" class="block text-sm font-semibold text-stone-700 mb-1.5">Nama lengkap</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required autofocus placeholder="Nama asli" class="{{ $inputCls }}">
            </div>

            <div>
                <label for="email" class="block text-sm font-semibold text-stone-700 mb-1.5">Email resmi PCR</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required placeholder="xxxxx@mahasiswa.pcr.ac.id" class="{{ $inputCls }}">
                <p id="email-hint" class="text-xs mt-1.5 text-stone-400 min-h-[1rem]"></p>
            </div>

            <div>
                <label for="whatsapp" class="block text-sm font-semibold text-stone-700 mb-1.5">Nomor WhatsApp aktif</label>
                <input type="text" name="whatsapp" id="whatsapp" value="{{ old('whatsapp') }}" required inputmode="numeric" placeholder="6281234567890" class="{{ $inputCls }}">
                <p id="wa-hint" class="text-xs mt-1.5 text-stone-400 min-h-[1rem]">Awali dengan 62.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="password" class="block text-sm font-semibold text-stone-700 mb-1.5">Password</label>
                    <div class="relative">
                        <input type="password" name="password" id="password" required placeholder="Minimal 8 karakter" class="{{ $inputCls }} pr-12">
                        <button type="button" data-toggle="password" aria-label="Tampilkan password"
                            class="absolute right-2 top-1/2 -translate-y-1/2 w-9 h-9 rounded-xl text-stone-400 hover:text-orange-600 hover:bg-orange-100 flex items-center justify-center transition-colors cursor-pointer">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        </button>
                    </div>
                    <div class="flex gap-1 mt-2" aria-hidden="true">
                        @for ($i = 0; $i < 4; $i++)<span class="strength-bar h-1.5 flex-1 rounded-full bg-orange-100 transition-colors"></span>@endfor
                    </div>
                    <p id="pw-hint" class="text-xs mt-1.5 text-stone-400 min-h-[1rem]"></p>
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-semibold text-stone-700 mb-1.5">Ulangi password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" required placeholder="Ketik ulang password" class="{{ $inputCls }}">
                    <p id="match-hint" class="text-xs mt-1.5 text-stone-400 min-h-[1rem]"></p>
                </div>
            </div>

            <button type="submit"
                class="w-full py-3.5 px-4 bg-gradient-to-r from-orange-500 via-orange-500 to-amber-500 hover:from-orange-600 hover:to-amber-600 text-white font-bold rounded-2xl shadow-lg shadow-orange-300/60 hover:shadow-xl hover:-translate-y-0.5 active:translate-y-0 transition-all cursor-pointer">
                Daftar akun
            </button>
        </form>

        <p class="mt-6 text-sm text-stone-600">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-bold text-orange-600 hover:text-orange-700 underline underline-offset-4">Masuk di sini</a>
        </p>
    </div>
</div>

<script>
    const $ = id => document.getElementById(id);
    const setHint = (el, text, ok) => {
        el.textContent = text;
        el.className = 'text-xs mt-1.5 min-h-[1rem] ' + (ok === null ? 'text-stone-400' : ok ? 'text-emerald-600' : 'text-red-500');
    };

    document.querySelectorAll('[data-toggle="password"]').forEach(btn => {
        btn.addEventListener('click', () => {
            const input = btn.parentElement.querySelector('input');
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
        });
    });

    // Petunjuk langsung (hanya visual, validasi tetap di server)
    $('email').addEventListener('input', e => {
        const v = e.target.value.trim();
        if (!v) return setHint($('email-hint'), '', null);
        v.toLowerCase().endsWith('pcr.ac.id')
            ? setHint($('email-hint'), 'Email kampus terdeteksi.', true)
            : setHint($('email-hint'), 'Gunakan email yang berakhiran pcr.ac.id.', false);
    });

    $('whatsapp').addEventListener('input', e => {
        const v = e.target.value.trim();
        if (!v) return setHint($('wa-hint'), 'Awali dengan 62.', null);
        v.startsWith('62') ? setHint($('wa-hint'), 'Format nomor sudah sesuai.', true) : setHint($('wa-hint'), 'Awali dengan 62, bukan 0.', false);
    });

    const bars = document.querySelectorAll('.strength-bar');
    const colors = ['bg-red-400', 'bg-orange-400', 'bg-amber-400', 'bg-emerald-500'];
    const labels = ['Terlalu lemah', 'Cukup', 'Baik', 'Kuat'];
    $('password').addEventListener('input', e => {
        const v = e.target.value;
        let score = 0;
        if (v.length >= 8) score++;
        if (/[A-Z]/.test(v) && /[a-z]/.test(v)) score++;
        if (/\d/.test(v)) score++;
        if (/[^A-Za-z0-9]/.test(v) || v.length >= 12) score++;
        bars.forEach((b, i) => {
            b.className = 'strength-bar h-1.5 flex-1 rounded-full transition-colors ' + (v && i < Math.max(score, 1) ? colors[Math.max(score, 1) - 1] : 'bg-orange-100');
        });
        v ? setHint($('pw-hint'), labels[Math.max(score, 1) - 1], null) : setHint($('pw-hint'), '', null);
        checkMatch();
    });

    function checkMatch() {
        const c = $('password_confirmation').value;
        if (!c) return setHint($('match-hint'), '', null);
        c === $('password').value ? setHint($('match-hint'), 'Password cocok.', true) : setHint($('match-hint'), 'Password belum sama.', false);
    }
    $('password_confirmation').addEventListener('input', checkMatch);
</script>
@endsection