<div class="report-pagination noprint" data-paginasi-klien>
    <label>Baris per halaman
        <select data-jumlah-baris>
            <option value="2">2</option>
            <option value="10" selected>10</option>
            <option value="25">25</option>
            <option value="50">50</option>
        </select>
    </label>
    <span class="report-count" data-jumlah-ditampilkan aria-live="polite"></span>
    <button type="button" class="btn ghost" data-sebelumnya>Sebelumnya</button>
    <span data-info-halaman></span>
    <button type="button" class="btn ghost" data-berikutnya>Berikutnya</button>
</div>

<script>
(() => {
    function siapkanPaginasi(kontrol) {
        const kontainer = kontrol.closest('[data-paginasi-kontainer]');
        if (!kontainer) return;

        const tabel = [...kontainer.querySelectorAll('.only-d .page-row')];
        const ponsel = [...kontainer.querySelectorAll('.only-m .page-row')];
        const pilihan = kontrol.querySelector('[data-jumlah-baris]');
        const jumlahDitampilkan = kontrol.querySelector('[data-jumlah-ditampilkan]');
        const infoHalaman = kontrol.querySelector('[data-info-halaman]');
        const sebelumnya = kontrol.querySelector('[data-sebelumnya]');
        const berikutnya = kontrol.querySelector('[data-berikutnya]');
        const totalBaris = tabel.length;
        let halaman = 1;

        function tampilkan() {
            const perHalaman = Number(pilihan.value);
            const totalHalaman = Math.max(1, Math.ceil(totalBaris / perHalaman));
            halaman = Math.min(halaman, totalHalaman);

            [tabel, ponsel].forEach(daftar => daftar.forEach((baris, index) => {
                baris.classList.toggle('sembunyi', Math.floor(index / perHalaman) !== halaman - 1);
            }));

            const awal = totalBaris === 0 ? 0 : (halaman - 1) * perHalaman + 1;
            const akhir = Math.min(halaman * perHalaman, totalBaris);
            jumlahDitampilkan.textContent = `Menampilkan ${awal}–${akhir} dari ${totalBaris}`;
            infoHalaman.textContent = `Halaman ${halaman} dari ${totalHalaman}`;
            sebelumnya.disabled = halaman === 1;
            berikutnya.disabled = halaman === totalHalaman;
        }

        sebelumnya.addEventListener('click', () => { halaman--; tampilkan(); });
        berikutnya.addEventListener('click', () => { halaman++; tampilkan(); });
        pilihan.addEventListener('change', () => { halaman = 1; tampilkan(); });
        tampilkan();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('[data-paginasi-klien]').forEach(siapkanPaginasi);
        }, { once: true });
    } else {
        document.querySelectorAll('[data-paginasi-klien]').forEach(siapkanPaginasi);
    }
})();
</script>
