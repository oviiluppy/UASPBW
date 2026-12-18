@extends('layouts.app')

@section('title', 'Data Pelanggan')
@section('subtitle', 'Kelola data pembeli')

@section('content')
<div class="cols">
    {{-- Form tambah / ubah (di ponsel hanya tampil saat menambah atau mengubah) --}}
    <div class="card form-pel {{ $formTerbuka ? 'open' : '' }}" id="form">
        <h2>Tambah / ubah pelanggan</h2>
        <form method="post" action="{{ $edit ? route('pelanggan.update', $edit) : route('pelanggan.store') }}">
            @csrf
            @if ($edit) @method('PUT') @endif
            <div class="f">
                <label for="nama">Nama</label>
                <input id="nama" type="text" name="nama" value="{{ old('nama', $edit->nama ?? '') }}" maxlength="100" placeholder="Contoh: Bu Rina" required @if ($formTerbuka) autofocus @endif>
                @error('nama')<div class="err-t">{{ $message }}</div>@enderror
            </div>
            <div class="f">
                <label for="telp">No. telepon</label>
                <input id="telp" type="text" name="no_telepon" value="{{ old('no_telepon', $edit->no_telepon ?? '') }}" maxlength="20" inputmode="tel" placeholder="Contoh: 0812-0000-0001">
                @error('no_telepon')<div class="err-t">{{ $message }}</div>@enderror
            </div>
            <div class="f">
                <label for="alamat">Alamat</label>
                <input id="alamat" type="text" name="alamat" value="{{ old('alamat', $edit->alamat ?? '') }}" maxlength="500" placeholder="Contoh: Subang Kota">
                @error('alamat')<div class="err-t">{{ $message }}</div>@enderror
            </div>
            <button type="submit" class="btn full">Simpan pelanggan</button>
            @if ($edit)
                <a href="{{ route('pelanggan.index') }}" class="btn ghost full" style="margin-top:10px">Batal</a>
            @endif
        </form>
    </div>

    {{-- Daftar pelanggan --}}
    <div>
        {{-- Tombol tambah (ponsel) --}}
        <a href="{{ route('pelanggan.index', ['tambah' => 1]) }}#form" class="btn full only-m" style="margin-bottom:16px">+ Tambah pelanggan</a>

        <div class="card">
            <div class="head-row">
                <h2>Daftar pelanggan</h2>
                <a href="{{ route('pelanggan.index', ['tambah' => 1]) }}#form" class="btn only-d">+ Tambah pelanggan</a>
            </div>

            {{-- Tabel (desktop) --}}
            <div class="tw only-d">
                <table>
                    <thead><tr><th>Nama</th><th>No. telepon</th><th>Alamat</th><th>Aksi</th></tr></thead>
                    <tbody>
                    @forelse ($pelanggan as $p)
                        <tr>
                            <td>@include('partials.nama', ['nama' => $p->nama])</td>
                            <td>{{ $p->no_telepon ?: '-' }}</td>
                            <td>{{ $p->alamat ?: '-' }}</td>
                            <td class="aksi">
                                <a href="{{ route('pelanggan.index', ['ubah' => $p->id]) }}#form">Ubah</a><i>·</i>
                                <form method="post" action="{{ route('pelanggan.destroy', $p) }}" onsubmit="return confirm({{ \Illuminate\Support\Js::from('Hapus pelanggan ' . $p->nama . '?') }})">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="hapus">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="empty">Belum ada pelanggan.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Daftar kartu (ponsel) --}}
            <div class="only-m">
                @forelse ($pelanggan as $p)
                    <div class="pel">
                        <b>{{ $p->nama }}</b>
                        <small>{{ $p->no_telepon ?: '-' }} · {{ $p->alamat ?: '-' }}</small>
                        <div class="aksi">
                            <a href="{{ route('pelanggan.index', ['ubah' => $p->id]) }}#form">Ubah</a>
                            <form method="post" action="{{ route('pelanggan.destroy', $p) }}" onsubmit="return confirm({{ \Illuminate\Support\Js::from('Hapus pelanggan ' . $p->nama . '?') }})">
                                @csrf @method('DELETE')
                                <button type="submit" class="hapus">Hapus</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="empty">Belum ada pelanggan.</div>
                @endforelse
            </div>

            {{ $pelanggan->links() }}
        </div>
    </div>
</div>
@endsection