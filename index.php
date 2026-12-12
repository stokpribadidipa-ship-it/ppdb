<?php
declare(strict_types=1);

require_once __DIR__ . '/config/koneksi.php';

// Statistik ringkas untuk Hero Section
$total_pendaftar = 0;
$res_count = $conn->query('SELECT COUNT(*) AS total FROM pendaftaran');
if ($row_count = $res_count->fetch_assoc()) {
    $total_pendaftar = (int)($row_count['total'] ?? 0);
}
$res_count->free();

// Cek Status Pendaftaran via NISN
$cek_nisn = trim((string)($_GET['cek_nisn'] ?? ''));
$cek_error = '';
$cek_data = null;

if (isset($_GET['cek_nisn'])) {
    if (!preg_match('/^[0-9]{10}$/', $cek_nisn)) {
        $cek_error = 'NISN harus terdiri dari tepat 10 digit angka.';
    } else {
        $stmt = $conn->prepare('SELECT id, nama_lengkap, nisn, jurusan, asal_sekolah, tanggal_daftar FROM pendaftaran WHERE nisn = ? LIMIT 1');
        $stmt->bind_param('s', $cek_nisn);
        $stmt->execute();
        $res = $stmt->get_result();
        $cek_data = $res->fetch_assoc();
        $stmt->close();

        if (!$cek_data) {
            $cek_error = 'Data pendaftaran dengan NISN ' . $cek_nisn . ' tidak ditemukan.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PPDB Online - SMK PGRI 2 Ponorogo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <!-- Glassmorphic Sticky Navbar -->
    <nav class="navbar navbar-expand-lg navbar-glass sticky-top">
        <div class="container py-1">
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2 font-heading" href="index.php">
                <img src="assets/img/logo.png" alt="Logo SMK PGRI 2 Ponorogo" width="38" height="38" class="object-fit-contain">
                <span>SMK PGRI 2 Ponorogo</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">
                    <li class="nav-item"><a class="nav-link fw-medium active" href="#beranda">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link fw-medium" href="#jurusan">Kompetensi Keahlian</a></li>
                    <li class="nav-item"><a class="nav-link fw-medium" href="#alur">Alur Pendaftaran</a></li>
                    <li class="nav-item"><a class="nav-link fw-medium" href="#cek-status">Cek Status</a></li>
                    <li class="nav-item ms-lg-2">
                        <a class="btn btn-outline-dark btn-sm fw-semibold rounded-3 px-3 py-2" href="admin/login.php">
                            <i class="bi bi-shield-lock me-1"></i>Portal Admin
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section Split-Layout -->
    <header id="beranda" class="hero-mesh">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-7">
                    <span class="badge rounded-pill px-3 py-2 mb-3 fw-semibold" style="background-color: var(--ppdb-royal-soft); color: var(--ppdb-royal);">
                        <i class="bi bi-stars me-1"></i>PPDB Online Tahun Ajaran 2026/2027
                    </span>
                    <h1 class="display-4 fw-extrabold mb-3 text-dark">
                        Wujudkan Masa Depan Digital di <span style="color: var(--ppdb-royal);">SMK PGRI 2 Ponorogo</span>
                    </h1>
                    <p class="lead text-secondary mb-4">
                        Penerimaan Peserta Didik Baru kini lebih cepat, transparan, dan mudah. Pilih kompetensi keahlian unggulan berbasis industri dan siap kerja.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="daftar.php" onclick="window.location.href='daftar.php'; return false;" class="btn btn-royal btn-lg fw-bold px-4 py-3 rounded-3">
                            <i class="bi bi-pencil-square me-2"></i>Daftar Sekarang
                        </a>
                        <a href="#cek-status" class="btn btn-outline-secondary btn-lg px-4 py-3 rounded-3 fw-semibold bg-white">
                            <i class="bi bi-search me-2"></i>Cek Status Pendaftaran
                        </a>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="card card-elevated p-4">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <span class="text-muted small fw-semibold text-uppercase">Ringkasan PPDB</span>
                                <h5 class="fw-bold mb-0">Gelombang Aktif</h5>
                            </div>
                            <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill fw-semibold">
                                <i class="bi bi-circle-fill me-1" style="font-size: 0.5rem;"></i>Dibuka
                            </span>
                        </div>
                        <div class="p-3 rounded-4 mb-3" style="background-color: var(--ppdb-royal-soft);">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <div class="display-6 fw-bold stat-number" style="color: var(--ppdb-royal);"><?= $total_pendaftar ?></div>
                                    <div class="small text-secondary fw-medium">Calon Siswa Terdaftar</div>
                                </div>
                                <div class="bg-white p-3 rounded-3 shadow-sm text-primary">
                                    <i class="bi bi-people-fill fs-3"></i>
                                </div>
                            </div>
                        </div>
                        <div class="row g-2 text-center">
                            <div class="col-6">
                                <div class="p-3 rounded-3 border bg-light">
                                    <div class="fw-bold fs-5 stat-number">2</div>
                                    <div class="small text-muted">Jurusan Unggulan</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="p-3 rounded-3 border bg-light">
                                    <div class="fw-bold fs-5 stat-number">24/7</div>
                                    <div class="small text-muted">Akses Online</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Bento Grid Kompetensi Keahlian -->
    <section id="jurusan" class="container my-5 py-4">
        <div class="text-center mb-5">
            <span class="badge rounded-pill px-3 py-2 mb-2 fw-semibold" style="background-color: var(--ppdb-royal-soft); color: var(--ppdb-royal);">Program Keahlian</span>
            <h2 class="fw-bold display-6">Kompetensi Keahlian Unggulan</h2>
            <p class="text-muted mx-auto" style="max-width: 600px;">Kurikulum disusun bersama mitra industri untuk membekali siswa dengan keahlian praktis dan sertifikasi.</p>
        </div>

        <div class="row g-4 justify-content-center">
            <div class="col-md-6">
                <div class="card card-elevated card-jurusan h-100 overflow-hidden">
                    <div class="p-4 border-bottom" style="background: linear-gradient(135deg, #EFF6FF 0%, #FFFFFF 100%);">
                        <div class="d-flex align-items-center gap-3">
                            <div class="p-3 rounded-4 bg-primary text-white shadow-sm">
                                <i class="bi bi-code-slash fs-3"></i>
                            </div>
                            <div>
                                <span class="badge badge-rpl mb-1">RPL</span>
                                <h4 class="fw-bold mb-0">Rekayasa Perangkat Lunak</h4>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <p class="text-secondary">
                            Mempelajari perancangan, pengembangan, dan pengujian perangkat lunak berbasis web, mobile, serta pengelolaan basis data modern.
                        </p>
                        <ul class="list-unstyled small text-muted mb-4">
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i>Pemrograman Web &amp; Aplikasi Mobile</li>
                            <li class="mb-2"><i class="bi bi-check-circle-fill text-primary me-2"></i>Desain UI/UX &amp; Manajemen Basis Data</li>
                            <li><i class="bi bi-check-circle-fill text-primary me-2"></i>Pengujian &amp; Implementasi Sistem</li>
                        </ul>
                        <div class="d-flex flex-wrap gap-2">
                            <span class="badge rounded-pill badge-rpl px-3 py-2">Full-Stack Developer</span>
                            <span class="badge rounded-pill badge-rpl px-3 py-2">UI/UX Designer</span>
                            <span class="badge rounded-pill badge-rpl px-3 py-2">Database Admin</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card card-elevated card-jurusan h-100 overflow-hidden">
                    <div class="p-4 border-bottom" style="background: linear-gradient(135deg, #ECFEFF 0%, #FFFFFF 100%);">
                        <div class="d-flex align-items-center gap-3">
                            <div class="p-3 rounded-4 text-white shadow-sm" style="background-color: var(--ppdb-cyan);">
                                <i class="bi bi-hdd-network fs-3"></i>
                            </div>
                            <div>
                                <span class="badge badge-tkj mb-1">TKJ</span>
                                <h4 class="fw-bold mb-0">Teknik Komputer dan Jaringan</h4>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <p class="text-secondary">
                            Mempelajari perakitan perangkat keras komputer, instalasi sistem operasi, konfigurasi jaringan, administrasi server, dan keamanan siber.
                        </p>
                        <ul class="list-unstyled small text-muted mb-4">
                            <li class="mb-2"><i class="bi bi-check-circle-fill me-2" style="color: var(--ppdb-cyan);"></i>Perakitan &amp; Perawatan Komputer</li>
                            <li class="mb-2"><i class="bi bi-check-circle-fill me-2" style="color: var(--ppdb-cyan);"></i>Konfigurasi Routing, Switching &amp; Fiber Optic</li>
                            <li><i class="bi bi-check-circle-fill me-2" style="color: var(--ppdb-cyan);"></i>Administrasi Server &amp; Keamanan Jaringan</li>
                        </ul>
                        <div class="d-flex flex-wrap gap-2">
                            <span class="badge rounded-pill badge-tkj px-3 py-2">Network Engineer</span>
                            <span class="badge rounded-pill badge-tkj px-3 py-2">Cloud &amp; Server Admin</span>
                            <span class="badge rounded-pill badge-tkj px-3 py-2">IT Support</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Timeline Alur Pendaftaran -->
    <section id="alur" class="bg-white py-5 border-top border-bottom">
        <div class="container py-3">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Alur Pendaftaran</h2>
                <p class="text-muted">4 langkah mudah menjadi bagian dari SMK PGRI 2 Ponorogo.</p>
            </div>
            <div class="row g-4 text-center">
                <div class="col-md-3 stepper-item stepper-line">
                    <div class="step-circle mb-3">01</div>
                    <h5 class="fw-bold">Isi Formulir</h5>
                    <p class="small text-muted mb-0">Lengkapi 9 data wajib calon peserta didik melalui halaman pendaftaran online.</p>
                </div>
                <div class="col-md-3 stepper-item stepper-line">
                    <div class="step-circle mb-3">02</div>
                    <h5 class="fw-bold">Konfirmasi Data</h5>
                    <p class="small text-muted mb-0">Periksa ringkasan biodata pada jendela pratinjau sebelum mengirim.</p>
                </div>
                <div class="col-md-3 stepper-item stepper-line">
                    <div class="step-circle mb-3">03</div>
                    <h5 class="fw-bold">Cetak E-Pass</h5>
                    <p class="small text-muted mb-0">Simpan atau cetak kartu bukti pendaftaran resmi dengan nomor registrasi.</p>
                </div>
                <div class="col-md-3 stepper-item">
                    <div class="step-circle mb-3">04</div>
                    <h5 class="fw-bold">Daftar Ulang</h5>
                    <p class="small text-muted mb-0">Lakukan verifikasi berkas fisik di sekolah sesuai jadwal yang ditentukan.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Cek Status Pendaftaran -->
    <section id="cek-status" class="container my-5 py-4">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card card-elevated p-4 p-md-5">
                    <div class="text-center mb-4">
                        <h3 class="fw-bold mb-1"><i class="bi bi-search text-primary me-2"></i>Cek Status Pendaftaran</h3>
                        <p class="text-muted small mb-0">Masukkan 10 digit NISN untuk melihat status pendaftaran dan mencetak ulang E-Pass.</p>
                    </div>

                    <form action="index.php#cek-status" method="GET" class="row g-2">
                        <div class="col-sm-9">
                            <input
                                type="text"
                                name="cek_nisn"
                                class="form-control form-control-lg"
                                maxlength="10"
                                inputmode="numeric"
                                pattern="[0-9]{10}"
                                value="<?= e($cek_nisn) ?>"
                                placeholder="Masukkan 10 digit NISN Anda..."
                                required
                            >
                        </div>
                        <div class="col-sm-3 d-grid">
                            <button type="submit" class="btn btn-royal btn-lg fw-semibold">Cek Status</button>
                        </div>
                    </form>

                    <?php if ($cek_error !== ''): ?>
                        <div class="alert alert-warning rounded-3 mt-4 mb-0">
                            <i class="bi bi-exclamation-triangle me-2"></i><?= e($cek_error) ?>
                        </div>
                    <?php elseif ($cek_data): ?>
                        <div class="mt-4 p-4 rounded-4 border bg-light">
                            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                                <div>
                                    <span class="badge bg-success mb-2"><i class="bi bi-patch-check-fill me-1"></i>TERDAFTAR &amp; TERVERIFIKASI</span>
                                    <h5 class="fw-bold mb-1"><?= e($cek_data['nama_lengkap']) ?></h5>
                                    <div class="small text-muted">
                                        NISN: <strong><?= e($cek_data['nisn']) ?></strong> &bull;
                                        Jurusan: <span class="badge <?= $cek_data['jurusan'] === 'RPL' ? 'badge-rpl' : 'badge-tkj' ?>"><?= e($cek_data['jurusan']) ?></span>
                                    </div>
                                </div>
                                <a href="hasil.php?nisn=<?= e($cek_data['nisn']) ?>" class="btn btn-success fw-semibold rounded-3 text-nowrap">
                                    <i class="bi bi-printer me-1"></i>Lihat &amp; Cetak Bukti
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ -->
    <section class="container my-5 pb-4">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h3 class="fw-bold text-center mb-4">Pertanyaan Umum (FAQ)</h3>
                <div class="accordion card-elevated overflow-hidden" id="faqAccordion">
                    <div class="accordion-item border-0 border-bottom">
                        <h2 class="accordion-header">
                            <button class="accordion-button fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                Apa saja syarat mendaftar PPDB Online?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                            <div class="accordion-body text-muted small">
                                Calon peserta didik wajib menyiapkan NISN (10 digit), data diri sesuai ijazah/KK, nomor HP/WhatsApp aktif, dan memilih salah satu jurusan (RPL atau TKJ).
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item border-0">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                Bagaimana jika saya salah mengisi data setelah mengirim formulir?
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body text-muted small">
                                Anda dapat menghubungi panitia PPDB SMK PGRI 2 Ponorogo atau meminta bantuan admin sekolah untuk melakukan pembaruan data melalui portal admin.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-navy text-white text-center py-4 mt-5">
        <div class="container">
            <p class="mb-1 fw-semibold font-heading">SMK PGRI 2 Ponorogo</p>
            <small class="opacity-75">&copy; <?= date('Y') ?> Sistem PPDB Online. Hak Cipta Dilindungi.</small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
