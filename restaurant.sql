CREATE DATABASE restaurant_db;

USE restaurant_db;

CREATE TABLE pelanggan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_pelanggan VARCHAR(255) NOT NULL,
    total_bayar INT,
    waktu_pesan TIMESTAMP DEFAULT CURRENT_TIMESTAMP
     );

     CREATE TABLE pesanan (
        id INT AUTO_INCREMENT PRIMARY KEY,
        pelanggan_id INT,
        nama_menu VARCHAR(100),
        harga INT,
        FOREIGN KEY (pelanggan_id) REFERENCES pelanggan(id) );