-- Praktikum 11: Autentikasi dan Manajemen Sesi
-- Migrasi tabel users dari Praktikum 10 (dijalankan setelah database.sql)
USE latihan_oop;

-- 1. tambah kolom; password_hash sementara boleh NULL karena tabel sudah berisi data
ALTER TABLE users
    ADD COLUMN password_hash VARCHAR(255) NULL,
    ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';

-- 2. akun lama dari Praktikum 10 diisi hash dari string acak (bukan password asli),
--    sehingga akun tersebut tidak bisa dipakai login sampai didaftarkan ulang/direset
UPDATE users
SET password_hash = '$2y$12$6hzdRmY/NXXmvrLrfdnWPeL0vOnT5vIWUQZIh/8zENu0hnQX8WlIW'
WHERE password_hash IS NULL;

-- 3. setelah semua baris terisi, kolom dijadikan NOT NULL
ALTER TABLE users
    MODIFY password_hash VARCHAR(255) NOT NULL;

-- email sudah memiliki indeks UNIQUE sejak Praktikum 10 (UNIQUE KEY `email`)

-- Pengayaan role: jadikan akun uji sebagai admin (dijalankan setelah akun diregistrasi)
-- UPDATE users SET role = 'admin' WHERE email = 'admin@example.com';
