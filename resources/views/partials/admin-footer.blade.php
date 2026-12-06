<footer class="relative mt-8 overflow-hidden rounded-t-[2rem] bg-gradient-to-r from-slate-950 via-blue-950 to-slate-900 text-slate-300 border-t border-blue-900/60">
    <div class="pointer-events-none absolute -top-20 right-10 w-72 h-40 rounded-full bg-blue-700/20 blur-3xl"></div>

    <div class="relative container mx-auto px-4 sm:px-6 py-7">
        <div class="grid gap-6 md:grid-cols-3 items-center">

            <!-- Brand -->
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-full bg-gradient-to-br from-blue-900 via-slate-900 to-blue-950 ring-1 ring-blue-700/60 flex items-center justify-center shrink-0 overflow-hidden shadow-md">
                    <img src="{{ asset('images/logosaja.png') }}" alt="Logo Jualin" class="w-6 h-6 object-contain">
                </div>
                <div class="leading-tight">
                    <p class="font-display text-sm font-bold tracking-wide text-white">Jualin PCR &bull; Admin Panel</p>
                    <p class="text-xs text-blue-200/75">Moderasi barang &amp; pengawasan kampus PCR</p>
                </div>
            </div>

            <!-- Pintasan tab -->
            <nav class="flex flex-wrap items-center justify-center gap-2" aria-label="Pintasan Admin">
                @foreach([
                    ['Moderasi', 1, '#moderasi-barang', 'moderasi'],
                    ['Pengguna', 2, '#daftar-pengguna', 'pengguna'],
                    ['Barang', 3, '#daftar-barang', 'barang'],
                    ['Laporan', 4, '#laporan-masuk', 'laporan'],
                ] as [$label, $idx, $hash, $key])
                    <a
                        href="{{ route('admin.dashboard') }}{{ $hash }}"
                        data-admin-tab-trigger="{{ $key }}"
                        data-admin-tab-index="{{ $idx }}"
                        class="group inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-semibold text-blue-100 bg-white/5 ring-1 ring-white/10 hover:bg-white/15 hover:text-white hover:-translate-y-0.5 transition-all"
                    >
                        {{ $label }}
                        <kbd class="hidden sm:inline-block text-[10px] font-bold px-1.5 py-0.5 rounded bg-white/10 text-blue-200 group-hover:bg-white/20">{{ $idx + 1 }}</kbd>
                    </a>
                @endforeach
            </nav>

            <!-- Status -->
            <div class="flex flex-col items-center md:items-end gap-1.5 text-xs text-blue-200/75">
                <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-emerald-400/10 ring-1 ring-emerald-400/25 text-emerald-200 font-semibold">
                    <span class="relative flex w-2 h-2">
                        <span class="absolute inset-0 rounded-full bg-emerald-400 animate-ping opacity-70"></span>
                        <span class="relative w-2 h-2 rounded-full bg-emerald-400"></span>
                    </span>
                    Sistem aktif
                </span>
                <span>&copy; {{ date('Y') }} Jualin PCR</span>
            </div>
        </div>

        <p class="hidden md:block mt-5 pt-4 border-t border-white/10 text-center text-[11px] text-blue-200/60">
            Tekan angka 1&ndash;5 di keyboard untuk berpindah antar tab dashboard.
        </p>
    </div>
</footer>