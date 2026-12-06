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

<header id="mahasiswa-header" class="sticky top-0 z-50 py-3 transition-transform duration-500 ease-[cubic-bezier(0.22,1,0.36,1)]">
    <div class="container mx-auto px-3 sm:px-6 relative">

        <div id="header-pill" class="max-w-5xl mx-auto flex items-center gap-1 sm:gap-1.5 rounded-full bg-white/80 backdrop-blur-xl ring-1 ring-orange-200/70 shadow-lg shadow-orange-200/30 px-2 py-1.5 transition-shadow duration-300">

            <!-- Logo -->
            <a href="{{ route('mahasiswa.dashboard') }}" title="Beranda Jualin PCR" class="group flex items-center gap-2.5 pr-1 sm:pr-3 shrink-0">
                <span class="w-11 h-11 rounded-full bg-gradient-to-br from-orange-400 via-orange-500 to-amber-600 flex items-center justify-center shadow-md shadow-orange-300/50 transition-transform duration-500 group-hover:rotate-12 group-hover:scale-105">
                    <img src="{{ asset('images/logosaja.png') }}" alt="Logo Jualin" class="w-6 h-6 object-contain">
                </span>
                <span class="hidden lg:block font-display text-base font-extrabold text-orange-600 leading-none">Jualin PCR</span>
            </a>

            @foreach($navItems as $item)
                @if(!empty($item['auth']) && !auth()->check())
                    @continue
                @endif

                @php
                    $isActive = $item['active'] ?? false;
                    $itemBase = 'nav-item group relative inline-flex items-center h-11 rounded-full transition-all duration-300 ease-out shrink-0 cursor-pointer ';
                    $itemState = $isActive
                        ? 'bg-gradient-to-r from-orange-500 to-amber-500 text-white shadow-md shadow-orange-300/50 px-3.5 gap-2'
                        : 'text-orange-700 hover:bg-orange-100/80 px-3 md:hover:gap-2';
                    $labelBase = 'overflow-hidden whitespace-nowrap text-sm font-semibold transition-all duration-300 hidden md:inline-block ';
                    $labelState = $isActive
                        ? 'max-w-[7rem] opacity-100'
                        : 'max-w-0 opacity-0 group-hover:max-w-[7rem] group-hover:opacity-100';
                @endphp

                @if(!empty($item['gap']))
                    <span class="flex-1" aria-hidden="true"></span>
                @endif

                @if($item['type'] === 'avatar')
                    <a href="{{ route($item['route']) }}" title="Akun Saya" aria-label="Akun Saya" @if($isActive) aria-current="page" @endif
                       class="{{ $itemBase }}{{ $itemState }}">
                        <span class="w-7 h-7 rounded-full flex items-center justify-center text-xs font-extrabold shrink-0 {{ $isActive ? 'bg-white text-orange-600' : 'bg-gradient-to-br from-orange-400 to-amber-500 text-white' }}">{{ $userInitial }}</span>
                        <span class="{{ $labelBase }}{{ $labelState }}">{{ $item['label'] }}</span>
                    </a>
                @else
                    <a href="{{ route($item['route']) }}" title="{{ $item['label'] }}" aria-label="{{ $item['label'] }}" @if($isActive) aria-current="page" @endif
                       class="{{ $itemBase }}{{ $itemState }}">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $item['icon'] }}"/></svg>
                        <span class="{{ $labelBase }}{{ $labelState }}">{{ $item['label'] }}</span>

                        @if(!empty($item['badge']) && $item['badge'] > 0)
                            <span class="absolute -top-0.5 -right-0.5 min-w-[18px] h-[18px] px-1 rounded-full bg-red-600 text-white text-[10px] font-bold flex items-center justify-center ring-2 ring-white">
                                @if(!empty($item['pulse']))<span class="absolute inset-0 rounded-full bg-red-500 animate-ping opacity-60"></span>@endif
                                <span class="relative">{{ $item['badge'] > 99 ? '99+' : $item['badge'] }}</span>
                            </span>
                        @endif
                    </a>
                @endif
            @endforeach

            <!-- Logout -->
            <form method="POST" action="{{ route('logout') }}" class="inline-flex shrink-0 m-0 ml-0.5">
                @csrf
                <button type="submit" title="Logout" aria-label="Logout"
                    class="group inline-flex items-center h-11 px-3 rounded-full text-red-500 hover:bg-red-50 hover:text-red-600 transition-all duration-300 cursor-pointer md:hover:gap-2">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H6a2 2 0 01-2-2V7a2 2 0 012-2h5a2 2 0 012 2v1"/></svg>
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

        // Bayangan lebih tegas saat scroll; header sembunyi saat scroll turun dan muncul lagi saat naik
        let lastY = window.scrollY;
        window.addEventListener('scroll', function () {
            const y = window.scrollY;
            pill.classList.toggle('shadow-xl', y > 10);
            pill.classList.toggle('shadow-orange-300/50', y > 10);
            const hide = y > lastY && y > 160 && !header.contains(document.activeElement);
            header.style.transform = hide ? 'translateY(-130%)' : '';
            lastY = y;
        }, { passive: true });
    });
</script>