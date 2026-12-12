<?php
// Praktikum 11 - pemeriksaan status login dan role
// session sudah dimulai oleh index.php
class Auth
{
    public static function check()
    {
        return isset($_SESSION["user"]);
    }

    public static function user()
    {
        return $_SESSION["user"] ?? null;
    }

    public static function requireLogin()
    {
        if (!self::check()) {
            $_SESSION["pesan"] = ["jenis" => "gagal", "teks" => "Silakan login terlebih dahulu."];
            header("Location: " . url("auth/login"));
            exit;
        }
    }

    public static function requireRole($role)
    {
        self::requireLogin();
        if (($_SESSION["user"]["role"] ?? "") !== $role) {
            http_response_code(403);
            exit("403 - Anda tidak memiliki hak akses.");
        }
    }
}
?>
