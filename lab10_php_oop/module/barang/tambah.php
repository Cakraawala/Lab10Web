<?php
// module/barang/tambah.php (Create)
require_once __DIR__ . "/_form.php";
$judul = "Tambah Barang";
$error = [];
$form = formBarang($db, "Simpan");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    [$data, $error] = validasiBarang($db);

    if (!$error) {
        $data["harga_jual"] = (int)$data["harga_jual"];
        $data["harga_beli"] = (int)$data["harga_beli"];
        $data["stok"] = (int)$data["stok"];
        $data["gambar"] = uploadGambar();

        if ($db->insert("data_barang", $data)) {
            setPesan("sukses", 'Barang "' . $data["nama"] . '" berhasil ditambahkan.');
        } else {
            setPesan("gagal", "Barang gagal ditambahkan.");
        }
        redirect("barang/index");
    }
    // pengayaan B: input yang sudah diisi tidak hilang saat ada error
    $form->setValues($data);
}
?>
<h2>Tambah Barang</h2>
<?php tampilError($error); ?>
<?php $form->displayForm(); ?>
