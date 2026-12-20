<?php

namespace Database\Seeders;

use App\Models\HargaTelur;
use App\Models\Pelanggan;
use App\Models\StokTelur;
use App\Models\TransaksiPenjualan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Data contoh yang sama dengan desain.
     * Akun: pemilik@email.com dan pemasaran@email.com (kata sandi: password123)
     */
    public function run(): void
    {
        $pemilik = User::create([
            'name' => 'Pemilik Usaha',
            'email' => 'pemilik@email.com',
            'password' => Hash::make('password123'),
            'role' => 'pemilik',
        ]);
        $pemasaran = User::create([
            'name' => 'Pemasaran',
            'email' => 'pemasaran@email.com',
            'password' => Hash::make('password123'),
            'role' => 'pemasaran',
        ]);

        // Riwayat harga: 23.000 -> 24.000 -> 25.000
        HargaTelur::create(['harga_per_kg' => 23000, 'berlaku_mulai' => today()->subDays(37), 'keterangan' => 'Harga awal']);
        HargaTelur::create(['harga_per_kg' => 24000, 'berlaku_mulai' => today()->subDays(18), 'keterangan' => 'Harga pakan naik']);
        $harga = HargaTelur::create(['harga_per_kg' => 25000, 'berlaku_mulai' => today()->subDays(2), 'keterangan' => 'Harga pakan naik']);

        $rina = Pelanggan::create(['nama' => 'Bu Rina', 'no_telepon' => '0812-0000-0001']);
        $asep = Pelanggan::create(['nama' => 'Pak Asep', 'no_telepon' => '0812-0000-0002']);
        $yuli = Pelanggan::create(['nama' => 'Bu Yuli', 'no_telepon' => '0812-0000-0003']);

        $masuk = fn ($tgl, $kg, $ket) => StokTelur::create(['tanggal' => $tgl, 'jenis' => 'masuk', 'jumlah_kg' => $kg, 'keterangan' => $ket]);
        $jual = function ($tgl, $pelanggan, $kg, $petugas, $urut) use ($harga) {
            $t = TransaksiPenjualan::create([
                'kode_transaksi' => 'TRX-' . $tgl->format('Ymd') . '-' . str_pad($urut, 4, '0', STR_PAD_LEFT),
                'tanggal' => $tgl,
                'pelanggan_id' => $pelanggan->id,
                'harga_telur_id' => $harga->id,
                'user_id' => $petugas->id,
                'jumlah_kg' => $kg,
                'harga_per_kg' => $harga->harga_per_kg,
                'total_harga' => $kg * $harga->harga_per_kg,
            ]);
            StokTelur::create([
                'tanggal' => $tgl, 'jenis' => 'keluar', 'jumlah_kg' => $kg,
                'transaksi_id' => $t->id, 'keterangan' => 'Penjualan ' . $t->kode_transaksi,
            ]);
        };

        // Urutan dibuat kronologis supaya stok akhir: 95 -> 92 -> 122 -> 110 -> 135 -> 130 -> 128,5
        $masuk(today()->subDays(4), 95, 'Stok awal');
        $jual(today()->subDays(2), $yuli, 3, $pemilik, 1);          // dicatat pemilik
        $masuk(today()->subDays(1), 30, 'Hasil panen');
        $jual(today()->subDays(1), $asep, 12, $pemasaran, 1);       // dicatat pemasaran
        $masuk(today(), 25, 'Hasil panen pagi');
        $jual(today(), $rina, 5, $pemasaran, 1);                    // dicatat pemasaran
        StokTelur::create(['tanggal' => today(), 'jenis' => 'keluar', 'jumlah_kg' => 1.5, 'keterangan' => 'Telur pecah']);
    }
}