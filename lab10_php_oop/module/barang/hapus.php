<?php
// module/barang/hapus.php (Delete)
// hanya diproses lewat POST + token CSRF, tidak lewat URL GET
if ($_SERVER["REQUEST_METHOD"] !== "POST" || !cekCsrf()) {
    setPesan("gagal", "Permintaan hapus tidak valid.");
    redirect("barang/index");
}

$id = (int)($_POST["id"] ?? 0);
if ($db->delete("data_barang", "id_barang", $id)) {
    setPesan("sukses", "Data barang berhasil dihapus.");
} else {
    setPesan("gagal", "Data barang tidak ditemukan.");
}
redirect("barang/index");
