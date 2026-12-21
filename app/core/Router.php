<?php
/**
 * Router eksplisit: hanya URL yang terdaftar yang bisa diakses.
 * Middleware bawaan: autentikasi, role (backend), dan verifikasi CSRF untuk POST.
 */
final class Router
{
    private array $routes = [];

    public function get(string $path, array $handler, array $opts = []): void  { $this->add('GET', $path, $handler, $opts); }
    public function post(string $path, array $handler, array $opts = []): void { $this->add('POST', $path, $handler, $opts); }

    private function add(string $method, string $path, array $handler, array $opts): void
    {
        $path  = trim($path, '/');
        $regex = '#^' . preg_replace_callback(
            '#\{(\w+)\}#',
            fn($m) => '(?P<' . $m[1] . '>' . ($m[1] === 'id' ? '\d+' : '[^/]+') . ')',
            $path
        ) . '$#';
        $this->routes[] = compact('method', 'regex', 'handler', 'opts');
    }

    public function dispatch(string $method, string $url): void
    {
        $path = trim($url, '/');
        $pathMatched = false;

        foreach ($this->routes as $route) {
            if (!preg_match($route['regex'], $path, $m)) continue;
            $pathMatched = true;
            if ($route['method'] !== $method) continue;

            $opts = $route['opts'];

            // 1. Autentikasi
            if (empty($opts['public']) && !Auth::check()) {
                $_SESSION['flash'] = ['type' => 'warning', 'message' => 'Silakan login terlebih dahulu.'];
                header('Location: ' . url('login'));
                exit;
            }
            // 2. Otorisasi role (di backend)
            if (!empty($opts['roles']) && !Auth::hasRole(...$opts['roles'])) {
                abort(403, 'Anda tidak memiliki izin untuk mengakses halaman ini.');
            }
            // 3. CSRF untuk semua request yang mengubah data
            if ($method === 'POST' && !CSRF::verify($_POST['_token'] ?? null)) {
                abort(419, 'Token keamanan tidak valid. Muat ulang halaman lalu coba lagi.');
            }

            [$class, $action] = $route['handler'];
            $params = array_filter($m, 'is_string', ARRAY_FILTER_USE_KEY);
            (new $class())->$action(...array_values($params));
            return;
        }

        $pathMatched ? abort(405) : abort(404);
    }
}
