<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('harga_telur', function (Blueprint $t) {
            $t->id();
            $t->decimal('harga_per_kg', 12, 2);
            $t->date('berlaku_mulai');
            $t->string('keterangan', 255)->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('harga_telur');
    }
};