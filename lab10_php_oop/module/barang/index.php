<?php
// module/barang/index.php (Read)
$judul = "Daftar Barang";
$barang = $db->get("data_barang", "", [], "id_barang");
// Praktikum 11: tombol tambah/ubah/hapus hanya ditampilkan setelah login
$bolehUbah = Auth::check();
?>
<h2>Daftar Barang</h2>
<?php if ($bolehUbah): ?>
    <a class="tombol" href="<?= url("barang/tambah") ?>">+ Tambah Barang</a>
<?php else: ?>
    <p class="keterangan">Login untuk menambah, mengubah, atau menghapus data barang.</p>
<?php endif; ?>

<table class="data">
    <tr>
        <th>Gambar</th>
        <th>Nama Barang</th>
        <th>Kategori</th>
        <th>Harga Beli</th>
        <th>Harga Jual</th>
        <th>Stok</th>
        <?php if ($bolehUbah): ?><th>Aksi</th><?php endif; ?>
    </tr>
    <?php if (!$barang): ?>
        <tr><td colspan="<?= $bolehUbah ? 7 : 6 ?>">Belum ada data</td></tr>
    <?php endif; ?>
    <?php foreach ($barang as $row): ?>
    <tr>
        <td>
            <?php if ($row["gambar"]): ?>
                <img src="<?= url(gambarKecil($row["gambar"])) ?>" alt="<?= e($row["nama"]) ?>" width="52" height="52">
            <?php else: ?>-<?php endif; ?>
        </td>
        <td><?= e($row["nama"]) ?></td>
        <td><?= e($row["kategori"]) ?></td>
        <td class="angka"><?= rupiah($row["harga_beli"]) ?></td>
        <td class="angka"><?= rupiah($row["harga_jual"]) ?></td>
        <td class="angka"><?= (int)$row["stok"] ?></td>
        <?php if ($bolehUbah): ?>
        <td class="aksi">
            <a href="<?= url("barang/ubah?id=" . $row["id_barang"]) ?>">Ubah</a>
            <form method="post" action="<?= url("barang/hapus") ?>"
                  onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                <input type="hidden" name="id" value="<?= $row["id_barang"] ?>">
                <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
                <button type="submit" class="link-hapus">Hapus</button>
            </form>
        </td>
        <?php endif; ?>
    </tr>
    <?php endforeach; ?>
</table>
