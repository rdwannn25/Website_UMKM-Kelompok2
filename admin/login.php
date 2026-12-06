<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../koneksi.php';

// Jika sudah login, langsung arahkan ke Dashboard Admin
if (isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit;
}

$error = '';

if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($password)) {
        $error = "Username dan password wajib diisi!";
    } else {
        $user_sql = mysqli_real_escape_string($koneksi, $username);
        $query    = mysqli_query($koneksi, "SELECT * FROM admin_users WHERE username = '$user_sql' LIMIT 1");
        $admin    = mysqli_fetch_assoc($query);

        if ($admin && (password_verify($password, $admin['password']) || $password === $admin['password'])) {
            $_SESSION['admin_id']   = $admin['id_admin'];
            $_SESSION['username']   = $admin['username'];
            $_SESSION['nama_admin'] = $admin['nama_lengkap'];

            header("Location: index.php");
            exit;
        } else {
            $error = "Username atau password salah!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - KantinSehati</title>
    <link rel="stylesheet" href="../Asset/css/bootstrap.min.css">
    <link rel="stylesheet" href="../Asset/css/bootstrap-icons.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: linear-gradient(135deg, #103f36 0%, #198754 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .login-card {
            width: 100%;
            max-width: 420px;
            background: #ffffff;
            border-radius: 24px;
            padding: 36px 32px;
            box-shadow: 0 18px 40px rgba(0, 0, 0, 0.22);
        }
        .brand-badge {
            width: 60px;
            height: 60px;
            border-radius: 18px;
            background: linear-gradient(135deg, #103f36, #198754);
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            margin-bottom: 14px;
        }
        .btn-login {
            background-color: #103f36;
            color: #fff;
            border: none;
            border-radius: 50px;
            padding: 11px;
            font-weight: 600;
            transition: background-color 0.2s;
        }
        .btn-login:hover {
            background-color: #198754;
            color: #fff;
        }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="text-center mb-4">
            <div class="brand-badge">
                <i class="bi bi-shop"></i>
            </div>
            <h4 class="fw-bold text-dark mb-1">Admin KantinSehati</h4>
            <p class="text-muted small mb-0">Silakan masuk untuk mengelola data website</p>
        </div>

        <?php if ($error): ?>
            <div class="alert alert-danger py-2 small rounded-3"><?= htmlspecialchars($error) ?></div>
        <?php elseif (isset($_GET['pesan']) && $_GET['pesan'] === 'logout'): ?>
            <div class="alert alert-success py-2 small rounded-3">Anda telah berhasil keluar dari panel admin.</div>
        <?php elseif (isset($_GET['pesan']) && $_GET['pesan'] === 'belum_login'): ?>
            <div class="alert alert-warning py-2 small rounded-3">Silakan login terlebih dahulu untuk mengakses halaman admin.</div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <div class="mb-3">
                <label class="form-label fw-semibold small">Username</label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
                    <input type="text" name="username" class="form-control" placeholder="Masukkan username" required autofocus>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold small">Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-lock"></i></span>
                    <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                </div>
            </div>

            <button type="submit" name="login" class="btn btn-login w-100 mb-3">
                <i class="bi bi-box-arrow-in-right me-1"></i> Masuk ke Panel Admin
            </button>
        </form>

        <div class="bg-light rounded-3 p-2 text-center small text-muted mb-3">
        </div>

        <div class="text-center">
            <a href="../beranda.php" class="text-success text-decoration-none small fw-semibold">
                <i class="bi bi-arrow-left"></i> Kembali ke Website KantinSehati
            </a>
        </div>
    </div>
</body>
</html>