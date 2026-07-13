CREATE DATABASE manajemen_barang;

USE manajemen_barang;

CREATE TABLE barang (
    id_barang INT AUTO_INCREMENT PRIMARY KEY,
    nama_barang VARCHAR(100),
    stok INT,
    harga INT
);
