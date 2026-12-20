<?php
session_start();
require_once 'config.php';

if (!is_logged_in() || $_SESSION['role'] !== 'driver') {
    redirect('index.php');
}

$nama_driver = isset($_SESSION['username']) ? $_SESSION['username'] : 'Driver';
$angkot_id = $_SESSION['angkot_id'] ?? null;

// Tambahkan pengecekan apakah angkot_info ada
$angkot_info = null;

if ($angkot_id) {
    // Ambil informasi angkot
    $sql = "SELECT nomor, jurusan FROM angkot WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $angkot_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $angkot_info = $result->fetch_assoc();
    }
} else {
    // Coba update angkot_id jika belum ada
    $angkot_id = update_driver_angkot($conn, $_SESSION['username']);
    if ($angkot_id) {
        $_SESSION['angkot_id'] = $angkot_id;
        // Ambil informasi angkot
        $sql = "SELECT nomor, jurusan FROM angkot WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $angkot_id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $angkot_info = $result->fetch_assoc();
        }
    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Driver - Sistem Angkot</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .container {
            background-color: white;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            padding: 30px;
            margin-top: 50px;
        }
        h2 {
            color: #007bff;
            margin-bottom: 30px;
        }
        .btn-primary {
            background-color: #007bff;
            border: none;
            transition: all 0.3s;
        }
        .btn-primary:hover {
            background-color: #0056b3;
            transform: scale(1.05);
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="container mt-5 animate__animated animate__fadeIn">
        <h2 class="text-center animate__animated animate__bounceInDown">Dashboard Driver</h2>
        
        <div class="text-center mb-4">
            <h3>Halo, Selamat Datang <?php echo htmlspecialchars($nama_driver); ?>!</h3>
            <?php if ($angkot_info): ?>
                <p>Anda mengemudikan Angkot <?php echo htmlspecialchars($angkot_info['nomor'] . ' - ' . $angkot_info['jurusan']); ?></p>
            <?php else: ?>
                <p>Anda belum terhubung dengan angkot manapun. Pastikan username Anda sesuai dengan format (contoh: driver_angkot77).</p>
            <?php endif; ?>
        </div>

        <div class="text-center mt-5">
            <a href="laporan_sopir.php" class="btn btn-primary btn-lg animate__animated animate__bounceIn">
                Cek Pendapatan
            </a>
        </div>

        <div class="text-center mt-3">
            <a href="status_angkot.php" class="btn btn-secondary btn-lg animate__animated animate__bounceIn">
                Update Status Angkot <?php echo htmlspecialchars($angkot_info['nomor']); ?>
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
