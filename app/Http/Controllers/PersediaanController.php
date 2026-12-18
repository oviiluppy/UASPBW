<?php

namespace App\Http\Controllers;

use App\Models\StokTelur;
use App\Support\Fmt;
use Illuminate\Http\Request;

class PersediaanController extends Controller
{
    public function index()
    {
        // Stok akhir setelah tiap pergerakan (saldo berjalan, urut dari yang terlama).
        $saldo = 0.0;
        $stokAkhir = [];
        foreach (StokTelur::orderBy('tanggal')->orderBy('id')->get(['id', 'jenis', 'jumlah_kg']) as $s) {
            $saldo += $s->jenis === 'masuk' ? (float) $s->jumlah_kg : -(float) $s->jumlah_kg;
            $stokAkhir[$s->id] = round($saldo, 2);
        }

        return view('persediaan.index', [
            'stok' => StokTelur::saldo(),
            'riwayat' => StokTelur::with('transaksi.pelanggan')
                ->orderByDesc('tanggal')->orderByDesc('id')->paginate(10),
            'stokAkhir' => $stokAkhir,
        ]);
    }

    /** Stok masuk, misalnya hasil panen. */
    public function store(Request $request)
    {
        $data = $request->validateWithBag('masuk', [
            'tanggal' => 'required|date|before_or_equal:today',
            'jumlah_kg' => 'required|numeric|min:0.01|max:99999',
            'keterangan' => 'nullable|string|max:255',
        ], [
            'tanggal.required' => 'Tanggal wajib diisi.',
            'tanggal.before_or_equal' => 'Tanggal tidak boleh lebih dari hari ini.',
            'jumlah_kg.required' => 'Jumlah (kg) wajib diisi.',
            'jumlah_kg.numeric' => 'Jumlah harus berupa angka.',
            'jumlah_kg.min' => 'Jumlah minimal 0,01 kg.',
        ]);

        StokTelur::create([
            'tanggal' => $data['tanggal'],
            'jenis' => 'masuk',
            'jumlah_kg' => $data['jumlah_kg'],
            'keterangan' => $data['keterangan'] ?: 'Stok masuk',
        ]);

        return redirect()->route('persediaan.index')
            ->with('ok', 'Stok masuk ' . Fmt::kg($data['jumlah_kg']) . ' dicatat.');
    }

    /** Stok keluar di luar penjualan, misalnya pecah, rusak, atau busuk. */
    public function kurangi(Request $request)
    {
        $data = $request->validateWithBag('kurangi', [
            'tanggal' => 'required|date|before_or_equal:today',
            'jumlah_kg' => 'required|numeric|min:0.01|max:99999',
            'keterangan' => 'required|string|max:255',
        ], [
            'tanggal.required' => 'Tanggal wajib diisi.',
            'tanggal.before_or_equal' => 'Tanggal tidak boleh lebih dari hari ini.',
            'jumlah_kg.required' => 'Jumlah (kg) wajib diisi.',
            'jumlah_kg.numeric' => 'Jumlah harus berupa angka.',
            'jumlah_kg.min' => 'Jumlah minimal 0,01 kg.',
            'keterangan.required' => 'Alasan wajib diisi, misalnya telur pecah.',
        ]);

        $saldo = StokTelur::saldo();
        if ($saldo < (float) $data['jumlah_kg']) {
            return back()->withInput()->withErrors([
                'pesan' => 'Stok tidak cukup. Stok tersedia: ' . Fmt::kg($saldo) . '.',
            ]);
        }

        StokTelur::create([
            'tanggal' => $data['tanggal'],
            'jenis' => 'keluar',
            'jumlah_kg' => $data['jumlah_kg'],
            'keterangan' => $data['keterangan'],
        ]);

        return redirect()->route('persediaan.index')
            ->with('ok', 'Stok keluar ' . Fmt::kg($data['jumlah_kg']) . ' dicatat.');
    }
}