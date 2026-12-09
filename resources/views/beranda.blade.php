@extends('layouts.app')

@section('title', 'Kedai Billiard - Billiards. Friends. Good Nights.')

@section('content')
<!-- HERO SECTION -->
<section class="relative min-h-[88vh] flex flex-col justify-between px-6 md:px-12 py-12 bg-cover bg-center bg-no-repeat"
         style="background-image: linear-gradient(to bottom, rgba(9,9,11,0.68) 0%, rgba(9,9,11,0.55) 45%, rgba(9,9,11,0.96) 92%, #09090B 100%), url('{{ asset('images/hero-billiard.jpg') }}');">
    
    <div></div>

    <!-- Konten Tengah Hero -->
    <div class="max-w-2xl mx-auto text-center my-auto py-12">
        <p class="text-billiard-yellow text-xs tracking-[0.28em] uppercase font-medium mb-3">
            BILLIARDS. FRIENDS. GOOD NIGHTS.
        </p>
        <h1 class="font-display text-6xl md:text-8xl font-bold tracking-tight uppercase mb-4 drop-shadow-lg">
            KEDAI BILLIARD
        </h1>
        <p class="text-zinc-200 text-sm md:text-base mb-8 max-w-lg mx-auto leading-relaxed">
            Satu meja, banyak cerita. Saatnya ambil stik dan nikmati malam terbaikmu.
        </p>
        <a href="{{ route('pesan.index') }}"
           class="inline-flex items-center gap-2 bg-billiard-yellow text-black font-semibold px-7 py-3.5 rounded-lg hover:bg-yellow-300 transition shadow-lg">
            Pesan Sekarang <span>↗</span>
        </a>
    </div>

    <!-- Baris Bawah Hero (Tanpa Garis Pembatas) -->
    <div class="max-w-7xl w-full mx-auto flex items-center justify-between text-xs text-zinc-300 pt-6">
        <div class="flex items-center gap-2.5">
            <span class="w-5 h-0.5 bg-billiard-yellow inline-block"></span>
            <span class="tracking-wider">SETIAP HARI · 12.00–02.00</span>
        </div>
        <a href="#acara" class="hover:text-billiard-yellow transition flex items-center gap-1">
            Jelajahi acara <span>↓</span>
        </a>
    </div>
</section>

<!-- SECTION JADWAL ACARA -->
<section id="acara" class="max-w-7xl w-full mx-auto px-6 md:px-12 py-20">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10">
        <div>
            <span class="text-xs text-billiard-yellow uppercase tracking-[0.25em] font-medium">Agenda & Promo</span>
            <h2 class="font-display text-4xl md:text-5xl font-bold uppercase mt-1">JADWAL ACARA</h2>
        </div>
        <p class="text-zinc-400 text-sm max-w-md">
            Ikuti turnamen rutin, sesi tanding komunitas, hingga promo paket bermain hemat setiap minggunya.
        </p>
    </div>

    <!-- 3 Kartu Acara -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        
        <!-- Acara 1: Turnamen -->
        <div class="bg-billiard-card border border-zinc-800/80 rounded-2xl p-6 flex flex-col justify-between hover:border-zinc-700 transition">
            <div>
                <div class="flex items-center justify-between text-xs mb-4">
                    <span class="px-2.5 py-1 rounded-md bg-billiard-yellow/10 text-billiard-yellow font-medium">Turnamen</span>
                    <span class="text-zinc-400">Setiap Sabtu · 20.00 WIB</span>
                </div>
                <h3 class="font-display text-2xl font-bold uppercase mb-2">WEEKLY 8-BALL CUP</h3>
                <p class="text-zinc-400 text-xs leading-relaxed mb-6">
                    Turnamen sistem gugur terbuka untuk umum (32 slot pemain). Total hadiah jutaan rupiah dan trofi juara mingguan.
                </p>
            </div>
            <div class="flex items-center justify-between pt-4 border-t border-zinc-800/60 text-xs">
                <span class="text-zinc-300 font-medium">Meja 01 – 06</span>
                <a href="{{ route('pesan.index') }}" class="text-billiard-yellow hover:underline font-medium">Pesan Meja Latihan ↗</a>
            </div>
        </div>

        <!-- Acara 2: Promo Happy Hour -->
        <div class="bg-billiard-card border border-zinc-800/80 rounded-2xl p-6 flex flex-col justify-between hover:border-zinc-700 transition">
            <div>
                <div class="flex items-center justify-between text-xs mb-4">
                    <span class="px-2.5 py-1 rounded-md bg-emerald-500/10 text-emerald-400 font-medium">Promo Spesial</span>
                    <span class="text-zinc-400">Senin – Kamis · 12.00–17.00</span>
                </div>
                <h3 class="font-display text-2xl font-bold uppercase mb-2">DAYLIGHT HAPPY HOUR</h3>
                <p class="text-zinc-400 text-xs leading-relaxed mb-6">
                    Main lebih puas di siang hingga sore hari. Booking minimal 3 jam gratis tambahan 1 jam bermain + minuman dingin.
                </p>
            </div>
            <div class="flex items-center justify-between pt-4 border-t border-zinc-800/60 text-xs">
                <span class="text-zinc-300 font-medium">Semua Meja 9 FT</span>
                <a href="{{ route('pesan.index') }}" class="text-billiard-yellow hover:underline font-medium">Klaim & Booking ↗</a>
            </div>
        </div>

        <!-- Acara 3: Fun Match & Komunitas -->
        <div class="bg-billiard-card border border-zinc-800/80 rounded-2xl p-6 flex flex-col justify-between hover:border-zinc-700 transition">
            <div>
                <div class="flex items-center justify-between text-xs mb-4">
                    <span class="px-2.5 py-1 rounded-md bg-amber-500/10 text-amber-400 font-medium">Komunitas</span>
                    <span class="text-zinc-400">Setiap Jumat · 21.00 WIB</span>
                </div>
                <h3 class="font-display text-2xl font-bold uppercase mb-2">FRIDAY FUN MATCH</h3>
                <p class="text-zinc-400 text-xs leading-relaxed mb-6">
                    Sesi sparring santai antar pemain dan mahasiswa ditemani live acoustic. Cocok untuk pemula maupun pemain berpengalaman.
                </p>
            </div>
            <div class="flex items-center justify-between pt-4 border-t border-zinc-800/60 text-xs">
                <span class="text-zinc-300 font-medium">Meja 07 – 10</span>
                <a href="{{ route('pesan.index') }}" class="text-billiard-yellow hover:underline font-medium">Reservasi Tempat ↗</a>
            </div>
        </div>

    </div>
</section>
@endsection