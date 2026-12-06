<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Admin - Jualin PCR')</title>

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
        @keyframes pageIn { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: none; } }
        .page-in { animation: pageIn .3s cubic-bezier(.22,1,.36,1) both; }
        h1, h2, h3 { font-family: "Bricolage Grotesque", "DM Sans", sans-serif; letter-spacing: -0.01em; }
        :focus-visible { outline: 2px solid #4f46e5; outline-offset: 2px; }
        #back-to-top { transition: opacity .25s ease, transform .25s ease; }
        #back-to-top.is-hidden { opacity: 0; transform: translateY(12px); pointer-events: none; }
        @media (prefers-reduced-motion: reduce) { *, *::before, *::after { animation: none !important; transition: none !important; } }
    </style>
</head>
<body class="min-h-screen flex flex-col bg-gradient-to-br from-slate-100 via-blue-50/50 to-indigo-50/65 text-slate-900 antialiased font-sans">

    <!-- Panggil Partial Header Khusus Admin -->
    @include('partials.admin-header')

    <!-- Main Content Dinamis -->
    <main class="flex-1 container mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8 page-in">
        @yield('content')
    </main>

    <!-- Panggil Partial Footer Khusus Admin -->
    @include('partials.admin-footer')

    <button type="button" id="back-to-top" aria-label="Kembali ke atas"
        class="is-hidden fixed bottom-5 right-5 z-40 w-11 h-11 rounded-full bg-slate-900 text-white shadow-lg hover:scale-105 flex items-center justify-center cursor-pointer">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 15l7-7 7 7"/></svg>
    </button>

    @stack('modals')
    <script>
        (function () {
            const btn = document.getElementById('back-to-top');
            const toggle = () => btn.classList.toggle('is-hidden', window.scrollY < 400);
            toggle();
            window.addEventListener('scroll', toggle, { passive: true });
            btn.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
        })();
    </script>
    @stack('scripts')
</body>
</html>