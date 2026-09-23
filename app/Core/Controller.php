<?php
/**
 * TKD Manager — Controlador Base
 * Práctica Profesional 3
 */

namespace App\Core;

abstract class Controller {
    /**
     * Renderiza una vista PHP pasando variables
     */
    protected function view(string $viewName, array $data = []): void {
        extract($data);
        
        $viewFile = VIEWS_PATH . '/' . str_replace('.', '/', $viewName) . '.php';

        if (!file_exists($viewFile)) {
            die("Error: La vista <code>" . htmlspecialchars($viewFile) . "</code> no existe.");
        }

        require_once $viewFile;
    }

    /**
     * Retorna una respuesta JSON
     */
    protected function json(array $data, int $statusCode = 200): void {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    /**
     * Redirecciona a una ruta interna
     */
    protected function redirect(string $path): void {
        $url = (strpos($path, 'http') === 0) ? $path : BASE_URL . '/' . ltrim($path, '/');
        header("Location: " . $url);
        exit;
    }

    /**
     * Verifica si el usuario actual tiene sesión activa
     */
    protected function requireAuth(): void {
        if (!isset($_SESSION['usuario_id'])) {
            $this->redirect('/login');
        }
    }

    /**
     * Sanitiza entrada de texto
     */
    protected function sanitize(string $input): string {
        return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
    }
}
