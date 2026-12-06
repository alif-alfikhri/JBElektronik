<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jualin PCR - Marketplace Elektronik Mahasiswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        html {
            scroll-behavior: smooth;
        }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-orange-50/75 via-amber-50/35 to-orange-100/55 flex flex-col antialiased text-gray-800">

    <!-- Navbar Beranda (Gaya Kapsul Selaras Dashboard Mahasiswa) -->
    <header class="sticky top-0 z-40 bg-transparent py-3.5">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-5xl mx-auto flex items-center justify-between gap-3">
                <!-- Lingkaran Logo -->
                <a href="{{ route('beranda') }}" class="flex items-center gap-3 group">
                    <div class="w-11 h-11 rounded-full bg-gradient-to-br from-orange-400 via-orange-500 to-amber-600 flex items-center justify-center shadow-md ring-2 ring-orange-200/70 transition-transform group-hover:scale-105">
                        <img src="{{ asset('images/logosaja.png') }}" alt="Logo Jualin PCR" class="w-6 h-6 object-contain">
                    </div>
                    <div>
                        <span class="block text-base font-extrabold bg-gradient-to-r from-orange-500 via-amber-500 to-orange-600 bg-clip-text text-transparent leading-tight">
                            Jualin PCR
                        </span>
                        <span class="block text-[11px] font-medium text-gray-500">
                            Marketplace Mahasiswa
                        </span>
                    </div>
                </a>

                <!-- Kapsul Navigasi & Tombol Auth -->
                <div class="bg-white/95 backdrop-blur-xs border border-orange-200/80 rounded-full shadow-sm px-2.5 py-1.5 flex items-center gap-1.5 sm:gap-2">
                    <a href="#tentang-sistem" class="hidden md:inline-block px-3.5 py-1.5 rounded-full text-xs font-semibold text-gray-600 hover:text-orange-600 hover:bg-orange-50 transition-colors">
                        Tentang Sistem
                    </a>
                    <a href="#cara-kerja" class="hidden md:inline-block px-3.5 py-1.5 rounded-full text-xs font-semibold text-gray-600 hover:text-orange-600 hover:bg-orange-50 transition-colors">
                        Cara Kerja
                    </a>

                    @auth
                        <a
                            href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('mahasiswa.dashboard') }}"
                            class="px-4 py-2 rounded-full bg-gradient-to-r from-orange-400 via-orange-500 to-amber-600 hover:from-amber-400 hover:via-orange-500 hover:to-orange-600 text-white text-xs font-bold shadow-xs transition-all"
                        >
                            Ke Dashboard
                        </a>
                    @else
                        <a
                            href="{{ route('login') }}"
                            class="px-4 py-2 rounded-full border border-orange-300 text-orange-600 hover:bg-orange-50 text-xs font-bold transition-colors"
                        >
                            Login
                        </a>
                        @if (Route::has('register'))
                            <a
                                href="{{ route('register') }}"
                                class="px-4 py-2 rounded-full bg-gradient-to-r from-orange-400 via-orange-500 to-amber-600 hover:from-amber-400 hover:via-orange-500 hover:to-orange-600 text-white text-xs font-bold shadow-xs transition-all"
                            >
                                Registrasi
                            </a>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1 container mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
        <div class="max-w-5xl mx-auto space-y-12">

            <!-- HERO SECTION -->
            <section class="bg-white border border-orange-100/90 rounded-3xl shadow-sm p-6 sm:p-10 lg:p-12 relative overflow-hidden">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                    <div class="lg:col-span-7 space-y-5">
                        <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-orange-50 border border-orange-200 text-orange-600 text-xs font-bold">
                            <span class="w-2 h-2 rounded-full bg-orange-500"></span>
                            Platform Jual Beli Elektronik Khusus Mahasiswa PCR
                        </span>

                        <h1 class="text-3xl sm:text-4xl font-extrabold text-gray-900 leading-tight">
                            Jual Beli Perangkat Elektronik Kampus Lebih
                            <span class="bg-gradient-to-r from-orange-500 via-amber-500 to-orange-600 bg-clip-text text-transparent">
                                Aman, Cepat &amp; Terpercaya
                            </span>
                        </h1>

                        <p class="text-sm sm:text-base text-gray-600 leading-relaxed">
                            <strong>Jualin PCR</strong> adalah sistem marketplace internal yang menghubungkan mahasiswa Politeknik Caltex Riau untuk menjual maupun mencari laptop, komponen praktikum, periferal komputer, dan gadget bekas berkualitas langsung di lingkungan kampus.
                        </p>

                        <!-- CTA Utama: Login & Registrasi -->
                        <div class="pt-2 flex flex-wrap items-center gap-3">
                            @auth
                                <a
                                    href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('mahasiswa.dashboard') }}"
                                    class="px-6 py-3 rounded-full bg-gradient-to-r from-orange-400 via-orange-500 to-amber-600 hover:from-amber-400 hover:via-orange-500 hover:to-orange-600 text-white text-sm font-bold shadow-md hover:shadow-lg transition-all"
                                >
                                    Masuk ke Dashboard &rarr;
                                </a>
                            @else
                                @if (Route::has('register'))
                                    <a
                                        href="{{ route('register') }}"
                                        class="px-6 py-3 rounded-full bg-gradient-to-r from-orange-400 via-orange-500 to-amber-600 hover:from-amber-400 hover:via-orange-500 hover:to-orange-600 text-white text-sm font-bold shadow-md hover:shadow-lg transition-all"
                                    >
                                        Daftar Sekarang
                                    </a>
                                @endif
                                <a
                                    href="{{ route('login') }}"
                                    class="px-6 py-3 rounded-full border-2 border-orange-300 bg-white hover:bg-orange-50 text-orange-600 text-sm font-bold transition-colors"
                                >
                                    Sudah Punya Akun? Login
                                </a>
                            @endauth
                        </div>
                    </div>

                    <!-- Kartu Ringkasan Visual di Sisi Kanan -->
                    <div class="lg:col-span-5">
                        <div class="p-5 rounded-2xl bg-gradient-to-br from-orange-50 via-amber-50/70 to-orange-100/60 border border-orange-200/80 space-y-3.5">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-bold uppercase tracking-wider text-orange-600">Keunggulan Sistem</span>
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-100 text-emerald-700">Termoderasi Admin</span>
                            </div>

                            <div class="p-3.5 rounded-xl bg-white border border-orange-100 shadow-2xs flex items-start gap-3">
                                <div class="w-9 h-9 rounded-xl bg-orange-100 text-orange-600 flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-xs font-bold text-gray-900">Kurasi &amp; Moderasi Barang</h3>
                                    <p class="text-xs text-gray-500 mt-0.5">Setiap unggahan barang diverifikasi admin sebelum tampil di katalog mahasiswa.</p>
                                </div>
                            </div>

                            <div class="p-3.5 rounded-xl bg-white border border-orange-100 shadow-2xs flex items-start gap-3">
                                <div class="w-9 h-9 rounded-xl bg-orange-100 text-orange-600 flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-xs font-bold text-gray-900">COD Langsung di Area Kampus</h3>
                                    <p class="text-xs text-gray-500 mt-0.5">Tentukan titik lokasi pertemuan di sekitar PCR untuk cek fisik barang secara langsung.</p>
                                </div>
                            </div>

                            <div class="p-3.5 rounded-xl bg-white border border-orange-100 shadow-2xs flex items-start gap-3">
                                <div class="w-9 h-9 rounded-xl bg-orange-100 text-orange-600 flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-xs font-bold text-gray-900">Chat Langsung &amp; Video Review</h3>
                                    <p class="text-xs text-gray-500 mt-0.5">Negosiasi mudah lewat fitur chat internal dan lihat kondisi asli barang lewat foto &amp; video.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- TENTANG SISTEM -->
            <section id="tentang-sistem" class="space-y-5">
                <div class="text-center max-w-2xl mx-auto">
                    <span class="text-xs font-bold uppercase tracking-wider text-orange-500">Tentang Sistem</span>
                    <h2 class="text-2xl font-extrabold text-gray-900 mt-1">Dirancang Khusus untuk Kebutuhan Mahasiswa</h2>
                    <p class="text-sm text-gray-600 mt-2">
                        Memudahkan perputaran perangkat elektronik dan komponen praktikum antar mahasiswa dengan sistem yang transparan dan terkontrol.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    <div class="bg-white border border-orange-100/90 rounded-2xl p-6 shadow-xs space-y-2.5">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-orange-400 to-amber-500 text-white flex items-center justify-center font-bold shadow-2xs">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <h3 class="text-base font-bold text-gray-900">Kategori Elektronik Lengkap</h3>
                        <p class="text-xs text-gray-600 leading-relaxed">
                            Mulai dari laptop, smartphone, router/switch jaringan, mikrokontroler, hingga aksesoris penunjang kuliah.
                        </p>
                    </div>

                    <div class="bg-white border border-orange-100/90 rounded-2xl p-6 shadow-xs space-y-2.5">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-orange-400 to-amber-500 text-white flex items-center justify-center font-bold shadow-2xs">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </div>
                        <h3 class="text-base font-bold text-gray-900">Keranjang &amp; Manajemen Produk</h3>
                        <p class="text-xs text-gray-600 leading-relaxed">
                            Simpan barang incaran ke keranjang, pantau status persetujuan barang jualan, dan perbarui status ketersediaan dengan mudah.
                        </p>
                    </div>

                    <div class="bg-white border border-orange-100/90 rounded-2xl p-6 shadow-xs space-y-2.5">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-orange-400 to-amber-500 text-white flex items-center justify-center font-bold shadow-2xs">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M5.07 19h13.86c1.54 0 2.5-1.67 1.73-3L13.73 4c-.77-1.33-2.69-1.33-3.46 0L3.34 16c-.77 1.33.19 3 1.73 3z" />
                            </svg>
                        </div>
                        <h3 class="text-base font-bold text-gray-900">Sistem Pelaporan &amp; Keamanan</h3>
                        <p class="text-xs text-gray-600 leading-relaxed">
                            Dilengkapi fitur pelaporan barang atau pengguna bermasalah yang langsung ditindaklanjuti oleh admin demi kenyamanan bersama.
                        </p>
                    </div>
                </div>
            </section>

            <!-- CARA KERJA -->
            <section id="cara-kerja" class="bg-white border border-orange-100/90 rounded-3xl p-6 sm:p-8 shadow-xs space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-2 border-b border-orange-100 pb-4">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-orange-500">Alur Penggunaan</span>
                        <h2 class="text-xl font-extrabold text-gray-900 mt-0.5">Mulai dalam 3 Langkah Mudah</h2>
                    </div>
                    <p class="text-xs text-gray-500">Gunakan akun mahasiswa PCR untuk mulai bertransaksi.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    <div class="p-4 rounded-2xl bg-orange-50/40 border border-orange-100 space-y-2">
                        <span class="inline-flex w-7 h-7 rounded-full bg-gradient-to-r from-orange-400 to-amber-500 text-white text-xs font-extrabold items-center justify-center">
                            1
                        </span>
                        <h3 class="text-sm font-bold text-gray-900">Registrasi &amp; Login Akun</h3>
                        <p class="text-xs text-gray-600 leading-relaxed">
                            Daftarkan akun mahasiswa Anda atau masuk menggunakan akun yang sudah terdaftar.
                        </p>
                    </div>

                    <div class="p-4 rounded-2xl bg-orange-50/40 border border-orange-100 space-y-2">
                        <span class="inline-flex w-7 h-7 rounded-full bg-gradient-to-r from-orange-400 to-amber-500 text-white text-xs font-extrabold items-center justify-center">
                            2
                        </span>
                        <h3 class="text-sm font-bold text-gray-900">Jelajahi atau Unggah Barang</h3>
                        <p class="text-xs text-gray-600 leading-relaxed">
                            Cari perangkat elektronik yang dibutuhkan atau unggah barang milik Anda beserta foto dan video review.
                        </p>
                    </div>

                    <div class="p-4 rounded-2xl bg-orange-50/40 border border-orange-100 space-y-2">
                        <span class="inline-flex w-7 h-7 rounded-full bg-gradient-to-r from-orange-400 to-amber-500 text-white text-xs font-extrabold items-center justify-center">
                            3
                        </span>
                        <h3 class="text-sm font-bold text-gray-900">Chat &amp; Transaksi di Kampus</h3>
                        <p class="text-xs text-gray-600 leading-relaxed">
                            Hubungi penjual lewat chat, sepakati jadwal dan titik temu, lalu lakukan serah terima barang dengan aman.
                        </p>
                    </div>
                </div>
            </section>

        </div>
    </main>

    <!-- Footer -->
    <footer class="border-t border-orange-200/70 bg-white/70 py-5 mt-8">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-5xl flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-gray-500">
            <p class="font-semibold text-gray-700">&copy; {{ date('Y') }} Jualin PCR — Sistem Jual Beli Elektronik Mahasiswa</p>
            <div class="flex items-center gap-4">
                <a href="{{ route('login') }}" class="hover:text-orange-600 font-medium transition-colors">Login</a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="hover:text-orange-600 font-medium transition-colors">Registrasi</a>
                @endif
            </div>
        </div>
    </footer>

</body>
</html>