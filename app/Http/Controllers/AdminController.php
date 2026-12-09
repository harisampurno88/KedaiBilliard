<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use App\Models\Admin;
use App\Models\Pesanan;
use App\Models\Meja;

class AdminController extends Controller
{
    // 1. Halaman Form Login Admin
    public function showLogin()
    {
        if (Session::has('admin_id')) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.login');
    }

    // 2. Proses Login Admin
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $admin = Admin::where('username', $request->username)->first();

        if ($admin && Hash::check($request->password, $admin->password)) {
            Session::put('admin_id', $admin->id_admin);
            Session::put('admin_username', $admin->username);
            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors(['login' => 'Username atau password salah.']);
    }

    // 3. Logout Admin
    public function logout()
    {
        Session::forget(['admin_id', 'admin_username']);
        return redirect()->route('admin.login');
    }

    // 4. Dashboard Admin (Daftar Pesanan Masuk & Kontrol Status Meja)
    public function dashboard()
    {
        if (!Session::has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $daftarPesanan = Pesanan::with(['pelanggan', 'meja', 'pembayaran'])
            ->orderBy('created_at', 'desc')
            ->get();

        $daftarMeja = Meja::orderBy('nomor_meja')->get();

        return view('admin.dashboard', compact('daftarPesanan', 'daftarMeja'));
    }

    // 5. Use Case: Validasi Pesanan (Setujui / Tolak) + Generate Link WhatsApp
    public function validasiPesanan(Request $request, $id_pesanan)
    {
        if (!Session::has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $pesanan = Pesanan::with(['pelanggan', 'meja', 'pembayaran'])->findOrFail($id_pesanan);
        $aksi = $request->input('aksi'); // 'setujui' atau 'tolak'

        // Format nomor HP ke standar internasional (62...) untuk link WhatsApp
        $noWa = preg_replace('/[^0-9]/', '', $pesanan->pelanggan->no_whatsapp);
        if (str_starts_with($noWa, '0')) {
            $noWa = '62' . substr($noWa, 1);
        }

        if ($aksi === 'setujui') {
            $pesanan->update([
                'id_admin' => Session::get('admin_id'),
                'status_pesanan' => 'disetujui',
                'alasan_penolakan' => null,
            ]);

            if ($pesanan->pembayaran) {
                $pesanan->pembayaran->update(['status_validasi' => 'valid']);
            }

            // Ubah status meja menjadi dibooking sesuai Activity Diagram Admin
            $pesanan->meja->update(['status_meja' => 'dibooking']);

            $pesanWa = "Halo *{$pesanan->pelanggan->nama_lengkap}*, pesanan Anda di *Kedai Billiard* telah *DISETUJUI*.\n\n"
                     . "• Kode Pesanan: #" . str_pad($pesanan->id_pesanan, 4, '0', STR_PAD_LEFT) . "\n"
                     . "• Meja: Meja " . str_pad($pesanan->meja->nomor_meja, 2, '0', STR_PAD_LEFT) . "\n"
                     . "• Jadwal: {$pesanan->tanggal}, pukul " . substr($pesanan->jam_mulai, 0, 5) . " WIB ({$pesanan->durasi_jam} jam)\n\n"
                     . "Terima kasih, sampai jumpa di meja!";

            $waUrl = "https://wa.me/{$noWa}?text=" . urlencode($pesanWa);

            return redirect()->route('admin.dashboard')
                ->with('success', 'Pesanan disetujui & status meja diperbarui menjadi Sudah Dibooking.')
                ->with('wa_link', $waUrl);
        }

        // Jika ditolak
        $alasan = $request->input('alasan_penolakan', 'Bukti pembayaran tidak valid atau nominal tidak sesuai.');
        $pesanan->update([
            'id_admin' => Session::get('admin_id'),
            'status_pesanan' => 'ditolak',
            'alasan_penolakan' => $alasan,
        ]);

        if ($pesanan->pembayaran) {
            $pesanan->pembayaran->update(['status_validasi' => 'tidak_valid']);
        }

        $pesanWa = "Halo *{$pesanan->pelanggan->nama_lengkap}*, mohon maaf pesanan Anda (#" . str_pad($pesanan->id_pesanan, 4, '0', STR_PAD_LEFT) . ") di *Kedai Billiard* *DITOLAK*.\n\n"
                 . "Alasan: {$alasan}\n"
                 . "Silakan hubungi kami atau unggah ulang bukti pembayaran yang sesuai.";

        $waUrl = "https://wa.me/{$noWa}?text=" . urlencode($pesanWa);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Pesanan telah ditolak.')
            ->with('wa_link', $waUrl);
    }

    // 6. Use Case: Update Status Meja (Tersedia, Dibooking, In-Use)
    public function updateStatusMeja(Request $request, $id_meja)
    {
        if (!Session::has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $request->validate([
            'status_meja' => 'required|in:tersedia,dibooking,in_use',
        ]);

        $meja = Meja::findOrFail($id_meja);
        $meja->update(['status_meja' => $request->status_meja]);

        return redirect()->route('admin.dashboard')
            ->with('success', "Status Meja " . str_pad($meja->nomor_meja, 2, '0', STR_PAD_LEFT) . " berhasil diperbarui.");
    }
}