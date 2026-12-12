<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/koneksi.php';

if (empty($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

$csrf_token = generate_csrf();
$flash_success = $_SESSION['admin_flash_success'] ?? '';
$flash_error   = $_SESSION['admin_flash_error'] ?? '';
unset($_SESSION['admin_flash_success'], $_SESSION['admin_flash_error']);

// Statistik
$stat_total = 0;
$stat_rpl   = 0;
$stat_tkj   = 0;
$stat_today = 0;

$res_stat = $conn->query(
    "SELECT
        COUNT(*) AS total,
        SUM(jurusan = 'RPL') AS total_rpl,
        SUM(jurusan = 'TKJ') AS total_tkj,
        SUM(DATE(tanggal_daftar) = CURDATE()) AS total_today
     FROM pendaftaran"
);
if ($row_stat = $res_stat->fetch_assoc()) {
    $stat_total = (int)($row_stat['total'] ?? 0);
    $stat_rpl   = (int)($row_stat['total_rpl'] ?? 0);
    $stat_tkj   = (int)($row_stat['total_tkj'] ?? 0);
    $stat_today = (int)($row_stat['total_today'] ?? 0);
}
$res_stat->free();

$pct_rpl = $stat_total > 0 ? round(($stat_rpl / $stat_total) * 100) : 0;
$pct_tkj = $stat_total > 0 ? round(($stat_tkj / $stat_total) * 100) : 0;

// Filter & pencarian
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
    <title>Dashboard Admin - PPDB SMK PGRI 2 Ponorogo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>
    <!-- Executive Navy Hero Header -->
    <header class="admin-hero-header">
        <div class="container">
            <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-white rounded-4 p-2 shadow-sm d-inline-flex align-items-center justify-content-center" style="width: 56px; height: 56px;">
                        <img src="../assets/img/logo.png" alt="Logo SMK PGRI 2 Ponorogo" width="42" height="42" class="object-fit-contain">
                    </div>
                    <div>
                        <h3 class="mb-0 fw-bold font-heading text-white">Dashboard Admin PPDB</h3>
                        <small class="text-white-50">Sistem Penerimaan Peserta Didik Baru &bull; SMK PGRI 2 Ponorogo</small>
                    </div>
                </div>

                <div class="d-flex flex-wrap align-items-center gap-2">
                    <span class="badge rounded-pill px-3 py-2 d-inline-flex align-items-center gap-2" style="background: rgba(255,255,255,0.12); border: 1px solid rgba(255,255,255,0.2);">
                        <span class="online-dot"></span>
                        <span class="fw-medium"><?= e($_SESSION['admin_nama'] ?? 'Panitia PPDB SMK PGRI 2') ?></span>
                    </span>
                    <a href="../index.php" class="btn btn-glass-light btn-sm rounded-3 px-3 py-2">
                        <i class="bi bi-globe me-1"></i>Lihat Web
                    </a>
                    <a href="logout.php" class="btn btn-danger btn-sm rounded-3 px-3 py-2 fw-semibold">
                        <i class="bi bi-box-arrow-right me-1"></i>Logout
                    </a>
                </div>
            </div>
        </div>
    </header>

    <main class="container pb-5">
        <!-- 4 Overlapping KPI Cards -->
        <div class="row g-3 mb-4 kpi-overlap-row">
            <div class="col-sm-6 col-lg-3">
                <div class="card kpi-card h-100 p-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted small fw-semibold text-uppercase">Total Pendaftar</span>
                            <span class="p-2 rounded-3" style="background-color: var(--ppdb-royal-soft); color: var(--ppdb-royal);">
                                <i class="bi bi-people-fill fs-5"></i>
                            </span>
                        </div>
                        <h2 class="fw-bold stat-number mb-0"><?= $stat_total ?></h2>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-lg-3">
                <div class="card kpi-card h-100 p-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted small fw-semibold text-uppercase">Pendaftar RPL</span>
                            <span class="badge badge-rpl"><?= $pct_rpl ?>%</span>
                        </div>
                        <h2 class="fw-bold stat-number mb-2"><?= $stat_rpl ?></h2>
                        <div class="progress" style="height: 6px;">
                            <div class="progress-bar bg-primary" style="width: <?= $pct_rpl ?>%"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-lg-3">
                <div class="card kpi-card h-100 p-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted small fw-semibold text-uppercase">Pendaftar TKJ</span>
                            <span class="badge badge-tkj"><?= $pct_tkj ?>%</span>
                        </div>
                        <h2 class="fw-bold stat-number mb-2"><?= $stat_tkj ?></h2>
                        <div class="progress" style="height: 6px;">
                            <div class="progress-bar" style="width: <?= $pct_tkj ?>%; background-color: var(--ppdb-cyan);"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-lg-3">
                <div class="card kpi-card h-100 p-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted small fw-semibold text-uppercase">Pendaftar Hari Ini</span>
                            <span class="p-2 rounded-3 bg-success bg-opacity-10 text-success">
                                <i class="bi bi-calendar-check fs-5"></i>
                            </span>
                        </div>
                        <h2 class="fw-bold stat-number mb-0"><?= $stat_today ?></h2>
                    </div>
                </div>
            </div>
        </div>

        <?php if ($flash_success !== ''): ?>
            <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
                <i class="bi bi-check-circle me-1"></i><?= e($flash_success) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        <?php endif; ?>

        <?php if ($flash_error !== ''): ?>
            <div class="alert alert-danger alert-dismissible fade show rounded-3" role="alert">
                <i class="bi bi-exclamation-triangle me-1"></i><?= e($flash_error) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        <?php endif; ?>

        <!-- Toolbar Pencarian & Filter Terpadu -->
        <div class="card card-elevated mb-4">
            <div class="card-body p-4">
                <form action="dashboard.php" method="GET" class="row g-2 align-items-end">
                    <div class="col-md-5">
                        <label for="q" class="form-label small fw-semibold">Cari Nama / NISN</label>
                        <input
                            type="text"
                            class="form-control"
                            id="q"
                            name="q"
                            value="<?= e($search) ?>"
                            placeholder="Masukkan nama lengkap atau NISN..."
                        >
                    </div>
                    <div class="col-md-3">
                        <label for="jurusan" class="form-label small fw-semibold">Filter Jurusan</label>
                        <select class="form-select" id="jurusan" name="jurusan">
                            <option value="Semua" <?= $jurusan === 'Semua' ? 'selected' : '' ?>>Semua Jurusan</option>
                            <option value="RPL" <?= $jurusan === 'RPL' ? 'selected' : '' ?>>RPL</option>
                            <option value="TKJ" <?= $jurusan === 'TKJ' ? 'selected' : '' ?>>TKJ</option>
                        </select>
                    </div>
                    <div class="col-md-4 d-flex gap-2">
                        <button type="submit" class="btn btn-royal flex-grow-1 rounded-3">
                            <i class="bi bi-search me-1"></i>Cari
                        </button>
                        <a href="dashboard.php" class="btn btn-outline-secondary rounded-3">Reset</a>
                        <a href="export_pdf.php?q=<?= urlencode($search) ?>&jurusan=<?= urlencode($jurusan) ?>" target="_blank" class="btn btn-danger rounded-3 text-nowrap">
                            <i class="bi bi-file-earmark-pdf me-1"></i>Ekspor PDF
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tabel Data Interaktif -->
        <div class="card card-elevated overflow-hidden">
            <div class="card-header bg-white py-3 px-4 d-flex justify-content-between align-items-center border-bottom">
                <h5 class="mb-0 fw-bold">Daftar Calon Peserta Didik</h5>
                <span class="badge bg-light text-dark border px-3 py-2 rounded-pill"><?= count($pendaftar_list) ?> data</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">No</th>
                                <th>Calon Siswa</th>
                                <th>NISN</th>
                                <th>Asal Sekolah</th>
                                <th>No. HP</th>
                                <th>Jurusan</th>
                                <th>Tgl Daftar</th>
                                <th class="text-center pe-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($pendaftar_list)): ?>
                                <tr>
                                    <td colspan="8" class="text-center py-5 text-muted">
                                        Belum ada data pendaftar yang sesuai.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php $no = 1; foreach ($pendaftar_list as $row): ?>
                                    <?php
                                        $nama_str = trim((string)$row['nama_lengkap']);
                                        $inisial = strtoupper(substr($nama_str, 0, 1));
                                    ?>
                                    <tr>
                                        <td class="ps-4 text-muted"><?= $no++ ?></td>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <span class="avatar-initial"><?= e($inisial) ?></span>
                                                <span class="fw-semibold"><?= e($row['nama_lengkap']) ?></span>
                                            </div>
                                        </td>
                                        <td class="font-monospace small"><?= e($row['nisn']) ?></td>
                                        <td><?= e($row['asal_sekolah']) ?></td>
                                        <td><?= e($row['no_hp']) ?></td>
                                        <td>
                                            <span class="badge rounded-pill px-3 py-2 <?= $row['jurusan'] === 'RPL' ? 'badge-rpl' : 'badge-tkj' ?>">
                                                <?= e($row['jurusan']) ?>
                                            </span>
                                        </td>
                                        <td class="small text-muted"><?= e($row['tanggal_daftar']) ?></td>
                                        <td class="text-center text-nowrap pe-4">
                                            <button
                                                type="button"
                                                class="btn btn-outline-primary btn-sm rounded-3 btn-detail"
                                                title="Detail"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalDetail"
                                                data-nama="<?= e($row['nama_lengkap']) ?>"
                                                data-nisn="<?= e($row['nisn']) ?>"
                                                data-ttl="<?= e($row['tempat_lahir'] . ', ' . $row['tanggal_lahir']) ?>"
                                                data-jk="<?= e($row['jenis_kelamin']) ?>"
                                                data-alamat="<?= e($row['alamat']) ?>"
                                                data-asal="<?= e($row['asal_sekolah']) ?>"
                                                data-hp="<?= e($row['no_hp']) ?>"
                                                data-jurusan="<?= e($row['jurusan']) ?>"
                                                data-tgl="<?= e($row['tanggal_daftar']) ?>"
                                            >
                                                <i class="bi bi-eye"></i>
                                            </button>
                                            <a href="edit.php?id=<?= (int)$row['id'] ?>" class="btn btn-outline-warning btn-sm rounded-3" title="Edit">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                            <button
                                                type="button"
                                                class="btn btn-outline-danger btn-sm rounded-3 btn-hapus"
                                                title="Hapus"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalHapus"
                                                data-id="<?= (int)$row['id'] ?>"
                                                data-nama="<?= e($row['nama_lengkap']) ?>"
                                            >
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <!-- Modal Detail Pendaftar -->
    <div class="modal fade" id="modalDetail" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow">
                <div class="modal-header bg-gradient-navy text-white">
                    <h5 class="modal-title fw-bold">Detail Calon Peserta Didik</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <table class="table table-sm table-bordered mb-0">
                        <tbody>
                            <tr><th class="bg-light w-40">Nama Lengkap</th><td id="detNama"></td></tr>
                            <tr><th class="bg-light">NISN</th><td id="detNisn"></td></tr>
                            <tr><th class="bg-light">Tempat, Tgl Lahir</th><td id="detTtl"></td></tr>
                            <tr><th class="bg-light">Jenis Kelamin</th><td id="detJk"></td></tr>
                            <tr><th class="bg-light">Alamat</th><td id="detAlamat"></td></tr>
                            <tr><th class="bg-light">Asal Sekolah</th><td id="detAsal"></td></tr>
                            <tr><th class="bg-light">Nomor HP</th><td id="detHp"></td></tr>
                            <tr><th class="bg-light">Jurusan</th><td id="detJurusan"></td></tr>
                            <tr><th class="bg-light">Tanggal Daftar</th><td id="detTgl"></td></tr>
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary rounded-3" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Konfirmasi Hapus -->
    <div class="modal fade" id="modalHapus" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title fw-bold">Konfirmasi Hapus Data</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <form action="hapus.php" method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="csrf_token" value="<?= e($csrf_token) ?>">
                        <input type="hidden" name="id" id="hapusId" value="">
                        <p class="mb-0">Apakah Anda yakin ingin menghapus data pendaftar <strong id="hapusNama"></strong>? Tindakan ini tidak dapat dibatalkan.</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary rounded-3" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger fw-semibold rounded-3">Ya, Hapus</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
            document.querySelectorAll('.btn-detail').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    document.getElementById('detNama').textContent = btn.dataset.nama || '';
                    document.getElementById('detNisn').textContent = btn.dataset.nisn || '';
                    document.getElementById('detTtl').textContent = btn.dataset.ttl || '';
                    document.getElementById('detJk').textContent = btn.dataset.jk || '';
                    document.getElementById('detAlamat').textContent = btn.dataset.alamat || '';
                    document.getElementById('detAsal').textContent = btn.dataset.asal || '';
                    document.getElementById('detHp').textContent = btn.dataset.hp || '';
                    document.getElementById('detJurusan').textContent = btn.dataset.jurusan || '';
                    document.getElementById('detTgl').textContent = btn.dataset.tgl || '';
                });
            });

            document.querySelectorAll('.btn-hapus').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    document.getElementById('hapusId').value = btn.dataset.id || '';
                    document.getElementById('hapusNama').textContent = btn.dataset.nama || '';
                });
            });
        })();
    </script>
</body>
</html>
