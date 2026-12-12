<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/koneksi.php';

if (empty($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

$search  = trim((string)($_GET['q'] ?? ''));
$jurusan = trim((string)($_GET['jurusan'] ?? 'Semua'));
if (!in_array($jurusan, ['Semua', 'RPL', 'TKJ'], true)) {
    $jurusan = 'Semua';
}

$sql = 'SELECT id, nama_lengkap, nisn, tempat_lahir, tanggal_lahir, jenis_kelamin, alamat, asal_sekolah, no_hp, jurusan, tanggal_daftar FROM pendaftaran WHERE 1=1';
$types = '';
$params = [];

if ($search !== '') {
    $sql .= ' AND (nama_lengkap LIKE ? OR nisn LIKE ?)';
    $like = '%' . $search . '%';
    $types .= 'ss';
    $params[] = $like;
    $params[] = $like;
}

if ($jurusan !== 'Semua') {
    $sql .= ' AND jurusan = ?';
    $types .= 's';
    $params[] = $jurusan;
}

$sql .= ' ORDER BY tanggal_daftar DESC, id DESC';

$stmt = $conn->prepare($sql);
if ($types !== '') {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
$pendaftar_list = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Data Pendaftar PPDB - SMK PGRI 2 Ponorogo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #ffffff;
            color: #000000;
            font-size: 12px;
        }
        @media print {
            .no-print {
                display: none !important;
            }
            @page {
                size: A4 landscape;
                margin: 12mm;
            }
        }
    </style>
</head>
<body>
    <div class="container-fluid py-3">
        <div class="d-flex justify-content-between align-items-center mb-3 no-print">
            <a href="dashboard.php" class="btn btn-outline-secondary btn-sm">Kembali ke Dashboard</a>
            <button type="button" onclick="window.print()" class="btn btn-danger btn-sm fw-semibold">
                Simpan / Cetak PDF
            </button>
        </div>

        <div class="text-center mb-4 border-bottom pb-3">
            <img src="../assets/img/logo.png" alt="Logo SMK PGRI 2 Ponorogo" width="56" height="56" class="mb-2 object-fit-contain">
            <h4 class="fw-bold mb-1">LAPORAN DATA PENDAFTAR PPDB ONLINE</h4>
            <h5 class="mb-1">SMK PGRI 2 PONOROGO</h5>
            <small class="text-muted">Dicetak pada: <?= date('d-m-Y H:i') ?> | Total Data: <?= count($pendaftar_list) ?></small>
        </div>

        <table class="table table-bordered table-sm align-middle">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>NISN</th>
                    <th>Nama Lengkap</th>
                    <th>Tempat, Tgl Lahir</th>
                    <th>JK</th>
                    <th>Asal Sekolah</th>
                    <th>No. HP</th>
                    <th>Jurusan</th>
                    <th>Alamat</th>
                    <th>Tgl Daftar</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($pendaftar_list)): ?>
                    <tr>
                        <td colspan="10" class="text-center py-3">Belum ada data pendaftar.</td>
                    </tr>
                <?php else: ?>
                    <?php $no = 1; foreach ($pendaftar_list as $row): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= e($row['nisn']) ?></td>
                            <td><?= e($row['nama_lengkap']) ?></td>
                            <td><?= e($row['tempat_lahir'] . ', ' . $row['tanggal_lahir']) ?></td>
                            <td><?= e($row['jenis_kelamin']) ?></td>
                            <td><?= e($row['asal_sekolah']) ?></td>
                            <td><?= e($row['no_hp']) ?></td>
                            <td><?= e($row['jurusan']) ?></td>
                            <td><?= e($row['alamat']) ?></td>
                            <td><?= e($row['tanggal_daftar']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <script>
        window.addEventListener('load', function () {
            window.print();
        });
    </script>
</body>
</html>
