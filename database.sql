-- =========================================================
-- Database: ay_frozen_food
-- Website E-Commerce UMKM "A&Y FROZEN FOOD"
-- =========================================================

-- CREATE DATABASE IF NOT EXISTS ay_frozen_food;
-- USE ay_frozen_food;

-- Tabel User (Admin & Pelanggan)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    no_hp VARCHAR(20),
    alamat TEXT,
    role ENUM('admin','pelanggan') NOT NULL DEFAULT 'pelanggan',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Kategori
CREATE TABLE kategori (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(100) NOT NULL
);

-- Tabel Produk
CREATE TABLE produk (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kategori_id INT,
    nama_produk VARCHAR(150) NOT NULL,
    deskripsi TEXT,
    harga DECIMAL(12,2) NOT NULL,
    stok INT NOT NULL DEFAULT 0,
    gambar VARCHAR(255) DEFAULT 'default.jpg',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (kategori_id) REFERENCES kategori(id) ON DELETE SET NULL
);

-- Tabel Keranjang
CREATE TABLE keranjang (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    produk_id INT NOT NULL,
    jumlah INT NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (produk_id) REFERENCES produk(id) ON DELETE CASCADE
);

-- Tabel Pesanan
CREATE TABLE pesanan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    tanggal_pesan TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    alamat_kirim TEXT NOT NULL,
    metode_pembayaran VARCHAR(50) NOT NULL,
    total_harga DECIMAL(12,2) NOT NULL,
    status ENUM('menunggu_pembayaran','diproses','dikirim','selesai','dibatalkan') DEFAULT 'menunggu_pembayaran',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Tabel Detail Pesanan
CREATE TABLE detail_pesanan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pesanan_id INT NOT NULL,
    produk_id INT NOT NULL,
    jumlah INT NOT NULL,
    harga_satuan DECIMAL(12,2) NOT NULL,
    subtotal DECIMAL(12,2) NOT NULL,
    FOREIGN KEY (pesanan_id) REFERENCES pesanan(id) ON DELETE CASCADE,
    FOREIGN KEY (produk_id) REFERENCES produk(id)
);

-- Tabel Pembayaran
CREATE TABLE pembayaran (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pesanan_id INT NOT NULL,
    bukti_transfer VARCHAR(255),
    tanggal_bayar TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status_verifikasi ENUM('menunggu','diverifikasi','ditolak') DEFAULT 'menunggu',
    FOREIGN KEY (pesanan_id) REFERENCES pesanan(id) ON DELETE CASCADE
);

-- =========================================================
-- Data Awal (Seed Data)
-- =========================================================

-- Password admin: admin123 | Password pelanggan: pelanggan123
INSERT INTO users (nama, email, password, no_hp, alamat, role) VALUES
('Admin A&Y', 'admin@ayfrozenfood.id', '$2y$10$TstiWF4HebYrJQ51.UkTeuc80GrlxZBr4.7eo/gBz0lvPGCjMQKb6', '081234567890', 'Banda Aceh', 'admin'),
('Siti Rahmah', 'siti@gmail.com', '$2y$10$1dxa6U0wfrRHOaMb.GgZpOnzR1JbxjBpdyGlMS90eCOeLvOxl8YEG', '081298765432', 'Banda Aceh', 'pelanggan');

INSERT INTO kategori (nama_kategori) VALUES
('Sosis & Nugget'), ('Seafood Olahan'), ('Roti & Kudapan Beku'), ('Dumpling');

INSERT INTO produk (kategori_id, nama_produk, deskripsi, harga, stok, gambar) VALUES
-- Sosis & Nugget
(1, 'Vitalia Chicken Nugget Crispy', 'Nugget ayam crispy siap goreng, gurih dan renyah di luar, lembut di dalam.', 29000, 30, 'nugget-vitalia.jpg'),
(1, 'Kenzler Hot', 'Sosis ayam pedas Kenzler, cocok untuk camilan atau lauk harian.', 55000, 20, 'kenzler-hot.jpg'),
(1, 'Kenzler Crispy', 'Olahan ayam crispy Kenzler, praktis tinggal goreng.', 52000, 20, 'kenzler-crispy.jpg'),
(1, 'Kenzler Original Cocktail', 'Sosis cocktail original Kenzler, ukuran mini pas untuk bekal & camilan.', 59000, 20, 'kenzler-cocktail-original.jpg'),
(1, 'Kenzler Cocktail Keju', 'Sosis cocktail isi keju Kenzler, gurih dengan lelehan keju di dalamnya.', 59000, 20, 'kenzler-cocktail-keju.jpg'),
(1, 'Sosis Kenzler', 'Sosis ayam Kenzler ukuran standar, favorit keluarga.', 10000, 40, 'sosis-kenzler.jpg'),
(1, 'Sosis Asimo 500 gr', 'Sosis Asimo kemasan 500 gram, teksturnya kenyal dan gurih.', 22000, 25, 'sosis-asimo.jpg'),
-- Seafood Olahan
(2, 'Kembang Cumi 500 gr', 'Cumi olahan bentuk kembang, gurih dan kenyal, praktis digoreng.', 35000, 20, 'kembang-cumi.jpg'),
(2, 'Cedea Farm Animals Ikan Olahan', 'Ikan olahan bentuk lucu ala Cedea Farm Animals, favorit anak-anak.', 60000, 15, 'cedea-farm-animals.jpg'),
(2, 'Crab Stick', 'Crab stick / kaki naga, tekstur kenyal rasa seafood, siap goreng.', 60000, 20, 'crab-stick.jpg'),
(2, 'Otak-Otak', 'Otak-otak ikan gurih, cocok dibakar atau digoreng.', 60000, 20, 'otak-otak.jpg'),
(2, 'Cikuwa Mini', 'Chikuwa mini olahan ikan khas Jepang, gurih dan kenyal.', 63000, 15, 'cikuwa-mini.jpg'),
-- Roti & Kudapan Beku
(3, 'Roti Burger', 'Roti burger empuk siap pakai untuk pelengkap burger di rumah.', 19000, 30, 'roti-burger.jpg'),
(3, 'Mini Paw', 'Mini paw / bakpao mini beku, tinggal kukus, praktis untuk camilan.', 20000, 25, 'mini-paw.jpg'),
(3, 'Churros', 'Churros beku siap goreng, renyah di luar lembut di dalam.', 35000, 20, 'churros.jpg'),
(3, 'Aci Crispy', 'Cireng aci crispy, camilan kenyal renyah khas favorit semua umur.', 13000, 30, 'aci-crispy.jpg'),
(3, 'Tortola Besar', 'Tortilla beku ukuran besar, cocok untuk quesadilla atau wrap.', 32000, 15, 'tortola-besar.jpg'),
(3, 'Tortola Sedang', 'Tortilla beku ukuran sedang, praktis untuk isian favorit.', 28000, 15, 'tortola-sedang.jpg'),
(3, 'Tortola Mini', 'Tortilla beku ukuran mini, pas untuk camilan atau snack box.', 26000, 15, 'tortola-mini.jpg'),
-- Dumpling
(4, 'Dumpling Ayam', 'Dumpling isi ayam, gurih dan praktis, tinggal goreng atau kukus.', 60000, 20, 'dumpling-ayam.jpg'),
(4, 'Dumpling Keju', 'Dumpling isi keju leleh, cocok untuk camilan kekinian.', 60000, 20, 'dumpling-keju.jpg');
