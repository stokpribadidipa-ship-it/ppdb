<?php
declare(strict_types=1);

require_once __DIR__ . '/config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: daftar.php');
    exit;
}

if (!verify_csrf($_POST['csrf_token'] ?? null)) {
    $_SESSION['ppdb_errors'] = ['Sesi formulir tidak valid (CSRF token mismatch). Silakan muat ulang halaman dan coba lagi.'];
    header('Location: daftar.php');
    exit;
}

// Sanitasi input
$nama_lengkap  = strip_tags(trim((string)($_POST['nama_lengkap'] ?? '')));
$nisn          = trim((string)($_POST['nisn'] ?? ''));
$tempat_lahir  = strip_tags(trim((string)($_POST['tempat_lahir'] ?? '')));
$tanggal_lahir = trim((string)($_POST['tanggal_lahir'] ?? ''));
$jenis_kelamin = trim((string)($_POST['jenis_kelamin'] ?? ''));
$alamat        = strip_tags(trim((string)($_POST['alamat'] ?? '')));
$asal_sekolah  = strip_tags(trim((string)($_POST['asal_sekolah'] ?? '')));
$no_hp         = trim((string)($_POST['no_hp'] ?? ''));
$jurusan       = trim((string)($_POST['jurusan'] ?? ''));

$old_input = [
    'nama_lengkap'  => $nama_lengkap,
    'nisn'          => $nisn,
    'tempat_lahir'  => $tempat_lahir,
    'tanggal_lahir' => $tanggal_lahir,
    'jenis_kelamin' => $jenis_kelamin,
    'alamat'        => $alamat,
    'asal_sekolah'  => $asal_sekolah,
    'no_hp'         => $no_hp,
    'jurusan'       => $jurusan,
];

$errors = [];

// Validasi ketat server-side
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

if (!empty($errors)) {
    $_SESSION['ppdb_errors'] = $errors;
    $_SESSION['ppdb_old'] = $old_input;
    header('Location: daftar.php');
    exit;
}

try {
    // Cek duplikasi NISN sebelum INSERT
    $stmt_cek = $conn->prepare('SELECT id FROM pendaftaran WHERE nisn = ? LIMIT 1');
    $stmt_cek->bind_param('s', $nisn);
    $stmt_cek->execute();
    $result_cek = $stmt_cek->get_result();

    if ($result_cek->num_rows > 0) {
        $stmt_cek->close();
        $_SESSION['ppdb_errors'] = ['NISN ' . $nisn . ' sudah terdaftar sebelumnya. Silakan periksa kembali NISN Anda.'];
        $_SESSION['ppdb_old'] = $old_input;
        header('Location: daftar.php');
        exit;
    }
    $stmt_cek->close();

    // INSERT dengan prepared statement
    $stmt_insert = $conn->prepare(
        'INSERT INTO pendaftaran (nama_lengkap, nisn, tempat_lahir, tanggal_lahir, jenis_kelamin, alamat, asal_sekolah, no_hp, jurusan) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
    );
    $stmt_insert->bind_param(
        'sssssssss',
        $nama_lengkap,
        $nisn,
        $tempat_lahir,
        $tanggal_lahir,
        $jenis_kelamin,
        $alamat,
        $asal_sekolah,
        $no_hp,
        $jurusan
    );
    $stmt_insert->execute();
    $inserted_id = (int)$conn->insert_id;
    $stmt_insert->close();

    // Regenerate CSRF token setelah sukses
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

    $_SESSION['ppdb_berhasil'] = [
        'id'            => $inserted_id,
        'nama_lengkap'  => $nama_lengkap,
        'nisn'          => $nisn,
        'tempat_lahir'  => $tempat_lahir,
        'tanggal_lahir' => $tanggal_lahir,
        'jenis_kelamin' => $jenis_kelamin,
        'alamat'        => $alamat,
        'asal_sekolah'  => $asal_sekolah,
        'no_hp'         => $no_hp,
        'jurusan'       => $jurusan,
    ];

    header('Location: hasil.php');
    exit;
} catch (mysqli_sql_exception $e) {
    if ((int)$e->getCode() === 1062) {
        $_SESSION['ppdb_errors'] = ['NISN ' . $nisn . ' sudah terdaftar sebelumnya.'];
        $_SESSION['ppdb_old'] = $old_input;
        header('Location: daftar.php');
        exit;
    }

    $_SESSION['ppdb_errors'] = ['Terjadi kesalahan sistem saat menyimpan data. Silakan coba lagi.'];
    $_SESSION['ppdb_old'] = $old_input;
    header('Location: daftar.php');
    exit;
}
