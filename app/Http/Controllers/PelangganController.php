<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    /**
     * Satu halaman untuk daftar + form.
     * ?ubah=ID  => form terisi data pelanggan itu
     * ?tambah=1 => form kosong (dipakai tombol "+ Tambah pelanggan" di ponsel)
     */
    public function index(Request $request)
    {
        $pemilik = $request->user()->isPemilik();
        $status = $pemilik
            ? ($request->validate(['status' => 'sometimes|in:aktif,nonaktif,semua'])['status'] ?? 'aktif')
            : 'aktif';

        $query = Pelanggan::with(['user', 'diubahOleh', 'transaksiDenganPencatat.user'])
            ->withCount('transaksi')
            ->orderBy('nama');

        if ($status !== 'semua') {
            $query->where('aktif', $status === 'aktif');
        }

        return view('pelanggan.index', [
            'pelanggan' => $query->get(),
            'status' => $status,
        ]);
    }

    // Route resource bawaan tetap ada, tetapi semuanya diarahkan ke halaman utama.
    public function create()
    {
        return redirect()->route('pelanggan.index', ['tambah' => 1]);
    }

    public function edit(Pelanggan $pelanggan)
    {
        return redirect()->route('pelanggan.index', ['ubah' => $pelanggan->id]);
    }

    public function store(Request $request)
    {
        $pelanggan = Pelanggan::create($this->validasi($request) + ['user_id' => $request->user()->id]);

        return redirect()->route('pelanggan.index')
            ->with('ok', 'Pelanggan '.$pelanggan->nama.' ditambahkan.');
    }

    public function update(Request $request, Pelanggan $pelanggan)
    {
        $pelanggan->update($this->validasi($request) + ['diubah_oleh_id' => $request->user()->id]);

        $status = $request->input('status');
        $parameterStatus = in_array($status, ['aktif', 'nonaktif', 'semua'], true) ? ['status' => $status] : [];

        return redirect()->route('pelanggan.index', $parameterStatus)
            ->with('ok', 'Data '.$pelanggan->nama.' diperbarui. Pemilik dapat melihat siapa yang terakhir mengubah data.');
    }

    public function destroy(Request $request, Pelanggan $pelanggan)
    {
        abort_unless($request->user()->isPemilik(), 403, 'Hanya pemilik usaha yang dapat menghapus pelanggan.');

        $nama = $pelanggan->nama;

        // Pelanggan yang sudah punya transaksi tidak dihapus, supaya riwayat dan laporan tetap lengkap.
        if ($pelanggan->transaksi()->exists()) {
            return redirect()->route('pelanggan.index')->withErrors([
                'pesan' => 'Pelanggan '.$nama.' tidak bisa dihapus karena sudah memiliki transaksi.',
            ]);
        }

        $pelanggan->delete();

        return redirect()->route('pelanggan.index')->with('ok', 'Pelanggan '.$nama.' dihapus.');
    }

    public function ubahStatus(Request $request, Pelanggan $pelanggan)
    {
        $data = $request->validate([
            'aktif' => 'required|boolean',
        ]);

        $pelanggan->update(['aktif' => $data['aktif']]);
        $status = $pelanggan->aktif ? 'diaktifkan kembali' : 'diarsipkan';

        return redirect()->route('pelanggan.index', ['status' => $pelanggan->aktif ? 'aktif' : 'nonaktif'])
            ->with('ok', 'Pelanggan '.$pelanggan->nama.' berhasil '.$status.'.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'nama' => 'required|string|max:100',
            'no_telepon' => ['nullable', 'string', 'regex:/^[0-9]{8,15}$/'],
            'alamat' => 'nullable|string|max:1000',
        ], [
            'nama.required' => 'Nama pelanggan wajib diisi.',
            'no_telepon.regex' => 'Nomor telepon harus berisi 8–15 digit angka, contoh 081234567890.',
            'alamat.max' => 'Alamat tidak boleh lebih dari 1000 karakter.',
        ]);
    }
}
