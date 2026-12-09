@extends('layouts.auth')

@section('title', 'Masuk - Jualin PCR')

@push('styles')
<style>
    @keyframes floatA { 0%,100% { transform: translateY(0) rotate(-1.5deg); } 50% { transform: translateY(-12px) rotate(-1.5deg); } }
    @keyframes floatB { 0%,100% { transform: translateY(0) rotate(1.5deg); } 50% { transform: translateY(-8px) rotate(1.5deg); } }
    @keyframes floatC { 0%,100% { transform: translateY(0); } 50% { transform: translateY(-6px); } }
    .float-a { animation: floatA 7s ease-in-out infinite; }
    .float-b { animation: floatB 8s ease-in-out infinite; }
    .float-c { animation: floatC 6s ease-in-out infinite; }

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
        transform: translateX(-110%);
        transition: transform .9s cubic-bezier(.22,1,.36,1);
    }
    .btn-shine:hover::after { transform: translateX(110%); }

    @media (prefers-reduced-motion: reduce) {
        *, *::before, *::after { animation: none !important; transition: none !important; }
    }
</style>
@endpush

@section('content')
<!-- Wrapper posisi tengah atas (tidak menggeser layout di bawahnya) -->
@if ($errors->any() || session('success'))
    <div id="floating-toast-wrap"
         class="fixed top-5 left-1/2 -translate-x-1/2 z-50 w-fit max-w-[calc(100vw-2rem)] pointer-events-none">
        <div id="floating-toast" role="alert"
             style="transform: translateY(-80px); opacity: 0; transition: transform 0.55s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.4s ease;"
             class="pointer-events-auto">
            @if ($errors->any())
                <div class="flex items-center gap-2.5 px-4 py-2.5 rounded-2xl bg-red-500/85 backdrop-blur-md text-white ring-1 ring-red-200/60 shadow-xl shadow-red-950/20 text-xs sm:text-sm font-semibold">
                    <svg class="w-4 h-4 shrink-0 text-red-100" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M5.07 19h13.86c1.54 0 2.5-1.67 1.73-3L13.73 4c-.77-1.33-2.69-1.33-3.46 0L3.34 16c-.77 1.33.19 3 1.73 3z"/></svg>
                    <span id="toast-message">
                        @if (session('login_lockout_seconds'))
                            Terlalu banyak percobaan login. Coba lagi dalam <strong id="login-countdown" class="tabular-nums underline decoration-white/60">{{ session('login_lockout_seconds') }}</strong> detik.
                        @else
                            {{ $errors->first() }}
                        @endif
                    </span>
                </div>
            @elseif (session('success'))
                <div class="flex items-center gap-2.5 px-4 py-2.5 rounded-2xl bg-emerald-500/85 backdrop-blur-md text-white ring-1 ring-emerald-200/60 shadow-xl shadow-emerald-950/20 text-xs sm:text-sm font-semibold">
                    <svg class="w-4 h-4 shrink-0 text-emerald-100" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    <span id="toast-message">{{ session('success') }}</span>
                </div>
            @endif
        </div>
    </div>
@endif

