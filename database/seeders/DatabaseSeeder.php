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
    public function run(): void
    {
        User::create([
            'name' => 'Pemilik Usaha',
            'email' => 'pemilik@email.com',
            'password' => Hash::make('password123'),
        ]);

        $h1 = HargaTelur::create(['harga_per_kg' => 23000, 'berlaku_mulai' => today()->subDays(37), 'keterangan' => 'Harga awal']);
        $h2 = HargaTelur::create(['harga_per_kg' => 24000, 'berlaku_mulai' => today()->subDays(18), 'keterangan' => 'Harga pakan naik']);
        $h3 = HargaTelur::create(['harga_per_kg' => 25000, 'berlaku_mulai' => today()->subDays(1), 'keterangan' => 'Harga pakan naik']);

        $rina = Pelanggan::create(['nama' => 'Bu Rina', 'no_telepon' => '081200000001', 'alamat' => 'Subang Kota']);
        $asep = Pelanggan::create(['nama' => 'Pak Asep', 'no_telepon' => '081200000002', 'alamat' => 'Pagaden']);
        $yuli = Pelanggan::create(['nama' => 'Bu Yuli', 'no_telepon' => '081200000003', 'alamat' => 'Cisalak']);

        StokTelur::create(['tanggal' => today()->subDays(6), 'jenis' => 'masuk', 'jumlah_kg' => 120, 'keterangan' => 'Stok awal']);
        StokTelur::create(['tanggal' => today(), 'jenis' => 'masuk', 'jumlah_kg' => 28.5, 'keterangan' => 'Hasil panen pagi']);

        $data = [
            [today()->subDays(2), $yuli, 3, $h2],
            [today()->subDays(1), $asep, 12, $h3],
            [today(), $rina, 5, $h3],
        ];
        foreach ($data as $i => [$tgl, $pel, $kg, $hg]) {
            $t = TransaksiPenjualan::create([
                'kode_transaksi' => 'TRX-' . $tgl->format('Ymd') . '-' . str_pad($i + 1, 4, '0', STR_PAD_LEFT),
                'tanggal' => $tgl,
                'pelanggan_id' => $pel->id,
                'harga_telur_id' => $hg->id,
                'jumlah_kg' => $kg,
                'harga_per_kg' => $hg->harga_per_kg,
                'total_harga' => $kg * $hg->harga_per_kg,
            ]);
            StokTelur::create([
                'tanggal' => $tgl, 'jenis' => 'keluar', 'jumlah_kg' => $kg,
                'transaksi_id' => $t->id, 'keterangan' => 'Penjualan ' . $t->kode_transaksi,
            ]);
        }
    }
}