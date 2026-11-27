<?php
/**
 * Helper global aplikasi.
 */
declare(strict_types=1);

use App\Core\Csrf;
use App\Core\Flash;

if (!function_exists('e')) {
    /** Escape output HTML. */
    function e($value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('config')) {
    /** Ambil nilai konfigurasi aplikasi. */
    function config(string $key, $default = null)
    {
        $config = $GLOBALS['app_config'] ?? [];
        return array_key_exists($key, $config) ? $config[$key] : $default;
    }
}

if (!function_exists('base_url')) {
    /** URL dasar aplikasi (mendukung subfolder XAMPP). */
    function base_url(string $path = ''): string
    {
        static $base = null;
        if ($base === null) {
            if (PHP_SAPI === 'cli' || !isset($_SERVER['SCRIPT_NAME'])) {
                $base = '';
            } else {
                $dir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
                $base = ($dir === '/' || $dir === '.') ? '' : rtrim($dir, '/');
            }
        }
        return $base . ($path !== '' ? '/' . ltrim($path, '/') : '');
    }
}

if (!function_exists('route')) {
    /** Bangun URL front controller: index.php?page=...&... */
    function route(string $page = 'dashboard', array $params = []): string
    {
        $query = array_merge(['page' => $page], $params);
        return base_url('index.php') . '?' . http_build_query($query);
    }
}

if (!function_exists('asset')) {
    /** URL aset publik. */
    function asset(string $path): string
    {
        return base_url('public/assets/' . ltrim($path, '/'));
    }
}

if (!function_exists('redirect')) {
    /** Redirect ke halaman internal lalu hentikan eksekusi. */
    function redirect(string $page = 'dashboard', array $params = []): void
    {
        header('Location: ' . route($page, $params));
        exit;
    }
}

if (!function_exists('current_page')) {
    /** Halaman aktif saat ini. */
    function current_page(): string
    {
        return isset($_GET['page']) ? trim((string) $_GET['page'], '/') : 'dashboard';
    }
}

if (!function_exists('is_page')) {
    /** Cek apakah halaman aktif diawali segmen tertentu. */
    function is_page(string $prefix): bool
    {
        return current_page() === $prefix || strpos(current_page(), $prefix . '/') === 0;
    }
}

if (!function_exists('csrf_field')) {
    /** Input hidden token CSRF. */
    function csrf_field(): string
    {
        return Csrf::field();
    }
}

if (!function_exists('old')) {
    /** Nilai input sebelumnya (setelah validasi gagal). */
    function old(string $key, $default = '')
    {
        return Flash::oldValue($key, $default);
    }
}

if (!function_exists('error')) {
    /** Pesan error validasi untuk field tertentu. */
    function error(string $field): string
    {
        return Flash::error($field);
    }
}

if (!function_exists('has_error')) {
    function has_error(string $field): bool
    {
        return Flash::hasError($field);
    }
}

if (!function_exists('error_class')) {
    /** Class is-invalid untuk field yang gagal validasi. */
    function error_class(string $field): string
    {
        return has_error($field) ? ' is-invalid' : '';
    }
}

if (!function_exists('input_get')) {
    function input_get(string $key, $default = '')
    {
        return isset($_GET[$key]) ? trim((string) $_GET[$key]) : $default;
    }
}

if (!function_exists('input_post')) {
    function input_post(string $key, $default = '')
    {
        return isset($_POST[$key]) ? trim((string) $_POST[$key]) : $default;
    }
}

if (!function_exists('selected')) {
    /** Atribut selected untuk <option>. */
    function selected($value, $expected): string
    {
        return (string) $value === (string) $expected ? ' selected' : '';
    }
}

if (!function_exists('checked')) {
    function checked($value): string
    {
        return $value ? ' checked' : '';
    }
}

if (!function_exists('tanggal')) {
    /** Format tanggal Indonesia: 27 November 2026. */
    function tanggal(?string $date, bool $withDay = false): string
    {
        if ($date === null || $date === '' || $date === '0000-00-00') {
            return '-';
        }
        $bulan = [
            1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
        ];
        $hari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $ts = strtotime($date);
        if ($ts === false) {
            return '-';
        }
        $hasil = (int) date('j', $ts) . ' ' . $bulan[(int) date('n', $ts)] . ' ' . date('Y', $ts);
        if ($withDay) {
            $hasil = $hari[(int) date('w', $ts)] . ', ' . $hasil;
        }
        return $hasil;
    }
}

if (!function_exists('tanggal_input')) {
    /** Format tanggal untuk input type=date. */
    function tanggal_input(?string $date): string
    {
        if (!$date || $date === '0000-00-00') {
            return '';
        }
        $ts = strtotime($date);
        return $ts ? date('Y-m-d', $ts) : '';
    }
}

if (!function_exists('angka')) {
    /** Format angka desimal Indonesia. */
    function angka($value, int $decimals = 2): string
    {
        if ($value === null || $value === '') {
            return '-';
        }
        return number_format((float) $value, $decimals, ',', '.');
    }
}

if (!function_exists('predikat')) {
    /** Predikat nilai A/B/C/D. */
    function predikat($nilai): string
    {
        $n = (float) $nilai;
        if ($n >= 90) {
            return 'A';
        }
        if ($n >= 80) {
            return 'B';
        }
        if ($n >= 70) {
            return 'C';
        }
        return 'D';
    }
}

if (!function_exists('predikat_class')) {
    function predikat_class($nilai): string
    {
        $map = ['A' => 'success', 'B' => 'primary', 'C' => 'warning', 'D' => 'danger'];
        return $map[predikat($nilai)] ?? 'secondary';
    }
}

if (!function_exists('jk_label')) {
    function jk_label(?string $jk): string
    {
        return $jk === 'L' ? 'Laki-laki' : ($jk === 'P' ? 'Perempuan' : '-');
    }
}

if (!function_exists('status_class')) {
    function status_class(string $status): string
    {
        $map = [
            'aktif' => 'success',
            'nonaktif' => 'secondary',
            'lulus' => 'primary',
            'pindah' => 'warning',
        ];
        return $map[$status] ?? 'secondary';
    }
}

if (!function_exists('inisial')) {
    function inisial(string $nama, int $max = 2): string
    {
        $parts = preg_split('/\s+/', trim($nama)) ?: [];
        $initials = '';
        foreach ($parts as $part) {
            if ($part !== '' && mb_strlen($initials) < $max) {
                $initials .= mb_strtoupper(mb_substr($part, 0, 1));
            }
        }
        return $initials !== '' ? $initials : '?';
    }
}

if (!function_exists('potong')) {
    function potong(?string $text, int $length = 50): string
    {
        $text = (string) $text;
        if (mb_strlen($text) <= $length) {
            return $text;
        }
        return mb_substr($text, 0, $length - 1) . '…';
    }
}

if (!function_exists('is_post')) {
    function is_post(): bool
    {
        return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
    }
}

if (!function_exists('flash_success')) {
    function flash_success(string $message): void
    {
        Flash::set('success', $message);
    }
}

if (!function_exists('flash_error')) {
    function flash_error(string $message): void
    {
        Flash::set('danger', $message);
    }
}
