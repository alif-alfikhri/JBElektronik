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
            html {
                scroll-behavior: smooth;
            }

            /* Transisi halus antarhalaman (Browser modern) */
            @view-transition {
                navigation: auto;
            }

            ::view-transition-old(root),
            ::view-transition-new(root) {
                animation-duration: 0.22s;
                animation-timing-function: cubic-bezier(0.22, 1, 0.36, 1);
            }

            /* Animasi masuk konten utama */
            @keyframes pageFadeIn {
                from {
                    opacity: 0;
                    transform: translateY(6px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            .page-smooth-enter {
                animation: pageFadeIn 0.24s cubic-bezier(0.22, 1, 0.36, 1) both;
            }

            /* Progress bar tipis di atas layar saat pindah halaman */
            #top-nav-progress {
                position: fixed;
                top: 0;
                left: 0;
                height: 3px;
                width: 0%;
                background: linear-gradient(90deg, #f97316, #f59e0b, #ea580c);
                z-index: 9999;
                opacity: 0;
                transition: width 0.25s ease, opacity 0.2s ease;
                pointer-events: none;
            }

            /* Tampilan modern: judul, seleksi teks, scrollbar, fokus */
            h1, h2, h3 { font-family: "Bricolage Grotesque", "DM Sans", sans-serif; letter-spacing: -0.01em; }
            ::selection { background: #fdba74; color: #431407; }
            html { scrollbar-color: #fb923c #fff7ed; }
            :focus-visible { outline: 2px solid #ea580c; outline-offset: 2px; }
            body::before {
                content: ""; position: fixed; inset: 0; z-index: -1; pointer-events: none;
                background:
                    radial-gradient(600px 400px at 90% -5%, rgba(251,146,60,.22), transparent 70%),
                    radial-gradient(500px 360px at -5% 105%, rgba(251,191,36,.20), transparent 70%);
            }
            #back-to-top { transition: opacity .25s ease, transform .25s ease; }
            #back-to-top.is-hidden { opacity: 0; transform: translateY(12px); pointer-events: none; }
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
            class="is-hidden fixed bottom-5 right-5 z-40 w-12 h-12 rounded-full bg-gradient-to-br from-orange-500 to-amber-500 text-white shadow-lg shadow-orange-300/60 hover:scale-105 flex items-center justify-center cursor-pointer">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 15l7-7 7 7"/></svg>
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
                <div class="fixed inset-0 z-[99] flex items-center justify-center p-4 bg-slate-950/70 backdrop-blur-xs">
                    <div class="bg-white rounded-3xl shadow-2xl max-w-md w-full border-2 border-amber-400 overflow-hidden">
                        <div class="px-6 py-4 bg-gradient-to-r from-amber-50 via-orange-50 to-amber-50 border-b border-amber-200 flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-amber-100 text-amber-600 flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="currentColor">
                                    <path fill-rule="evenodd" d="M9.401 3.003c1.155-2 4.043-2 5.197 0l7.355 12.748c1.154 2-.29 4.5-2.599 4.5H4.645c-2.309 0-3.752-2.5-2.598-4.5L9.4 3.003zM12 8.25a.75.75 0 01.75.75v3.75a.75.75 0 01-1.5 0V9a.75.75 0 01.75-.75zm0 8.25a.75.75 0 100-1.5.75.75 0 000 1.5z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div>
                                <span class="text-[10px] font-bold uppercase tracking-wider text-amber-700">Peringatan Admin</span>
                                <h3 class="text-base font-bold text-gray-900">Pemberitahuan Pelanggaran Akun</h3>
                            </div>
                        </div>

                        <div class="p-6 space-y-4">
                            @if($reportedSubjectLabel)
                                <div class="p-3 rounded-xl bg-orange-50/50 border border-orange-200/80 text-xs text-gray-700 space-y-1">
                                    <div>
                                        <span class="font-bold text-gray-900">Yang Dilaporkan:</span>
                                        <span>{{ $reportedSubjectLabel }}</span>
                                    </div>
                                    @if($reportedSubjectLabel === 'Barang' && !empty($reportedProductName))
                                        <div>
                                            <span class="font-bold text-gray-900">Nama Barang:</span>
                                            <span class="font-semibold text-amber-900">{{ $reportedProductName }}</span>
                                        </div>
                                    @endif
                                </div>
                            @endif

                            <p class="text-xs text-gray-600">
                                Akun Anda mendapatkan peringatan dari admin dengan alasan berikut:
                            </p>

                            <div class="p-3.5 rounded-xl bg-amber-50/70 border border-amber-200 text-sm text-gray-800 whitespace-pre-line">
                                {{ $activeWarning->reason }}
                            </div>

                            <form action="{{ route('mahasiswa.warnings.acknowledge', $activeWarning->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-gradient-to-r from-amber-400 via-orange-500 to-amber-500 hover:from-amber-500 hover:to-orange-600 text-white text-sm font-bold shadow-xs transition-all cursor-pointer">
                                    Saya Mengerti &amp; Lanjutkan
                                </button>
                            </form>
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

                    // Prefetch saat kursor diarahkan atau layar disentuh
                    anchor.addEventListener('pointerenter', function () {
                        prefetchUrl(anchor.href);
                    }, { passive: true });

                    anchor.addEventListener('touchstart', function () {
                        prefetchUrl(anchor.href);
                    }, { passive: true });

                    // Jalankan top progress bar saat klik link internal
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

                // Angkat overlay modal di dalam <main> ke <body> agar bayangan penuh hingga ke atas layar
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

            @if($isUserSuspended && $suspendedUntilTimestamp > 0)
                <div
                    id="user-suspend-popup"
                    data-target-ts="{{ $suspendedUntilTimestamp }}"
                    style="position: fixed; top: 0; right: 0; bottom: 0; left: 0; width: 100vw; height: 100vh; z-index: 2147483647;"
                    class="flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-xs select-none"
                >
                    <div class="bg-white rounded-3xl shadow-2xl max-w-md w-full border-2 border-orange-500 overflow-hidden">
                        <div class="px-6 py-4 bg-gradient-to-r from-orange-50 via-amber-50 to-orange-50 border-b border-orange-200">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-orange-600">
                                Akun Sedang Disuspend
                            </span>
                            <h2 class="text-lg font-extrabold text-gray-900 mt-0.5">
                                Akses Akun Sementara Dibekukan
                            </h2>
                        </div>

                        <div class="p-6 space-y-4 text-center">
                            <p class="text-xs text-gray-600 leading-relaxed">
                                Akun Anda sedang dalam masa suspend akibat pelanggaran aturan. Pop-up ini tidak dapat ditutup hingga hitungan mundur berakhir.
                            </p>

                            @if(!empty($authUser->suspend_reason))
                                <div class="p-3 rounded-xl bg-orange-50/70 border border-orange-200 text-left text-xs text-gray-700">
                                    <span class="font-bold text-gray-900">Alasan:</span>
                                    <span class="whitespace-pre-line">{{ $authUser->suspend_reason }}</span>
                                </div>
                            @endif

                            <div class="grid grid-cols-3 gap-2.5 pt-1">
                                <div class="p-3 rounded-xl bg-gradient-to-br from-orange-500 to-amber-600 text-white shadow-xs">
                                    <div id="suspend-cd-hours" class="text-2xl font-extrabold tabular-nums">00</div>
                                    <div class="text-[11px] font-semibold text-orange-100 mt-0.5">Jam</div>
                                </div>
                                <div class="p-3 rounded-xl bg-gradient-to-br from-orange-500 to-amber-600 text-white shadow-xs">
                                    <div id="suspend-cd-minutes" class="text-2xl font-extrabold tabular-nums">00</div>
                                    <div class="text-[11px] font-semibold text-orange-100 mt-0.5">Menit</div>
                                </div>
                                <div class="p-3 rounded-xl bg-gradient-to-br from-orange-500 to-amber-600 text-white shadow-xs">
                                    <div id="suspend-cd-seconds" class="text-2xl font-extrabold tabular-nums">00</div>
                                    <div class="text-[11px] font-semibold text-orange-100 mt-0.5">Detik</div>
                                </div>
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