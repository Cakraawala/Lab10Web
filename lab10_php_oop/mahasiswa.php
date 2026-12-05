<?php
require_once __DIR__ . '/class/Mahasiswa.php';

$mhs1 = new Mahasiswa("312510054", "Angger Cakra Wicaksono", "Teknik Informatika");
$mhs2 = new Mahasiswa("312510011", "Siti Rahma", "Sistem Informasi");
$mhs3 = new Mahasiswa("312510027", "Budi Santoso", "Teknik Industri");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Latihan 1 - Class Mahasiswa</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="latihan">
<h2>Latihan 1 - Class dan Object Mahasiswa</h2>

<div class="kolom">
    <div class="kotak">
        <h3>Object $mhs1</h3>
        <?php $mhs1->tampilkanData(); ?>
    </div>
    <div class="kotak">
        <h3>Object $mhs2</h3>
        <?php $mhs2->tampilkanData(); ?>
    </div>
    <div class="kotak">
        <h3>Object $mhs3</h3>
        <?php $mhs3->tampilkanData(); ?>
    </div>
</div>

<?php
// hanya $mhs2 yang diubah program studinya
$mhs2->ubahProgramStudi("Teknik Informatika");
?>
<h3>Setelah $mhs2->ubahProgramStudi("Teknik Informatika")</h3>
<div class="kolom">
    <div class="kotak">
        <h3>Object $mhs1</h3>
        <?php $mhs1->tampilkanData(); ?>
    </div>
    <div class="kotak diubah">
        <h3>Object $mhs2</h3>
        <?php $mhs2->tampilkanData(); ?>
    </div>
    <div class="kotak">
        <h3>Object $mhs3</h3>
        <?php $mhs3->tampilkanData(); ?>
    </div>
</div>
<p>Hanya data $mhs2 yang berubah, sedangkan $mhs1 dan $mhs3 tetap. Setiap object menyimpan datanya sendiri (independen).</p>
</body>
</html>
