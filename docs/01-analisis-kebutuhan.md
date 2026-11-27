# Analisis Kebutuhan — Aplikasi Administrasi Sekolah (SIAKAD)

## 1. Ringkasan Proyek

Aplikasi administrasi sekolah berbasis web untuk mengelola data akademik inti:
siswa, guru, kelas, mata pelajaran, dan nilai, serta menyediakan laporan dalam
format PDF dan Excel.

| Aspek | Keterangan |
|---|---|
| Nama aplikasi | SIAKAD — Sistem Informasi Administrasi Sekolah |
| Jenis | Aplikasi web monolitik (PHP Native) |
| Pengguna | Administrator sekolah |
| Bahasa | Indonesia |
| Basis data | MySQL / MariaDB |
| Front-end | Bootstrap 5, Bootstrap Icons, Chart.js |
| Server | Apache (XAMPP) / PHP 7.4+ |

## 2. Aktor dan Hak Akses

| Aktor | Hak Akses |
|---|---|
| Administrator | Login, dashboard, CRUD siswa/guru/kelas/mapel/nilai, ekspor laporan PDF & Excel |
| Tamu (belum login) | Hanya halaman login; seluruh halaman lain dialihkan ke login |

Tahap ini hanya memiliki satu peran (administrator). Struktur `users.role`
sudah disiapkan agar peran lain (guru, operator) dapat ditambahkan tanpa
mengubah skema.

## 3. Kebutuhan Fungsional

### F-01 Autentikasi
- Login dengan username dan password.
- Password disimpan sebagai hash (`password_hash` / bcrypt).
- Verifikasi dengan `password_verify`.
- Session authentication + regenerasi session ID setelah login.
- Logout menghapus session dan cookie session.
- Pembatasan percobaan login (maks. 5 kali gagal dalam 5 menit).
- Proteksi CSRF pada seluruh form POST.

### F-02 Dashboard
- Ringkasan jumlah siswa, guru, kelas, dan mata pelajaran.
- Grafik jumlah siswa per kelas.
- Grafik rata-rata nilai per mata pelajaran.
- Daftar siswa terbaru.
- Daftar nilai terbaru.

### F-03 Data Siswa
- CRUD siswa: NIS, NISN, nama, jenis kelamin, tempat/tanggal lahir, alamat,
  no. HP, email, kelas, tahun masuk, status.
- Pencarian berdasarkan nama/NIS/NISN.
- Filter berdasarkan kelas dan status.
- Pagination.
- Halaman detail siswa beserta rekap nilainya.
- Validasi keunikan NIS dan NISN.

### F-04 Data Guru
- CRUD guru: NIP, nama, jenis kelamin, tanggal lahir, no. HP, email, alamat,
  status.
- Pencarian dan filter status.
- Pagination.
- Detail guru beserta mata pelajaran yang diampu.

### F-05 Data Kelas
- CRUD kelas: nama kelas, tingkat, jurusan, wali kelas, tahun ajaran.
- Wali kelas dipilih dari data guru.
- Menampilkan jumlah siswa per kelas.
- Pencegahan duplikasi nama kelas pada tahun ajaran yang sama.

### F-06 Data Mata Pelajaran
- CRUD mapel: kode, nama, kelompok, KKM, guru pengampu.
- Pencarian.
- Pencegahan duplikasi kode mapel.

### F-07 Data Nilai
- CRUD nilai: siswa, mapel, jenis nilai (Tugas/UTS/UAS/Praktik), nilai 0–100,
  semester, tahun ajaran, keterangan.
- Filter berdasarkan kelas, mapel, semester, tahun ajaran, dan pencarian siswa.
- Satu siswa hanya boleh memiliki satu nilai untuk kombinasi
  mapel + jenis nilai + semester + tahun ajaran.
- Predikat otomatis: A (≥ 90), B (≥ 80), C (≥ 70), D (< 70).

