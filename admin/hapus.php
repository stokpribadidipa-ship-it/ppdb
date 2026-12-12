<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/koneksi.php';

if (empty($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: dashboard.php');
    exit;
}

if (!verify_csrf($_POST['csrf_token'] ?? null)) {
    $_SESSION['admin_flash_error'] = 'Sesi tidak valid (CSRF token mismatch).';
    header('Location: dashboard.php');
    exit;
}

$id = (int)($_POST['id'] ?? 0);
if ($id <= 0) {
    $_SESSION['admin_flash_error'] = 'ID pendaftar tidak valid.';
    header('Location: dashboard.php');
    exit;
}

$stmt = $conn->prepare('DELETE FROM pendaftaran WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$stmt->close();

$_SESSION['admin_flash_success'] = 'Data pendaftar berhasil dihapus.';
header('Location: dashboard.php');
exit;
