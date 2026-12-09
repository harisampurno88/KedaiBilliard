@extends('layouts.app')

@section('title', 'Dashboard Admin - Kedai Billiard')

@section('content')
<div class="max-w-7xl w-full mx-auto px-6 md:px-12 py-8">

    <!-- Header Dashboard -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-zinc-800 pb-6 mb-8">
        <div>
            <span class="text-xs text-billiard-yellow uppercase tracking-widest">Halo, {{ session('admin_username') }}</span>
            <h1 class="font-display text-3xl md:text-4xl font-bold uppercase mt-1">DASHBOARD PENGELOLA</h1>
        </div>

        <form action="{{ route('admin.logout') }}" method="POST">
            @csrf
            <button type="submit"
                    class="border border-zinc-700 bg-zinc-900 hover:bg-zinc-800 text-xs text-zinc-200 font-medium px-4 py-2.5 rounded-lg transition cursor-pointer">
                Keluar (Logout)
            </button>
        </form>
    </div>

    <!-- Notifikasi & Tombol Kirim WhatsApp -->
    @if(session('success'))
    <div class="auto-dismiss-alert bg-emerald-500/10 border border-emerald-500/30 text-emerald-300 text-sm rounded-xl p-4 mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <span>{{ session('success') }}</span>
        <div class="flex items-center gap-3">
            @if(session('wa_link'))
                <a href="{{ session('wa_link') }}" target="_blank"
                   style="background-color: #10B981; color: #000000;"
                   class="inline-flex items-center gap-2 font-semibold text-xs px-4 py-2 rounded-lg transition hover:opacity-90">
                    Kirim Notifikasi WhatsApp Sekarang ↗
                </a>
            @endif
            <button type="button" onclick="this.closest('.auto-dismiss-alert').remove()"
                    class="text-emerald-400 hover:text-white text-lg leading-none px-1 cursor-pointer" title="Tutup">
                ×
            </button>
        </div>
    </div>
