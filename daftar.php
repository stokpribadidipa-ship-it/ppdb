<?php
declare(strict_types=1);

require_once __DIR__ . '/config/koneksi.php';

$csrf_token = generate_csrf();
$errors = $_SESSION['ppdb_errors'] ?? [];
$old    = $_SESSION['ppdb_old'] ?? [];
unset($_SESSION['ppdb_errors'], $_SESSION['ppdb_old']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Pendaftaran PPDB - SMK PGRI 2 Ponorogo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-glass sticky-top">
        <div class="container py-1">
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2 font-heading" href="index.php">
                <img src="assets/img/logo.png" alt="Logo SMK PGRI 2 Ponorogo" width="38" height="38" class="object-fit-contain">
                <span>SMK PGRI 2 Ponorogo</span>
            </a>
            <div class="ms-auto">
                <a class="btn btn-outline-dark btn-sm fw-semibold rounded-3" href="index.php">
                    <i class="bi bi-arrow-left me-1"></i>Kembali ke Beranda
                </a>
            </div>
        </div>
    </nav>

    <main class="container my-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card card-elevated overflow-hidden">
                    <div class="bg-gradient-navy text-white p-4">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <div>
                                <h4 class="mb-1 fw-bold"><i class="bi bi-pencil-square me-2"></i>Formulir Pendaftaran PPDB</h4>
                                <small class="opacity-75">Lengkapi seluruh data di bawah ini dengan benar.</small>
                            </div>
                            <span id="formProgressText" class="badge bg-white text-primary px-3 py-2 rounded-pill fw-bold">0% (0/9 field valid)</span>
                        </div>
                        <div class="progress mt-3 bg-white bg-opacity-25" style="height: 8px;">
                            <div
                                id="formProgressBar"
                                class="progress-bar bg-primary"
                                role="progressbar"
                                style="width: 0%;"
                                aria-valuenow="0"
                                aria-valuemin="0"
                                aria-valuemax="100"
                            ></div>
                        </div>
                    </div>

                    <div class="card-body p-4 p-md-5">
                        <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger rounded-3" role="alert">
                                <strong><i class="bi bi-exclamation-octagon me-1"></i>Terjadi kesalahan:</strong>
                                <ul class="mb-0 mt-2">
                                    <?php foreach ($errors as $err): ?>
                                        <li><?= e($err) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <div id="clientErrorAlert" class="alert alert-danger rounded-3 d-none" role="alert">
                            <strong><i class="bi bi-exclamation-octagon me-1"></i>Mohon perbaiki kesalahan berikut:</strong>
                            <ul id="clientErrorList" class="mb-0 mt-2"></ul>
                        </div>

                        <form id="formPendaftaran" action="proses_daftar.php" method="POST" novalidate>
                            <input type="hidden" name="csrf_token" value="<?= e($csrf_token) ?>">

                            <!-- Bagian 1: Identitas Pribadi -->
                            <div class="mb-4 pb-3 border-bottom">
                                <h6 class="fw-bold text-primary text-uppercase small mb-3">
                                    <span class="badge bg-primary me-2">1</span>Identitas Pribadi Calon Siswa
                                </h6>

                                <div class="mb-3">
                                    <label for="nama_lengkap" class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        id="nama_lengkap"
                                        name="nama_lengkap"
                                        maxlength="100"
                                        value="<?= e($old['nama_lengkap'] ?? '') ?>"
                                        placeholder="Masukkan nama lengkap sesuai ijazah"
                                        required
                                    >
                                    <div class="d-flex justify-content-between mt-1">
                                        <small id="namaFeedback" class="text-muted">Ketik nama lengkap Anda.</small>
                                        <small id="namaCount" class="text-muted">0 karakter</small>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="nisn" class="form-label fw-semibold">NISN <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <input
                                            type="text"
                                            class="form-control"
                                            id="nisn"
                                            name="nisn"
                                            maxlength="10"
                                            inputmode="numeric"
                                            value="<?= e($old['nisn'] ?? '') ?>"
                                            placeholder="Masukkan 10 digit NISN"
                                            required
                                        >
                                        <span id="nisnBadge" class="input-group-text bg-danger text-white fw-semibold">0 / 10 digit</span>
                                    </div>
                                    <small class="text-muted">NISN harus tepat 10 digit angka.</small>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="tempat_lahir" class="form-label fw-semibold">Tempat Lahir <span class="text-danger">*</span></label>
                                        <input
                                            type="text"
                                            class="form-control"
                                            id="tempat_lahir"
                                            name="tempat_lahir"
                                            maxlength="50"
                                            value="<?= e($old['tempat_lahir'] ?? '') ?>"
                                            placeholder="Contoh: Ponorogo"
                                            required
                                        >
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="tanggal_lahir" class="form-label fw-semibold">Tanggal Lahir <span class="text-danger">*</span></label>
                                        <input
                                            type="date"
                                            class="form-control"
                                            id="tanggal_lahir"
                                            name="tanggal_lahir"
                                            value="<?= e($old['tanggal_lahir'] ?? '') ?>"
                                            required
                                        >
                                    </div>
                                </div>

                                <div class="mb-2">
                                    <label class="form-label fw-semibold d-block">Jenis Kelamin <span class="text-danger">*</span></label>
                                    <div class="radio-card-group">
                                        <div class="radio-card">
                                            <input
                                                type="radio"
                                                name="jenis_kelamin"
                                                id="jk_laki"
                                                value="Laki-laki"
                                                <?= (($old['jenis_kelamin'] ?? '') === 'Laki-laki') ? 'checked' : '' ?>
                                                required
                                            >
                                            <label for="jk_laki">
                                                <i class="bi bi-gender-male fs-5"></i>
                                                <span>Laki-laki</span>
                                            </label>
                                        </div>
                                        <div class="radio-card">
                                            <input
                                                type="radio"
                                                name="jenis_kelamin"
                                                id="jk_perempuan"
                                                value="Perempuan"
                                                <?= (($old['jenis_kelamin'] ?? '') === 'Perempuan') ? 'checked' : '' ?>
                                                required
                                            >
                                            <label for="jk_perempuan">
                                                <i class="bi bi-gender-female fs-5"></i>
                                                <span>Perempuan</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Bagian 2: Kontak & Domisili -->
                            <div class="mb-4 pb-3 border-bottom">
                                <h6 class="fw-bold text-primary text-uppercase small mb-3">
                                    <span class="badge bg-primary me-2">2</span>Kontak &amp; Domisili
                                </h6>

                                <div class="mb-3">
                                    <label for="no_hp" class="form-label fw-semibold">Nomor HP / WhatsApp <span class="text-danger">*</span></label>
                                    <input
                                        type="tel"
                                        class="form-control"
                                        id="no_hp"
                                        name="no_hp"
                                        maxlength="15"
                                        inputmode="numeric"
                                        value="<?= e($old['no_hp'] ?? '') ?>"
                                        placeholder="Contoh: 081234567890"
                                        required
                                    >
                                    <small id="noHpFeedback" class="text-muted">Masukkan 10-15 digit angka.</small>
                                </div>

                                <div class="mb-2">
                                    <label for="alamat" class="form-label fw-semibold">Alamat Lengkap <span class="text-danger">*</span></label>
                                    <textarea
                                        class="form-control"
                                        id="alamat"
                                        name="alamat"
                                        rows="3"
                                        placeholder="Masukkan alamat lengkap tempat tinggal"
                                        required
                                    ><?= e($old['alamat'] ?? '') ?></textarea>
                                </div>
                            </div>

                            <!-- Bagian 3: Asal Sekolah & Pilihan Jurusan -->
                            <div class="mb-4">
                                <h6 class="fw-bold text-primary text-uppercase small mb-3">
                                    <span class="badge bg-primary me-2">3</span>Asal Sekolah &amp; Pilihan Jurusan
                                </h6>

                                <div class="mb-3">
                                    <label for="asal_sekolah" class="form-label fw-semibold">Asal Sekolah (SMP/MTs) <span class="text-danger">*</span></label>
                                    <input
                                        type="text"
                                        class="form-control"
                                        id="asal_sekolah"
                                        name="asal_sekolah"
                                        maxlength="100"
                                        value="<?= e($old['asal_sekolah'] ?? '') ?>"
                                        placeholder="Contoh: SMPN 1 Ponorogo"
                                        required
                                    >
                                </div>

                                <div class="mb-2">
                                    <label for="jurusan" class="form-label fw-semibold">Pilihan Jurusan <span class="text-danger">*</span></label>
                                    <select class="form-select" id="jurusan" name="jurusan" required>
                                        <option value="">-- Pilih Jurusan --</option>
                                        <option value="RPL" <?= (($old['jurusan'] ?? '') === 'RPL') ? 'selected' : '' ?>>RPL - Rekayasa Perangkat Lunak</option>
                                        <option value="TKJ" <?= (($old['jurusan'] ?? '') === 'TKJ') ? 'selected' : '' ?>>TKJ - Teknik Komputer dan Jaringan</option>
                                    </select>
                                    <div id="jurusanInfo" class="alert alert-info mt-3 d-none mb-0 rounded-3 border-0" style="background-color: var(--ppdb-royal-soft); color: var(--ppdb-navy);">
                                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                            <strong id="jurusanInfoTitle"></strong>
                                            <span class="badge bg-primary rounded-pill px-3 py-1">
                                                <i class="bi bi-check-circle-fill me-1"></i>Pilihan Terdeteksi
                                            </span>
                                        </div>
                                        <p id="jurusanInfoDesc" class="mb-0 small mt-2 text-secondary"></p>
                                    </div>
                                </div>
                            </div>

                            <div class="d-grid d-md-flex justify-content-md-end pt-2">
                                <button type="button" id="btnKonfirmasi" class="btn btn-royal btn-lg px-4 py-3 rounded-3 fw-bold">
                                    <i class="bi bi-check-circle me-2"></i>Konfirmasi Pendaftaran
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Bootstrap Modal Konfirmasi -->
    <div class="modal fade" id="modalKonfirmasi" tabindex="-1" aria-labelledby="modalKonfirmasiLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content rounded-4 border-0 shadow">
                <div class="modal-header bg-gradient-navy text-white p-4">
                    <div>
                        <h5 class="modal-title fw-bold" id="modalKonfirmasiLabel">Pratinjau Dokumen Pendaftaran</h5>
                        <small class="opacity-75">Pastikan seluruh data di bawah ini sudah benar sebelum dikirim.</small>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded-3 h-100">
                                <small class="text-muted d-block">Nama Lengkap</small>
                                <strong id="modalNama"></strong>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded-3 h-100">
                                <small class="text-muted d-block">NISN</small>
                                <strong id="modalNisn"></strong>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded-3 h-100">
                                <small class="text-muted d-block">Tempat, Tanggal Lahir</small>
                                <strong id="modalTtl"></strong>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded-3 h-100">
                                <small class="text-muted d-block">Jenis Kelamin</small>
                                <strong id="modalJk"></strong>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded-3 h-100">
                                <small class="text-muted d-block">Asal Sekolah</small>
                                <strong id="modalAsal"></strong>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded-3 h-100">
                                <small class="text-muted d-block">Nomor HP / WhatsApp</small>
                                <strong id="modalHp"></strong>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="p-3 bg-light rounded-3 h-100">
                                <small class="text-muted d-block">Alamat Lengkap</small>
                                <strong id="modalAlamat"></strong>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 rounded-3 h-100" style="background-color: var(--ppdb-royal-soft);">
                                <small class="text-muted d-block">Pilihan Jurusan</small>
                                <strong id="modalJurusan" class="text-primary fs-5"></strong>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light p-3">
                    <button type="button" class="btn btn-outline-secondary rounded-3" data-bs-dismiss="modal">Kembali / Perbaiki</button>
                    <button type="button" id="btnKirimFinal" class="btn btn-success fw-semibold rounded-3 px-4">
                        <i class="bi bi-send-check me-1"></i>Kirim Pendaftaran
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/validasi.js"></script>
</body>
</html>
