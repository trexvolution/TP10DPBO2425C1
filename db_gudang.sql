-- ==========================================
-- 1. SETUP DATABASE
-- ==========================================
-- Menghapus database lama jika ada (agar bisa di-reset)
DROP DATABASE IF EXISTS db_gudang;

-- Membuat database baru
CREATE DATABASE db_gudang;

-- Menggunakan database tersebut
USE db_gudang;

-- ==========================================
-- 2. PEMBUATAN TABEL (SCHEMA)
-- ==========================================

-- Tabel Kategori (Master)
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT
);

-- Tabel Supplier (Master)
CREATE TABLE suppliers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    company_name VARCHAR(100) NOT NULL,
    contact_email VARCHAR(100)
);

-- Tabel Produk
-- Memiliki relasi ke categories (Many-to-One) dan suppliers (Many-to-One)
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    stock INT DEFAULT 0,
    category_id INT,
    supplier_id INT,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
    FOREIGN KEY (supplier_id) REFERENCES suppliers(id) ON DELETE SET NULL
);

-- Tabel Transaksi (Log Barang Keluar)
-- Mencatat id produk, jumlah, dan tanggal
CREATE TABLE transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT,
    quantity INT NOT NULL,
    transaction_date DATE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- ==========================================
-- 3. INPUT DATA DUMMY (SEEDING)
-- ==========================================

-- Insert Kategori
INSERT INTO categories (name, description) VALUES 
('Elektronik', 'Gadget dan alat listrik'), 
('Furniture', 'Perabot rumah tangga'),
('Pakaian', 'Baju dan celana');

-- Insert Supplier
INSERT INTO suppliers (company_name, contact_email) VALUES 
('PT Tech Indo', 'sales@tech.co.id'), 
('CV Kayu Jati', 'info@kayu.com'),
('UD Garment Jaya', 'admin@garment.net');

-- Insert Produk (Mengacu pada ID Kategori dan Supplier di atas)
-- Asumsi ID: Elektronik=1, Furniture=2, Pakaian=3
-- Asumsi ID: PT Tech=1, CV Kayu=2, UD Garment=3
INSERT INTO products (name, price, stock, category_id, supplier_id) VALUES 
('Laptop Gaming', 15000000.00, 10, 1, 1),
('Mouse Wireless', 150000.00, 50, 1, 1),
('Meja Kerja', 1200000.00, 5, 2, 2),
('Kursi Kantor', 850000.00, 15, 2, 2),
('Kaos Polos', 50000.00, 100, 3, 3);

-- Insert Transaksi (Log penjualan/keluar barang)
-- Asumsi ID Produk: Laptop=1, Mouse=2, Meja=3, dll
INSERT INTO transactions (product_id, quantity, transaction_date) VALUES 
(1, 1, '2023-10-01'), -- Jual 1 Laptop
(2, 5, '2023-10-02'), -- Jual 5 Mouse
(3, 1, '2023-10-03'); -- Jual 1 Meja

-- ==========================================
-- 4. CONTOH QUERY (UNTUK MENGECEK HASIL)
-- ==========================================

-- A. Lihat semua produk lengkap dengan nama Kategori dan Supplier
SELECT 
    p.name AS product_name, 
    p.price, 
    p.stock, 
    c.name AS category, 
    s.company_name AS supplier
FROM products p
LEFT JOIN categories c ON p.category_id = c.id
LEFT JOIN suppliers s ON p.supplier_id = s.id;

-- B. Lihat riwayat transaksi lengkap dengan nama barangnya
SELECT 
    t.id AS trans_id,
    t.transaction_date,
    p.name AS product_name,
    t.quantity,
    (p.price * t.quantity) AS total_value
FROM transactions t
JOIN products p ON t.product_id = p.id;