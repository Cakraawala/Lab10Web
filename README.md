# Praktikum 10, 11 & 12: PHP OOP, Framework Modular, Autentikasi, dan API

Repository ini berisi tugas **Praktikum 10 - PHP OOP dan Framework Modular** beserta lanjutannya, **Praktikum 11 - Autentikasi dan Manajemen Sesi PHP** dan **Praktikum 12 - Integrasi API dan Web Dinamis**, pada mata kuliah Pemrograman Web.

**Identitas Mahasiswa:**
- **Nama:** Angger Cakra Wicaksono
- **NIM:** 312510054
- **Kelas:** I253A
- **Program Studi:** Teknik Informatika
- **Dosen Pengampu:** Agung Nugroho, S.Kom., M.Kom.
- **Kampus:** Universitas Pelita Bangsa

> Setiap praktikum melanjutkan project yang sama (tidak membuat aplikasi baru) pada branch tersendiri: `main` berisi Praktikum 10, `praktikum-11` berisi Praktikum 11, dan **`praktikum-12`** berisi Praktikum 12.

---

# Praktikum 12: Integrasi API dan Web Dinamis

## Tujuan Praktikum 12

1. Menjelaskan API, REST, endpoint, request, response, dan JSON.
2. Mengidentifikasi HTTP method GET, POST, PUT/PATCH, dan DELETE.
3. Membangun endpoint API sederhana pada project PHP modular.
4. Menghasilkan respons JSON dengan status HTTP yang sesuai.
5. Mengakses API menggunakan Fetch dan mengolah respons JSON.
6. Mengirim data dari browser ke server menggunakan Fetch.
7. Menerapkan validasi dan autentikasi pada endpoint yang memerlukan akses.

---

## Penyesuaian dengan Project

Contoh pada modul memakai tabel `artikel` (`judul`, `isi`). Project ini tidak memiliki tabel tersebut, sehingga API dibuat untuk resource **barang** dari tabel `data_barang` yang sudah dipakai sejak Praktikum 10. Tidak ada tabel baru dan tidak ada migrasi database pada praktikum ini.

| Modul | Project ini |
|---|---|
| `api/artikel.php` | `api/barang.php` |
| `assets/js/artikel-api.js` | `assets/js/barang-api.js` |
| `module/artikel/api-demo.php` | `module/barang/api-demo.php` (route `barang/api-demo`) |
| `judul`, `isi` | `nama`, `kategori`, `harga_beli`, `harga_jual`, `stok` |
| `$db->conn->query(...)` | method publik `get()`, `find()`, `insert()`, `update()`, `delete()` dari class Database, karena `$conn` bersifat `protected` |

---

## Perubahan dari Praktikum 11

| File | Perubahan |
|---|---|
| `api/barang.php` | **Baru.** Endpoint REST, hanya mengirim JSON (tanpa template HTML) |
| `assets/js/barang-api.js` | **Baru.** Fetch GET, POST, dan DELETE beserta loading, empty, dan error state |
| `module/barang/api-demo.php` | **Baru.** Halaman pemanggil API: tabel data, filter kategori, dan form tambah barang |
| `class/Database.php` | Ditambah `lastInsertId()` untuk respons POST |
| `index.php` | Route `barang/api-demo` didaftarkan pada whitelist |
| `template/sidebar.php` | Menu **Barang (API)** |
| `template/header.php` | Subjudul Praktikum 10-12 dan `<link rel="icon" href="data:,">` agar tidak ada error favicon 404 di Console |
| `assets/style.css` | Gaya filter dan input angka pada halaman API |

![Struktur direktori](./screenshots/praktikum12/1.png)

---

## Dokumentasi Endpoint

**Base URL:** `http://localhost/CAKRA/PWEB/Lab10Web/lab10_php_oop/api/barang.php`

| Method | URL | Akses | Keterangan | Status berhasil |
|---|---|---|---|---|
| GET | `api/barang.php` | Publik | Daftar semua barang | 200 |
| GET | `api/barang.php?kategori=Aksesoris` | Publik | Daftar barang per kategori | 200 |
| GET | `api/barang.php?id=5` | Publik | Satu barang | 200 |
| POST | `api/barang.php` | **Login + CSRF** | Tambah barang | 201 |
| PUT | `api/barang.php?id=5` | **Login + CSRF** | Ganti seluruh data barang (semua kolom wajib) | 200 |
| PATCH | `api/barang.php?id=5` | **Login + CSRF** | Ubah sebagian kolom | 200 |
| DELETE | `api/barang.php?id=5` | **Login + CSRF** | Hapus barang | 200 |

### Format request (POST / PUT / PATCH)

Header `Content-Type: application/json` dan `X-CSRF-Token: <token>`. Body berupa JSON:

```json
{
  "nama": "Mouse Wireless",
  "kategori": "Aksesoris",
  "harga_beli": 90000,
  "harga_jual": 135000,
  "stok": 6
}
```

| Kolom | Aturan |
|---|---|
| `nama` | Wajib, maksimal 30 karakter |
| `kategori` | Wajib, harus terdaftar di tabel `kategori` |
| `harga_beli`, `harga_jual`, `stok` | Wajib, bilangan bulat 0 atau lebih |

PATCH hanya memeriksa kolom yang dikirim, misalnya `{"stok": 25}`.

### Format response

Semua respons memakai `Content-Type: application/json; charset=utf-8`.

```text
// GET 200
{ "success": true, "data": [ { "id": 1, "nama": "HP Samsung Android", "kategori": "Elektronik",
  "harga_beli": 2000000, "harga_jual": 2400000, "stok": 5, "gambar": "hp_samsung.jpg" } ] }

// POST 201
{ "success": true, "message": "Barang berhasil ditambahkan", "id": 7 }

// Validasi gagal 400
{ "success": false, "message": "Nama barang wajib diisi", "errors": ["Nama barang wajib diisi", "..."] }
```

### Status yang dipakai

| Status | Kapan |
|---|---|
| 200 OK | GET, PUT/PATCH, DELETE berhasil |
| 201 Created | POST berhasil |
| 400 Bad Request | Validasi gagal, ID tidak valid, atau body bukan JSON |
| 401 Unauthorized | Endpoint tulis dipanggil tanpa login |
| 403 Forbidden | Sudah login, tetapi token CSRF tidak ada/tidak cocok |
| 404 Not Found | Barang dengan ID tersebut tidak ada |
| 405 Method Not Allowed | Method selain GET/POST/PUT/PATCH/DELETE (header `Allow` ikut dikirim) |
| 500 Internal Server Error | Kesalahan server, misalnya database tidak tersedia (pesan umum saja) |

### Autentikasi

Endpoint tulis memakai session login dari Praktikum 11 (`$_SESSION["user"]`). Karena memakai cookie session, endpoint juga memeriksa header `X-CSRF-Token` yang harus sama dengan `$_SESSION["csrf"]`. Token dikirim halaman `barang/api-demo` lewat atribut `data-csrf`, lalu dibaca oleh JavaScript. Endpoint tidak pernah melakukan redirect HTML: jika belum login, responsnya tetap JSON dengan status 401.

---

## Cara Menjalankan

