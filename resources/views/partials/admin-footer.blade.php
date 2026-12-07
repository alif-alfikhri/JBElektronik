<footer class="relative mt-8 overflow-hidden rounded-t-[2rem] bg-gradient-to-r from-slate-950 via-blue-950 to-slate-900 text-slate-300 border-t border-blue-900/60">

    <!-- Dot pattern -->
    <div class="pointer-events-none absolute inset-0 opacity-40"
         style="background-image: radial-gradient(circle, rgba(59,130,246,.18) 1px, transparent 1px); background-size: 24px 24px;"
         aria-hidden="true"></div>

    <!-- Blob glows -->
    <div class="pointer-events-none absolute -top-20 right-10 w-72 h-40 rounded-full bg-blue-700/25 blur-3xl" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -bottom-32 left-1/3 w-96 h-64 rounded-full bg-cyan-600/10 blur-3xl" aria-hidden="true"></div>

    <!-- Top accent line -->
    <div class="pointer-events-none absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-blue-500/60 to-transparent" aria-hidden="true"></div>

    <div class="relative container mx-auto px-4 sm:px-6 py-8">
        <div class="grid gap-7 md:grid-cols-3 items-center">

            <!-- Brand -->
            <div class="flex items-center gap-3">
                <div class="relative group">
                    <span class="pointer-events-none absolute inset-0 rounded-full bg-blue-500/40 blur-md opacity-0 group-hover:opacity-100 transition-opacity duration-500" aria-hidden="true"></span>
                    <div class="relative w-11 h-11 rounded-full bg-gradient-to-br from-blue-900 via-slate-900 to-blue-950 ring-1 ring-blue-600/60 flex items-center justify-center shrink-0 overflow-hidden shadow-lg shadow-blue-950/60">
                        <img src="{{ asset('images/logosaja.png') }}" alt="Logo Jualin" class="w-6 h-6 object-contain transition-transform duration-500 group-hover:rotate-12 group-hover:scale-110">
                    </div>
                </div>
                <div class="leading-tight">
                    <p class="font-display text-sm font-bold tracking-wide text-white flex items-center gap-1.5">
                        Jualin PCR
                        <span class="inline-block w-1 h-1 rounded-full bg-blue-400" aria-hidden="true"></span>
                        <span class="text-blue-300/90 text-xs font-semibold">Admin Panel</span>
                    </p>
                    <p class="text-xs text-blue-200/70 mt-0.5">Moderasi barang &amp; pengawasan kampus PCR</p>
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
                        title="Buka tab {{ $label }} (tekan {{ $idx + 1 }})"
                        class="group relative overflow-hidden inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-semibold text-blue-100 bg-white/5 ring-1 ring-white/10 hover:bg-white/15 hover:text-white hover:-translate-y-0.5 hover:ring-blue-400/40 hover:shadow-lg hover:shadow-blue-900/40 transition-all duration-300"
                    >
                        <!-- shine sweep on hover -->
                        <span class="pointer-events-none absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent -translate-x-full group-hover:translate-x-full transition-transform duration-700" aria-hidden="true"></span>
                        <span class="relative">{{ $label }}</span>
                        <kbd class="relative hidden sm:inline-flex items-center justify-center min-w-[18px] h-[18px] text-[10px] font-bold rounded bg-white/10 text-blue-200 group-hover:bg-white/20 group-hover:text-white transition-colors">{{ $idx + 1 }}</kbd>
                    </a>
                @endforeach
            </nav>

            <!-- Status -->
            <div class="flex flex-col items-center md:items-end gap-2 text-xs text-blue-200/75">
                <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-emerald-400/10 ring-1 ring-emerald-400/30 text-emerald-200 font-semibold shadow-sm shadow-emerald-900/40">
                    <span class="relative flex w-2 h-2" aria-hidden="true">
                        <span class="absolute inset-0 rounded-full bg-emerald-400 animate-ping opacity-75"></span>
                        <span class="relative w-2 h-2 rounded-full bg-emerald-400 ring-2 ring-emerald-300/40"></span>
                    </span>
                    Sistem aktif
                </span>
                <span class="font-medium text-blue-200/70">&copy; {{ date('Y') }} Jualin PCR</span>
            </div>
        </div>

        <p class="hidden md:flex items-center justify-center gap-2 mt-6 pt-5 border-t border-white/10 text-center text-[11px] text-blue-200/60">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            Tekan <kbd class="px-1.5 py-0.5 rounded bg-white/10 text-blue-100 font-bold text-[10px] mx-0.5">1</kbd>&ndash;<kbd class="px-1.5 py-0.5 rounded bg-white/10 text-blue-100 font-bold text-[10px] mx-0.5">5</kbd> di keyboard untuk berpindah tab dashboard.
        </p>
    </div>
</footer>