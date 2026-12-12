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
<?php if (Auth::check()): ?>
    <a class="tombol" href="<?= url("kategori/tambah") ?>">+ Tambah Kategori</a>
<?php endif; ?>

<table class="data sempit">
    <tr>
        <th>ID</th>
        <th>Nama Kategori</th>
        <th>Jumlah Barang</th>
        <?php if (Auth::check()): ?><th>Aksi</th><?php endif; ?>
    </tr>
    <?php foreach ($kategori as $k): ?>
    <tr>
        <td><?= $k["id_kategori"] ?></td>
        <td><?= e($k["nama"]) ?></td>
        <td class="angka"><?= $jumlah[$k["nama"]] ?? 0 ?></td>
        <?php if (Auth::check()): ?>
            <td><a href="<?= url("kategori/ubah?id=" . $k["id_kategori"]) ?>">Ubah</a></td>
        <?php endif; ?>
    </tr>
    <?php endforeach; ?>
</table>
