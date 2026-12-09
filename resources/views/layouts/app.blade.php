<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Kedai Billiard')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Oswald:wght@700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-billiard-bg text-white font-sans antialiased min-h-screen flex flex-col">

    <!-- Navbar -->
    <header class="border-b border-zinc-800/80 px-6 md:px-12 py-4 flex items-center justify-between">
        <a href="{{ route('beranda') }}" class="flex items-center gap-3">
            <span class="w-8 h-8 rounded-full bg-billiard-yellow text-black font-display font-bold flex items-center justify-center text-sm">8</span>
            <span class="font-display text-xl tracking-wider uppercase">KEDAI BILLIARD</span>
        </a>

        <nav class="hidden md:flex items-center gap-8 text-sm">
            <a href="{{ route('beranda') }}" class="hover:text-billiard-yellow transition">Beranda</a>
            <a href="#acara" class="hover:text-billiard-yellow transition">Jadwal Acara</a>
            <a href="{{ route('pesan.index') }}" class="text-billiard-yellow font-medium flex items-center gap-1">
                Pesan Meja <span>↗</span>
            </a>
        </nav>
    </header>

    <!-- Konten Utama -->
    <main class="flex-1 flex flex-col">
        @yield('content')
    </main>

</body>
</html>