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
        $data = $request->validate([
            'harga_per_kg' => 'required|numeric|min:1|max:9999999999',
            'berlaku_mulai' => 'required|date|after_or_equal:today',
            'keterangan' => 'nullable|string|max:255',
        ], [
            'harga_per_kg.required' => 'Harga baru wajib diisi.',
            'harga_per_kg.numeric' => 'Harga harus berupa angka.',
            'harga_per_kg.min' => 'Harga minimal Rp 1.',
            'berlaku_mulai.required' => 'Tanggal berlaku wajib diisi.',
            'berlaku_mulai.after_or_equal' => 'Tanggal berlaku tidak boleh sebelum hari ini.',
        ]);

        $harga = HargaTelur::create($data);

        return redirect()->route('harga.index')
            ->with('ok', 'Harga ' . Fmt::rp($harga->harga_per_kg) . '/kg berlaku mulai ' . Fmt::tglPendek($harga->berlaku_mulai) . '.');
    }
}