<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Kedai Billiard')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Oswald:wght@700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-billiard-bg text-white font-sans antialiased min-h-screen flex flex-col bg-cover bg-center bg-fixed bg-no-repeat"
      style="background-image: linear-gradient(to bottom, rgba(9,9,11,0.88), rgba(9,9,11,0.95)), url('{{ asset('images/hero-billiard.jpg') }}');">

    <!-- Navbar -->
    <header class="border-b border-zinc-800/80 bg-zinc-950/80 backdrop-blur-md px-6 md:px-12 py-4 flex items-center justify-between sticky top-0 z-40">
        <a href="{{ route('beranda') }}" class="flex items-center gap-3">
            <span class="w-8 h-8 rounded-full bg-billiard-yellow text-black font-display font-bold flex items-center justify-center text-sm">1</span>
            <span class="font-display text-xl tracking-wider uppercase">KEDAI BILLIARD</span>
        </a>

        <!-- Menu Desktop -->
        <nav class="hidden md:flex items-center gap-8 text-sm">
            <a href="{{ route('beranda') }}" class="hover:text-billiard-yellow transition">Beranda</a>
            <a href="{{ route('beranda') }}#acara" class="hover:text-billiard-yellow transition">Jadwal Acara</a>
            <a href="{{ route('pesan.index') }}" class="text-billiard-yellow font-medium flex items-center gap-1">
                Pesan Meja <span>↗</span>
            </a>
        </nav>

        <!-- Tombol Hamburger Mobile -->
        <button type="button" onclick="document.getElementById('mobile-nav').classList.toggle('hidden')"
                class="md:hidden text-zinc-300 hover:text-white p-1.5 cursor-pointer">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>
    </header>

    <!-- Dropdown Menu Mobile -->
    <div id="mobile-nav" class="hidden md:hidden bg-zinc-950/95 border-b border-zinc-800 px-6 py-4 space-y-3 text-sm">
        <a href="{{ route('beranda') }}" class="block hover:text-billiard-yellow">Beranda</a>
        <a href="{{ route('beranda') }}#acara" class="block hover:text-billiard-yellow">Jadwal Acara</a>
        <a href="{{ route('pesan.index') }}" class="block text-billiard-yellow font-medium">Pesan Meja ↗</a>
    </div>

    <!-- Konten Utama -->
    <main class="flex-1 flex flex-col">
        @yield('content')
    </main>

    <!-- Footer Global -->
    <footer class="border-t border-zinc-800/80 bg-zinc-950/85 backdrop-blur-md mt-auto">
        <div class="max-w-7xl mx-auto px-6 md:px-12 py-10">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 pb-6">
                <!-- Kolom 1: Brand -->
                <div>
                    <div class="flex items-center gap-3 mb-3">
                        <span class="w-7 h-7 rounded-full bg-billiard-yellow text-black font-display font-bold flex items-center justify-center text-xs">1</span>
                        <span class="font-display text-lg tracking-wider uppercase">KEDAI BILLIARD</span>
                    </div>
                    <p class="text-xs text-zinc-400 leading-relaxed max-w-xs">
                        Satu meja, banyak cerita. Nikmati pengalaman bermain billiard dengan meja standar 9 FT dan reservasi online tanpa antre.
                    </p>
                </div>

                <!-- Kolom 2: Navigasi -->
                <div>
                    <h4 class="text-xs font-semibold uppercase tracking-wider text-zinc-300 mb-3">Navigasi</h4>
                    <ul class="space-y-2 text-xs text-zinc-400">
                        <li><a href="{{ route('beranda') }}" class="hover:text-billiard-yellow transition">Beranda</a></li>
                        <li><a href="{{ route('beranda') }}#acara" class="hover:text-billiard-yellow transition">Jadwal Acara</a></li>
                        <li><a href="{{ route('pesan.index') }}" class="hover:text-billiard-yellow transition">Pesan Meja</a></li>
                    </ul>
                </div>

                <!-- Kolom 3: Jam Operasional & Kontak -->
                <div>
                    <h4 class="text-xs font-semibold uppercase tracking-wider text-zinc-300 mb-3">Jam Operasional & Lokasi</h4>
                    <ul class="space-y-2 text-xs text-zinc-400">
                        <li class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                            <span>Buka Setiap Hari · 12.00 – 02.00 WIB</span>
                        </li>
                        <li>Tarif Meja 9 FT · Rp 40.000 / Jam</li>
                        <li>WhatsApp Reservasi · 0812-3456-7890</li>
                    </ul>
                </div>
            </div>

            <div class="pt-4 text-center sm:text-left text-[11px] text-zinc-500">
                <p>© {{ date('Y') }} Kedai Billiard. Seluruh hak cipta dilindungi.</p>
            </div>
        </div>
    </footer>

<script>
        document.addEventListener('DOMContentLoaded', function () {
            const alerts = document.querySelectorAll('.auto-dismiss-alert');
            alerts.forEach(function (alert) {
                setTimeout(function () {
                    alert.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                    alert.style.opacity = '0';
                    alert.style.transform = 'translateY(-6px)';
                    setTimeout(function () {
                        alert.remove();
                    }, 500);
                }, 5000); // Hilang otomatis setelah 5 detik (5000 ms)
            });
        });
    </script>
</body>    
</html>