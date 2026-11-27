<?php
declare(strict_types=1);

namespace App\Core;

use PDO;
use PDOException;

/**
 * Singleton koneksi database menggunakan PDO.
 */
final class Database
{
    /** @var PDO|null */
    private static $connection = null;

    private function __construct()
    {
    }

    public static function connection(): PDO
    {
        if (self::$connection === null) {
            $config = $GLOBALS['db_config'] ?? require BASE_PATH . '/app/config/database.php';

            $dsn = sprintf(
                'mysql:host=%s;port=%s;dbname=%s;charset=%s',
                $config['host'],
                $config['port'],
                $config['database'],
                $config['charset']
            );

            try {
                self::$connection = new PDO($dsn, $config['username'], $config['password'], [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                    PDO::ATTR_STRINGIFY_FETCHES  => false,
                ]);
            } catch (PDOException $e) {
                throw new PDOException(
                    'Koneksi database gagal. Periksa konfigurasi di app/config/database.php. '
                    . 'Detail: ' . $e->getMessage(),
                    (int) $e->getCode()
                );
            }
        }

        return self::$connection;
    }
}
