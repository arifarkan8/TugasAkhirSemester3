<nav class="navbar navbar-expand-lg navbar-dark bg-primary animate__animated animate__fadeInDown">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php">Sistem Angkot</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <?php if (is_logged_in()): ?>
                    <?php if ($_SESSION['role'] === 'user'): ?>
                        <li class="nav-item">
    <a class="nav-link" href="user_dashboard.php">Dashboard</a>
</li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php">Daftar Angkot</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="riwayat_pemesanan.php">Riwayat Pemesanan</a>
                        </li>
                    <?php elseif ($_SESSION['role'] === 'driver'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="driver_dashboard.php">Dashboard Sopir</a>
                        </li>
                    <?php elseif ($_SESSION['role'] === 'owner'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="owner_dashboard.php">Dashboard Owner</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="setoran.php">Setoran</a>
                        </li>
                    <?php endif; ?>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Logout</a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="register.php">Register</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