1. Checkout branch Praktikum 12: `git checkout praktikum-12`.
2. Jalankan Apache dan MySQL di Laragon. Database sama dengan Praktikum 11 (`database.sql` + `migrasi_praktikum11.sql`), tidak ada migrasi baru.
3. Endpoint: `http://localhost/CAKRA/PWEB/Lab10Web/lab10_php_oop/api/barang.php`
4. Halaman pemanggil API: `http://localhost/CAKRA/PWEB/Lab10Web/lab10_php_oop/barang/api-demo` (menu **Barang (API)**).
5. Untuk mencoba POST dan DELETE, login dulu dengan akun dari Praktikum 11.

---

## Langkah Praktikum 12

### 1. Endpoint GET
`api/barang.php` adalah file PHP mandiri yang langsung mengirim JSON. Koneksi memakai class Database, dan `$conn` tidak diakses langsung:

```php
header("Content-Type: application/json; charset=utf-8");

$db = new Database();
$rows = $kategori === ""
    ? $db->get("data_barang", "", [], "id_barang")
    : $db->get("data_barang", "kategori = ?", [$kategori], "id_barang");
kirimJson(200, ["success" => true, "data" => array_map("bentukBarang", $rows)]);
```

`bentukBarang()` mengubah `id_barang` menjadi `id` dan angka menjadi integer, sehingga JSON yang dikirim rapi. Seluruh proses dibungkus `try/catch (Throwable)`: detail error hanya dicatat dengan `error_log()`, sedangkan client menerima "Terjadi kesalahan pada server".

![JSON endpoint di browser](./screenshots/praktikum12/2.png)
![Network: header request GET](./screenshots/praktikum12/3.png)
![Network: preview JSON](./screenshots/praktikum12/4.png)

### 2. Mengambil Data dengan Fetch
`barang-api.js` membaca alamat API dari atribut `data-api` yang dibentuk oleh `url("api/barang.php")`, sehingga prefix folder tidak ditulis manual. Halaman menampilkan tiga keadaan: **loading** ("Memuat data..."), **empty state** ("Belum ada data barang.") dan **error state** ("Gagal memuat data: ...").

```js
const response = await fetch(url);
if (!response.ok) {
    throw new Error(`HTTP ${response.status}`);
}
const result = await response.json();
if (!result.success) {
    throw new Error(result.message || 'Gagal mengambil data');
}
```

Data dimasukkan ke tabel dengan `textContent`, bukan `innerHTML`.

![Halaman pemanggil API (tamu)](./screenshots/praktikum12/5.png)
![Empty state: kategori tanpa barang](./screenshots/praktikum12/6.png)

### 3. Mengirim Data dengan POST
Form pada halaman API dikirim tanpa reload. JavaScript mengirim JSON beserta token CSRF:

```js
const response = await fetch(API, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': CSRF },
    body: JSON.stringify(payload)
});
```

Di server, urutan pemeriksaannya: login (401), token CSRF (403), body JSON (400), validasi kolom (400), lalu `insert()` dan respons **201**.

Tanpa login, server menolak dengan **401**, dan halaman menampilkan pesannya:

![POST tanpa login](./screenshots/praktikum12/7.png)
![Network: 401 Unauthorized](./screenshots/praktikum12/8.png)

Setelah login, kolom Aksi muncul. Untuk menguji validasi server, atribut `required` pada form dimatikan sementara di browser:

![Halaman API setelah login](./screenshots/praktikum12/9.png)
![POST tidak valid](./screenshots/praktikum12/10.png)
![Network: 400 dan daftar error](./screenshots/praktikum12/11.png)

POST valid menghasilkan **201**, dan tabel dimuat ulang lewat `loadBarang()`:

![POST berhasil](./screenshots/praktikum12/12.png)
![Network: 201 Created](./screenshots/praktikum12/13.png)
![Network: request payload](./screenshots/praktikum12/14.png)
![Data tersimpan di database](./screenshots/praktikum12/15.png)

### 4. Karakter HTML dan DELETE
Barang dengan nama `<script>alert("xss")</script>` ditampilkan sebagai teks biasa dan tidak dieksekusi. Barang tersebut lalu dihapus dengan tombol Hapus (Fetch DELETE):

![Karakter HTML tampil sebagai teks](./screenshots/praktikum12/16.png)
![DELETE berhasil](./screenshots/praktikum12/17.png)

### 5. Error Jaringan dan Database
Browser dibuat offline (DevTools offline mode), lalu tombol **Muat Ulang** diklik. Fetch gagal dan pesan error tampil di halaman:

![Fetch gagal jaringan](./screenshots/praktikum12/18.png)

MySQL dihentikan sementara. Endpoint mengirim **500** dengan pesan umum, tanpa detail koneksi database. Halaman yang sudah terbuka menampilkan "Gagal memuat data: HTTP 500". Setelah pengujian, MySQL dijalankan kembali.

![Database tidak tersedia: JSON 500](./screenshots/praktikum12/19.png)
![Database tidak tersedia: halaman](./screenshots/praktikum12/20.png)

### 6. Pengayaan PUT/PATCH dan DELETE
ID dikirim lewat query string dan divalidasi dengan `filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT)`. PUT mewajibkan semua kolom, sedangkan PATCH hanya kolom yang dikirim. DELETE memeriksa jumlah baris yang terhapus: jika 0, responsnya 404. Semua query memakai prepared statement melalui class Database. Pengujian dilakukan dengan curl (login dan token CSRF diambil otomatis di awal script):

![Uji PUT, PATCH, DELETE, dan 405 dengan curl](./screenshots/praktikum12/21.png)

### 7. Fitur Praktikum 10-11 Tetap Berjalan
Barang yang ditambahkan lewat API juga muncul di halaman CRUD Praktikum 10. Login, logout, dan route terproteksi dari Praktikum 11 tidak diubah.

![CRUD Praktikum 10 setelah memakai API](./screenshots/praktikum12/22.png)

---

## Hasil Pengujian (Skenario Modul)

| No | Skenario | Hasil | Screenshot |
|---|---|---|---|
| 1 | GET endpoint barang | 200, JSON daftar barang | 2, 3, 4 |
| 2 | GET saat data kosong | `data: []`, halaman menampilkan "Belum ada data barang." | 6 |
| 3 | POST tanpa nama/harga | 400 dan daftar pesan validasi | 10, 11 |
| 4 | POST tanpa login | 401 dan JSON, bukan redirect HTML | 7, 8 |
| 5 | POST valid setelah login | 201 dan data tersimpan | 12, 13, 14, 15 |
| 6 | Method tidak didukung (OPTIONS) | 405 "Method tidak diizinkan" | 21 |
| 7 | Database tidak tersedia | 500 dengan pesan umum | 19, 20 |
| 8 | Fetch gagal jaringan | "Gagal memuat data: Failed to fetch" | 18 |
| 9 | Data berisi karakter HTML | Tampil sebagai teks, tidak dieksekusi | 16 |

Tambahan: respons 405 juga menyertakan header `Allow: GET, POST, PUT, PATCH, DELETE` (dicek dengan `curl -i`). Request tanpa token CSRF ditolak dengan 403. Body yang bukan JSON dan ID yang tidak valid ditolak dengan 400, sedangkan ID yang tidak ada menghasilkan 404.

---

## Keamanan API yang Diterapkan

