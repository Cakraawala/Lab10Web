<?php
// module/profil/index.php (Latihan 13 no.4) - data diambil dari session
$judul = "Profil";
$user = Auth::user();
?>
<h2>Profil Pengguna</h2>
<table class="data sempit">
    <tr><th>Nama</th><td><?= e($user["nama"]) ?></td></tr>
    <tr><th>Email</th><td><?= e($user["email"]) ?></td></tr>
    <tr><th>Role</th><td><?= e($user["role"]) ?></td></tr>
    <tr><th>Login sejak</th><td><?= e($user["login_at"] ?? "-") ?></td></tr>
</table>
<p class="keterangan">Data profil dibaca dari <code>$_SESSION["user"]</code>, tanpa password maupun password_hash.</p>
