<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Router sederhana untuk front controller.
 * Handler berupa callable atau [NamaClass, namaMethod].
 */
final class Router
{
    /** @var array<string,array<string,callable|array{0:string,1:string}>> */
    private $routes = [];

    /** @param callable|array{0:string,1:string} $handler */
    public function add(string $method, string $path, $handler): void
    {
        $this->routes[strtoupper($method)][trim($path, '/')] = $handler;
    }

    /** @param callable|array{0:string,1:string} $handler */
    public function get(string $path, $handler): void
    {
        $this->add('GET', $path, $handler);
    }

    /** @param callable|array{0:string,1:string} $handler */
    public function post(string $path, $handler): void
    {
        $this->add('POST', $path, $handler);
    }

    public function dispatch(string $method, string $path): void
    {
        $method = strtoupper($method);
        if ($method === 'HEAD') {
            $method = 'GET';
        }

        $path = trim($path, '/');
        if ($path === '') {
            $path = 'dashboard';
        }

        if (!isset($this->routes[$method][$path])) {
            $this->abort(404);
            return;
        }

        $handler = $this->routes[$method][$path];

        if (is_array($handler) && isset($handler[0], $handler[1]) && is_string($handler[0])) {
            $controllerClass = $handler[0];
            $action = $handler[1];
            if (!class_exists($controllerClass)) {
                $this->abort(500);
                return;
            }
            $controller = new $controllerClass();
            if (!method_exists($controller, $action)) {
                $this->abort(500);
                return;
            }
            $controller->{$action}();
            return;
        }

        if (is_callable($handler)) {
            call_user_func($handler);
            return;
        }

        $this->abort(500);
    }

    private function abort(int $code): void
    {
        http_response_code($code);

        if ($code === 404) {
            View::render('errors/404', [
                'title' => 'Halaman Tidak Ditemukan',
            ], Auth::check() ? 'app' : 'auth');
            exit;
        }

        throw new \RuntimeException('Rute atau controller tidak ditemukan.');
    }
}
