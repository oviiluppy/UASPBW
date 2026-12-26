<?php

namespace Database\Seeders;

use App\Models\HargaTelur;
use App\Models\Pelanggan;
use App\Models\Promosi;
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
        $pemilik = User::firstOrCreate(
            ['email' => 'pemilik@email.com'],
            [
                'name' => 'Pemilik Usaha',
                'password' => Hash::make('password123'),
                'role' => 'pemilik',
            ]
        );
        $pemasaran = User::firstOrCreate(
            ['email' => 'pemasaran@email.com'],
            [
                'name' => 'Pemasaran',
                'password' => Hash::make('password123'),
                'role' => 'pemasaran',
            ]
        );

        // Riwayat harga: 23.000 -> 24.000 -> 25.000
        HargaTelur::firstOrCreate(
            ['berlaku_mulai' => today()->subDays(37)->toDateString()],
            ['harga_per_kg' => 23000, 'keterangan' => 'Harga awal']
        );
        HargaTelur::firstOrCreate(
            ['berlaku_mulai' => today()->subDays(18)->toDateString()],
            ['harga_per_kg' => 24000, 'keterangan' => 'Harga pakan naik']
        );
        $harga = HargaTelur::firstOrCreate(
            ['berlaku_mulai' => today()->subDays(2)->toDateString()],
            ['harga_per_kg' => 25000, 'keterangan' => 'Harga pakan naik']
        );

        $rina = Pelanggan::firstOrCreate(
            ['nama' => 'Bu Rina'],
            ['no_telepon' => '0812-0000-0001', 'user_id' => $pemilik->id]
        );
        $asep = Pelanggan::firstOrCreate(
            ['nama' => 'Pak Asep'],
            ['no_telepon' => '0812-0000-0002', 'user_id' => $pemilik->id]
        );
        $yuli = Pelanggan::firstOrCreate(
            ['nama' => 'Bu Yuli'],
            ['no_telepon' => '0812-0000-0003', 'user_id' => $pemilik->id]
        );

        $masuk = fn ($tgl, $kg, $ket) => StokTelur::firstOrCreate(
            ['tanggal' => $tgl->toDateString(), 'jenis' => 'masuk', 'keterangan' => $ket],
            ['jumlah_kg' => $kg]
        );
        $jual = function ($tgl, $pelanggan, $kg, $petugas, $urut) use ($harga) {
            $kode = 'TRX-' . $tgl->format('Ymd') . '-' . str_pad($urut, 4, '0', STR_PAD_LEFT);
            $t = TransaksiPenjualan::firstOrCreate(
                ['kode_transaksi' => $kode],
                [
                    'tanggal' => $tgl,
                    'pelanggan_id' => $pelanggan->id,
                    'harga_telur_id' => $harga->id,
                    'user_id' => $petugas->id,
                    'jumlah_kg' => $kg,
                    'harga_per_kg' => $harga->harga_per_kg,
                    'total_harga' => $kg * $harga->harga_per_kg,
                ]
            );
            StokTelur::firstOrCreate(
                ['transaksi_id' => $t->id],
                [
                    'tanggal' => $tgl,
                    'jenis' => 'keluar',
                    'jumlah_kg' => $kg,
                    'keterangan' => 'Penjualan ' . $t->kode_transaksi,
                ]
            );
        };

        // Urutan dibuat kronologis supaya stok akhir: 95 -> 92 -> 122 -> 110 -> 135 -> 130 -> 128,5
        $masuk(today()->subDays(4), 95, 'Stok awal');
        $jual(today()->subDays(2), $yuli, 3, $pemilik, 1);          // dicatat pemilik
        $masuk(today()->subDays(1), 30, 'Hasil panen');
        $jual(today()->subDays(1), $asep, 12, $pemasaran, 1);       // dicatat pemasaran
        $masuk(today(), 25, 'Hasil panen pagi');
        $jual(today(), $rina, 5, $pemasaran, 1);                    // dicatat pemasaran
        StokTelur::firstOrCreate(
            ['tanggal' => today()->toDateString(), 'jenis' => 'keluar', 'keterangan' => 'Telur pecah'],
            ['jumlah_kg' => 1.5]
        );

        $stok = StokTelur::saldo();
        $teksPromosi = implode("\n", [
            '🥚 TELUR AYAM KAMPUNG ASLI FRESH!',
            '',
            'Baru dipanen langsung dari peternakan kami di Subang.',
            '✅ Stok tersedia: ' . number_format($stok, 1, ',', '.') . ' kg',
            '💰 Harga: Rp ' . number_format((float) $harga->harga_per_kg, 0, ',', '.') . ' / kg',
            '',
            'Bisa beli eceran maupun partai besar. Yuk pesan sekarang sebelum kehabisan! Hubungi kami via telepon/WA.',
        ]);

        Promosi::firstOrCreate(
            [
                'tanggal' => today()->toDateString(),
                'harga_telur_id' => $harga->id,
                'teks_promosi' => $teksPromosi,
            ],
            [
                'stok_kg' => $stok,
                'harga_per_kg' => $harga->harga_per_kg,
            ]
        );
    }
}