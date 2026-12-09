<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pesanan', function (Blueprint $table) {
    $table->id('id_pesanan');
    $table->foreignId('id_pelanggan')->constrained('pelanggan', 'id_pelanggan')->onDelete('cascade');
    $table->foreignId('id_meja')->constrained('meja', 'id_meja')->onDelete('cascade');
    $table->foreignId('id_admin')->nullable()->constrained('admin', 'id_admin')->nullOnDelete();
    $table->date('tanggal');
    $table->time('jam_mulai');
    $table->integer('durasi_jam');
    $table->enum('status_pesanan', ['menunggu', 'disetujui', 'ditolak'])->default('menunggu');
    $table->text('alasan_penolakan')->nullable();
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pesanans');
    }
};
