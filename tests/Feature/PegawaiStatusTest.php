<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class PegawaiStatusTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        URL::forceRootUrl('http://localhost');
    }

    public function test_owner_accounts_page_shows_owner_and_employee_accounts(): void
    {
        $pemilik = User::factory()->create([
            'role' => 'pemilik',
            'name' => 'Pemilik Usaha Uji',
        ]);
        $pegawai = User::factory()->create([
            'role' => 'pemasaran',
            'name' => 'Pegawai Pemasaran Uji',
        ]);

        $this->actingAs($pemilik)
            ->get(route('pegawai.index'))
            ->assertOk()
            ->assertSee('Akun Pengguna')
            ->assertSee('Akun Pemilik')
            ->assertSee('Pemilik Usaha Uji')
            ->assertSee('Akun Pegawai')
            ->assertSee('Pegawai Pemasaran Uji');
    }

    public function test_owner_can_archive_and_restore_employee_account(): void
    {
        $pemilik = User::factory()->create(['role' => 'pemilik']);
        $pegawai = User::factory()->create(['role' => 'pemasaran']);

        $response = $this->actingAs($pemilik)
            ->patch(route('pegawai.status', $pegawai), ['aktif' => 0]);
        $response->assertRedirect(route('pegawai.index', ['status' => 'nonaktif']));

        $this->assertDatabaseHas('users', ['id' => $pegawai->id, 'aktif' => false]);

        $this->actingAs($pemilik)
            ->get(route('pegawai.index', ['status' => 'nonaktif']))
            ->assertOk()
            ->assertSee($pegawai->name)
            ->assertSee('Aktifkan');

        $this->actingAs($pemilik)
            ->patch(route('pegawai.status', $pegawai), ['aktif' => 1])
            ->assertRedirect(route('pegawai.index', ['status' => 'aktif']));

        $this->assertDatabaseHas('users', ['id' => $pegawai->id, 'aktif' => true]);
    }

    public function test_archived_employee_cannot_log_in_or_continue_an_existing_session(): void
    {
        $pegawai = User::factory()->create([
            'role' => 'pemasaran',
            'aktif' => false,
        ]);

        $response = $this->post(route('login'), [
            'email' => $pegawai->email,
            'password' => 'password',
        ]);
        $response->assertSessionHasErrors('login');

        $this->actingAs($pegawai)
            ->get(route('dashboard'))
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('login');
    }
}