- Validasi input dilakukan di server; atribut `required` pada form hanya membantu pengguna.
- Semua query memakai prepared statement melalui method class Database.
- Status HTTP sesuai, dan detail exception/database tidak dikirim ke client (`display_errors` dimatikan khusus endpoint, error dicatat di log).
- `Content-Type: application/json; charset=utf-8` pada setiap respons.
- POST, PUT, PATCH, dan DELETE wajib login dan wajib token CSRF di header `X-CSRF-Token`.
- Tidak ada password atau secret di JavaScript; token CSRF berasal dari session dan berbeda tiap session.
- Respons API hanya berisi kolom barang, tanpa data pengguna maupun `password_hash`.
- Data ditampilkan dengan `textContent`, sehingga karakter HTML tidak dieksekusi.

---

## Kendala dan Langkah Debugging (Praktikum 12)

1. **Tabel `artikel` dari contoh modul tidak ada di project.** Diatasi dengan membuat API untuk tabel `data_barang` yang sudah dipakai sejak Praktikum 10.
2. **`$db->conn` pada contoh modul tidak bisa diakses** karena `$conn` di class Database bersifat `protected`. Endpoint memakai method publik yang sudah ada (`get`, `find`, `insert`, `update`, `delete`) dan satu method baru, `lastInsertId()`.
3. **Warning PHP berisiko merusak JSON.** Saat MySQL dimatikan, `new mysqli()` memunculkan warning yang tercetak sebelum JSON. Diatasi dengan `ini_set("display_errors", "0")` di endpoint, sehingga warning hanya masuk log server. Hasilnya dicek dengan `curl -i` (status 500, body tetap JSON valid).
4. **Halaman `barang/api-demo` tidak bisa dibuka saat database mati**, karena router membuat object Database sebelum module dijalankan dan menampilkan "Koneksi database gagal.". Skenario 7 diuji dengan membuka halaman lebih dulu, lalu menghentikan MySQL dan menekan **Muat Ulang**, sehingga yang terlihat adalah respons 500 dari API.
5. **Prefix `/Lab10Web/` pada contoh Fetch tidak sesuai lokasi project.** Alamat API dikirim dari PHP lewat atribut `data-api` yang dibentuk fungsi `url()`.
6. **Console menampilkan error `favicon.ico` 404.** Error ini tidak berkaitan dengan API, tetapi mengganggu saat memeriksa Console. Diatasi dengan `<link rel="icon" href="data:,">` di template header.

Debugging dilakukan lewat DevTools Network (URL, method, status, payload, response), DevTools Console, `curl -i` untuk melihat header respons, dan query langsung ke MySQL untuk memastikan data tersimpan.

---

## Pertanyaan Pemahaman (Praktikum 12)

#### 1. Apa perbedaan API dan REST API?
API adalah antarmuka agar satu perangkat lunak dapat berkomunikasi dengan perangkat lunak lain, bentuknya bisa apa saja (library, SOAP, RPC). REST API adalah API berbasis HTTP yang mengikuti gaya REST: data diperlakukan sebagai resource dengan URL tertentu (`/api/barang.php`), operasinya ditentukan oleh HTTP method, dan setiap request berdiri sendiri (stateless).

#### 2. Apa fungsi endpoint?
Endpoint adalah alamat yang menerima request untuk resource tertentu. Pada project ini `api/barang.php` adalah endpoint resource barang, dan method yang dipakai menentukan operasinya (membaca, menambah, mengubah, atau menghapus).

#### 3. Jelaskan perbedaan GET, POST, PUT/PATCH, dan DELETE.
GET membaca data tanpa mengubahnya. POST membuat data baru. PUT mengganti seluruh data resource sehingga semua kolom wajib dikirim, sedangkan PATCH hanya mengubah kolom yang dikirim. DELETE menghapus resource.

#### 4. Mengapa API sering menggunakan JSON?
JSON ringkas, mudah dibaca manusia, dan dapat diolah langsung oleh JavaScript (`response.json()`) maupun PHP (`json_encode`/`json_decode`). Strukturnya juga mendukung objek, array, angka, boolean, dan null, sehingga cocok untuk pertukaran data antarbahasa.

#### 5. Apa perbedaan request body JSON dengan form-urlencoded?
Form-urlencoded mengirim pasangan `nama=nilai&stok=5` dan otomatis dibaca PHP ke `$_POST`; semua nilainya berupa teks dan datanya datar. Body JSON (`Content-Type: application/json`) mengirim struktur data yang dapat bertingkat dan bertipe, tetapi tidak masuk ke `$_POST`, sehingga dibaca dengan `json_decode(file_get_contents("php://input"), true)`.

#### 6. Mengapa response.ok perlu diperiksa sebelum memproses Fetch?
Fetch hanya gagal (reject) jika terjadi masalah jaringan. Respons 400, 401, atau 500 tetap dianggap berhasil oleh Fetch. Dengan memeriksa `response.ok` (status 200-299), aplikasi dapat menampilkan pesan error dan tidak memproses respons gagal sebagai data.

#### 7. Apa fungsi JSON.stringify() dan response.json()?
`JSON.stringify()` mengubah objek JavaScript menjadi teks JSON untuk dikirim sebagai body request. `response.json()` membaca body respons dan mengubah teks JSON dari server menjadi objek JavaScript.

#### 8. Mengapa POST harus divalidasi di server?
Validasi di browser dapat dilewati, misalnya dengan menghapus atribut `required`, memakai curl, atau mengirim request langsung. Hanya validasi di server yang menjamin data yang masuk ke database benar dan aman.

#### 9. Mengapa API berbasis session cookie perlu mempertimbangkan CSRF?
Browser otomatis menyertakan cookie session pada setiap request ke domain tersebut, termasuk request yang dipicu situs lain. Tanpa perlindungan, situs berbahaya dapat membuat browser pengguna yang sedang login mengirim POST/DELETE ke API. Token CSRF di header `X-CSRF-Token` hanya diketahui halaman aplikasi sendiri, sehingga request dari situs lain ditolak.

#### 10. Apa perbedaan status 401, 403, 404, dan 500?
401 berarti client belum terautentikasi (belum login). 403 berarti client dikenali tetapi tidak berhak, misalnya token CSRF tidak valid atau role tidak sesuai. 404 berarti resource tidak ditemukan. 500 berarti terjadi kesalahan di sisi server, misalnya database tidak tersedia.

---

# Praktikum 11: Autentikasi dan Manajemen Sesi PHP

## Tujuan Praktikum 11

1. Memahami autentikasi, otorisasi, session, dan cookie.
2. Mengembangkan registrasi pengguna dengan password hash.
3. Mengimplementasikan login, logout, dan verifikasi password.
4. Mengelola session PHP dan membatasi akses route berdasarkan status login/role.
5. Mengintegrasikan fitur autentikasi dengan Database, router, module, dan template Praktikum 10.

---

## Perubahan dari Praktikum 10

