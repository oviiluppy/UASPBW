@extends('layouts.app')

@section('title', 'Teks Promosi')
@section('subtitle', auth()->user()->isPemilik() ? 'Susun teks promosi otomatis' : 'Susun teks promosi siap salin untuk Story WhatsApp')

@section('content')
@php
    use App\Support\Fmt;

    // Teks promosi hanya bisa disusun kalau ada stok dan ada harga yang berlaku.
    $stokKosong = $stok <= 0;
    $belumAdaHarga = ! $harga;
    $bisaSusun = ! $stokKosong && ! $belumAdaHarga;
@endphp

@if ($stokKosong)
    <div class="alert err" role="alert">Stok telur kosong (0 kg), teks promosi tidak dapat disusun.</div>
@elseif ($belumAdaHarga)
    <div class="alert err" role="alert">Belum ada harga telur yang berlaku. Minta pemilik mengatur harga dulu.</div>
@endif

<div class="cols">
    {{-- Form susun teks --}}
    <div class="card">
        <h2>Susun teks promosi</h2>
        <form method="post" action="{{ route('promosi.store') }}">
            @csrf
            <div class="f">
                <label for="stok">Stok tersedia</label>
                <input id="stok" type="text" value="{{ Fmt::kg(max($stok, 0)) }}" readonly tabindex="-1">
            </div>
            <div class="f">
                <label for="harga">Harga berlaku</label>
                <input id="harga" type="text" value="{{ $harga ? Fmt::rp($harga->harga_per_kg) . ' / kg' : '-' }}" readonly tabindex="-1">
            </div>
            <div class="f">
                <label for="tambahan">Keterangan tambahan (opsional)</label>
                <input id="tambahan" type="text" name="tambahan" value="{{ old('tambahan') }}" maxlength="300" placeholder="Contoh: Bisa antar area Subang Kota">
                @error('tambahan')<div class="err-t">{{ $message }}</div>@enderror
            </div>
            <button type="submit" class="btn full" @disabled(! $bisaSusun)>Susun Teks Promosi</button>
        </form>

        @if ($riwayat->isNotEmpty())
            @php
                $promosiTerbaru = preg_replace('/^\s*🥚\s*/u', '', $riwayat->first()->teks_promosi);
            @endphp
            <div class="story-preview-wrap">
                @if (auth()->user()->isPemilik())
                    <form method="post" action="{{ route('promosi.foto.store') }}" enctype="multipart/form-data" class="story-photo-form">
                        @csrf
                        <label for="fotoPromosi">Foto telur untuk Story</label>
                        @if ($fotoPromosi)
                            <small class="hint">Foto saat ini akan digunakan pada gambar yang diunduh.</small>
                        @else
                            <small class="hint">Belum ada foto khusus. Ilustrasi telur bawaan akan digunakan.</small>
                        @endif
                        <input id="fotoPromosi" type="file" name="foto_promosi" accept="image/jpeg,image/png,image/webp">
                        <div class="story-photo-actions">
                            <button type="submit" class="btn sm">Ganti Foto</button>
                        </div>
                        @error('foto_promosi')<div class="err-t">{{ $message }}</div>@enderror
                    </form>
                    @if ($fotoPromosi)
                        <form method="post" action="{{ route('promosi.foto.destroy') }}" class="story-photo-delete">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn sm ghost">Hapus Foto</button>
                        </form>
                    @endif
                @endif

                <h3>Preview Story WhatsApp</h3>
                <div class="story-preview" id="storyPreview">
                    <div class="story-brand">TELUR KAMPUNG</div>
                    @if ($fotoPromosi)
                        <img class="story-photo" src="{{ asset('storage/'.$fotoPromosi) }}" alt="Foto telur untuk promosi">
                    @else
                        <div class="story-egg" aria-hidden="true"></div>
                    @endif
                    <div class="story-stock">
                        <small>STOK TERSEDIA</small>
                        <strong>{{ Fmt::kg($riwayat->first()->stok_kg) }}</strong>
                    </div>
                    <div class="story-price">
                        <small>HARGA</small>
                        <strong>{{ Fmt::rp($riwayat->first()->harga_per_kg) }} / kg</strong>
                    </div>
                    <div class="story-fresh">Fresh dipanen hari ini • Siap antar</div>
                </div>

                <div class="wa-recipient">
                    <label>Kirim ke pelanggan terdaftar</label>
                    <div class="wa-pelanggan-list">
                        @if ($pelanggan->isNotEmpty())
                            <label class="wa-pelanggan-item wa-pilih-semua">
                                <input type="checkbox" id="pilihSemuaPelanggan">
                                <span><b>Pilih semua pelanggan</b><small>{{ $pelanggan->count() }} nomor</small></span>
                            </label>
                        @endif
                        @forelse ($pelanggan as $p)
                            <label class="wa-pelanggan-item">
                                <input type="checkbox" class="wa-pelanggan-check" value="{{ preg_replace('/[^0-9]/', '', $p->no_telepon) }}" data-nama="{{ $p->nama }}">
                                <span><b>{{ $p->nama }}</b><small>{{ $p->no_telepon }}</small></span>
                            </label>
                        @empty
                            <small class="hint">Belum ada pelanggan aktif dengan nomor WhatsApp.</small>
                        @endforelse
                    </div>
                    <label for="nomorWaBaru">Atau nomor WA baru (belum terdaftar)</label>
                    <input id="nomorWaBaru" type="tel" inputmode="numeric" pattern="[0-9]*" maxlength="15" autocomplete="tel" placeholder="Contoh: 081234567890">
                </div>

                <textarea id="teksPromosiTerbaru" hidden>{{ $promosiTerbaru }}</textarea>
                <div class="story-actions">
                    <button type="button" class="btn sm" id="unduhPromosi">Unduh Gambar</button>
                    <button type="button" class="btn sm ghost" id="salinPromosi">Salin Teks</button>
                    <button type="button" class="btn sm wa-button" id="bagikanWa" disabled>Kirim ke 0 nomor</button>
                </div>
                <small class="hint wa-hint">Pesan dibuka satu nomor pada satu waktu. Nomor baru tidak dapat diperiksa status WhatsApp-nya otomatis.</small>
                <div id="daftarWaSelanjutnya" class="wa-next-list" hidden></div>
            </div>
        @endif
    </div>

    {{-- Riwayat teks promosi --}}
    <div class="card">
        <div class="head-row">
            <h2>Riwayat teks promosi</h2>
            @if (auth()->user()->isPemilik() && $riwayat->isNotEmpty())
                <button type="button" class="btn danger-outline sm" data-dialog-open="hapusSemuaPromosiDialog">Hapus Semua Riwayat</button>
            @endif
        </div>

        @forelse ($riwayat as $r)
            <div class="rp">
                <div class="meta">
                    <span>
                        {{ Fmt::tgl($r->tanggal) }} · Stok {{ Fmt::kg($r->stok_kg) }} · {{ Fmt::rp($r->harga_per_kg) }}/kg
                        @if ($loop->first && $riwayat->currentPage() === 1)<span class="badge baru">Terbaru</span>@endif
                    </span>
                    @if (auth()->user()->isPemilik())
                        <button type="button" class="promotion-delete-button" data-dialog-open="hapusPromosiDialog-{{ $r->id }}" aria-label="Hapus promosi tanggal {{ Fmt::tgl($r->tanggal) }}" title="Hapus riwayat ini">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M3 6h18M8 6V4h8v2m3 0-1 14H6L5 6m4 4v6m6-6v6"/>
                            </svg>
                        </button>
                    @endif
                </div>
                @php
                    $teksPromo = preg_replace('/^\s*🥚\s*/u', '', $r->teks_promosi);
                @endphp
                <div class="promo" id="teks-{{ $r->id }}"><span class="egg-icon" aria-hidden="true"></span>{{ $teksPromo }}</div>
                <button type="button" class="btn salin" data-target="teks-{{ $r->id }}">Salin Teks Story WA</button>
            </div>
        @empty
            <div class="empty">Belum ada teks promosi. Isi keterangan tambahan (jika perlu), lalu klik "Susun Teks Promosi".</div>
        @endforelse

        {{ $riwayat->links() }}
    </div>
