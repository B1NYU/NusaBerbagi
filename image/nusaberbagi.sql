CREATE DATABASE IF NOT EXISTS db_nusaberbagi;

USE db_nusaberbagi;

CREATE TABLE IF NOT EXISTS donasi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(255) NOT NULL,
    kategori VARCHAR(50) NOT NULL,
    organisasi VARCHAR(100) NOT NULL,
    target DECIMAL(15,2) NOT NULL,
    terkumpul DECIMAL(15,2) DEFAULT 0,
    deadline DATE NOT NULL,
    deskripsi TEXT NOT NULL,
    gambar VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS transaksi_donasi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    donasi_id INT NOT NULL,
    nama_donatur VARCHAR(100) NOT NULL,
    nomor_telepon VARCHAR(20) NOT NULL,
    alamat TEXT NOT NULL,
    jumlah DECIMAL(15,2) NOT NULL,
    tanggal TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (donasi_id) REFERENCES donasi(id) ON DELETE CASCADE
);
