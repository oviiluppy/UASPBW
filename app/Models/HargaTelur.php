<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HargaTelur extends Model
{
    protected $table = 'harga_telur';
    protected $fillable = ['harga_per_kg', 'berlaku_mulai', 'keterangan'];
    protected $casts = ['berlaku_mulai' => 'date'];

    /** Harga yang berlaku pada tanggal tertentu (default: hari ini). */
    public static function berlaku($tanggal = null): ?self
    {
        return static::whereDate('berlaku_mulai', '<=', $tanggal ?? now()->toDateString())
            ->orderByDesc('berlaku_mulai')->orderByDesc('id')->first();
    }
}