</div>

@if (auth()->user()->isPemilik())
    @if ($riwayat->isNotEmpty())
        <dialog class="app-modal confirm-modal" id="hapusSemuaPromosiDialog" aria-labelledby="hapusSemuaPromosiTitle">
            <div class="modal-heading">
                <div>
                    <h2 id="hapusSemuaPromosiTitle">Hapus Semua Riwayat Promosi?</h2>
                    <p>{{ $riwayat->total() }} riwayat promosi</p>
                </div>
                <button type="button" class="modal-close" data-dialog-close aria-label="Tutup">×</button>
            </div>
            <p>Semua teks promosi yang tersimpan akan dihapus permanen. Foto promosi dan data pelanggan tidak terpengaruh. Tindakan ini tidak dapat dibatalkan.</p>
            <form method="post" action="{{ route('promosi.riwayat.destroy') }}">
                @csrf
                @method('DELETE')
                <div class="modal-actions">
                    <button type="button" class="btn ghost" data-dialog-close>Batal</button>
                    <button type="submit" class="btn danger-button">Ya, Hapus Semua</button>
                </div>
            </form>
        </dialog>
    @endif

    @foreach ($riwayat as $r)
        <dialog class="app-modal confirm-modal" id="hapusPromosiDialog-{{ $r->id }}" aria-labelledby="hapusPromosiTitle-{{ $r->id }}">
            <div class="modal-heading">
                <div>
                    <h2 id="hapusPromosiTitle-{{ $r->id }}">Hapus Riwayat Promosi?</h2>
                    <p>{{ Fmt::tgl($r->tanggal) }} · {{ Fmt::rp($r->harga_per_kg) }}/kg</p>
                </div>
                <button type="button" class="modal-close" data-dialog-close aria-label="Tutup">×</button>
            </div>
            <p>Riwayat promosi ini akan dihapus permanen. Foto promosi dan riwayat lainnya tetap tersimpan.</p>
            <form method="post" action="{{ route('promosi.destroy', $r) }}">
                @csrf
                @method('DELETE')
                <div class="modal-actions">
                    <button type="button" class="btn ghost" data-dialog-close>Batal</button>
                    <button type="submit" class="btn danger-button">Ya, Hapus</button>
                </div>
            </form>
        </dialog>
    @endforeach
