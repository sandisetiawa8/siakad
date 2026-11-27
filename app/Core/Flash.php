<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Pesan flash, old input, dan error validasi.
 * Data disimpan di session lalu dibaca sekali pada request berikutnya.
 */
final class Flash
{
    /** @var array<int,array{type:string,message:string}> */
    private static $messages = [];

    /** @var array<string,string> */
    private static $errors = [];

    /** @var array<string,mixed> */
    private static $old = [];

    private static $booted = false;

    public static function boot(): void
    {
        if (self::$booted) {
            return;
        }
        self::$booted = true;

        if (!isset($_SESSION['_flash']) || !is_array($_SESSION['_flash'])) {
            return;
        }

        self::$messages = $_SESSION['_flash']['messages'] ?? [];
        self::$errors   = $_SESSION['_flash']['errors'] ?? [];
        self::$old      = $_SESSION['_flash']['old'] ?? [];

        unset($_SESSION['_flash']);
    }

    public static function set(string $type, string $message): void
    {
        $_SESSION['_flash']['messages'][] = [
            'type'    => $type,
            'message' => $message,
        ];
    }

    /** @param array<string,string> $errors */
    public static function errors(array $errors): void
    {
        $_SESSION['_flash']['errors'] = $errors;
    }

    /** @param array<string,mixed> $data */
    public static function old(array $data): void
    {
        unset($data['password'], $data['password_confirmation'], $data['_token']);
        $_SESSION['_flash']['old'] = $data;
    }

    /** @return array<int,array{type:string,message:string}> */
    public static function messages(): array
    {
        return self::$messages;
    }

    public static function error(string $field, string $default = ''): string
    {
        return self::$errors[$field] ?? $default;
    }

    public static function hasError(string $field): bool
    {
        return isset(self::$errors[$field]);
    }

    /** @return array<string,string> */
    public static function allErrors(): array
    {
        return self::$errors;
    }

    /** @return mixed */
    public static function oldValue(string $key, $default = '')
    {
        return array_key_exists($key, self::$old) ? self::$old[$key] : $default;
    }

    public static function hasOld(): bool
    {
        return self::$old !== [];
    }
}
