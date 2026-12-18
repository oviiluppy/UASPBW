<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    protected $table = 'pelanggan';
    protected $fillable = ['nama', 'no_telepon', 'alamat', 'catatan'];

    public function transaksi()
    {
        return $this->hasMany(TransaksiPenjualan::class);
    }
}