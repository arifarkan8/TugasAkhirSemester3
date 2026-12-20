<?php
session_start();
require_once 'config.php';

if (!is_logged_in() || $_SESSION['role'] !== 'driver') {
    redirect('login.php');
}

$driver_id = $_SESSION['user_id'];
$angkot_id = $_SESSION['angkot_id'];

// Ubah query untuk hanya menampilkan perjalanan angkot yang sesuai
$sql = "SELECT p.*, u.username, a.nomor, a.jurusan, a.harga 
        FROM perjalanan p 
        JOIN users u ON p.user_id = u.id 
        JOIN angkot a ON p.angkot_id = a.id 
        WHERE p.status_pembayaran = 'sudah' 
        AND DATE(p.tanggal) = CURDATE()
        AND p.angkot_id = ?
        ORDER BY p.tanggal DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $angkot_id);
$stmt->execute();
$result = $stmt->get_result();

// Ubah query total pendapatan
$sql_total = "SELECT SUM(a.harga) as total 
              FROM perjalanan p 
              JOIN angkot a ON p.angkot_id = a.id
              WHERE p.status_pembayaran = 'sudah' 
              AND DATE(p.tanggal) = CURDATE()
              AND a.id = ?";
$stmt_total = $conn->prepare($sql_total);
$stmt_total->bind_param("i", $angkot_id);
$stmt_total->execute();
$result_total = $stmt_total->get_result();
$total_pendapatan = $result_total->fetch_assoc()['total'] ?? 0;

// Proses input setoran
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['setoran'])) {
    $tanggal_setoran = date('Y-m-d H:i:s');

    // Mulai transaksi
    $conn->begin_transaction();

    try {
        // Insert setoran
        $sql_setoran = "INSERT INTO setoran (driver_id, jumlah, tanggal, status) VALUES (?, ?, ?, 'pending')";
        $stmt_setoran = $conn->prepare($sql_setoran);
        $stmt_setoran->bind_param("ids", $driver_id, $total_pendapatan, $tanggal_setoran);
        $stmt_setoran->execute();

        // Hapus data perjalanan yang sudah disetor
        $sql_delete = "DELETE FROM perjalanan 
                       WHERE status_pembayaran = 'sudah' 
                       AND DATE(tanggal) = CURDATE()";
        $conn->query($sql_delete);

        // Commit transaksi
        $conn->commit();

        $pesan_sukses = "Setoran berhasil disimpan dan menunggu persetujuan owner!";
        
        // Refresh halaman untuk memperbarui tampilan
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    } catch (Exception $e) {
        // Rollback jika terjadi kesalahan
        $conn->rollback();
        $pesan_error = "Gagal menyimpan setoran: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Sopir - Sistem Angkot</title>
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
        .star-rating {
            color: #ffc107;
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="container mt-5 animate__animated animate__fadeIn">
        <h2 class="text-center animate__animated animate__bounceInDown">Laporan Sopir</h2>
        
        <!-- Tampilkan pesan sukses atau error -->
        <?php if (isset($pesan_sukses)): ?>
            <div class="alert alert-success"><?php echo $pesan_sukses; ?></div>
        <?php endif; ?>
        <?php if (isset($pesan_error)): ?>
            <div class="alert alert-danger"><?php echo $pesan_error; ?></div>
        <?php endif; ?>

        <div class="table-responsive animate__animated animate__fadeInUp">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>Penumpang</th>
                        <th>Angkot</th>
                        <th>Jurusan</th>
                        <th>Harga</th>
                        <th>Rating</th>
                        <th>Ulasan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['username']); ?></td>
                            <td><?php echo htmlspecialchars($row['nomor']); ?></td>
                            <td><?php echo htmlspecialchars($row['jurusan']); ?></td>
                            <td>Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?></td>
                            <td>
                                <?php if (isset($row['rating'])): ?>
                                    <span class="star-rating">
                                        <?php echo str_repeat('★', $row['rating']) . str_repeat('☆', 5 - $row['rating']); ?>
                                    </span>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                            <td><?php echo isset($row['ulasan']) ? htmlspecialchars($row['ulasan']) : '-'; ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <div class="mt-4 text-center">
            <h4>Total Pendapatan: Rp <?php echo number_format($total_pendapatan, 0, ',', '.'); ?></h4>
        </div>

        <!-- Form Setoran -->
        <div class="mt-5 text-center">
            <form method="POST" action="">
                <button type="submit" name="setoran" class="btn btn-primary btn-lg" <?php echo $total_pendapatan > 0 ? '' : 'disabled'; ?>>
                    Setor Pendapatan Hari Ini
                </button>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