| File | Perubahan |
|---|---|
| `class/Auth.php` | **Baru.** `check()`, `user()`, `requireLogin()`, `requireRole()` |
| `class/Database.php` | Ditambah `findUserByEmail()`, `registerUser()`, `getUsersWithRole()`. `insertUser()` (Latihan 3 P10) kini mengisi hash acak karena `password_hash` wajib |
| `index.php` | `session_start()` dipindah ke baris paling awal, memuat `Auth.php`, menambah route auth/dashboard/profil/admin, `$protectedRoutes`, dan `$roleRoutes` |
| `module/auth/` | **Baru.** `register.php`, `login.php`, `logout.php` |
| `module/dashboard/index.php` | **Baru.** Dashboard terproteksi |
| `module/profil/index.php` | **Baru.** Halaman profil dari session (Latihan 13 no. 4) |
| `module/admin/kelola.php` | **Baru.** Route khusus role admin (pengayaan 12.2) |
| `template/sidebar.php` | Menu berbeda untuk tamu dan pengguna login, menu Kelola Pengguna hanya untuk admin |
| `template/header.php` | Menampilkan status login |
| `module/barang/index.php`, `module/kategori/index.php` | Tombol tambah/ubah/hapus hanya tampil setelah login |
| `migrasi_praktikum11.sql` | **Baru.** Migrasi tabel `users` |

![Struktur direktori](./screenshots/praktikum11/1.png)

---

## Konfigurasi Database dan Perubahan Skema `users`

Konfigurasi koneksi tetap di `lab10_php_oop/config.php` (database `latihan_oop`). Tabel `users` Praktikum 10 sudah berisi data, sehingga ditambah kolom dengan **migrasi bertahap** (`migrasi_praktikum11.sql`):

```sql
-- 1. tambah kolom, password_hash sementara boleh NULL
ALTER TABLE users
    ADD COLUMN password_hash VARCHAR(255) NULL,
    ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';

-- 2. akun lama diisi hash dari string acak (bukan password teks biasa)
UPDATE users SET password_hash = '$2y$12$...' WHERE password_hash IS NULL;

-- 3. setelah semua baris terisi, kolom dijadikan NOT NULL
ALTER TABLE users MODIFY password_hash VARCHAR(255) NOT NULL;
```

Struktur akhir tabel `users`:

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | INT | Primary key, auto increment |
| `nama` | VARCHAR(100) | Wajib |
| `email` | VARCHAR(120) | Wajib, **UNIQUE** |
| `password_hash` | VARCHAR(255) | Wajib, hasil `password_hash()` |
| `role` | VARCHAR(20) | Default `user` |

---

## Cara Menjalankan

1. Checkout branch Praktikum 11: `git checkout praktikum-11`.
2. Jalankan Apache dan MySQL di Laragon.
3. Import database (jika belum ada), lalu migrasi:
   ```text
   mysql -u root < database.sql
   mysql -u root < migrasi_praktikum11.sql
   ```
4. Buka `http://localhost/CAKRA/PWEB/Lab10Web/lab10_php_oop/auth/register`, lalu daftarkan akun.
5. Untuk mencoba role admin, daftarkan akun lalu ubah role-nya lewat database:
   ```sql
   UPDATE users SET role = 'admin' WHERE email = 'admin@example.com';
   ```

---

## Akun Uji

Password tidak dicantumkan. Semua akun dibuat melalui halaman registrasi, sehingga password tersimpan sebagai hash.

| Email | Role | Keterangan |
|---|---|---|
| `angger.cakra@student.pelitabangsa.ac.id` | user | Akun uji user biasa |
| `admin@example.com` | admin | Didaftarkan sebagai user, lalu role diubah lewat SQL |
| `angger@example.com` | user | Akun lama dari Praktikum 10, diberi hash acak sehingga tidak bisa login |

---

## Daftar Route

| Route | Akses | Keterangan |
|---|---|---|
| `barang/index` (default) | Publik | Daftar barang; tanpa login tidak ada tombol tambah/ubah/hapus |
| `kategori/index` | Publik | Daftar kategori |
| `auth/register` | Publik | Registrasi (role selalu `user`) |
| `auth/login` | Publik | Login |
| `auth/logout` | Publik | Hapus session dan cookie session |
| `dashboard/index` | **Login** | Dashboard |
| `profil/index` | **Login** | Profil dari session |
| `barang/tambah`, `barang/ubah`, `barang/hapus` | **Login** | CRUD barang |
| `kategori/tambah`, `kategori/ubah` | **Login** | CRUD kategori |
| `admin/kelola` | **Role admin** | Daftar pengguna dan role-nya |
| route lain | - | 404 |

Pemeriksaan dilakukan di `index.php` sebelum template dimuat:

```php
$protectedRoutes = ["dashboard/index", "profil/index", "barang/tambah", "barang/ubah",
                    "barang/hapus", "kategori/tambah", "kategori/ubah"];
$roleRoutes = ["admin/kelola" => "admin"];

if (isset($roleRoutes[$routeKey])) {
    Auth::requireRole($roleRoutes[$routeKey]);
} elseif (in_array($routeKey, $protectedRoutes, true)) {
    Auth::requireLogin();
}
```

---

## Langkah Praktikum 11

### 1. Class Auth
`class/Auth.php` memusatkan pemeriksaan login dan role. Jika belum login, `requireLogin()` mengarahkan ke `auth/login` dengan pesan "Silakan login terlebih dahulu.", sedangkan `requireRole()` menghentikan request dengan status **403**. URL redirect memakai fungsi `url()` dari `index.php`, sehingga otomatis sesuai folder project (bukan `/Lab10Web/` seperti contoh modul).

### 2. Registrasi
Form memakai HTML native (`required`, `minlength="8"`, `type="email"`), tetapi validasi utama tetap di server:

```php
if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $pesan = "Nama dan email yang valid wajib diisi.";
} elseif (strlen($password) < 8) {
    $pesan = "Password minimal 8 karakter.";
} elseif ($password !== $konfirmasi) {
    $pesan = "Konfirmasi password tidak sama.";
} elseif ($db->findUserByEmail($email)) {
    $pesan = "Email sudah terdaftar.";
} else {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $db->registerUser($nama, $email, $hash);   // role selalu "user"
}
```

Untuk menguji validasi server, atribut `required`/`minlength` dimatikan sementara di browser.

![Tamu](./screenshots/praktikum11/2.png)
![Form registrasi](./screenshots/praktikum11/3.png)
![Data kosong / email tidak valid](./screenshots/praktikum11/4.png)
![Password kurang dari 8](./screenshots/praktikum11/5.png)
![Email sudah terdaftar](./screenshots/praktikum11/6.png)
![Registrasi berhasil](./screenshots/praktikum11/7.png)

### 3. Hash Password di Database
Kolom `password_hash` berisi hash berawalan `$2y$12$` (bcrypt dari `PASSWORD_DEFAULT`), bukan password asli. Database dicek dengan MySQL client karena phpMyAdmin tidak tersedia di Laragon yang dipakai.

![Hash password](./screenshots/praktikum11/8.png)

### 4. Login dan Session
```php
$user = $db->findUserByEmail($email);
if ($user && password_verify($password, $user["password_hash"])) {
    session_regenerate_id(true);
    $_SESSION["user"] = [
        "id" => (int) $user["id"], "nama" => $user["nama"],
        "email" => $user["email"], "role" => $user["role"],
        "login_at" => date("d-m-Y H:i:s"),
    ];
    redirect("dashboard/index");
}
$pesan = "Email atau password tidak sesuai.";
```

