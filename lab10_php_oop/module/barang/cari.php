<?php
// module/barang/cari.php - pencarian dan pagination barang dengan Fetch (Praktikum 13)
$judul = "Cari Barang";
?>
<h2>Cari Barang</h2>
<p class="keterangan">Hasil pencarian diambil dari <code>api/barang-list.php</code> tanpa memuat ulang halaman.</p>

<div class="filter-api">
    <label for="keyword">Cari barang</label>
    <input type="search" id="keyword" placeholder="Ketik nama atau kategori..." autocomplete="off" maxlength="50">

    <label for="per-page">Tampilkan</label>
    <select id="per-page">
        <option value="5">5</option>
        <option value="10" selected>10</option>
        <option value="20">20</option>
    </select>

    <label for="urut">Urutkan</label>
    <select id="urut">
        <option value="terbaru">Terbaru</option>
        <option value="terlama">Terlama</option>
    </select>
</div>

<p id="status" aria-live="polite"></p>
<div id="daftar-cari" data-api="<?= url("api/barang-list.php") ?>"></div>
<nav id="pagination" class="pagination" aria-label="Navigasi halaman"></nav>

<script src="<?= url("assets/js/barang-list.js") ?>" defer></script>
