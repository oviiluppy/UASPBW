<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksi_penjualan', function (Blueprint $t) {
            $t->id();
            $t->string('kode_transaksi', 20)->unique();
            $t->date('tanggal');
            $t->foreignId('pelanggan_id')->nullable()->constrained('pelanggan')->nullOnDelete();
            $t->foreignId('harga_telur_id')->constrained('harga_telur');
            $t->decimal('jumlah_kg', 10, 2);
            $t->decimal('harga_per_kg', 12, 2);
            $t->decimal('total_harga', 14, 2);
            $t->text('catatan')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi_penjualan');
    }
};