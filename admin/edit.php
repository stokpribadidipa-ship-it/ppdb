<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/koneksi.php';

if (empty($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
if ($id <= 0) {
    $_SESSION['admin_flash_error'] = 'ID pendaftar tidak valid.';
    header('Location: dashboard.php');
    exit;
}

$stmt_get = $conn->prepare('SELECT * FROM pendaftaran WHERE id = ? LIMIT 1');
$stmt_get->bind_param('i', $id);
$stmt_get->execute();
$res_get = $stmt_get->get_result();
$data = $res_get->fetch_assoc();
$stmt_get->close();

if (!$data) {
    $_SESSION['admin_flash_error'] = 'Data pendaftar tidak ditemukan.';
    header('Location: dashboard.php');
    exit;
}

$csrf_token = generate_csrf();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Sesi tidak valid (CSRF token mismatch).';
    } else {
        $nama_lengkap  = strip_tags(trim((string)($_POST['nama_lengkap'] ?? '')));
        $nisn          = trim((string)($_POST['nisn'] ?? ''));
        $tempat_lahir  = strip_tags(trim((string)($_POST['tempat_lahir'] ?? '')));
        $tanggal_lahir = trim((string)($_POST['tanggal_lahir'] ?? ''));
        $jenis_kelamin = trim((string)($_POST['jenis_kelamin'] ?? ''));
        $alamat        = strip_tags(trim((string)($_POST['alamat'] ?? '')));
        $asal_sekolah  = strip_tags(trim((string)($_POST['asal_sekolah'] ?? '')));
        $no_hp         = trim((string)($_POST['no_hp'] ?? ''));
        $jurusan       = trim((string)($_POST['jurusan'] ?? ''));

        $data = array_merge($data, [
            'nama_lengkap'  => $nama_lengkap,
            'nisn'          => $nisn,
            'tempat_lahir'  => $tempat_lahir,
            'tanggal_lahir' => $tanggal_lahir,
            'jenis_kelamin' => $jenis_kelamin,
            'alamat'        => $alamat,
            'asal_sekolah'  => $asal_sekolah,
            'no_hp'         => $no_hp,
            'jurusan'       => $jurusan,
        ]);

        if ($nama_lengkap === '') {
            $errors[] = 'Nama lengkap wajib diisi.';
        } elseif (!preg_match("/^[a-zA-Z\s.,']+$/u", $nama_lengkap)) {
            $errors[] = 'Nama lengkap hanya boleh berisi huruf, spasi, titik, koma, atau apostrof.';
        }

        if (!preg_match('/^[0-9]{10}$/', $nisn)) {
            $errors[] = 'NISN wajib terdiri dari tepat 10 digit angka.';
        }

        if ($tempat_lahir === '') {
            $errors[] = 'Tempat lahir wajib diisi.';
        }

        $date_obj = DateTime::createFromFormat('Y-m-d', $tanggal_lahir);
        $today = new DateTime('today');
        if ($tanggal_lahir === '' || !$date_obj || $date_obj->format('Y-m-d') !== $tanggal_lahir) {
            $errors[] = 'Tanggal lahir tidak valid.';
        } elseif ($date_obj > $today) {
            $errors[] = 'Tanggal lahir tidak boleh melebihi tanggal hari ini.';
        }

        if (!in_array($jenis_kelamin, ['Laki-laki', 'Perempuan'], true)) {
            $errors[] = 'Jenis kelamin tidak valid.';
        }

        if ($alamat === '') {
            $errors[] = 'Alamat lengkap wajib diisi.';
        }

        if ($asal_sekolah === '') {
            $errors[] = 'Asal sekolah wajib diisi.';
        }

        if (!preg_match('/^[0-9]{10,15}$/', $no_hp)) {
            $errors[] = 'Nomor HP wajib terdiri dari 10 hingga 15 digit angka.';
        }

        if (!in_array($jurusan, ['RPL', 'TKJ'], true)) {
            $errors[] = 'Pilihan jurusan tidak valid.';
        }

        if (empty($errors)) {
            try {
                $stmt_cek = $conn->prepare('SELECT id FROM pendaftaran WHERE nisn = ? AND id != ? LIMIT 1');
                $stmt_cek->bind_param('si', $nisn, $id);
                $stmt_cek->execute();
                $res_cek = $stmt_cek->get_result();
                if ($res_cek->num_rows > 0) {
                    $errors[] = 'NISN ' . $nisn . ' sudah digunakan oleh pendaftar lain.';
                }
                $stmt_cek->close();

                if (empty($errors)) {
                    $stmt_upd = $conn->prepare(
                        'UPDATE pendaftaran SET nama_lengkap = ?, nisn = ?, tempat_lahir = ?, tanggal_lahir = ?, jenis_kelamin = ?, alamat = ?, asal_sekolah = ?, no_hp = ?, jurusan = ? WHERE id = ?'
                    );
                    $stmt_upd->bind_param(
                        'sssssssssi',
                        $nama_lengkap,
                        $nisn,
                        $tempat_lahir,
                        $tanggal_lahir,
                        $jenis_kelamin,
                        $alamat,
                        $asal_sekolah,
                        $no_hp,
                        $jurusan,
                        $id
                    );
                    $stmt_upd->execute();
                    $stmt_upd->close();

                    $_SESSION['admin_flash_success'] = 'Data pendaftar berhasil diperbarui.';
                    header('Location: dashboard.php');
                    exit;
                }
            } catch (mysqli_sql_exception $e) {
                if ((int)$e->getCode() === 1062) {
                    $errors[] = 'NISN ' . $nisn . ' sudah digunakan oleh pendaftar lain.';
                } else {
                    $errors[] = 'Terjadi kesalahan sistem saat memperbarui data.';
                }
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
    <title>Edit Pendaftar - Dashboard Admin PPDB</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-glass sticky-top">
        <div class="container py-1">
            <a class="navbar-brand fw-bold font-heading" href="dashboard.php">Dashboard Admin PPDB</a>
            <div class="ms-auto">
                <a href="dashboard.php" class="btn btn-outline-secondary btn-sm rounded-3">Kembali</a>
            </div>
        </div>
    </nav>

    <main class="container my-4">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card card-elevated overflow-hidden">
                    <div class="bg-gradient-navy text-white p-4">
                        <h5 class="mb-0 fw-bold"><i class="bi bi-pencil-square me-2"></i>Edit Data Pendaftar</h5>
                    </div>
                    <div class="card-body p-4">
                        <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger rounded-3">
                                <ul class="mb-0">
                                    <?php foreach ($errors as $err): ?>
                                        <li><?= e($err) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <form action="edit.php?id=<?= (int)$id ?>" method="POST">
                            <input type="hidden" name="csrf_token" value="<?= e($csrf_token) ?>">
                            <input type="hidden" name="id" value="<?= (int)$id ?>">

                            <div class="mb-3">
                                <label for="nama_lengkap" class="form-label fw-semibold">Nama Lengkap</label>
                                <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" maxlength="100" value="<?= e($data['nama_lengkap']) ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="nisn" class="form-label fw-semibold">NISN</label>
                                <input type="text" class="form-control" id="nisn" name="nisn" maxlength="10" value="<?= e($data['nisn']) ?>" required>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="tempat_lahir" class="form-label fw-semibold">Tempat Lahir</label>
                                    <input type="text" class="form-control" id="tempat_lahir" name="tempat_lahir" maxlength="50" value="<?= e($data['tempat_lahir']) ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="tanggal_lahir" class="form-label fw-semibold">Tanggal Lahir</label>
                                    <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" value="<?= e($data['tanggal_lahir']) ?>" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold d-block">Jenis Kelamin</label>
                                <div class="radio-card-group">
                                    <div class="radio-card">
                                        <input type="radio" name="jenis_kelamin" id="jk_laki" value="Laki-laki" <?= $data['jenis_kelamin'] === 'Laki-laki' ? 'checked' : '' ?> required>
                                        <label for="jk_laki"><i class="bi bi-gender-male fs-5"></i><span>Laki-laki</span></label>
                                    </div>
                                    <div class="radio-card">
                                        <input type="radio" name="jenis_kelamin" id="jk_perempuan" value="Perempuan" <?= $data['jenis_kelamin'] === 'Perempuan' ? 'checked' : '' ?> required>
                                        <label for="jk_perempuan"><i class="bi bi-gender-female fs-5"></i><span>Perempuan</span></label>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="alamat" class="form-label fw-semibold">Alamat Lengkap</label>
                                <textarea class="form-control" id="alamat" name="alamat" rows="3" required><?= e($data['alamat']) ?></textarea>
                            </div>

                            <div class="mb-3">
                                <label for="asal_sekolah" class="form-label fw-semibold">Asal Sekolah</label>
                                <input type="text" class="form-control" id="asal_sekolah" name="asal_sekolah" maxlength="100" value="<?= e($data['asal_sekolah']) ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="no_hp" class="form-label fw-semibold">Nomor HP</label>
                                <input type="tel" class="form-control" id="no_hp" name="no_hp" maxlength="15" value="<?= e($data['no_hp']) ?>" required>
                            </div>

                            <div class="mb-4">
                                <label for="jurusan" class="form-label fw-semibold">Pilihan Jurusan</label>
                                <select class="form-select" id="jurusan" name="jurusan" required>
                                    <option value="RPL" <?= $data['jurusan'] === 'RPL' ? 'selected' : '' ?>>RPL</option>
                                    <option value="TKJ" <?= $data['jurusan'] === 'TKJ' ? 'selected' : '' ?>>TKJ</option>
                                </select>
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="dashboard.php" class="btn btn-outline-secondary rounded-3">Batal</a>
                                <button type="submit" class="btn btn-royal fw-semibold rounded-3 px-4">Simpan Perubahan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
