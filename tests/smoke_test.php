<?php
/**
 * Smoke test CLI — memverifikasi koneksi, model, validasi, laporan, dan CRUD.
 * Jalankan:  php tests/smoke_test.php
 */
declare(strict_types=1);

require __DIR__ . '/../app/bootstrap.php';

use App\Core\Csrf;
use App\Core\Database;
use App\Core\Validator;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\Nilai;
use App\Models\Siswa;
use App\Models\User;
use App\Services\ReportService;

$passed = 0;
$failed = 0;

function check(string $label, bool $condition): void
{
    global $passed, $failed;
    if ($condition) {
        $passed++;
        echo "  [PASS] {$label}" . PHP_EOL;
    } else {
        $failed++;
        echo "  [FAIL] {$label}" . PHP_EOL;
    }
}

echo PHP_EOL . "=== SIAKAD SMOKE TEST ===" . PHP_EOL . PHP_EOL;

try {
    $pdo = Database::connection();
    check('Koneksi database PDO', $pdo instanceof PDO);

    foreach (['users', 'guru', 'kelas', 'siswa', 'mapel', 'nilai'] as $table) {
        $count = (int) $pdo->query('SELECT COUNT(*) FROM `' . $table . '`')->fetchColumn();
        check('Tabel ' . $table . ' tersedia (' . $count . ' baris)', $count > 0);
    }

    echo PHP_EOL . "--- Autentikasi ---" . PHP_EOL;
    $userModel = new User();
    $admin = $userModel->findActiveByUsername('admin');
    check('Akun admin ditemukan', $admin !== null);
    check('Password admin terverifikasi', $admin !== null && password_verify('admin123', $admin['password']));
    check('Password salah ditolak', $admin !== null && !password_verify('password-salah', $admin['password']));
    check('Hash password bukan plaintext', $admin !== null && $admin['password'] !== 'admin123');

    echo PHP_EOL . "--- Model & Pencarian ---" . PHP_EOL;
    $siswaModel = new Siswa();
    $result = $siswaModel->paginateFiltered(['q' => 'Aditya'], 1, 10);
    check('Pencarian siswa berhasil', count($result['data']) >= 1);
    check('Metadata pagination valid', $result['meta']['total'] >= 1 && $result['meta']['current_page'] === 1);

    $firstSiswa = $siswaModel->findDetail((int) $result['data'][0]['id']);
    check('Detail siswa + relasi kelas', $firstSiswa !== null && $firstSiswa['nama_kelas'] !== null);

    $guruModel = new Guru();
    check('Daftar guru terisi', count($guruModel->all()) >= 1);
    check('Detail guru + relasi mapel', isset($guruModel->findDetail(1)['mapel']));

    $kelasModel = new Kelas();
    check('Opsi kelas tersedia', count($kelasModel->options()) >= 1);
    check('Tahun ajaran terdeteksi', in_array('2025/2026', $kelasModel->tahunAjaranList(), true));

    $mapelModel = new Mapel();
    check('Opsi mapel tersedia', count($mapelModel->options()) >= 1);
    check('Rata-rata per mapel terhitung', count($mapelModel->averagePerMapel()) >= 1);

    $nilaiModel = new Nilai();
    $nilaiResult = $nilaiModel->paginateFiltered(['kelas_id' => 1, 'semester' => 'Ganjil'], 1, 10);
    check('Filter nilai per kelas + semester', count($nilaiResult['data']) > 0);
    check('Rata-rata nilai keseluruhan > 0', $nilaiModel->average() > 0);
    check('Nilai per siswa terambil', count($nilaiModel->bySiswa(1)) > 0);

    echo PHP_EOL . "--- Validasi ---" . PHP_EOL;
    $validator = new Validator([
        'nama'  => '',
        'email' => 'bukan-email',
        'nilai' => '120',
        'nis'   => '2025001',
    ]);
    $errors = $validator->validate([
        'nama'  => 'required',
        'email' => 'email',
        'nilai' => 'numeric|between:0,100',
        'nis'   => 'required|unique:siswa,nis',
    ]);
    check('Validasi required', isset($errors['nama']));
    check('Validasi email', isset($errors['email']));
    check('Validasi rentang nilai', isset($errors['nilai']));
    check('Validasi keunikan NIS', isset($errors['nis']));

    echo PHP_EOL . "--- Laporan ---" . PHP_EOL;
    $reportSiswa = ReportService::build('siswa', ['kelas_id' => 1]);
    check('Laporan siswa memiliki data', count($reportSiswa['rows']) > 0);
    check('Header laporan siswa lengkap', in_array('NIS', $reportSiswa['headings'], true));

    $reportNilai = ReportService::build('nilai', [
        'kelas_id' => 1, 'semester' => 'Ganjil', 'tahun_ajaran' => '2025/2026',
    ]);
    check('Laporan nilai memiliki data', count($reportNilai['rows']) > 0);
    check('Kolom predikat tersedia', in_array('Predikat', $reportNilai['headings'], true));
    check('Nilai predikat benar (90 → A)', predikat(90) === 'A' && predikat(85) === 'B' && predikat(60) === 'D');

    check('Library PhpSpreadsheet tersedia', class_exists('PhpOffice\\PhpSpreadsheet\\Spreadsheet'));
    check('Library Dompdf tersedia', class_exists('Dompdf\\Dompdf'));

    echo PHP_EOL . "--- CSRF ---" . PHP_EOL;
    $token = Csrf::token();
    check('Token CSRF dibuat', strlen($token) === 64);
    check('Token CSRF valid', Csrf::verify($token));
    check('Token CSRF palsu ditolak', !Csrf::verify('token-palsu'));

    echo PHP_EOL . "--- CRUD (dalam transaksi, di-rollback) ---" . PHP_EOL;
    $pdo->beginTransaction();
    $newId = 0;
    try {
        $newId = $siswaModel->create([
            'nis'           => 'TEST-9999',
            'nisn'          => null,
            'nama'          => 'Siswa Pengujian',
            'jenis_kelamin' => 'L',
            'tempat_lahir'  => 'Nusantara',
            'tanggal_lahir' => '2009-01-01',
            'alamat'        => 'Jl. Pengujian No. 1',
            'no_hp'         => '080000000000',
            'email'         => 'test@example.test',
            'kelas_id'      => 1,
            'tahun_masuk'   => 2025,
            'status'        => 'aktif',
        ]);
        check('Create siswa', $newId > 0);

        $created = $siswaModel->find($newId);
        check('Read siswa', $created !== null && $created['nama'] === 'Siswa Pengujian');

        check('Update siswa', $siswaModel->update($newId, ['nama' => 'Siswa Diperbarui']));
        $updated = $siswaModel->find($newId);
        check('Perubahan tersimpan', $updated !== null && $updated['nama'] === 'Siswa Diperbarui');

        check('Delete siswa', $siswaModel->delete($newId));
        check('Data terhapus', $siswaModel->find($newId) === null);
    } finally {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
    }
    check('Rollback mengembalikan data', $newId > 0 && $siswaModel->find($newId) === null);
} catch (Throwable $e) {
    $failed++;
    echo PHP_EOL . '  [ERROR] ' . $e->getMessage() . PHP_EOL;
    echo '  ' . $e->getFile() . ':' . $e->getLine() . PHP_EOL;
}

echo PHP_EOL . str_repeat('=', 40) . PHP_EOL;
echo "Hasil: {$passed} PASS, {$failed} FAIL" . PHP_EOL;
echo str_repeat('=', 40) . PHP_EOL . PHP_EOL;

exit($failed > 0 ? 1 : 0);
