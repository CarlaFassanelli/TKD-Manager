<?php
/**
 * TKD Manager — Enrutador MVC
 * Práctica Profesional 3
 */

namespace App\Core;

class Router {
    private array $routes = [];

    /**
     * Registra una ruta GET
     */
    public function get(string $path, array $handler, array $middlewares = []): void {
        $this->addRoute('GET', $path, $handler, $middlewares);
    }

    /**
     * Registra una ruta POST
     */
    public function post(string $path, array $handler, array $middlewares = []): void {
        $this->addRoute('POST', $path, $handler, $middlewares);
    }

    /**
     * Añade la ruta a la tabla interna
     */
    private function addRoute(string $method, string $path, array $handler, array $middlewares): void {
        $this->routes[] = [
            'method'      => $method,
            'path'        => $this->normalizePath($path),
            'controller'  => $handler[0],
            'action'      => $handler[1],
            'middlewares' => $middlewares
        ];
    }

    /**
     * Normaliza la ruta eliminando barras sobrantes
     */
    private function normalizePath(string $path): string {
        $path = trim($path, '/');
        return $path === '' ? '/' : '/' . $path;
    }

    /**
     * Despacha la solicitud actual al controlador correspondiente
     */
    public function dispatch(): void {
        $requestMethod = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        
        // Obtener la URI solicitada limpia
        $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
        
        // Ajustar respecto a la carpeta si el proyecto está en un subdirectorio
        $scriptName = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
        if ($scriptName !== '/' && strpos($uri, $scriptName) === 0) {
            $uri = substr($uri, strlen($scriptName));
        }

        $uri = $this->normalizePath($uri);

        foreach ($this->routes as $route) {
            if ($route['method'] === $requestMethod && $route['path'] === $uri) {
                // Ejecutar Middlewares si existen
                foreach ($route['middlewares'] as $middleware) {
                    if (is_callable($middleware)) {
                        $middleware();
                    }
                }

                $controllerClass = $route['controller'];
                $action = $route['action'];

                if (!class_exists($controllerClass)) {
                    http_response_code(500);
                    die("Controlador no encontrado: " . htmlspecialchars($controllerClass));
                }

                $controller = new $controllerClass();

                if (!method_exists($controller, $action)) {
                    http_response_code(500);
                    die("Método no encontrado: " . htmlspecialchars($action) . " en " . htmlspecialchars($controllerClass));
                }

                $controller->$action();
                return;
            }
        }

        // Si no coincide ninguna ruta, error 404
        http_response_code(404);
        echo "<div style='font-family:sans-serif;text-align:center;padding:50px;'>";
        echo "<h1>404 - Página no encontrada</h1>";
        echo "<p>La ruta solicitada <code>" . htmlspecialchars($uri) . "</code> no existe.</p>";
        echo "<p><a href='" . BASE_URL . "/'>Volver al inicio</a></p>";
        echo "</div>";
    }
}
