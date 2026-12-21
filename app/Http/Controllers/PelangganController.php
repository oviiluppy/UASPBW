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
        $edit = $request->filled('ubah') ? Pelanggan::find($request->input('ubah')) : null;

        return view('pelanggan.index', [
            'pelanggan' => Pelanggan::orderBy('nama')->paginate(10),
            'edit' => $edit,
            'formTerbuka' => $edit !== null || $request->boolean('tambah') || session()->has('errors'),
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
        $pelanggan = Pelanggan::create($this->validasi($request));

        return redirect()->route('pelanggan.index')
            ->with('ok', 'Pelanggan ' . $pelanggan->nama . ' ditambahkan.');
    }

    public function update(Request $request, Pelanggan $pelanggan)
    {
        $pelanggan->update($this->validasi($request));

        return redirect()->route('pelanggan.index')
            ->with('ok', 'Data ' . $pelanggan->nama . ' diperbarui.');
    }

    public function destroy(Pelanggan $pelanggan)
    {
        $nama = $pelanggan->nama;

        // Pelanggan yang sudah punya transaksi tidak dihapus, supaya riwayat dan laporan tetap lengkap.
        if ($pelanggan->transaksi()->exists()) {
            return redirect()->route('pelanggan.index')->withErrors([
                'pesan' => 'Pelanggan ' . $nama . ' tidak bisa dihapus karena sudah memiliki transaksi.',
            ]);
        }

        $pelanggan->delete();

        return redirect()->route('pelanggan.index')->with('ok', 'Pelanggan ' . $nama . ' dihapus.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'nama' => 'required|string|max:100',
            'no_telepon' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s]+$/'],
        ], [
            'nama.required' => 'Nama pelanggan wajib diisi.',
            'no_telepon.regex' => 'Nomor telepon hanya boleh berisi angka, spasi, + dan -.',
        ]);
    }
}