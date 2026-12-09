@php
    $pendingReportsHeaderCount = isset($reports)
        ? $reports->where('status', 'pending')->count()
        : \App\Models\Report::where('status', 'pending')->count();

    $adminTabs = [
        ['key' => 'ringkasan', 'index' => 0, 'hash' => '#ringkasan', 'label' => 'Ringkasan', 'title' => 'Ringkasan',
         'icon' => 'M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z'],
        ['key' => 'moderasi', 'index' => 1, 'hash' => '#moderasi-barang', 'label' => 'Moderasi', 'title' => 'Moderasi Barang',
         'icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z'],
        ['key' => 'pengguna', 'index' => 2, 'hash' => '#daftar-pengguna', 'label' => 'Pengguna', 'title' => 'Daftar Pengguna',
         'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
        ['key' => 'barang', 'index' => 3, 'hash' => '#daftar-barang', 'label' => 'Daftar Barang', 'title' => 'Daftar Barang',
         'icon' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4'],
        ['key' => 'laporan', 'index' => 4, 'hash' => '#laporan-masuk', 'label' => 'Laporan', 'title' => 'Laporan Barang & Pengguna',
         'icon' => 'M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9'],
    ];
@endphp

<style>
    /* Shine sweep saat aktif */
    @keyframes adminTabShine {
        0%, 70% { transform: translateX(-150%) skewX(-20deg); opacity: 0; }
        75%     { opacity: .45; }
        100%    { transform: translateX(280%) skewX(-20deg); opacity: 0; }
    }
    .admin-nav-btn.is-active::after {
        content: "";
        position: absolute;
        top: 0; left: 0; bottom: 0;
        width: 60%;
        background: linear-gradient(110deg, transparent 30%, rgba(255,255,255,.55) 50%, transparent 70%);
        animation: adminTabShine 5s ease-in-out infinite;
        pointer-events: none;
        border-radius: inherit;
    }

    /* Underline gradien violet-fuchsia saat hover (non-active) */
    .admin-nav-btn:not(.is-active)::before {
        content: "";
        position: absolute;
        bottom: 6px; left: 50%;
        width: 0; height: 2px;
        background: linear-gradient(90deg, #8b5cf6, #d946ef);
        border-radius: 999px;
        transform: translateX(-50%);
        transition: width .35s cubic-bezier(.22,1,.36,1);
        opacity: .9;
    }
    .admin-nav-btn:not(.is-active):hover::before { width: 40%; }

    /* Badge pulse rose */
    @keyframes adminBadgePulse {
        0%, 100% { box-shadow: 0 0 0 0 rgba(244, 63, 94, .55); }
        60%      { box-shadow: 0 0 0 5px rgba(244, 63, 94, 0); }
    }
    .admin-badge-count { animation: adminBadgePulse 2.4s ease-out infinite; }

    /* Logo glow */
    .admin-logo-glow { transition: opacity .4s ease, transform .4s ease; }
    .group:hover .admin-logo-glow { opacity: 1; transform: scale(1.15); }

    /* Logout shine */
    .logout-shine::after {
        content: "";
        position: absolute; inset: 0;
        background: linear-gradient(110deg, transparent 40%, rgba(255,255,255,.4) 50%, transparent 60%);
        transform: translateX(-110%);
        transition: transform .8s cubic-bezier(.22,1,.36,1);
        pointer-events: none;
    }
    .logout-shine:hover::after { transform: translateX(110%); }

    /* Aurora glow di belakang pill */
    @keyframes headerAuroraShift {
        0%, 100% { transform: translateX(0) scale(1); opacity: .65; }
        50%      { transform: translateX(8px) scale(1.05); opacity: .85; }
    }
    #admin-header-pill > .aurora-halo {
        animation: headerAuroraShift 8s ease-in-out infinite;
    }

    #admin-header-nav::-webkit-scrollbar { display: none; }

    @media (prefers-reduced-motion: reduce) {
        .admin-nav-btn.is-active::after,
        .admin-badge-count,
        #admin-header-pill > .aurora-halo { animation: none !important; }
        .admin-nav-btn:not(.is-active)::before { transition: none !important; }
    }
</style>

<header id="admin-header" class="sticky top-0 z-50 py-3">
    <div class="max-w-6xl mx-auto px-3 sm:px-4">
        <div id="admin-header-pill" class="relative flex items-center gap-2 sm:gap-3 rounded-full bg-white/75 backdrop-blur-2xl ring-1 ring-white/80 shadow-lg shadow-violet-500/10 pl-1.5 pr-2 sm:pr-3 py-1.5 transition-all duration-300">

            {{-- Aurora halo di belakang pill --}}
            <span class="aurora-halo pointer-events-none absolute -inset-1 -z-10 rounded-full bg-gradient-to-r from-violet-400/30 via-fuchsia-400/30 to-pink-400/25 blur-2xl" aria-hidden="true"></span>

            {{-- Top accent line --}}
            <span class="pointer-events-none absolute inset-x-20 -top-px h-px bg-gradient-to-r from-transparent via-violet-500/70 to-transparent" aria-hidden="true"></span>

            {{-- Logo --}}
            <a
                href="{{ route('admin.dashboard') }}#ringkasan"
                data-admin-tab-trigger="ringkasan"
                data-admin-tab-index="0"
                title="Ringkasan Dashboard Admin"
                aria-label="Ringkasan Dashboard Admin"
                class="group relative w-11 h-11 rounded-full bg-gradient-to-br from-violet-600 via-purple-600 to-fuchsia-600 hover:from-violet-700 hover:to-fuchsia-700 flex items-center justify-center shrink-0 shadow-md shadow-violet-500/40 transition-all overflow-hidden ring-1 ring-white/30"
            >
                <span class="admin-logo-glow pointer-events-none absolute inset-0 rounded-full bg-fuchsia-400/60 blur-lg -z-10 opacity-0" aria-hidden="true"></span>
                <img src="{{ asset('images/logosaja.png') }}" alt="Logo Jualin" class="w-6 h-6 object-contain transition-transform duration-500 group-hover:rotate-12 group-hover:scale-110 relative">
            </a>

            {{-- Navigasi tab --}}
            <nav id="admin-header-nav" class="flex flex-1 items-center gap-1 sm:gap-1.5 overflow-x-auto" role="navigation" aria-label="Navigasi Admin" style="scrollbar-width:none">
                @foreach($adminTabs as $tab)
                    <a
                        href="{{ route('admin.dashboard') }}{{ $tab['hash'] }}"
                        data-admin-tab-trigger="{{ $tab['key'] }}"
                        data-admin-tab-index="{{ $tab['index'] }}"
                        title="{{ $tab['title'] }} (tekan {{ $tab['index'] + 1 }})"
                        aria-label="{{ $tab['title'] }}"
                        @if($loop->first) aria-current="page" @endif
                        class="admin-nav-btn relative overflow-hidden inline-flex items-center gap-2 px-3.5 sm:px-4 py-2 rounded-full text-xs sm:text-sm whitespace-nowrap transition-all duration-300 {{ $loop->first ? 'is-active bg-gradient-to-r from-violet-600 to-fuchsia-600 text-white font-semibold shadow-md shadow-violet-500/30' : 'text-slate-700 font-medium hover:bg-violet-50 hover:text-violet-700' }}"
                    >
                        <svg class="w-4 h-4 shrink-0 transition-transform duration-300 group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $tab['icon'] }}" />
                        </svg>
                        <span class="hidden sm:inline">{{ $tab['label'] }}</span>

                        @if($tab['key'] === 'laporan' && $pendingReportsHeaderCount > 0)
                            <span class="admin-badge-count px-1.5 py-0.5 rounded-full text-[10px] font-bold bg-gradient-to-r from-violet-600 to-fuchsia-600 text-white tabular-nums shadow-sm shadow-violet-500/40">
                                {{ $pendingReportsHeaderCount }}
                            </span>
                        @endif
                    </a>
                @endforeach
            </nav>

            {{-- Jam WIB --}}
            <div class="hidden lg:flex items-center gap-3 shrink-0 pr-1 pl-3 border-l border-violet-200/70" aria-live="off">
                <span class="relative flex w-2 h-2" aria-hidden="true">
                    <span class="absolute inset-0 rounded-full bg-emerald-500 animate-ping opacity-60"></span>
                    <span class="relative w-2 h-2 rounded-full bg-emerald-500 ring-2 ring-emerald-200/60"></span>
                </span>
                <div class="flex flex-col items-end leading-tight">
                    <span id="admin-clock-time" class="font-display text-sm font-bold text-slate-900 tabular-nums">--.--</span>
                    <span id="admin-clock-date" class="text-[11px] text-slate-500">WIB</span>
                </div>
            </div>

            {{-- Logout --}}
            <form method="POST" action="{{ route('logout') }}" class="inline shrink-0">
                @csrf
                <button
                    type="submit"
                    title="Logout"
                    aria-label="Logout"
                    class="logout-shine relative overflow-hidden inline-flex items-center gap-2 bg-gradient-to-r from-rose-500 to-pink-500 hover:from-rose-600 hover:to-pink-600 text-white text-xs sm:text-sm font-semibold px-3.5 py-2.5 rounded-full shadow-md shadow-rose-300/40 hover:-translate-y-0.5 hover:shadow-lg hover:shadow-rose-400/40 transition-all cursor-pointer"
                >
                    <svg class="w-4 h-4 shrink-0 relative" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H6a2 2 0 01-2-2V7a2 2 0 012-2h5a2 2 0 012 2v1" />
                    </svg>
                    <span class="hidden md:inline relative">Logout</span>
                </button>
            </form>
        </div>
    </div>
</header>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const navButtons = Array.from(document.querySelectorAll('#admin-header-nav .admin-nav-btn'));
        if (!navButtons.length) return;

        const activeClasses = [
            'bg-gradient-to-r', 'from-violet-600', 'to-fuchsia-600',
            'text-white', 'font-semibold', 'shadow-md', 'shadow-violet-500/30'
        ];
        const inactiveClasses = [
            'text-slate-700', 'font-medium', 'hover:bg-violet-50', 'hover:text-violet-700'
        ];
        const legacyClasses = [
            'bg-slate-900', 'hover:bg-slate-100', 'from-slate-900',
            'via-blue-950', 'to-blue-900', 'shadow-xs', 'text-blue-950',
            'text-blue-700', 'hover:bg-blue-50'
        ];

        const hashToIndex = {
            '#ringkasan': 0,
            '#moderasi-barang': 1,
            '#daftar-pengguna': 2,
            '#daftar-barang': 3,
            '#laporan-masuk': 4,
        };

        function syncHeaderActiveState(activeIndex) {
            navButtons.forEach((btn, idx) => {
                const btnIndex = Number.isFinite(Number(btn.dataset.adminTabIndex))
                    ? Number(btn.dataset.adminTabIndex)
                    : idx;
                const isActive = btnIndex === activeIndex;
                const badge = btn.querySelector('.admin-badge-count');

                btn.classList.toggle('is-active', isActive);
                if (isActive) btn.setAttribute('aria-current', 'page');
                else btn.removeAttribute('aria-current');

                btn.classList.remove(...activeClasses, ...inactiveClasses, ...legacyClasses);

                if (isActive) btn.classList.add(...activeClasses);
                else          btn.classList.add(...inactiveClasses);

                if (badge) {
                    badge.classList.remove(
                        'bg-white', 'text-violet-700',
                        'bg-gradient-to-r', 'from-violet-600', 'to-fuchsia-600', 'text-white',
                        'bg-gradient-to-r', 'from-slate-900', 'via-blue-950', 'to-blue-900', 'text-blue-950'
                    );
                    if (isActive) badge.classList.add('bg-white', 'text-violet-700');
                    else badge.classList.add('bg-gradient-to-r', 'from-violet-600', 'to-fuchsia-600', 'text-white');
                }
            });
        }

        function getIndexFromHash() {
            return Object.prototype.hasOwnProperty.call(hashToIndex, window.location.hash)
                ? hashToIndex[window.location.hash]
                : 0;
        }

        syncHeaderActiveState(getIndexFromHash());

        navButtons.forEach((btn, idx) => {
            btn.addEventListener('click', function () {
                const targetIndex = Number.isFinite(Number(this.dataset.adminTabIndex))
                    ? Number(this.dataset.adminTabIndex)
                    : idx;
                syncHeaderActiveState(targetIndex);
            });
        });

        window.addEventListener('hashchange', function () {
            syncHeaderActiveState(getIndexFromHash());
        });

        // Shadow intens saat scroll
        const pill = document.getElementById('admin-header-pill');
        window.addEventListener('scroll', function () {
            if (!pill) return;
            pill.classList.toggle('shadow-xl', window.scrollY > 10);
            pill.classList.toggle('shadow-violet-500/20', window.scrollY > 10);
        }, { passive: true });

        // Jam WIB
        const timeEl = document.getElementById('admin-clock-time');
        const dateEl = document.getElementById('admin-clock-date');
        function tick() {
            if (!timeEl || !dateEl) return;
            const now = new Date();
            timeEl.textContent = new Intl.DateTimeFormat('id-ID', { hour: '2-digit', minute: '2-digit', timeZone: 'Asia/Jakarta' }).format(now);
            dateEl.textContent = new Intl.DateTimeFormat('id-ID', { weekday: 'short', day: 'numeric', month: 'short', timeZone: 'Asia/Jakarta' }).format(now) + ' WIB';
        }
        tick();
        setInterval(tick, 20000);

        // Pintasan keyboard 1-5
        document.addEventListener('keydown', function (e) {
            if (e.ctrlKey || e.metaKey || e.altKey || e.shiftKey) return;
            if (/^(input|textarea|select)$/i.test(document.activeElement.tagName) || document.activeElement.isContentEditable) return;
            const n = parseInt(e.key, 10);
            if (n >= 1 && n <= navButtons.length) navButtons[n - 1].click();
        });
    });
</script>