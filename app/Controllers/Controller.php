<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Flash;
use App\Core\View;

/**
 * Basis controller: render, redirect, dan penanganan validasi.
 */
abstract class Controller
{
    /** @param array<string,mixed> $data */
    protected function view(string $view, array $data = [], string $layout = 'app'): void
    {
        View::render($view, $data, $layout);
    }

    /** @param array<string,mixed> $params */
    protected function redirectWith(string $type, string $message, string $page, array $params = []): void
    {
        Flash::set($type, $message);
        redirect($page, $params);
    }

    /**
     * Kembali ke form dengan error validasi dan input sebelumnya.
     *
     * @param array<string,string> $errors
     * @param array<string,mixed> $old
     * @param array<string,mixed> $params
     */
    protected function backWithErrors(array $errors, array $old, string $page, array $params = []): void
    {
        Flash::errors($errors);
        Flash::old($old);
        redirect($page, $params);
    }

    protected function notFound(string $message = 'Data tidak ditemukan.'): void
    {
        http_response_code(404);
        $this->view('errors/404', [
            'title'   => 'Data Tidak Ditemukan',
            'message' => $message,
        ]);
        exit;
    }

    /** Ambil ID dari query string; 404 jika tidak valid. */
    protected function requireId(): int
    {
        $id = (int) input_get('id', 0);
        if ($id <= 0) {
            $this->notFound('Parameter ID tidak valid.');
        }

        return $id;
    }

    /** Halaman aktif (1-based) dari parameter ?hal=. */
    protected function currentPageNumber(): int
    {
        return max(1, (int) input_get('hal', 1));
    }
}
