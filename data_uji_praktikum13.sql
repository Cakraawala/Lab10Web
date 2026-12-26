-- Data uji Praktikum 13 (pagination dan pencarian)
-- Menambah 22 barang agar daftar terbagi ke beberapa halaman (10 data per halaman).
-- Jalankan: mysql -u root latihan_oop < data_uji_praktikum13.sql
--
-- Untuk menghapus kembali data uji ini:
-- DELETE FROM data_barang WHERE nama IN (
--   'Kabel Data USB-C 1m','Charger 20W','Power Bank 10000mAh','Earphone Kabel','Headset Bluetooth',
--   'Speaker Bluetooth Mini','Smartwatch Basic','Laptop 14 inch','Monitor 24 inch','Mouse Kabel',
--   'Keyboard Wireless','Flashdisk 32GB','Harddisk Eksternal 1TB','SSD 512GB','Router WiFi',
--   'Webcam HD','Tablet 10 inch','HP Oppo A18','HP Realme C55','Tripod HP','Ring Light 10 inch',
--   'Diskon 50% Kabel Data');

INSERT INTO data_barang (kategori, nama, gambar, harga_beli, harga_jual, stok) VALUES
('Aksesoris',         'Kabel Data USB-C 1m',      NULL, 15000,   25000,   40),
('Aksesoris',         'Charger 20W',              NULL, 60000,   85000,   25),
('Aksesoris',         'Power Bank 10000mAh',      NULL, 120000,  165000,  15),
('Aksesoris',         'Earphone Kabel',           NULL, 25000,   40000,   30),
('Elektronik',        'Headset Bluetooth',        NULL, 150000,  210000,  12),
('Elektronik',        'Speaker Bluetooth Mini',   NULL, 90000,   135000,  10),
('Elektronik',        'Smartwatch Basic',         NULL, 250000,  340000,  7),
('Komputer & Laptop', 'Laptop 14 inch',           NULL, 5200000, 6100000, 4),
('Komputer & Laptop', 'Monitor 24 inch',          NULL, 1300000, 1650000, 6),
('Aksesoris',         'Mouse Kabel',              NULL, 30000,   50000,   20),
('Aksesoris',         'Keyboard Wireless',        NULL, 140000,  195000,  9),
('Aksesoris',         'Flashdisk 32GB',           NULL, 45000,   65000,   18),
('Komputer & Laptop', 'Harddisk Eksternal 1TB',   NULL, 600000,  760000,  5),
('Komputer & Laptop', 'SSD 512GB',                NULL, 450000,  580000,  8),
('Elektronik',        'Router WiFi',              NULL, 220000,  290000,  6),
('Komputer & Laptop', 'Webcam HD',                NULL, 130000,  180000,  11),
('Hand Phone',        'Tablet 10 inch',           NULL, 1800000, 2200000, 3),
('Hand Phone',        'HP Oppo A18',              'hp_oppo.jpg', 1350000, 1600000, 5),
('Hand Phone',        'HP Realme C55',            NULL, 1700000, 2000000, 4),
('Aksesoris',         'Tripod HP',                NULL, 35000,   55000,   14),
('Aksesoris',         'Ring Light 10 inch',       NULL, 70000,   99000,   10),
('Aksesoris',         'Diskon 50% Kabel Data',    NULL, 10000,   12500,   50);
