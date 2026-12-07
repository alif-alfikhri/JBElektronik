@php
    $unreadMessagesCount = \App\Models\Message::where('receiver_id', auth()->id())
        ->whereNull('read_at')
        ->count();
    $userInitial = \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(auth()->user()->name ?? 'M', 0, 1));
    $cartBadge = isset($cartCount) ? (int) $cartCount : 0;

    // type: link | avatar. 'gap' memberi jarak antara grup kiri dan kanan.
    $navItems = [
        ['type' => 'link', 'auth' => true, 'route' => 'mahasiswa.dashboard', 'active' => request()->routeIs('mahasiswa.dashboard'), 'label' => 'Katalog',
         'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
        ['type' => 'link', 'auth' => true, 'route' => 'mahasiswa.toko.index', 'active' => request()->routeIs('mahasiswa.toko.*'), 'label' => 'Toko Saya',
         'icon' => 'M3 9l1.5-4.5A2 2 0 016.4 3h11.2a2 2 0 011.9 1.5L21 9M3 9h18M4 9v10a2 2 0 002 2h12a2 2 0 002-2V9M9 21v-6h6v6'],
        ['type' => 'link', 'gap' => true, 'route' => 'mahasiswa.chat.index', 'active' => request()->routeIs('mahasiswa.chat.*'), 'label' => 'Pesan', 'badge' => $unreadMessagesCount, 'pulse' => true,
         'icon' => 'M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z'],
        ['type' => 'link', 'route' => 'mahasiswa.cart.index', 'active' => request()->routeIs('mahasiswa.cart.*'), 'label' => 'Keranjang', 'badge' => $cartBadge,
         'icon' => 'M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z'],
        ['type' => 'avatar', 'auth' => true, 'route' => 'mahasiswa.profile.index', 'active' => request()->routeIs('mahasiswa.profile.*'), 'label' => 'Akun'],
    ];
@endphp

<style>
    /* Header styles */
    #header-pill { will-change: box-shadow, background-color; }

    /* Shine sweep pada item aktif */
    .nav-item.is-active::after {
        content: ""; position: absolute; inset: 0; border-radius: inherit; pointer-events: none;
        background: linear-gradient(110deg, transparent 35%, rgba(255,255,255,.35) 50%, transparent 65%);
        background-size: 250% 100%;
        animation: navShine 4s ease-in-out infinite;
    }
    @keyframes navShine {
        0%, 60% { background-position: 200% 0; }
        100%   { background-position: -100% 0; }
    }

    /* Tooltip mini saat hover (untuk mode icon-only di md) */
    @media (min-width: 768px) and (max-width: 1023px) {
        .nav-item[data-tip]::before {
            content: attr(data-tip);
            position: absolute; left: 50%; bottom: -34px; transform: translateX(-50%) translateY(4px);
            padding: 4px 10px; border-radius: 8px;
            background: #1c1917; color: #fff; font-size: 11px; font-weight: 600; letter-spacing: -.01em;
            white-space: nowrap; opacity: 0; pointer-events: none;
            transition: opacity .2s, transform .2s;
            box-shadow: 0 6px 20px rgba(0,0,0,.15);
            z-index: 60;
        }
        .nav-item[data-tip]:hover::before { opacity: 1; transform: translateX(-50%) translateY(0); }
    }

    /* Denyut halus pada badge pesan */
    @keyframes badgeGlow {
        0%, 100% { box-shadow: 0 0 0 0 rgba(239, 68, 68, .55); }
        50%      { box-shadow: 0 0 0 6px rgba(239, 68, 68, 0); }
    }
    .badge-pulse { animation: badgeGlow 2.2s ease-out infinite; }

    @media (prefers-reduced-motion: reduce) {
        .nav-item.is-active::after,
        .badge-pulse { animation: none !important; }
        .nav-item[data-tip]::before { display: none; }
    }
</style>

<header id="mahasiswa-header" class="sticky top-0 z-50 py-3 transition-transform duration-500 ease-[cubic-bezier(0.22,1,0.36,1)] will-change-transform">
    <div class="container mx-auto px-3 sm:px-6 relative">

        <div id="header-pill" class="relative max-w-5xl mx-auto flex items-center gap-1 sm:gap-1.5 rounded-full bg-white/80 backdrop-blur-xl ring-1 ring-orange-200/70 shadow-lg shadow-orange-200/30 px-2 py-1.5 transition-all duration-300">

            <!-- Aksen tipis di atas pill -->
            <span class="pointer-events-none absolute inset-x-10 -top-px h-px bg-gradient-to-r from-transparent via-orange-400/70 to-transparent" aria-hidden="true"></span>

            <!-- Logo -->
            <a href="{{ route('mahasiswa.dashboard') }}" title="Beranda Jualin PCR" class="group relative flex items-center gap-2.5 pr-1 sm:pr-3 shrink-0">
                <span class="relative w-11 h-11 rounded-full bg-gradient-to-br from-orange-400 via-orange-500 to-amber-600 flex items-center justify-center shadow-md shadow-orange-300/50 transition-all duration-500 group-hover:rotate-12 group-hover:scale-105 group-hover:shadow-orange-400/60">
                    <!-- glow di belakang -->
                    <span class="pointer-events-none absolute inset-0 rounded-full bg-amber-300/60 blur-lg -z-10 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></span>
                    <!-- ring dalam -->
                    <span class="pointer-events-none absolute inset-0 rounded-full ring-2 ring-white/50"></span>
                    <img src="{{ asset('images/logosaja.png') }}" alt="Logo Jualin" class="w-6 h-6 object-contain drop-shadow-sm">
                </span>
                <span class="hidden lg:block font-display text-base font-extrabold text-orange-600 leading-none tracking-tight">Jualin PCR</span>
            </a>

            <!-- Divider vertikal setelah logo (hanya lg+) -->
            <span class="hidden lg:block h-6 w-px bg-gradient-to-b from-transparent via-orange-200 to-transparent mx-0.5" aria-hidden="true"></span>

            @foreach($navItems as $item)
                @if(!empty($item['auth']) && !auth()->check())
                    @continue
                @endif

                @php
                    $isActive = $item['active'] ?? false;
                    $itemBase = 'nav-item group relative inline-flex items-center h-11 rounded-full transition-all duration-300 ease-out shrink-0 cursor-pointer select-none ';
                    $itemBase .= $isActive ? 'is-active ' : '';
                    $itemState = $isActive
                        ? 'bg-gradient-to-r from-orange-500 to-amber-500 text-white shadow-md shadow-orange-300/50 px-3.5 gap-2 ring-1 ring-white/30'
                        : 'text-orange-700 hover:bg-orange-100/80 hover:text-orange-800 px-3 md:hover:gap-2';
                    $labelBase = 'overflow-hidden whitespace-nowrap text-sm font-semibold transition-all duration-300 hidden md:inline-block ';
                    $labelState = $isActive
                        ? 'max-w-[7rem] opacity-100'
                        : 'max-w-0 opacity-0 group-hover:max-w-[7rem] group-hover:opacity-100';
                @endphp

                @if(!empty($item['gap']))
                    <span class="flex-1" aria-hidden="true"></span>
                @endif

                @if($item['type'] === 'avatar')
                    <a href="{{ route($item['route']) }}" title="Akun Saya" aria-label="Akun Saya" data-tip="Akun" @if($isActive) aria-current="page" @endif
                       class="{{ $itemBase }}{{ $itemState }}">
                        <span class="relative w-7 h-7 rounded-full flex items-center justify-center text-xs font-extrabold shrink-0 transition-all duration-300 {{ $isActive ? 'bg-white text-orange-600 ring-2 ring-white/50' : 'bg-gradient-to-br from-orange-400 to-amber-500 text-white ring-2 ring-white/40 group-hover:ring-white' }}">
                            {{ $userInitial }}
                        </span>
                        <span class="{{ $labelBase }}{{ $labelState }}">{{ $item['label'] }}</span>
                    </a>
                @else
                    <a href="{{ route($item['route']) }}" title="{{ $item['label'] }}" aria-label="{{ $item['label'] }}" data-tip="{{ $item['label'] }}" @if($isActive) aria-current="page" @endif
                       class="{{ $itemBase }}{{ $itemState }}">
                        <svg class="w-5 h-5 shrink-0 transition-transform duration-300 group-hover:scale-110 group-active:scale-95" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $item['icon'] }}"/>
                        </svg>
                        <span class="{{ $labelBase }}{{ $labelState }}">{{ $item['label'] }}</span>

                        @if(!empty($item['badge']) && $item['badge'] > 0)
                            <span class="absolute -top-0.5 -right-0.5 min-w-[18px] h-[18px] px-1 rounded-full bg-gradient-to-br from-red-500 to-rose-600 text-white text-[10px] font-bold flex items-center justify-center ring-2 ring-white shadow-md shadow-rose-500/40 {{ !empty($item['pulse']) ? 'badge-pulse' : '' }}">
                                <span class="relative tabular-nums">{{ $item['badge'] > 99 ? '99+' : $item['badge'] }}</span>
                            </span>
                        @endif
                    </a>
                @endif
            @endforeach

            <!-- Divider sebelum logout -->
            <span class="h-6 w-px bg-gradient-to-b from-transparent via-orange-200 to-transparent mx-0.5 shrink-0" aria-hidden="true"></span>

            <!-- Logout -->
            <form method="POST" action="{{ route('logout') }}" class="inline-flex shrink-0 m-0">
                @csrf
                <button type="submit" title="Logout" aria-label="Logout" data-tip="Keluar"
                    class="nav-item group inline-flex items-center h-11 px-3 rounded-full text-red-500 hover:bg-red-50 hover:text-red-600 transition-all duration-300 cursor-pointer md:hover:gap-2">
                    <svg class="w-5 h-5 shrink-0 transition-transform duration-300 group-hover:rotate-6 group-hover:scale-110 group-active:scale-95" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H6a2 2 0 01-2-2V7a2 2 0 012-2h5a2 2 0 012 2v1"/>
                    </svg>
                    <span class="max-w-0 opacity-0 group-hover:max-w-[5rem] group-hover:opacity-100 transition-all duration-300 overflow-hidden whitespace-nowrap text-sm font-semibold hidden md:inline-block">Keluar</span>
                </button>
            </form>
        </div>

    </div>
</header>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const header = document.getElementById('mahasiswa-header');
        const pill = document.getElementById('header-pill');
        if (!header || !pill) return;

        let lastY = window.scrollY;
        let ticking = false;

        function update() {
            const y = window.scrollY;
            const scrolled = y > 10;

            pill.classList.toggle('shadow-xl', scrolled);
            pill.classList.toggle('shadow-orange-300/50', scrolled);
            pill.classList.toggle('ring-orange-300/80', scrolled);

            const hide = y > lastY && y > 160 && !header.contains(document.activeElement);
            header.style.transform = hide ? 'translateY(-130%)' : '';
            lastY = y;
            ticking = false;
        }

        window.addEventListener('scroll', function () {
            if (!ticking) { requestAnimationFrame(update); ticking = true; }
        }, { passive: true });
    });
</script>