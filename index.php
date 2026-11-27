<?php
/**
 * SIAKAD — Front Controller
 * Semua request aplikasi masuk melalui file ini.
 */
declare(strict_types=1);

require __DIR__ . '/app/bootstrap.php';

use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\GuruController;
use App\Controllers\KelasController;
use App\Controllers\LaporanController;
use App\Controllers\MapelController;
use App\Controllers\NilaiController;
use App\Controllers\SiswaController;
use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Flash;
use App\Core\Router;

$router = new Router();

/* -------------------------------------------------------------------------
 * Autentikasi
 * ---------------------------------------------------------------------- */
$router->get('login', [AuthController::class, 'showLogin']);
$router->post('login', [AuthController::class, 'login']);
$router->post('logout', [AuthController::class, 'logout']);

/* -------------------------------------------------------------------------
 * Dashboard
 * ---------------------------------------------------------------------- */
$router->get('dashboard', [DashboardController::class, 'index']);

/* -------------------------------------------------------------------------
 * Data Siswa
 * ---------------------------------------------------------------------- */
$router->get('siswa', [SiswaController::class, 'index']);
$router->get('siswa/create', [SiswaController::class, 'create']);
$router->post('siswa/store', [SiswaController::class, 'store']);
$router->get('siswa/edit', [SiswaController::class, 'edit']);
$router->post('siswa/update', [SiswaController::class, 'update']);
$router->post('siswa/delete', [SiswaController::class, 'delete']);
$router->get('siswa/show', [SiswaController::class, 'show']);

/* -------------------------------------------------------------------------
 * Data Guru
 * ---------------------------------------------------------------------- */
$router->get('guru', [GuruController::class, 'index']);
$router->get('guru/create', [GuruController::class, 'create']);
$router->post('guru/store', [GuruController::class, 'store']);
$router->get('guru/edit', [GuruController::class, 'edit']);
$router->post('guru/update', [GuruController::class, 'update']);
$router->post('guru/delete', [GuruController::class, 'delete']);
$router->get('guru/show', [GuruController::class, 'show']);

/* -------------------------------------------------------------------------
 * Data Kelas
 * ---------------------------------------------------------------------- */
$router->get('kelas', [KelasController::class, 'index']);
$router->get('kelas/create', [KelasController::class, 'create']);
$router->post('kelas/store', [KelasController::class, 'store']);
$router->get('kelas/edit', [KelasController::class, 'edit']);
$router->post('kelas/update', [KelasController::class, 'update']);
$router->post('kelas/delete', [KelasController::class, 'delete']);
$router->get('kelas/show', [KelasController::class, 'show']);

/* -------------------------------------------------------------------------
 * Data Mata Pelajaran
 * ---------------------------------------------------------------------- */
$router->get('mapel', [MapelController::class, 'index']);
$router->get('mapel/create', [MapelController::class, 'create']);
$router->post('mapel/store', [MapelController::class, 'store']);
$router->get('mapel/edit', [MapelController::class, 'edit']);
$router->post('mapel/update', [MapelController::class, 'update']);
$router->post('mapel/delete', [MapelController::class, 'delete']);

/* -------------------------------------------------------------------------
 * Data Nilai
 * ---------------------------------------------------------------------- */
$router->get('nilai', [NilaiController::class, 'index']);
$router->get('nilai/create', [NilaiController::class, 'create']);
$router->post('nilai/store', [NilaiController::class, 'store']);
$router->get('nilai/edit', [NilaiController::class, 'edit']);
$router->post('nilai/update', [NilaiController::class, 'update']);
$router->post('nilai/delete', [NilaiController::class, 'delete']);

/* -------------------------------------------------------------------------
 * Laporan
 * ---------------------------------------------------------------------- */
$router->get('laporan', [LaporanController::class, 'index']);
$router->get('laporan/preview', [LaporanController::class, 'preview']);
$router->post('laporan/preview', [LaporanController::class, 'preview']);
$router->post('laporan/export', [LaporanController::class, 'export']);

/* -------------------------------------------------------------------------
 * Guard autentikasi
 * ---------------------------------------------------------------------- */
$page = current_page();
$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

if ($page !== 'login') {
    if (!Auth::check()) {
        if ($method !== 'GET') {
            http_response_code(401);
        }
        Flash::set('warning', 'Silakan login untuk mengakses halaman tersebut.');
        redirect('login');
    }
} elseif ($method === 'GET' && Auth::check()) {
    redirect('dashboard');
}

/* -------------------------------------------------------------------------
 * Proteksi CSRF untuk seluruh request POST
 * ---------------------------------------------------------------------- */
if ($method === 'POST' && !Csrf::verify(isset($_POST['_token']) ? (string) $_POST['_token'] : null)) {
    Flash::set('danger', 'Token keamanan tidak valid atau kedaluwarsa. Silakan ulangi.');
    redirect(Auth::check() ? 'dashboard' : 'login');
}

/* -------------------------------------------------------------------------
 * Dispatch
 * ---------------------------------------------------------------------- */
$router->dispatch($method, $page);
