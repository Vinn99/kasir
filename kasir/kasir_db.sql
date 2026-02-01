CREATE DATABASE kasir_db;
USE kasir_db;

-- =====================
-- TABEL ADMIN
-- =====================
CREATE TABLE admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    PASSWORD VARCHAR(255) NOT NULL
);

-- PASSWORD: admin123 (hash)
INSERT INTO admin (username, PASSWORD) VALUES (
    'admin',
    '$2y$10$fC/8zBRFgjOHeN.z8tkyfuSQs5Cjy.xSGHF4Lpub.EXWyd.WI9j3q'
);

-- =====================
-- TABEL PELANGGAN
-- =====================
CREATE TABLE pelanggan (
    id_pelanggan INT AUTO_INCREMENT PRIMARY KEY,
    nama_pelanggan VARCHAR(100) NOT NULL,
    no_hp VARCHAR(20)
);

INSERT INTO pelanggan (nama_pelanggan, no_hp) VALUES
('Andi Saputra', '081234567890'),
('Budi Santoso', '082198765432'),
('Citra Lestari', '083112223333'),
('Dewi Anggraini', '085677889900'),
('Eko Prasetyo', '081299887766'),
('Fajar Hidayat', '087788990011'),
('Gita Ramadhani', '089912345678'),
('Hendra Wijaya', '081377755544'),
('Indah Permata', '082266699900'),
('Joko Susilo', '081355566677');

-- =====================
-- TABEL KATEGORI
-- =====================
CREATE TABLE kategori (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(50) NOT NULL
);

INSERT INTO kategori (nama_kategori) VALUES
('Kemeja'),
('Celana'),
('Jaket');

-- =====================
-- TABEL BARANG
-- =====================
CREATE TABLE barang (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_barang VARCHAR(100) NOT NULL,
    kategori_id INT,
    stok INT DEFAULT 0,
    harga INT NOT NULL,

    FOREIGN KEY (kategori_id) REFERENCES kategori(id)
);

INSERT INTO barang (nama_barang, kategori_id, stok, harga) VALUES
('Kemeja Putih', 1, 20, 120000),
('Kemeja Flanel', 1, 15, 150000),
('Kemeja Hitam', 1, 10, 130000),

('Celana Jeans', 2, 25, 200000),
('Celana Chino', 2, 18, 180000),
('Celana Formal', 2, 12, 220000),

('Jaket Hoodie', 3, 14, 250000),
('Jaket Denim', 3, 9, 300000),
('Jaket Parasut', 3, 11, 280000);

-- =====================
-- TABEL PENJUALAN (HEADER)
-- =====================
CREATE TABLE penjualan (
    id_penjualan INT AUTO_INCREMENT PRIMARY KEY,
    id_pelanggan INT,
    total_harga INT,
    waktu DATETIME DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (id_pelanggan) REFERENCES pelanggan(id_pelanggan)
);

-- =====================
-- TABEL PENJUALAN DETAIL
-- =====================
CREATE TABLE penjualan_detail (
    id_detail INT AUTO_INCREMENT PRIMARY KEY,
    id_penjualan INT,
    id_barang INT,
    jumlah INT,
    harga INT,
    subtotal INT,

    FOREIGN KEY (id_penjualan) REFERENCES penjualan(id_penjualan),
    FOREIGN KEY (id_barang) REFERENCES barang(id)
);
