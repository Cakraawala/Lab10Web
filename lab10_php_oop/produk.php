<?php
require_once __DIR__ . '/class/Produk.php';

$produk = new Produk("BRG-001", "Mouse Wireless", 85000, 10);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pengayaan A - Class Produk</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="latihan">
<h2>Latihan Pengayaan A - Class Produk</h2>

<div class="kotak">
    <h3>Data awal</h3>
    <?php $produk->tampilkanInfo(); ?>
</div>

<div class="kotak">
    <h3>Setelah ubahHarga(95000) dan tambahStok(5)</h3>
    <?php
    $produk->ubahHarga(95000);
    $produk->tambahStok(5);
    $produk->tampilkanInfo();
    ?>
</div>

<div class="kotak">
    <h3>Uji nilai yang tidak valid</h3>
    <?php
    echo "ubahHarga(-1000): " . ($produk->ubahHarga(-1000) ? "berhasil" : "ditolak") . "<br>";
    echo "tambahStok(0): " . ($produk->tambahStok(0) ? "berhasil" : "ditolak") . "<br><br>";
    $produk->tampilkanInfo();
    ?>
</div>

<p>Property dibuat <code>private</code>, sehingga perubahan harga dan stok hanya bisa dilakukan lewat method.
   Contoh: <code>$produk-&gt;harga = 0;</code> akan menghasilkan error "Cannot access private property".</p>
</body>
</html>
