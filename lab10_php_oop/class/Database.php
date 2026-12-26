<?php
class Database
{
    protected $conn;

    public function __construct()
    {
        require __DIR__ . '/../config.php';
        // mysqli tidak melempar exception, error dicek manual seperti di modul
        mysqli_report(MYSQLI_REPORT_OFF);
        $this->conn = new mysqli(
            $config["host"], $config["username"],
            $config["password"], $config["db_name"]
        );

        if ($this->conn->connect_error) {
            error_log($this->conn->connect_error);
            throw new RuntimeException("Koneksi database gagal.");
        }
        $this->conn->set_charset("utf8mb4");
    }

    public function query($sql)
    {
        return $this->conn->query($sql);
    }

    // ===== Latihan 3: tabel users =====

    public function getAllUsers()
    {
        $result = $this->conn->query("SELECT id, nama, email FROM users ORDER BY id");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function insertUser($nama, $email)
    {
        // Praktikum 11: kolom password_hash wajib diisi. User dari halaman latihan
        // Praktikum 10 diberi hash acak, jadi tidak bisa login sebelum registrasi.
        $hashAcak = password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT);
        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email, password_hash) VALUES (?, ?, ?)"
        );
        $stmt->bind_param("sss", $nama, $email, $hashAcak);
        return $stmt->execute();
    }

    public function deleteUser($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->affected_rows > 0;
    }

    // ===== Method umum: get, insert, update, delete =====
    // Nama tabel/kolom tidak bisa dijadikan parameter prepared statement,
    // jadi dibatasi hanya huruf kecil, angka, dan underscore.

    private function cekNama($nama)
    {
        if (!preg_match('/^[a-z_][a-z0-9_]*$/', $nama)) {
            throw new InvalidArgumentException("Nama tabel/kolom tidak valid: " . $nama);
        }
        return $nama;
    }

    // menentukan tipe bind_param dari nilai: i (integer), d (desimal), s (string)
    private function tipe(array $nilai)
    {
        $t = "";
        foreach ($nilai as $v) {
            $t .= is_int($v) ? "i" : (is_float($v) ? "d" : "s");
        }
        return $t;
    }

    private function jalankan($sql, array $nilai = [])
    {
        $stmt = $this->conn->prepare($sql);
        if ($nilai) {
            $stmt->bind_param($this->tipe($nilai), ...$nilai);
        }
        $stmt->execute();
        return $stmt;
    }

    // mengambil banyak baris, contoh: get("data_barang", "kategori = ?", ["Elektronik"])
    public function get($table, $where = "", array $nilai = [], $orderBy = "")
    {
        $sql = "SELECT * FROM " . $this->cekNama($table);
        if ($where !== "") $sql .= " WHERE " . $where;
        if ($orderBy !== "") $sql .= " ORDER BY " . $this->cekNama($orderBy);
        return $this->jalankan($sql, $nilai)->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    // mengambil satu baris berdasarkan kolom id
    public function find($table, $kolomId, $id)
    {
        $sql = "SELECT * FROM " . $this->cekNama($table)
             . " WHERE " . $this->cekNama($kolomId) . " = ? LIMIT 1";
        return $this->jalankan($sql, [$id])->get_result()->fetch_assoc();
    }

    public function insert($table, array $data)
    {
        $kolom = array_map([$this, 'cekNama'], array_keys($data));
        $tanda = implode(", ", array_fill(0, count($data), "?"));
        $sql = "INSERT INTO " . $this->cekNama($table)
             . " (" . implode(", ", $kolom) . ") VALUES (" . $tanda . ")";
        return $this->jalankan($sql, array_values($data))->affected_rows > 0;
    }

    public function update($table, array $data, $kolomId, $id)
    {
        $set = [];
        foreach (array_keys($data) as $k) {
            $set[] = $this->cekNama($k) . " = ?";
        }
        $sql = "UPDATE " . $this->cekNama($table) . " SET " . implode(", ", $set)
             . " WHERE " . $this->cekNama($kolomId) . " = ?";
        $nilai = array_values($data);
        $nilai[] = $id;
        // true walaupun data yang dikirim sama persis (0 baris berubah)
        return $this->jalankan($sql, $nilai)->errno === 0;
    }

    public function delete($table, $kolomId, $id)
    {
        $sql = "DELETE FROM " . $this->cekNama($table)
             . " WHERE " . $this->cekNama($kolomId) . " = ?";
        return $this->jalankan($sql, [$id])->affected_rows > 0;
    }

    // menjalankan query bebas dengan parameter, mengembalikan jumlah baris yang berubah
    public function perintah($sql, array $nilai = [])
    {
        return $this->jalankan($sql, $nilai)->affected_rows;
    }

    public function close()
    {
        $this->conn->close();
    }

    // ===== Praktikum 11: autentikasi =====

    public function findUserByEmail($email)
    {
        $stmt = $this->conn->prepare(
            "SELECT id, nama, email, password_hash, role
             FROM users WHERE email = ? LIMIT 1"
        );
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc() ?: null;
    }

    public function registerUser($nama, $email, $passwordHash)
    {
        // role selalu "user", tidak bisa dipilih dari form registrasi publik
        $role = "user";
        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email, password_hash, role)
             VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssss", $nama, $email, $passwordHash, $role);
        return $stmt->execute();
    }

    // untuk halaman admin: daftar pengguna tanpa kolom password_hash
    public function getUsersWithRole()
    {
        $result = $this->conn->query("SELECT id, nama, email, role FROM users ORDER BY id");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // ===== Praktikum 12: API =====

    // id dari INSERT terakhir, dipakai endpoint POST untuk respons 201
    public function lastInsertId()
    {
        return (int) $this->conn->insert_id;
    }

    // ===== Praktikum 13: pencarian dan pagination =====
    // perbaikan temuan: % dan _ dari input dianggap huruf biasa, bukan wildcard LIKE
    private function escapeLike($keyword)
    {
        return addcslashes($keyword, "%_\\");
    }


    // jumlah barang yang cocok dengan kata kunci (nama atau kategori)
    public function hitungCariBarang($keyword)
    {
        $like = "%" . $this->escapeLike($keyword) . "%";
        $stmt = $this->conn->prepare(
            "SELECT COUNT(*) AS total FROM data_barang WHERE nama LIKE ? OR kategori LIKE ?"
        );
        $stmt->bind_param("ss", $like, $like);
        $stmt->execute();
        return (int) $stmt->get_result()->fetch_assoc()["total"];
    }

    // satu halaman hasil pencarian; $urut sudah divalidasi (whitelist) oleh pemanggil
    public function cariBarang($keyword, $limit, $offset, $urut = "terbaru")
    {
        $arah = $urut === "terlama" ? "ASC" : "DESC";
        $like = "%" . $this->escapeLike($keyword) . "%";
        $stmt = $this->conn->prepare(
            "SELECT id_barang, nama, kategori, harga_jual, stok
             FROM data_barang
             WHERE nama LIKE ? OR kategori LIKE ?
             ORDER BY id_barang $arah
             LIMIT ? OFFSET ?"
        );
        $stmt->bind_param("ssii", $like, $like, $limit, $offset);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
}
?>
