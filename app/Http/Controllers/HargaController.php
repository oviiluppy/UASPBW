<?php

namespace App\Http\Controllers;

use App\Models\HargaTelur;
use App\Support\Fmt;
use Illuminate\Http\Request;

class HargaController extends Controller
{
    public function index()
    {
        return view('harga.index', [
            'berlaku' => HargaTelur::berlaku(),
            'riwayat' => HargaTelur::orderByDesc('berlaku_mulai')->orderByDesc('id')->paginate(10),
        ]);
    }

    public function store(Request $request)
    {
        // "25.000" menjadi "25000"
        $request->merge([
            'harga_per_kg' => str_replace('.', '', (string) $request->input('harga_per_kg')),
        ]);

        $aturan = ['required', 'integer', 'min:1', 'max:9999999999'];

        if ($berlaku = HargaTelur::berlaku()) {
            $now = (int) $berlaku->harga_per_kg;
            $aturan[] = 'between:' . intdiv($now, 2) . ',' . ($now * 2);
        }

        $data = $request->validate([
            'harga_per_kg' => $aturan,
            'berlaku_mulai' => 'required|date|after_or_equal:today',
            'keterangan' => 'nullable|string|max:255',
        ], [
            'harga_per_kg.required' => 'Harga baru wajib diisi.',
            'harga_per_kg.integer' => 'Harga harus berupa angka bulat.',
            'harga_per_kg.min' => 'Harga minimal Rp 1.',
            'harga_per_kg.between' => 'Harga di luar batas wajar (Rp :min sampai Rp :max). Cek jumlah nolnya.',
            'berlaku_mulai.required' => 'Tanggal berlaku wajib diisi.',
            'berlaku_mulai.after_or_equal' => 'Tanggal berlaku tidak boleh sebelum hari ini.',
        ]);

        $harga = HargaTelur::create($data);

        return redirect()->route('harga.index')
            ->with('ok', 'Harga ' . Fmt::rp($harga->harga_per_kg) . '/kg berlaku mulai ' . Fmt::tglPendek($harga->berlaku_mulai) . '.');
    }
}