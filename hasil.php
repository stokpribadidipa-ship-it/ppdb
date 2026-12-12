<?php
declare(strict_types=1);

require_once __DIR__ . '/config/koneksi.php';

$data = null;

if (!empty($_SESSION['ppdb_berhasil']) && is_array($_SESSION['ppdb_berhasil'])) {
    $data = $_SESSION['ppdb_berhasil'];
} elseif (!empty($_GET['nisn']) && preg_match('/^[0-9]{10}$/', (string)$_GET['nisn'])) {
    $nisn_param = (string)$_GET['nisn'];
    $stmt = $conn->prepare('SELECT id, nama_lengkap, nisn, tempat_lahir, tanggal_lahir, jenis_kelamin, alamat, asal_sekolah, no_hp, jurusan, tanggal_daftar FROM pendaftaran WHERE nisn = ? LIMIT 1');
    $stmt->bind_param('s', $nisn_param);
    $stmt->execute();
    $res = $stmt->get_result();
    $data = $res->fetch_assoc();
    $stmt->close();
}

if (!$data) {
    header('Location: index.php');
    exit;
}

$no_pendaftaran = 'PPDB-2026-' . str_pad((string)($data['id'] ?? 1), 4, '0', STR_PAD_LEFT);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Pendaftaran - PPDB SMK PGRI 2 Ponorogo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-glass no-print">
        <div class="container py-1">
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2 font-heading" href="index.php">
                <img src="assets/img/logo.png" alt="Logo SMK PGRI 2 Ponorogo" width="38" height="38" class="object-fit-contain">
                <span>SMK PGRI 2 Ponorogo</span>
            </a>
        </div>
    </nav>

    <main class="container my-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card card-elevated overflow-hidden print-card">
                    <div class="bg-gradient-navy text-white p-4 text-center">
                        <span class="badge bg-success px-3 py-2 rounded-pill mb-2 fw-semibold">
                            <i class="bi bi-patch-check-fill me-1"></i>TERDAFTAR &amp; TERVERIFIKASI
                        </span>
                        <h4 class="mb-1 fw-bold">Kartu Tanda Bukti Registrasi Digital (E-Pass)</h4>
                        <small class="opacity-75">PPDB Online SMK PGRI 2 Ponorogo &bull; Tahun Ajaran 2026/2027</small>
                    </div>

                    <div class="card-body p-4 p-md-5">
                        <div class="text-center p-3 rounded-4 mb-3" style="background-color: var(--ppdb-royal-soft); border: 1px solid rgba(37, 99, 235, 0.2);">
                            <small class="text-muted text-uppercase fw-semibold d-block mb-1">Nomor Registrasi</small>
                            <div class="fs-2 fw-bold font-monospace text-primary"><?= e($no_pendaftaran) ?></div>
                        </div>

                        <div class="ticket-divider"></div>

                        <table class="table table-borderless align-middle mb-4">
                            <tbody>
                                <tr class="border-bottom">
                                    <th class="text-muted fw-medium py-3 w-35">Nama Lengkap</th>
                                    <td class="fw-bold py-3"><?= e($data['nama_lengkap'] ?? '') ?></td>
                                </tr>
                                <tr class="border-bottom">
                                    <th class="text-muted fw-medium py-3">NISN</th>
                                    <td class="font-monospace py-3"><?= e($data['nisn'] ?? '') ?></td>
                                </tr>
                                <tr class="border-bottom">
                                    <th class="text-muted fw-medium py-3">Tempat, Tanggal Lahir</th>
                                    <td class="py-3"><?= e(($data['tempat_lahir'] ?? '') . ', ' . ($data['tanggal_lahir'] ?? '')) ?></td>
                                </tr>
                                <tr class="border-bottom">
                                    <th class="text-muted fw-medium py-3">Jenis Kelamin</th>
                                    <td class="py-3"><?= e($data['jenis_kelamin'] ?? '') ?></td>
                                </tr>
                                <tr class="border-bottom">
                                    <th class="text-muted fw-medium py-3">Alamat</th>
                                    <td class="py-3"><?= e($data['alamat'] ?? '') ?></td>
                                </tr>
                                <tr class="border-bottom">
                                    <th class="text-muted fw-medium py-3">Asal Sekolah</th>
                                    <td class="py-3"><?= e($data['asal_sekolah'] ?? '') ?></td>
                                </tr>
                                <tr class="border-bottom">
                                    <th class="text-muted fw-medium py-3">Nomor HP</th>
                                    <td class="py-3"><?= e($data['no_hp'] ?? '') ?></td>
                                </tr>
                                <tr>
                                    <th class="text-muted fw-medium py-3">Pilihan Jurusan</th>
                                    <td class="py-3">
                                        <span class="badge rounded-pill px-3 py-2 fs-6 <?= ($data['jurusan'] ?? '') === 'RPL' ? 'badge-rpl' : 'badge-tkj' ?>">
                                            <?= e($data['jurusan'] ?? '') ?>
                                        </span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>

                        <div class="d-flex flex-wrap justify-content-between gap-2 no-print">
                            <a href="index.php" class="btn btn-outline-secondary rounded-3 px-4">
                                <i class="bi bi-house me-1"></i>Kembali ke Beranda
                            </a>
                            <button type="button" onclick="window.print()" class="btn btn-royal fw-semibold rounded-3 px-4">
                                <i class="bi bi-printer me-1"></i>Cetak / Simpan PDF
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
