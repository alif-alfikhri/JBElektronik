@php
    $isAuth = auth()->check();
    $unreadMessagesCount = $isAuth
        ? \App\Models\Message::where('receiver_id', auth()->id())->whereNull('read_at')->count()
        : 0;
    $userInitial = \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(auth()->user()?->name ?? 'M', 0, 1));
    $cartBadge = isset($cartCount) ? (int) $cartCount : 0;

    // type: link | avatar
    $navItems = [
        ['type' => 'link', 'auth' => true, 'route' => 'mahasiswa.dashboard', 'active' => request()->routeIs('mahasiswa.dashboard'), 'label' => 'Katalog',
         'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
        ['type' => 'link', 'auth' => true, 'route' => 'mahasiswa.toko.index', 'active' => request()->routeIs('mahasiswa.toko.*'), 'label' => 'Toko Saya',
         'icon' => 'M3 9l1.5-4.5A2 2 0 016.4 3h11.2a2 2 0 011.9 1.5L21 9M3 9h18M4 9v10a2 2 0 002 2h12a2 2 0 002-2V9M9 21v-6h6v6'],
        ['type' => 'link', 'route' => 'mahasiswa.chat.index', 'active' => request()->routeIs('mahasiswa.chat.*'), 'label' => 'Pesan', 'badge' => $unreadMessagesCount, 'pulse' => true,
         'icon' => 'M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z'],
        ['type' => 'link', 'route' => 'mahasiswa.cart.index', 'active' => request()->routeIs('mahasiswa.cart.*'), 'label' => 'Keranjang', 'badge' => $cartBadge,
         'icon' => 'M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z'],
        ['type' => 'avatar', 'auth' => true, 'route' => 'mahasiswa.profile.index', 'active' => request()->routeIs('mahasiswa.profile.*'), 'label' => 'Akun'],
    ];
@endphp

<style>
    /* Animasi getar logo saat kursor mengarah ke tombol merek */
    @keyframes logoShake {
        0%, 100% { transform: rotate(0deg) scale(1); }
        15%      { transform: rotate(-14deg) scale(1.08); }
        30%      { transform: rotate(14deg) scale(1.08); }
        45%      { transform: rotate(-11deg) scale(1.06); }
        60%      { transform: rotate(11deg) scale(1.06); }
        75%      { transform: rotate(-6deg) scale(1.03); }
        90%      { transform: rotate(6deg) scale(1.03); }
    }
    .brand-pill:hover .brand-logo-wrap,
    .brand-pill:focus-visible .brand-logo-wrap {
        animation: logoShake .55s cubic-bezier(.36,.07,.19,.97) both;
    }

    /* Teks merek tersembunyi saat diam (lingkaran penuh), muncul saat hover */
    .brand-label {
        max-width: 0;
        opacity: 0;
        padding-left: 0;
        padding-right: 0;
        overflow: hidden;
        white-space: nowrap;
        transition: max-width .38s cubic-bezier(.22,1,.36,1),
                    opacity .28s ease,
                    padding .38s cubic-bezier(.22,1,.36,1);
    }
    .brand-pill:hover .brand-label,
    .brand-pill:focus-visible .brand-label {
        max-width: 130px;
        opacity: 1;
        padding-left: .5rem;
        padding-right: .625rem;
    }

    /* Blob oranye yang meluncur ke item aktif / item yang di-hover */
    #dock-blob {
        position: absolute; left: 0; top: 0; z-index: 0; pointer-events: none; opacity: 0;
        border-radius: 9999px;
        background: linear-gradient(135deg, #fb923c, #f97316 55%, #f59e0b);
        box-shadow: 0 8px 22px -4px rgba(249,115,22,.65), inset 0 1px 0 rgba(255,255,255,.35);
    }
    #dock-blob.is-ready {
        transition: transform .45s cubic-bezier(.34,1.4,.5,1), width .45s cubic-bezier(.34,1.4,.5,1),
                    height .3s ease, opacity .25s ease;
    }

    /* Teks putih hanya pada item yang sedang tertutup blob */
    .dock-item.is-on { color: #fff; }
    .dock-avatar { background: #ffedd5; color: #ea580c; transition: background-color .2s, color .2s; }
    .dock-item.is-on .dock-avatar { background: #fff; color: #ea580c; }

    /* Dock bersembunyi saat scroll turun, muncul lagi saat scroll naik */
    #dock-wrap { transition: transform .5s cubic-bezier(.22,1,.36,1); }
    #dock-wrap.is-hidden { transform: translateY(calc(100% + 1.5rem)); }

    /* Tooltip nama menu (hanya perangkat dengan mouse, layar sm+) */
    @media (hover: hover) and (min-width: 640px) {
        .dock-item[data-tip]::after {
            content: attr(data-tip);
            position: absolute; left: 50%; bottom: calc(100% + 16px);
            transform: translateX(-50%) translateY(4px);
            padding: 4px 10px; border-radius: 8px;
            background: #ea580c; color: #fff;
            font-size: 11px; font-weight: 700; white-space: nowrap;
            opacity: 0; pointer-events: none;
            transition: opacity .2s, transform .2s;
            box-shadow: 0 8px 24px rgba(234,88,12,.35);
        }
        .dock-item[data-tip]:hover::after { opacity: 1; transform: translateX(-50%) translateY(0); }
    }

    @keyframes badgeGlow {
        0%, 100% { box-shadow: 0 0 0 0 rgba(239,68,68,.55); }
        50%      { box-shadow: 0 0 0 6px rgba(239,68,68,0); }
    }
    .badge-pulse { animation: badgeGlow 2.2s ease-out infinite; }

    @media (prefers-reduced-motion: reduce) {
        #dock-blob.is-ready, #dock-wrap, .brand-label { transition: none; }
        .badge-pulse, .brand-pill:hover .brand-logo-wrap, .brand-pill:focus-visible .brand-logo-wrap { animation: none !important; }
        .dock-item::after { display: none; }
    }
</style>

<header id="mahasiswa-header">
    <!-- Merek bulat melayang di pojok kiri atas (tetap di tempat saat di-scroll) -->
    <a href="{{ route('mahasiswa.dashboard') }}" title="Beranda Jualin PCR" aria-label="Beranda Jualin PCR"
       class="brand-pill fixed top-3 left-3 sm:top-5 sm:left-6 z-40 inline-flex items-center rounded-full bg-white/85 backdrop-blur-md ring-1 ring-orange-200/80 shadow-md shadow-orange-200/40 hover:shadow-lg hover:shadow-orange-300/50 p-1.5 transition-shadow duration-300 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-orange-500">
        <span class="brand-logo-wrap w-9 h-9 shrink-0 rounded-full bg-gradient-to-br from-orange-400 via-orange-500 to-amber-600 flex items-center justify-center shadow-xs">
            <img src="{{ asset('images/logosaja.png') }}" alt="" class="w-5 h-5 object-contain">
        </span>
        <span class="brand-label font-display text-sm font-extrabold text-orange-600 tracking-tight">Jualin PCR</span>
    </a>

    <!-- Dock navigasi -->
    <div id="dock-wrap" class="fixed inset-x-0 z-50 flex justify-center px-2 pointer-events-none"
         style="bottom: calc(env(safe-area-inset-bottom, 0px) + .75rem)">
        <nav aria-label="Menu utama" class="pointer-events-auto max-w-full">
            <div id="dock-track" class="relative flex items-center gap-0.5 sm:gap-1 rounded-full bg-white/85 backdrop-blur-xl ring-1 ring-orange-200/80 shadow-xl shadow-orange-300/40 p-1.5">
                <span id="dock-blob" aria-hidden="true"></span>

                @foreach($navItems as $item)
                    @if(!empty($item['auth']) && !$isAuth)
                        @continue
                    @endif
                    @php
                        $isActive = $item['active'] ?? false;
                        $isChatMenu = ($item['route'] ?? '') === 'mahasiswa.chat.index';
                        $badgeVal = (int) ($item['badge'] ?? 0);
                    @endphp

                    <a href="{{ route($item['route']) }}" data-dock @if($isActive) aria-current="page" @else data-tip="{{ $item['label'] }}" @endif
                       aria-label="{{ $item['label'] }}" title="{{ $item['label'] }}"
                       class="dock-item relative z-10 inline-flex items-center justify-center gap-2 h-11 min-w-[2.75rem] sm:h-12 sm:min-w-[3rem] px-2.5 sm:px-3.5 rounded-full text-sm font-semibold transition-colors duration-200 select-none focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-orange-400
                              text-orange-700/80 {{ $isActive ? 'is-on' : '' }}">
                        @if($item['type'] === 'avatar')
                            <span class="dock-avatar w-7 h-7 rounded-full flex items-center justify-center text-xs font-extrabold shrink-0">{{ $userInitial }}</span>
                        @else
                            <svg class="w-[22px] h-[22px] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $item['icon'] }}"/>
                            </svg>
                        @endif

                        @if($isActive)
                            <span class="hidden sm:inline whitespace-nowrap">{{ $item['label'] }}</span>
                        @endif

                        @if($isChatMenu || $badgeVal > 0)
                            <span @if($isChatMenu) id="dock-chat-badge" @endif
                                  class="{{ $badgeVal > 0 ? '' : 'hidden' }} absolute top-0.5 right-0.5 min-w-[17px] h-[17px] px-1 rounded-full bg-gradient-to-br from-red-500 to-rose-600 text-white text-[10px] font-bold flex items-center justify-center ring-2 ring-white {{ !empty($item['pulse']) ? 'badge-pulse' : '' }}">
                                <span @if($isChatMenu) id="dock-chat-badge-text" @endif class="tabular-nums">{{ $badgeVal > 99 ? '99+' : $badgeVal }}</span>
                            </span>
                        @endif
                    </a>
                @endforeach

                <span class="relative z-10 w-px h-6 bg-orange-200 mx-0.5 shrink-0" aria-hidden="true"></span>

                @if($isAuth)
                    <form method="POST" action="{{ route('logout') }}" class="relative z-10 m-0 inline-flex shrink-0">
                        @csrf
                        <button type="submit" aria-label="Keluar" title="Keluar" data-tip="Keluar"
                                class="dock-item relative inline-flex items-center justify-center h-11 w-11 sm:h-12 sm:w-12 rounded-full text-red-500 hover:bg-red-50 hover:text-red-600 transition-colors duration-200 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-300">
                            <svg class="w-[22px] h-[22px]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H6a2 2 0 01-2-2V7a2 2 0 012-2h5a2 2 0 012 2v1"/>
                            </svg>
                        </button>
                    </form>
                @elseif(\Illuminate\Support\Facades\Route::has('login'))
                    <a href="{{ route('login') }}" class="relative z-10 inline-flex items-center h-11 sm:h-12 px-4 rounded-full bg-gradient-to-r from-orange-500 to-amber-500 text-white text-sm font-bold">Masuk</a>
                @endif
            </div>
        </nav>
    </div>
</header>

<script>
    (function () {
        const wrap = document.getElementById('dock-wrap');
        const track = document.getElementById('dock-track');
        const blob = document.getElementById('dock-blob');
        if (!wrap || !track || !blob) return;

        const items = Array.from(track.querySelectorAll('[data-dock]'));
        const active = track.querySelector('[aria-current="page"]');

        function moveTo(el) {
            items.forEach(function (i) { i.classList.toggle('is-on', i === el); });
            if (!el) { blob.style.opacity = '0'; return; }
            blob.style.opacity = '1';
            blob.style.width = el.offsetWidth + 'px';
            blob.style.height = el.offsetHeight + 'px';
            blob.style.transform = 'translate(' + el.offsetLeft + 'px,' + el.offsetTop + 'px)';
        }

        // Posisi awal tanpa animasi, lalu aktifkan transisi
        moveTo(active);
        requestAnimationFrame(function () { blob.classList.add('is-ready'); });
        window.addEventListener('load', function () { moveTo(active); });
        window.addEventListener('resize', function () { moveTo(active); });

        items.forEach(function (el) {
            el.addEventListener('pointerenter', function (e) { if (e.pointerType === 'mouse') moveTo(el); });
            el.addEventListener('focus', function () { moveTo(el); });
            el.addEventListener('blur', function () { moveTo(active); });
        });
        track.addEventListener('pointerleave', function (e) { if (e.pointerType === 'mouse') moveTo(active); });

        // Sembunyi saat scroll turun, muncul saat scroll naik
        let lastY = window.scrollY, ticking = false;
        function update() {
            const y = window.scrollY;
            const hide = y > lastY && y > 160 && !wrap.contains(document.activeElement);
            wrap.classList.toggle('is-hidden', hide);
            lastY = y; ticking = false;
        }
        window.addEventListener('scroll', function () {
            if (!ticking) { requestAnimationFrame(update); ticking = true; }
        }, { passive: true });

        // Polling badge pesan belum dibaca tanpa perlu refresh
        @if($isAuth && \Illuminate\Support\Facades\Route::has('mahasiswa.chat.poll-inbox'))
            const chatBadge = document.getElementById('dock-chat-badge');
            const chatBadgeText = document.getElementById('dock-chat-badge-text');
            const pollInboxUrl = @json(route('mahasiswa.chat.poll-inbox'));

            async function refreshUnreadBadge() {
                if (document.hidden || !chatBadge || !chatBadgeText) return;
                try {
                    const res = await fetch(pollInboxUrl, {
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                    });
                    if (!res.ok) return;
                    const data = await res.json();
                    const total = Number(data.unread_total || 0);
                    chatBadge.classList.toggle('hidden', total <= 0);
                    chatBadgeText.textContent = total > 99 ? '99+' : String(total);
                    moveTo(active);
                    window.dispatchEvent(new CustomEvent('jualin:inbox-updated', { detail: data }));
                } catch (e) { /* abaikan gangguan jaringan sementara */ }
            }

            setInterval(refreshUnreadBadge, 3000);
            document.addEventListener('visibilitychange', () => {
                if (!document.hidden) refreshUnreadBadge();
            });
        @endif
    })();
</script>