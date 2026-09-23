<?php
/**
 * TKD Manager — Controlador de Alumnos y Cinturones
 * Práctica Profesional 3
 */

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Alumno;
use App\Models\Cinturon;

class AlumnosController extends Controller {
    private Alumno $alumnoModel;
    private Cinturon $cinturonModel;

    public function __construct() {
        $this->alumnoModel = new Alumno();
        $this->cinturonModel = new Cinturon();
    }

    /**
     * Muestra el listado de alumnos con filtros y modales
     */
    public function index(): void {
        $this->requireAuth();

        $busqueda = trim($_GET['q'] ?? '');
        $estado = trim($_GET['estado'] ?? '');

        $alumnos = $this->alumnoModel->getAll($busqueda ?: null, $estado ?: null);
        $cinturones = $this->cinturonModel->getAll();

        $mensajeExito = $_SESSION['flash_success'] ?? null;
        $mensajeError = $_SESSION['flash_error'] ?? null;
        unset($_SESSION['flash_success'], $_SESSION['flash_error']);

        $this->view('alumnos.index', [
            'alumnos'       => $alumnos,
            'cinturones'    => $cinturones,
            'busqueda'      => $busqueda,
            'estadoFiltro'  => $estado,
            'mensajeExito'  => $mensajeExito,
            'mensajeError'  => $mensajeError
        ]);
    }

