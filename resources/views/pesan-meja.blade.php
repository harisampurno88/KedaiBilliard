@extends('layouts.app')

@section('title', 'Pemesanan Meja - Kedai Billiard')

@section('content')
<div class="max-w-6xl w-full mx-auto px-6 md:px-12 py-8" id="booking-app">
    
    <!-- Breadcrumb -->
    <nav class="text-xs text-zinc-400 mb-4 flex items-center gap-2">
        <a href="{{ route('beranda') }}" class="hover:text-white transition">Beranda</a>
        <span>/</span>
        <span class="text-zinc-200">Pemesanan Meja</span>
    </nav>

    <!-- Header & Stepper -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
        <div>
            <h1 class="font-display text-4xl md:text-5xl font-bold uppercase tracking-tight">
                MEJA PILIHANMU. MALAM MILIKMU.
            </h1>
            <p class="text-zinc-400 text-sm mt-2">
                Tentukan waktu, pilih meja, lalu siapkan pukulan terbaikmu.
            </p>
        </div>

        <!-- Stepper 01 & 02 -->
        <div class="flex items-center gap-3 text-xs font-medium">
            <button type="button" onclick="setStep(1)" id="step-1-indicator" class="text-billiard-yellow flex items-center gap-1.5 cursor-pointer">
                <span>01</span> <span>Pilih meja</span>
            </button>
            <span class="w-6 h-px bg-zinc-700"></span>
            <button type="button" onclick="setStep(2)" id="step-2-indicator" class="text-zinc-500 flex items-center gap-1.5 cursor-pointer">
                <span>02</span> <span>Data pemesan</span>
            </button>
        </div>
    </div>

    <!-- ========================================== -->
    <!-- TAHAP 01: CEK JADWAL & PILIH MEJA          -->
    <!-- ========================================== -->
    <div id="step-1-section">
        <!-- Form Filter Jadwal (Use Case: Cek Ketersediaan Meja) -->
        <form action="{{ route('pesan.index') }}" method="GET" id="filter-form"
              class="bg-billiard-card border border-zinc-800 rounded-xl p-5 md:p-6 mb-8">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-center">
                
                <!-- Tanggal Bermain -->
                <div class="md:col-span-3">
                    <label class="block text-xs text-zinc-400 mb-1.5">Tanggal bermain</label>
                    <input type="date" name="tanggal" value="{{ $tanggal }}" min="{{ date('Y-m-d') }}"
                           onchange="document.getElementById('filter-form').submit()"
                           class="w-full bg-zinc-950 border border-zinc-800 rounded-lg px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-billiard-yellow">
                </div>

                <!-- Jam Mulai -->
                <div class="grid grid-cols-2 md:col-span-5 gap-3">
                    <div>
                        <label class="block text-xs text-zinc-400 mb-1.5">Jam mulai</label>
                        <select name="jam_mulai" onchange="document.getElementById('filter-form').submit()"
                                class="w-full bg-zinc-950 border border-zinc-800 rounded-lg px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-billiard-yellow">
                            @foreach(['12:00','13:00','14:00','15:00','16:00','17:00','18:00','19:00','20:00','21:00','22:00','23:00','00:00'] as $jam)
                                <option value="{{ $jam }}" {{ $jamMulai == $jam ? 'selected' : '' }}>{{ str_replace(':', '.', $jam) }} WIB</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Durasi Bermain -->
                    <div>
                        <label class="block text-xs text-zinc-400 mb-1.5">Durasi bermain</label>
                        <select name="durasi_jam" onchange="document.getElementById('filter-form').submit()"
                                class="w-full bg-zinc-950 border border-zinc-800 rounded-lg px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-billiard-yellow">
                            @for($d = 1; $d <= 6; $d++)
                                <option value="{{ $d }}" {{ $durasi == $d ? 'selected' : '' }}>{{ $d }} jam</option>
                            @endfor
                        </select>
                    </div>
                </div>

                <!-- Info Harga & Jam Buka -->
                <div class="md:col-span-4 md:text-right border-t md:border-t-0 border-zinc-800 pt-3 md:pt-0">
                    <p class="text-billiard-yellow font-semibold text-sm">Harga: Rp 40.000 / Jam</p>
                    <p class="text-zinc-400 text-xs mt-1">Buka setiap hari · 12.00–02.00</p>
                </div>
            </div>
        </form>

        <!-- Header Daftar Meja & Legenda Status -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4">
            <div>
                <h2 class="font-semibold text-base">Pilih Meja</h2>
                <div class="flex flex-wrap items-center gap-4 text-xs text-zinc-400 mt-1.5">
                    <span class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-emerald-400"></span> Tersedia</span>
                    <span class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-amber-400"></span> Sudah Dibooking</span>
                    <span class="flex items-center gap-1.5"><span class="w-2 h-2 rounded-full bg-rose-500"></span> Sedang Ada Pemain</span>
                </div>
            </div>
            <p class="text-xs text-zinc-400">
                <span class="text-white font-medium">{{ $jumlahTersedia }} meja tersedia</span> · Pilih satu meja untuk melanjutkan
            </p>
        </div>

        <!-- Grid Kartu Meja (5 Kolom Desktop, 2 Kolom Mobile) -->
        <div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
            @foreach($daftarMeja as $meja)
                @php
                    $isTersedia = $meja->status_tampil === 'Tersedia';
                    $isBooked = $meja->status_tampil === 'Sudah Dibooking';
                    
                    $strokeColor = $isTersedia ? '#34D399' : ($isBooked ? '#FBBF24' : '#F43F5E');
                    $badgeClass = $isTersedia 
                        ? 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20' 
                        : ($isBooked ? 'bg-amber-500/10 text-amber-400 border-amber-500/20' : 'bg-rose-500/10 text-rose-400 border-rose-500/20');
                @endphp

                <div onclick="{{ $isTersedia ? "selectMeja({$meja->id_meja}, '{$meja->nomor_meja}', {$meja->harga_per_jam})" : '' }}"
                     id="meja-card-{{ $meja->id_meja }}"
                     class="meja-card relative bg-billiard-card border border-zinc-800 rounded-xl p-4 transition-all {{ $isTersedia ? 'cursor-pointer hover:border-zinc-600' : 'opacity-65 cursor-not-allowed' }}">
                    
                    <!-- Baris Atas: Nomor Meja & Ukuran / Centang -->
                    <div class="flex items-center justify-between mb-3">
                        <span class="font-semibold text-sm">Meja {{ str_pad($meja->nomor_meja, 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="check-icon hidden w-5 h-5 rounded-full bg-billiard-yellow text-black text-xs font-bold flex items-center justify-center">✓</span>
                        <span class="size-label text-[11px] text-zinc-500">9 FT</span>
                    </div>

                    <!-- Ilustrasi SVG Meja Billiard -->
                    <div class="my-3 flex justify-center">
                        <svg width="110" height="58" viewBox="0 0 110 58" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect x="2" y="2" width="106" height="54" rx="6" stroke="{{ $strokeColor }}" stroke-width="1.5" fill="{{ $strokeColor }}12"/>
                            <line x1="28" y1="3" x2="28" y2="55" stroke="{{ $strokeColor }}" stroke-opacity="0.35" stroke-width="1"/>
                            <circle cx="55" cy="29" r="2.2" fill="#FFFFFF"/>
                            <circle cx="82" cy="24" r="2" fill="{{ $strokeColor }}"/>
                            <circle cx="86" cy="33" r="2" fill="#FACC15"/>
                        </svg>
                    </div>

                    <!-- Pill Status -->
                    <div class="mt-3 text-center">
                        <span class="inline-flex items-center gap-1.5 text-[11px] px-2.5 py-1 rounded-md border {{ $badgeClass }}">
                            <span class="w-1.5 h-1.5 rounded-full" style="background-color: {{ $strokeColor }}"></span>
                            {{ $meja->status_tampil }}
                        </span>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Tombol Lanjut ke Step 02 -->
        <div class="flex justify-end">
            <button type="button" id="btn-next-step" disabled onclick="setStep(2)"
                    class="bg-billiard-yellow disabled:bg-zinc-800 disabled:text-zinc-500 text-black font-semibold text-sm px-6 py-3 rounded-lg transition cursor-pointer disabled:cursor-not-allowed">
                Lanjut ke Data Pemesan →
            </button>
        </div>
    </div>

    <!-- ========================================== -->
    <!-- TAHAP 02: DATA PEMESAN & RINGKASAN BIAYA   -->
    <!-- ========================================== -->
    <div id="step-2-section" class="hidden">
        <form action="{{ route('pesan.store') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            @csrf
            <input type="hidden" name="id_meja" id="input-id-meja" required>
            <input type="hidden" name="tanggal" value="{{ $tanggal }}">
            <input type="hidden" name="jam_mulai" value="{{ $jamMulai }}">
            <input type="hidden" name="durasi_jam" value="{{ $durasi }}">

            <!-- Form Input Pelanggan -->
            <div class="lg:col-span-7 bg-billiard-card border border-zinc-800 rounded-xl p-6">
                <h2 class="font-semibold text-lg mb-1">Data Pemesan</h2>
                <p class="text-xs text-zinc-400 mb-6">Konfirmasi dan status validasi pesanan akan dikirimkan ke nomor WhatsApp Anda.</p>

                <div class="space-y-4">
                    <div>
                        <label class="block text-xs text-zinc-300 mb-1.5">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" required placeholder="Contoh: Hari Sampurno"
                               class="w-full bg-zinc-950 border border-zinc-800 rounded-lg px-4 py-3 text-sm text-white focus:outline-none focus:border-billiard-yellow">
                    </div>

                    <div>
                        <label class="block text-xs text-zinc-300 mb-1.5">Nomor WhatsApp</label>
                        <input type="text" name="no_whatsapp" required placeholder="Contoh: 081234567890"
                               class="w-full bg-zinc-950 border border-zinc-800 rounded-lg px-4 py-3 text-sm text-white focus:outline-none focus:border-billiard-yellow">
                    </div>
                </div>

                <div class="mt-6 pt-4 border-t border-zinc-800 flex items-center justify-between">
                    <button type="button" onclick="setStep(1)" class="text-xs text-zinc-400 hover:text-white cursor-pointer">
                        ← Kembali pilih meja
                    </button>
                </div>
            </div>

            <!-- Ringkasan Pesanan -->
            <div class="lg:col-span-5 bg-billiard-card border border-zinc-800 rounded-xl p-6 flex flex-col justify-between">
                <div>
                    <h3 class="font-semibold text-base mb-4">Ringkasan Pesanan</h3>
                    <div class="space-y-3 text-sm border-b border-zinc-800 pb-4">
                        <div class="flex justify-between">
                            <span class="text-zinc-400">Meja Dipilih</span>
                            <span class="font-semibold text-billiard-yellow" id="summary-meja">-</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-zinc-400">Tanggal</span>
                            <span>{{ \Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-zinc-400">Jam Mulai</span>
                            <span>{{ str_replace(':', '.', $jamMulai) }} WIB</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-zinc-400">Durasi</span>
                            <span>{{ $durasi }} Jam</span>
                        </div>
                    </div>

                    <div class="flex justify-between items-center py-4">
                        <span class="text-sm text-zinc-300">Total Biaya</span>
                        <span class="font-display text-2xl font-bold text-billiard-yellow" id="summary-total">Rp 0</span>
                    </div>
                </div>

                <button type="submit"
                        class="w-full bg-billiard-yellow hover:bg-yellow-300 text-black font-semibold py-3.5 rounded-lg text-sm transition cursor-pointer">
                    Konfirmasi & Lanjut Pembayaran ↗
                </button>
            </div>
        </form>
    </div>

</div>

<script>
    let selectedMejaId = null;
    const durasi = {{ $durasi }};

    function selectMeja(id, nomor, hargaPerJam) {
        selectedMejaId = id;

        // Reset semua kartu meja
        document.querySelectorAll('.meja-card').forEach(card => {
            card.classList.remove('border-billiard-yellow', 'ring-1', 'ring-billiard-yellow');
            card.classList.add('border-zinc-800');
            card.querySelector('.check-icon').classList.add('hidden');
            card.querySelector('.size-label').classList.remove('hidden');
        });

        // Tandai kartu terpilih dengan border kuning & ikon centang
        const activeCard = document.getElementById('meja-card-' + id);
        activeCard.classList.remove('border-zinc-800');
        activeCard.classList.add('border-billiard-yellow', 'ring-1', 'ring-billiard-yellow');
        activeCard.querySelector('.check-icon').classList.remove('hidden');
        activeCard.querySelector('.size-label').classList.add('hidden');

        // Isi data ke form tahap 02
        document.getElementById('input-id-meja').value = id;
        document.getElementById('summary-meja').innerText = 'Meja ' + String(nomor).padStart(2, '0') + ' (9 FT)';
        const total = hargaPerJam * durasi;
        document.getElementById('summary-total').innerText = 'Rp ' + total.toLocaleString('id-ID');

        // Aktifkan tombol lanjut
        document.getElementById('btn-next-step').disabled = false;
    }

    function setStep(step) {
        if (step === 2 && !selectedMejaId) {
            alert('Silakan pilih meja yang tersedia terlebih dahulu.');
            return;
        }

        const step1Section = document.getElementById('step-1-section');
        const step2Section = document.getElementById('step-2-section');
        const ind1 = document.getElementById('step-1-indicator');
        const ind2 = document.getElementById('step-2-indicator');

        if (step === 1) {
            step1Section.classList.remove('hidden');
            step2Section.classList.add('hidden');
            ind1.className = 'text-billiard-yellow flex items-center gap-1.5 cursor-pointer';
            ind2.className = 'text-zinc-500 flex items-center gap-1.5 cursor-pointer';
        } else {
            step1Section.classList.add('hidden');
            step2Section.classList.remove('hidden');
            ind1.className = 'text-zinc-400 flex items-center gap-1.5 cursor-pointer';
            ind2.className = 'text-billiard-yellow flex items-center gap-1.5 cursor-pointer';
        }
    }
</script>
@endsection