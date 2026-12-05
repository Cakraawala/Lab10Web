<?php
// Latihan 3 dan bagian 6 - integrasi class Form dan Database
require_once __DIR__ . '/class/Form.php';
require_once __DIR__ . '/class/Database.php';

$pesan = "";
$jenisPesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    try {
        $db = new Database();

        if (isset($_POST["hapus_id"])) {
            $berhasil = $db->deleteUser((int)$_POST["hapus_id"]);
            $pesan = $berhasil ? "Data berhasil dihapus." : "Data gagal dihapus.";
        } else {
            $nama = trim($_POST["nama"] ?? "");
            $email = trim($_POST["email"] ?? "");

            if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $berhasil = false;
                $pesan = "Nama wajib diisi dan email harus valid.";
            } else {
                $berhasil = $db->insertUser($nama, $email);
                $pesan = $berhasil
                    ? "Data berhasil disimpan."
                    : "Data gagal disimpan (email mungkin sudah terdaftar).";
            }
        }
        $jenisPesan = $berhasil ? "sukses" : "gagal";
    } catch (Throwable $e) {
        error_log($e->getMessage());
        $pesan = "Terjadi kesalahan saat menyimpan data.";
        $jenisPesan = "gagal";
    }
}

$users = [];
try {
    $db = $db ?? new Database();
    $users = $db->getAllUsers();
} catch (Throwable $e) {
    error_log($e->getMessage());
}

$form = new Form("", "Simpan Pengguna");
$form->addField("nama", "Nama Lengkap");
$form->addField("email", "Email");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Pengguna</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="latihan">
<h2>Form Input User (OOP)</h2>
<?php if ($pesan !== ""): ?>
    <p class="pesan <?= $jenisPesan ?>"><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>
<?php endif; ?>
<?php $form->displayForm(); ?>

<h3>Data Users</h3>
<table class="data">
    <tr><th>ID</th><th>Nama</th><th>Email</th><th>Aksi</th></tr>
    <?php if (!$users): ?>
        <tr><td colspan="4">Belum ada data</td></tr>
    <?php endif; ?>
    <?php foreach ($users as $u): ?>
        <tr>
            <td><?= $u["id"] ?></td>
            <td><?= htmlspecialchars($u["nama"], ENT_QUOTES, "UTF-8") ?></td>
            <td><?= htmlspecialchars($u["email"], ENT_QUOTES, "UTF-8") ?></td>
            <td>
                <form method="post" onsubmit="return confirm('Hapus user ini?')">
                    <input type="hidden" name="hapus_id" value="<?= $u["id"] ?>">
                    <button type="submit" class="link-hapus">Hapus</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
</body>
</html>
