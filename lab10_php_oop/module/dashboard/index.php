<?php
// module/dashboard/index.php (route terproteksi)
$judul = "Dashboard";
$user = Auth::user();

$jumlahBarang = count($db->get("data_barang"));
$jumlahKategori = count($db->get("kategori"));
?>
<h2>Dashboard</h2>
<p>Selamat datang,
<?= htmlspecialchars($user["nama"], ENT_QUOTES, "UTF-8") ?>.</p>
<p>Email: <?= htmlspecialchars($user["email"], ENT_QUOTES, "UTF-8") ?></p>
<p>Role: <?= htmlspecialchars($user["role"], ENT_QUOTES, "UTF-8") ?></p>

<table class="data sempit">
    <tr><th>Data</th><th>Jumlah</th></tr>
    <tr><td><a href="<?= url("barang/index") ?>">Barang</a></td><td class="angka"><?= $jumlahBarang ?></td></tr>
    <tr><td><a href="<?= url("kategori/index") ?>">Kategori</a></td><td class="angka"><?= $jumlahKategori ?></td></tr>
</table>

<p><a href="<?= url("auth/logout") ?>">Logout</a></p>
