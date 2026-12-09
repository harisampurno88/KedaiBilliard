<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Meja extends Model
{
    protected $table = 'meja';
    protected $primaryKey = 'id_meja';
    protected $fillable = ['nomor_meja', 'status_meja', 'harga_per_jam'];

    public function pesanan()
    {
        return $this->hasMany(Pesanan::class, 'id_meja', 'id_meja');
    }
}