<?php
session_start();
require_once 'config.php';

if (!is_logged_in() || $_SESSION['role'] !== 'user') {
    redirect('index.php');
}

$user_id = $_SESSION['user_id'];

// Hapus perjalanan jika ada permintaan
if (isset($_POST['hapus_perjalanan'])) {
    $perjalanan_id = clean_input($_POST['perjalanan_id']);
    $sql_hapus = "DELETE FROM perjalanan WHERE id = ? AND user_id = ?";
    $stmt = $conn->prepare($sql_hapus);
    $stmt->bind_param("ii", $perjalanan_id, $user_id);
    if ($stmt->execute()) {
        $_SESSION['pesan'] = "Riwayat perjalanan berhasil dihapus.";
    } else {
        $_SESSION['pesan'] = "Gagal menghapus riwayat perjalanan: " . $conn->error;
    }
    $stmt->close();
    // Redirect untuk menghindari pengiriman ulang form
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// Tambahkan logika untuk menghapus semua riwayat
if (isset($_POST['hapus_semua_riwayat'])) {
    $sql_hapus_semua = "DELETE FROM perjalanan WHERE user_id = ?";
    $stmt = $conn->prepare($sql_hapus_semua);
    $stmt->bind_param("i", $user_id);
    if ($stmt->execute()) {
        $_SESSION['pesan'] = "Semua riwayat perjalanan berhasil dihapus.";
    } else {
        $_SESSION['pesan'] = "Gagal menghapus semua riwayat perjalanan: " . $conn->error;
    }
    $stmt->close();
    // Redirect untuk menghindari pengiriman ulang form
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// Ambil data riwayat pemesanan dari tabel perjalanan
$sql = "SELECT p.*, a.nomor, a.jurusan, a.harga 
        FROM perjalanan p 
        JOIN angkot a ON p.angkot_id = a.id 
        WHERE p.user_id = ? 
        ORDER BY p.tanggal DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

// Debug log
error_log("SQL Query: " . $sql);
error_log("User ID: " . $user_id);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pemesanan - Sistem Angkot</title>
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
        .table {
            border-radius: 10px;
            overflow: hidden;
        }
        .table thead {
            background-color: #007bff;
            color: white;
        }
        .btn-danger {
            background-color: #dc3545;
            border: none;
            transition: all 0.3s;
        }
        .btn-danger:hover {
            background-color: #c82333;
            transform: scale(1.05);
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="container mt-5 animate__animated animate__fadeIn">
        <h2 class="text-center animate__animated animate__bounceInDown">Riwayat Pemesanan</h2>
        
        <?php
        if (isset($_SESSION['pesan'])) {
            echo '<div class="alert alert-success">' . $_SESSION['pesan'] . '</div>';
            unset($_SESSION['pesan']);
        }
        ?>

        <?php if ($result->num_rows == 0): ?>
            <p>Tidak ada riwayat pemesanan.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Angkot</th>
                            <th>Harga</th>
                            <th>Status Pembayaran</th>
                            <th>Rating</th>
                            <th>Ulasan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr class="animate__animated animate__fadeInUp">
                                <td><?php echo htmlspecialchars($row['tanggal']); ?></td>
                                <td><?php echo htmlspecialchars($row['nomor'] . ' - ' . $row['jurusan']); ?></td>
                                <td>Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?></td>
                                <td><?php echo htmlspecialchars($row['status_pembayaran']); ?></td>
                                <td><?php echo $row['rating'] ? $row['rating'] . ' bintang' : '-'; ?></td>
                                <td><?php echo htmlspecialchars($row['ulasan']) ?: '-'; ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Tombol Hapus Semua Riwayat -->
            <div class="mt-4 text-center">
                <form method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus semua riwayat?');">
                    <button type="submit" name="hapus_semua_riwayat" class="btn btn-danger animate__animated animate__bounceIn">
                        Hapus Semua Riwayat
                    </button>
                </form>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
