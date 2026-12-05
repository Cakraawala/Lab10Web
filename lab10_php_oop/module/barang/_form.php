<?php
// module/barang/_form.php
// dipakai bersama oleh tambah.php dan ubah.php

// membangun form barang memakai class Form
function formBarang(Database $db, $submit)
{
    $kategori = [];
    foreach ($db->get("kategori", "", [], "nama") as $k) {
        $kategori[$k["nama"]] = $k["nama"];
    }

    $form = new Form("", $submit);
    $form->addField("nama", "Nama Barang", "text", [], ["required" => true]);
    $form->addField("kategori", "Kategori", "select", $kategori);
    $form->addField("harga_jual", "Harga Jual", "text", [], ["required" => true]);
    $form->addField("harga_beli", "Harga Beli", "text", [], ["required" => true]);
    $form->addField("stok", "Stok", "text", [], ["required" => true, "default" => "0"]);
    $form->addField("file_gambar", "File Gambar", "file");
    $form->addHidden("csrf", csrfToken());
    return $form;
}

// ambil dan validasi input POST, hasilnya [data, daftarError]
function validasiBarang(Database $db)
{
    $data = [
        "nama"       => trim($_POST["nama"] ?? ""),
        "kategori"   => trim($_POST["kategori"] ?? ""),
        "harga_jual" => trim($_POST["harga_jual"] ?? ""),
        "harga_beli" => trim($_POST["harga_beli"] ?? ""),
        "stok"       => trim($_POST["stok"] ?? ""),
    ];
    $error = [];

    if (!cekCsrf()) $error[] = "Sesi form tidak valid, silakan muat ulang halaman.";
    if ($data["nama"] === "") {
        $error[] = "Nama barang wajib diisi.";
    } elseif (mb_strlen($data["nama"]) > 30) {
        $error[] = "Nama barang maksimal 30 karakter.";
    }
    if (!$db->get("kategori", "nama = ?", [$data["kategori"]])) {
        $error[] = "Kategori tidak valid.";
    }
    if (!ctype_digit($data["harga_jual"])) $error[] = "Harga jual harus berupa angka.";
    if (!ctype_digit($data["harga_beli"])) $error[] = "Harga beli harus berupa angka.";
    if (!ctype_digit($data["stok"])) $error[] = "Stok harus berupa bilangan bulat.";

    return [$data, $error];
}

// upload gambar ke assets/gambar, mengembalikan nama file atau null
function uploadGambar()
{
    $file = $_FILES["file_gambar"] ?? null;
    if (!$file || $file["error"] !== UPLOAD_ERR_OK) return null;

    $ext = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
    if (!in_array($ext, ["jpg", "jpeg", "png", "gif"], true)) return null;

    $nama = str_replace(" ", "_", basename($file["name"]));
    $tujuan = __DIR__ . "/../../assets/gambar/" . $nama;
    return move_uploaded_file($file["tmp_name"], $tujuan) ? $nama : null;
}

function tampilError(array $error)
{
    if (!$error) return;
    echo '<ul class="error">';
    foreach ($error as $pesan) {
        echo "<li>" . e($pesan) . "</li>";
    }
    echo "</ul>";
}
