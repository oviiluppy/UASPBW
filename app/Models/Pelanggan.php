<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    protected $table = 'pelanggan';

    protected $fillable = ['nama', 'no_telepon', 'alamat', 'catatan', 'user_id', 'diubah_oleh_id', 'aktif'];

    protected $casts = ['aktif' => 'boolean'];

    public function transaksi()
    {
        return $this->hasMany(TransaksiPenjualan::class);
    }

    public function scopeAktif($query)
    {
        return $query->where('aktif', true);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function diubahOleh()
    {
        return $this->belongsTo(User::class, 'diubah_oleh_id');
    }

    public function transaksiDenganPencatat()
    {
        return $this->hasOne(TransaksiPenjualan::class)
            ->ofMany(['id' => 'MIN'], fn ($query) => $query->whereNotNull('user_id'));
    }
}