@endif

<script>
(function () {
    document.querySelectorAll('[data-dialog-open]').forEach(function (button) {
        button.addEventListener('click', function () {
            var dialog = document.getElementById(button.dataset.dialogOpen);
            if (dialog) dialog.showModal();
        });
    });

    document.querySelectorAll('dialog [data-dialog-close]').forEach(function (button) {
        button.addEventListener('click', function () {
            button.closest('dialog').close();
        });
    });

    document.querySelectorAll('dialog.app-modal').forEach(function (dialog) {
        dialog.addEventListener('click', function (event) {
            if (event.target === dialog) dialog.close();
        });
    });

    // Salin teks promosi ke clipboard (dengan cadangan untuk browser/alamat non-HTTPS).
    function salin(teks) {
        if (navigator.clipboard && window.isSecureContext) {
            return navigator.clipboard.writeText(teks);
        }
        return new Promise(function (ok, gagal) {
            var t = document.createElement('textarea');
            t.value = teks;
            t.style.position = 'fixed';
            t.style.opacity = '0';
            document.body.appendChild(t);
            t.select();
            try { document.execCommand('copy') ? ok() : gagal(); } catch (e) { gagal(e); }
            document.body.removeChild(t);
        });
    }

    document.querySelectorAll('.salin').forEach(function (tombol) {
        var asli = tombol.textContent;
        tombol.addEventListener('click', function () {
            var teks = document.getElementById(tombol.dataset.target).textContent.trim();
            salin(teks).then(function () {
                tombol.textContent = 'Tersalin ✓';
            }).catch(function () {
                tombol.textContent = 'Gagal menyalin, salin manual';
            }).finally(function () {
                setTimeout(function () { tombol.textContent = asli; }, 2000);
            });
        });
    });
})();
</script>

