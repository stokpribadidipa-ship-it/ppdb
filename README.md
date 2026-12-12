# Sistem Pendaftaran Peserta Didik Baru (PPDB) Online
**SMK PGRI 2 Ponorogo**

Aplikasi web PPDB Online berbasis PHP Native dan MySQLi (Prepared Statements) dengan tampilan modern responsif menggunakan Bootstrap 5.3.

---

## Teknologi yang Digunakan
- **Backend:** PHP Native (tanpa framework)
- **Database:** MySQL / MariaDB (ekstensi `MySQLi` dengan Prepared Statements)
- **Frontend:** HTML5, CSS3 (`assets/css/style.css`), Bootstrap 5.3, Bootstrap Icons, Vanilla JavaScript (`assets/js/validasi.js`)

---

## Struktur Folder
```text
ppdb/
├── admin/
│   ├── dashboard.php    # Dashboard statistik, pencarian, filter, detail & hapus data
│   ├── edit.php         # Edit data pendaftar oleh admin
│   ├── export_pdf.php   # Laporan data pendaftar siap cetak / simpan PDF
│   ├── hapus.php        # Proses hapus data (POST + CSRF)
│   ├── login.php        # Halaman login portal admin
│   └── logout.php       # Proses logout & penghancuran session
├── assets/
│   ├── css/
│   │   └── style.css    # Design system & aturan @media print
│   ├── img/
│   │   └── logo.png     # Logo SMK PGRI 2 Ponorogo
│   └── js/
│       └── validasi.js  # 5 event JS (oninput, onkeyup, onchange, onclick, onsubmit)
├── config/
│   └── koneksi.php      # Koneksi MySQLi, auto-setup database, helper e() & CSRF
├── database/
│   └── db_ppdb.sql      # Skema database db_ppdb, tabel pendaftaran & admin
├── daftar.php           # Formulir pendaftaran + progress bar + modal konfirmasi
├── hasil.php            # Bukti pendaftaran digital (E-Pass) + cetak PDF
├── index.php            # Landing page PPDB & cek status NISN
└── proses_daftar.php    # Validasi, sanitasi server-side & INSERT prepared statement
```

---

## Cara Menjalankan di Lokal (XAMPP / Laragon)
1. Salin folder `ppdb` ke dalam direktori web server:
   - **XAMPP:** `C:\xampp\htdocs\ppdb`
   - **Laragon:** `C:\laragon\www\ppdb`
2. Nyalakan layanan **Apache** dan **MySQL**.
3. Impor file `database/db_ppdb.sql` melalui phpMyAdmin atau terminal MySQL (opsional, karena `config/koneksi.php` juga memiliki mekanisme *auto-setup* database dan tabel secara otomatis).
4. Buka browser dan akses:
   - Halaman Utama: `http://localhost/ppdb`
   - Portal Admin: `http://localhost/ppdb/admin/login.php`

---

login 
admin : admin123

## Fitur Utama
- **Landing Page:** Informasi PPDB, profil jurusan **RPL** & **TKJ**, alur pendaftaran 4 langkah, FAQ, dan fitur **Cek Status Pendaftaran** berdasarkan 10 digit NISN.
- **Formulir Pendaftaran Interaktif:** Progress bar kelengkapan form, validasi real-time dengan 5 event JavaScript (`oninput`, `onkeyup`, `onchange`, `onclick`, `onsubmit`), dan modal pratinjau data anti-XSS.
- **Keamanan:** Proteksi CSRF token (`hash_equals`), sanitasi & validasi ketat server-side, pencegahan duplikasi NISN, `password_hash` / `password_verify`, `session_regenerate_id(true)`, rate limiting login admin, serta output escaping `htmlspecialchars`.
- **Dashboard Admin:** 4 kartu statistik KPI, pencarian nama/NISN, filter jurusan, modal detail, edit data, hapus data, dan ekspor laporan ke PDF (`window.print()`).