Pesan gagal dibuat umum, dan password maupun `password_hash` tidak disimpan ke session.

![Login salah](./screenshots/praktikum11/9.png)
![Dashboard tanpa login](./screenshots/praktikum11/10.png)
![Login berhasil](./screenshots/praktikum11/11.png)
![Profil](./screenshots/praktikum11/12.png)
![CRUD setelah login](./screenshots/praktikum11/13.png)

### 5. Logout
`auth/logout` mengosongkan `$_SESSION`, menghapus cookie session, lalu memanggil `session_destroy()`. Setelah logout, route terproteksi kembali diarahkan ke halaman login.

![Logout](./screenshots/praktikum11/14.png)
![Akses setelah logout](./screenshots/praktikum11/15.png)

### 6. Hak Akses Role
Route `admin/kelola` hanya untuk role `admin`. Role tidak bisa dipilih di form registrasi: walaupun request diberi `role=admin`, akun tetap tersimpan sebagai `user`. Role admin diatur dari database.

![404](./screenshots/praktikum11/16.png)
![User ke route admin: 403](./screenshots/praktikum11/17.png)
![Ubah role lewat SQL](./screenshots/praktikum11/18.png)
![Admin membuka kelola pengguna](./screenshots/praktikum11/19.png)

---

## Hasil Pengujian (Skenario Modul)

| No | Skenario | Hasil | Screenshot |
|---|---|---|---|
| 1 | Akses `/auth/register` | Form registrasi tampil | 3 |
| 2 | Data kosong / email tidak valid | "Nama dan email yang valid wajib diisi." | 4 |
| 3 | Password kurang dari 8 karakter | "Password minimal 8 karakter." | 5 |
| 4 | Email sudah digunakan | "Email sudah terdaftar." | 6 |
| 5 | Registrasi valid | Tersimpan, password berupa hash | 7, 8 |
| 6 | Login password salah | "Email atau password tidak sesuai." | 9 |
| 7 | Login benar | Session dibuat, dashboard terbuka | 11 |
| 8 | Dashboard tanpa login | Dialihkan ke login | 10 |
| 9 | Refresh dashboard/profil | Status login tetap aktif | 12 |
| 10 | Logout lalu akses route terproteksi | Session berakhir, akses ditolak | 14, 15 |
| 11 | Route tak terdaftar | 404 | 16 |
| 12 | Role user membuka route admin | 403 | 17 |

Tambahan: konfirmasi password berbeda ditolak ("Konfirmasi password tidak sama."), dan pengiriman `role=admin` lewat form registrasi diabaikan.

---

## Kendala dan Solusi (Praktikum 11)

1. **Tabel `users` sudah berisi data sehingga `ADD COLUMN ... NOT NULL` dari modul tidak bisa langsung dipakai.** Diatasi dengan migrasi bertahap: kolom ditambah sebagai NULL, akun lama diisi hash acak, lalu kolom diubah menjadi NOT NULL.
2. **Halaman Latihan 3 Praktikum 10 (`user.php`) gagal menyimpan setelah migrasi** karena `password_hash` wajib diisi. Diatasi dengan mengubah `insertUser()` agar mengisi hash acak.
3. **Pesan "Anda sudah logout" tidak muncul.** Setelah `session_destroy()` lalu `session_start()`, PHP memakai ID session yang sama tanpa mengirim cookie baru, padahal cookie lama baru saja dihapus. Diatasi dengan `session_regenerate_id(true)` setelah `session_start()` di `logout.php`.
4. **URL redirect pada contoh modul (`/Lab10Web/auth/login`) tidak sesuai lokasi project.** Diatasi dengan memakai fungsi `url()` yang membentuk path dari lokasi `index.php`.

---

## Pertanyaan Pemahaman (Praktikum 11)

#### 1. Apa perbedaan autentikasi dan otorisasi?
Autentikasi memastikan identitas pengguna, misalnya memeriksa email dan password saat login. Otorisasi menentukan apa yang boleh diakses pengguna setelah identitasnya diketahui, misalnya hanya admin yang boleh membuka `admin/kelola`.

#### 2. Mengapa password tidak boleh disimpan sebagai teks biasa?
Jika database bocor, semua password langsung terbaca dan bisa dipakai di aplikasi lain milik pengguna. Hash satu arah membuat password asli tidak bisa dikembalikan dari data yang tersimpan.

#### 3. Apa perbedaan password_hash() dan password_verify()?
`password_hash()` membuat hash (dengan salt acak) dari password saat registrasi. `password_verify()` mencocokkan password yang diketik saat login dengan hash yang tersimpan, karena hash yang sama tidak bisa dibuat ulang dengan `password_hash()`.

#### 4. Apa fungsi session_start() dan mengapa dipanggil sebelum output?
`session_start()` memulai atau melanjutkan session dan mengisi `$_SESSION`. Fungsi ini mengirim header cookie, jadi harus dipanggil sebelum ada output HTML; jika tidak, muncul error "headers already sent".

#### 5. Mengapa session_regenerate_id(true) dipanggil setelah login?
Untuk membuat ID session baru dan menghapus yang lama, sehingga ID session yang mungkin sudah diketahui penyerang sebelum login tidak bisa dipakai (mencegah session fixation).

#### 6. Data apa yang layak disimpan ke session?
Data identitas yang dibutuhkan aplikasi, seperti id, nama, email, dan role. Password dan `password_hash` tidak boleh disimpan di session.

#### 7. Mengapa route dashboard harus diperiksa di sisi server?
Karena pengguna bisa langsung mengetik URL dashboard tanpa melalui menu. Hanya pemeriksaan di server (`Auth::requireLogin()` di router) yang benar-benar menolak akses tanpa login.

#### 8. Apa perbedaan menyembunyikan menu dan membatasi akses route?
Menyembunyikan menu hanya mengubah tampilan, sedangkan route tetap bisa dibuka lewat URL. Membatasi akses route berarti server menolak request yang tidak berhak (redirect ke login atau 403).

#### 9. Mengapa role tidak boleh dipilih bebas saat registrasi publik?
Karena siapa pun bisa mendaftar sebagai admin dan mendapat hak akses penuh. Role harus ditentukan server (`registerUser()` selalu memakai `user`) dan diubah hanya oleh pihak berwenang.

#### 10. Jelaskan alur login hingga dashboard ditampilkan.
Pengguna mengirim email dan password ke `auth/login`. Server mencari akun dengan `findUserByEmail()`, lalu memeriksa password dengan `password_verify()`. Jika cocok, ID session diregenerasi, data user disimpan ke `$_SESSION["user"]`, dan pengguna diarahkan ke `dashboard/index`. Router memeriksa `Auth::requireLogin()`, lalu template dan isi dashboard ditampilkan.

---

# Praktikum 10: PHP OOP dan Framework Modular

## Deskripsi Project

Project berisi latihan dasar OOP pada PHP (class Mobil, Mahasiswa, dan Produk), class library `Form` dan `Database`, serta aplikasi CRUD **Data Barang** dari praktikum sebelumnya yang dibangun ulang menjadi aplikasi modular. Aplikasi memakai front controller `index.php`, routing dengan `PATH_INFO`, template header/sidebar/footer, dan URL rewrite melalui `.htaccess`.

