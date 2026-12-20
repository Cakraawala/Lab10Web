<?php
// module/barang/api-demo.php - halaman pemanggil API (Praktikum 12)
// Data tidak diambil dengan PHP di sini, tetapi oleh JavaScript (Fetch) dari api/barang.php.
$judul = "Barang (API)";
$kategori = $db->get("kategori", "", [], "nama");
?>
<h2>Daftar Barang dari API</h2>
<p class="keterangan">
    Data di bawah diambil dari <code>api/barang.php</code> menggunakan Fetch, tanpa memuat ulang halaman.
</p>

<div class="filter-api">
    <label for="filter-kategori">Kategori</label>
    <select id="filter-kategori">
        <option value="">Semua kategori</option>
        <?php foreach ($kategori as $k): ?>
            <option value="<?= e($k["nama"]) ?>"><?= e($k["nama"]) ?></option>
        <?php endforeach; ?>
    </select>
    <button type="button" id="muat-ulang">Muat Ulang</button>
</div>

<div id="daftar-barang" aria-live="polite"
     data-api="<?= url("api/barang.php") ?>"
     data-csrf="<?= csrfToken() ?>"
     data-login="<?= Auth::check() ? "1" : "0" ?>">
    Data akan dimuat...
</div>

<h3>Tambah Barang (POST)</h3>
<?php if (!Auth::check()): ?>
    <p class="keterangan">Anda belum login. Data yang dikirim akan ditolak oleh server.</p>
<?php endif; ?>
<form id="form-barang">
    <table class="form">
        <tr>
            <td><label for="nama">Nama Barang</label></td>
            <td><input type="text" id="nama" maxlength="30" required></td>
        </tr>
        <tr>
            <td><label for="kategori">Kategori</label></td>
            <td>
                <select id="kategori" required>
                    <?php foreach ($kategori as $k): ?>
                        <option value="<?= e($k["nama"]) ?>"><?= e($k["nama"]) ?></option>
                    <?php endforeach; ?>
                </select>
            </td>
        </tr>
        <tr>
            <td><label for="harga_beli">Harga Beli</label></td>
            <td><input type="number" id="harga_beli" min="0" required></td>
        </tr>
        <tr>
            <td><label for="harga_jual">Harga Jual</label></td>
            <td><input type="number" id="harga_jual" min="0" required></td>
        </tr>
        <tr>
            <td><label for="stok">Stok</label></td>
            <td><input type="number" id="stok" min="0" value="0" required></td>
        </tr>
        <tr>
            <td></td>
            <td><button type="submit">Simpan Barang</button></td>
        </tr>
    </table>
</form>
<p id="pesan-api" aria-live="polite"></p>

<script src="<?= url("assets/js/barang-api.js") ?>" defer></script>
