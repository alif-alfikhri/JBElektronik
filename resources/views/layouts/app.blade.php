<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>@yield('title', 'Jual Beli Elektronik Mahasiswa - PCR')</title>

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
            html { scroll-behavior: smooth; }

            /* Transisi halus antarhalaman */
            @view-transition { navigation: auto; }
            ::view-transition-old(root),
            ::view-transition-new(root) {
                animation-duration: 0.24s;
                animation-timing-function: cubic-bezier(0.22, 1, 0.36, 1);
            }

            @keyframes pageFadeIn {
                from { opacity: 0; transform: translateY(8px); }
                to { opacity: 1; transform: translateY(0); }
            }
            .page-smooth-enter { animation: pageFadeIn 0.28s cubic-bezier(0.22, 1, 0.36, 1) both; }

            /* Progress bar dengan efek bergerak */
            #top-nav-progress {
                position: fixed; top: 0; left: 0; height: 3px; width: 0%;
                background: linear-gradient(90deg, #f97316, #f59e0b, #ea580c, #f97316);
                background-size: 200% 100%;
                animation: progressStripe 1.2s linear infinite;
                z-index: 9999; opacity: 0;
                transition: width 0.3s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.2s ease;
                pointer-events: none;
                box-shadow: 0 0 12px rgba(249, 115, 22, 0.5);
            }
            #top-nav-progress::after {
                content: ""; position: absolute; right: 0; top: 50%;
                width: 8px; height: 8px; border-radius: 999px;
                background: #fbbf24;
                transform: translateY(-50%);
                box-shadow: 0 0 10px 2px rgba(251, 191, 36, 0.7);
            }
            @keyframes progressStripe {
                0% { background-position: 0% 50%; }
                100% { background-position: 200% 50%; }
            }

            /* Tipografi & aksen */
            h1, h2, h3 { font-family: "Bricolage Grotesque", "DM Sans", sans-serif; letter-spacing: -0.01em; }
            ::selection { background: #fdba74; color: #431407; }

            /* Scrollbar kustom tanpa panah atas/bawah */
            html::-webkit-scrollbar { width: 10px; }
            html::-webkit-scrollbar-track { background: #fff7ed; }
            html::-webkit-scrollbar-thumb {
                background: linear-gradient(180deg, #fb923c, #f97316);
                border-radius: 999px; border: 2px solid #fff7ed;
            }
            html::-webkit-scrollbar-button,
            *::-webkit-scrollbar-button {
                display: none !important;
                width: 0 !important;
                height: 0 !important;
            }
            @supports not selector(::-webkit-scrollbar) {
                html { scrollbar-color: #fb923c #fff7ed; }
            }

            :focus-visible { outline: 2px solid #ea580c; outline-offset: 2px; }

            body::before {
                content: ""; position: fixed; inset: 0; z-index: -1; pointer-events: none;
                background:
                    radial-gradient(700px 500px at 90% -5%, rgba(251,146,60,.18), transparent 70%),
                    radial-gradient(600px 420px at -5% 105%, rgba(251,191,36,.16), transparent 70%),
                    radial-gradient(400px 300px at 50% 50%, rgba(254,215,170,.05), transparent 70%);
            }

            /* Back to top */
            #back-to-top {
                transition: opacity .3s cubic-bezier(0.22,1,0.36,1),
                            transform .3s cubic-bezier(0.22,1,0.36,1),
                            box-shadow .3s ease;
            }
            #back-to-top.is-hidden { opacity: 0; transform: translateY(16px) scale(0.9); pointer-events: none; }
            #back-to-top:hover { box-shadow: 0 12px 28px -6px rgba(249,115,22,.55), 0 0 0 4px rgba(253,186,116,.35); }

            /* Modal entrance */
            @keyframes modalBackdropIn {
                from { opacity: 0; }
                to { opacity: 1; }
            }
            @keyframes modalCardIn {
                from { opacity: 0; transform: translateY(20px) scale(0.94); }
                to { opacity: 1; transform: translateY(0) scale(1); }
            }
            .modal-backdrop { animation: modalBackdropIn .35s ease-out both; }
            .modal-card { animation: modalCardIn .45s cubic-bezier(0.22,1,0.36,1) both; }

            /* Warning icon pulse */
            @keyframes warningPulse {
                0%, 100% { box-shadow: 0 0 0 0 rgba(251, 146, 60, 0.55); }
                50% { box-shadow: 0 0 0 10px rgba(251, 146, 60, 0); }
            }
            .warning-pulse { animation: warningPulse 2.2s ease-out infinite; }

            /* Countdown digit pulse (untuk detik) */
            @keyframes digitPulse {
                0%, 100% { transform: scale(1); }
                50% { transform: scale(1.06); }
            }
            .digit-pulse { animation: digitPulse 1s ease-in-out infinite; }

            /* Shine button */
            .btn-shine { position: relative; overflow: hidden; }
            .btn-shine::after {
                content: ""; position: absolute; inset: 0;
                background: linear-gradient(110deg, transparent 40%, rgba(255,255,255,.5) 50%, transparent 60%);
                transform: translateX(-110%);
                transition: transform 1s cubic-bezier(0.22,1,0.36,1);
            }
            .btn-shine:hover::after { transform: translateX(110%); }

            /* Grain */
            .grain::before {
                content: ""; position: absolute; inset: 0; pointer-events: none; border-radius: inherit;
                opacity: .10; mix-blend-mode: overlay;
                background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 240 240' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.85' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
            }
            .dots-w { background-image: radial-gradient(circle, rgba(255,255,255,.30) 1px, transparent 1px); background-size: 20px 20px; }

            @media (prefers-reduced-motion: reduce) {
                *, *::before, *::after { animation: none !important; transition: none !important; }
            }
        </style>
        @stack('styles')
    </head>
    <body class="min-h-screen bg-gradient-to-br from-orange-50 via-amber-50/50 to-orange-100/70 flex flex-col antialiased font-sans text-stone-800">
        <!-- Indikator Progress Pindah Halaman -->
        <div id="top-nav-progress"></div>

        <div class="min-h-screen flex flex-col">
            <!-- Panggil Partial Header -->
            @include('partials.header')

            <!-- Main Content Dinamis -->
            <main class="flex-1 container mx-auto px-4 sm:px-6 lg:px-8 py-8 page-smooth-enter">
                @yield('content')
            </main>

            <!-- Panggil Partial Footer -->
            @include('partials.footer')
        </div>

        <!-- Tombol Kembali ke Atas -->
        <button type="button" id="back-to-top" aria-label="Kembali ke atas"
            class="is-hidden group fixed bottom-5 right-5 z-40 w-12 h-12 rounded-full bg-gradient-to-br from-orange-500 via-orange-500 to-amber-500 text-white shadow-lg shadow-orange-400/50 hover:scale-105 active:scale-95 flex items-center justify-center cursor-pointer ring-1 ring-white/30">
            <svg class="w-5 h-5 transition-transform duration-300 group-hover:-translate-y-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 15l7-7 7 7"/>
            </svg>
        </button>

        <!-- Pop-up Peringatan Pelanggaran dari Admin -->
        @auth
            @php
                $activeWarning = \App\Models\UserWarning::where('user_id', auth()->id())
                    ->where('is_read', false)
                    ->latest()
                    ->first();

                $reportedSubjectLabel = null;
                $reportedProductName = null;

                if ($activeWarning) {
                    $linkedReport = null;

                    if (!empty($activeWarning->report_id)) {
                        $linkedReport = \App\Models\Report::with('product')->find($activeWarning->report_id);
                    }

                    if (!$linkedReport) {
                        $linkedReport = \App\Models\Report::with('product')
                            ->where('reported_user_id', auth()->id())
                            ->latest()
                            ->first();
                    }

                    if ($linkedReport) {
                        if ($linkedReport->target_type === 'product') {
                            $reportedSubjectLabel = 'Barang';
                            $reportedProductName = $linkedReport->product->nama_barang
                                ?? ($activeWarning->product->nama_barang ?? 'Barang telah dihapus');
                        } elseif ($linkedReport->target_type === 'user') {
                            $reportedSubjectLabel = 'Akun ';
                        }
                    }
                }
            @endphp

            @if($activeWarning)
                <div style="position: fixed; top: 0; right: 0; bottom: 0; left: 0; width: 100vw; height: 100vh; z-index: 2147483647;"
                     class="modal-backdrop flex items-center justify-center p-4 bg-stone-950/70 backdrop-blur-sm">
                    <div class="modal-card relative bg-white rounded-[1.75rem] shadow-2xl shadow-orange-950/20 max-w-md w-full overflow-hidden ring-1 ring-amber-200/80">
                        <!-- Accent line -->
                        <span class="pointer-events-none absolute inset-x-16 top-0 h-px bg-gradient-to-r from-transparent via-amber-400 to-transparent"></span>

                        <!-- Blob -->
                        <div class="pointer-events-none absolute -top-16 -right-16 w-40 h-40 rounded-full bg-amber-200/60 blur-3xl"></div>
                        <div class="pointer-events-none absolute -bottom-16 -left-16 w-40 h-40 rounded-full bg-orange-200/40 blur-3xl"></div>

                        <!-- Header -->
                        <div class="relative px-6 pt-6 pb-4">
                            <div class="flex items-start gap-3.5">
                                <div class="warning-pulse relative w-12 h-12 rounded-2xl bg-gradient-to-br from-amber-400 to-orange-500 text-white flex items-center justify-center shrink-0 shadow-lg shadow-orange-300/50">
                                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="currentColor">
                                        <path fill-rule="evenodd" d="M9.401 3.003c1.155-2 4.043-2 5.197 0l7.355 12.748c1.154 2-.29 4.5-2.599 4.5H4.645c-2.309 0-3.752-2.5-2.598-4.5L9.4 3.003zM12 8.25a.75.75 0 01.75.75v3.75a.75.75 0 01-1.5 0V9a.75.75 0 01.75-.75zm0 8.25a.75.75 0 100-1.5.75.75 0 000 1.5z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-amber-100 text-amber-800">
                                        <span class="w-1 h-1 rounded-full bg-amber-500 animate-pulse"></span>
                                        Peringatan Admin
                                    </span>
                                    <h3 class="font-display text-lg font-extrabold text-stone-900 mt-1.5 leading-tight">Pemberitahuan Pelanggaran Akun</h3>
                                </div>
                            </div>
                        </div>

                        <div class="relative px-6 pb-6 space-y-4">
                            @if($reportedSubjectLabel)
                                <div class="rounded-2xl bg-gradient-to-br from-orange-50 to-amber-50 ring-1 ring-orange-200/70 p-3.5 space-y-1">
                                    <div class="flex items-start gap-2 text-xs">
                                        <svg class="w-3.5 h-3.5 text-orange-500 shrink-0 mt-px" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5a1.99 1.99 0 011.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.99 1.99 0 013 12V7a4 4 0 014-4z"/></svg>
                                        <div>
                                            <span class="text-[10px] uppercase tracking-wider font-bold text-orange-700">Yang Dilaporkan</span>
                                            <p class="font-bold text-stone-800 mt-0.5">{{ $reportedSubjectLabel }}</p>
                                        </div>
                                    </div>
                                    @if($reportedSubjectLabel === 'Barang' && !empty($reportedProductName))
                                        <div class="pt-1.5 mt-1.5 border-t border-orange-200/70 text-xs">
                                            <span class="text-[10px] uppercase tracking-wider font-bold text-orange-700">Nama Barang</span>
                                            <p class="font-semibold text-amber-900 mt-0.5 truncate">{{ $reportedProductName }}</p>
                                        </div>
                                    @endif
                                </div>
                            @endif

                            <p class="text-xs text-stone-600 leading-relaxed">
                                Akun Anda mendapatkan peringatan dari admin dengan alasan berikut:
                            </p>

                            <div class="relative rounded-2xl bg-amber-50/80 ring-1 ring-amber-200 p-4 text-sm text-stone-800 whitespace-pre-line leading-relaxed">
                                <span class="absolute left-0 top-4 bottom-4 w-1 rounded-r-full bg-gradient-to-b from-amber-400 to-orange-500"></span>
                                <div class="pl-3">{{ $activeWarning->reason }}</div>
                            </div>

                            <form action="{{ route('mahasiswa.warnings.acknowledge', $activeWarning->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn-shine w-full py-3 px-4 rounded-2xl bg-gradient-to-r from-amber-500 via-orange-500 to-amber-500 hover:from-amber-600 hover:to-orange-600 text-white text-sm font-bold shadow-lg shadow-orange-300/50 hover:shadow-xl hover:-translate-y-0.5 active:translate-y-0 transition-all cursor-pointer">
                                    <span class="relative inline-flex items-center gap-2">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                        Saya Mengerti &amp; Lanjutkan
                                    </span>
                                </button>
                            </form>

                            <p class="text-[10px] text-center text-stone-400">Dengan menekan tombol di atas, Anda telah membaca peringatan ini.</p>
                        </div>
                    </div>
                </div>
            @endif
        @endauth

        <!-- Script Prefetch & Transisi Navigasi Smooth -->
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const progressBar = document.getElementById('top-nav-progress');
                const prefetched = new Set();

                function prefetchUrl(url) {
                    if (!url || prefetched.has(url)) return;
                    if (!url.startsWith(window.location.origin)) return;

                    prefetched.add(url);
                    const link = document.createElement('link');
                    link.rel = 'prefetch';
                    link.href = url;
                    document.head.appendChild(link);
                }

                document.querySelectorAll('a[href]').forEach(function (anchor) {
                    const href = anchor.getAttribute('href');
                    if (!href || href.startsWith('#') || href.startsWith('javascript:')) return;

                    anchor.addEventListener('pointerenter', function () {
                        prefetchUrl(anchor.href);
                    }, { passive: true });

                    anchor.addEventListener('touchstart', function () {
                        prefetchUrl(anchor.href);
                    }, { passive: true });

                    anchor.addEventListener('click', function (e) {
                        if (
                            e.defaultPrevented ||
                            e.button !== 0 ||
                            e.metaKey ||
                            e.ctrlKey ||
                            e.shiftKey ||
                            e.altKey ||
                            anchor.target === '_blank'
                        ) {
                            return;
                        }

                        if (anchor.href.startsWith(window.location.origin) && progressBar) {
                            progressBar.style.opacity = '1';
                            progressBar.style.width = '75%';
                        }
                    });
                });

                window.addEventListener('pageshow', function () {
                    if (progressBar) {
                        progressBar.style.width = '100%';
                        setTimeout(function () {
                            progressBar.style.opacity = '0';
                            progressBar.style.width = '0%';
                        }, 200);
                    }
                });

                // Angkat overlay modal ke <body> agar shadow penuh
                const mainEl = document.querySelector('main');
                if (mainEl) {
                    mainEl.querySelectorAll('div[class*="fixed"][class*="inset-0"]').forEach(function (overlayEl) {
                        if (overlayEl.id === 'user-suspend-popup') return;
                        document.body.appendChild(overlayEl);
                        overlayEl.style.position = 'fixed';
                        overlayEl.style.top = '0';
                        overlayEl.style.right = '0';
                        overlayEl.style.bottom = '0';
                        overlayEl.style.left = '0';
                        overlayEl.style.width = '100vw';
                        overlayEl.style.height = '100vh';
                        overlayEl.style.zIndex = '2147483640';
                    });
                }
            });
        </script>

        <script>
            (function () {
                const btn = document.getElementById('back-to-top');
                if (!btn) return;
                const toggle = () => btn.classList.toggle('is-hidden', window.scrollY < 400);
                toggle();
                window.addEventListener('scroll', toggle, { passive: true });
                btn.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
            })();
        </script>

        @stack('scripts')

        <!-- Pop-up Suspend Terkunci (Hitungan Mundur Jam, Menit, Detik) -->
        @auth
            @php
                $authUser = auth()->user();
                $isUserSuspended = $authUser && (
                    method_exists($authUser, 'isSuspended')
                        ? $authUser->isSuspended()
                        : (!empty($authUser->suspended_until) && now()->lt(\Carbon\Carbon::parse($authUser->suspended_until)))
                );
                $suspendedUntilTimestamp = ($isUserSuspended && !empty($authUser->suspended_until))
                    ? \Carbon\Carbon::parse($authUser->suspended_until)->timestamp
                    : 0;
            @endphp

            @if(empty($activeWarning) && $isUserSuspended && $suspendedUntilTimestamp > 0)
                <div
                    id="user-suspend-popup"
                    data-target-ts="{{ $suspendedUntilTimestamp }}"
                    style="position: fixed; top: 0; right: 0; bottom: 0; left: 0; width: 100vw; height: 100vh; z-index: 2147483647;"
                    class="modal-backdrop flex items-center justify-center p-4 bg-stone-950/80 backdrop-blur-sm select-none"
                >
                    <div class="modal-card relative bg-white rounded-[1.75rem] shadow-2xl shadow-orange-950/25 max-w-md w-full overflow-hidden ring-1 ring-orange-300/60">
                        <!-- Accent line -->
                        <span class="pointer-events-none absolute inset-x-16 top-0 h-px bg-gradient-to-r from-transparent via-orange-400 to-transparent"></span>

                        <!-- Blob -->
                        <div class="pointer-events-none absolute -top-20 -right-20 w-52 h-52 rounded-full bg-orange-200/60 blur-3xl"></div>
                        <div class="pointer-events-none absolute -bottom-20 -left-20 w-52 h-52 rounded-full bg-amber-200/50 blur-3xl"></div>

                        <!-- Header -->
                        <div class="relative px-6 pt-7 pb-4 text-center">
                            <div class="relative w-16 h-16 mx-auto mb-4">
                                <div class="absolute inset-0 rounded-full bg-orange-200/60 blur-md"></div>
                                <div class="relative w-16 h-16 rounded-full bg-gradient-to-br from-orange-500 via-orange-500 to-amber-500 text-white flex items-center justify-center shadow-xl shadow-orange-400/50 ring-4 ring-white">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                    </svg>
                                </div>
                            </div>
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-orange-100 text-orange-700">
                                <span class="w-1 h-1 rounded-full bg-orange-500 animate-pulse"></span>
                                Akun Sedang Disuspend
                            </span>
                            <h2 class="font-display text-xl font-extrabold text-stone-900 mt-2 leading-tight">Akses Akun Sementara Dibekukan</h2>
                        </div>

                        <div class="relative px-6 pb-6 space-y-4">
                            <p class="text-xs text-stone-500 leading-relaxed text-center">
                                Akun Anda sedang dalam masa suspend akibat pelanggaran aturan. Pop-up ini tidak dapat ditutup hingga hitungan mundur berakhir.
                            </p>

                            @if(!empty($authUser->suspend_reason))
                                <div class="relative rounded-2xl bg-gradient-to-br from-orange-50 to-amber-50 ring-1 ring-orange-200 p-3.5 text-xs">
                                    <span class="absolute left-0 top-3 bottom-3 w-1 rounded-r-full bg-gradient-to-b from-orange-400 to-amber-500"></span>
                                    <span class="text-[10px] uppercase tracking-wider font-bold text-orange-700 block mb-1">Alasan</span>
                                    <span class="whitespace-pre-line text-stone-700 leading-relaxed pl-3 block">{{ $authUser->suspend_reason }}</span>
                                </div>
                            @endif

                            <!-- Countdown -->
                            <div class="grid grid-cols-3 gap-2.5 pt-2">
                                <div class="relative rounded-2xl bg-gradient-to-br from-orange-500 via-orange-500 to-amber-500 text-white overflow-hidden ring-1 ring-orange-300/60 shadow-lg shadow-orange-400/40">
                                    <div class="pointer-events-none absolute inset-0 dots-w opacity-20"></div>
                                    <div class="relative py-3 px-2 text-center">
                                        <div id="suspend-cd-hours" class="font-display text-3xl font-extrabold tabular-nums leading-none">00</div>
                                        <div class="text-[10px] font-bold uppercase tracking-widest text-orange-100 mt-1.5">Jam</div>
                                    </div>
                                </div>
                                <div class="relative rounded-2xl bg-gradient-to-br from-orange-500 via-orange-500 to-amber-500 text-white overflow-hidden ring-1 ring-orange-300/60 shadow-lg shadow-orange-400/40">
                                    <div class="pointer-events-none absolute inset-0 dots-w opacity-20"></div>
                                    <div class="relative py-3 px-2 text-center">
                                        <div id="suspend-cd-minutes" class="font-display text-3xl font-extrabold tabular-nums leading-none">00</div>
                                        <div class="text-[10px] font-bold uppercase tracking-widest text-orange-100 mt-1.5">Menit</div>
                                    </div>
                                </div>
                                <div class="relative rounded-2xl bg-gradient-to-br from-orange-500 via-orange-500 to-amber-500 text-white overflow-hidden ring-1 ring-orange-300/60 shadow-lg shadow-orange-400/40">
                                    <div class="pointer-events-none absolute inset-0 dots-w opacity-25"></div>
                                    <div class="relative py-3 px-2 text-center">
                                        <div id="suspend-cd-seconds" class="font-display text-3xl font-extrabold tabular-nums leading-none digit-pulse">00</div>
                                        <div class="text-[10px] font-bold uppercase tracking-widest text-orange-100 mt-1.5">Detik</div>
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center justify-center gap-1.5 pt-1 text-[10px] text-stone-400">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                Halaman akan termuat ulang otomatis setelah waktu habis
                            </div>
                        </div>
                    </div>
                </div>

                <script>
                    (function () {
                        const suspendPopup = document.getElementById('user-suspend-popup');
                        if (!suspendPopup) return;

                        document.documentElement.classList.add('overflow-hidden');
                        document.body.classList.add('overflow-hidden');

                        const targetMs = Number(suspendPopup.dataset.targetTs || 0) * 1000;
                        const hoursEl = document.getElementById('suspend-cd-hours');
                        const minutesEl = document.getElementById('suspend-cd-minutes');
                        const secondsEl = document.getElementById('suspend-cd-seconds');

                        const padTwo = (val) => String(Math.max(0, val)).padStart(2, '0');

                        const updateCountdown = () => {
                            const remainingMs = targetMs - Date.now();
                            if (remainingMs <= 0) {
                                if (hoursEl) hoursEl.textContent = '00';
                                if (minutesEl) minutesEl.textContent = '00';
                                if (secondsEl) secondsEl.textContent = '00';
                                clearInterval(countdownInterval);
                                document.documentElement.classList.remove('overflow-hidden');
                                document.body.classList.remove('overflow-hidden');
                                suspendPopup.remove();
                                window.location.reload();
                                return;
                            }

                            const totalSeconds = Math.floor(remainingMs / 1000);
                            const hours = Math.floor(totalSeconds / 3600);
                            const minutes = Math.floor((totalSeconds % 3600) / 60);
                            const seconds = totalSeconds % 60;

                            if (hoursEl) hoursEl.textContent = padTwo(hours);
                            if (minutesEl) minutesEl.textContent = padTwo(minutes);
                            if (secondsEl) secondsEl.textContent = padTwo(seconds);
                        };

                        updateCountdown();
                        const countdownInterval = setInterval(updateCountdown, 1000);
                    })();
                </script>
            @endif
        @endauth
    </body>
</html>
