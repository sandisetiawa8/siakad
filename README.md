# SIAKAD — Aplikasi Administrasi Sekolah

Aplikasi administrasi sekolah berbasis **PHP Native**, **MySQL**, **Bootstrap 5**,
HTML, CSS, dan JavaScript. Dibangun modular dengan PDO, prepared statements,
password hashing, session authentication, dan proteksi CSRF.

## Fitur

- Login administrator (session + bcrypt + pembatasan percobaan login)
- Dashboard statistik dan grafik (Chart.js)
- CRUD Data Siswa, Guru, Kelas, Mata Pelajaran, dan Nilai
- Pencarian, filter, dan pagination pada setiap modul
- Validasi server-side dengan pesan Bahasa Indonesia
- Laporan **PDF** (Dompdf) dan **Excel `.xlsx`** (PhpSpreadsheet)
- Desain responsif (sidebar off-canvas di perangkat mobile)

## Kebutuhan

| Komponen | Versi |
|---|---|
| PHP | 7.4 atau lebih baru |
| MySQL / MariaDB | 5.7+ / 10.3+ |
| Apache | XAMPP (mod_rewrite tidak wajib) |
| Composer | 2.x (untuk Dompdf & PhpSpreadsheet) |
| Ekstensi PHP | `pdo_mysql`, `mbstring`, `zip`, `gd`, `xml` |

## Instalasi

### 1. Letakkan proyek di web server

Salin folder proyek ke `C:\xampp\htdocs\projek1ai` (atau nama lain).

### 2. Buat database

```bash
mysql -u root < database/schema.sql
mysql -u root < database/seed.sql
```

Atau impor `database/schema.sql` lalu `database/seed.sql` melalui phpMyAdmin.

Database default: **`db_sekolah`**.

### 3. Konfigurasi koneksi

Sesuaikan `app/config/database.php` bila perlu:

```php
'host'     => '127.0.0.1',
'database' => 'db_sekolah',
'username' => 'root',
'password' => '',
```

Nilai juga dapat ditimpa melalui environment variable:
`DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`.

### 4. Pasang dependensi

```bash
composer install
```

Jika Composer tidak tersedia, aplikasi tetap berjalan dengan fallback:
- PDF → tampilan cetak browser (dialog print otomatis)
- Excel → CSV UTF-8 (dapat dibuka di Excel)

### 5. Jalankan

Buka `http://localhost/projek1ai/` di browser.

**Login default:**

| Username | Password |
|---|---|
| `admin` | `admin123` |

> Segera ganti password default setelah instalasi. Untuk produksi, set
> `'debug' => false` pada `app/config/app.php`.

## Struktur Proyek

```
index.php          Front controller & routing
app/
  bootstrap.php    Inisialisasi aplikasi
  config/          Konfigurasi aplikasi & database
  Core/            Database, Auth, Csrf, Flash, Validator, Router, View, Paginator
  Models/          Query PDO per entitas
  Controllers/     Logika modul
  Services/        ReportService (PDF/Excel)
  helpers/         Helper global
  views/           Layout, partial, dan halaman
database/          schema.sql & seed.sql
public/assets/     Bootstrap, Icons, Chart.js, CSS, JS
storage/logs/      Log aplikasi
tests/             Smoke test CLI
docs/              Analisis kebutuhan & struktur folder
```

Penjelasan lengkap: [`docs/01-analisis-kebutuhan.md`](docs/01-analisis-kebutuhan.md)
dan [`docs/02-struktur-folder.md`](docs/02-struktur-folder.md).

## Keamanan

- Seluruh query memakai **PDO prepared statements** (emulasi dimatikan).
- Password disimpan dengan `password_hash()` (bcrypt) dan diverifikasi dengan
  `password_verify()`.
- Session ID diregenerasi setelah login; cookie `HttpOnly` + `SameSite=Lax`.
- Token **CSRF** wajib pada semua request POST.
- Output di-escape dengan `htmlspecialchars()` melalui helper `e()`.
- Folder `app/`, `database/`, `storage/`, `vendor/`, dan `docs/` diblokir dari
  akses langsung melalui `.htaccess`.

## Pengujian

```bash
php tests/smoke_test.php
```

Smoke test memeriksa koneksi, data awal, autentikasi, model, validasi, CSRF,
laporan, serta CRUD di dalam transaksi yang di-rollback.

## Laporan

| Jenis | Filter |
|---|---|
| Siswa | pencarian, kelas, status |
| Guru | pencarian, status |
| Kelas | tahun ajaran |
| Mata Pelajaran | pencarian, kelompok |
| Nilai | pencarian, kelas, mapel, jenis, semester, tahun ajaran |

Tombol **Pratinjau** menampilkan 100 baris pertama; tombol **PDF** dan **Excel**
mengunduh seluruh data sesuai filter.

## Lisensi

MIT — bebas digunakan dan dikembangkan untuk kebutuhan sekolah.
