CREATE DATABASE oop_form;
USE oop_form;

CREATE TABLE produk (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    password VARCHAR(100) NOT NULL,
    jenis VARCHAR(20) NOT NULL,
    fitur TEXT,
    kategori VARCHAR(50) NOT NULL,
    deskripsi TEXT
);
