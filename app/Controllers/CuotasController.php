<?php
/**
 * TKD Manager — Controlador de Cuotas y Finanzas
 * Práctica Profesional 3
 */

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Cuota;
use App\Models\Alumno;

class CuotasController extends Controller {
    private Cuota $cuotaModel;
    private Alumno $alumnoModel;

    public function __construct() {
        $this->cuotaModel = new Cuota();
        $this->alumnoModel = new Alumno();
    }

    /**
     * Muestra el panel de gestión de cuotas
     */
    public function index(): void {
        $this->requireAuth();

        $mes = (int)($_GET['mes'] ?? date('n'));
        $anio = (int)($_GET['anio'] ?? date('Y'));
        $estado = trim($_GET['estado'] ?? '');
        $busqueda = trim($_GET['q'] ?? '');

        // Asegurar límites válidos
        if ($mes < 1 || $mes > 12) $mes = (int)date('n');
        if ($anio < 2020 || $anio > 2035) $anio = (int)date('Y');

        $cuotas = $this->cuotaModel->getAll($mes, $anio, $estado ?: null, $busqueda ?: null);
        $totales = $this->cuotaModel->getTotalesMes($mes, $anio);
        $alumnosActivos = $this->alumnoModel->getAll(null, 'activo');

        $mensajeExito = $_SESSION['flash_success'] ?? null;
        $mensajeError = $_SESSION['flash_error'] ?? null;
        unset($_SESSION['flash_success'], $_SESSION['flash_error']);

        $nombresMeses = [
            1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
            5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
            9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
        ];

        $this->view('cuotas.index', [
            'cuotas'         => $cuotas,
            'totales'        => $totales,
            'alumnosActivos' => $alumnosActivos,
            'mes'            => $mes,
            'anio'           => $anio,
            'estadoFiltro'   => $estado,
            'busqueda'       => $busqueda,
            'nombresMeses'   => $nombresMeses,
            'mensajeExito'   => $mensajeExito,
            'mensajeError'   => $mensajeError
        ]);
    }

    /**
     * Genera automáticamente las cuotas del mes para todos los alumnos activos
     */
    public function generarMes(): void {
        $this->requireAuth();

        $mes = (int)($_POST['mes'] ?? date('n'));
        $anio = (int)($_POST['anio'] ?? date('Y'));
        $monto = (float)($_POST['monto'] ?? 0);

        if ($monto <= 0) {
            $_SESSION['flash_error'] = 'Debe ingresar un importe de cuota válido mayor a 0.';
            $this->redirect("/cuotas?mes={$mes}&anio={$anio}");
        }

        try {
            $generadas = $this->cuotaModel->generarCuotasMes($mes, $anio, $monto);
            if ($generadas > 0) {
                $_SESSION['flash_success'] = "¡Se han generado {$generadas} cuotas para el período seleccionado!";
            } else {
                $_SESSION['flash_error'] = 'No se generaron nuevas cuotas (las cuotas de este mes ya habían sido generadas previamente o no hay alumnos activos).';
            }
        } catch (\Exception $e) {
            $_SESSION['flash_error'] = 'Error al generar cuotas: ' . $e->getMessage();
        }

        $this->redirect("/cuotas?mes={$mes}&anio={$anio}");
    }

    /**
     * Registra el pago de una cuota
     */
    public function registrarPago(): void {
        $this->requireAuth();

        $idCuota = (int)($_POST['id_cuota'] ?? 0);
        $metodoPago = trim($_POST['metodo_pago'] ?? 'efectivo');
        $fechaPago = trim($_POST['fecha_pago'] ?? date('Y-m-d'));
        $observaciones = trim($_POST['observaciones'] ?? '');
        $mes = (int)($_POST['mes'] ?? date('n'));
        $anio = (int)($_POST['anio'] ?? date('Y'));

        if ($idCuota <= 0 || !in_array($metodoPago, ['efectivo', 'transferencia'])) {
            $_SESSION['flash_error'] = 'Datos de pago inválidos.';
            $this->redirect("/cuotas?mes={$mes}&anio={$anio}");
        }

        try {
            $this->cuotaModel->registrarPago($idCuota, $metodoPago, $fechaPago, $observaciones ?: null);
            $_SESSION['flash_success'] = '¡Pago registrado exitosamente!';
        } catch (\Exception $e) {
            $_SESSION['flash_error'] = 'Error al registrar el pago: ' . $e->getMessage();
        }

        $this->redirect("/cuotas?mes={$mes}&anio={$anio}");
    }

    /**
     * Anula un pago registrado y lo regresa a pendiente
     */
    public function anularPago(): void {
        $this->requireAuth();

        $idCuota = (int)($_POST['id_cuota'] ?? 0);
        $mes = (int)($_POST['mes'] ?? date('n'));
        $anio = (int)($_POST['anio'] ?? date('Y'));

        if ($idCuota <= 0) {
            $_SESSION['flash_error'] = 'ID de cuota inválido.';
            $this->redirect("/cuotas?mes={$mes}&anio={$anio}");
        }

        try {
            $this->cuotaModel->anularPago($idCuota);
            $_SESSION['flash_success'] = 'El pago ha sido anulado. La cuota vuelve a figurar como pendiente.';
        } catch (\Exception $e) {
            $_SESSION['flash_error'] = 'Error al anular pago: ' . $e->getMessage();
        }

        $this->redirect("/cuotas?mes={$mes}&anio={$anio}");
    }
}