---

## Tujuan Praktikum

1. Memahami konsep dasar OOP pada PHP serta hubungan class, object, property, method, constructor, dan visibility.
2. Membuat class dan object menggunakan operator new serta menerapkan method.
3. Membuat class library yang dapat digunakan kembali, khususnya Form dan Database.
4. Menggunakan Form untuk menghasilkan field text, password, textarea, select, radio, dan checkbox.
5. Mengelola koneksi dan operasi database melalui class Database.
6. Menyusun aplikasi dengan direktori class, module, template, dan konfigurasi.
7. Menerapkan front controller, routing, halaman 404, dan URL rewrite melalui .htaccess.

---

## Kebutuhan Perangkat

- Laragon (Apache 2.4.58 dengan mod_rewrite, PHP 8.3, MySQL 8.0.30)
- Visual Studio Code
- Google Chrome

---

## Instalasi dan Konfigurasi Database

1. Jalankan Laragon, klik **Start All** sampai Apache dan MySQL berjalan.
2. Letakkan folder project di `C:\laragon\www\CAKRA\PWEB\Lab10Web`.
3. Import database:
   ```text
   mysql -u root < database.sql
   ```
   Script ini membuat database `latihan_oop` dengan tiga tabel:
   - `users`: untuk Latihan 3 (class Database)
   - `data_barang`: CRUD dari praktikum sebelumnya, berisi 3 data awal
   - `kategori`: untuk latihan pengayaan D, berisi Komputer, Elektronik, dan Hand Phone
4. Konfigurasi koneksi ada di `lab10_php_oop/config.php`:
   ```php
   $config = [
       "host"     => "localhost",
       "username" => "root",
       "password" => "",
       "db_name"  => "latihan_oop"
   ];
   ```
5. Sesuaikan `RewriteBase` pada `lab10_php_oop/.htaccess` dengan lokasi folder (`/CAKRA/PWEB/Lab10Web/lab10_php_oop/`).
6. Buka `http://localhost/CAKRA/PWEB/Lab10Web/lab10_php_oop/barang/index`.

---

## Struktur Folder

```text
Lab10Web/
├── .gitignore
├── README.md
├── index.html
├── database.sql
├── screenshots/
└── lab10_php_oop/
    ├── .htaccess
    ├── config.php
    ├── index.php            (front controller / router)
    ├── class/
    │   ├── Database.php
    │   ├── Form.php
    │   ├── Mahasiswa.php    (Latihan 1)
    │   └── Produk.php       (Pengayaan A)
    ├── module/
    │   ├── barang/
    │   │   ├── index.php
    │   │   ├── tambah.php
    │   │   ├── ubah.php
    │   │   ├── hapus.php
    │   │   └── _form.php    (form barang memakai class Form)
    │   └── kategori/
    │       ├── index.php
    │       ├── tambah.php
    │       └── ubah.php
    ├── template/
    │   ├── header.php
    │   ├── sidebar.php
    │   └── footer.php
    ├── assets/
    │   ├── style.css
    │   └── gambar/
    ├── mobil.php            (2.2 class Mobil)
    ├── mahasiswa.php        (Latihan 1)
    ├── produk.php           (Pengayaan A)
    ├── form_input.php       (4.2 + Latihan 2)
    ├── proses_form.php      (penerima POST Latihan 2)
    ├── cek_koneksi.php      (5.3 uji koneksi)
    └── user.php             (6 + Latihan 3)
```

![Struktur direktori](./screenshots/1.png)

---

## Daftar Route

Semua route melewati `index.php` dan harus terdaftar di whitelist `$routes`:

| URL | File | Keterangan |
|---|---|---|
| `/lab10_php_oop/` atau `/barang/index` | `module/barang/index.php` | Daftar barang (default) |
| `/barang/tambah` | `module/barang/tambah.php` | Tambah barang |
| `/barang/ubah?id=...` | `module/barang/ubah.php` | Ubah barang |
| `/barang/hapus` | `module/barang/hapus.php` | Hapus barang, hanya POST |
| `/kategori/index` | `module/kategori/index.php` | Daftar kategori |
| `/kategori/tambah` | `module/kategori/tambah.php` | Tambah kategori |
| `/kategori/ubah?id=...` | `module/kategori/ubah.php` | Ubah kategori |
| route lain (misal `/admin/rahasia`) | - | 404 - Modul atau halaman tidak ditemukan |

---

## Panduan Screenshot

| No | Bagian | Yang Ditampilkan |
|---|---|---|
| 1 | Struktur direktori | Folder class, module, template, assets, dan file inti. |
| 2 | Class Mobil | Dua object Mobil, warna object pertama diubah. |
| 3 | Latihan 1 | Tiga object Mahasiswa, hanya `$mhs2` yang berubah. |
| 4 | Pengayaan A | Class Produk: ubahHarga(), tambahStok(), dan nilai tidak valid ditolak. |
| 5 | Class Form | Form berisi text, password, date, radio, select, checkbox, dan textarea. |
| 6 | Latihan 2 | Halaman penerima POST, hobi terkirim 2 nilai. |
| 7 | Class Database | Koneksi database berhasil. |
| 8 | Latihan 3 | Insert user berhasil dan data tampil. |
| 9 | Latihan 3 | Email yang sama ditolak (gagal disimpan). |
| 10 | Latihan 3 | Hapus user berhasil. |
| 11 | Template & routing | `/barang/index` dengan header, sidebar, footer. |
| 12 | Validasi | Input tidak valid, pesan error tampil dan data tidak hilang. |
| 13 | Create | Form tambah TV Samsung 32" dengan gambar. |
| 14 | Create | Data berhasil ditambahkan. |
| 15 | Update | Form ubah berisi data lama. |
| 16 | Update | Data berhasil diubah. |
| 17 | Delete | Konfirmasi hapus HP OPPO Android. |
| 18 | Delete | Data berhasil dihapus. |
| 19 | Pengayaan D | Kategori "Aksesoris" ditambahkan. |
| 20 | Pengayaan D | Form ubah kategori Komputer. |
| 21 | Pengayaan D | Kategori berubah menjadi "Komputer & Laptop". |
| 22 | Routing | `/admin/rahasia` menghasilkan 404. |

---

## Langkah Praktikum

### 1. Class Mobil (Bagian 2.2)
Class `Mobil` memiliki property `private` (warna, merk, harga), constructor dengan nilai default, method `gantiWarna()`, dan `tampilkanInfo()`.

```php
$mobilA = new Mobil();
$mobilB = new Mobil("Hijau", "Toyota", 250000000);
$mobilA->gantiWarna("Merah");
```

**Hasil:** object `$mobilA` berubah warna dari Biru menjadi Merah, sedangkan `$mobilB` tetap Hijau. Dua object dari class yang sama menyimpan datanya masing-masing.

![Class Mobil](./screenshots/2.png)

---

### 2. Latihan 1 - Class Mahasiswa
`class/Mahasiswa.php` berisi property `nim`, `nama`, `programStudi`, constructor untuk mengisi ketiganya, serta method `tampilkanData()` dan `ubahProgramStudi()`.

