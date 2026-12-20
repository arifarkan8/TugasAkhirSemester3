<?php
session_start();
require_once 'config.php';

// Tambahkan kode berikut di awal file, setelah require_once 'config.php'
if (!is_logged_in()) {
    redirect('login.php');
}

if (is_logged_in()) {
    switch ($_SESSION['role']) {
        case 'user':
            // Tetap di halaman index untuk melihat daftar angkot
            break;
        case 'driver':
            redirect('driver_dashboard.php');
            break;
        case 'owner':
            redirect('owner_dashboard.php');
            break;
    }
}

// Fungsi pencarian yang sudah ada sebelumnya
$search = isset($_GET['search']) ? clean_input($_GET['search']) : '';
$where = '';
if (!empty($search)) {
    $where = "WHERE nomor LIKE '%$search%' OR jurusan LIKE '%$search%'";
}

// Query yang menggunakan kolom kondisi yang sudah ada di tabel angkot
$sql = "SELECT id, nomor, jurusan, harga, status, kondisi FROM angkot $where ORDER BY nomor";
$result = $conn->query($sql);

if (!$result) {
    die("Error: " . $conn->error);
}

// Tambahkan ini untuk debugging
debug_to_file($result->fetch_all(MYSQLI_ASSOC), true);
$result->data_seek(0); // Reset pointer hasil query

// Tambahkan ini di awal file, setelah pengecekan login
$aksi = isset($_GET['aksi']) ? clean_input($_GET['aksi']) : '';

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi Angkot</title>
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
        .btn-primary {
            background-color: #007bff;
            border: none;
            transition: all 0.3s;
        }
        .btn-primary:hover {
            background-color: #0056b3;
            transform: scale(1.05);
        }
        .btn-secondary {
            background-color: #6c757d;
            border: none;
        }
        .search-form {
            margin-bottom: 20px;
        }
        .search-form .form-control {
            border-radius: 20px 0 0 20px;
        }
        .search-form .btn {
            border-radius: 0 20px 20px 0;
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="container mt-5 animate__animated animate__fadeIn">
        <h1 class="text-center mb-4">Sistem Informasi Angkot</h1>

        <!-- Form pencarian yang sudah ada sebelumnya -->
        <form action="" method="GET" class="mb-4">
            <div class="input-group">
                <input type="text" class="form-control" placeholder="Cari nomor atau jurusan angkot" name="search" value="<?php echo htmlspecialchars($search); ?>">
                <button class="btn btn-primary" type="submit">Cari</button>
            </div>
        </form>

        <h2 class="mt-5">Daftar Angkot</h2>
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>Nomor</th>
                        <th>Jurusan</th>
                        <th>Harga</th>
                        <th>Status</th>
                        <th>Kondisi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['nomor']); ?></td>
                            <td><?php echo htmlspecialchars($row['jurusan']); ?></td>
                            <td>Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?></td>
                            <td>
                                <?php
                                if ($row['status'] == 'aktif') {
                                    echo '<span class="badge bg-success">Aktif</span>';
                                } elseif ($row['status'] == 'tidak aktif') {
                                    echo '<span class="badge bg-danger">Tidak Aktif</span>';
                                } else {
                                    echo htmlspecialchars($row['status']);
                                }
                                ?>
                            </td>
                            <td>
                                <?php
                                switch ($row['kondisi']) {
                                    case 'Lancar':
                                        echo '<span class="badge bg-success">Lancar</span>';
                                        break;
                                    case 'Macet':
                                        echo '<span class="badge bg-warning text-dark">Macet</span>';
                                        break;
                                    case 'Mogok':
                                        echo '<span class="badge bg-danger">Mogok</span>';
                                        break;
                                    case 'Tidak Aktif':
                                        echo '<span class="badge bg-secondary">Tidak Aktif</span>';
                                        break;
                                    default:
                                        echo htmlspecialchars($row['kondisi']);
                                }
                                ?>
                            </td>
                            <td>
                                <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'user' && $row['status'] == 'aktif'): ?>
                                    <a href="pesan_angkot.php?id=<?php echo $row['id']; ?>" class="btn btn-primary btn-sm">Pesan</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
