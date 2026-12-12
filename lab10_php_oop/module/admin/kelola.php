<?php
// module/admin/kelola.php (pengayaan role)
// role admin sudah diperiksa router lewat Auth::requireRole("admin");
// dipanggil lagi di sini supaya modul tetap aman jika aturan router berubah
Auth::requireRole("admin");
$judul = "Kelola Pengguna";
$users = $db->getUsersWithRole();
?>
<h2>Kelola Pengguna</h2>
<p class="keterangan">Halaman ini hanya untuk role <strong>admin</strong>. Role diatur dari database, bukan dari form registrasi.</p>
<table class="data">
    <tr><th>ID</th><th>Nama</th><th>Email</th><th>Role</th></tr>
    <?php foreach ($users as $u): ?>
    <tr>
        <td><?= (int)$u["id"] ?></td>
        <td><?= e($u["nama"]) ?></td>
        <td><?= e($u["email"]) ?></td>
        <td><?= e($u["role"]) ?></td>
    </tr>
    <?php endforeach; ?>
</table>
<p>Jumlah pengguna: <?= count($users) ?></p>