```php
$mhs1 = new Mahasiswa("312510054", "Angger Cakra Wicaksono", "Teknik Informatika");
$mhs2 = new Mahasiswa("312510011", "Siti Rahma", "Sistem Informasi");
$mhs3 = new Mahasiswa("312510027", "Budi Santoso", "Teknik Industri");

$mhs2->ubahProgramStudi("Teknik Informatika");
```

**Hasil:** hanya `$mhs2` yang program studinya berubah (kotak kuning), sedangkan `$mhs1` dan `$mhs3` tetap. Hal ini membuktikan bahwa object bersifat independen.

![Latihan 1](./screenshots/3.png)

---

### 3. Latihan Pengayaan A - Class Produk
`class/Produk.php` berisi property `private` kode, nama, harga, dan stok, serta method `ubahHarga()`, `tambahStok()`, dan `tampilkanInfo()`. Method menolak nilai yang tidak valid (harga negatif, stok tambahan 0 atau negatif), sehingga data hanya bisa diubah lewat method.

![Class Produk](./screenshots/4.png)

---

### 4. Class Form (Bagian 4 dan Latihan 2)
`class/Form.php` menyimpan daftar field lalu menampilkannya dalam `<table>`. Pengembangan untuk Latihan 2:

1. Tipe `date` untuk tanggal lahir.
2. Atribut `required`, dikirim lewat parameter kelima `addField()`, misalnya `["required" => true]`.
3. Nilai `default`, contohnya agama "Islam" dan alamat "Cikarang, Bekasi".
4. Halaman penerima POST (`proses_form.php`) menampilkan data dengan `htmlspecialchars()`. Password tidak ditampilkan.
5. Checkbox memakai `name="hobi[]"` sehingga beberapa nilai terkirim sebagai array.

```php
$form = new Form("proses_form.php", "Simpan Data");
$form->addField("tanggal_lahir", "Tanggal Lahir", "date", [], ["required" => true]);
$form->addField("agama", "Agama", "select", [...], ["default" => "Islam"]);
$form->addField("hobi", "Hobi", "checkbox", [...]);
$form->displayForm();
```

Selain itu ditambahkan method `setValues()` untuk mengisi ulang nilai form (data lama atau input saat error) dan `addHidden()` untuk field tersembunyi seperti token CSRF.

**Pengujian:** semua jenis input diisi, hobi Membaca dan Coding dicentang, lalu halaman penerima menampilkan "Membaca, Coding (2 dipilih)". Input berisi `<b>O'Neil</b>` juga diuji dan tampil sebagai teks `&lt;b&gt;O&#039;Neil&lt;/b&gt;`, sehingga tidak dirender sebagai HTML.

![Class Form](./screenshots/5.png)
![Penerima POST](./screenshots/6.png)

---

### 5. Class Database (Bagian 5 dan Latihan 3)
`class/Database.php` membaca `config.php`, membuka koneksi MySQLi, dan melempar `RuntimeException` jika koneksi gagal. Method yang tersedia:

| Method | Fungsi |
|---|---|
| `query($sql)` | Menjalankan query biasa |
| `getAllUsers()` | Membaca seluruh data users |
| `insertUser($nama, $email)` | Insert user dengan prepared statement |
| `deleteUser($id)` | Hapus user dengan prepared statement |
| `get($table, $where, $nilai, $orderBy)` | Membaca banyak baris |
| `find($table, $kolomId, $id)` | Membaca satu baris |
| `insert($table, $data)` | Insert dari array asosiatif |
| `update($table, $data, $kolomId, $id)` | Update berdasarkan id |
| `delete($table, $kolomId, $id)` | Delete berdasarkan id |

Semua method yang menerima input memakai **prepared statement**. Nama tabel dan kolom tidak bisa dijadikan parameter, jadi dibatasi dengan regex `^[a-z_][a-z0-9_]*$` oleh method `cekNama()`.

**Pengujian Latihan 3 (`user.php`):**
1. `cek_koneksi.php` menampilkan "Koneksi database berhasil." (Screenshot 7).
2. Insert Angger dan Siti berhasil, lalu data tampil dari `getAllUsers()` (Screenshot 8).
3. Insert dengan email yang sudah ada gagal karena kolom email `UNIQUE`, dan muncul pesan gagal (Screenshot 9).
4. Hapus Siti berhasil dengan pesan "Data berhasil dihapus." (Screenshot 10).

**Mengapa input tidak boleh digabung langsung ke SQL?** Jika input ditempel ke string SQL, pengguna dapat menyisipkan perintah SQL sendiri (SQL injection), misalnya `' OR '1'='1`, untuk membaca atau menghapus data. Dengan prepared statement, struktur query dikirim terpisah dari nilainya, sehingga input selalu dianggap data, bukan perintah.

![Koneksi berhasil](./screenshots/7.png)
![Insert user](./screenshots/8.png)
![Email duplikat](./screenshots/9.png)
![Hapus user](./screenshots/10.png)

---

### 6. Tugas Integrasi - Aplikasi Modular
CRUD Data Barang dari praktikum 8/9 disusun ulang mengikuti struktur bagian 7.1:

- **`index.php`** sebagai front controller: memuat class library, membaca `PATH_INFO`, mencocokkan route dengan whitelist, lalu memuat template dan modul.
- **`template/`** berisi header, sidebar (menu Barang dan Kategori dengan menu aktif), dan footer yang dipakai semua halaman.
- **`module/barang/`** berisi halaman CRUD. Form tambah dan ubah dibangun dengan **class Form** (`_form.php`), dan semua operasi data memakai **class Database**.
- **`.htaccess`** meneruskan URL `/barang/index` ke `index.php/barang/index`.

```php
$path = $_SERVER["PATH_INFO"] ?? "/barang/index";
$segments = array_values(array_filter(explode("/", trim($path, "/"))));
$module = $segments[0] ?? "barang";
$page   = $segments[1] ?? "index";
$routeKey = $module . "/" . $page;

if (isset($routes[$routeKey])) {
    require $routes[$routeKey];
} else {
    http_response_code(404);
    echo "<h2>404 - Modul atau halaman tidak ditemukan</h2>";
}
```

**Pengujian CRUD:**
1. **Read:** `/barang/index` menampilkan 3 barang dengan template lengkap (Screenshot 11).
2. **Validasi (Pengayaan B):** nama dikosongkan, harga jual "35jt", dan stok "-1" menghasilkan 3 pesan error, sementara isian lain tetap tersimpan di form (Screenshot 12).
3. **Create (Pengayaan C, karakter khusus):** menambah `TV Samsung 32"` (ada tanda kutip) dengan gambar. Data tersimpan dan tampil dengan benar (Screenshot 13-14).
4. **Update:** kategori menjadi Komputer, harga jual Rp 4.000.000, stok 20 (Screenshot 15-16).
5. **Delete:** HP OPPO Android dihapus setelah konfirmasi. Hapus hanya diterima lewat POST dengan token CSRF, sehingga membuka URL `/barang/hapus` lewat GET ditolak (Screenshot 17-18).

![Read](./screenshots/11.png)
![Validasi](./screenshots/12.png)
![Form tambah](./screenshots/13.png)
![Hasil tambah](./screenshots/14.png)
![Form ubah](./screenshots/15.png)
![Hasil ubah](./screenshots/16.png)
![Konfirmasi hapus](./screenshots/17.png)
![Hasil hapus](./screenshots/18.png)

