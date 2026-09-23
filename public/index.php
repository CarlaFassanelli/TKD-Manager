<?php
/**
 * TKD Manager — Front Controller
 * Práctica Profesional 3
 */

// Cargar configuración global y base de datos
require_once dirname(__DIR__) . '/config/config.php';
require_once dirname(__DIR__) . '/config/database.php';

// Autoloader PSR-4 para el namespace App
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $baseDir = APP_PATH . '/';

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

    if (file_exists($file)) {
        require_once $file;
    }
});

use App\Core\Router;

// Inicializar el Router
$router = new Router();

// ==========================================
// DEFINICIÓN DE RUTAS DEL SISTEMA
// ==========================================

// Autenticación y Registro
$router->get('/login', [App\Controllers\AuthController::class, 'showLogin']);
$router->post('/login', [App\Controllers\AuthController::class, 'login']);
$router->get('/logout', [App\Controllers\AuthController::class, 'logout']);
$router->get('/register', [App\Controllers\AuthController::class, 'showRegister']);
$router->post('/register', [App\Controllers\AuthController::class, 'register']);

// Página de Inicio Pública
$router->get('/', [App\Controllers\HomeController::class, 'index']);

// Dashboard Principal
$router->get('/dashboard', [App\Controllers\DashboardController::class, 'index']);

// Módulo de Alumnos
$router->get('/alumnos', [App\Controllers\AlumnosController::class, 'index']);
$router->post('/alumnos/crear', [App\Controllers\AlumnosController::class, 'crear']);
$router->post('/alumnos/editar', [App\Controllers\AlumnosController::class, 'editar']);
$router->post('/alumnos/eliminar', [App\Controllers\AlumnosController::class, 'eliminar']);
$router->get('/alumnos/historial', [App\Controllers\AlumnosController::class, 'historial']);
$router->post('/alumnos/graduar', [App\Controllers\AlumnosController::class, 'graduar']);

// Módulo de Grupos
$router->get('/grupos', [App\Controllers\GruposController::class, 'index']);
$router->post('/grupos/crear', [App\Controllers\GruposController::class, 'crear']);
$router->post('/grupos/editar', [App\Controllers\GruposController::class, 'editar']);
$router->post('/grupos/eliminar', [App\Controllers\GruposController::class, 'eliminar']);
$router->post('/grupos/asignar', [App\Controllers\GruposController::class, 'asignarAlumno']);
$router->post('/grupos/desasignar', [App\Controllers\GruposController::class, 'desasignarAlumno']);

// Módulo de Asistencias
$router->get('/asistencias', [App\Controllers\AsistenciasController::class, 'index']);
$router->post('/asistencias/guardar', [App\Controllers\AsistenciasController::class, 'guardar']);

// Módulo de Planillas (Entregas de examen/torneo)
$router->get('/planillas', [App\Controllers\PlanillasController::class, 'index']);
$router->post('/planillas/registrar', [App\Controllers\PlanillasController::class, 'registrar']);
$router->post('/planillas/eliminar', [App\Controllers\PlanillasController::class, 'eliminar']);

// Módulo de Cuotas
$router->get('/cuotas', [App\Controllers\CuotasController::class, 'index']);
$router->post('/cuotas/generar', [App\Controllers\CuotasController::class, 'generarMes']);
$router->post('/cuotas/pagar', [App\Controllers\CuotasController::class, 'registrarPago']);
$router->post('/cuotas/anular', [App\Controllers\CuotasController::class, 'anularPago']);

// Despachar la petición
$router->dispatch();
