@extends('layouts.app')

@section('title', 'Bayar & Konfirmasi - Kedai Billiard')

@section('content')
<div class="max-w-3xl w-full mx-auto px-6 md:px-12 py-10">

    <!-- Notifikasi Sukses -->
    @if(session('success'))
    <div class="auto-dismiss-alert bg-emerald-500/10 border border-emerald-500/30 text-emerald-300 text-sm rounded-xl p-4 mb-6 flex items-center justify-between gap-3">
        <span>{{ session('success') }}</span>
        <button type="button" onclick="this.closest('.auto-dismiss-alert').remove()"
                class="text-emerald-400 hover:text-white text-lg leading-none px-1 cursor-pointer" title="Tutup">
            ×
        </button>
    </div>
@endif

    <!-- Header -->
    <div class="mb-8">
        <span class="text-xs text-billiard-yellow uppercase tracking-widest">Kode Pesanan #{{ str_pad($pesanan->id_pesanan, 4, '0', STR_PAD_LEFT) }}</span>
        <h1 class="font-display text-4xl font-bold uppercase mt-1">BAYAR & KONFIRMASI</h1>
        <p class="text-zinc-400 text-sm mt-1">Selesaikan pembayaran sesuai total tagihan dan unggah bukti transfer di bawah ini.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-12 gap-6">
        
        <!-- Kartu Rincian Tagihan & Rekening -->
        <div class="md:col-span-6 bg-billiard-card border border-zinc-800 rounded-xl p-6 space-y-4">
            <h2 class="font-semibold text-base border-b border-zinc-800 pb-3">Detail Pesanan</h2>
            
            <div class="space-y-2.5 text-sm">
                <div class="flex justify-between">
                    <span class="text-zinc-400">Nama Pemesan</span>
                    <span class="font-medium">{{ $pesanan->pelanggan->nama_lengkap }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-zinc-400">WhatsApp</span>
                    <span>{{ $pesanan->pelanggan->no_whatsapp }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-zinc-400">Meja</span>
                    <span class="text-billiard-yellow font-semibold">Meja {{ str_pad($pesanan->meja->nomor_meja, 2, '0', STR_PAD_LEFT) }} (9 FT)</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-zinc-400">Jadwal</span>
                    <span>{{ \Carbon\Carbon::parse($pesanan->tanggal)->translatedFormat('d M Y') }}, {{ substr($pesanan->jam_mulai, 0, 5) }} WIB</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-zinc-400">Durasi</span>
                    <span>{{ $pesanan->durasi_jam }} Jam</span>
                </div>
            </div>

            <div class="bg-zinc-950 border border-zinc-800 rounded-lg p-4 mt-4">
                <p class="text-xs text-zinc-400">Total Pembayaran</p>
                <p class="font-display text-3xl font-bold text-billiard-yellow mt-0.5">
                    Rp {{ number_format($totalBiaya, 0, ',', '.') }}
                </p>
                <div class="mt-3 pt-3 border-t border-zinc-800/80 text-xs text-zinc-300 space-y-1">
                    <p class="text-zinc-400">Transfer ke Rekening Kedai Billiard:</p>
                    <p class="font-semibold">BCA · 1234567890 (a.n. Kedai Billiard)</p>
                    <p class="font-semibold">DANA / QRIS · 0812-3456-7890</p>
                </div>
            </div>
        </div>

        <!-- Kartu Unggah Bukti Pembayaran -->
        <div class="md:col-span-6 bg-billiard-card border border-zinc-800 rounded-xl p-6 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between border-b border-zinc-800 pb-3 mb-4">
                    <h2 class="font-semibold text-base">Bukti Pembayaran</h2>
                    <span class="text-xs px-2.5 py-0.5 rounded bg-amber-500/10 text-amber-400 border border-amber-500/20 capitalize">
                        Status: {{ $pesanan->status_pesanan }}
                    </span>
                </div>

                @if($pesanan->pembayaran)
                    <div class="mb-4">
                        <p class="text-xs text-zinc-400 mb-2">Bukti yang sudah diunggah:</p>
                        <img src="{{ asset('storage/' . $pesanan->pembayaran->bukti_bayar) }}"
                             alt="Bukti Pembayaran"
                             class="w-full h-48 object-cover rounded-lg border border-zinc-700">
                    </div>
                @endif

                <form action="{{ route('pembayaran.upload', $pesanan->id_pesanan) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs text-zinc-400 mb-2">
                            {{ $pesanan->pembayaran ? 'Ganti Foto Bukti Transfer (JPG/PNG, Maks 2MB)' : 'Unggah Foto Bukti Transfer (JPG/PNG, Maks 2MB)' }}
                        </label>
                        <input type="file" name="bukti_bayar" accept="image/*" required
                               class="w-full text-xs text-zinc-400 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-zinc-800 file:text-white hover:file:bg-zinc-700 cursor-pointer">
                        @error('bukti_bayar')
                            <p class="text-rose-400 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                            class="w-full bg-billiard-yellow hover:bg-yellow-300 text-black font-semibold py-3 rounded-lg text-sm transition cursor-pointer">
                        Kirim Bukti Pembayaran
                    </button>
                </form>
            </div>

            <div class="mt-6 pt-4 border-t border-zinc-800 text-center">
                <a href="{{ route('beranda') }}" class="text-xs text-zinc-400 hover:text-white transition">
                    ← Kembali ke Beranda
                </a>
            </div>
        </div>

    </div>
</div>
@endsection