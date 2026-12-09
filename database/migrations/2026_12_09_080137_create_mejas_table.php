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
        Schema::create('meja', function (Blueprint $table) {
    $table->id('id_meja');
    $table->integer('nomor_meja');
    $table->enum('status_meja', ['tersedia', 'dibooking', 'in_use'])->default('tersedia');
    $table->integer('harga_per_jam')->default(40000);
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mejas');
    }
};
