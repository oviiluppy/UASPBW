<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StokTelur extends Model
{
    protected $table = 'stok_telur';
    protected $fillable = ['tanggal', 'jenis', 'jumlah_kg', 'transaksi_id', 'keterangan'];
    protected $casts = ['tanggal' => 'date'];

    /** Transaksi penjualan yang menyebabkan stok keluar (jika ada). */
    public function transaksi()
    {
        return $this->belongsTo(TransaksiPenjualan::class, 'transaksi_id');
    }

    /** Saldo stok sampai tanggal yang diminta (hari ini secara default). */
    public static function saldo(?string $hingga = null): float
    {
        $hingga = $hingga ?: now()->toDateString();

        return (float) static::where('jenis', 'masuk')->whereDate('tanggal', '<=', $hingga)->sum('jumlah_kg')
             - (float) static::where('jenis', 'keluar')->whereDate('tanggal', '<=', $hingga)->sum('jumlah_kg');
    }
}