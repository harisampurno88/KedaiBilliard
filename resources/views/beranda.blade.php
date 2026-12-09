@extends('layouts.app')

@section('content')
<section class="relative flex-1 flex flex-col justify-between px-6 md:px-12 py-12 bg-cover bg-center"
         style="background-image: linear-gradient(to bottom, rgba(9,9,11,0.75), rgba(9,9,11,0.92)), url('https://images.unsplash.com/photo-1583095117922-bfa52164729d?q=80&w=1920');">
    <div></div>

    <div class="max-w-2xl mx-auto text-center my-auto">
        <p class="text-billiard-yellow text-xs tracking-[0.25em] uppercase mb-3">
            BILLIARDS. FRIENDS. GOOD NIGHTS.
        </p>
        <h1 class="font-display text-6xl md:text-8xl font-bold tracking-tight uppercase mb-4">
            Kedai Billiard
        </h1>
        <p class="text-zinc-300 text-sm md:text-base mb-8">
            Satu meja, banyak cerita. Saatnya ambil stik dan nikmati malam terbaikmu.
        </p>
        <a href="{{ route('pesan.index') }}"
           class="inline-flex items-center gap-2 bg-billiard-yellow text-black font-semibold px-7 py-3.5 rounded-lg hover:bg-yellow-300 transition">
            Pesan Sekarang <span>↗</span>
        </a>
    </div>

    <div class="flex items-center justify-between text-xs text-zinc-400 pt-8 border-t border-zinc-800/50">
        <div class="flex items-center gap-2">
            <span class="w-4 h-0.5 bg-billiard-yellow inline-block"></span>
            <span>SETIAP HARI · 12.00–02.00</span>
        </div>
        <a href="#acara" class="hover:text-white transition">Jelajahi acara ↓</a>
    </div>
</section>
@endsection