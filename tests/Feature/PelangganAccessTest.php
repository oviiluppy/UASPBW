<?php

namespace Tests\Feature;

use App\Models\HargaTelur;
use App\Models\Pelanggan;
use App\Models\TransaksiPenjualan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PelangganAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_pegawai_cannot_delete_customer(): void
    {
        $pegawai = User::factory()->create(['role' => 'pemasaran']);
        $pelanggan = Pelanggan::create(['nama' => 'Pelanggan Uji']);

        $response = $this->actingAs($pegawai)->delete('/pelanggan/'.$pelanggan->id);
        $response->assertForbidden();

        $this->assertDatabaseHas('pelanggan', ['id' => $pelanggan->id]);
    }

    public function test_owner_can_delete_customer_without_transactions(): void
    {
        $pemilik = User::factory()->create(['role' => 'pemilik']);
        $pelanggan = Pelanggan::create(['nama' => 'Pelanggan Uji']);

        $this->actingAs($pemilik)
            ->delete('/pelanggan/'.$pelanggan->id)
            ->assertRedirect(route('pelanggan.index'));

        $this->assertDatabaseMissing('pelanggan', ['id' => $pelanggan->id]);
    }

    public function test_owner_can_archive_customer_without_removing_transaction_history_and_restore_it(): void
    {
        $pemilik = User::factory()->create(['role' => 'pemilik']);
        $pegawai = User::factory()->create(['role' => 'pemasaran']);
        $pelanggan = Pelanggan::create(['nama' => 'Pelanggan Arsip']);
        Pelanggan::create(['nama' => 'Pelanggan Aktif']);
        $harga = HargaTelur::create([
            'harga_per_kg' => 26000,
            'berlaku_mulai' => today()->toDateString(),
        ]);
        $transaksi = TransaksiPenjualan::create([
            'kode_transaksi' => 'TRX-'.today()->format('Ymd').'-0001',
            'tanggal' => today()->toDateString(),
            'pelanggan_id' => $pelanggan->id,
            'harga_telur_id' => $harga->id,
            'user_id' => $pegawai->id,
            'jumlah_kg' => 2,
            'harga_per_kg' => 26000,
            'total_harga' => 52000,
        ]);

        $this->actingAs($pemilik)
            ->patch('/pelanggan/'.$pelanggan->id.'/status', ['aktif' => 0])
            ->assertRedirect(route('pelanggan.index', ['status' => 'nonaktif']));

        $this->assertDatabaseHas('pelanggan', ['id' => $pelanggan->id, 'aktif' => false]);
        $this->assertDatabaseHas('transaksi_penjualan', [
            'id' => $transaksi->id,
            'pelanggan_id' => $pelanggan->id,
        ]);

        $this->actingAs($pegawai)
            ->get('/transaksi')
            ->assertOk()
            ->assertSee('Pelanggan Arsip')
            ->assertDontSee('data-customer-name="Pelanggan Arsip"', false);

        $this->actingAs($pemilik)
            ->get('/pelanggan?status=aktif')
            ->assertOk()
            ->assertDontSee('Pelanggan Arsip');

        $this->actingAs($pemilik)
            ->get('/pelanggan?status=nonaktif')
            ->assertOk()
            ->assertSee('Pelanggan Arsip')
            ->assertSee('Aktifkan');

        $this->actingAs($pemilik)
            ->get('/pelanggan?status=semua')
            ->assertOk()
            ->assertSee('Pelanggan Arsip')
            ->assertSee('Pelanggan Aktif')
            ->assertSee('Status pelanggan');

        $this->actingAs($pemilik)
            ->patch('/pelanggan/'.$pelanggan->id.'/status', ['aktif' => 1])
            ->assertRedirect(route('pelanggan.index', ['status' => 'aktif']));

        $this->assertDatabaseHas('pelanggan', ['id' => $pelanggan->id, 'aktif' => true]);
    }

    public function test_customer_update_records_the_user_who_changed_it(): void
    {
        $pegawai = User::factory()->create(['role' => 'pemasaran']);
        $pelanggan = Pelanggan::create(['nama' => 'Nama Lama']);

        $this->actingAs($pegawai)
            ->put('/pelanggan/'.$pelanggan->id, [
                'nama' => 'Nama Baru',
                'no_telepon' => '',
                'alamat' => '',
            ])
            ->assertRedirect(route('pelanggan.index'));

        $this->assertDatabaseHas('pelanggan', [
            'id' => $pelanggan->id,
            'nama' => 'Nama Baru',
            'diubah_oleh_id' => $pegawai->id,
        ]);

        $pemilik = User::factory()->create(['role' => 'pemilik']);
        $this->actingAs($pemilik)
            ->get('/pelanggan')
            ->assertOk()
            ->assertSee('Diubah oleh')
            ->assertSee($pegawai->name);
    }
}
