<?php
/**
 * TKD Manager — Modelo Cuota
 * Práctica Profesional 3
 */

namespace App\Models;

use App\Core\Model;

class Cuota extends Model {
    /**
     * Obtiene el listado de cuotas para un período dado con filtros
     */
    public function getAll(int $mes, int $anio, ?string $estado = null, ?string $busqueda = null): array {
        $sql = "
            SELECT 
                c.*,
                a.nombre,
                a.apellido,
                a.dni,
                a.telefono,
                ct.nombre as cinturon_nombre,
                ct.color_hex,
                ct.color_texto
            FROM cuotas c
            JOIN alumnos a ON c.id_alumno = a.id
            JOIN cinturones ct ON a.id_cinturon_actual = ct.id
            WHERE c.mes = :mes AND c.anio = :anio
        ";
        $params = [
            'mes'  => $mes,
            'anio' => $anio
        ];

        if (!empty($estado) && in_array($estado, ['pendiente', 'pagado'])) {
            $sql .= " AND c.estado = :estado";
            $params['estado'] = $estado;
        }

        if (!empty($busqueda)) {
            $sql .= " AND (a.nombre LIKE :b1 OR a.apellido LIKE :b2 OR a.dni LIKE :b3)";
            $term = "%{$busqueda}%";
            $params['b1'] = $term;
            $params['b2'] = $term;
            $params['b3'] = $term;
        }

        $sql .= " ORDER BY c.estado DESC, a.apellido ASC, a.nombre ASC";
        return $this->fetchAll($sql, $params);
    }

    /**
     * Busca una cuota por su ID con datos del alumno
     */
    public function findById(int $id): ?array {
        $sql = "
            SELECT 
                c.*,
                a.nombre,
                a.apellido,
                a.dni,
                a.telefono,
                a.email,
                ct.nombre as cinturon_nombre,
                ct.color_hex,
                ct.color_texto
            FROM cuotas c
            JOIN alumnos a ON c.id_alumno = a.id
            JOIN cinturones ct ON a.id_cinturon_actual = ct.id
            WHERE c.id = :id
            LIMIT 1
        ";
        return $this->fetchOne($sql, ['id' => $id]);
    }

    /**
     * Genera automáticamente las cuotas del mes para todos los alumnos activos
     */
    public function generarCuotasMes(int $mes, int $anio, float $montoDefault): int {
        $sql = "
            INSERT IGNORE INTO cuotas (id_alumno, mes, anio, monto, estado)
            SELECT id, :mes, :anio, :monto, 'pendiente'
            FROM alumnos
            WHERE estado = 'activo'
        ";
        $stmt = $this->query($sql, [
            'mes'   => $mes,
            'anio'  => $anio,
            'monto' => $montoDefault
        ]);

        return $stmt->rowCount();
    }

    /**
     * Registra el pago de una cuota
     */
    public function registrarPago(int $idCuota, string $metodoPago, string $fechaPago, ?string $observaciones = null): bool {
        $sql = "
            UPDATE cuotas SET
                estado = 'pagado',
                metodo_pago = :metodo_pago,
                fecha_pago = :fecha_pago,
                observaciones = :observaciones
            WHERE id = :id
        ";
        $this->query($sql, [
            'id'            => $idCuota,
            'metodo_pago'   => $metodoPago,
            'fecha_pago'    => $fechaPago,
            'observaciones' => $observaciones
        ]);
        return true;
    }

    /**
     * Anula el pago de una cuota devolviéndola al estado 'pendiente'
     */
    public function anularPago(int $idCuota): bool {
        $sql = "
            UPDATE cuotas SET
                estado = 'pendiente',
                metodo_pago = NULL,
                fecha_pago = NULL
            WHERE id = :id
        ";
        $this->query($sql, ['id' => $idCuota]);
        return true;
    }

    /**
     * Obtiene los totales financieros para el mes y año seleccionados
     */
    public function getTotalesMes(int $mes, int $anio): array {
        $sql = "
            SELECT 
                COUNT(*) as total_cuotas,
                COUNT(CASE WHEN estado = 'pagado' THEN 1 END) as cantidad_pagadas,
                COUNT(CASE WHEN estado = 'pendiente' THEN 1 END) as cantidad_pendientes,
                COALESCE(SUM(CASE WHEN estado = 'pagado' THEN monto END), 0) as total_recaudado,
                COALESCE(SUM(CASE WHEN estado = 'pendiente' THEN monto END), 0) as total_pendiente
            FROM cuotas
            WHERE mes = :mes AND anio = :anio
        ";
        $result = $this->fetchOne($sql, ['mes' => $mes, 'anio' => $anio]);
        return $result ?: [
            'total_cuotas'        => 0,
            'cantidad_pagadas'    => 0,
            'cantidad_pendientes' => 0,
            'total_recaudado'     => 0,
            'total_pendiente'     => 0
        ];
    }
}
