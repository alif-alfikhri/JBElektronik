<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jualin PCR - Marketplace Elektronik Mahasiswa</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600..800&family=DM+Sans:opsz,wght@9..40,400..700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { theme: { extend: { fontFamily: {
            sans: ['"DM Sans"', 'system-ui', 'sans-serif'],
            display: ['"Bricolage Grotesque"', '"DM Sans"', 'sans-serif']
        } } } }
    </script>
    <style>
        @keyframes rise { from { opacity: 0; transform: translateY(18px); } to { opacity: 1; transform: none; } }
        @keyframes swap { from { opacity: 0; transform: translateY(8px) scale(.98); } to { opacity: 1; transform: none; } }
        @keyframes floaty { 0%,100% { transform: translateY(0) rotate(var(--rot,0deg)); } 50% { transform: translateY(-10px) rotate(var(--rot,0deg)); } }
        @keyframes fadeUp { from { opacity: 0; transform: translateY(24px); } to { opacity: 1; transform: none; } }
        @keyframes shimmer { to { background-position: 200% 0; } }

        .hero-in > * { animation: rise .7s cubic-bezier(.22,1,.36,1) both; }
        .hero-in > *:nth-child(2) { animation-delay: .08s; }
        .hero-in > *:nth-child(3) { animation-delay: .16s; }
        .hero-in > *:nth-child(4) { animation-delay: .24s; }
        .hero-in > *:nth-child(5) { animation-delay: .32s; }
        .swap-in { animation: swap .35s cubic-bezier(.22,1,.36,1) both; }

        /* Grain texture overlay (halus) */
        .grain::before {
            content: ""; position: absolute; inset: 0; pointer-events: none;
            opacity: .10; mix-blend-mode: overlay;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 240 240' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.85' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
        }
        /* Dot grid */
        .dots { background-image: radial-gradient(circle, rgba(255,255,255,.30) 1px, transparent 1px); background-size: 22px 22px; }

        /* Shine untuk tombol primary */
        .shine { position: relative; overflow: hidden; }
        .shine::after {
            content: ""; position: absolute; inset: 0; pointer-events: none;
            background: linear-gradient(110deg, transparent 30%, rgba(255,255,255,.55) 50%, transparent 70%);
            transform: translateX(-110%); transition: transform .9s ease;
        }
        .shine:hover::after { transform: translateX(110%); }

        .floaty { animation: floaty 7s ease-in-out infinite; }

        /* Reveal saat scroll */
        .reveal { opacity: 0; transform: translateY(24px); transition: opacity .7s cubic-bezier(.22,1,.36,1), transform .7s cubic-bezier(.22,1,.36,1); }
        .reveal.in { opacity: 1; transform: none; }

        /* FAQ */
        details > summary { list-style: none; }
        details > summary::-webkit-details-marker { display: none; }
        details[open] .faq-icon { transform: rotate(45deg); }
        details[open] summary .faq-title { color: #c2410c; }

        /* Stepper progress line */
        .step-line { background: linear-gradient(180deg, #fb923c, #f59e0b); }

        :focus-visible { outline: 2px solid #ea580c; outline-offset: 2px; }

        /* Custom scrollbar tipis untuk chips */
        #chips::-webkit-scrollbar { height: 4px; }
        #chips::-webkit-scrollbar-thumb { background: #fdba74; border-radius: 999px; }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation: none !important; transition: none !important; }
            .reveal { opacity: 1; transform: none; }
        }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-orange-50 via-amber-50/50 to-orange-100/70 text-stone-800 antialiased font-sans">

    <!-- NAVBAR -->
    <header id="nav" class="fixed inset-x-0 top-0 z-50 px-3 sm:px-6 pt-3 sm:pt-4 transition-all duration-300">
        <div id="nav-pill" class="mx-auto max-w-5xl rounded-full px-3 sm:px-4 py-2 flex items-center justify-between gap-2 bg-white/15 backdrop-blur-md ring-1 ring-white/25 transition-all duration-300">
            <!-- Brand -->
            <a href="{{ route('beranda') }}" class="flex items-center gap-2.5 pl-1 group shrink-0">
                <span class="relative w-9 h-9 rounded-full bg-gradient-to-br from-orange-400 via-orange-500 to-amber-600 flex items-center justify-center shadow-md shadow-orange-900/20 ring-2 ring-white/40 transition-transform duration-500 group-hover:rotate-12 group-hover:scale-105">
                    <img src="{{ asset('images/logosaja.png') }}" alt="Logo Jualin PCR" class="w-4.5 h-4.5 object-contain">
                </span>
                <span class="font-display text-base sm:text-lg font-extrabold text-white nav-text transition-colors tracking-tight">Jualin PCR</span>
            </a>

            <!-- Link Tengah (Desktop) -->
            <nav class="hidden md:flex items-center gap-1 rounded-full p-1 transition-colors" aria-label="Navigasi utama">
                <a href="#fitur" data-nav-section="fitur" class="nav-link px-3.5 py-1.5 rounded-full text-sm font-medium text-white/90 hover:bg-white/15 transition-all">Fitur</a>
                <a href="#cara-kerja" data-nav-section="cara-kerja" class="nav-link px-3.5 py-1.5 rounded-full text-sm font-medium text-white/90 hover:bg-white/15 transition-all">Cara kerja</a>
                <a href="#faq" data-nav-section="faq" class="nav-link px-3.5 py-1.5 rounded-full text-sm font-medium text-white/90 hover:bg-white/15 transition-all">Tanya jawab</a>
            </nav>

            <!-- Aksi Kanan -->
            <div class="flex items-center gap-1.5 sm:gap-2 shrink-0">
                @auth
                    <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('mahasiswa.dashboard') }}"
                       class="nav-cta shine px-4 sm:px-5 py-2 rounded-full bg-white text-orange-600 text-xs sm:text-sm font-bold shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="nav-login px-3.5 py-2 rounded-full text-xs sm:text-sm font-bold text-white hover:bg-white/15 transition-colors">
                        Masuk
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="nav-cta shine px-4 sm:px-5 py-2 rounded-full bg-white text-orange-600 text-xs sm:text-sm font-bold shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all">
                            Daftar
                        </a>
                    @endif
                @endauth

                <!-- Tombol Menu Mobile -->
                <button
                    type="button"
                    id="nav-mobile-toggle"
                    aria-label="Buka menu navigasi"
                    aria-expanded="false"
                    class="md:hidden w-9 h-9 rounded-full flex items-center justify-center text-white nav-text hover:bg-white/15 transition-colors cursor-pointer"
                >
                    <svg id="nav-icon-open" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7h16M4 12h16M4 17h16"/>
                    </svg>
                    <svg id="nav-icon-close" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Dropdown Menu Mobile -->
        <div id="nav-mobile-menu" class="md:hidden hidden mx-auto max-w-5xl mt-2 rounded-3xl bg-white/95 backdrop-blur-xl ring-1 ring-orange-200/70 shadow-xl shadow-orange-900/10 p-2 space-y-1">
            <a href="#fitur" class="mobile-nav-link block px-4 py-2.5 rounded-2xl text-sm font-semibold text-stone-700 hover:bg-orange-50 hover:text-orange-600 transition-colors">Fitur</a>
            <a href="#cara-kerja" class="mobile-nav-link block px-4 py-2.5 rounded-2xl text-sm font-semibold text-stone-700 hover:bg-orange-50 hover:text-orange-600 transition-colors">Cara kerja</a>
            <a href="#faq" class="mobile-nav-link block px-4 py-2.5 rounded-2xl text-sm font-semibold text-stone-700 hover:bg-orange-50 hover:text-orange-600 transition-colors">Tanya jawab</a>
        </div>
    </header>

    <main>
        <!-- HERO -->
        <section class="px-3 sm:px-5 pt-3">
            <div id="hero" class="relative overflow-hidden rounded-[2rem] sm:rounded-[2.5rem] bg-gradient-to-br from-orange-500 via-orange-500 to-amber-500 text-white grain">
                <!-- dot grid overlay -->
                <div class="pointer-events-none absolute inset-0 dots opacity-40"></div>
                <!-- glow mengikuti kursor -->
                <div id="glow" class="pointer-events-none absolute w-[520px] h-[520px] -translate-x-1/2 -translate-y-1/2 rounded-full bg-amber-200/40 blur-3xl transition-[left,top] duration-300 ease-out" style="left:70%;top:30%"></div>
                <div class="pointer-events-none absolute -bottom-32 -left-24 w-96 h-96 rounded-full bg-orange-700/30 blur-3xl"></div>
                <div class="pointer-events-none absolute -top-24 -right-20 w-80 h-80 rounded-full bg-amber-300/30 blur-3xl"></div>

                <div class="relative mx-auto max-w-6xl px-5 sm:px-8 pt-28 pb-14 sm:pt-36 sm:pb-20 grid lg:grid-cols-12 gap-10 items-center">
                    <div class="lg:col-span-6 hero-in">
                        <p class="inline-flex items-center gap-2 rounded-full bg-white/15 backdrop-blur px-3.5 py-1.5 text-xs font-semibold ring-1 ring-white/30">
                            <span class="relative flex w-2 h-2">
                                <span class="absolute inset-0 rounded-full bg-amber-200 animate-ping"></span>
                                <span class="relative w-2 h-2 rounded-full bg-amber-100"></span>
                            </span>
                            Khusus mahasiswa Politeknik Caltex Riau
                        </p>
                        <h1 class="font-display text-4xl sm:text-5xl lg:text-[3.6rem] font-extrabold leading-[1.02] tracking-tight mt-5">
                            Laptop, gadget, dan komponen praktikum <span class="relative inline-block">
                                <span class="relative z-10">dari sesama mahasiswa.</span>
                                <span class="absolute inset-x-0 bottom-1 h-3 bg-amber-300/40 -skew-x-6 rounded"></span>
                            </span>
                        </h1>
                        <p class="mt-5 text-base sm:text-lg text-orange-50/95 leading-relaxed max-w-lg">
                            Cari perangkat elektronik bekas yang sudah dicek admin, lalu ketemuan dan cek barangnya langsung di kampus.
                        </p>
                        <div class="mt-7 flex flex-wrap items-center gap-3">
                            @auth
                                <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('mahasiswa.dashboard') }}"
                                   class="shine px-7 py-3.5 rounded-full bg-white text-orange-600 font-bold shadow-xl shadow-orange-900/20 hover:-translate-y-0.5 hover:shadow-2xl transition-all">
                                    Buka dashboard
                                </a>
                            @else
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="shine px-7 py-3.5 rounded-full bg-white text-orange-600 font-bold shadow-xl shadow-orange-900/20 hover:-translate-y-0.5 hover:shadow-2xl transition-all">
                                        Daftar dengan email kampus
                                    </a>
                                @endif
                                <a href="{{ route('login') }}" class="px-7 py-3.5 rounded-full ring-2 ring-white/60 font-bold hover:bg-white/15 transition-colors">
                                    Sudah punya akun? Masuk
                                </a>
                            @endauth
                        </div>

                        <!-- mini stats -->
                        @php
                            $totalMahasiswaAktif = \App\Models\User::where('role', '!=', 'admin')
                                ->where(function ($q) {
                                    $q->whereNull('suspended_until')
                                      ->orWhere('suspended_until', '<=', now());
                                })
                                ->count();

                            $totalBarangDijual = \App\Models\Product::whereIn('status', ['tersedia', 'approved', 'terjual'])
                                ->orWhereIn('moderation_status', ['approved'])
                                ->count();
                        @endphp

                        <div class="mt-8 flex items-center gap-6 text-sm" id="hero-stats">
                            <div>
                                <p class="font-display text-2xl font-extrabold leading-none">
                                    <span class="stat-counter" data-target="{{ $totalMahasiswaAktif }}" data-plus-at-thousand="1">0</span>
                                </p>
                                <p class="text-xs text-orange-100/80 mt-1">Mahasiswa aktif</p>
                            </div>
                            <span class="h-8 w-px bg-white/25"></span>
                            <div>
                                <p class="font-display text-2xl font-extrabold leading-none">
                                    <span class="stat-counter" data-target="{{ $totalBarangDijual }}" data-plus-at-thousand="1">0</span>
                                </p>
                                <p class="text-xs text-orange-100/80 mt-1">Barang yang dijual</p>
                            </div>
                            <span class="h-8 w-px bg-white/25"></span>
                            <div>
                                <p class="font-display text-2xl font-extrabold leading-none">100%</p>
                                <p class="text-xs text-orange-100/80 mt-1">Dicek admin</p>
                            </div>
                        </div>
                    </div>

                    <!-- KATALOG INTERAKTIF -->
                    <div class="lg:col-span-6 hero-in relative">
                        <!-- floating chips -->
                        <div class="floaty absolute -top-4 -left-2 sm:-left-4 z-20 bg-white text-stone-800 rounded-2xl px-3 py-2 shadow-xl ring-1 ring-orange-100 text-xs font-semibold flex items-center gap-2" style="--rot:-6deg">
                            <span class="w-6 h-6 rounded-lg bg-emerald-100 text-emerald-600 flex items-center justify-center">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            </span>
                            Sudah diverifikasi
                        </div>
                        <div class="floaty absolute -bottom-4 -right-2 sm:-right-4 z-20 bg-orange-950 text-white rounded-2xl px-3 py-2 shadow-xl text-xs font-semibold flex items-center gap-2" style="--rot:4deg; animation-delay:-3s">
                            <span class="w-6 h-6 rounded-lg bg-white/10 text-amber-300 flex items-center justify-center">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </span>
                            COD di kampus
                        </div>

                        <div class="relative rounded-3xl bg-white/95 text-stone-800 shadow-2xl shadow-orange-900/30 p-4 sm:p-5 ring-1 ring-white/60 backdrop-blur">
                            <div class="flex items-center justify-between gap-2 mb-3">
                                <p class="text-sm font-bold">Contoh tampilan katalog</p>
                                <span class="text-[11px] font-semibold px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-700 flex items-center gap-1">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                    Dicek admin
                                </span>
                            </div>
                            <div id="chips" class="flex gap-2 overflow-x-auto pb-2 -mx-1 px-1" role="tablist" aria-label="Kategori elektronik"></div>
                            <div id="cards" class="grid grid-cols-2 gap-3 mt-2"></div>
                            <p class="text-[11px] text-stone-400 mt-3">Data di atas hanya ilustrasi, bukan barang yang dijual.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- TRUST STRIP -->
        <section class="mx-auto max-w-6xl px-4 sm:px-6 pt-8 pb-2">
            <div class="reveal flex flex-wrap items-center justify-center gap-x-8 gap-y-3 text-sm text-stone-500">
                <span class="flex items-center gap-2"><svg class="w-4 h-4 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>Barang dicek admin</span>
                <span class="flex items-center gap-2"><svg class="w-4 h-4 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>COD di area kampus</span>
                <span class="flex items-center gap-2"><svg class="w-4 h-4 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>Chat langsung penjual</span>
                <span class="flex items-center gap-2"><svg class="w-4 h-4 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M5.07 19h13.86c1.54 0 2.5-1.67 1.73-3L13.73 4c-.77-1.33-2.69-1.33-3.46 0L3.34 16c-.77 1.33.19 3 1.73 3z"/></svg>Lapor cepat</span>
            </div>
        </section>

        <!-- FITUR -->
        <section id="fitur" class="mx-auto max-w-6xl px-4 sm:px-6 py-16 sm:py-24">
            <div class="reveal max-w-2xl">
                <span class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-widest text-orange-600">
                    <span class="w-6 h-px bg-orange-500"></span> Fitur
                </span>
                <h2 class="font-display text-3xl sm:text-4xl font-extrabold tracking-tight text-stone-900 mt-2">Dibuat untuk cara mahasiswa jual beli.</h2>
                <p class="mt-3 text-stone-600 leading-relaxed">Setiap barang dicek dulu, transaksi terjadi di kampus, dan masalah bisa dilaporkan langsung ke admin.</p>
            </div>

            <div class="mt-10 grid grid-cols-1 md:grid-cols-6 gap-4">
                <!-- Besar -->
                <article class="reveal md:col-span-4 relative overflow-hidden rounded-3xl bg-gradient-to-br from-orange-500 via-orange-500 to-amber-500 text-white p-7 sm:p-9 min-h-[260px] group grain">
                    <div class="absolute inset-0 dots opacity-30"></div>
                    <div class="absolute -right-10 -bottom-10 w-56 h-56 rounded-full bg-white/15 transition-transform duration-700 group-hover:scale-125"></div>
                    <div class="absolute -top-16 -left-16 w-52 h-52 rounded-full bg-amber-300/20 blur-2xl"></div>
                    <div class="relative">
                        <span class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-white/15 ring-1 ring-white/30 transition-transform duration-500 group-hover:rotate-6">
                            <svg class="w-6 h-6 text-white/95" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        </span>
                        <h3 class="font-display text-2xl sm:text-3xl font-extrabold mt-5 leading-tight">Barang dicek admin sebelum tampil</h3>
                        <p class="mt-2 max-w-md text-orange-50/95 leading-relaxed">Unggahan baru menunggu persetujuan admin, jadi katalog hanya berisi barang yang sudah lolos pengecekan.</p>
                    </div>
                </article>

                <article class="reveal md:col-span-2 group rounded-3xl bg-white ring-1 ring-orange-100 p-6 hover:-translate-y-1 hover:shadow-xl hover:shadow-orange-200/50 transition-all">
                    <span class="w-11 h-11 rounded-2xl bg-orange-100 text-orange-600 flex items-center justify-center transition-transform duration-500 group-hover:-rotate-6 group-hover:scale-110">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </span>
                    <h3 class="font-display text-xl font-bold mt-4">COD di area kampus</h3>
                    <p class="text-sm text-stone-600 mt-1.5 leading-relaxed">Tentukan titik temu di sekitar PCR dan cek barangnya langsung.</p>
                </article>

                <article class="reveal md:col-span-2 group rounded-3xl bg-white ring-1 ring-orange-100 p-6 hover:-translate-y-1 hover:shadow-xl hover:shadow-orange-200/50 transition-all">
                    <span class="w-11 h-11 rounded-2xl bg-orange-100 text-orange-600 flex items-center justify-center transition-transform duration-500 group-hover:-rotate-6 group-hover:scale-110">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                    </span>
                    <h3 class="font-display text-xl font-bold mt-4">Chat dan video review</h3>
                    <p class="text-sm text-stone-600 mt-1.5 leading-relaxed">Tawar lewat chat, lihat kondisi asli barang lewat foto dan video.</p>
                </article>

                <article class="reveal md:col-span-2 group rounded-3xl bg-white ring-1 ring-orange-100 p-6 hover:-translate-y-1 hover:shadow-xl hover:shadow-orange-200/50 transition-all">
                    <span class="w-11 h-11 rounded-2xl bg-orange-100 text-orange-600 flex items-center justify-center transition-transform duration-500 group-hover:-rotate-6 group-hover:scale-110">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    </span>
                    <h3 class="font-display text-xl font-bold mt-4">Keranjang dan status barang</h3>
                    <p class="text-sm text-stone-600 mt-1.5 leading-relaxed">Simpan barang incaran dan pantau status persetujuan jualanmu.</p>
                </article>

                <article class="reveal md:col-span-2 group rounded-3xl bg-orange-950 text-white p-6 hover:-translate-y-1 hover:shadow-xl hover:shadow-orange-300/40 transition-all relative overflow-hidden">
                    <div class="absolute -right-8 -bottom-8 w-32 h-32 rounded-full bg-orange-500/20 blur-2xl transition-transform duration-700 group-hover:scale-125"></div>
                    <span class="relative w-11 h-11 rounded-2xl bg-white/10 text-amber-300 flex items-center justify-center transition-transform duration-500 group-hover:-rotate-6 group-hover:scale-110">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M5.07 19h13.86c1.54 0 2.5-1.67 1.73-3L13.73 4c-.77-1.33-2.69-1.33-3.46 0L3.34 16c-.77 1.33.19 3 1.73 3z"/></svg>
                    </span>
                    <h3 class="relative font-display text-xl font-bold mt-4">Laporkan yang bermasalah</h3>
                    <p class="relative text-sm text-orange-100/80 mt-1.5 leading-relaxed">Barang atau pengguna yang mencurigakan langsung ditindaklanjuti admin.</p>
                </article>
            </div>
        </section>

        <!-- CARA KERJA -->
        <section id="cara-kerja" class="mx-auto max-w-6xl px-4 sm:px-6 pb-16 sm:pb-24">
            <div class="reveal rounded-[2rem] bg-white ring-1 ring-orange-100 p-6 sm:p-10 grid lg:grid-cols-5 gap-8 items-stretch">
                <div class="lg:col-span-2">
                    <span class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-widest text-orange-600">
                        <span class="w-6 h-px bg-orange-500"></span> Cara kerja
                    </span>
                    <h2 class="font-display text-3xl font-extrabold tracking-tight text-stone-900 mt-2">Mulai dalam tiga langkah.</h2>
                    <p class="text-stone-600 mt-2 text-sm">Pakai akun mahasiswa PCR-mu. Pilih langkahnya untuk melihat detail.</p>
                    <div id="steps" class="relative mt-6 space-y-2 pl-1" role="tablist"></div>
                </div>
                <div id="step-panel" class="lg:col-span-3 relative overflow-hidden rounded-3xl bg-gradient-to-br from-orange-50 via-amber-50 to-orange-100 ring-1 ring-orange-200/70 p-7 sm:p-10 flex flex-col justify-center min-h-[280px]">
                    <div class="absolute inset-0 dots opacity-40"></div>
                </div>
            </div>
        </section>

        <!-- FAQ -->
        <section id="faq" class="mx-auto max-w-3xl px-4 sm:px-6 pb-16 sm:pb-24">
            <div class="reveal text-center">
                <span class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-widest text-orange-600 justify-center">
                    <span class="w-6 h-px bg-orange-500"></span> Tanya jawab <span class="w-6 h-px bg-orange-500"></span>
                </span>
                <h2 class="font-display text-3xl font-extrabold tracking-tight text-stone-900 mt-2">Pertanyaan yang sering muncul</h2>
            </div>
            <div class="mt-8 space-y-3">
                @php
                    $faqs = [
                        ['Siapa yang bisa daftar?', 'Mahasiswa PCR dengan email resmi kampus berakhiran pcr.ac.id.'],
                        ['Apakah semua barang langsung tampil?', 'Tidak. Setiap unggahan diverifikasi admin dulu sebelum masuk ke katalog.'],
                        ['Di mana transaksi dilakukan?', 'Penjual dan pembeli menyepakati titik temu di sekitar kampus, lalu barang dicek langsung saat serah terima.'],
                        ['Bagaimana kalau ada barang atau pengguna bermasalah?', 'Gunakan fitur laporan. Admin akan menindaklanjutinya.'],
                    ];
                @endphp
                @foreach ($faqs as $faq)
                    <details class="reveal group rounded-2xl bg-white ring-1 ring-orange-100 open:ring-orange-300 open:shadow-lg open:shadow-orange-100 transition-all">
                        <summary class="flex items-center justify-between gap-4 cursor-pointer px-5 py-4 font-semibold text-stone-900">
                            <span class="faq-title transition-colors">{{ $faq[0] }}</span>
                            <span class="faq-icon shrink-0 w-7 h-7 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center text-lg leading-none transition-transform duration-300 group-open:bg-orange-500 group-open:text-white">+</span>
                        </summary>
                        <p class="px-5 pb-5 -mt-1 text-sm text-stone-600 leading-relaxed">{{ $faq[1] }}</p>
                    </details>
                @endforeach
            </div>
        </section>

        <!-- CTA -->
        @guest
        <section class="px-3 sm:px-5 pb-6">
            <div class="reveal relative overflow-hidden mx-auto max-w-6xl rounded-[2rem] bg-gradient-to-r from-orange-500 via-orange-500 to-amber-500 text-white px-6 py-14 sm:py-20 text-center grain">
                <div class="absolute inset-0 dots opacity-30"></div>
                <div class="pointer-events-none absolute -top-24 -left-24 w-72 h-72 rounded-full bg-amber-300/25 blur-3xl"></div>
                <div class="pointer-events-none absolute -bottom-24 -right-24 w-72 h-72 rounded-full bg-orange-700/30 blur-3xl"></div>
                <div class="relative">
                    <h2 class="font-display text-3xl sm:text-4xl font-extrabold tracking-tight max-w-2xl mx-auto">Ada laptop atau gadget yang sudah tidak terpakai?</h2>
                    <p class="mt-3 text-orange-50/95 max-w-lg mx-auto">Unggah, tunggu persetujuan admin, lalu temui pembelinya di kampus.</p>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="shine inline-block mt-8 px-8 py-3.5 rounded-full bg-white text-orange-600 font-bold shadow-xl hover:-translate-y-0.5 hover:shadow-2xl transition-all">
                            Buat akun
                        </a>
                    @endif
                </div>
            </div>
        </section>
        @endguest
    </main>

    <!-- FOOTER -->
    <footer class="mx-auto max-w-6xl px-4 sm:px-6 py-10 flex flex-col sm:flex-row items-center justify-between gap-4 text-sm text-stone-500 border-t border-orange-100 mt-6">
        <div class="flex items-center gap-2.5">
            <span class="w-8 h-8 rounded-xl bg-gradient-to-br from-orange-400 to-amber-600 flex items-center justify-center shadow-md shadow-orange-500/20">
                <img src="{{ asset('images/logosaja.png') }}" alt="Logo Jualin PCR" class="w-4 h-4 object-contain">
            </span>
            <p class="font-semibold text-stone-700">&copy; {{ date('Y') }} Jualin PCR</p>
        </div>
        <div class="flex items-center gap-5">
            <a href="{{ route('login') }}" class="hover:text-orange-600 transition-colors">Masuk</a>
            @if (Route::has('register'))
                <a href="{{ route('register') }}" class="hover:text-orange-600 transition-colors">Daftar</a>
            @endif
        </div>
    </footer>

    <script>
        // Navbar
        const nav = document.getElementById('nav');
        const navPill = document.getElementById('nav-pill');
        const navLinks = Array.from(document.querySelectorAll('.nav-link'));
        const navCtas = Array.from(document.querySelectorAll('.nav-cta'));
        const navLogin = document.querySelector('.nav-login');
        const mobileToggle = document.getElementById('nav-mobile-toggle');
        const mobileMenu = document.getElementById('nav-mobile-menu');
        const iconOpen = document.getElementById('nav-icon-open');
        const iconClose = document.getElementById('nav-icon-close');

        const sectionIds = ['fitur', 'cara-kerja', 'faq'];
        let activeSection = null;

        function updateNavStyle() {
            const solid = window.scrollY > 40;

            nav.classList.toggle('pt-2.5', solid);
            nav.classList.toggle('sm:pt-3', solid);

            navPill.classList.toggle('bg-white/15', !solid);
            navPill.classList.toggle('ring-white/25', !solid);
            navPill.classList.toggle('bg-white/85', solid);
            navPill.classList.toggle('backdrop-blur-xl', solid);
            navPill.classList.toggle('ring-orange-200/80', solid);
            navPill.classList.toggle('shadow-lg', solid);
            navPill.classList.toggle('shadow-orange-900/10', solid);

            nav.querySelectorAll('.nav-text').forEach(el => {
                el.classList.toggle('text-white', !solid);
                el.classList.toggle('text-orange-600', solid);
            });

            if (navLogin) {
                navLogin.classList.toggle('text-white', !solid);
                navLogin.classList.toggle('hover:bg-white/15', !solid);
                navLogin.classList.toggle('text-stone-700', solid);
                navLogin.classList.toggle('hover:bg-orange-50', solid);
                navLogin.classList.toggle('hover:text-orange-600', solid);
            }

            navCtas.forEach(el => {
                el.classList.toggle('bg-white', !solid);
                el.classList.toggle('text-orange-600', !solid);
                el.classList.toggle('bg-gradient-to-r', solid);
                el.classList.toggle('from-orange-500', solid);
                el.classList.toggle('to-amber-500', solid);
                el.classList.toggle('text-white', solid);
            });

            navLinks.forEach(el => {
                const isActive = el.dataset.navSection === activeSection;
                el.classList.remove(
                    'text-white/90', 'hover:bg-white/15', 'bg-white/25', 'text-white',
                    'text-stone-600', 'hover:bg-orange-50', 'hover:text-orange-600',
                    'bg-orange-100/90', 'text-orange-700', 'font-semibold'
                );

                if (!solid) {
                    if (isActive) {
                        el.classList.add('bg-white/25', 'text-white', 'font-semibold');
                    } else {
                        el.classList.add('text-white/90', 'hover:bg-white/15');
                    }
                } else {
                    if (isActive) {
                        el.classList.add('bg-orange-100/90', 'text-orange-700', 'font-semibold');
                    } else {
                        el.classList.add('text-stone-600', 'hover:bg-orange-50', 'hover:text-orange-600');
                    }
                }
            });
        }

        function detectActiveSection() {
            const scrollPos = window.scrollY + 140;
            let current = null;
            sectionIds.forEach(id => {
                const sec = document.getElementById(id);
                if (sec && sec.offsetTop <= scrollPos) {
                    current = id;
                }
            });
            activeSection = current;
            updateNavStyle();
        }

        detectActiveSection();
        window.addEventListener('scroll', detectActiveSection, { passive: true });

        // Toggle menu mobile
        if (mobileToggle && mobileMenu) {
            const setMobileMenu = (open) => {
                mobileMenu.classList.toggle('hidden', !open);
                mobileToggle.setAttribute('aria-expanded', String(open));
                iconOpen?.classList.toggle('hidden', open);
                iconClose?.classList.toggle('hidden', !open);
            };

            mobileToggle.addEventListener('click', () => {
                const isOpen = !mobileMenu.classList.contains('hidden');
                setMobileMenu(!isOpen);
            });

            mobileMenu.querySelectorAll('.mobile-nav-link').forEach(link => {
                link.addEventListener('click', () => setMobileMenu(false));
            });

            document.addEventListener('click', e => {
                if (!nav.contains(e.target)) setMobileMenu(false);
            });
        }

        // Glow kursor hero
        const hero = document.getElementById('hero'), glow = document.getElementById('glow');
        hero.addEventListener('pointermove', e => {
            const r = hero.getBoundingClientRect();
            glow.style.left = (e.clientX - r.left) + 'px';
            glow.style.top  = (e.clientY - r.top)  + 'px';
        });

        // Katalog contoh
        const catalog = {
            'Laptop': [['Laptop 14 inci, RAM 8 GB', 'Rp 3.200.000', 'Baik'], ['Laptop gaming bekas 1 tahun', 'Rp 6.800.000', 'Sangat baik']],
            'HP & Gadget': [['Smartphone 128 GB', 'Rp 2.100.000', 'Baik'], ['Tablet untuk catatan kuliah', 'Rp 1.700.000', 'Baik']],
            'Mikrokontroler': [['Paket Arduino Uno + sensor', 'Rp 180.000', 'Lengkap'], ['Raspberry Pi 4 (4 GB)', 'Rp 950.000', 'Baik']],
            'Jaringan': [['Router untuk praktikum jaringan', 'Rp 250.000', 'Baik'], ['Switch 8 port', 'Rp 320.000', 'Baik']],
            'Periferal': [['Keyboard mekanikal', 'Rp 350.000', 'Baik'], ['Mouse nirkabel', 'Rp 90.000', 'Baik']]
        };
        const chips = document.getElementById('chips'), cards = document.getElementById('cards');
        const icon = '<svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>';
        const check = '<svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>';
        function showCat(name) {
            chips.querySelectorAll('button').forEach(b => {
                const on = b.dataset.cat === name;
                b.setAttribute('aria-selected', on);
                b.className = 'shrink-0 px-3.5 py-1.5 rounded-full text-sm font-semibold transition-all ' +
                    (on ? 'bg-gradient-to-r from-orange-500 to-amber-500 text-white shadow-md shadow-orange-300/50'
                        : 'bg-orange-50 text-orange-700 hover:bg-orange-100');
            });
            cards.innerHTML = catalog[name].map(([n, p, k]) => `
                <div class="swap-in tilt rounded-2xl bg-gradient-to-br from-orange-50 to-amber-50 ring-1 ring-orange-100 p-3.5 transition-transform duration-150 will-change-transform relative">
                    <div class="h-20 rounded-xl bg-gradient-to-br from-orange-200 to-amber-200 text-orange-600 flex items-center justify-center relative overflow-hidden">
                        <div class="absolute inset-0 dots opacity-40"></div>
                        <span class="relative">${icon}</span>
                    </div>
                    <p class="text-sm font-semibold mt-3 leading-snug min-h-[2.5rem]">${n}</p>
                    <div class="flex items-center justify-between mt-2">
                        <span class="font-display font-extrabold text-orange-600">${p}</span>
                        <span class="text-[11px] font-medium text-stone-500 inline-flex items-center gap-1">
                            <span class="w-4 h-4 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center">${check}</span>${k}
                        </span>
                    </div>
                </div>`).join('');
        }
        Object.keys(catalog).forEach(name => {
            const b = document.createElement('button');
            b.type = 'button'; b.dataset.cat = name; b.textContent = name; b.setAttribute('role', 'tab');
            b.addEventListener('click', () => showCat(name));
            chips.appendChild(b);
        });
        showCat('Laptop');

        // Tilt kartu
        cards.addEventListener('pointermove', e => {
            const c = e.target.closest('.tilt'); if (!c) return;
            const r = c.getBoundingClientRect();
            const x = (e.clientX - r.left) / r.width - .5, y = (e.clientY - r.top) / r.height - .5;
            c.style.transform = `perspective(600px) rotateY(${x * 8}deg) rotateX(${-y * 8}deg)`;
        });
        cards.addEventListener('pointerout', e => { const c = e.target.closest('.tilt'); if (c) c.style.transform = ''; });

        // Stepper
        const steps = [
            ['Daftar dan masuk', 'Buat akun dengan email resmi PCR, lalu masuk ke dashboard mahasiswa.'],
            ['Jelajahi atau unggah barang', 'Cari perangkat yang kamu butuhkan, atau unggah barangmu lengkap dengan foto dan video review. Admin akan memeriksanya sebelum tampil.'],
            ['Chat dan ketemuan di kampus', 'Hubungi penjual lewat chat, sepakati jadwal dan titik temu, lalu cek barang langsung saat serah terima.']
        ];
        const stepsEl = document.getElementById('steps'), panel = document.getElementById('step-panel');
        function showStep(i) {
            stepsEl.querySelectorAll('button').forEach((b, idx) => {
                const on = idx === i;
                b.setAttribute('aria-selected', on);
                b.className = 'group relative w-full text-left flex items-center gap-3 rounded-2xl px-4 py-3 transition-all ' +
                    (on ? 'bg-gradient-to-r from-orange-500 to-amber-500 text-white shadow-lg shadow-orange-200'
                        : 'bg-orange-50/60 hover:bg-orange-100 text-stone-700');
            });
            panel.innerHTML = `<div class="swap-in relative">
                <span class="font-display text-8xl font-extrabold text-orange-300/70 leading-none select-none">${i + 1}</span>
                <h3 class="font-display text-2xl sm:text-3xl font-extrabold mt-2 text-stone-900">${steps[i][0]}</h3>
                <p class="mt-2 text-stone-600 leading-relaxed max-w-md">${steps[i][1]}</p>
            </div>`;
        }
        steps.forEach((s, i) => {
            const b = document.createElement('button');
            b.type = 'button'; b.setAttribute('role', 'tab');
            b.innerHTML = `<span class="w-8 h-8 shrink-0 rounded-full bg-white/90 text-orange-600 text-sm font-extrabold flex items-center justify-center shadow-sm">${i + 1}</span><span class="font-semibold">${s[0]}</span>`;
            b.addEventListener('click', () => showStep(i));
            stepsEl.appendChild(b);
        });
        showStep(0);

        // Reveal on scroll
        const io = new IntersectionObserver((entries) => {
            entries.forEach(en => {
                if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
        document.querySelectorAll('.reveal').forEach(el => io.observe(el));

        // Kalkulasi & animasi count-up statistik hero
        function formatStatNumber(val) {
            return new Intl.NumberFormat('id-ID').format(Math.floor(val));
        }

        document.querySelectorAll('.stat-counter').forEach(el => {
            const target = Number(el.dataset.target || 0);
            const plusAtThousand = el.dataset.plusAtThousand === '1';
            const baseSuffix = el.dataset.suffix || '';
            const finalSuffix = plusAtThousand && target >= 1000 ? '+' : baseSuffix;
            const duration = 900;
            const startTime = performance.now();

            if (target <= 0) {
                el.textContent = '0' + baseSuffix;
                return;
            }

            function tick(now) {
                const progress = Math.min((now - startTime) / duration, 1);
                const eased = 1 - Math.pow(1 - progress, 3);
                const current = Math.round(eased * target);
                const activeSuffix = plusAtThousand && current >= 1000 ? '+' : baseSuffix;
                el.textContent = formatStatNumber(current) + activeSuffix;
                if (progress < 1) {
                    requestAnimationFrame(tick);
                } else {
                    el.textContent = formatStatNumber(target) + finalSuffix;
                }
            }

            requestAnimationFrame(tick);
        });
    </script>
</body>
</html>