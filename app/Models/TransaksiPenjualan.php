<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransaksiPenjualan extends Model
{
    protected $table = 'transaksi_penjualan';

    protected $fillable = [
        'kode_transaksi', 'tanggal', 'pelanggan_id', 'harga_telur_id', 'user_id', 'diubah_oleh_id',
        'jumlah_kg', 'harga_per_kg', 'total_harga', 'catatan',
    ];

    protected $casts = ['tanggal' => 'date'];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function diubahOleh()
    {
        return $this->belongsTo(User::class, 'diubah_oleh_id');
    }

    public function stok()
    {
        return $this->hasOne(StokTelur::class, 'transaksi_id');
    }

    /** Pemasaran hanya melihat transaksi yang dicatatnya sendiri. */
    public function scopeMilikUser($q, $user)
    {
        return $user->isPemilik() ? $q : $q->where('user_id', $user->id);
    }
}