<div class="w-full max-w-5xl bg-white rounded-[2rem] shadow-2xl shadow-orange-300/40 ring-1 ring-orange-100/80 overflow-hidden grid grid-cols-1 lg:grid-cols-5 relative">
    <span class="pointer-events-none absolute inset-x-16 top-0 h-px bg-gradient-to-r from-transparent via-orange-400/70 to-transparent z-20"></span>

    <!-- Panel kiri -->
    <div class="hidden lg:flex lg:col-span-2 relative bg-gradient-to-br from-orange-500 via-orange-500 to-amber-500 p-9 flex-col justify-between text-white min-h-[600px] overflow-hidden grain">
        <img src="{{ asset('images/gambarlogin.jpg') }}" alt="" class="absolute inset-0 w-full h-full object-cover opacity-25 mix-blend-multiply">
        <div class="absolute inset-0 bg-gradient-to-t from-orange-950/80 via-orange-900/10 to-transparent"></div>
        <div class="pointer-events-none absolute inset-0 dots opacity-30"></div>
        <div class="pointer-events-none absolute -bottom-24 -right-20 w-72 h-72 rounded-full bg-amber-300/30 blur-3xl"></div>

        <a href="{{ route('beranda') }}" class="relative z-10 inline-flex items-center gap-2 self-start text-sm font-semibold text-white/90 hover:text-white transition-colors group">
            <svg class="w-4 h-4 transition-transform group-hover:-translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
            Kembali ke beranda
        </a>

        <!-- Kartu melayang -->
        <div class="relative z-10 h-48">
            <div class="float-a absolute left-0 top-2 rounded-2xl bg-white/95 text-stone-800 shadow-xl ring-1 ring-white/60 px-4 py-3 w-52 backdrop-blur">
                <div class="flex items-center justify-between mb-1">
                    <p class="text-[10px] uppercase tracking-widest font-bold text-stone-400">Baru</p>
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                </div>
                <p class="text-xs text-stone-500">Laptop 14 inci</p>
                <p class="font-display font-extrabold text-orange-600">Rp 3.200.000</p>
            </div>
            <div class="float-b absolute right-0 top-20 rounded-2xl bg-white/95 text-stone-800 shadow-xl ring-1 ring-white/60 px-4 py-3 w-44 backdrop-blur">
                <p class="text-xs text-stone-500">Paket Arduino</p>
                <p class="font-display font-extrabold text-orange-600">Rp 180.000</p>
            </div>
            <div class="float-c absolute left-8 bottom-0 inline-flex items-center gap-1.5 rounded-full bg-emerald-100 text-emerald-700 text-xs font-bold px-3 py-1.5 shadow-lg ring-2 ring-white/40">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                Dicek admin
            </div>
        </div>

        <div class="relative z-10">
            <h2 class="font-display text-3xl font-extrabold leading-tight tracking-tight">
                Jual beli elektronik antar mahasiswa, lebih aman.
            </h2>
            <p class="mt-3 text-sm text-orange-50/95 leading-relaxed">
                Terhubung dengan sesama mahasiswa Politeknik Caltex Riau dan transaksi langsung di sekitar kampus.
            </p>
            @php
                $totalMahasiswaAktif = \App\Models\User::where('role', '!=', 'admin')
                    ->where(function ($q) {
                        $q->whereNull('suspended_until')
                          ->orWhere('suspended_until', '<=', now());
                    })
                    ->count();

                $mahasiswaAktifLabel = $totalMahasiswaAktif >= 1000
                    ? rtrim(rtrim(number_format($totalMahasiswaAktif / 1000, 1, '.', ''), '0'), '.') . 'k+'
                    : number_format($totalMahasiswaAktif, 0, ',', '.');
            @endphp
            <div class="mt-5 flex items-center gap-3 text-xs">
                <div class="flex -space-x-2">
                    <span class="w-7 h-7 rounded-full bg-white/90 ring-2 ring-orange-500 flex items-center justify-center text-orange-600 text-[10px] font-extrabold">A</span>
                    <span class="w-7 h-7 rounded-full bg-white/90 ring-2 ring-orange-500 flex items-center justify-center text-orange-600 text-[10px] font-extrabold">R</span>
                    <span class="w-7 h-7 rounded-full bg-white/90 ring-2 ring-orange-500 flex items-center justify-center text-orange-600 text-[10px] font-extrabold">D</span>
                </div>
                <span class="text-orange-50/90 font-semibold">{{ $mahasiswaAktifLabel }} mahasiswa aktif</span>
            </div>
        </div>
    </div>

    <!-- Form -->
    <div class="lg:col-span-3 p-7 sm:p-12 flex flex-col justify-center">
        <img src="{{ asset('images/logologin.png') }}" alt="Logo Jualin PCR" class="w-32 h-auto object-contain">
        <h1 class="font-display text-3xl font-extrabold text-stone-900 mt-6 tracking-tight">Selamat datang kembali</h1>
        <p class="text-sm text-stone-500 mt-1.5">Masuk dengan akun kampusmu untuk melanjutkan.</p>

        <form action="{{ route('login.post') }}" method="POST" class="mt-6 space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-sm font-semibold text-stone-700 mb-1.5">Email kampus</label>
                <div class="field-wrap relative">
                    <svg class="field-icon w-5 h-5 absolute left-4 top-1/2 -translate-y-1/2 text-stone-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus placeholder="nama@mahasiswa.pcr.ac.id"
                        class="w-full pl-12 pr-4 py-3 text-sm bg-orange-50/40 border border-orange-200 rounded-2xl placeholder:text-stone-400 focus:bg-white focus:outline-none focus:ring-4 focus:ring-orange-200/70 focus:border-orange-500 transition-all">
                </div>
            </div>

            <div>
                <label for="password" class="block text-sm font-semibold text-stone-700 mb-1.5">Password</label>
                <div class="field-wrap relative">
                    <svg class="field-icon w-5 h-5 absolute left-4 top-1/2 -translate-y-1/2 text-stone-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    <input type="password" name="password" id="password" required placeholder="Masukkan password"
                        class="w-full pl-12 pr-12 py-3 text-sm bg-orange-50/40 border border-orange-200 rounded-2xl placeholder:text-stone-400 focus:bg-white focus:outline-none focus:ring-4 focus:ring-orange-200/70 focus:border-orange-500 transition-all">
                    <button type="button" data-toggle="password" aria-label="Tampilkan password"
                        class="absolute right-2 top-1/2 -translate-y-1/2 w-9 h-9 rounded-xl text-stone-400 hover:text-orange-600 hover:bg-orange-100 flex items-center justify-center transition-colors cursor-pointer">
                        <svg class="w-5 h-5" data-eye="on" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    </button>
                </div>
            </div>

            <div class="flex items-center justify-between">
                <label class="flex items-center gap-2.5 text-sm text-stone-600 cursor-pointer select-none">
                    <input type="checkbox" name="remember" class="w-4 h-4 rounded border-orange-300 text-orange-500 focus:ring-orange-500 focus:ring-offset-0">
                    Ingat saya
                </label>
            </div>

            <button type="submit" id="login-submit-btn"
                class="btn-shine w-full py-3.5 px-4 bg-gradient-to-r from-orange-500 via-orange-500 to-amber-500 hover:from-orange-600 hover:to-amber-600 text-white font-bold rounded-2xl shadow-lg shadow-orange-300/60 hover:shadow-xl hover:-translate-y-0.5 active:translate-y-0 transition-all cursor-pointer relative disabled:opacity-60 disabled:cursor-not-allowed disabled:hover:translate-y-0">
                <span id="login-submit-label" class="relative">Masuk</span>
            </button>
        </form>

        <div class="relative my-6">
            <div class="absolute inset-0 flex items-center"><div class="w-full border-t border-orange-100"></div></div>
            <div class="relative flex justify-center"><span class="px-3 bg-white text-xs text-stone-400 font-medium uppercase tracking-widest">atau</span></div>
        </div>

        <a href="{{ route('auth.google') }}"
           class="w-full py-3 px-4 mb-5 bg-white hover:bg-orange-50/60 text-stone-700 font-semibold text-sm rounded-2xl border border-orange-200 shadow-xs hover:shadow-md transition-all flex items-center justify-center gap-3">
            <svg class="w-5 h-5" viewBox="0 0 24 24">
                <path fill="#EA4335" d="M12 5.04c1.94 0 3.51.68 4.75 1.81l3.51-3.51C18.12 1.38 15.32 0 12 0 7.31 0 3.25 2.69 1.28 6.62l4.08 3.17C6.33 6.95 8.94 5.04 12 5.04z"/>
                <path fill="#4285F4" d="M23.49 12.27c0-.79-.07-1.54-.19-2.27H12v4.51h6.47c-.29 1.48-1.14 2.73-2.4 3.58l3.88 3.01c2.26-2.09 3.54-5.17 3.54-8.83z"/>
                <path fill="#FBBC05" d="M5.36 14.21A7.12 7.12 0 0 1 4.98 12c0-.77.14-1.51.38-2.21L1.28 6.62A11.97 11.97 0 0 0 0 12c0 1.94.46 3.77 1.28 5.38l4.08-3.17z"/>
                <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.95-2.91l-3.88-3.01c-1.08.72-2.45 1.16-4.07 1.16-3.06 0-5.67-1.91-6.64-4.53l-4.08 3.17C3.25 21.31 7.31 24 12 24z"/>
            </svg>
            <span>Masuk dengan Google Kampus</span>
        </a>

        <p class="text-sm text-stone-600 text-center">
            Belum punya akun?
            <a href="{{ route('register') }}" class="font-bold text-orange-600 hover:text-orange-700 underline underline-offset-4 decoration-2">Daftar sekarang</a>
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
            const icon = btn.querySelector('svg[data-eye]');
            if (icon) icon.style.opacity = show ? '.5' : '1';
        });
    });

    const toastWrap = document.getElementById('floating-toast-wrap');
    const toast = document.getElementById('floating-toast');
    const lockoutSeconds = @json((int) session('login_lockout_seconds', 0));

    function showToast() {
        if (!toast) return;
        requestAnimationFrame(() => {
            setTimeout(() => {
                toast.style.transform = 'translateY(0)';
                toast.style.opacity = '1';
            }, 80);
        });
    }

    function hideToast() {
        if (!toast || !toastWrap) return;
        toast.style.transform = 'translateY(-80px)';
        toast.style.opacity = '0';
        setTimeout(() => toastWrap.remove(), 550);
    }

    if (toast) {
        showToast();
    }

    if (lockoutSeconds > 0) {
        let remaining = lockoutSeconds;
        const submitBtn = document.getElementById('login-submit-btn');
        const submitLabel = document.getElementById('login-submit-label');
        const countdownEl = document.getElementById('login-countdown');

        const updateLockoutUI = () => {
            if (remaining > 0) {
                if (submitBtn) submitBtn.disabled = true;
                if (submitLabel) submitLabel.textContent = `Coba lagi dalam ${remaining} detik`;
                if (countdownEl) countdownEl.textContent = remaining;
            } else {
                if (submitBtn) submitBtn.disabled = false;
                if (submitLabel) submitLabel.textContent = 'Masuk';
                clearInterval(timer);
                hideToast();
            }
        };

        updateLockoutUI();
        const timer = setInterval(() => {
            remaining--;
            updateLockoutUI();
        }, 1000);
    } else if (toast) {
        setTimeout(hideToast, 4000);
    }
</script>
@endsection