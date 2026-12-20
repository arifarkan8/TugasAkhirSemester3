<?php
session_start();
require_once 'config.php';

if (!is_logged_in() || $_SESSION['role'] !== 'owner') {
    redirect('login.php');
}

// Proses persetujuan setoran
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['approve_setoran'])) {
    $setoran_id = clean_input($_POST['setoran_id']);
    
    $sql_approve = "UPDATE setoran SET status = 'approved' WHERE id = ?";
    $stmt_approve = $conn->prepare($sql_approve);
    $stmt_approve->bind_param("i", $setoran_id);
    
    if ($stmt_approve->execute()) {
        $_SESSION['pesan_sukses'] = "Setoran berhasil disetujui!";
    } else {
        $_SESSION['pesan_error'] = "Gagal menyetujui setoran: " . $conn->error;
    }
    
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// Proses transfer dan reset jumlah
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['transfer'])) {
    // Periksa total setoran yang sudah disetujui
    $sql_total_approved = "SELECT SUM(jumlah) as total_approved FROM setoran WHERE status = 'approved'";
    $result_total_approved = $conn->query($sql_total_approved);
    $total_approved = $result_total_approved->fetch_assoc()['total_approved'] ?? 0;

    if ($total_approved > 0) {
        $sql_reset = "UPDATE setoran SET jumlah = 0 WHERE status = 'approved'";
        if ($conn->query($sql_reset)) {
            $_SESSION['pesan_sukses'] = "Transfer berhasil!";
        } else {
            $_SESSION['pesan_error'] = "Gagal melakukan transfer: " . $conn->error;
        }
    } else {
        $_SESSION['pesan_error'] = "Transfer gagal: Saldo kosong!";
    }
    
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// Ambil data setoran yang pending
$sql_pending = "SELECT s.*, u.username as nama_driver 
                FROM setoran s 
                JOIN users u ON s.driver_id = u.id 
                WHERE s.status = 'pending'
                ORDER BY s.tanggal DESC";
$result_pending = $conn->query($sql_pending);

// Hitung total setoran yang sudah disetujui
$sql_total_approved = "SELECT SUM(jumlah) as total_approved FROM setoran WHERE status = 'approved'";
$result_total_approved = $conn->query($sql_total_approved);
$total_approved = $result_total_approved->fetch_assoc()['total_approved'] ?? 0;

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setoran - Sistem Angkot</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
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
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="container mt-5">
        <h2 class="text-center">Persetujuan Setoran</h2>
        
        <?php
        if (isset($_SESSION['pesan_sukses'])) {
            echo '<div class="alert alert-success">' . $_SESSION['pesan_sukses'] . '</div>';
            unset($_SESSION['pesan_sukses']);
        }
        if (isset($_SESSION['pesan_error'])) {
            echo '<div class="alert alert-danger">' . $_SESSION['pesan_error'] . '</div>';
            unset($_SESSION['pesan_error']);
        }
        ?>

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Nama Driver</th>
                    <th>Jumlah Setoran</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result_pending->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo date('d/m/Y H:i', strtotime($row['tanggal'])); ?></td>
                        <td><?php echo htmlspecialchars($row['nama_driver']); ?></td>
                        <td>Rp <?php echo number_format($row['jumlah'], 0, ',', '.'); ?></td>
                        <td>
                            <form method="POST" action="">
                                <input type="hidden" name="setoran_id" value="<?php echo $row['id']; ?>">
                                <button type="submit" name="approve_setoran" class="btn btn-success btn-sm">Setujui</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <div class="mt-4">
            <h4>Total Setoran yang Sudah Disetujui: 
                <span class="text-success">Rp <?php echo number_format($total_approved, 0, ',', '.'); ?></span>
            </h4>
            <form method="POST" action="" class="mt-2">
                <button type="submit" name="transfer" class="btn btn-primary" <?php echo $total_approved == 0 ? 'disabled' : ''; ?>>Transfer</button>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const forms = document.querySelectorAll('form[name="approve_setoran"]');
        forms.forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                const formData = new FormData(this);
                fetch('', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.text())
                .then(() => {
                    this.closest('tr').remove();
                    location.reload(); // Reload halaman untuk memperbarui total
                })
                .catch(error => console.error('Error:', error));
            });
        });
    });
    </script>
</body>
</html>
