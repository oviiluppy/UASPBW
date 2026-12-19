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
        ], [
            'tambahan.max' => 'Keterangan tambahan maksimal 300 karakter.',
        ]);

        $harga = HargaTelur::berlaku();
        if (! $harga) {
            return back()->withErrors(['pesan' => 'Belum ada harga telur yang berlaku. Minta pemilik mengatur harga dulu.']);
        }

        $stok = StokTelur::saldo();
        if ($stok <= 0) {
            return back()->withErrors(['pesan' => 'Stok telur kosong (0 kg), teks promosi tidak dapat disusun.']);
        }

        // Teks siap salin untuk Story WhatsApp (format sesuai desain).
        $baris = [
            '🥚 TELUR AYAM KAMPUNG ASLI FRESH!',
            '',
            'Baru dipanen langsung dari peternakan kami di Subang.',
            '✅ Stok tersedia: ' . Fmt::kg($stok),
            '💰 Harga: ' . Fmt::rp($harga->harga_per_kg) . ' / kg',
        ];

        $tambahan = trim((string) ($data['tambahan'] ?? ''));
        if ($tambahan !== '') {
            $baris[] = '🚚 ' . $tambahan;
        }

        $baris[] = '';
        $baris[] = 'Bisa beli eceran maupun partai besar. Yuk pesan sekarang sebelum kehabisan! Hubungi kami via telepon/WA.';

        Promosi::create([
            'tanggal' => today(),
            'harga_telur_id' => $harga->id,
            'stok_kg' => $stok,
            'harga_per_kg' => $harga->harga_per_kg,
            'teks_promosi' => implode("\n", $baris),
        ]);

        return redirect()->route('promosi.index')->with('ok', 'Teks promosi berhasil disusun.');
    }
}