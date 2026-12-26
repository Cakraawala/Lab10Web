<?php
// api/barang-list.php - pencarian dan pagination barang (Praktikum 13)
//
//   GET api/barang-list.php?q=kabel&page=2&per_page=10&urut=terbaru
//
//   q         kata kunci, dicari pada nama dan kategori (boleh kosong)
//   page      nomor halaman, bukan angka/kurang dari 1 dianggap 1
//   per_page  5, 10, atau 20 (default 10)
//   urut      terbaru atau terlama (default terbaru)
//
// Daftar barang bersifat publik (sama seperti halaman barang/index), jadi tidak perlu login.

ini_set("display_errors", "0");
require_once __DIR__ . "/../class/Database.php";

header("Content-Type: application/json; charset=utf-8");

function kirimJson($status, array $isi)
{
    http_response_code($status);
    echo json_encode($isi, JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    header("Allow: GET");
    kirimJson(405, ["success" => false, "message" => "Method tidak diizinkan"]);
}

try {
    $keyword = trim((string) ($_GET["q"] ?? ""));
    if (mb_strlen($keyword) > 50) {
        kirimJson(400, ["success" => false, "message" => "Kata kunci maksimal 50 karakter"]);
    }

    $page = filter_input(INPUT_GET, "page", FILTER_VALIDATE_INT);
    $page = ($page && $page > 0) ? $page : 1;

    // jumlah data per halaman dan urutan hanya boleh dari whitelist
    $perPage = isset($_GET["per_page"]) ? (int) $_GET["per_page"] : 10;
    if (!in_array($perPage, [5, 10, 20], true)) {
        kirimJson(400, ["success" => false, "message" => "per_page harus 5, 10, atau 20"]);
    }
    $urut = $_GET["urut"] ?? "terbaru";
    if (!in_array($urut, ["terbaru", "terlama"], true)) {
        kirimJson(400, ["success" => false, "message" => "urut harus terbaru atau terlama"]);
    }

    $db = new Database();
    $total = $db->hitungCariBarang($keyword);
    $totalPages = (int) ceil($total / $perPage);

    // halaman di luar rentang diarahkan ke halaman terakhir yang tersedia
    if ($totalPages > 0 && $page > $totalPages) {
        $page = $totalPages;
    }
    $offset = ($page - 1) * $perPage;

    $items = array_map(function ($row) {
        return [
            "id"         => (int) $row["id_barang"],
            "nama"       => $row["nama"],
            "kategori"   => $row["kategori"],
            "harga_jual" => (int) $row["harga_jual"],
            "stok"       => (int) $row["stok"],
        ];
    }, $db->cariBarang($keyword, $perPage, $offset, $urut));

    kirimJson(200, [
        "success"    => true,
        "data"       => $items,
        "pagination" => [
            "current_page" => $page,
            "per_page"     => $perPage,
            "total"        => $total,
            "total_pages"  => $totalPages,
        ],
    ]);
} catch (Throwable $e) {
    error_log($e->getMessage());
    kirimJson(500, ["success" => false, "message" => "Terjadi kesalahan saat mengambil data."]);
}
