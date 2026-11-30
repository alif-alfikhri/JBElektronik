<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Autentikasi - Jualin PCR')</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="relative min-h-screen bg-gradient-to-br from-orange-50/80 via-amber-50/40 to-orange-100/60 text-gray-900 flex items-center justify-center antialiased overflow-x-hidden">

    <!-- Aksen Dekorasi Lembut di Latar Belakang -->
    <div class="pointer-events-none fixed -top-24 -left-24 w-80 h-80 rounded-full bg-orange-200/35 blur-3xl"></div>
    <div class="pointer-events-none fixed -bottom-24 -right-24 w-80 h-80 rounded-full bg-amber-200/40 blur-3xl"></div>

    <main class="relative z-10 w-full max-w-5xl px-4 py-8 flex justify-center">
        @yield('content')
    </main>

</body>
</html>