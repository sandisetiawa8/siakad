<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Autentikasi berbasis session.
 */
final class Auth
{
    private const SESSION_KEY = 'auth_user';
    private const ACTIVITY_KEY = 'auth_last_activity';

    public static function login(array $user): void
    {
        session_regenerate_id(true);

        $_SESSION[self::SESSION_KEY] = [
            'id'       => (int) $user['id'],
            'nama'     => $user['nama'],
            'username' => $user['username'],
            'role'     => $user['role'] ?? 'admin',
        ];
        $_SESSION[self::ACTIVITY_KEY] = time();

        Csrf::regenerate();
    }

    public static function check(): bool
    {
        if (empty($_SESSION[self::SESSION_KEY]['id'])) {
            return false;
        }

        $lifetime = (int) config('session_lifetime', 7200);
        $lastActivity = (int) ($_SESSION[self::ACTIVITY_KEY] ?? time());

        if ($lifetime > 0 && (time() - $lastActivity) > $lifetime) {
            self::logout();
            Flash::set('warning', 'Sesi Anda telah berakhir. Silakan login kembali.');
            return false;
        }

        $_SESSION[self::ACTIVITY_KEY] = time();
        return true;
    }

    /** @return array<string,mixed>|null */
    public static function user(): ?array
    {
        return $_SESSION[self::SESSION_KEY] ?? null;
    }

    public static function id(): ?int
    {
        $user = self::user();
        return $user ? (int) $user['id'] : null;
    }

    public static function role(): ?string
    {
        $user = self::user();
        return $user ? (string) $user['role'] : null;
    }

    public static function isAdmin(): bool
    {
        return self::role() === 'admin';
    }

    public static function logout(): void
    {
        unset($_SESSION[self::SESSION_KEY], $_SESSION[self::ACTIVITY_KEY]);
        session_regenerate_id(true);
        Csrf::regenerate();
    }
}
