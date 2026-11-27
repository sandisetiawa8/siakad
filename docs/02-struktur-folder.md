# Struktur Folder Proyek

```
projek1ai/
│
├── index.php                      # Front controller (satu pintu masuk aplikasi)
├── .htaccess                      # Proteksi file sensitif & konfigurasi dasar
├── composer.json                  # Dependensi Dompdf & PhpSpreadsheet
├── README.md                      # Panduan instalasi & penggunaan
│
├── app/                           # Kode aplikasi (tidak diakses langsung)
│   ├── bootstrap.php              # Inisialisasi: autoload, session, config, error handler
│   │
│   ├── config/
│   │   ├── app.php                # Konfigurasi aplikasi (nama, timezone, session)
│   │   └── database.php           # Kredensial database
│   │
│   ├── Core/                      # Komponen inti (framework mini)
│   │   ├── Database.php           # Singleton koneksi PDO
│   │   ├── Auth.php               # Login, logout, guard session
│   │   ├── Csrf.php               # Token & validasi CSRF
│   │   ├── Flash.php              # Pesan flash, old input, error validasi
│   │   ├── Validator.php          # Validasi input server-side
│   │   ├── Router.php             # Pemetaan halaman → controller
│   │   ├── View.php               # Render view + layout
│   │   └── Paginator.php          # Metadata & tautan pagination
│   │
│   ├── helpers/
│   │   └── functions.php          # Helper global (e, route, old, format, dll.)
│   │
│   ├── Models/                    # Akses data (query PDO prepared)
│   │   ├── BaseModel.php
│   │   ├── User.php
│   │   ├── Siswa.php
│   │   ├── Guru.php
│   │   ├── Kelas.php
│   │   ├── Mapel.php
│   │   └── Nilai.php
│   │
│   ├── Controllers/               # Logika per modul
│   │   ├── AuthController.php
│   │   ├── DashboardController.php
│   │   ├── SiswaController.php
│   │   ├── GuruController.php
│   │   ├── KelasController.php
│   │   ├── MapelController.php
│   │   ├── NilaiController.php
│   │   └── LaporanController.php
│   │
│   ├── Services/
│   │   └── ReportService.php      # Generator PDF & Excel
│   │
│   └── views/                     # Tampilan (PHP + Bootstrap 5)
│       ├── layouts/
│       │   ├── app.php            # Layout utama (sidebar + topbar)
│       │   ├── auth.php           # Layout halaman login
│       │   └── pdf.php            # Layout dokumen PDF
│       ├── partials/
│       │   ├── sidebar.php
│       │   ├── navbar.php
│       │   ├── flash.php
│       │   ├── pagination.php
│       │   └── confirm-modal.php
│       ├── auth/login.php
│       ├── dashboard/index.php
│       ├── siswa/{index,create,edit,show}.php
│       ├── guru/{index,create,edit,show}.php
│       ├── kelas/{index,create,edit,show}.php
│       ├── mapel/{index,create,edit}.php
│       ├── nilai/{index,create,edit}.php
│       ├── laporan/{index,pdf}.php
│       └── errors/{404,500}.php
│
├── public/
│   └── assets/
│       ├── css/style.css          # Tema & penyesuaian responsif
│       ├── js/app.js              # Sidebar, konfirmasi hapus, auto-dismiss alert
│       └── vendor/                # Bootstrap, Icons, Chart.js (lokal/offline)
│
├── database/
│   ├── schema.sql                 # DDL database + tabel + index
│   └── seed.sql                   # Data awal (admin, guru, kelas, siswa, nilai)
│
├── storage/
│   └── logs/                      # Log error aplikasi
│
└── docs/
    ├── 01-analisis-kebutuhan.md
    └── 02-struktur-folder.md
```

## Alur Request

```
Browser → index.php?page=siswa/edit&id=5
        → app/bootstrap.php (autoload, session, config)
        → Router::dispatch()
        → Auth::requireLogin()
        → SiswaController::edit()
        → Siswa::find(5)  ── PDO prepared statement ──► MySQL
        → View::render('siswa/edit', [...]) + layout app
        → HTML (Bootstrap 5) → Browser
```

## Konvensi Penamaan

| Elemen | Konvensi | Contoh |
|---|---|---|
| Class | PascalCase | `SiswaController` |
| Method | camelCase | `store`, `paginateFiltered` |
| Tabel | snake_case plural | `mata_pelajaran`? → digunakan `mapel` |
| Kolom | snake_case | `tanggal_lahir` |
| View | snake_case | `siswa/create.php` |
| Route | `page` + segmen | `siswa/create` |
| CSRF field | `_token` | `<input name="_token">` |
