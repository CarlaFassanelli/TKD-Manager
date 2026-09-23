<?php
/**
 * TKD Manager — Clase de Conexión PDO Singleton
 * Práctica Profesional 3
 */

class Database {
    private static ?PDO $instance = null;

    private function __construct() {}
    private function __clone() {}

    /**
     * Obtiene la única instancia de la conexión PDO
     * @return PDO
     */
    public static function getConnection(): PDO {
        if (self::$instance === null) {
            try {
                $dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
                $options = [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES " . DB_CHARSET
                ];

                self::$instance = new PDO($dsn, DB_USER, DB_PASS, $options);
            } catch (PDOException $e) {
                // Registrar siempre en el log del servidor
                error_log("Database Error: " . $e->getMessage());

                http_response_code(500);

                $detalle = (defined('APP_ENV') && APP_ENV === 'local')
                    ? "<p style='font-family:monospace;background:#f8f9fa;padding:12px;border:1px solid #ddd;border-radius:6px;font-size:13px;text-align:left;color:#991B1B;'>Detalle técnico (modo local): " . htmlspecialchars($e->getMessage()) . "</p>"
                    : "";

                die("
                    <!DOCTYPE html>
                    <html lang='es'>
                    <head>
                        <meta charset='UTF-8'>
                        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
                        <title>Servicio temporalmente no disponible - TKD Manager</title>
                        <style>
                            body { font-family: 'Outfit', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background: #fdf5f5; color: #141414; display: flex; align-items: center; justify-content: center; min-height: 100vh; margin: 0; padding: 20px; box-sizing: border-box; }
                            .error-card { background: #ffffff; border: 1.5px solid #f0d0d0; border-radius: 18px; padding: 40px 32px; max-width: 480px; width: 100%; text-align: center; box-shadow: 0 8px 32px rgba(230,57,70,0.08); }
                            h2 { color: #B91C1C; margin-top: 0; font-size: 22px; font-weight: 800; }
                            p { color: #555; font-size: 15px; line-height: 1.6; }
                            .btn { display: inline-block; background: #B91C1C; color: #ffffff !important; text-decoration: none; padding: 11px 24px; border-radius: 9px; font-weight: 700; margin-top: 16px; font-size: 14px; }
                            .btn:hover { background: #991B1B; }
                        </style>
                    </head>
                    <body>
                        <div class='error-card'>
                            <h2>Servicio no disponible</h2>
                            <p>No se pudo establecer conexión con el servidor de datos. Por favor, verifica la configuración o intenta nuevamente en unos momentos.</p>
                            {$detalle}
                            <a href='javascript:location.reload()' class='btn'>Reintentar</a>
                        </div>
                    </body>
                    </html>
                ");
            }
        }
        return self::$instance;
    }
}
