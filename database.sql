CREATE DATABASE IF NOT EXISTS mar_store CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE mar_store;

CREATE TABLE IF NOT EXISTS produk (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  kategori ENUM('Baju','Jaket','Celana') NOT NULL,
  harga INT NOT NULL,
  stok INT NOT NULL DEFAULT 0,
  deskripsi TEXT,
  gambar VARCHAR(500) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO produk (nama, kategori, harga, stok, deskripsi) VALUES
('Kaos Oversize Basic Hitam','Baju',85000,25,'Kaos cotton combed 24s, nyaman dan adem dipakai harian.'),
('Kemeja Flannel Kotak','Baju',135000,12,'Kemeja flannel lengan panjang motif kotak, bahan tebal lembut.'),
('Polo Shirt Premium','Baju',110000,0,'Polo shirt bahan lacoste, cocok untuk kasual maupun semi formal.'),
('Jaket Bomber Navy','Jaket',245000,8,'Jaket bomber water resistant dengan lapisan dalam halus.'),
('Hoodie Zipper Abu','Jaket',195000,15,'Hoodie fleece tebal dengan resleting dan kantong depan.'),
('Jaket Denim Washed','Jaket',275000,0,'Jaket jeans washed klasik, awet dan stylish.'),
('Celana Chino Krem','Celana',165000,20,'Celana chino slim fit bahan stretch, nyaman seharian.'),
('Celana Jeans Slim Fit','Celana',225000,10,'Jeans slim fit warna biru tua, jahitan kuat.'),
('Celana Cargo Olive','Celana',185000,3,'Celana cargo banyak kantong, gaya streetwear kekinian.');