---

### 7. Latihan Pengayaan D - Modul Kategori
Modul `kategori` (index, tambah, ubah) ditambahkan beserta menunya di sidebar dan route di whitelist. Pilihan kategori pada form barang diambil dari tabel `kategori`. Saat nama kategori diubah, barang dengan kategori lama ikut diperbarui:

```php
$db->update("kategori", ["nama" => $nama], "id_kategori", $id);
$db->perintah("UPDATE data_barang SET kategori = ? WHERE kategori = ?", [$nama, $kategori["nama"]]);
```

**Pengujian:** menambah kategori "Aksesoris" (Screenshot 19), lalu mengubah "Komputer" menjadi "Komputer & Laptop". Jumlah barang tetap 1 karena TV Samsung ikut pindah ke nama kategori baru (Screenshot 20-21).

![Tambah kategori](./screenshots/19.png)
![Ubah kategori](./screenshots/20.png)
![Hasil ubah kategori](./screenshots/21.png)

---

### 8. Pengujian Routing

| URL | Hasil |
|---|---|
| `/lab10_php_oop/` | Daftar barang (route default) |
| `/barang/index`, `/barang/tambah`, `/barang/ubah?id=1` | Tampil (200) |
| `/index.php/barang/index` | Tetap bisa diakses tanpa .htaccess (200) |
| `/barang/ubah?id=99` | Redirect ke daftar dengan pesan "tidak ditemukan" |
| `/barang/hapus` lewat GET | Ditolak, redirect dengan pesan "Permintaan hapus tidak valid" |
| `/admin/rahasia` | 404 (Screenshot 22) |
| `/artikel/index` | 404 karena modul artikel tidak didaftarkan |
| `/barang/../../config` | 404, file config tidak dimuat |

![404](./screenshots/22.png)

---

## Kendala dan Solusi

1. **CSS dan link rusak di URL rewrite.** Halaman diakses dari `/barang/index`, sehingga path relatif `assets/style.css` menjadi salah. **Solusi:** dibuat konstanta `BASE` dari `dirname($_SERVER["SCRIPT_NAME"])` dan fungsi `url()`, sehingga semua link dan aset memakai path lengkap.
2. **RewriteBase pada modul (`/lab10_php_oop/`) tidak sesuai.** Project berada di `CAKRA/PWEB/Lab10Web/`. **Solusi:** `RewriteBase` diubah menjadi `/CAKRA/PWEB/Lab10Web/lab10_php_oop/`.
3. **Redirect setelah simpan gagal.** Router memuat header sebelum modul, sehingga `header('Location: ...')` tidak bisa dipakai. **Solusi:** modul dijalankan lebih dulu dengan output buffering (`ob_start()`), baru header, konten, dan footer ditampilkan.
4. **Token CSRF tidak bisa ditambahkan ke form dari class Form.** **Solusi:** ditambahkan method `addHidden()` pada class Form.
5. **Form error membuat isian hilang.** **Solusi:** ditambahkan method `setValues()` agar nilai POST dikembalikan ke form (pengayaan B).

---

## Pertanyaan Pemahaman

#### 1. Jelaskan perbedaan class dan object dengan contoh.
Class adalah cetak biru yang mendefinisikan property dan method, sedangkan object adalah wujud nyata (instance) dari class. Contoh: `Mobil` adalah class, sedangkan `$mobilA = new Mobil()` dan `$mobilB = new Mobil("Hijau", "Toyota", 250000000)` adalah dua object dengan data berbeda.

#### 2. Apa fungsi constructor dan kapan __construct() dijalankan?
Constructor dipakai untuk mengisi nilai awal property. `__construct()` dijalankan otomatis saat object dibuat dengan `new`.

#### 3. Jelaskan perbedaan public, private, dan protected.
`public` dapat diakses dari dalam maupun luar class. `private` hanya dapat diakses dari dalam class yang mendeklarasikannya. `protected` dapat diakses dari class itu sendiri dan class turunannya.

#### 4. Apa fungsi $this di dalam method class?
`$this` merujuk ke object yang sedang memanggil method, sehingga method dapat membaca atau mengubah property milik object tersebut, misalnya `$this->warna = $warnaBaru`.

#### 5. Mengapa class library tidak langsung menghasilkan halaman ketika file class dibuka?
Karena file class hanya berisi deklarasi class, tanpa kode yang dijalankan. Halaman baru muncul setelah file dimuat (`require_once`), object dibuat, dan method-nya dipanggil.

#### 6. Jelaskan alur penggunaan class Form dari membuat object hingga menampilkan form.
Muat `Form.php` dengan `require_once`, buat object `new Form($action, $submit)`, tambahkan field dengan `addField()` (nama, label, tipe, opsi), lalu panggil `displayForm()` untuk mencetak HTML form.

#### 7. Apa tanggung jawab class Database?
Membuka dan menutup koneksi database berdasarkan konfigurasi, serta menyediakan method untuk operasi data (query, get, insert, update, delete) dengan prepared statement.

#### 8. Mengapa konfigurasi koneksi dipisahkan dari class Database?
Agar class Database dapat dipakai ulang di lingkungan lain cukup dengan mengganti `config.php`, dan agar kredensial tidak tercampur dengan logika program (lebih mudah diamankan dan tidak ikut diunggah jika berisi data produksi).

#### 9. Apa perbedaan module dan template?
Module berisi fitur atau halaman tertentu (misalnya barang/tambah), sedangkan template berisi bagian tampilan yang sama untuk semua halaman (header, sidebar, footer).

#### 10. Apa fungsi index.php sebagai front controller?
Menjadi satu-satunya pintu masuk aplikasi: memuat class library, membaca URL, memilih route dari whitelist, lalu menampilkan template dan modul yang sesuai atau halaman 404.

#### 11. Bagaimana .htaccess meneruskan URL ke index.php?
`RewriteCond` memeriksa bahwa yang diminta bukan file atau folder yang ada, lalu `RewriteRule ^(.*)$ index.php/$1` meneruskan URL ke `index.php`. Path sisanya (misalnya `/barang/index`) dibaca oleh PHP melalui `$_SERVER["PATH_INFO"]`.

#### 12. Mengapa router perlu whitelist route?
Agar hanya halaman yang memang disediakan yang bisa dimuat. Route lain otomatis mendapat 404, dan input URL tidak bisa dipakai untuk memanggil file sembarangan.

#### 13. Apa risiko SQL injection dan bagaimana prepared statement membantu menguranginya?
SQL injection memungkinkan penyerang menyisipkan perintah SQL lewat input untuk membaca, mengubah, atau menghapus data. Prepared statement memisahkan struktur query dari nilai input, sehingga input diperlakukan sebagai data dan tidak bisa mengubah perintah SQL.

#### 14. Jelaskan alur request browser hingga konten modul ditampilkan.
Browser meminta `/barang/tambah`, lalu Apache menerapkan `.htaccess` dan meneruskannya ke `index.php/barang/tambah`. `index.php` memuat class library, membaca `PATH_INFO`, dan memilih route `barang/tambah` dari whitelist. Modul dijalankan (memakai Form dan Database), kemudian `template/header.php`, konten modul, dan `template/footer.php` dikirim sebagai HTML ke browser.
