<?php
// module/kategori/index.php
$judul = "Daftar Kategori";
$kategori = $db->get("kategori", "", [], "id_kategori");

// jumlah barang per kategori
$jumlah = [];
foreach ($db->get("data_barang") as $b) {
    $jumlah[$b["kategori"]] = ($jumlah[$b["kategori"]] ?? 0) + 1;
}
?>
<h2>Daftar Kategori</h2>
<a class="tombol" href="<?= url("kategori/tambah") ?>">+ Tambah Kategori</a>

<table class="data sempit">
    <tr>
        <th>ID</th>
        <th>Nama Kategori</th>
        <th>Jumlah Barang</th>
        <th>Aksi</th>
    </tr>
    <?php foreach ($kategori as $k): ?>
    <tr>
        <td><?= $k["id_kategori"] ?></td>
        <td><?= e($k["nama"]) ?></td>
        <td class="angka"><?= $jumlah[$k["nama"]] ?? 0 ?></td>
        <td><a href="<?= url("kategori/ubah?id=" . $k["id_kategori"]) ?>">Ubah</a></td>
    </tr>
    <?php endforeach; ?>
</table>
