<?php
session_start();
require_once 'config.php';

if (is_logged_in()) {
    redirect('index.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = clean_input($_POST['username']);
    $password = clean_input($_POST['password']);
    $role = clean_input($_POST['role']);
    $angkot_id = null;

    // Validasi username untuk driver
    if ($role === 'driver' && !preg_match('/^driver_angkot\d+$/', $username)) {
        $error = "Username driver harus dalam format driver_angkot[nomor]. Contoh: driver_angkot77";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Jika role adalah driver, ambil angkot_id
        if ($role === 'driver') {
            $angkot_id = clean_input($_POST['angkot_id']);
        }

        $sql = "INSERT INTO users (username, password, role, angkot_id) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssi", $username, $hashed_password, $role, $angkot_id);

        if ($stmt->execute()) {
            $_SESSION['success'] = "Akun berhasil dibuat. Silakan login.";
            redirect('login.php');
        } else {
            $error = "Gagal membuat akun: " . $conn->error;
        }
    }
}

// Ambil daftar angkot untuk dropdown
$sql_angkot = "SELECT id, nomor, jurusan FROM angkot";
$result_angkot = $conn->query($sql_angkot);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - Sistem Angkot</title>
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
        .form-control {
            border-radius: 10px;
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
        <div class="row justify-content-center">
            <div class="col-md-6">
                <h2 class="text-center animate__animated animate__bounceInDown">Registrasi</h2>
                
                <?php if ($error): ?>
                    <div class="alert alert-danger animate__animated animate__fadeIn" role="alert">
                        <?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <form action="" method="post" class="animate__animated animate__fadeInUp">
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="username" name="username" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <div class="mb-3">
                        <label for="role" class="form-label">Role</label>
                        <select class="form-select" id="role" name="role" required>
                            <option value="user">Penumpang</option>
                            <option value="driver">Sopir</option>
                            <option value="owner">Owner</option>
                        </select>
                    </div>
                    <div class="mb-3" id="angkot-selection" style="display: none;">
                        <label for="angkot_id" class="form-label">Pilih Angkot</label>
                        <select class="form-select" id="angkot_id" name="angkot_id">
                            <?php while ($row = $result_angkot->fetch_assoc()): ?>
                                <option value="<?php echo $row['id']; ?>"><?php echo htmlspecialchars($row['nomor'] . ' - ' . $row['jurusan']); ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Daftar</button>
                </form>

                <p class="mt-3 text-center">Sudah punya akun? <a href="login.php">Login disini</a></p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('role').addEventListener('change', function() {
            var angkotSelection = document.getElementById('angkot-selection');
            if (this.value === 'driver') {
                angkotSelection.style.display = 'block';
                document.getElementById('username').pattern = 'driver_angkot\\d+';
                document.getElementById('username').title = 'Format: driver_angkot[nomor]. Contoh: driver_angkot77';
            } else {
                angkotSelection.style.display = 'none';
                document.getElementById('username').removeAttribute('pattern');
                document.getElementById('username').removeAttribute('title');
            }
        });
    </script>
</body>
</html>
