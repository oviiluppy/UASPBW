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

    public function test_transaction_history_can_be_filtered_by_month_or_show_all_months(): void
    {
        $pegawai = User::factory()->create(['role' => 'pemasaran']);
        $harga = HargaTelur::create([
            'harga_per_kg' => 26000,
            'berlaku_mulai' => '2026-10-01',
        ]);
        TransaksiPenjualan::create([
            'kode_transaksi' => 'TRX-20261001-0001',
            'tanggal' => '2026-10-15',
            'harga_telur_id' => $harga->id,
            'user_id' => $pegawai->id,
            'jumlah_kg' => 5,
            'harga_per_kg' => 26000,
            'total_harga' => 130000,
        ]);
        TransaksiPenjualan::create([
            'kode_transaksi' => 'TRX-20261101-0001',
            'tanggal' => '2026-11-15',
            'harga_telur_id' => $harga->id,
            'user_id' => $pegawai->id,
            'jumlah_kg' => 10,
            'harga_per_kg' => 26000,
            'total_harga' => 260000,
        ]);

        $this->actingAs($pegawai)
            ->get('/transaksi?bulan=2026-10')
            ->assertOk()
            ->assertSee('130.000')
            ->assertDontSee('260.000');

        $this->actingAs($pegawai)
            ->get('/transaksi?semua_bulan=1')
            ->assertOk()
            ->assertSee('130.000')
            ->assertSee('260.000');
    }

    public function test_transaction_history_defaults_to_current_month(): void
    {
        \Illuminate\Support\Carbon::setTestNow('2026-10-28 09:00:00');
        $pegawai = User::factory()->create(['role' => 'pemasaran']);
        $harga = HargaTelur::create([
            'harga_per_kg' => 26000,
            'berlaku_mulai' => '2026-10-01',
        ]);
        TransaksiPenjualan::create([
            'kode_transaksi' => 'TRX-20261001-0001',
            'tanggal' => '2026-10-15',
            'harga_telur_id' => $harga->id,
            'user_id' => $pegawai->id,
            'jumlah_kg' => 5,
            'harga_per_kg' => 26000,
            'total_harga' => 130000,
        ]);
        TransaksiPenjualan::create([
            'kode_transaksi' => 'TRX-20260901-0001',
            'tanggal' => '2026-09-15',
            'harga_telur_id' => $harga->id,
            'user_id' => $pegawai->id,
            'jumlah_kg' => 10,
            'harga_per_kg' => 26000,
            'total_harga' => 260000,
        ]);

        try {
            $this->actingAs($pegawai)
                ->get('/transaksi')
                ->assertOk()
                ->assertSee('130.000')
                ->assertDontSee('260.000')
                ->assertSee('value="2026-10"', false);
        } finally {
            \Illuminate\Support\Carbon::setTestNow();
        }
    }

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
