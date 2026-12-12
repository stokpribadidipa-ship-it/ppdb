<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/koneksi.php';

if (!empty($_SESSION['admin_id'])) {
    header('Location: dashboard.php');
    exit;
}

$csrf_token = generate_csrf();
$error = '';
$username_old = '';

// Rate limiting: maksimal 5 kali gagal login per 5 menit (300 detik)
$max_attempts = 5;
$lockout_seconds = 300;
$attempts = (int)($_SESSION['login_attempts'] ?? 0);
$last_attempt_time = (int)($_SESSION['login_last_attempt'] ?? 0);

if ($attempts >= $max_attempts && (time() - $last_attempt_time) < $lockout_seconds) {
    $sisa_detik = $lockout_seconds - (time() - $last_attempt_time);
    $error = 'Terlalu banyak percobaan login gagal. Silakan coba lagi dalam ' . ceil($sisa_detik / 60) . ' menit.';
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ((time() - $last_attempt_time) >= $lockout_seconds) {
        $attempts = 0;
        $_SESSION['login_attempts'] = 0;
    }

    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $error = 'Sesi login tidak valid. Silakan muat ulang halaman.';
    } else {
        $username = trim((string)($_POST['username'] ?? ''));
        $password = (string)($_POST['password'] ?? '');
        $username_old = $username;

        if ($username === '' || $password === '') {
            $error = 'Username dan password wajib diisi.';
        } else {
            $stmt = $conn->prepare('SELECT id, username, password, nama_admin FROM admin WHERE username = ? LIMIT 1');
            $stmt->bind_param('s', $username);
            $stmt->execute();
            $result = $stmt->get_result();
            $admin = $result->fetch_assoc();
            $stmt->close();

            if ($admin && password_verify($password, $admin['password'])) {
                session_regenerate_id(true);
                unset($_SESSION['login_attempts'], $_SESSION['login_last_attempt']);
                $_SESSION['admin_id'] = (int)$admin['id'];
                $_SESSION['admin_username'] = $admin['username'];
                $_SESSION['admin_nama'] = $admin['nama_admin'];
                $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

                header('Location: dashboard.php');
                exit;
            } else {
                $_SESSION['login_attempts'] = $attempts + 1;
                $_SESSION['login_last_attempt'] = time();
                $error = 'Username atau password tidak sesuai.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Admin - PPDB SMK PGRI 2 Ponorogo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body class="d-flex align-items-center min-vh-100 hero-mesh py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="card card-elevated overflow-hidden">
                    <div class="bg-gradient-navy text-white text-center p-4">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-4 mb-3 p-2 bg-white shadow-sm">
                            <img src="../assets/img/logo.png" alt="Logo SMK PGRI 2 Ponorogo" width="52" height="52" class="object-fit-contain">
                        </div>
                        <h5 class="mb-1 fw-bold">Portal Admin PPDB</h5>
                        <small class="opacity-75">SMK PGRI 2 Ponorogo</small>
                    </div>
                    <div class="card-body p-4 p-md-4">
                        <?php if ($error !== ''): ?>
                            <div class="alert alert-danger rounded-3 small" role="alert">
                                <i class="bi bi-exclamation-triangle me-1"></i><?= e($error) ?>
                            </div>
                        <?php endif; ?>

                        <form action="login.php" method="POST">
                            <input type="hidden" name="csrf_token" value="<?= e($csrf_token) ?>">

                            <div class="mb-3">
                                <label for="username" class="form-label fw-semibold small">Username</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-person text-muted"></i></span>
                                    <input
                                        type="text"
                                        class="form-control border-start-0"
                                        id="username"
                                        name="username"
                                        value="<?= e($username_old) ?>"
                                        required
                                        autofocus
                                    >
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="password" class="form-label fw-semibold small">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-key text-muted"></i></span>
                                    <input
                                        type="password"
                                        class="form-control border-start-0 border-end-0"
                                        id="password"
                                        name="password"
                                        required
                                    >
                                    <button class="btn btn-outline-secondary bg-light border-start-0" type="button" id="togglePassword" aria-label="Tampilkan password">
                                        <i class="bi bi-eye" id="toggleIcon"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-royal fw-semibold py-2 rounded-3">
                                    <i class="bi bi-box-arrow-in-right me-1"></i>Masuk
                                </button>
                                <a href="../index.php" class="btn btn-outline-secondary btn-sm rounded-3 py-2">
                                    <i class="bi bi-arrow-left me-1"></i>Kembali ke Beranda
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
            const toggleBtn = document.getElementById('togglePassword');
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');

            if (toggleBtn && passwordInput && toggleIcon) {
                toggleBtn.addEventListener('click', function () {
                    const isPassword = passwordInput.type === 'password';
                    passwordInput.type = isPassword ? 'text' : 'password';
                    toggleIcon.className = isPassword ? 'bi bi-eye-slash' : 'bi bi-eye';
                });
            }
        })();
    </script>
</body>
</html>
