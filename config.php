<?php
// Konfigurasi database
define('DB_HOST', 'localhost');
define('DB_USER', 'root');  // Ganti dengan username database Anda
define('DB_PASS', '');      // Ganti dengan password database Anda jika ada
define('DB_NAME', 'angkot_system');  // Ganti dengan nama database Anda

// Membuat koneksi database
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS);

// Memeriksa koneksi
if ($conn->connect_error) {
    die("Koneksi database gagal: " . $conn->connect_error);
}

// Set karakter encoding ke UTF-8
$conn->set_charset("utf8mb4");

// Fungsi untuk membersihkan input
function clean_input($data) {
    global $conn;
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $conn->real_escape_string($data);
}

// Fungsi untuk memeriksa status login
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

// Fungsi untuk memeriksa peran pengguna
function has_role($role) {
    return isset($_SESSION['role']) && $_SESSION['role'] === $role;
}

// Fungsi untuk mengalihkan ke halaman login jika belum login
function require_login() {
    if (!is_logged_in()) {
        header("Location: login.php");
        exit();
    }
}

// Fungsi untuk mengalihkan ke halaman tertentu
function redirect($page) {
    header("Location: $page");
    exit();
}

// Fungsi untuk mengenkripsi password
function encrypt_password($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

// Fungsi untuk memverifikasi password
function verify_password($password, $hash) {
    return password_verify($password, $hash);
}

// Fungsi untuk logging
function logToFile($message) {
    $logFile = 'debug.log';
    $timestamp = date('Y-m-d H:i:s');
    file_put_contents($logFile, "[$timestamp] $message\n", FILE_APPEND);
}

// Buat database jika belum ada
$sql = "CREATE DATABASE IF NOT EXISTS " . DB_NAME;
if ($conn->query($sql) === TRUE) {
} else {
    echo "Error membuat database: " . $conn->error . "<br>";
}

$conn->select_db(DB_NAME);

// Buat tabel users
$sql = "CREATE TABLE IF NOT EXISTS users (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'driver', 'owner') NOT NULL
)";

if ($conn->query($sql) === TRUE) {
} else {
    echo "Error membuat tabel users: " . $conn->error . "<br>";
}

// Buat tabel angkot
$sql = "CREATE TABLE IF NOT EXISTS angkot (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nomor VARCHAR(10) NOT NULL,
    jurusan VARCHAR(100) NOT NULL,
    status ENUM('aktif', 'tidak aktif') NOT NULL,
    harga DECIMAL(10, 2) NOT NULL
)";

if ($conn->query($sql) === TRUE) {
} else {
    echo "Error membuat tabel angkot: " . $conn->error . "<br>";
}

// Buat tabel perjalanan
$sql = "CREATE TABLE IF NOT EXISTS perjalanan (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT(11) UNSIGNED NOT NULL,
    angkot_id INT(11) UNSIGNED NOT NULL,
    asal VARCHAR(100) NOT NULL,
    tujuan VARCHAR(100) NOT NULL,
    harga DECIMAL(10, 2) NOT NULL,
    status_pembayaran ENUM('belum', 'sudah') NOT NULL,
    tanggal DATETIME NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (angkot_id) REFERENCES angkot(id)
)";

if ($conn->query($sql) === TRUE) {
} else {
    echo "Error membuat tabel perjalanan: " . $conn->error . "<br>";
}

// Buat tabel setoran
$sql = "CREATE TABLE IF NOT EXISTS setoran (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    driver_id INT(11) UNSIGNED NOT NULL,
    jumlah_penumpang INT(11) NOT NULL,
    total_setoran DECIMAL(10, 2) NOT NULL,
    tanggal DATE NOT NULL,
    INDEX (driver_id),
    FOREIGN KEY (driver_id) REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE
)";

if ($conn->query($sql) === TRUE) {
} else {
    echo "Error membuat tabel setoran: " . $conn->error . "<br>";
}

// Tambahkan kolom angkot_id pada tabel users
$sql = "ALTER TABLE users ADD COLUMN IF NOT EXISTS angkot_id INT(11) UNSIGNED";
if ($conn->query($sql) === TRUE) {
} else {
    echo "Error menambahkan kolom angkot_id: " . $conn->error . "<br>";
}

require_once 'functions.php';

function update_driver_angkot($conn, $username) {
    // Asumsikan bahwa nomor angkot adalah bagian terakhir dari username
    // Misalnya: driver_angkot77 akan dihubungkan dengan angkot nomor 77
    $angkot_number = preg_replace('/[^0-9]/', '', $username);
    
    if (!empty($angkot_number)) {
        $sql = "SELECT id FROM angkot WHERE nomor = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $angkot_number);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $angkot_id = $result->fetch_assoc()['id'];
            
            $update_sql = "UPDATE users SET angkot_id = ? WHERE username = ? AND role = 'driver'";
            $update_stmt = $conn->prepare($update_sql);
            $update_stmt->bind_param("is", $angkot_id, $username);
            $update_stmt->execute();
            
            return $angkot_id;
        }
    }
    
    return null;
}

// Tambahkan fungsi ini di akhir file config.php
function debug_to_file($data, $clear = false) {
    $log_file = __DIR__ . '/debug_log.txt';
    if ($clear) {
        file_put_contents($log_file, '');
    }
    file_put_contents($log_file, print_r($data, true) . "\n", FILE_APPEND);
}
