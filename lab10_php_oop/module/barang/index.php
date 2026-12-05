<?php
// module/barang/index.php (Read)
$judul = "Daftar Barang";
$barang = $db->get("data_barang", "", [], "id_barang");
?>
<h2>Daftar Barang</h2>
<a class="tombol" href="<?= url("barang/tambah") ?>">+ Tambah Barang</a>

<table class="data">
    <tr>
        <th>Gambar</th>
        <th>Nama Barang</th>
        <th>Kategori</th>
        <th>Harga Beli</th>
        <th>Harga Jual</th>
        <th>Stok</th>
        <th>Aksi</th>
    </tr>
    <?php if (!$barang): ?>
        <tr><td colspan="7">Belum ada data</td></tr>
    <?php endif; ?>
    <?php foreach ($barang as $row): ?>
    <tr>
        <td>
            <?php if ($row["gambar"]): ?>
                <img src="<?= url("assets/gambar/" . rawurlencode($row["gambar"])) ?>" alt="<?= e($row["nama"]) ?>">
            <?php else: ?>-<?php endif; ?>
        </td>
        <td><?= e($row["nama"]) ?></td>
        <td><?= e($row["kategori"]) ?></td>
        <td class="angka"><?= rupiah($row["harga_beli"]) ?></td>
        <td class="angka"><?= rupiah($row["harga_jual"]) ?></td>
        <td class="angka"><?= (int)$row["stok"] ?></td>
        <td class="aksi">
            <a href="<?= url("barang/ubah?id=" . $row["id_barang"]) ?>">Ubah</a>
            <form method="post" action="<?= url("barang/hapus") ?>"
                  onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                <input type="hidden" name="id" value="<?= $row["id_barang"] ?>">
                <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
                <button type="submit" class="link-hapus">Hapus</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
