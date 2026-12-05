<?php
// index.php - front controller / router
require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
session_start();

// folder aplikasi, contoh: /CAKRA/PWEB/Lab10Web/lab10_php_oop
define("BASE", rtrim(str_replace("\\", "/", dirname($_SERVER["SCRIPT_NAME"])), "/"));

// ===== fungsi bantu yang dipakai template dan modul =====
function url($path = "")
{
    return BASE . "/" . ltrim($path, "/");
}

function redirect($path)
{
    header("Location: " . url($path));
    exit;
}

function e($nilai)
{
    return htmlspecialchars((string)$nilai, ENT_QUOTES, "UTF-8");
}

function rupiah($angka)
{
    return "Rp " . number_format((float)$angka, 0, ",", ".");
}

function setPesan($jenis, $teks)
{
    $_SESSION["pesan"] = ["jenis" => $jenis, "teks" => $teks];
}

function ambilPesan()
{
    $p = $_SESSION["pesan"] ?? null;
    unset($_SESSION["pesan"]);
    return $p;
}

function csrfToken()
{
    if (empty($_SESSION["csrf"])) {
        $_SESSION["csrf"] = bin2hex(random_bytes(16));
    }
    return $_SESSION["csrf"];
}

function cekCsrf()
{
    $token = $_POST["csrf"] ?? "";
    return is_string($token) && hash_equals(csrfToken(), $token);
}

// ===== routing =====
$path = $_SERVER["PATH_INFO"] ?? "/barang/index";
$segments = array_values(array_filter(explode("/", trim($path, "/"))));

$module = $segments[0] ?? "barang";
$page   = $segments[1] ?? "index";

$routes = [
    "barang/index"    => __DIR__ . "/module/barang/index.php",
    "barang/tambah"   => __DIR__ . "/module/barang/tambah.php",
    "barang/ubah"     => __DIR__ . "/module/barang/ubah.php",
    "barang/hapus"    => __DIR__ . "/module/barang/hapus.php",
    "kategori/index"  => __DIR__ . "/module/kategori/index.php",
    "kategori/tambah" => __DIR__ . "/module/kategori/tambah.php",
    "kategori/ubah"   => __DIR__ . "/module/kategori/ubah.php",
];

$routeKey = $module . "/" . $page;
$judul = "Aplikasi Modular";

// konten modul dijalankan dulu (output buffering) agar modul bisa redirect
ob_start();
if (isset($routes[$routeKey])) {
    try {
        $db = new Database();
        require $routes[$routeKey];
    } catch (RuntimeException $e) {
        echo "<h2>" . e($e->getMessage()) . "</h2>";
    }
} else {
    http_response_code(404);
    $judul = "404 - Tidak ditemukan";
    echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>";
    echo "<p>Route <code>" . e($routeKey) . "</code> tidak terdaftar.</p>";
    echo '<p><a href="' . url("barang/index") . '">Kembali ke daftar barang</a></p>';
}
$konten = ob_get_clean();

include __DIR__ . "/template/header.php";
echo $konten;
include __DIR__ . "/template/footer.php";
?>
