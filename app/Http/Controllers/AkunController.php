<?php

namespace App\Http\Controllers;

use App\Models\PengaturanAplikasi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class AkunController extends Controller
{
    public function profil(Request $request)
    {
        return view('profil.index', [
            'user' => $request->user(),
            'logoUsaha' => PengaturanAplikasi::where('kunci', 'logo_usaha')->value('nilai'),
            'batasMinimumStok' => (float) (PengaturanAplikasi::where('kunci', 'batas_minimum_stok')->value('nilai') ?? 20),
        ]);
    }

    public function simpanProfil(Request $request)
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'no_telepon' => ['nullable', 'string', 'regex:/^[0-9]{8,15}$/'],
            'password' => 'nullable|string|min:8|confirmed',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'logo' => $user->isPemilik() ? 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048' : 'prohibited',
            'batas_minimum_stok' => $user->isPemilik() ? 'required|numeric|min:0|max:999999' : 'prohibited',
            'hapus_foto' => 'nullable|boolean',
        ], [
            'no_telepon.regex' => 'Nomor HP harus berisi 8–15 digit angka, contoh 081234567890.',
            'foto.image' => 'Foto profil harus berupa gambar.',
            'foto.mimes' => 'Foto profil harus berformat JPG, PNG, atau WebP.',
            'foto.max' => 'Ukuran foto profil maksimal 2 MB.',
            'logo.image' => 'Logo usaha harus berupa gambar.',
            'logo.mimes' => 'Logo usaha harus berformat JPG, PNG, atau WebP.',
            'logo.max' => 'Ukuran logo usaha maksimal 2 MB.',
            'batas_minimum_stok.required' => 'Batas minimum stok wajib diisi.',
            'batas_minimum_stok.numeric' => 'Batas minimum stok harus berupa angka.',
            'batas_minimum_stok.min' => 'Batas minimum stok tidak boleh kurang dari 0 kg.',
            'batas_minimum_stok.max' => 'Batas minimum stok maksimal 999.999 kg.',
        ]);

        $batasMinimumStok = $user->isPemilik() ? $data['batas_minimum_stok'] : null;
        $fotoBaru = null;
        $logoBaru = null;
        $hapusFoto = $request->boolean('hapus_foto') && ! $request->hasFile('foto');
        $fotoLama = $user->foto_path;
        $logoLama = PengaturanAplikasi::where('kunci', 'logo_usaha')->value('nilai');

        if ($request->hasFile('foto')) {
            $fotoBaru = $request->file('foto')->storePublicly('foto-pengguna', 'public');
            if (! $fotoBaru) {
                throw new RuntimeException('Foto profil gagal disimpan.');
            }
            $data['foto_path'] = $fotoBaru;
        } elseif ($hapusFoto) {
            $data['foto_path'] = null;
        }

        if ($user->isPemilik() && $request->hasFile('logo')) {
            $logoBaru = $request->file('logo')->storePublicly('logo-usaha', 'public');
            if (! $logoBaru) {
                throw new RuntimeException('Logo usaha gagal disimpan.');
            }
        }

        unset($data['foto'], $data['logo'], $data['hapus_foto'], $data['batas_minimum_stok']);
        if (empty($data['password'])) {
            unset($data['password']);
        } else {
            $data['password'] = Hash::make($data['password']);
        }

        DB::transaction(function () use ($user, $data, $logoBaru, $batasMinimumStok) {
            $user->update($data);

            if ($batasMinimumStok !== null) {
                PengaturanAplikasi::updateOrCreate(
                    ['kunci' => 'batas_minimum_stok'],
                    ['nilai' => $batasMinimumStok]
                );
            }

            if ($logoBaru) {
                PengaturanAplikasi::updateOrCreate(
                    ['kunci' => 'logo_usaha'],
                    ['nilai' => $logoBaru]
                );
            }
        });

        if (($fotoBaru || $hapusFoto) && $fotoLama) {
            Storage::disk('public')->delete($fotoLama);
        }
        if ($logoBaru && $logoLama) {
            Storage::disk('public')->delete($logoLama);
        }

        return redirect()->route('profil.index')->with('ok', 'Profil berhasil diperbarui.');
    }

    public function pegawai(Request $request)
    {
        $status = $request->validate([
            'status' => 'sometimes|in:aktif,nonaktif,semua',
        ])['status'] ?? 'aktif';
        $query = User::whereIn('role', ['pemilik', 'pemasaran']);

        if ($status !== 'semua') {
            $query->where('aktif', $status === 'aktif');
        }

        $akun = $query->orderBy('name')->get();
        $akunPemilik = $akun->where('role', 'pemilik');
        $pegawai = $akun->where('role', 'pemasaran');

        return view('pegawai.index', compact('akunPemilik', 'pegawai', 'status'));
    }

    public function tambahPegawai(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'no_telepon' => ['nullable', 'string', 'regex:/^[0-9]{8,15}$/'],
            'password' => 'required|string|min:8|confirmed',
        ], [
            'no_telepon.regex' => 'Nomor HP harus berisi 8–15 digit angka, contoh 081234567890.',
        ]);
        $data['role'] = 'pemasaran';
        $data['password'] = Hash::make($data['password']);

        User::create($data);

        return redirect()->route('pegawai.index')->with('ok', 'Akun pegawai berhasil ditambahkan.');
    }

    public function resetSandi(Request $request, User $user)
    {
        abort_unless($user->role === 'pemasaran', 404);
        $data = $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user->update(['password' => Hash::make($data['password'])]);

        return redirect()->route('pegawai.index')->with('ok', 'Kata sandi ' . $user->name . ' berhasil direset.');
    }

    public function ubahStatusPegawai(Request $request, User $user)
    {
        abort_unless($user->role === 'pemasaran', 404);

        $data = $request->validate([
            'aktif' => 'required|boolean',
        ]);

        $user->update(['aktif' => $data['aktif']]);
        $status = $user->aktif ? 'diaktifkan kembali' : 'diarsipkan';
        $filter = $user->aktif ? 'aktif' : 'nonaktif';

        return redirect()->route('pegawai.index', ['status' => $filter])
            ->with('ok', 'Akun '.$user->name.' berhasil '.$status.'. Riwayat transaksi tetap tersimpan.');
    }
}
