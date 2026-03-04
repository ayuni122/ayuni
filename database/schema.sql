-- Database: db_parkir_ukk

CREATE DATABASE IF NOT EXISTS db_parkir_ayuni;
USE db_parkir_ayuni;

-- Table: users
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL, -- Storing MD5 hash
    role ENUM('admin', 'petugas', 'owner') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table: tarif_parkir
CREATE TABLE IF NOT EXISTS tarif_parkir (
    id INT AUTO_INCREMENT PRIMARY KEY,
    jenis_kendaraan VARCHAR(50) NOT NULL, -- motor, mobil, truk, dll
    tarif_per_jam INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table: area_parkir
CREATE TABLE IF NOT EXISTS area_parkir (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_area VARCHAR(50) NOT NULL,
    kapasitas INT NOT NULL,
    terisi INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table: kendaraan
-- Note: Simplified to just track active vehicles or history if needed. 
-- In this simple app, we might just store logic in transaksi, but requirement asks for `kendaraan` table.
-- We will treat this as a reference for known vehicles or just simple log. 
-- Actually, adhering to the requirement strictness:
CREATE TABLE IF NOT EXISTS kendaraan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nomor_polisi VARCHAR(20) NOT NULL,
    jenis_kendaraan VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table: transaksi
CREATE TABLE IF NOT EXISTS transaksi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode_karcis VARCHAR(20) UNIQUE NOT NULL, -- Unique ticket code
    nomor_polisi VARCHAR(20) NOT NULL, -- Direct store for easier query or join with kendaraan
    jenis_kendaraan VARCHAR(50) NOT NULL,
    petugas_id INT NOT NULL,
    jam_masuk DATETIME NOT NULL,
    jam_keluar DATETIME NULL,
    biaya INT DEFAULT 0,
    status ENUM('masuk', 'keluar') DEFAULT 'masuk',
    FOREIGN KEY (petugas_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Table: log_aktivitas
CREATE TABLE IF NOT EXISTS log_aktivitas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    aktivitas TEXT NOT NULL,
    waktu TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Insert Default Users (Password: admin123 -> MD5: 0192023a7bbd73250516f069df18b500)
INSERT INTO users (username, password, role) VALUES 
('admin', MD5('admin123'), 'admin'),
('petugas', MD5('petugas123'), 'petugas'),
('owner', MD5('owner123'), 'owner');

-- Insert Default Tarif
INSERT INTO tarif_parkir (jenis_kendaraan, tarif_per_jam) VALUES 
('Motor', 2000),
('Mobil', 5000),
('Truk', 8000);

-- Insert Default Area
INSERT INTO area_parkir (nama_area, kapasitas) VALUES 
('Lantai 1', 50),
('Lantai 2', 50);
