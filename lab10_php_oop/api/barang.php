<?php
// api/barang.php - endpoint REST untuk resource barang (Praktikum 12)
// File ini berdiri sendiri: hanya mengirim JSON, tanpa template HTML.
//
//   GET    api/barang.php                 daftar barang (bisa difilter ?kategori=...)
//   GET    api/barang.php?id=5            satu barang
//   POST   api/barang.php                 tambah barang       (wajib login)
//   PUT    api/barang.php?id=5            ganti seluruh data  (wajib login)
//   PATCH  api/barang.php?id=5            ubah sebagian data  (wajib login)
//   DELETE api/barang.php?id=5            hapus barang        (wajib login)

// warning PHP tidak boleh ikut tercetak dan merusak JSON (tetap masuk log server)
ini_set("display_errors", "0");

session_start();
require_once __DIR__ . "/../class/Database.php";

header("Content-Type: application/json; charset=utf-8");

function kirimJson($status, array $isi)
{
    http_response_code($status);
    echo json_encode($isi, JSON_UNESCAPED_UNICODE);
    exit;
}

// kolom yang dikirim ke client (tanpa data sensitif)
function bentukBarang(array $row)
{
    return [
        "id"         => (int) $row["id_barang"],
        "nama"       => $row["nama"],
        "kategori"   => $row["kategori"],
        "harga_beli" => (int) $row["harga_beli"],
        "harga_jual" => (int) $row["harga_jual"],
        "stok"       => (int) $row["stok"],
        "gambar"     => $row["gambar"],
    ];
}

// endpoint tulis: harus login dan menyertakan token CSRF di header
function wajibLogin()
{
    if (!isset($_SESSION["user"])) {
        kirimJson(401, ["success" => false, "message" => "Silakan login terlebih dahulu"]);
    }
    $token = $_SERVER["HTTP_X_CSRF_TOKEN"] ?? "";
    if (empty($_SESSION["csrf"]) || !hash_equals($_SESSION["csrf"], $token)) {
        kirimJson(403, ["success" => false, "message" => "Token CSRF tidak valid"]);
    }
}

function ambilId()
{
    $id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
    if (!$id || $id < 1) {
        kirimJson(400, ["success" => false, "message" => "ID tidak valid"]);
    }
    return $id;
}

function bacaBodyJson()
{
    $input = json_decode(file_get_contents("php://input"), true);
    if (!is_array($input)) {
        kirimJson(400, ["success" => false, "message" => "Body request harus berupa JSON"]);
    }
    return $input;
}

// validasi input. $sebagian = true untuk PATCH (hanya kolom yang dikirim yang dicek)
function validasiBarang(Database $db, array $input, $sebagian = false)
{
    $kolom = ["nama", "kategori", "harga_beli", "harga_jual", "stok"];
    $data = [];
    $error = [];

    foreach ($kolom as $k) {
        if ($sebagian && !array_key_exists($k, $input)) continue;
        $data[$k] = is_string($input[$k] ?? null) ? trim($input[$k]) : ($input[$k] ?? "");
    }

    if (array_key_exists("nama", $data)) {
        if ($data["nama"] === "") $error[] = "Nama barang wajib diisi";
        elseif (mb_strlen($data["nama"]) > 30) $error[] = "Nama barang maksimal 30 karakter";
    }
    if (array_key_exists("kategori", $data)) {
        if ($data["kategori"] === "") $error[] = "Kategori wajib diisi";
        elseif (!$db->get("kategori", "nama = ?", [$data["kategori"]])) $error[] = "Kategori tidak terdaftar";
    }
    foreach (["harga_beli" => "Harga beli", "harga_jual" => "Harga jual", "stok" => "Stok"] as $k => $label) {
        if (!array_key_exists($k, $data)) continue;
        $nilai = filter_var($data[$k], FILTER_VALIDATE_INT, ["options" => ["min_range" => 0]]);
        if ($nilai === false) $error[] = $label . " harus berupa bilangan bulat 0 atau lebih";
        else $data[$k] = $nilai;
    }
    if ($sebagian && !$data) $error[] = "Tidak ada data yang diubah";

    if ($error) {
        kirimJson(400, ["success" => false, "message" => $error[0], "errors" => $error]);
    }
    return $data;
}

try {
    $db = new Database();
    $method = $_SERVER["REQUEST_METHOD"];

    if ($method === "GET") {
        if (isset($_GET["id"])) {
            $row = $db->find("data_barang", "id_barang", ambilId());
            if (!$row) kirimJson(404, ["success" => false, "message" => "Barang tidak ditemukan"]);
            kirimJson(200, ["success" => true, "data" => bentukBarang($row)]);
        }

        $kategori = trim($_GET["kategori"] ?? "");
        $rows = $kategori === ""
            ? $db->get("data_barang", "", [], "id_barang")
            : $db->get("data_barang", "kategori = ?", [$kategori], "id_barang");
        kirimJson(200, ["success" => true, "data" => array_map("bentukBarang", $rows)]);
    }

    if ($method === "POST") {
        wajibLogin();
        $data = validasiBarang($db, bacaBodyJson());
        if (!$db->insert("data_barang", $data)) {
            kirimJson(500, ["success" => false, "message" => "Gagal menyimpan barang"]);
        }
        kirimJson(201, [
            "success" => true,
            "message" => "Barang berhasil ditambahkan",
            "id"      => $db->lastInsertId(),
        ]);
    }

    if ($method === "PUT" || $method === "PATCH") {
        wajibLogin();
        $id = ambilId();
        if (!$db->find("data_barang", "id_barang", $id)) {
            kirimJson(404, ["success" => false, "message" => "Barang tidak ditemukan"]);
        }
        // PUT mengganti seluruh data, PATCH hanya kolom yang dikirim
        $data = validasiBarang($db, bacaBodyJson(), $method === "PATCH");
        $db->update("data_barang", $data, "id_barang", $id);
        $row = $db->find("data_barang", "id_barang", $id);
        kirimJson(200, ["success" => true, "message" => "Barang berhasil diperbarui", "data" => bentukBarang($row)]);
    }

    if ($method === "DELETE") {
        wajibLogin();
        $id = ambilId();
        if (!$db->delete("data_barang", "id_barang", $id)) {
            kirimJson(404, ["success" => false, "message" => "Barang tidak ditemukan"]);
        }
        kirimJson(200, ["success" => true, "message" => "Barang berhasil dihapus"]);
    }

    header("Allow: GET, POST, PUT, PATCH, DELETE");
    kirimJson(405, ["success" => false, "message" => "Method tidak diizinkan"]);
} catch (Throwable $e) {
    // detail error hanya dicatat di log server, client menerima pesan umum
    error_log($e->getMessage());
    kirimJson(500, ["success" => false, "message" => "Terjadi kesalahan pada server"]);
}
