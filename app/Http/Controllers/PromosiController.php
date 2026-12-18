<?php

namespace App\Http\Controllers;

use App\Models\HargaTelur;
use App\Models\Promosi;
use App\Models\StokTelur;
use App\Support\Fmt;
use Illuminate\Http\Request;

class PromosiController extends Controller
{
    public function index()
    {
        return view('promosi.index', [
            'stok' => StokTelur::saldo(),
            'harga' => HargaTelur::berlaku(),
            'riwayat' => Promosi::orderByDesc('tanggal')->orderByDesc('id')->paginate(5),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'tambahan' => 'nullable|string|max:300',
        ]);

        $harga = HargaTelur::berlaku();
        if (! $harga) {
            return back()->withErrors(['pesan' => 'Belum ada harga telur yang berlaku. Minta pemilik mengatur harga dulu.']);
        }

        $stok = StokTelur::saldo();
        if ($stok <= 0) {
            return back()->withErrors(['pesan' => 'Stok telur sedang kosong, promosi tidak dibuat.']);
        }

        $teks = "Telur Ayam Kampung Segar!\n"
              . "Stok tersedia: " . Fmt::kg($stok) . "\n"
              . "Harga: " . Fmt::rp($harga->harga_per_kg) . " per kg\n"
              . "Pesan sekarang, selagi stok ada.";
        if (! empty($data['tambahan'])) {
            $teks .= "\n" . $data['tambahan'];
        }

        Promosi::create([
            'tanggal' => today(),
            'harga_telur_id' => $harga->id,
            'stok_kg' => $stok,
            'harga_per_kg' => $harga->harga_per_kg,
            'teks_promosi' => $teks,
        ]);

        return redirect()->route('promosi.index')->with('ok', 'Teks promosi dibuat.');
    }
}