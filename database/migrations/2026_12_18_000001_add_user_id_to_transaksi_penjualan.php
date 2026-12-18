<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('transaksi_penjualan', function (Blueprint $t) {
            $t->foreignId('user_id')->nullable()->after('harga_telur_id')->constrained('users');
        });
    }

    public function down(): void
    {
        Schema::table('transaksi_penjualan', function (Blueprint $t) {
            $t->dropConstrainedForeignId('user_id');
        });
    }
};