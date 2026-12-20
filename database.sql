CREATE DATABASE angkot_system;
USE angkot_system;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'driver', 'owner') NOT NULL
);

CREATE TABLE angkot (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nomor VARCHAR(10) NOT NULL,
    jurusan VARCHAR(100) NOT NULL,
    harga DECIMAL(10, 2) NOT NULL,
    status ENUM('aktif', 'tidak aktif') DEFAULT 'aktif'
);

CREATE TABLE perjalanan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    angkot_id INT NOT NULL,
    tanggal DATETIME DEFAULT CURRENT_TIMESTAMP,
    status_pembayaran ENUM('belum', 'sudah') DEFAULT 'belum',
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (angkot_id) REFERENCES angkot(id)
);

CREATE TABLE setoran (
    id INT AUTO_INCREMENT PRIMARY KEY,
    driver_id INT,
    jumlah_penumpang INT NOT NULL,
    total_setoran DECIMAL(10, 2) NOT NULL,
    tanggal DATE DEFAULT CURRENT_DATE,
    FOREIGN KEY (driver_id) REFERENCES users(id)
);
