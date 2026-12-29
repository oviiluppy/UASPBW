<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('slip_gaji', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->date('periode');
            $table->decimal('gaji_pokok', 12, 2);
            $table->decimal('tambahan', 12, 2)->default(0);
            $table->decimal('potongan', 12, 2)->default(0);
            $table->decimal('total_bersih', 12, 2);
            $table->text('catatan')->nullable();
            $table->dateTime('dibayar_pada')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'periode']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('slip_gaji');
    }
};
