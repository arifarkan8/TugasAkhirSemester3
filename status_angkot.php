<?php
session_start();
require_once 'config.php';

if (!is_logged_in() || $_SESSION['role'] !== 'driver') {
    redirect('login.php');
}

$driver_id = $_SESSION['user_id'];
$angkot_id = $_SESSION['angkot_id'] ?? null;

if (!$angkot_id) {
    // Coba dapatkan angkot_id dari database
    $sql = "SELECT angkot_id FROM users WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $driver_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $angkot_id = $row['angkot_id'];
        $_SESSION['angkot_id'] = $angkot_id;
    }
}

if (!$angkot_id) {
    $_SESSION['error'] = "Anda tidak terhubung dengan angkot manapun.";
    redirect('driver_dashboard.php');
}

// Ambil informasi angkot
$sql = "SELECT nomor, jurusan, status, kondisi, estimasi FROM angkot WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $angkot_id);
$stmt->execute();
$result = $stmt->get_result();
$angkot_info = $result->fetch_assoc();

if (!$angkot_info) {
    $_SESSION['error'] = "Angkot tidak ditemukan.";
    redirect('driver_dashboard.php');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $status = $_POST['status'] ?? '';
    $kondisi = $_POST['kondisi'] ?? '';
    $estimasi = $_POST['estimasi'] ?? null;
    
    if (empty($status) || empty($kondisi)) {
        $_SESSION['error'] = "Status dan kondisi harus diisi.";
    } else {
        $sql = "UPDATE angkot SET status = ?, kondisi = ?, estimasi = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssi", $status, $kondisi, $estimasi, $angkot_id);
        
        if ($stmt->execute()) {
            $_SESSION['success'] = "Status dan kondisi berhasil diperbarui.";
            // Perbarui informasi angkot setelah update
            $angkot_info['status'] = $status;
            $angkot_info['kondisi'] = $kondisi;
            $angkot_info['estimasi'] = $estimasi;
        } else {
            $_SESSION['error'] = "Error: " . $stmt->error;
        }
        
        $stmt->close();
    }
    
    // Tambahkan debugging
    error_log("POST data: " . print_r($_POST, true));
    error_log("SQL query: $sql");
    error_log("Angkot ID: $angkot_id");
    error_log("Status: $status, Kondisi: $kondisi, Estimasi: $estimasi");
}

// Tambahkan debugging
error_log("Angkot info: " . print_r($angkot_info, true));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Angkot - Sistem Angkot</title>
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
        <h2 class="text-center animate__animated animate__bounceInDown">Status Angkot <?php echo htmlspecialchars($angkot_info['nomor']); ?></h2>
        
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success animate__animated animate__fadeIn"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger animate__animated animate__fadeIn"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>

        <form method="POST" class="animate__animated animate__fadeInUp">
            <div class="mb-3">
                <label class="form-label">Status Angkot:</label>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="status" id="status_aktif" value="aktif" <?php echo $angkot_info['status'] == 'aktif' ? 'checked' : ''; ?>>
                    <label class="form-check-label" for="status_aktif">Aktif</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="status" id="status_tidak_aktif" value="tidak aktif" <?php echo $angkot_info['status'] == 'tidak aktif' ? 'checked' : ''; ?>>
                    <label class="form-check-label" for="status_tidak_aktif">Tidak Aktif</label>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Kondisi Lalu Lintas:</label>
                <select class="form-select" name="kondisi" id="kondisi">
                    <option value="Lancar" <?php echo $angkot_info['kondisi'] == 'Lancar' ? 'selected' : ''; ?>>Lancar</option>
                    <option value="Macet" <?php echo $angkot_info['kondisi'] == 'Macet' ? 'selected' : ''; ?>>Macet</option>
                    <option value="Mogok" <?php echo $angkot_info['kondisi'] == 'Mogok' ? 'selected' : ''; ?>>Mogok</option>
                    <option value="Tidak Aktif" <?php echo $angkot_info['kondisi'] == 'Tidak Aktif' ? 'selected' : ''; ?>>Tidak Aktif</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="estimasi" class="form-label">Estimasi Waktu (menit):</label>
                <input type="number" class="form-control" id="estimasi" name="estimasi" value="<?php echo htmlspecialchars($angkot_info['estimasi']); ?>">
            </div>

            <button type="submit" class="btn btn-primary w-100">Perbarui Status</button>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('kondisi').addEventListener('change', function() {
            var estimasiDiv = document.getElementById('estimasi_div');
            if (this.value === 'macet' || this.value === 'mogok') {
                estimasiDiv.style.display = 'block';
            } else {
                estimasiDiv.style.display = 'none';
            }
        });
    </script>
</body>
</html>
