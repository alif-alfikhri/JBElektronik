<footer class="relative mt-auto overflow-hidden rounded-t-[2.5rem] bg-gradient-to-br from-orange-500 via-orange-500 to-amber-500 text-white">
    <div class="pointer-events-none absolute -top-24 -right-16 w-80 h-80 rounded-full bg-amber-200/40 blur-3xl"></div>
    <div class="pointer-events-none absolute -bottom-32 -left-20 w-96 h-96 rounded-full bg-orange-700/30 blur-3xl"></div>

    <div class="relative container mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Ajakan utama -->
        <div class="py-12 sm:py-14 grid lg:grid-cols-5 gap-8 items-center border-b border-white/25">
            <div class="lg:col-span-3">
                <h3 class="font-display text-3xl sm:text-4xl font-extrabold tracking-tight leading-tight">Jual beli aman antar mahasiswa.</h3>
                <p class="mt-3 text-orange-50/95 text-sm sm:text-base leading-relaxed max-w-xl">
                    Platform khusus civitas akademika PCR untuk memperjualbelikan perlengkapan kuliah, komponen praktikum, dan peralatan kos.
                </p>
            </div>
            <div class="lg:col-span-2 flex flex-wrap gap-3 lg:justify-end">
                <a href="{{ route('mahasiswa.toko.index') }}"
                   class="px-6 py-3 rounded-full bg-white text-orange-600 text-sm font-bold shadow-xl shadow-orange-900/20 hover:-translate-y-0.5 hover:shadow-2xl transition-all">
                    Kelola toko saya
                </a>
                <a href="{{ route('mahasiswa.dashboard') }}"
                   class="px-6 py-3 rounded-full ring-2 ring-white/60 text-sm font-bold hover:bg-white/15 transition-colors">
                    Lihat katalog
                </a>
            </div>
        </div>

        <!-- Kolom info -->
        <div class="py-10 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div>
                <img src="{{ asset('images/logonama.png') }}" alt="Logo Jualin" width="90" height="38" class="brightness-0 invert">
                <p class="text-sm text-orange-50/95 mt-3 leading-relaxed">Solusi praktis sirkulasi barang elektronik preloved di lingkungan kampus.</p>
            </div>

            <div>
                <h4 class="font-display text-base font-bold mb-3">Navigasi cepat</h4>
                <ul class="space-y-2 text-sm text-orange-50/95">
                    <li><a href="{{ route('mahasiswa.dashboard') }}" class="footer-link">Katalog beranda</a></li>
                    <li><a href="{{ route('mahasiswa.toko.index') }}" class="footer-link">Kelola toko saya</a></li>
                </ul>
            </div>

            <div>
                <h4 class="font-display text-base font-bold mb-3">Dukungan kampus</h4>
                <ul class="space-y-2 text-sm text-orange-50/95">
                    <li>Politeknik Caltex Riau</li>
                    <li>Kampus Rumbai, Pekanbaru</li>
                </ul>
                <button type="button" id="copy-campus" data-text="Politeknik Caltex Riau, Kampus Rumbai, Pekanbaru"
                    class="mt-3 inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-white/15 hover:bg-white/25 ring-1 ring-white/30 text-xs font-semibold transition-all cursor-pointer">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                    <span id="copy-campus-label">Salin alamat</span>
                </button>
            </div>

            <div>
                <h4 class="font-display text-base font-bold mb-3">Keamanan transaksi</h4>
                <ul class="space-y-2.5 text-sm text-orange-50/95">
                    <li class="flex items-start gap-2.5">
                        <span class="mt-0.5 w-5 h-5 shrink-0 rounded-full bg-white text-orange-600 flex items-center justify-center"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg></span>
                        Wajib memakai email domain resmi PCR.
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="mt-0.5 w-5 h-5 shrink-0 rounded-full bg-white text-orange-600 flex items-center justify-center"><svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg></span>
                        Koordinasi COD langsung di titik kawasan kampus.
                    </li>
                </ul>
            </div>
        </div>

        <div class="py-6 border-t border-white/25 flex flex-col md:flex-row justify-between items-center gap-3 text-sm text-orange-50/90">
            <p>&copy; {{ date('Y') }} Jualin PCR. Template adapted from BloomShop&trade;.</p>
            <p>Sistem internal mahasiswa</p>
        </div>
    </div>

    <style>
        .footer-link { position: relative; display: inline-block; transition: transform .25s ease; }
        .footer-link::after { content: ""; position: absolute; left: 0; bottom: -2px; height: 2px; width: 100%; background: #fff; transform: scaleX(0); transform-origin: left; transition: transform .3s ease; }
        .footer-link:hover { transform: translateX(3px); }
        .footer-link:hover::after { transform: scaleX(1); }
    </style>

    <script>
        (function () {
            var btn = document.getElementById('copy-campus');
            var label = document.getElementById('copy-campus-label');
            if (!btn || !label) return;
            btn.addEventListener('click', function () {
                var done = function () {
                    label.textContent = 'Tersalin';
                    setTimeout(function () { label.textContent = 'Salin alamat'; }, 1800);
                };
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(btn.dataset.text).then(done);
                } else {
                    var ta = document.createElement('textarea');
                    ta.value = btn.dataset.text;
                    document.body.appendChild(ta);
                    ta.select();
                    document.execCommand('copy');
                    document.body.removeChild(ta);
                    done();
                }
            });
        })();
    </script>
</footer>