<?php
/**
 * TKD Manager — Controlador de Grupos e Inscripciones
 * Práctica Profesional 3
 */

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Grupo;
use App\Models\Alumno;

class GruposController extends Controller {
    private Grupo $grupoModel;
    private Alumno $alumnoModel;

    public function __construct() {
        $this->grupoModel = new Grupo();
        $this->alumnoModel = new Alumno();
    }

    /**
     * Muestra el panel de gestión de grupos e inscripciones
     */
    public function index(): void {
        $this->requireAuth();

        $busqueda = trim($_GET['q'] ?? '');
        $estado = trim($_GET['estado'] ?? '');
        $idGrupoSeleccionado = (int)($_GET['id'] ?? 0);

        $grupos = $this->grupoModel->getAll($busqueda ?: null, $estado ?: null);

        // Si no se especificó un grupo y hay grupos disponibles, seleccionar el primero
        if ($idGrupoSeleccionado <= 0 && !empty($grupos)) {
            $idGrupoSeleccionado = (int)$grupos[0]['id'];
        }

        $grupoActivo = null;
        $alumnosInscritos = [];
        $alumnosDisponibles = [];

        if ($idGrupoSeleccionado > 0) {
            $grupoActivo = $this->grupoModel->findById($idGrupoSeleccionado);
            if ($grupoActivo) {
                $alumnosInscritos = $this->grupoModel->getAlumnosInscritos($idGrupoSeleccionado);
                $alumnosDisponibles = $this->grupoModel->getAlumnosDisponibles($idGrupoSeleccionado);
            }
        }

        $mensajeExito = $_SESSION['flash_success'] ?? null;
        $mensajeError = $_SESSION['flash_error'] ?? null;
        unset($_SESSION['flash_success'], $_SESSION['flash_error']);

        $this->view('grupos.index', [
            'grupos'              => $grupos,
            'grupoActivo'         => $grupoActivo,
            'alumnosInscritos'    => $alumnosInscritos,
            'alumnosDisponibles'  => $alumnosDisponibles,
            'busqueda'            => $busqueda,
            'estadoFiltro'        => $estado,
            'idGrupoSeleccionado' => $idGrupoSeleccionado,
            'mensajeExito'        => $mensajeExito,
            'mensajeError'        => $mensajeError
        ]);
    }

    /**
     * Crea un nuevo grupo
     */
    public function crear(): void {
        $this->requireAuth();

        $nombre = trim($_POST['nombre'] ?? '');
        $diasHorarios = trim($_POST['dias_horarios'] ?? '');
        $descripcion = trim($_POST['descripcion'] ?? '');
        $estado = trim($_POST['estado'] ?? 'activo');

        if (empty($nombre) || empty($diasHorarios)) {
            $_SESSION['flash_error'] = 'El nombre del grupo y los días/horarios son obligatorios.';
            $this->redirect('/grupos');
        }

        try {
            $nuevoId = $this->grupoModel->crear([
                'nombre'        => $nombre,
                'dias_horarios' => $diasHorarios,
                'descripcion'   => $descripcion ?: null,
                'estado'        => $estado
            ]);

            $_SESSION['flash_success'] = "¡Grupo '{$nombre}' creado correctamente!";
            $this->redirect("/grupos?id={$nuevoId}");
        } catch (\Exception $e) {
            $_SESSION['flash_error'] = 'Error al crear el grupo: ' . $e->getMessage();
            $this->redirect('/grupos');
        }
    }

    /**
     * Edita un grupo existente
     */
    public function editar(): void {
        $this->requireAuth();

        $id = (int)($_POST['id'] ?? 0);
        $nombre = trim($_POST['nombre'] ?? '');
        $diasHorarios = trim($_POST['dias_horarios'] ?? '');
        $descripcion = trim($_POST['descripcion'] ?? '');
        $estado = trim($_POST['estado'] ?? 'activo');

        if ($id <= 0 || empty($nombre) || empty($diasHorarios)) {
            $_SESSION['flash_error'] = 'Datos incompletos para actualizar el grupo.';
            $this->redirect('/grupos');
        }

        try {
            $this->grupoModel->actualizar($id, [
                'nombre'        => $nombre,
                'dias_horarios' => $diasHorarios,
                'descripcion'   => $descripcion ?: null,
                'estado'        => $estado
            ]);

            $_SESSION['flash_success'] = "Grupo '{$nombre}' actualizado con éxito.";
        } catch (\Exception $e) {
            $_SESSION['flash_error'] = 'Error al actualizar el grupo: ' . $e->getMessage();
        }

        $this->redirect("/grupos?id={$id}");
    }

    /**
     * Inscribe un alumno en el grupo
     */
    public function asignarAlumno(): void {
        $this->requireAuth();

        $idGrupo = (int)($_POST['id_grupo'] ?? 0);
        $idAlumno = (int)($_POST['id_alumno'] ?? 0);

        if ($idGrupo <= 0 || $idAlumno <= 0) {
            $_SESSION['flash_error'] = 'Debe seleccionar un alumno válido para inscribir.';
            $this->redirect('/grupos');
        }

        try {
            $this->grupoModel->asignarAlumno($idGrupo, $idAlumno);
            $_SESSION['flash_success'] = 'Alumno inscrito en el grupo exitosamente.';
        } catch (\Exception $e) {
            $_SESSION['flash_error'] = 'Error al inscribir el alumno: ' . $e->getMessage();
        }

        $this->redirect("/grupos?id={$idGrupo}");
    }

    /**
     * Desasigna a un alumno del grupo
     */
    public function desasignarAlumno(): void {
        $this->requireAuth();

        $idGrupo = (int)($_POST['id_grupo'] ?? 0);
        $idAlumno = (int)($_POST['id_alumno'] ?? 0);

        if ($idGrupo <= 0 || $idAlumno <= 0) {
            $_SESSION['flash_error'] = 'Parámetros inválidos para desvincular alumno.';
            $this->redirect('/grupos');
        }

        try {
            $this->grupoModel->desasignarAlumno($idGrupo, $idAlumno);
            $_SESSION['flash_success'] = 'El alumno ha sido desvinculado del grupo.';
        } catch (\Exception $e) {
            $_SESSION['flash_error'] = 'Error al desvincular alumno: ' . $e->getMessage();
        }

        $this->redirect("/grupos?id={$idGrupo}");
    }

    /**
     * Elimina un grupo (Solo Administrador)
     */
    public function eliminar(): void {
        $this->requireAuth();

        if (($_SESSION['usuario_rol'] ?? '') !== 'admin') {
            $_SESSION['flash_error'] = 'Permiso denegado: Solo un administrador puede eliminar grupos.';
            $this->redirect('/grupos');
        }

        $id = (int)($_POST['id'] ?? 0);

        if ($id <= 0) {
            $_SESSION['flash_error'] = 'ID de grupo inválido.';
            $this->redirect('/grupos');
        }

        try {
            $this->grupoModel->eliminar($id);
            $_SESSION['flash_success'] = 'El grupo y sus asignaciones han sido eliminados.';
        } catch (\Exception $e) {
            $_SESSION['flash_error'] = 'Error al eliminar el grupo: ' . $e->getMessage();
        }

        $this->redirect('/grupos');
    }
}
