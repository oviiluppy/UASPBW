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

    /** Stok saat ini = total masuk dikurangi total keluar. */
    public static function saldo(): float
    {
        return (float) static::where('jenis', 'masuk')->sum('jumlah_kg')
             - (float) static::where('jenis', 'keluar')->sum('jumlah_kg');
    }
}