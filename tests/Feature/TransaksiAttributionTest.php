<?php

namespace Tests\Feature;

use App\Models\HargaTelur;
use App\Models\StokTelur;
use App\Models\TransaksiPenjualan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransaksiAttributionTest extends TestCase
{
    use RefreshDatabase;

    public function test_employee_transaction_edit_is_attributed_and_visible_to_owner(): void
    {
        $pegawai = User::factory()->create(['role' => 'pemasaran', 'name' => 'Pegawai Uji']);
        $pemilik = User::factory()->create(['role' => 'pemilik', 'name' => 'Pemilik Uji']);
        $tanggal = today()->toDateString();
        $harga = HargaTelur::create([
            'harga_per_kg' => 26000,
            'berlaku_mulai' => $tanggal,
        ]);
        $transaksi = TransaksiPenjualan::create([
            'kode_transaksi' => 'TRX-' . today()->format('Ymd') . '-0001',
            'tanggal' => $tanggal,
            'harga_telur_id' => $harga->id,
            'user_id' => $pegawai->id,
            'jumlah_kg' => 5,
            'harga_per_kg' => 26000,
            'total_harga' => 130000,
        ]);
        StokTelur::create([
            'tanggal' => $tanggal,
            'jenis' => 'masuk',
            'jumlah_kg' => 20,
            'keterangan' => 'Stok uji',
        ]);
        StokTelur::create([
            'tanggal' => $tanggal,
            'jenis' => 'keluar',
            'jumlah_kg' => 5,
            'transaksi_id' => $transaksi->id,
            'keterangan' => 'Penjualan uji',
        ]);

        $this->actingAs($pegawai)
            ->put('/transaksi/' . $transaksi->id, [
                'pelanggan_nama' => 'Pelanggan Baru',
            ])
            ->assertRedirect(route('transaksi.index'));

        $this->assertDatabaseHas('transaksi_penjualan', [
            'id' => $transaksi->id,
            'jumlah_kg' => 5,
            'diubah_oleh_id' => $pegawai->id,
        ]);

        $this->actingAs($pemilik)
            ->get('/transaksi')
            ->assertOk()
            ->assertSee('Diubah oleh')
            ->assertSee('Pegawai Uji');
    }
}
