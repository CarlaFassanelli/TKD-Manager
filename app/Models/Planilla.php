<?php
/**
 * TKD Manager — Modelo Planilla (Entrega de planillas de examen/torneo)
 * Práctica Profesional 3
 */

namespace App\Models;

use App\Core\Model;

class Planilla extends Model {
    /**
     * Obtiene todo el historial de entregas de planillas con datos del alumno
     */
    public function getAll(): array {
        $sql = "
            SELECT ep.*, a.nombre, a.apellido, a.dni
            FROM entregas_planillas ep
            JOIN alumnos a ON ep.id_alumno = a.id
            ORDER BY ep.fecha_entrega DESC, ep.id DESC
        ";
        return $this->fetchAll($sql);
    }

    /**
     * Registra la entrega de una planilla a un alumno
     */
    public function registrar(int $idAlumno, string $tipo, string $fechaEntrega): int {
        $sql = "
            INSERT INTO entregas_planillas (id_alumno, tipo, fecha_entrega)
            VALUES (:id_alumno, :tipo, :fecha_entrega)
        ";
        $this->query($sql, [
            'id_alumno'     => $idAlumno,
            'tipo'          => $tipo,
            'fecha_entrega' => $fechaEntrega
        ]);
        return (int)$this->lastInsertId();
    }

    /**
     * Verifica si ya existe un registro duplicado (mismo alumno, tipo y fecha)
     */
    public function existeRegistro(int $idAlumno, string $tipo, string $fechaEntrega): bool {
        $sql = "
            SELECT COUNT(*) as total
            FROM entregas_planillas
            WHERE id_alumno = :id_alumno AND tipo = :tipo AND fecha_entrega = :fecha_entrega
        ";
        $result = $this->fetchOne($sql, [
            'id_alumno'     => $idAlumno,
            'tipo'          => $tipo,
            'fecha_entrega' => $fechaEntrega
        ]);
        return ($result && (int)$result['total'] > 0);
    }

    /**
     * Elimina un registro de entrega por su ID
     */
    public function eliminar(int $id): bool {
        $sql = "DELETE FROM entregas_planillas WHERE id = :id";
        $this->query($sql, ['id' => $id]);
        return true;
    }

    /**
     * Busca un registro por su ID
     */
    public function findById(int $id): ?array {
        $sql = "SELECT * FROM entregas_planillas WHERE id = :id LIMIT 1";
        return $this->fetchOne($sql, ['id' => $id]);
    }
}
