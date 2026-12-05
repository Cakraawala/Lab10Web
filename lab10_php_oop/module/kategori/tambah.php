<?php
// module/kategori/tambah.php
$judul = "Tambah Kategori";
$error = "";

$form = new Form("", "Simpan");
$form->addField("nama", "Nama Kategori", "text", [], ["required" => true]);
$form->addHidden("csrf", csrfToken());

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");

    if (!cekCsrf()) {
        $error = "Sesi form tidak valid, silakan muat ulang halaman.";
    } elseif ($nama === "" || mb_strlen($nama) > 30) {
        $error = "Nama kategori wajib diisi, maksimal 30 karakter.";
    } elseif ($db->get("kategori", "nama = ?", [$nama])) {
        $error = "Kategori \"" . $nama . "\" sudah ada.";
    } else {
        $db->insert("kategori", ["nama" => $nama]);
        setPesan("sukses", "Kategori \"" . $nama . "\" berhasil ditambahkan.");
        redirect("kategori/index");
    }
    $form->setValues(["nama" => $nama]);
}
?>
<h2>Tambah Kategori</h2>
<?php if ($error): ?><ul class="error"><li><?= e($error) ?></li></ul><?php endif; ?>
<?php $form->displayForm(); ?>
