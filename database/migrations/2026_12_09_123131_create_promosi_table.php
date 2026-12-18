<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('promosi', function (Blueprint $t) {
            $t->id();
            $t->date('tanggal');
            $t->foreignId('harga_telur_id')->constrained('harga_telur');
            $t->decimal('stok_kg', 10, 2);
            $t->decimal('harga_per_kg', 12, 2);
            $t->text('teks_promosi');
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('promosi');
    }
};