<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $table = 'pesanan';
    protected $primaryKey = 'id_pesanan';
    protected $fillable = [
        'id_pelanggan', 'id_meja', 'id_admin',
        'tanggal', 'jam_mulai', 'durasi_jam',
        'status_pesanan', 'alasan_penolakan'
    ];

    public function pelanggan() { return $this->belongsTo(Pelanggan::class, 'id_pelanggan', 'id_pelanggan'); }
    public function meja() { return $this->belongsTo(Meja::class, 'id_meja', 'id_meja'); }
    public function pembayaran() { return $this->hasOne(Pembayaran::class, 'id_pesanan', 'id_pesanan'); }
}