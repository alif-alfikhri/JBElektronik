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
        @keyframes rise { from { opacity: 0; transform: translateY(14px); } to { opacity: 1; transform: none; } }
        @keyframes swap { from { opacity: 0; transform: translateY(8px) scale(.98); } to { opacity: 1; transform: none; } }
        .hero-in > * { animation: rise .6s cubic-bezier(.22,1,.36,1) both; }
        .hero-in > *:nth-child(2) { animation-delay: .08s; }
        .hero-in > *:nth-child(3) { animation-delay: .16s; }
        .hero-in > *:nth-child(4) { animation-delay: .24s; }
        .swap-in { animation: swap .35s cubic-bezier(.22,1,.36,1) both; }
        details > summary { list-style: none; }
        details > summary::-webkit-details-marker { display: none; }
        details[open] .faq-icon { transform: rotate(45deg); }
        :focus-visible { outline: 2px solid #ea580c; outline-offset: 2px; }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation: none !important; transition: none !important; }
        }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-orange-50 via-amber-50/50 to-orange-100/70 text-stone-800 antialiased font-sans">

    <!-- NAVBAR: melayang, berubah jadi kaca saat di-scroll -->
    <header id="nav" class="fixed inset-x-0 top-0 z-50 transition-all duration-300">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 py-3 flex items-center justify-between gap-3">
            <a href="{{ route('beranda') }}" class="flex items-center gap-2.5 group">
                <span class="w-10 h-10 rounded-2xl bg-gradient-to-br from-orange-400 via-orange-500 to-amber-600 flex items-center justify-center shadow-lg shadow-orange-500/30 transition-transform group-hover:rotate-6">
                    <img src="{{ asset('images/logosaja.png') }}" alt="Logo Jualin PCR" class="w-5 h-5 object-contain">
                </span>
                <span class="font-display text-lg font-extrabold text-white nav-text transition-colors">Jualin PCR</span>
            </a>

            <nav class="flex items-center gap-1 sm:gap-2">
                <a href="#fitur" class="hidden md:inline-flex px-3.5 py-2 rounded-full text-sm font-medium text-white/90 nav-link hover:bg-white/15 transition-colors">Fitur</a>
                <a href="#cara-kerja" class="hidden md:inline-flex px-3.5 py-2 rounded-full text-sm font-medium text-white/90 nav-link hover:bg-white/15 transition-colors">Cara kerja</a>
                <a href="#faq" class="hidden md:inline-flex px-3.5 py-2 rounded-full text-sm font-medium text-white/90 nav-link hover:bg-white/15 transition-colors">Tanya jawab</a>
                @auth
                    <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('mahasiswa.dashboard') }}"
                       class="px-5 py-2.5 rounded-full bg-white text-orange-600 text-sm font-bold shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all">
                        Buka dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2.5 rounded-full text-sm font-bold text-white nav-text hover:bg-white/15 transition-colors">Masuk</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="px-5 py-2.5 rounded-full bg-white text-orange-600 text-sm font-bold shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all">
                            Daftar gratis
                        </a>
                    @endif
                @endauth
            </nav>
        </div>
    </header>

    <main>
        <!-- HERO -->
        <section class="px-3 sm:px-5 pt-3">
            <div id="hero" class="relative overflow-hidden rounded-[2rem] sm:rounded-[2.5rem] bg-gradient-to-br from-orange-500 via-orange-500 to-amber-500 text-white">
                <!-- sorotan yang mengikuti kursor -->
                <div id="glow" class="pointer-events-none absolute w-[520px] h-[520px] -translate-x-1/2 -translate-y-1/2 rounded-full bg-amber-200/40 blur-3xl transition-[left,top] duration-300 ease-out" style="left:70%;top:30%"></div>
                <div class="pointer-events-none absolute -bottom-32 -left-24 w-96 h-96 rounded-full bg-orange-700/30 blur-3xl"></div>

                <div class="relative mx-auto max-w-6xl px-5 sm:px-8 pt-28 pb-14 sm:pt-36 sm:pb-20 grid lg:grid-cols-12 gap-10 items-center">
                    <div class="lg:col-span-6 hero-in">
                        <p class="inline-flex items-center gap-2 rounded-full bg-white/15 backdrop-blur px-3.5 py-1.5 text-xs font-semibold ring-1 ring-white/30">
                            <span class="relative flex w-2 h-2"><span class="absolute inset-0 rounded-full bg-amber-200 animate-ping"></span><span class="relative w-2 h-2 rounded-full bg-amber-100"></span></span>
                            Khusus mahasiswa Politeknik Caltex Riau
                        </p>
                        <h1 class="font-display text-4xl sm:text-5xl lg:text-6xl font-extrabold leading-[1.05] tracking-tight mt-5">
                            Laptop, gadget, dan komponen praktikum dari sesama mahasiswa.
                        </h1>
                        <p class="mt-5 text-base sm:text-lg text-orange-50/95 leading-relaxed max-w-lg">
                            Cari perangkat elektronik bekas yang sudah dicek admin, lalu ketemuan dan cek barangnya langsung di kampus.
                        </p>
                        <div class="mt-7 flex flex-wrap items-center gap-3">
                            @auth
                                <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('mahasiswa.dashboard') }}"
                                   class="px-7 py-3.5 rounded-full bg-white text-orange-600 font-bold shadow-xl shadow-orange-900/20 hover:-translate-y-0.5 hover:shadow-2xl transition-all">
                                    Buka dashboard
                                </a>
                            @else
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="px-7 py-3.5 rounded-full bg-white text-orange-600 font-bold shadow-xl shadow-orange-900/20 hover:-translate-y-0.5 hover:shadow-2xl transition-all">
                                        Daftar dengan email kampus
                                    </a>
                                @endif
                                <a href="{{ route('login') }}" class="px-7 py-3.5 rounded-full ring-2 ring-white/60 font-bold hover:bg-white/15 transition-colors">
                                    Sudah punya akun? Masuk
                                </a>
                            @endauth
                        </div>
                    </div>

                    <!-- KATALOG INTERAKTIF -->
                    <div class="lg:col-span-6 hero-in">
                        <div class="rounded-3xl bg-white/95 text-stone-800 shadow-2xl shadow-orange-900/30 p-4 sm:p-5 ring-1 ring-white/60">
                            <div class="flex items-center justify-between gap-2 mb-3">
                                <p class="text-sm font-bold">Contoh tampilan katalog</p>
                                <span class="text-[11px] font-semibold px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-700">Dicek admin</span>
                            </div>
                            <div id="chips" class="flex gap-2 overflow-x-auto pb-2 -mx-1 px-1" role="tablist" aria-label="Kategori elektronik"></div>
                            <div id="cards" class="grid grid-cols-2 gap-3 mt-2"></div>
                            <p class="text-[11px] text-stone-400 mt-3">Data di atas hanya ilustrasi, bukan barang yang dijual.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- FITUR: bento -->
        <section id="fitur" class="mx-auto max-w-6xl px-4 sm:px-6 py-16 sm:py-24">
            <div class="max-w-2xl">
                <h2 class="font-display text-3xl sm:text-4xl font-extrabold tracking-tight text-stone-900">Dibuat untuk cara mahasiswa jual beli.</h2>
                <p class="mt-3 text-stone-600 leading-relaxed">Setiap barang dicek dulu, transaksi terjadi di kampus, dan masalah bisa dilaporkan langsung ke admin.</p>
            </div>

            <div class="mt-10 grid grid-cols-1 md:grid-cols-6 gap-4">
                <!-- Besar, gradasi -->
                <article class="md:col-span-4 relative overflow-hidden rounded-3xl bg-gradient-to-br from-orange-500 via-orange-500 to-amber-500 text-white p-7 sm:p-9 min-h-[240px] group">
                    <div class="absolute -right-10 -bottom-10 w-56 h-56 rounded-full bg-white/15 transition-transform duration-500 group-hover:scale-125"></div>
                    <svg class="w-10 h-10 text-white/90" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    <h3 class="relative font-display text-2xl sm:text-3xl font-extrabold mt-5">Barang dicek admin sebelum tampil</h3>
                    <p class="relative mt-2 max-w-md text-orange-50/95 leading-relaxed">Unggahan baru menunggu persetujuan admin, jadi katalog hanya berisi barang yang sudah lolos pengecekan.</p>
                </article>

                <article class="md:col-span-2 rounded-3xl bg-white ring-1 ring-orange-100 p-6 hover:-translate-y-1 hover:shadow-xl hover:shadow-orange-200/50 transition-all">
                    <span class="w-11 h-11 rounded-2xl bg-orange-100 text-orange-600 flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </span>
                    <h3 class="font-display text-xl font-bold mt-4">COD di area kampus</h3>
                    <p class="text-sm text-stone-600 mt-1.5 leading-relaxed">Tentukan titik temu di sekitar PCR dan cek barangnya langsung.</p>
                </article>

                <article class="md:col-span-2 rounded-3xl bg-white ring-1 ring-orange-100 p-6 hover:-translate-y-1 hover:shadow-xl hover:shadow-orange-200/50 transition-all">
                    <span class="w-11 h-11 rounded-2xl bg-orange-100 text-orange-600 flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                    </span>
                    <h3 class="font-display text-xl font-bold mt-4">Chat dan video review</h3>
                    <p class="text-sm text-stone-600 mt-1.5 leading-relaxed">Tawar lewat chat, lihat kondisi asli barang lewat foto dan video.</p>
                </article>

                <article class="md:col-span-2 rounded-3xl bg-white ring-1 ring-orange-100 p-6 hover:-translate-y-1 hover:shadow-xl hover:shadow-orange-200/50 transition-all">
                    <span class="w-11 h-11 rounded-2xl bg-orange-100 text-orange-600 flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    </span>
                    <h3 class="font-display text-xl font-bold mt-4">Keranjang dan status barang</h3>
                    <p class="text-sm text-stone-600 mt-1.5 leading-relaxed">Simpan barang incaran dan pantau status persetujuan jualanmu.</p>
                </article>

                <article class="md:col-span-2 rounded-3xl bg-orange-950 text-white p-6 hover:-translate-y-1 hover:shadow-xl hover:shadow-orange-300/40 transition-all">
                    <span class="w-11 h-11 rounded-2xl bg-white/10 text-amber-300 flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M5.07 19h13.86c1.54 0 2.5-1.67 1.73-3L13.73 4c-.77-1.33-2.69-1.33-3.46 0L3.34 16c-.77 1.33.19 3 1.73 3z"/></svg>
                    </span>
                    <h3 class="font-display text-xl font-bold mt-4">Laporkan yang bermasalah</h3>
                    <p class="text-sm text-orange-100/80 mt-1.5 leading-relaxed">Barang atau pengguna yang mencurigakan langsung ditindaklanjuti admin.</p>
                </article>
            </div>
        </section>

        <!-- CARA KERJA: stepper interaktif -->
        <section id="cara-kerja" class="mx-auto max-w-6xl px-4 sm:px-6 pb-16 sm:pb-24">
            <div class="rounded-[2rem] bg-white ring-1 ring-orange-100 p-6 sm:p-10 grid lg:grid-cols-5 gap-8 items-stretch">
                <div class="lg:col-span-2">
                    <h2 class="font-display text-3xl font-extrabold tracking-tight text-stone-900">Mulai dalam tiga langkah.</h2>
                    <p class="text-stone-600 mt-2 text-sm">Pakai akun mahasiswa PCR-mu. Pilih langkahnya untuk melihat detail.</p>
                    <div id="steps" class="mt-6 space-y-2" role="tablist"></div>
                </div>
                <div id="step-panel" class="lg:col-span-3 relative overflow-hidden rounded-3xl bg-gradient-to-br from-orange-50 via-amber-50 to-orange-100 ring-1 ring-orange-200/70 p-7 sm:p-10 flex flex-col justify-center min-h-[260px]"></div>
            </div>
        </section>

        <!-- FAQ -->
        <section id="faq" class="mx-auto max-w-3xl px-4 sm:px-6 pb-16 sm:pb-24">
            <h2 class="font-display text-3xl font-extrabold tracking-tight text-stone-900 text-center">Pertanyaan yang sering muncul</h2>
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
                    <details class="group rounded-2xl bg-white ring-1 ring-orange-100 open:ring-orange-300 open:shadow-lg open:shadow-orange-100 transition-all">
                        <summary class="flex items-center justify-between gap-4 cursor-pointer px-5 py-4 font-semibold text-stone-900">
                            {{ $faq[0] }}
                            <span class="faq-icon shrink-0 w-7 h-7 rounded-full bg-orange-100 text-orange-600 flex items-center justify-center text-lg leading-none transition-transform">+</span>
                        </summary>
                        <p class="px-5 pb-5 -mt-1 text-sm text-stone-600 leading-relaxed">{{ $faq[1] }}</p>
                    </details>
                @endforeach
            </div>
        </section>

        <!-- CTA -->
        @guest
        <section class="px-3 sm:px-5 pb-6">
            <div class="mx-auto max-w-6xl rounded-[2rem] bg-gradient-to-r from-orange-500 via-orange-500 to-amber-500 text-white px-6 py-12 sm:py-16 text-center">
                <h2 class="font-display text-3xl sm:text-4xl font-extrabold tracking-tight">Ada laptop atau gadget yang sudah tidak terpakai?</h2>
                <p class="mt-3 text-orange-50/95">Unggah, tunggu persetujuan admin, lalu temui pembelinya di kampus.</p>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="inline-block mt-7 px-8 py-3.5 rounded-full bg-white text-orange-600 font-bold shadow-xl hover:-translate-y-0.5 transition-all">Buat akun</a>
                @endif
            </div>
        </section>
        @endguest
    </main>

    <footer class="mx-auto max-w-6xl px-4 sm:px-6 py-8 flex flex-col sm:flex-row items-center justify-between gap-3 text-sm text-stone-500">
        <p class="font-semibold text-stone-700">&copy; {{ date('Y') }} Jualin PCR</p>
        <div class="flex items-center gap-5">
            <a href="{{ route('login') }}" class="hover:text-orange-600 transition-colors">Masuk</a>
            @if (Route::has('register'))
                <a href="{{ route('register') }}" class="hover:text-orange-600 transition-colors">Daftar</a>
            @endif
        </div>
    </footer>

    <script>
        // Navbar: transparan di atas hero, kaca putih setelah scroll
        const nav = document.getElementById('nav');
        const onScroll = () => {
            const solid = window.scrollY > 40;
            nav.classList.toggle('bg-white/85', solid);
            nav.classList.toggle('backdrop-blur-lg', solid);
            nav.classList.toggle('shadow-sm', solid);
            nav.querySelectorAll('.nav-text').forEach(el => {
                el.classList.toggle('text-white', !solid);
                el.classList.toggle('text-orange-600', solid);
            });
            nav.querySelectorAll('.nav-link').forEach(el => {
                el.classList.toggle('text-white/90', !solid);
                el.classList.toggle('text-stone-600', solid);
            });
        };
        onScroll();
        window.addEventListener('scroll', onScroll, { passive: true });

        // Sorotan hero mengikuti kursor
        const hero = document.getElementById('hero'), glow = document.getElementById('glow');
        hero.addEventListener('pointermove', e => {
            const r = hero.getBoundingClientRect();
            glow.style.left = (e.clientX - r.left) + 'px';
            glow.style.top = (e.clientY - r.top) + 'px';
        });

        // Katalog contoh (ilustrasi)
        const catalog = {
            'Laptop': [['Laptop 14 inci, RAM 8 GB', 'Rp 3.200.000', 'Baik'], ['Laptop gaming bekas 1 tahun', 'Rp 6.800.000', 'Sangat baik']],
            'HP & Gadget': [['Smartphone 128 GB', 'Rp 2.100.000', 'Baik'], ['Tablet untuk catatan kuliah', 'Rp 1.700.000', 'Baik']],
            'Mikrokontroler': [['Paket Arduino Uno + sensor', 'Rp 180.000', 'Lengkap'], ['Raspberry Pi 4 (4 GB)', 'Rp 950.000', 'Baik']],
            'Jaringan': [['Router untuk praktikum jaringan', 'Rp 250.000', 'Baik'], ['Switch 8 port', 'Rp 320.000', 'Baik']],
            'Periferal': [['Keyboard mekanikal', 'Rp 350.000', 'Baik'], ['Mouse nirkabel', 'Rp 90.000', 'Baik']]
        };
        const chips = document.getElementById('chips'), cards = document.getElementById('cards');
        const icon = '<svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>';
        function showCat(name) {
            chips.querySelectorAll('button').forEach(b => {
                const on = b.dataset.cat === name;
                b.setAttribute('aria-selected', on);
                b.className = 'shrink-0 px-3.5 py-1.5 rounded-full text-sm font-semibold transition-all ' +
                    (on ? 'bg-gradient-to-r from-orange-500 to-amber-500 text-white shadow-md shadow-orange-300/50' : 'bg-orange-50 text-orange-700 hover:bg-orange-100');
            });
            cards.innerHTML = catalog[name].map(([n, p, k]) => `
                <div class="swap-in tilt rounded-2xl bg-gradient-to-br from-orange-50 to-amber-50 ring-1 ring-orange-100 p-3.5 transition-transform duration-150 will-change-transform">
                    <div class="h-20 rounded-xl bg-gradient-to-br from-orange-200 to-amber-200 text-orange-600 flex items-center justify-center">${icon}</div>
                    <p class="text-sm font-semibold mt-3 leading-snug min-h-[2.5rem]">${n}</p>
                    <div class="flex items-center justify-between mt-2">
                        <span class="font-display font-extrabold text-orange-600">${p}</span>
                        <span class="text-[11px] font-medium text-stone-500">${k}</span>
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

        // Efek miring halus pada kartu saat kursor bergerak
        cards.addEventListener('pointermove', e => {
            const c = e.target.closest('.tilt'); if (!c) return;
            const r = c.getBoundingClientRect();
            const x = (e.clientX - r.left) / r.width - .5, y = (e.clientY - r.top) / r.height - .5;
            c.style.transform = `perspective(600px) rotateY(${x * 8}deg) rotateX(${-y * 8}deg)`;
        });
        cards.addEventListener('pointerout', e => { const c = e.target.closest('.tilt'); if (c) c.style.transform = ''; });

        // Stepper cara kerja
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
                b.className = 'w-full text-left flex items-center gap-3 rounded-2xl px-4 py-3 transition-all ' +
                    (on ? 'bg-gradient-to-r from-orange-500 to-amber-500 text-white shadow-lg shadow-orange-200' : 'bg-orange-50/60 hover:bg-orange-100 text-stone-700');
            });
            panel.innerHTML = `<div class="swap-in">
                <span class="font-display text-7xl font-extrabold text-orange-300/70 leading-none">${i + 1}</span>
                <h3 class="font-display text-2xl font-extrabold mt-3 text-stone-900">${steps[i][0]}</h3>
                <p class="mt-2 text-stone-600 leading-relaxed max-w-md">${steps[i][1]}</p></div>`;
        }
        steps.forEach((s, i) => {
            const b = document.createElement('button');
            b.type = 'button'; b.setAttribute('role', 'tab');
            b.innerHTML = `<span class="w-8 h-8 shrink-0 rounded-full bg-white/80 text-orange-600 text-sm font-extrabold flex items-center justify-center">${i + 1}</span><span class="font-semibold">${s[0]}</span>`;
            b.addEventListener('click', () => showStep(i));
            stepsEl.appendChild(b);
        });
        showStep(0);
    </script>
</body>
</html>