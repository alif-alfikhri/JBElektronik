<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Autentikasi - Jualin PCR')</title>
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
        @keyframes floaty { 0%,100% { transform: translateY(0); } 50% { transform: translateY(-10px); } }
        @keyframes enter { from { opacity: 0; transform: translateY(12px) scale(.99); } to { opacity: 1; transform: none; } }
        .float-a { animation: floaty 6s ease-in-out infinite; }
        .float-b { animation: floaty 7.5s ease-in-out -2s infinite; }
        .float-c { animation: floaty 9s ease-in-out -4s infinite; }
        .auth-enter { animation: enter .5s cubic-bezier(.22,1,.36,1) both; }
        :focus-visible { outline: 2px solid #ea580c; outline-offset: 2px; }
        @media (prefers-reduced-motion: reduce) { *, *::before, *::after { animation: none !important; transition: none !important; } }
    </style>
</head>
<body class="relative min-h-screen bg-gradient-to-br from-orange-100 via-amber-50 to-orange-200/70 text-stone-900 flex items-center justify-center antialiased overflow-x-hidden font-sans">

    <div class="pointer-events-none fixed -top-32 -left-24 w-96 h-96 rounded-full bg-orange-300/40 blur-3xl"></div>
    <div class="pointer-events-none fixed -bottom-32 -right-24 w-96 h-96 rounded-full bg-amber-300/50 blur-3xl"></div>

    <main class="relative z-10 w-full max-w-5xl px-4 py-8 flex justify-center auth-enter">
        @yield('content')
    </main>

</body>
</html>