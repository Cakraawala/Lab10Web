# Praktikum 10: PHP OOP dan Framework Modular

Repository ini dibuat untuk memenuhi tugas **Praktikum 10 - PHP OOP dan Framework Modular (Class, Object, Class Library, Form, Database, dan Routing)** pada mata kuliah Pemrograman Web.

**Identitas Mahasiswa:**
- **Nama:** Angger Cakra Wicaksono
- **NIM:** 312510054
- **Kelas:** I253A
- **Program Studi:** Teknik Informatika
- **Dosen Pengampu:** Agung Nugroho, S.Kom., M.Kom.
- **Kampus:** Universitas Pelita Bangsa

---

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
