<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stok_telur', function (Blueprint $t) {
            $t->id();
            $t->date('tanggal');
            $t->enum('jenis', ['masuk', 'keluar']);
            $t->decimal('jumlah_kg', 10, 2);
            $t->foreignId('transaksi_id')->nullable()->constrained('transaksi_penjualan')->nullOnDelete();
            $t->string('keterangan', 255)->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stok_telur');
    }
};