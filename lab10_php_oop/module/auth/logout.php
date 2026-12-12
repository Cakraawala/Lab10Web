<?php
// module/auth/logout.php
$_SESSION = [];
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(), "",
        time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}
session_destroy();

// session baru (dengan ID baru) hanya untuk membawa pesan ke halaman login
session_start();
session_regenerate_id(true);
$_SESSION["pesan"] = ["jenis" => "sukses", "teks" => "Anda sudah logout."];
redirect("auth/login");
