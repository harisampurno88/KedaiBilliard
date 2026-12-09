<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Meja;
use App\Models\Pelanggan;
use App\Models\Pesanan;
use App\Models\Pembayaran;
use Carbon\Carbon;

class BookingController extends Controller
{
    // 1. Halaman Beranda
    public function beranda()
    {
        return view('beranda');
    }

    // 2. Halaman Pemesanan & Cek Ketersediaan Meja
    public function index(Request $request)
    {
        $tanggal = $request->input('tanggal', date('Y-m-d'));
        $jamMulai = $request->input('jam_mulai', '19:00');
        $durasi = (int) $request->input('durasi_jam', 2);

        $waktuMulaiBaru = Carbon::parse("$tanggal $jamMulai");
        $waktuSelesaiBaru = $waktuMulaiBaru->copy()->addHours($durasi);

        // Ambil semua meja (Meja 01 - 10)
        $semuaMeja = Meja::orderBy('nomor_meja')->get();

        // Cari ID meja yang jadwalnya bentrok pada tanggal & jam tersebut
        $pesananAktif = Pesanan::where('tanggal', $tanggal)
            ->whereIn('status_pesanan', ['menunggu', 'disetujui'])
            ->get();

        $idMejaDibooking = [];
        foreach ($pesananAktif as $pesanan) {
            $mulaiAda = Carbon::parse("{$pesanan->tanggal} {$pesanan->jam_mulai}");
            $selesaiAda = $mulaiAda->copy()->addHours($pesanan->durasi_jam);

            // Logika cek irisan waktu (overlap)
            if ($waktuMulaiBaru < $selesaiAda && $waktuSelesaiBaru > $mulaiAda) {
                $idMejaDibooking[] = $pesanan->id_meja;
            }
        }

        // Tentukan status tampilan tiap meja sesuai prototipe
        $daftarMeja = $semuaMeja->map(function ($meja) use ($idMejaDibooking) {
            if ($meja->status_meja === 'in_use') {
                $meja->status_tampil = 'Sedang Ada Pemain';
            } elseif (in_array($meja->id_meja, $idMejaDibooking) || $meja->status_meja === 'dibooking') {
                $meja->status_tampil = 'Sudah Dibooking';
            } else {
                $meja->status_tampil = 'Tersedia';
            }
            return $meja;
        });

        $jumlahTersedia = $daftarMeja->where('status_tampil', 'Tersedia')->count();

        return view('pesan-meja', compact(
            'daftarMeja',
            'jumlahTersedia',
            'tanggal',
            'jamMulai',
            'durasi'
        ));
    }

    // 3. Simpan Data Pelanggan & Pesanan Baru
    public function store(Request $request)
    {
        $request->validate([
            'id_meja' => 'required|exists:meja,id_meja',
            'tanggal' => 'required|date',
            'jam_mulai' => 'required',
            'durasi_jam' => 'required|integer|min:1|max:8',
            'nama_lengkap' => 'required|string|max:255',
            'no_whatsapp' => 'required|string|max:20',
        ]);

        // Simpan atau ambil data pelanggan
        $pelanggan = Pelanggan::firstOrCreate(
            ['no_whatsapp' => $request->no_whatsapp],
            ['nama_lengkap' => $request->nama_lengkap]
        );

        // Buat pesanan dengan status 'menunggu'
        $pesanan = Pesanan::create([
            'id_pelanggan' => $pelanggan->id_pelanggan,
            'id_meja' => $request->id_meja,
            'tanggal' => $request->tanggal,
            'jam_mulai' => $request->jam_mulai,
            'durasi_jam' => $request->durasi_jam,
            'status_pesanan' => 'menunggu',
        ]);

        // Arahkan langsung ke halaman Bayar & Konfirmasi
        return redirect()->route('pembayaran.show', $pesanan->id_pesanan);
    }

    // 4. Halaman Rincian Tagihan & Unggah Bukti Bayar
    public function pembayaran($id_pesanan)
    {
        $pesanan = Pesanan::with(['pelanggan', 'meja', 'pembayaran'])->findOrFail($id_pesanan);
        $totalBiaya = $pesanan->meja->harga_per_jam * $pesanan->durasi_jam;

        return view('pembayaran', compact('pesanan', 'totalBiaya'));
    }

    // 5. Simpan File Bukti Pembayaran
    public function uploadBukti(Request $request, $id_pesanan)
    {
        $request->validate([
            'bukti_bayar' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $pesanan = Pesanan::findOrFail($id_pesanan);

        // Simpan file gambar ke storage/app/public/bukti_bayar
        $path = $request->file('bukti_bayar')->store('bukti_bayar', 'public');

        // Simpan atau perbarui data di tabel pembayaran
        Pembayaran::updateOrCreate(
            ['id_pesanan' => $pesanan->id_pesanan],
            [
                'bukti_bayar' => $path,
                'status_validasi' => 'menunggu',
            ]
        );

        return redirect()->route('pembayaran.show', $pesanan->id_pesanan)
            ->with('success', 'Bukti pembayaran berhasil dikirim! Admin akan memvalidasi pesanan Anda dan mengirimkan konfirmasi via WhatsApp.');
    }
}