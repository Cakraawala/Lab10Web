<?php
// Latihan 2 no.4 - halaman penerima POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: form_input.php");
    exit;
}

function e($v)
{
    return htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8");
}

$jk = ["L" => "Laki-laki", "P" => "Perempuan"];
$hobi = $_POST["hobi"] ?? [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Terkirim</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="latihan">
<h2>Data yang Diterima</h2>
<table class="data">
    <tr><th>Nama Lengkap</th><td><?= e($_POST["nama"] ?? "") ?></td></tr>
    <tr><th>Email</th><td><?= e($_POST["email"] ?? "") ?></td></tr>
    <tr><th>Password</th><td><?= str_repeat("*", strlen($_POST["pass"] ?? "")) ?> (tidak ditampilkan)</td></tr>
    <tr><th>Tanggal Lahir</th><td><?= e($_POST["tanggal_lahir"] ?? "") ?></td></tr>
    <tr><th>Jenis Kelamin</th><td><?= e($jk[$_POST["jenis_kelamin"] ?? ""] ?? "-") ?></td></tr>
    <tr><th>Agama</th><td><?= e($_POST["agama"] ?? "") ?></td></tr>
    <tr><th>Hobi</th><td><?= $hobi ? e(implode(", ", (array)$hobi)) : "-" ?> (<?= count((array)$hobi) ?> dipilih)</td></tr>
    <tr><th>Alamat Lengkap</th><td><?= nl2br(e($_POST["alamat"] ?? "")) ?></td></tr>
</table>
<p><a href="form_input.php">Kembali ke form</a></p>
</body>
</html>
