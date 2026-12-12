<?php
// module/auth/login.php
$judul = "Login";

if (Auth::check()) {
    redirect("dashboard/index");
}

$pesan = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    try {
        $user = $db->findUserByEmail($email);

        if ($user && password_verify($password, $user["password_hash"])) {
            // session ID baru setelah login (mencegah session fixation)
            session_regenerate_id(true);
            // password dan password_hash tidak disimpan ke session
            $_SESSION["user"] = [
                "id"       => (int) $user["id"],
                "nama"     => $user["nama"],
                "email"    => $user["email"],
                "role"     => $user["role"],
                "login_at" => date("d-m-Y H:i:s"),
            ];
            redirect("dashboard/index");
        } else {
            // pesan dibuat umum agar tidak membocorkan email mana yang terdaftar
            $pesan = "Email atau password tidak sesuai.";
        }
    } catch (Throwable $e) {
        error_log($e->getMessage());
        $pesan = "Terjadi kesalahan saat login.";
    }
}
?>
<h2>Login</h2>
<?php if ($pesan !== ""): ?>
    <p class="pesan gagal"><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>
<?php endif; ?>
<form method="post" class="form-auth">
    <table class="form">
        <tr>
            <td><label for="email">Email</label></td>
            <td><input type="email" id="email" name="email" value="<?= e($email) ?>" required></td>
        </tr>
        <tr>
            <td><label for="password">Password</label></td>
            <td><input type="password" id="password" name="password" required></td>
        </tr>
        <tr>
            <td></td>
            <td><button type="submit">Login</button></td>
        </tr>
    </table>
</form>
<p><a href="<?= url("auth/register") ?>">Belum punya akun? Registrasi</a></p>
