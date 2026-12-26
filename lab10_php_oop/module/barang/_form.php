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
    $pesanGambar = cekFileGambar();
    if ($pesanGambar) $error[] = $pesanGambar;

    return [$data, $error];
}

// Praktikum 13: cek file gambar sebelum data disimpan, hasilnya pesan error atau null
function cekFileGambar()
{
    $file = $_FILES["file_gambar"] ?? null;
    if (!$file || $file["error"] === UPLOAD_ERR_NO_FILE) return null;
    if ($file["error"] !== UPLOAD_ERR_OK) return "Gambar gagal diunggah.";

    $ext = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
    if (!in_array($ext, ["jpg", "jpeg", "png", "gif"], true) || !@getimagesize($file["tmp_name"])) {
        return "Format gambar harus jpg, jpeg, png, atau gif.";
    }
    if ($file["size"] > 2 * 1024 * 1024) return "Ukuran gambar maksimal 2 MB.";
    return null;
}

// upload gambar ke assets/gambar, mengembalikan nama file atau null
// Praktikum 13: nama file dibuat unik agar tidak menimpa gambar barang lain
function uploadGambar()
{
    $file = $_FILES["file_gambar"] ?? null;
    if (!$file || $file["error"] !== UPLOAD_ERR_OK) return null;

    $ext = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
    $nama = date("YmdHis") . "_" . bin2hex(random_bytes(4)) . "." . $ext;
    $folder = __DIR__ . "/../../assets/gambar/";
    if (!move_uploaded_file($file["tmp_name"], $folder . $nama)) return null;

    buatThumbnail($folder . $nama, $folder . "thumb/" . $nama);
    return $nama;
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
