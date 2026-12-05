<?php
// module/barang/ubah.php (Update)
require_once __DIR__ . "/_form.php";
$judul = "Ubah Barang";
$error = [];

$id = (int)($_GET["id"] ?? 0);
$barang = $db->find("data_barang", "id_barang", $id);
if (!$barang) {
    setPesan("gagal", "Data barang tidak ditemukan.");
    redirect("barang/index");
}

$form = formBarang($db, "Simpan Perubahan");
$form->setValues($barang);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    [$data, $error] = validasiBarang($db);

    if (!$error) {
        $data["harga_jual"] = (int)$data["harga_jual"];
        $data["harga_beli"] = (int)$data["harga_beli"];
        $data["stok"] = (int)$data["stok"];
        // gambar lama dipakai jika tidak ada file baru
        $data["gambar"] = uploadGambar() ?? $barang["gambar"];

        if ($db->update("data_barang", $data, "id_barang", $id)) {
            setPesan("sukses", 'Barang "' . $data["nama"] . '" berhasil diubah.');
        } else {
            setPesan("gagal", "Barang gagal diubah.");
        }
        redirect("barang/index");
    }
    $form->setValues($data);
}
?>
<h2>Ubah Barang</h2>
<?php tampilError($error); ?>
<?php if ($barang["gambar"]): ?>
    <p class="keterangan">Gambar saat ini: <?= e($barang["gambar"]) ?> (kosongkan file jika tidak diganti)</p>
<?php endif; ?>
<?php $form->displayForm(); ?>