### F-08 Laporan PDF & Excel
- Jenis laporan: Siswa, Guru, Kelas, Mata Pelajaran, Nilai.
- Filter laporan (kelas, semester, tahun ajaran) sesuai jenis laporan.
- Ekspor PDF (Dompdf) dan Excel `.xlsx` (PhpSpreadsheet).
- Fallback: PDF cetak browser dan CSV apabila library opsional tidak tersedia.
- Header laporan berisi nama sekolah, judul, dan periode cetak.

## 4. Kebutuhan Non-Fungsional

| Kode | Kebutuhan |
|---|---|
| NF-01 | Keamanan: PDO prepared statements, escaping output (`htmlspecialchars`), CSRF token, password hashing, session hardening, validasi input server-side. |
| NF-02 | Responsif: layout Bootstrap 5 dengan sidebar off-canvas pada perangkat mobile. |
| NF-03 | Modular: pemisahan config, core, models, controllers, views, services, helpers. |
| NF-04 | Maintainability: PSR-4 autoload, penamaan konsisten, kode PHP 7.4+ kompatibel. |
| NF-05 | Performa: pagination, index database pada kolom pencarian dan foreign key. |
| NF-06 | Usability: pesan flash, konfirmasi hapus, validasi inline, empty state. |
| NF-07 | Portabilitas: konfigurasi via `app/config`, dapat dijalankan di XAMPP. |
| NF-08 | Audit ringan: kolom `created_at` dan `updated_at` pada seluruh tabel utama. |

## 5. Rancangan Basis Data (ERD Ringkas)

```
users (id, nama, username, password, role, is_active, last_login)

guru (id, nip, nama, jenis_kelamin, tanggal_lahir, no_hp, email, alamat, status)
  │ 1
  │
  ├──< kelas (wali_kelas_id)          mapel (guru_id) >──┐
  │                                                     │
  └──< mapel ...                                        │
                                                        │
kelas (id, nama_kelas, tingkat, jurusan, wali_kelas_id, tahun_ajaran)
  │ 1
  │
  └──< siswa (kelas_id)
          │ 1
          │
          └──< nilai (siswa_id, mapel_id, jenis_nilai, nilai,
                      semester, tahun_ajaran)
```

Kardinalitas:
- Satu guru dapat menjadi wali kelas pada banyak kelas (historis).
- Satu kelas memiliki banyak siswa; satu siswa berada pada satu kelas.
- Satu guru mengampu banyak mata pelajaran; satu mapel memiliki satu guru pengampu.
- Nilai adalah relasi siswa–mapel dengan atribut jenis nilai, semester, dan tahun ajaran.

## 6. Struktur Modul Aplikasi

| Modul | Controller | Model | View |
|---|---|---|---|
| Login | `AuthController` | `User` | `auth/` |
| Dashboard | `DashboardController` | beberapa model | `dashboard/` |
| Siswa | `SiswaController` | `Siswa` | `siswa/` |
| Guru | `GuruController` | `Guru` | `guru/` |
| Kelas | `KelasController` | `Kelas` | `kelas/` |
| Mapel | `MapelController` | `Mapel` | `mapel/` |
| Nilai | `NilaiController` | `Nilai` | `nilai/` |
| Laporan | `LaporanController` | — | `laporan/` |

## 7. Rencana Pengujian

1. **Lint** seluruh file PHP (`php -l`).
2. **Koneksi database** dan pengecekan skema.
3. **Autentikasi**: kredensial salah, kredensial benar, akses halaman tanpa login, logout.
4. **CRUD**: create/read/update/delete tiap modul + validasi (field wajib, duplikasi, nilai di luar 0–100).
5. **CSRF**: POST tanpa token ditolak.
6. **Laporan**: unduh PDF dan XLSX, cek signature file.
7. **Responsif**: sidebar off-canvas pada viewport kecil.
8. **SQL injection**: pencarian dengan karakter kutip tetap aman (prepared statement).
