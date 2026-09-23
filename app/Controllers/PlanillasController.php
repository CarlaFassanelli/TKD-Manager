<?php
/**
 * TKD Manager — Controlador de Planillas (Entregas de examen/torneo)
 * Práctica Profesional 3
 */

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Planilla;
use App\Models\Alumno;

class PlanillasController extends Controller {
    private Planilla $planillaModel;
    private Alumno $alumnoModel;

    public function __construct() {
        $this->planillaModel = new Planilla();
        $this->alumnoModel = new Alumno();
    }

    /**
     * Muestra el formulario de registro y el historial de entregas
     */
    public function index(): void {
        $this->requireAuth();

        $alumnos = $this->alumnoModel->getAll(null, 'activo');
        $entregas = $this->planillaModel->getAll();

        $mensajeExito = $_SESSION['flash_success'] ?? null;
        $mensajeError = $_SESSION['flash_error'] ?? null;
        unset($_SESSION['flash_success'], $_SESSION['flash_error']);

        $this->view('planillas.index', [
            'alumnos'       => $alumnos,
            'entregas'      => $entregas,
            'mensajeExito'  => $mensajeExito,
            'mensajeError'  => $mensajeError
        ]);
    }

    /**
     * Registra la entrega de una planilla
     */
    public function registrar(): void {
        $this->requireAuth();

        $idAlumno = (int)($_POST['id_alumno'] ?? 0);
        $tipo = trim($_POST['tipo'] ?? '');
        $fechaEntrega = trim($_POST['fecha_entrega'] ?? '');

        // Validar campos obligatorios
        if ($idAlumno <= 0) {
            $_SESSION['flash_error'] = 'Debe seleccionar un alumno.';
            $this->redirect('/planillas');
        }

        if (!in_array($tipo, ['examen', 'torneo'])) {
            $_SESSION['flash_error'] = 'Debe seleccionar un tipo de planilla válido (Examen o Torneo).';
            $this->redirect('/planillas');
        }

        if (empty($fechaEntrega)) {
            $_SESSION['flash_error'] = 'Debe indicar una fecha de entrega válida.';
            $this->redirect('/planillas');
        }

        // Validar que el alumno exista en la base de datos
        $alumno = $this->alumnoModel->findById($idAlumno);
        if (!$alumno) {
            $_SESSION['flash_error'] = 'El alumno seleccionado no existe en el sistema.';
            $this->redirect('/planillas');
        }

        // Validar duplicado (mismo alumno, tipo y fecha)
        if ($this->planillaModel->existeRegistro($idAlumno, $tipo, $fechaEntrega)) {
            $tipoLabel = $tipo === 'examen' ? 'Examen' : 'Torneo';
            $_SESSION['flash_error'] = "Ya existe un registro de planilla de {$tipoLabel} para este alumno en la fecha " . date('d/m/Y', strtotime($fechaEntrega)) . ".";
            $this->redirect('/planillas');
        }

        try {
            $this->planillaModel->registrar($idAlumno, $tipo, $fechaEntrega);
            $tipoLabel = $tipo === 'examen' ? 'Examen' : 'Torneo';
            $_SESSION['flash_success'] = "Planilla de {$tipoLabel} registrada correctamente para {$alumno['nombre']} {$alumno['apellido']}.";
        } catch (\Exception $e) {
            $_SESSION['flash_error'] = 'Error al registrar la entrega: ' . $e->getMessage();
        }

        $this->redirect('/planillas');
    }

    /**
     * Elimina un registro de entrega
     */
    public function eliminar(): void {
        $this->requireAuth();

        $id = (int)($_POST['id'] ?? 0);

        if ($id <= 0) {
            $_SESSION['flash_error'] = 'Registro no válido para eliminar.';
            $this->redirect('/planillas');
        }

        $registro = $this->planillaModel->findById($id);
        if (!$registro) {
            $_SESSION['flash_error'] = 'El registro no existe o ya fue eliminado.';
            $this->redirect('/planillas');
        }

        try {
            $this->planillaModel->eliminar($id);
            $_SESSION['flash_success'] = 'Registro de entrega eliminado correctamente.';
        } catch (\Exception $e) {
            $_SESSION['flash_error'] = 'Error al eliminar el registro: ' . $e->getMessage();
        }

        $this->redirect('/planillas');
    }
}
