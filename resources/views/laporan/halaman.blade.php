<div id="navHalaman" class="noprint" style="display:flex; flex-wrap:wrap; justify-content:flex-end; align-items:center; gap:12px; margin-top:16px">
    <label style="margin-right:auto">Baris per halaman
        <select id="jumlahBaris">
            <option value="2">2</option>
            <option value="10" selected>10</option>
            <option value="25">25</option>
            <option value="50">50</option>
        </select>
    </label>
    <button type="button" class="btn ghost" id="sebelumnya">Sebelumnya</button>
    <span id="infoHalaman"></span>
    <button type="button" class="btn ghost" id="berikutnya">Berikutnya</button>
</div>

{{-- Baris hanya disembunyikan di layar, jadi saat dicetak semua data tetap ikut --}}
<style>
    @media screen {
        .sembunyi { display: none !important; }
    }
</style>

<script>
(() => {
    const pilihan = document.getElementById('jumlahBaris');
    const tabel = [...document.querySelectorAll('.tw tbody tr')];
    const ponsel = [...document.querySelectorAll('.card .only-m > .li')];
    const sebelum = document.getElementById('sebelumnya');
    const sesudah = document.getElementById('berikutnya');
    let halaman = 1;

    function tampilkan() {
        const perHalaman = Number(pilihan.value);
        const total = Math.max(1, Math.ceil(tabel.length / perHalaman));
        [tabel, ponsel].forEach(daftar => daftar.forEach((baris, i) => {
            baris.classList.toggle('sembunyi', Math.floor(i / perHalaman) !== halaman - 1);
        }));
        document.getElementById('infoHalaman').textContent = `Halaman ${halaman} dari ${total}`;
        sebelum.disabled = halaman === 1;
        sesudah.disabled = halaman === total;
    }

    sebelum.addEventListener('click', () => { halaman--; tampilkan(); });
    sesudah.addEventListener('click', () => { halaman++; tampilkan(); });
    pilihan.addEventListener('change', () => { halaman = 1; tampilkan(); });
    tampilkan();
})();
</script>