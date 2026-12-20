<?php
session_start();
require_once 'config.php';

if (!is_logged_in() || $_SESSION['role'] !== 'user') {
    redirect('login.php');
}

if (!isset($_GET['id'])) {
    redirect('index.php');
}

$perjalanan_id = clean_input($_GET['id']);

$sql = "SELECT p.*, a.nomor, a.jurusan, a.harga FROM perjalanan p 
        JOIN angkot a ON p.angkot_id = a.id 
        WHERE p.id = ? AND p.user_id = ? AND p.status_pembayaran = 'belum'";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $perjalanan_id, $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    redirect('index.php');
}

$perjalanan = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ulasan = clean_input($_POST['ulasan']);
    $rating = clean_input($_POST['rating']);

    $sql = "UPDATE perjalanan SET status_pembayaran = 'sudah', ulasan = ?, rating = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sii", $ulasan, $rating, $perjalanan_id);

    if ($stmt->execute()) {
        $success = "Pembayaran berhasil dan ulasan telah disimpan!";
    } else {
        $error = "Terjadi kesalahan saat melakukan pembayaran: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran Angkot - Sistem Angkot</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="container mt-5">
        <h2>Pembayaran Angkot</h2>
        <?php if (isset($success)): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php elseif (isset($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php else: ?>
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Detail Perjalanan</h5>
                    <p><strong>Angkot:</strong> <?php echo htmlspecialchars($perjalanan['nomor'] . ' - ' . $perjalanan['jurusan']); ?></p>
                    <p><strong>Harga:</strong> Rp <?php echo number_format($perjalanan['harga'], 0, ',', '.'); ?></p>
                    <form method="POST">
                        <div class="mb-3">
                            <label for="metode_pembayaran" class="form-label">Metode Pembayaran:</label>
                            <select class="form-select" id="metode_pembayaran" name="metode_pembayaran" required>
                                <option value="">Pilih metode pembayaran</option>
                                <option value="cash">Cash</option>
                                <option value="ovo">OVO</option>
                                <option value="gopay">GoPay</option>
                                <option value="dana">DANA</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="rating" class="form-label">Rating:</label>
                            <select class="form-select" id="rating" name="rating" required>
                                <option value="">Pilih rating</option>
                                <option value="1">1 - Sangat Buruk</option>
                                <option value="2">2 - Buruk</option>
                                <option value="3">3 - Cukup</option>
                                <option value="4">4 - Baik</option>
                                <option value="5">5 - Sangat Baik</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="ulasan" class="form-label">Ulasan:</label>
                            <textarea class="form-control" id="ulasan" name="ulasan" rows="3" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Bayar dan Kirim Ulasan</button>
                    </form>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