@if ($riwayat->isNotEmpty())
<script>
(function () {
    var teks = document.getElementById('teksPromosiTerbaru').value.trim();
    var stok = @json(Fmt::kg($riwayat->first()->stok_kg));
    var harga = @json(Fmt::rp($riwayat->first()->harga_per_kg));
    var fotoPromosi = @json($fotoPromosi ? asset('storage/'.$fotoPromosi) : null);

    function salin(teks) {
        if (navigator.clipboard && window.isSecureContext) {
            return navigator.clipboard.writeText(teks);
        }
        return new Promise(function (ok, gagal) {
            var area = document.createElement('textarea');
            area.value = teks;
            area.style.position = 'fixed';
            area.style.opacity = '0';
            document.body.appendChild(area);
            area.select();
            try { document.execCommand('copy') ? ok() : gagal(); } catch (e) { gagal(e); }
            document.body.removeChild(area);
        });
    }

    async function muatGambar(url) {
        return new Promise(function (resolve, reject) {
            var img = new Image();
            img.onload = function () { resolve(img); };
            img.onerror = reject;
            img.src = url;
        });
    }

    async function buatCanvas() {
        var canvas = document.createElement('canvas');
        canvas.width = 1080;
        canvas.height = 1920;
        var ctx = canvas.getContext('2d');

        ctx.fillStyle = '#FEF3C7';
        ctx.fillRect(0, 0, 1080, 1920);
        ctx.fillStyle = '#FFFFFF';
        ctx.fillRect(70, 70, 940, 1780);

        ctx.fillStyle = '#713F12';
        ctx.textAlign = 'center';
        ctx.font = '800 78px Arial';
        ctx.fillText('TELUR KAMPUNG', 540, 235);
        ctx.font = '700 48px Arial';
        ctx.fillStyle = '#A16207';
        ctx.fillText('FRESH & ASLI', 540, 310);

        if (fotoPromosi) {
            try {
                var foto = await muatGambar(fotoPromosi);
                var rasioFoto = foto.width / foto.height;
                var kotakW = 620;
                var kotakH = 620;
                var drawW = kotakW;
                var drawH = kotakH;
                if (rasioFoto > 1) drawH = kotakW / rasioFoto;
                else drawW = kotakH * rasioFoto;
                ctx.save();
                ctx.beginPath();
                ctx.roundRect(230, 380, kotakW, kotakH, 44);
                ctx.clip();
                ctx.drawImage(foto, 230 + (kotakW - drawW) / 2, 380 + (kotakH - drawH) / 2, drawW, drawH);
                ctx.restore();
            } catch (error) {
                fotoPromosi = null;
            }
        }
        if (!fotoPromosi) {
            ctx.save();
            ctx.translate(540, 690);
            ctx.fillStyle = '#EAB308';
            ctx.beginPath();
            ctx.ellipse(0, 0, 205, 270, 0, 0, Math.PI * 2);
            ctx.fill();
            ctx.strokeStyle = '#CA8A04';
            ctx.lineWidth = 12;
            ctx.stroke();
            ctx.fillStyle = '#FEF9C3';
            ctx.beginPath();
            ctx.ellipse(-35, -70, 90, 125, -0.45, 0, Math.PI * 2);
            ctx.fill();
            ctx.restore();
        }

        ctx.fillStyle = '#713F12';
        ctx.font = '700 38px Arial';
        ctx.fillText('STOK TERSEDIA', 540, 1040);
        ctx.font = '800 92px Arial';
        ctx.fillText(stok, 540, 1140);

        ctx.fillStyle = '#FACC15';
        ctx.beginPath();
        ctx.roundRect(190, 1220, 700, 260, 40);
        ctx.fill();
        ctx.fillStyle = '#713F12';
        ctx.font = '700 38px Arial';
        ctx.fillText('HARGA', 540, 1305);
        ctx.font = '800 64px Arial';
        ctx.fillText(harga + ' / kg', 540, 1405);

        ctx.fillStyle = '#166534';
        ctx.font = '700 42px Arial';
        ctx.fillText('Fresh dipanen hari ini • Siap antar', 540, 1580);
        ctx.fillStyle = '#16A34A';
        ctx.beginPath();
        ctx.roundRect(250, 1660, 580, 110, 55);
        ctx.fill();
        ctx.fillStyle = '#FFFFFF';
        ctx.font = '800 44px Arial';
        ctx.fillText('PESAN SEKARANG', 540, 1735);

        return canvas;
    }

    async function buatFileGambar() {
        var canvas = await buatCanvas();
        return new Promise(function (resolve, reject) {
            canvas.toBlob(function (blob) {
                if (blob) resolve(new File([blob], 'promosi-telur-kampung.png', {type: 'image/png'}));
                else reject(new Error('Gagal membuat gambar'));
            }, 'image/png');
        });
    }

    document.getElementById('unduhPromosi').addEventListener('click', async function () {
        var canvas = await buatCanvas();
        var link = document.createElement('a');
        link.download = 'promosi-telur-kampung.png';
        link.href = canvas.toDataURL('image/png');
        link.click();
    });

    document.getElementById('salinPromosi').addEventListener('click', function () {
        var tombol = this;
        var asli = tombol.textContent;
        salin(teks).then(function () {
            tombol.textContent = 'Tersalin ✓';
        }).catch(function () {
            tombol.textContent = 'Gagal menyalin';
        }).finally(function () {
            setTimeout(function () { tombol.textContent = asli; }, 2000);
        });
    });

    function normalisasiNomor(nomor) {
        nomor = (nomor || '').replace(/[^0-9]/g, '');
        if (nomor.startsWith('0')) return '62' + nomor.slice(1);
        if (!nomor.startsWith('62')) return '62' + nomor;
        return nomor;
    }

    function penerimaWa() {
        var penerima = [];
        document.querySelectorAll('.wa-pelanggan-check:checked').forEach(function (check) {
            penerima.push({nama: check.dataset.nama, nomor: normalisasiNomor(check.value)});
        });

        var baru = normalisasiNomor(document.getElementById('nomorWaBaru').value);
        if (baru.length >= 10 && !penerima.some(function (p) { return p.nomor === baru; })) {
            penerima.push({nama: 'Nomor baru', nomor: baru});
        }
        return penerima;
    }

    var tombolKirim = document.getElementById('bagikanWa');
    function perbaruiTombolWa() {
        var jumlah = penerimaWa().length;
        tombolKirim.disabled = jumlah === 0;
        tombolKirim.textContent = 'Kirim ke ' + jumlah + ' nomor' + (jumlah === 1 ? '' : '');
    }

    var cekPelanggan = Array.from(document.querySelectorAll('.wa-pelanggan-check'));
    var pilihSemua = document.getElementById('pilihSemuaPelanggan');

    cekPelanggan.forEach(function (check) {
        check.addEventListener('change', function () {
            if (pilihSemua) {
                var jumlahDipilih = document.querySelectorAll('.wa-pelanggan-check:checked').length;
                pilihSemua.checked = jumlahDipilih === cekPelanggan.length;
                pilihSemua.indeterminate = jumlahDipilih > 0 && jumlahDipilih < cekPelanggan.length;
            }
            perbaruiTombolWa();
        });
    });

    if (pilihSemua) {
        pilihSemua.addEventListener('change', function () {
            cekPelanggan.forEach(function (check) {
                check.checked = pilihSemua.checked;
            });
            pilihSemua.indeterminate = false;
            perbaruiTombolWa();
        });
    }

    var inputNomorBaru = document.getElementById('nomorWaBaru');
    inputNomorBaru.addEventListener('input', function () {
        var angkaSaja = inputNomorBaru.value.replace(/\D/g, '').slice(0, 15);
        if (inputNomorBaru.value !== angkaSaja) inputNomorBaru.value = angkaSaja;
        perbaruiTombolWa();
    });
    perbaruiTombolWa();

    tombolKirim.addEventListener('click', async function () {
        var penerima = penerimaWa();
        if (!penerima.length) return;

        try {
            await salin(teks);

            var daftar = document.getElementById('daftarWaSelanjutnya');
            daftar.innerHTML = '';
            daftar.hidden = penerima.length < 2;

            penerima.slice(1).forEach(function (p, index) {
                var url = 'https://wa.me/' + p.nomor + '?text=' + encodeURIComponent(teks);
                var link = document.createElement('a');
                link.href = url;
                link.target = '_blank';
                link.rel = 'noopener';
                link.textContent = (index + 2) + '. ' + p.nama + ' — ' + p.nomor;
                daftar.appendChild(link);
            });

            window.open('https://wa.me/' + penerima[0].nomor + '?text=' + encodeURIComponent(teks), '_blank', 'noopener');

            if (penerima.length > 1) {
                daftar.hidden = false;
                daftar.scrollIntoView({behavior: 'smooth', block: 'nearest'});
            }
        } catch (error) {
            tombolKirim.textContent = 'Gagal menyalin teks';
            setTimeout(perbaruiTombolWa, 2000);
        }
    });
})();
</script>
@endif
@endsection