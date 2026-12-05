<?php
// module/kategori/ubah.php
$judul = "Ubah Kategori";
$error = "";

$id = (int)($_GET["id"] ?? 0);
$kategori = $db->find("kategori", "id_kategori", $id);
if (!$kategori) {
    setPesan("gagal", "Kategori tidak ditemukan.");
    redirect("kategori/index");
}

$form = new Form("", "Simpan Perubahan");
$form->addField("nama", "Nama Kategori", "text", [], ["required" => true]);
$form->addHidden("csrf", csrfToken());
$form->setValues($kategori);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");
    $sudahAda = $db->get("kategori", "nama = ? AND id_kategori <> ?", [$nama, $id]);

    if (!cekCsrf()) {
        $error = "Sesi form tidak valid, silakan muat ulang halaman.";
    } elseif ($nama === "" || mb_strlen($nama) > 30) {
        $error = "Nama kategori wajib diisi, maksimal 30 karakter.";
    } elseif ($sudahAda) {
        $error = "Kategori \"" . $nama . "\" sudah ada.";
    } else {
        $db->update("kategori", ["nama" => $nama], "id_kategori", $id);
        // barang dengan kategori lama ikut diperbarui
        $db->perintah("UPDATE data_barang SET kategori = ? WHERE kategori = ?", [$nama, $kategori["nama"]]);
        setPesan("sukses", "Kategori berhasil diubah menjadi \"" . $nama . "\".");
        redirect("kategori/index");
    }
    $form->setValues(["nama" => $nama]);
}
?>
<h2>Ubah Kategori</h2>
<?php if ($error): ?><ul class="error"><li><?= e($error) ?></li></ul><?php endif; ?>
<?php $form->displayForm(); ?>