    /**
     * Procesa la creación de un nuevo alumno
     */
    public function crear(): void {
        $this->requireAuth();

        $nombre = trim($_POST['nombre'] ?? '');
        $apellido = trim($_POST['apellido'] ?? '');
        $dni = trim($_POST['dni'] ?? '');
        $idCinturon = (int)($_POST['id_cinturon_actual'] ?? 1);
        $fechaIngreso = trim($_POST['fecha_ingreso'] ?? date('Y-m-d'));
        $fechaNacimiento = trim($_POST['fecha_nacimiento'] ?? '');
        $telefono = trim($_POST['telefono'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $estado = trim($_POST['estado'] ?? 'activo');
        $observaciones = trim($_POST['observaciones'] ?? '');

        if (empty($nombre) || empty($apellido) || empty($dni)) {
            $_SESSION['flash_error'] = 'Nombre, apellido y DNI son campos obligatorios.';
            $this->redirect('/alumnos');
        }

        // Validar DNI único
        if ($this->alumnoModel->findByDni($dni)) {
            $_SESSION['flash_error'] = "El DNI {$dni} ya se encuentra registrado para otro alumno.";
            $this->redirect('/alumnos');
        }

        try {
            $this->alumnoModel->crear([
                'nombre'             => $nombre,
                'apellido'           => $apellido,
                'dni'                => $dni,
                'fecha_nacimiento'   => $fechaNacimiento ?: null,
                'telefono'           => $telefono ?: null,
                'email'              => $email ?: null,
                'fecha_ingreso'      => $fechaIngreso ?: date('Y-m-d'),
                'id_cinturon_actual' => $idCinturon,
                'estado'             => $estado,
                'observaciones'      => $observaciones ?: null
            ]);

            $_SESSION['flash_success'] = "¡Alumno {$nombre} {$apellido} registrado con éxito!";
        } catch (\Exception $e) {
            $_SESSION['flash_error'] = 'Error al registrar el alumno: ' . $e->getMessage();
        }

        $this->redirect('/alumnos');
    }

    /**
     * Procesa la edición de un alumno existente
     */
    public function editar(): void {
        $this->requireAuth();

        $id = (int)($_POST['id'] ?? 0);
        $nombre = trim($_POST['nombre'] ?? '');
        $apellido = trim($_POST['apellido'] ?? '');
        $dni = trim($_POST['dni'] ?? '');
        $fechaIngreso = trim($_POST['fecha_ingreso'] ?? '');
        $fechaNacimiento = trim($_POST['fecha_nacimiento'] ?? '');
        $telefono = trim($_POST['telefono'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $estado = trim($_POST['estado'] ?? 'activo');
        $observaciones = trim($_POST['observaciones'] ?? '');

        if ($id <= 0 || empty($nombre) || empty($apellido) || empty($dni)) {
            $_SESSION['flash_error'] = 'Datos incompletos para actualizar el alumno.';
            $this->redirect('/alumnos');
        }

        // Validar DNI único excluyendo el alumno actual
        if ($this->alumnoModel->findByDni($dni, $id)) {
            $_SESSION['flash_error'] = "El DNI {$dni} ya pertenece a otro alumno registrado.";
            $this->redirect('/alumnos');
        }

        try {
            $this->alumnoModel->actualizar($id, [
                'nombre'           => $nombre,
                'apellido'         => $apellido,
                'dni'              => $dni,
                'fecha_nacimiento' => $fechaNacimiento ?: null,
                'telefono'         => $telefono ?: null,
                'email'            => $email ?: null,
                'fecha_ingreso'    => $fechaIngreso ?: date('Y-m-d'),
                'estado'           => $estado,
                'observaciones'    => $observaciones ?: null
            ]);

            $_SESSION['flash_success'] = "Datos de {$nombre} {$apellido} actualizados correctamente.";
        } catch (\Exception $e) {
            $_SESSION['flash_error'] = 'Error al actualizar el alumno: ' . $e->getMessage();
        }

        $this->redirect('/alumnos');
    }

    /**
     * Muestra la ficha e historial de graduaciones de un alumno
     */
    public function historial(): void {
        $this->requireAuth();

        $id = (int)($_GET['id'] ?? 0);
        $alumno = $this->alumnoModel->findById($id);

        if (!$alumno) {
            $_SESSION['flash_error'] = 'Alumno no encontrado.';
            $this->redirect('/alumnos');
        }

        $historial = $this->cinturonModel->getHistorialAlumno($id);
        $cinturones = $this->cinturonModel->getAll();

        $mensajeExito = $_SESSION['flash_success'] ?? null;
        $mensajeError = $_SESSION['flash_error'] ?? null;
        unset($_SESSION['flash_success'], $_SESSION['flash_error']);

        $this->view('alumnos.historial', [
            'alumno'       => $alumno,
            'historial'    => $historial,
            'cinturones'   => $cinturones,
            'mensajeExito' => $mensajeExito,
            'mensajeError' => $mensajeError
        ]);
    }

    /**
     * Procesa la graduación / ascenso de cinturón de un alumno
     */
    public function graduar(): void {
        $this->requireAuth();

        $idAlumno = (int)($_POST['id_alumno'] ?? 0);
        $idNuevoCinturon = (int)($_POST['id_cinturon'] ?? 0);
        $fechaGraduacion = trim($_POST['fecha_graduacion'] ?? date('Y-m-d'));
        $observaciones = trim($_POST['observaciones'] ?? '');

        if ($idAlumno <= 0 || $idNuevoCinturon <= 0) {
            $_SESSION['flash_error'] = 'Datos inválidos para graduar al alumno.';
            $this->redirect('/alumnos');
        }

        try {
            $this->alumnoModel->graduar($idAlumno, $idNuevoCinturon, $fechaGraduacion, $observaciones ?: null);
            $_SESSION['flash_success'] = '¡Graduación registrada con éxito en el historial del alumno!';
        } catch (\Exception $e) {
            $_SESSION['flash_error'] = 'Error al registrar la graduación: ' . $e->getMessage();
        }

        // Redirigir al historial si vino desde allí, o a la tabla de alumnos
        $redirectUrl = isset($_POST['desde_historial']) ? "/alumnos/historial?id={$idAlumno}" : "/alumnos";
        $this->redirect($redirectUrl);
    }

    /**
     * Elimina un alumno (Solo Administrador)
     */
    public function eliminar(): void {
        $this->requireAuth();

        if (($_SESSION['usuario_rol'] ?? '') !== 'admin') {
            $_SESSION['flash_error'] = 'Permiso denegado: Solo un administrador puede eliminar alumnos.';
            $this->redirect('/alumnos');
        }

        $id = (int)($_POST['id'] ?? 0);

        if ($id <= 0) {
            $_SESSION['flash_error'] = 'ID de alumno no válido.';
            $this->redirect('/alumnos');
        }

        try {
            $this->alumnoModel->eliminar($id);
            $_SESSION['flash_success'] = 'El alumno ha sido eliminado del sistema.';
        } catch (\Exception $e) {
            $_SESSION['flash_error'] = 'No se pudo eliminar el alumno: ' . $e->getMessage();
        }

        $this->redirect('/alumnos');
    }
}
