<?php
// module/auth/register.php
$judul = "Registrasi";

// yang sudah login tidak perlu registrasi lagi
if (Auth::check()) {
    redirect("dashboard/index");
}

$pesan = "";
$berhasil = false;
$nama = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";
    $konfirmasi = $_POST["konfirmasi"] ?? "";

    if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = "Nama dan email yang valid wajib diisi.";
    } elseif (strlen($password) < 8) {
        $pesan = "Password minimal 8 karakter.";
    } elseif ($password !== $konfirmasi) {
        $pesan = "Konfirmasi password tidak sama.";
    } else {
        try {
            // $db sudah dibuat oleh index.php
            if ($db->findUserByEmail($email)) {
                $pesan = "Email sudah terdaftar.";
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $berhasil = $db->registerUser($nama, $email, $hash);
                $pesan = $berhasil
                    ? "Registrasi berhasil. Silakan login."
                    : "Registrasi gagal.";
                if ($berhasil) {
                    $nama = $email = "";
                }
            }
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = "Terjadi kesalahan pada proses registrasi.";
        }
    }
}
?>
<h2>Registrasi Pengguna</h2>
<?php if ($pesan !== ""): ?>
    <p class="pesan <?= $berhasil ? "sukses" : "gagal" ?>"><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>
<?php endif; ?>
<form method="post" class="form-auth">
    <table class="form">
        <tr>
            <td><label for="nama">Nama</label></td>
            <td><input type="text" id="nama" name="nama" value="<?= e($nama) ?>" required></td>
        </tr>
        <tr>
            <td><label for="email">Email</label></td>
            <td><input type="email" id="email" name="email" value="<?= e($email) ?>" required></td>
        </tr>
        <tr>
            <td><label for="password">Password</label></td>
            <td><input type="password" id="password" name="password" minlength="8" required></td>
        </tr>
        <tr>
            <td><label for="konfirmasi">Konfirmasi Password</label></td>
            <td><input type="password" id="konfirmasi" name="konfirmasi" minlength="8" required></td>
        </tr>
        <tr>
            <td></td>
            <td><button type="submit">Daftar</button></td>
        </tr>
    </table>
</form>
<p><a href="<?= url("auth/login") ?>">Sudah punya akun? Login</a></p>
