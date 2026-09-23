<?php
/**
 * TKD Manager — Controlador de Asistencias
 * Práctica Profesional 3
 */

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Asistencia;
use App\Models\Grupo;

class AsistenciasController extends Controller {
    private Asistencia $asistenciaModel;
    private Grupo $grupoModel;

    public function __construct() {
        $this->asistenciaModel = new Asistencia();
        $this->grupoModel = new Grupo();
    }

    /**
     * Muestra la planilla de toma de asistencias y estadísticas
     */
    public function index(): void {
        $this->requireAuth();

        $grupos = $this->grupoModel->getAll(null, 'activo');
        
        $idGrupo = (int)($_GET['id_grupo'] ?? 0);
        $fecha = trim($_GET['fecha'] ?? date('Y-m-d'));

        // Si no se especificó un grupo y hay grupos disponibles, seleccionar el primero
        if ($idGrupo <= 0 && !empty($grupos)) {
            $idGrupo = (int)$grupos[0]['id'];
        }

        $grupoActivo = null;
        $planilla = [];
        $estadisticas = [];
        $historialFechas = [];
        $asistenciaPromedioGrupo = 0;

        if ($idGrupo > 0) {
            $grupoActivo = $this->grupoModel->findById($idGrupo);
            if ($grupoActivo) {
                $planilla = $this->asistenciaModel->getPlanillaAsistencia($idGrupo, $fecha);
                $estadisticas = $this->asistenciaModel->getEstadisticasAlumnosGrupo($idGrupo);
                $historialFechas = $this->asistenciaModel->getHistorialFechasGrupo($idGrupo);

                // Calcular promedio general del grupo
                if (!empty($estadisticas)) {
                    $totalPct = array_sum(array_column($estadisticas, 'porcentaje_asistencia'));
                    $asistenciaPromedioGrupo = round($totalPct / count($estadisticas));
                }
            }
        }

        $mensajeExito = $_SESSION['flash_success'] ?? null;
        $mensajeError = $_SESSION['flash_error'] ?? null;
        unset($_SESSION['flash_success'], $_SESSION['flash_error']);

        $this->view('asistencias.index', [
            'grupos'                  => $grupos,
            'grupoActivo'             => $grupoActivo,
            'idGrupo'                 => $idGrupo,
            'fecha'                   => $fecha,
            'planilla'                => $planilla,
            'estadisticas'            => $estadisticas,
            'historialFechas'         => $historialFechas,
            'asistenciaPromedioGrupo' => $asistenciaPromedioGrupo,
            'mensajeExito'            => $mensajeExito,
            'mensajeError'            => $mensajeError
        ]);
    }

    /**
     * Guarda la toma de asistencias en lote
     */
    public function guardar(): void {
        $this->requireAuth();

        $idGrupo = (int)($_POST['id_grupo'] ?? 0);
        $fecha = trim($_POST['fecha'] ?? date('Y-m-d'));
        $asistencias = $_POST['asistencia'] ?? []; // Array [id_alumno => 'presente'|'ausente'|'justificado']

        if ($idGrupo <= 0 || empty($fecha)) {
            $_SESSION['flash_error'] = 'Grupo o fecha no válidos para guardar asistencias.';
            $this->redirect('/asistencias');
        }

        if (empty($asistencias)) {
            $_SESSION['flash_error'] = 'No hay alumnos en la planilla para registrar.';
            $this->redirect("/asistencias?id_grupo={$idGrupo}&fecha={$fecha}");
        }

        try {
            $this->asistenciaModel->guardarLote($idGrupo, $fecha, $asistencias);
            $_SESSION['flash_success'] = '¡Asistencia guardada correctamente para el ' . date('d/m/Y', strtotime($fecha)) . '!';
        } catch (\Exception $e) {
            $_SESSION['flash_error'] = 'Error al registrar asistencias: ' . $e->getMessage();
        }

        $this->redirect("/asistencias?id_grupo={$idGrupo}&fecha={$fecha}");
    }
}
