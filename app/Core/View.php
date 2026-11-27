<?php
declare(strict_types=1);

namespace App\Core;

use RuntimeException;

/**
 * Render view PHP dengan layout opsional.
 */
final class View
{
    /** @param array<string,mixed> $data */
    public static function render(string $view, array $data = [], ?string $layout = 'app'): void
    {
        echo self::capture($view, $data, $layout);
    }

    /** @param array<string,mixed> $data */
    public static function capture(string $view, array $data = [], ?string $layout = null): string
    {
        $viewFile = BASE_PATH . '/app/views/' . str_replace('.', '/', $view) . '.php';
        if (!is_file($viewFile)) {
            throw new RuntimeException('View tidak ditemukan: ' . $view);
        }

        extract($data, EXTR_SKIP);

        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        if ($layout === null) {
            return $content;
        }

        $layoutFile = BASE_PATH . '/app/views/layouts/' . $layout . '.php';
        if (!is_file($layoutFile)) {
            throw new RuntimeException('Layout tidak ditemukan: ' . $layout);
        }

        ob_start();
        require $layoutFile;
        return ob_get_clean();
    }
}
