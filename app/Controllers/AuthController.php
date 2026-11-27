<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Flash;
use App\Core\Validator;
use App\Models\User;

final class AuthController extends Controller
{
    private const MAX_ATTEMPTS = 5;
    private const WINDOW_SECONDS = 300;

    public function showLogin(): void
    {
        if (Auth::check()) {
            redirect('dashboard');
        }

        $this->view('auth/login', [
            'title' => 'Login Administrator',
        ], 'auth');
    }

    public function login(): void
    {
        if (Auth::check()) {
            redirect('dashboard');
        }

        $username = input_post('username');
        $password = (string) ($_POST['password'] ?? '');

        // Validasi dasar
        $validator = new Validator(['username' => $username, 'password' => $password]);
        $errors = $validator->validate([
            'username' => 'required|maxlen:50',
            'password' => 'required|minlen:6',
        ], [
            'username' => 'Username',
            'password' => 'Password',
        ]);

        if ($errors !== []) {
            Flash::errors($errors);
            Flash::old(['username' => $username]);
            redirect('login');
        }

        // Pembatasan percobaan login
        $now = time();
        $attempts = $_SESSION['login_attempts'] ?? [];
        $attempts = array_values(array_filter(
            is_array($attempts) ? $attempts : [],
            static function ($timestamp) use ($now): bool {
                return is_int($timestamp) && ($now - $timestamp) < self::WINDOW_SECONDS;
            }
        ));

        if (count($attempts) >= self::MAX_ATTEMPTS) {
            $_SESSION['login_attempts'] = $attempts;
            Flash::set('danger', 'Terlalu banyak percobaan login gagal. Silakan coba lagi dalam 5 menit.');
            Flash::old(['username' => $username]);
            redirect('login');
        }

        $userModel = new User();
        $user = $userModel->findActiveByUsername($username);

        // Tetap jalankan verifikasi hash untuk mengurangi timing attack
        $dummyHash = '$2y$10$w/l4BX3jjeLMu3l9ff.XNeicJhxijGdreT2ihCfdkSosjmSFKk8ha';
        $validPassword = password_verify($password, $user['password'] ?? $dummyHash);

        if (!$user || !$validPassword) {
            $attempts[] = $now;
            $_SESSION['login_attempts'] = $attempts;

            $remaining = self::MAX_ATTEMPTS - count($attempts);
            $message = 'Username atau password salah.';
            if ($remaining > 0 && $remaining <= 2) {
                $message .= ' Sisa percobaan: ' . $remaining . '.';
            }

            Flash::set('danger', $message);
            Flash::old(['username' => $username]);
            redirect('login');
        }

        unset($_SESSION['login_attempts']);

        Auth::login($user);
        $userModel->touchLastLogin((int) $user['id']);

        Flash::set('success', 'Selamat datang, ' . $user['nama'] . '!');
        redirect('dashboard');
    }

    public function logout(): void
    {
        Auth::logout();
        Flash::set('success', 'Anda telah keluar dari aplikasi.');
        redirect('login');
    }
}
