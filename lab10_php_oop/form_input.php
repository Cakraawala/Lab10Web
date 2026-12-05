<?php
require_once __DIR__ . '/class/Form.php';

$form = new Form("proses_form.php", "Simpan Data");
$form->addField("nama", "Nama Lengkap", "text", [], ["required" => true]);
$form->addField("email", "Email", "text", [], ["required" => true]);
$form->addField("pass", "Password", "password", [], ["required" => true]);
// Latihan 2 no.1: field tanggal lahir type date
$form->addField("tanggal_lahir", "Tanggal Lahir", "date", [], ["required" => true]);
$form->addField("jenis_kelamin", "Jenis Kelamin", "radio", [
    "L" => "Laki-laki", "P" => "Perempuan"
]);
// Latihan 2 no.3: nilai default untuk select dan textarea
$form->addField("agama", "Agama", "select", [
    "Islam" => "Islam", "Kristen" => "Kristen",
    "Katolik" => "Katolik", "Hindu" => "Hindu", "Budha" => "Budha"
], ["default" => "Islam"]);
$form->addField("hobi", "Hobi", "checkbox", [
    "Membaca" => "Membaca", "Coding" => "Coding", "Traveling" => "Traveling"
]);
$form->addField("alamat", "Alamat Lengkap", "textarea", [], ["default" => "Cikarang, Bekasi"]);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Mahasiswa</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="latihan">
<h2>Form Input Mahasiswa</h2>
<?php $form->displayForm(); ?>
</body>
</html>
