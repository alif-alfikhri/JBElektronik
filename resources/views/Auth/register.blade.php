@extends('layouts.auth')

@section('title', 'Daftar - Jualin PCR')

@section('content')
<style>
    @keyframes floatA { 0%,100% { transform: translateY(0) rotate(-1deg); } 50% { transform: translateY(-8px) rotate(-1deg); } }
    .float-a { animation: floatA 7s ease-in-out infinite; }
    .float-a:nth-child(2) { animation-delay: -2s; }
    .float-a:nth-child(3) { animation-delay: -4s; }

    .grain::before {
        content: ""; position: absolute; inset: 0; pointer-events: none;
        opacity: .12; mix-blend-mode: overlay;
        background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 240 240' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.85' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
    }
    .dots { background-image: radial-gradient(circle, rgba(255,255,255,.30) 1px, transparent 1px); background-size: 22px 22px; }

    .field-wrap:focus-within .field-icon { color: #ea580c; transform: scale(1.05); }
    .field-icon { transition: color .2s ease, transform .2s ease; }

    .btn-shine { position: relative; overflow: hidden; }
    .btn-shine::after {
        content: ""; position: absolute; inset: 0;
        background: linear-gradient(110deg, transparent 40%, rgba(255,255,255,.45) 50%, transparent 60%);
        transform: translateX(-110%); transition: transform .9s cubic-bezier(.22,1,.36,1);
    }
    .btn-shine:hover::after { transform: translateX(110%); }

    .strength-bar { transition: background-color .35s ease; }

    @media (prefers-reduced-motion: reduce) {
        *, *::before, *::after { animation: none !important; transition: none !important; }
    }
</style>

@php
    $inputCls = 'w-full py-3 text-sm bg-orange-50/40 border border-orange-200 rounded-2xl placeholder:text-stone-400 focus:bg-white focus:outline-none focus:ring-4 focus:ring-orange-200/70 focus:border-orange-500 transition-all';
@endphp

<div class="w-full max-w-5xl bg-white rounded-[2rem] shadow-2xl shadow-orange-300/40 ring-1 ring-orange-100/80 overflow-hidden grid grid-cols-1 lg:grid-cols-5 relative">
    <span class="pointer-events-none absolute inset-x-16 top-0 h-px bg-gradient-to-r from-transparent via-orange-400/70 to-transparent z-20"></span>

    <!-- Panel kiri -->
    <div class="hidden lg:flex lg:col-span-2 relative bg-gradient-to-br from-orange-500 via-orange-500 to-amber-500 p-9 flex-col justify-between text-white min-h-[700px] overflow-hidden grain">
        <img src="{{ asset('images/gambarlogin.jpg') }}" alt="" class="absolute inset-0 w-full h-full object-cover opacity-25 mix-blend-multiply">
        <div class="absolute inset-0 bg-gradient-to-t from-orange-950/80 via-orange-900/10 to-transparent"></div>
        <div class="pointer-events-none absolute inset-0 dots opacity-30"></div>
        <div class="pointer-events-none absolute -bottom-24 -right-20 w-72 h-72 rounded-full bg-amber-300/30 blur-3xl"></div>

        <a href="{{ route('beranda') }}" class="relative z-10 inline-flex items-center gap-2 self-start text-sm font-semibold text-white/90 hover:text-white transition-colors group">
            <svg class="w-4 h-4 transition-transform group-hover:-translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
            Kembali ke beranda
        </a>

        <ul class="relative z-10 space-y-3">
            @foreach (['Unggah barang dengan foto dan video review', 'Chat langsung dengan pembeli atau penjual', 'Atur COD di area kampus'] as $item)
                <li class="float-a flex items-center gap-3 rounded-2xl bg-white/15 backdrop-blur ring-1 ring-white/25 px-4 py-3 text-sm font-medium">
                    <span class="w-6 h-6 shrink-0 rounded-full bg-white text-orange-600 flex items-center justify-center shadow-sm">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                    </span>
                    {{ $item }}
                </li>
            @endforeach
        </ul>

        <div class="relative z-10">
            <h2 class="font-display text-3xl font-extrabold leading-tight tracking-tight">Buka tokomu atau cari kebutuhan kuliahmu.</h2>
            <p class="mt-3 text-sm text-orange-50/95 leading-relaxed">Daftar dengan email resmi kampus untuk mulai.</p>
        </div>
    </div>

    <!-- Form -->
    <div class="lg:col-span-3 p-7 sm:p-10 flex flex-col justify-center">
        <img src="{{ asset('images/logologin.png') }}" alt="Logo Jualin PCR" class="w-28 h-auto object-contain">
        <h1 class="font-display text-3xl font-extrabold text-stone-900 mt-5 tracking-tight">Buat akun Jualin PCR</h1>
        <p class="text-sm text-stone-500 mt-1.5">Gunakan email resmi kampus (<strong class="text-orange-600">pcr.ac.id</strong>).</p>

        @if ($errors->any())
            <div class="mt-5 flex items-start gap-2.5 p-3.5 rounded-2xl bg-red-50 ring-1 ring-red-200 text-red-600 text-sm font-medium">
                <svg class="w-4 h-4 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M5.07 19h13.86c1.54 0 2.5-1.67 1.73-3L13.73 4c-.77-1.33-2.69-1.33-3.46 0L3.34 16c-.77 1.33.19 3 1.73 3z"/></svg>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        <form action="{{ route('register.post') }}" method="POST" class="mt-6 space-y-4">
            @csrf

            <div>
                <label for="name" class="block text-sm font-semibold text-stone-700 mb-1.5">Nama lengkap</label>
                <div class="field-wrap relative">
                    <svg class="field-icon w-5 h-5 absolute left-4 top-1/2 -translate-y-1/2 text-stone-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="Nama asli" class="{{ $inputCls }} pl-12 pr-4">
                </div>
            </div>

            <div>
                <label for="email" class="block text-sm font-semibold text-stone-700 mb-1.5">Email resmi PCR</label>
                <div class="field-wrap relative">
                    <svg class="field-icon w-5 h-5 absolute left-4 top-1/2 -translate-y-1/2 text-stone-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required autocomplete="email" placeholder="xxxxx@mahasiswa.pcr.ac.id" class="{{ $inputCls }} pl-12 pr-4">
                </div>
                <p id="email-hint" class="text-xs mt-1.5 text-stone-400 min-h-[1rem]"></p>
            </div>

            <div>
                <label for="whatsapp" class="block text-sm font-semibold text-stone-700 mb-1.5">Nomor WhatsApp aktif</label>
                <div class="field-wrap relative">
                    <svg class="field-icon w-5 h-5 absolute left-4 top-1/2 -translate-y-1/2 text-stone-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    <input type="text" name="whatsapp" id="whatsapp" value="{{ old('whatsapp') }}" required inputmode="numeric" autocomplete="tel" placeholder="6281234567890" class="{{ $inputCls }} pl-12 pr-4">
                </div>
                <p id="wa-hint" class="text-xs mt-1.5 text-stone-400 min-h-[1rem]">Awali dengan 62.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="password" class="block text-sm font-semibold text-stone-700 mb-1.5">Password</label>
                    <div class="field-wrap relative">
                        <svg class="field-icon w-5 h-5 absolute left-4 top-1/2 -translate-y-1/2 text-stone-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        <input type="password" name="password" id="password" required autocomplete="new-password" placeholder="Minimal 8 karakter" class="{{ $inputCls }} pl-12 pr-12">
                        <button type="button" data-toggle="password" aria-label="Tampilkan password"
                            class="absolute right-2 top-1/2 -translate-y-1/2 w-9 h-9 rounded-xl text-stone-400 hover:text-orange-600 hover:bg-orange-100 flex items-center justify-center transition-colors cursor-pointer">
                            <svg class="eye-on w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            <svg class="eye-off hidden w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                        </button>
                    </div>
                    <div class="flex gap-1 mt-2" aria-hidden="true">
                        @for ($i = 0; $i < 4; $i++)<span class="strength-bar h-1.5 flex-1 rounded-full bg-orange-100"></span>@endfor
                    </div>
                    <p id="pw-hint" class="text-xs mt-1.5 text-stone-400 min-h-[1rem]"></p>
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-semibold text-stone-700 mb-1.5">Ulangi password</label>
                    <div class="field-wrap relative">
                        <svg class="field-icon w-5 h-5 absolute left-4 top-1/2 -translate-y-1/2 text-stone-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <input type="password" name="password_confirmation" id="password_confirmation" required autocomplete="new-password" placeholder="Ketik ulang" class="{{ $inputCls }} pl-12 pr-4">
                    </div>
                    <p id="match-hint" class="text-xs mt-1.5 text-stone-400 min-h-[1rem]"></p>
                </div>
            </div>

            <button type="submit"
                class="btn-shine w-full py-3.5 px-4 bg-gradient-to-r from-orange-500 via-orange-500 to-amber-500 hover:from-orange-600 hover:to-amber-600 text-white font-bold rounded-2xl shadow-lg shadow-orange-300/60 hover:shadow-xl hover:-translate-y-0.5 active:translate-y-0 transition-all cursor-pointer">
                <span class="relative">Daftar akun</span>
            </button>
        </form>

        <p class="mt-6 text-sm text-stone-600 text-center">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-bold text-orange-600 hover:text-orange-700 underline underline-offset-4 decoration-2">Masuk di sini</a>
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
            const eyeOn = btn.querySelector('.eye-on');
            const eyeOff = btn.querySelector('.eye-off');
            if (eyeOn && eyeOff) {
                eyeOn.classList.toggle('hidden', show);
                eyeOff.classList.toggle('hidden', !show);
            }
        });
    });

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