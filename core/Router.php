<?php
/**
 * BarangKu - Router / Front Controller
 * File: core/Router.php
 *
 * Menangani semua request masuk dan meneruskan ke
 * Controller yang sesuai berdasarkan URL.
 *
 * Alur: index.php → Router → Controller → Model → View
 */

class Router {
    private array $routes = [];

    /**
     * Mendaftarkan route GET
     */
    public function get(string $path, string $controller, string $method): void {
        $this->routes['GET'][$path] = ['controller' => $controller, 'method' => $method];
    }

    /**
     * Mendaftarkan route POST
     */
    public function post(string $path, string $controller, string $method): void {
        $this->routes['POST'][$path] = ['controller' => $controller, 'method' => $method];
    }

    /**
     * Mendaftarkan route DELETE
     */
    public function delete(string $path, string $controller, string $method): void {
        $this->routes['DELETE'][$path] = ['controller' => $controller, 'method' => $method];
    }

    /**
     * Menjalankan router — mencocokkan request dengan route
     */
    public function dispatch(): void {
        $method     = $_SERVER['REQUEST_METHOD'];
        $uri        = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $basePath   = '/barangku';
        $path       = str_replace($basePath, '', $uri) ?: '/';

        // Cek apakah route ada
        if (isset($this->routes[$method][$path])) {
            $route      = $this->routes[$method][$path];
            $ctrlName   = $route['controller'];
            $ctrlMethod = $route['method'];

            // Autoload controller
            $ctrlFile = BASE_PATH . "/controllers/{$ctrlName}.php";
            if (!file_exists($ctrlFile)) {
                $this->notFound("Controller {$ctrlName} tidak ditemukan.");
                return;
            }

            require_once $ctrlFile;
            $ctrl = new $ctrlName();

            if (!method_exists($ctrl, $ctrlMethod)) {
                $this->notFound("Method {$ctrlMethod} tidak ditemukan di {$ctrlName}.");
                return;
            }

            $ctrl->$ctrlMethod();
        } else {
            $this->notFound();
        }
    }

    private function notFound(string $msg = 'Halaman tidak ditemukan.'): void {
        http_response_code(404);
        echo json_encode(['status' => 'error', 'message' => $msg]);
    }
}
