<?php
session_start();
require_once 'config.php';

// Pastikan pengguna sudah login dan memiliki peran 'user'
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit();
}

// Gunakan username dari sesi
$username = $_SESSION['username'] ?? 'Pengguna';

// Ambil data status angkot dari database
$sql = "SELECT nomor, jurusan, status, kondisi FROM angkot ORDER BY nomor";
$result = $conn->query($sql);
$angkot_data = $result->fetch_all(MYSQLI_ASSOC);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pengguna - Sistem Angkot</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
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
        
        .welcome-text {
            font-size: 2.5rem;
            font-weight: bold;
            background: linear-gradient(45deg, #007bff, #00ff88);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: colorChange 5s ease-in-out infinite;
        }

        @keyframes colorChange {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .welcome-container {
            overflow: hidden;
        }

        .welcome-animation {
            animation: slideIn 1s ease-out;
        }

        @keyframes slideIn {
            0% { transform: translateY(-100%); opacity: 0; }
            100% { transform: translateY(0); opacity: 1; }
        }

        .slideshow-container {
            position: relative;
            background: #f1f1f1f1;
            border-radius: 10px;
            overflow: hidden;
            margin-top: 30px;
            margin-bottom: 30px;
            height: 200px; /* Sesuaikan tinggi sesuai kebutuhan */
        }

        .slideshow-wrapper {
            display: flex;
            transition: transform 0.5s ease;
        }

        .mySlides {
            flex: 0 0 100%;
            padding: 30px;
            text-align: center;
            background: linear-gradient(45deg, #007bff, #00ff88);
            color: white;
        }

        .angkot-number {
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .angkot-info {
            font-size: 1.2rem;
        }

        .status-badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-weight: bold;
            margin-top: 10px;
        }

        .status-aktif {
            background-color: #28a745;
        }

        .status-tidak-aktif {
            background-color: #dc3545;
        }

        .kondisi-badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-weight: bold;
            margin-top: 10px;
            margin-left: 10px;
        }

        .kondisi-lancar {
            background-color: #28a745;
        }

        .kondisi-macet {
            background-color: #ffc107;
            color: #000;
        }

        .kondisi-mogok {
            background-color: #dc3545;
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="container mt-5">
        <div class="welcome-container">
            <h2 class="text-center welcome-text welcome-animation">Selamat Datang,<br><?php echo htmlspecialchars($username); ?>!</h2>
        </div>
        
        <div class="slideshow-container">
            <div class="slideshow-wrapper">
                <?php foreach ($angkot_data as $angkot): ?>
                    <div class="mySlides">
                        <div class="angkot-number"> <?php echo htmlspecialchars($angkot['nomor']); ?></div>
                        <div class="angkot-info"><?php echo htmlspecialchars($angkot['jurusan']); ?></div>
                        <div>
                            <span class="status-badge <?php echo $angkot['status'] == 'aktif' ? 'status-aktif' : 'status-tidak-aktif'; ?>">
                                <?php echo ucfirst(htmlspecialchars($angkot['status'])); ?>
                            </span>
                            <span class="kondisi-badge kondisi-<?php echo strtolower($angkot['kondisi']); ?>">
                                <?php echo htmlspecialchars($angkot['kondisi']); ?>
                            </span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        
        <div class="text-center mt-5">
            <a href="index.php" class="btn btn-primary btn-lg">Pesan Angkot</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        var slideIndex = 0;
        var slides = document.getElementsByClassName("mySlides");
        var slideWrapper = document.querySelector('.slideshow-wrapper');
        
        function showSlides() {
            slideIndex++;
            if (slideIndex >= slides.length) {
                slideIndex = 0;
                slideWrapper.style.transition = 'none';
                slideWrapper.style.transform = 'translateX(0)';
                setTimeout(() => {
                    slideWrapper.style.transition = 'transform 0.5s ease';
                }, 50);
            } else {
                slideWrapper.style.transform = `translateX(-${slideIndex * 100}%)`;
            }
            setTimeout(showSlides, 3000); // Ganti slide setiap 3 detik
        }

        showSlides();
    </script>
</body>
</html>
