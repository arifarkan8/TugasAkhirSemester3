<?php
session_start();
require_once 'config.php';

// Pastikan hanya owner yang bisa mengakses halaman ini
if (!is_logged_in() || $_SESSION['role'] !== 'owner') {
    redirect('login.php');
}

$nama_owner = isset($_SESSION['username']) ? $_SESSION['username'] : 'Juragan';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Owner - Sistem Angkot</title>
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
        h1 {
            color: #007bff;
            margin-bottom: 30px;
        }
        .btn-primary {
            background-color: #007bff;
            border: none;
            padding: 10px 20px;
            font-size: 18px;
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
        <h1 class="text-center animate__animated animate__bounceInDown">Selamat Datang, <?php echo htmlspecialchars($nama_owner); ?>!</h1>
        
        <div class="text-center mt-5">
            <a href="setoran.php" class="btn btn-primary btn-lg animate__animated animate__bounceIn">
                Cek Setoran
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
