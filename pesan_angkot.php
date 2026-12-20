<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
require_once 'config.php';

if (!is_logged_in() || $_SESSION['role'] !== 'user') {
    redirect('login.php');
}

if (!isset($_GET['id'])) {
    redirect('index.php');
}

$angkot_id = clean_input($_GET['id']);
$user_id = $_SESSION['user_id'];

$sql_check = "SELECT status, kondisi, estimasi FROM angkot WHERE id = ?";
$stmt_check = $conn->prepare($sql_check);
$stmt_check->bind_param("i", $angkot_id);
$stmt_check->execute();
$result_check = $stmt_check->get_result();
$angkot_info = $result_check->fetch_assoc();

if (!$angkot_info || $angkot_info['status'] !== 'aktif') {
    redirect('index.php');
}

$kondisi = $angkot_info['kondisi'];
$estimasi = $angkot_info['estimasi'];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['lanjut'])) {
    $tanggal = date('Y-m-d H:i:s');

    $sql = "INSERT INTO perjalanan (user_id, angkot_id, tanggal, status_pembayaran) VALUES (?, ?, ?, 'belum')";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iis", $user_id, $angkot_id, $tanggal);

    if ($stmt->execute()) {
        $perjalanan_id = $stmt->insert_id;
        redirect('pembayaran.php?id=' . $perjalanan_id);
    } else {
        $error = "Gagal memesan angkot: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Angkot - Sistem Angkot</title>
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
        .btn-primary, .btn-secondary {
            transition: all 0.3s;
        }
        .btn-primary:hover, .btn-secondary:hover {
            transform: scale(1.05);
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="container mt-5 animate__animated animate__fadeIn">
        <h2 class="text-center animate__animated animate__bounceInDown">Pesan Angkot</h2>
        
        <div class="row justify-content-center">
            <div class="col-md-6">
                <?php if (strtolower($kondisi) == 'macet' || strtolower($kondisi) == 'mogok'): ?>
                    <div class="alert alert-warning animate__animated animate__fadeInUp">
                        <h4 class="alert-heading">Perhatian!</h4>
                        <p>Angkot sedang <?php echo htmlspecialchars($kondisi); ?>.</p>
                        <p>Estimasi waktu: <?php echo htmlspecialchars($estimasi); ?> menit</p>
                    </div>
                    <form action="" method="post" class="animate__animated animate__fadeInUp">
                        <input type="hidden" name="angkot_id" value="<?php echo $angkot_id; ?>">
                        <button type="submit" name="lanjut" class="btn btn-primary w-100 mb-2">Lanjut</button>
                        <a href="index.php" class="btn btn-secondary w-100">Tidak</a>
                    </form>
                <?php else: ?>
                    <form action="" method="post" class="animate__animated animate__fadeInUp">
                        <input type="hidden" name="angkot_id" value="<?php echo $angkot_id; ?>">
                        <button type="submit" name="lanjut" class="btn btn-primary w-100">Pesan Sekarang</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
