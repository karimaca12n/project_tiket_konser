CREATE DATABASE IF NOT EXISTS db_tiket;
USE db_tiket;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    password VARCHAR(255)
);

CREATE TABLE konser (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_konser VARCHAR(100),
    lokasi VARCHAR(100),
    tanggal DATE,
    harga INT
);

INSERT INTO konser (nama_konser, lokasi, tanggal, harga) VALUES
('Konser Dewa 19', 'Jakarta', '2025-12-10', 500000),
('Konser Noah', 'Bandung', '2025-12-15', 350000),
('Konser Sheila On 7', 'Surabaya', '2025-12-20', 450000);
