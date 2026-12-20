<?php
session_start();
require_once 'config.php';

// Cek apakah pengguna sudah login
if (is_logged_in()) {
    redirect_based_on_role($_SESSION['role']);
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['username'] = $user['username'];
        
        if ($user['role'] === 'driver') {
            // Update angkot_id jika belum ada
            if (empty($user['angkot_id'])) {
                $angkot_id = update_driver_angkot($conn, $user['username']);
                if ($angkot_id) {
                    $_SESSION['angkot_id'] = $angkot_id;
                }
            } else {
                $_SESSION['angkot_id'] = $user['angkot_id'];
            }
        }
        
        redirect_based_on_role($user['role']);
    } else {
        $error = "Username atau password salah";
    }
}

function redirect_based_on_role($role) {
    switch ($role) {
        case 'user':
            redirect('user_dashboard.php');
            break;
        case 'driver':
            redirect('driver_dashboard.php');
            break;
        case 'owner':
            redirect('owner_dashboard.php');
            break;
        default:
            redirect('index.php');
            break;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Angkot</title>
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
                <h2 class="text-center animate__animated animate__bounceInDown">Login</h2>
                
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
                    <button type="submit" class="btn btn-primary w-100">Login</button>
                </form>

                <p class="mt-3 text-center">Belum punya akun? <a href="register.php">Daftar disini</a></p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
