<?php
/**
 * TKD Manager — Controlador del Dashboard
 * Práctica Profesional 3
 */

namespace App\Controllers;

use App\Core\Controller;
use Database;

class DashboardController extends Controller {
    public function index(): void {
        $this->requireAuth();

        $db = Database::getConnection();

        // Obtener estadísticas reales de la base de datos
        $totalAlumnos = 0;
        $totalGrupos = 0;
        $cuotasPendientes = 0;
        $ingresosMes = 0;
        $asistenciaPromedio = 0;

        try {
            // 1. Alumnos activos
            $stmt = $db->query("SELECT COUNT(*) as total FROM alumnos WHERE estado = 'activo'");
            $totalAlumnos = (int)($stmt->fetch()['total'] ?? 0);

            // 2. Grupos activos
            $stmt = $db->query("SELECT COUNT(*) as total FROM grupos WHERE estado = 'activo'");
            $totalGrupos = (int)($stmt->fetch()['total'] ?? 0);

            // 3. Cuotas pendientes del mes actual
            $mesActual = (int)date('n');
            $anioActual = (int)date('Y');
            $stmt = $db->prepare("SELECT COUNT(*) as total FROM cuotas WHERE mes = ? AND anio = ? AND estado = 'pendiente'");
            $stmt->execute([$mesActual, $anioActual]);
            $cuotasPendientes = (int)($stmt->fetch()['total'] ?? 0);

            // 4. Ingresos del mes actual
            $stmt = $db->prepare("SELECT COALESCE(SUM(monto), 0) as total FROM cuotas WHERE mes = ? AND anio = ? AND estado = 'pagado'");
            $stmt->execute([$mesActual, $anioActual]);
            $ingresosMes = (float)($stmt->fetch()['total'] ?? 0);

            // 5. Asistencia promedio (últimos 30 días)
            $stmt = $db->query("
                SELECT 
                    COUNT(CASE WHEN estado = 'presente' THEN 1 END) as presentes,
                    COUNT(*) as total
                FROM asistencias
                WHERE fecha >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
            ");
            $asistRow = $stmt->fetch();
            if ($asistRow && $asistRow['total'] > 0) {
                $asistenciaPromedio = round(($asistRow['presentes'] / $asistRow['total']) * 100);
            }

            // 6. Últimos pagos registrados
            $stmt = $db->query("
                SELECT c.*, a.nombre, a.apellido, a.dni
                FROM cuotas c
                JOIN alumnos a ON c.id_alumno = a.id
                WHERE c.estado = 'pagado'
                ORDER BY c.fecha_pago DESC, c.id DESC
                LIMIT 5
            ");
            $ultimosPagos = $stmt->fetchAll();

            // 7. Próximas clases / Grupos
            $stmt = $db->query("
                SELECT g.*, COUNT(i.id) as total_alumnos
                FROM grupos g
                LEFT JOIN inscripciones i ON g.id = i.id_grupo
                WHERE g.estado = 'activo'
                GROUP BY g.id
                ORDER BY g.nombre ASC
                LIMIT 5
            ");
            $proximasClases = $stmt->fetchAll();

        } catch (\PDOException $e) {
            // Manejo en caso de tablas vacías o inicialización
            $ultimosPagos = [];
            $proximasClases = [];
        }

        $this->view('dashboard.index', [
            'totalAlumnos'       => $totalAlumnos,
            'totalGrupos'        => $totalGrupos,
            'cuotasPendientes'   => $cuotasPendientes,
            'ingresosMes'        => $ingresosMes,
            'asistenciaPromedio' => $asistenciaPromedio,
            'ultimosPagos'       => $ultimosPagos ?? [],
            'proximasClases'     => $proximasClases ?? []
        ]);
    }
}