@endif

    <!-- BAGIAN 1: KONTROL STATUS MEJA -->
    <div class="mb-10">
        <h2 class="font-semibold text-lg mb-4">Kontrol Status Meja Real-Time</h2>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
            @foreach($daftarMeja as $meja)
                <form action="{{ route('admin.meja.status', $meja->id_meja) }}" method="POST"
                      class="bg-billiard-card border border-zinc-800 rounded-xl p-4">
                    @csrf
                    <div class="flex items-center justify-between mb-3">
                        <span class="font-semibold text-sm">Meja {{ str_pad($meja->nomor_meja, 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="text-[11px] text-zinc-500">9 FT</span>
                    </div>

                    <select name="status_meja" onchange="this.form.submit()"
                            class="w-full bg-zinc-950 border border-zinc-800 rounded-lg px-2.5 py-2 text-xs text-white focus:outline-none focus:border-billiard-yellow cursor-pointer">
                        <option value="tersedia" {{ $meja->status_meja === 'tersedia' ? 'selected' : '' }}>🟢 Tersedia</option>
                        <option value="dibooking" {{ $meja->status_meja === 'dibooking' ? 'selected' : '' }}>🟡 Sudah Dibooking</option>
                        <option value="in_use" {{ $meja->status_meja === 'in_use' ? 'selected' : '' }}>🔴 Sedang Ada Pemain</option>
                    </select>
                </form>
            @endforeach
        </div>
    </div>

    <!-- BAGIAN 2: VALIDASI PESANAN MASUK -->
    <div>
        <h2 class="font-semibold text-lg mb-4">Daftar Pesanan Masuk</h2>
        <div class="bg-billiard-card border border-zinc-800 rounded-xl overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-zinc-800 text-xs text-zinc-400 uppercase bg-zinc-950/60">
                    <tr>
                        <th class="px-5 py-3.5">Kode</th>
                        <th class="px-5 py-3.5">Pelanggan</th>
                        <th class="px-5 py-3.5">Meja & Jadwal</th>
                        <th class="px-5 py-3.5">Total</th>
                        <th class="px-5 py-3.5">Bukti Bayar</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi Validasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-800/80">
                    @forelse($daftarPesanan as $pesanan)
                        @php
                            $total = $pesanan->meja->harga_per_jam * $pesanan->durasi_jam;
                        @endphp
                        <tr class="hover:bg-zinc-900/50">
                            <td class="px-5 py-4 font-mono text-xs text-billiard-yellow">
                                #{{ str_pad($pesanan->id_pesanan, 4, '0', STR_PAD_LEFT) }}
                            </td>
                            <td class="px-5 py-4">
                                <p class="font-medium">{{ $pesanan->pelanggan->nama_lengkap }}</p>
                                <p class="text-xs text-zinc-400">{{ $pesanan->pelanggan->no_whatsapp }}</p>
                            </td>
                            <td class="px-5 py-4">
                                <p class="font-medium">Meja {{ str_pad($pesanan->meja->nomor_meja, 2, '0', STR_PAD_LEFT) }}</p>
                                <p class="text-xs text-zinc-400">{{ $pesanan->tanggal }} · {{ substr($pesanan->jam_mulai, 0, 5) }} ({{ $pesanan->durasi_jam }} jam)</p>
                            </td>
                            <td class="px-5 py-4 font-semibold">
                                Rp {{ number_format($total, 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-4">
                                @if($pesanan->pembayaran)
                                    <a href="{{ asset('storage/' . $pesanan->pembayaran->bukti_bayar) }}" target="_blank"
                                       class="inline-block text-xs text-billiard-yellow underline hover:text-yellow-300">
                                        Lihat Bukti ↗
                                    </a>
                                @else
                                    <span class="text-xs text-zinc-500">Belum diunggah</span>
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                @if($pesanan->status_pesanan === 'disetujui')
                                    <span class="text-xs px-2.5 py-1 rounded bg-emerald-500/10 text-emerald-400 border border-emerald-500/20">Disetujui</span>
                                @elseif($pesanan->status_pesanan === 'ditolak')
                                    <span class="text-xs px-2.5 py-1 rounded bg-rose-500/10 text-rose-400 border border-rose-500/20">Ditolak</span>
                                @else
                                    <span class="text-xs px-2.5 py-1 rounded bg-amber-500/10 text-amber-400 border border-amber-500/20">Menunggu</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-right">
                                <div class="inline-flex items-center justify-end gap-2">
                                    <!-- Form Setujui -->
                                    <form action="{{ route('admin.pesanan.validasi', $pesanan->id_pesanan) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="aksi" value="setujui">
                                        <button type="submit"
                                                style="background-color: #10B981; color: #000000;"
                                                class="font-semibold text-xs px-3.5 py-1.5 rounded-lg transition hover:opacity-90 cursor-pointer">
                                            Setujui
                                        </button>
                                    </form>

                                    <!-- Form Tolak -->
                                    <form action="{{ route('admin.pesanan.validasi', $pesanan->id_pesanan) }}" method="POST"
                                          onsubmit="const alasan = prompt('Masukkan alasan penolakan:', 'Bukti transfer tidak jelas'); if(!alasan) return false; this.querySelector('[name=alasan_penolakan]').value = alasan;">
                                        @csrf
                                        <input type="hidden" name="aksi" value="tolak">
                                        <input type="hidden" name="alasan_penolakan" value="">
                                        <button type="submit"
                                                style="background-color: rgba(244, 63, 94, 0.15); color: #FB7185; border: 1px solid rgba(244, 63, 94, 0.35);"
                                                class="font-medium text-xs px-3.5 py-1.5 rounded-lg transition hover:opacity-90 cursor-pointer">
                                            Tolak
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-8 text-center text-zinc-500 text-xs">
                                Belum ada pesanan masuk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection