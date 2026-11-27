# =============================================================================
# SIAKAD - HTTP integration test
# Menjalankan server lebih dulu:  php -S 127.0.0.1:8899 -t .
# Lalu:  powershell -ExecutionPolicy Bypass -File tests/http_test.ps1
# =============================================================================
$ErrorActionPreference = 'Stop'

$base   = 'http://127.0.0.1:8899/index.php'
$mysql  = 'C:\xampp\mysql\bin\mysql.exe'
$tmp    = Join-Path $env:TEMP ('siakad_http_' + [guid]::NewGuid().ToString('N'))
$jar    = Join-Path $tmp 'cookies.txt'
$jar2   = Join-Path $tmp 'cookies2.txt'
$pass   = 0
$fail   = 0

New-Item -ItemType Directory -Path $tmp -Force | Out-Null

function Check([string]$label, $condition) {
    $condition = [bool]$condition
    if ($condition) {
        $script:pass++
        Write-Host "  [PASS] $label"
    } else {
        $script:fail++
        Write-Host "  [FAIL] $label" -ForegroundColor Red
    }
}

function Read-Text([string]$path) {
    return [System.IO.File]::ReadAllText($path)
}

function Get-Token([string]$path) {
    $html = Read-Text $path
    $match = [regex]::Match($html, 'name="_token" value="([^"]+)"')
    if ($match.Success) { return $match.Groups[1].Value }
    return ''
}

function Db-Scalar([string]$sql) {
    $value = & $mysql -u root -N -e $sql 2>$null
    return (($value | Out-String).Trim())
}

Write-Host "`n=== SIAKAD HTTP TEST ===`n"

# --- 1. Akses tanpa login ------------------------------------------------
$code = & curl.exe -s -L -c $jar -o "$tmp\guest.html" -w "%{http_code}" "$base`?page=siswa"
$guest = Read-Text "$tmp\guest.html"
Check 'Tamu diarahkan ke halaman login' ($code -eq '200' -and $guest -match 'Selamat datang')

# --- 2. Halaman login & CSRF ---------------------------------------------
$code = & curl.exe -s -c $jar -o "$tmp\login.html" -w "%{http_code}" "$base`?page=login"
$token = Get-Token "$tmp\login.html"
Check 'Halaman login tampil' ($code -eq '200' -and (Read-Text "$tmp\login.html") -match 'Username')
Check 'Token CSRF tersedia di form login' ($token.Length -eq 64)

# --- 3. Login gagal ------------------------------------------------------
$code = & curl.exe -s -c $jar2 -o "$tmp\login2.html" -w "%{http_code}" "$base`?page=login"
$token2 = Get-Token "$tmp\login2.html"
$code = & curl.exe -s -b $jar2 -c $jar2 -L -o "$tmp\fail.html" -w "%{http_code}" `
    --data-urlencode "_token=$token2" `
    --data-urlencode "username=admin" `
    --data-urlencode "password=password-salah" `
    "$base`?page=login"
Check 'Login dengan password salah ditolak' ($code -eq '200' -and (Read-Text "$tmp\fail.html") -match 'Username atau password salah')

# --- 4. Login berhasil ---------------------------------------------------
$code = & curl.exe -s -b $jar -c $jar -L -o "$tmp\dash.html" -w "%{http_code}" `
    --data-urlencode "_token=$token" `
    --data-urlencode "username=admin" `
    --data-urlencode "password=admin123" `
    "$base`?page=login"
$dash = Read-Text "$tmp\dash.html"
Check 'Login admin berhasil' ($code -eq '200' -and $dash -match 'Total Siswa' -and $dash -match 'Dashboard')

# --- 5. Semua halaman utama ---------------------------------------------
$pages = @(
    @{ p = 'dashboard';       m = 'Total Siswa' },
    @{ p = 'siswa';           m = 'Daftar Siswa' },
    @{ p = 'siswa/create';    m = 'Tambah Siswa' },
    @{ p = 'siswa/edit&id=1'; m = 'Edit Siswa' },
    @{ p = 'siswa/show&id=1'; m = 'Riwayat Nilai' },
    @{ p = 'guru';            m = 'Daftar Guru' },
    @{ p = 'guru/create';     m = 'Tambah Guru' },
    @{ p = 'guru/show&id=1';  m = 'Informasi Pribadi' },
    @{ p = 'kelas';           m = 'Daftar Kelas' },
    @{ p = 'kelas/create';    m = 'Tambah Kelas' },
    @{ p = 'kelas/show&id=1'; m = 'Siswa di Kelas Ini' },
    @{ p = 'mapel';           m = 'Daftar Mata Pelajaran' },
    @{ p = 'mapel/create';    m = 'Tambah Mata Pelajaran' },
    @{ p = 'nilai';           m = 'Daftar Nilai' },
    @{ p = 'nilai/create';    m = 'Tambah Nilai' },
    @{ p = 'nilai/edit&id=1'; m = 'Perbarui Nilai' },
    @{ p = 'laporan';         m = 'Pengaturan Laporan' }
)
foreach ($item in $pages) {
    $code = & curl.exe -s -b $jar -c $jar -o "$tmp\page.html" -w "%{http_code}" "$base`?page=$($item.p)"
    $text = Read-Text "$tmp\page.html"
    Check "Halaman $($item.p) -> $code" ($code -eq '200' -and $text -match $item.m)
}

# --- 6. Pencarian & filter ----------------------------------------------
$code = & curl.exe -s -b $jar -o "$tmp\search.html" -w "%{http_code}" "$base`?page=siswa&q=Aditya&kelas_id=1"
Check 'Pencarian + filter siswa' ($code -eq '200' -and (Read-Text "$tmp\search.html") -match 'Aditya Pratama')

$code = & curl.exe -s -b $jar -o "$tmp\filter.html" -w "%{http_code}" "$base`?page=nilai&semester=Ganjil&kelas_id=1"
Check 'Filter nilai berfungsi' ($code -eq '200' -and (Read-Text "$tmp\filter.html") -match 'Ganjil')

# --- 7. CRUD siswa -------------------------------------------------------
$code = & curl.exe -s -b $jar -c $jar -o "$tmp\createform.html" -w "%{http_code}" "$base`?page=siswa/create"
$token = Get-Token "$tmp\createform.html"
Check 'Form tambah siswa tampil' ($code -eq '200' -and $token.Length -eq 64)

$code = & curl.exe -s -b $jar -c $jar -o "$tmp\created.html" -w "%{http_code}" `
    --data-urlencode "_token=$token" `
    --data-urlencode "nis=HTTP-9001" `
    --data-urlencode "nisn=HTTPNISN-9001" `
    --data-urlencode "nama=Siswa Uji HTTP" `
    --data-urlencode "jenis_kelamin=L" `
    --data-urlencode "tempat_lahir=Nusantara" `
    --data-urlencode "tanggal_lahir=2009-05-05" `
    --data-urlencode "alamat=Jl. Uji HTTP No. 1" `
    --data-urlencode "no_hp=081299990001" `
    --data-urlencode "email=http.test@example.test" `
    --data-urlencode "kelas_id=1" `
    --data-urlencode "tahun_masuk=2025" `
    --data-urlencode "status=aktif" `
    "$base`?page=siswa/store"
Check 'Create siswa -> redirect' ($code -eq '302')
Check 'Siswa tersimpan di database' ((Db-Scalar "SELECT COUNT(*) FROM db_sekolah.siswa WHERE nis='HTTP-9001'") -eq '1')
$id = Db-Scalar "SELECT id FROM db_sekolah.siswa WHERE nis='HTTP-9001'"

# Update
$code = & curl.exe -s -b $jar -c $jar -o "$tmp\editform.html" -w "%{http_code}" "$base`?page=siswa/edit&id=$id"
$token = Get-Token "$tmp\editform.html"
$code = & curl.exe -s -b $jar -c $jar -o "$tmp\updated.html" -w "%{http_code}" `
    --data-urlencode "_token=$token" `
    --data-urlencode "nis=HTTP-9001" `
    --data-urlencode "nisn=HTTPNISN-9001" `
    --data-urlencode "nama=Siswa Uji HTTP Diperbarui" `
    --data-urlencode "jenis_kelamin=L" `
    --data-urlencode "kelas_id=2" `
    --data-urlencode "tahun_masuk=2025" `
    --data-urlencode "status=aktif" `
    "$base`?page=siswa/update&id=$id"
Check 'Update siswa -> redirect' ($code -eq '302')
Check 'Perubahan siswa tersimpan' ((Db-Scalar "SELECT nama FROM db_sekolah.siswa WHERE id=$id") -eq 'Siswa Uji HTTP Diperbarui')

# CSRF rejection (tanpa token)
$code = & curl.exe -s -b $jar -c $jar -o "$tmp\csrf.html" -w "%{http_code}" -d "id=$id" "$base`?page=siswa/delete&id=$id"
Check 'POST tanpa token CSRF ditolak' ($code -eq '302')
Check 'Data tetap ada setelah CSRF ditolak' ((Db-Scalar "SELECT COUNT(*) FROM db_sekolah.siswa WHERE id=$id") -eq '1')

# Delete dengan token
$code = & curl.exe -s -b $jar -c $jar -o "$tmp\deleted.html" -w "%{http_code}" `
    --data-urlencode "_token=$token" `
    "$base`?page=siswa/delete&id=$id"
Check 'Delete siswa -> redirect' ($code -eq '302')
Check 'Siswa terhapus dari database' ((Db-Scalar "SELECT COUNT(*) FROM db_sekolah.siswa WHERE id=$id") -eq '0')

# --- 8. Validasi server-side --------------------------------------------
$code = & curl.exe -s -b $jar -c $jar -o "$tmp\invalidform.html" -w "%{http_code}" "$base`?page=siswa/create"
$token = Get-Token "$tmp\invalidform.html"
$code = & curl.exe -s -b $jar -c $jar -L -o "$tmp\invalid.html" -w "%{http_code}" `
    --data-urlencode "_token=$token" `
    --data-urlencode "nis=" `
    --data-urlencode "nama=" `
    --data-urlencode "jenis_kelamin=L" `
    --data-urlencode "status=aktif" `
    "$base`?page=siswa/store"
Check 'Validasi required menolak input kosong' ($code -eq '200' -and (Read-Text "$tmp\invalid.html") -match 'wajib diisi')

# --- 9. Laporan PDF & Excel ---------------------------------------------
$code = & curl.exe -s -b $jar -c $jar -o "$tmp\laporan.html" -w "%{http_code}" "$base`?page=laporan"
$token = Get-Token "$tmp\laporan.html"

$code = & curl.exe -s -b $jar -c $jar -o "$tmp\laporan.xlsx" -w "%{http_code}" `
    --data-urlencode "_token=$token" `
    --data-urlencode "jenis=nilai" `
    --data-urlencode "format=excel" `
    --data-urlencode "kelas_id=1" `
    --data-urlencode "semester=Ganjil" `
    --data-urlencode "tahun_ajaran=2025/2026" `
    "$base`?page=laporan/export"
$size = (Get-Item "$tmp\laporan.xlsx").Length
$sig = [System.Text.Encoding]::ASCII.GetString([System.IO.File]::ReadAllBytes("$tmp\laporan.xlsx")[0..1])
Check "Unduh Excel .xlsx (signature PK, $size bytes)" ($code -eq '200' -and $sig -eq 'PK' -and $size -gt 5000)

$code = & curl.exe -s -b $jar -c $jar -o "$tmp\laporan.pdf" -w "%{http_code}" `
    --data-urlencode "_token=$token" `
    --data-urlencode "jenis=nilai" `
    --data-urlencode "format=pdf" `
    --data-urlencode "kelas_id=1" `
    --data-urlencode "semester=Ganjil" `
    --data-urlencode "tahun_ajaran=2025/2026" `
    "$base`?page=laporan/export"
$size = (Get-Item "$tmp\laporan.pdf").Length
$sig = [System.Text.Encoding]::ASCII.GetString([System.IO.File]::ReadAllBytes("$tmp\laporan.pdf")[0..3])
Check "Unduh PDF (signature %PDF, $size bytes)" ($code -eq '200' -and $sig -eq '%PDF' -and $size -gt 5000)

# Preview
$code = & curl.exe -s -b $jar -c $jar -o "$tmp\preview.html" -w "%{http_code}" `
    --data-urlencode "_token=$token" `
    --data-urlencode "jenis=siswa" `
    --data-urlencode "kelas_id=1" `
    "$base`?page=laporan/preview"
Check 'Pratinjau laporan (POST) tampil' ($code -eq '200' -and (Read-Text "$tmp\preview.html") -match 'Pratinjau Laporan Data Siswa')

# --- 10. Logout ----------------------------------------------------------
$code = & curl.exe -s -b $jar -c $jar -o "$tmp\logout.html" -w "%{http_code}" `
    --data-urlencode "_token=$token" `
    "$base`?page=logout"
Check 'Logout -> redirect' ($code -eq '302')
$code = & curl.exe -s -b $jar -c $jar -L -o "$tmp\afterlogout.html" -w "%{http_code}" "$base`?page=dashboard"
Check 'Setelah logout tidak bisa akses dashboard' ($code -eq '200' -and (Read-Text "$tmp\afterlogout.html") -match 'Selamat datang')

Write-Host "`n========================================"
Write-Host "Hasil HTTP: $pass PASS, $fail FAIL"
Write-Host "========================================`n"

Remove-Item -Path $tmp -Recurse -Force -ErrorAction SilentlyContinue

if ($fail -gt 0) { exit 1 }
exit 0
