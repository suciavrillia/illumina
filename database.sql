CREATE DATABASE illumina;

USE illumina;

CREATE TABLE produk (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100),
  harga INT,
  kategori VARCHAR(50),
  img VARCHAR(255)
);

INSERT INTO produk (nama, harga, kategori, img) VALUES
('Vas Bunga',60000,'decor','vas.jpg'),
('Wall Lamp',99000,'lamp','lampu_minimalist.jpg'),
('Rak Minimalist',299000,'storage','rak_minimalist.jpg'),
('Cermin',85000,'wall','cermin.jpg'),
('Tanaman Hias',45000,'decor','tanaman_hias.jpg'),
('Lampu Tidur LED',120000,'lamp','lampu_tidur.jpg'),
('Rak Dinding',175000,'wall','rak_dinding.jpg'),
('Storage Box',70000,'storage','storage.jpg'),
('Jam Dinding Minimal',95000,'wall','jam_dinding.jpg'),
('Lampu Meja',135000,'lamp','lampu_meja.jpg'),
('Vas Keramik',80000,'decor','vas_keramik.jpg'),
('Organizer Meja',65000,'storage','organizer_meja.jpg');

CREATE TABLE user (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50),
  password VARCHAR(50)
);

INSERT INTO user (username, password)
VALUES ('admin', '123');