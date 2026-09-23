<?php
/**
 * TKD Manager — Modelo Cinturón e Historial
 * Práctica Profesional 3
 */

namespace App\Models;

use App\Core\Model;

class Cinturon extends Model {
    /**
     * Obtiene todos los cinturones ordenados por jerarquía
     */
    public function getAll(): array {
        $sql = "SELECT * FROM cinturones ORDER BY orden ASC";
        return $this->fetchAll($sql);
    }

    /**
     * Busca un cinturón por su ID
     */
    public function findById(int $id): ?array {
        $sql = "SELECT * FROM cinturones WHERE id = :id LIMIT 1";
        return $this->fetchOne($sql, ['id' => $id]);
    }

    /**
     * Obtiene el historial cronológico de graduaciones de un alumno
     */
    public function getHistorialAlumno(int $idAlumno): array {
        $sql = "
            SELECT h.*, c.nombre as cinturon_nombre, c.orden, c.color_hex, c.color_texto
            FROM historial_cinturones h
            JOIN cinturones c ON h.id_cinturon = c.id
            WHERE h.id_alumno = :id_alumno
            ORDER BY h.fecha_graduacion DESC, h.id DESC
        ";
        return $this->fetchAll($sql, ['id_alumno' => $idAlumno]);
    }

    /**
     * Registra una graduación en el historial
     */
    public function registrarGraduacion(int $idAlumno, int $idCinturon, string $fechaGraduacion, ?string $observaciones = null): int {
        $sql = "
            INSERT INTO historial_cinturones (id_alumno, id_cinturon, fecha_graduacion, observaciones)
            VALUES (:id_alumno, :id_cinturon, :fecha_graduacion, :observaciones)
        ";
        $this->query($sql, [
            'id_alumno'         => $idAlumno,
            'id_cinturon'       => $idCinturon,
            'fecha_graduacion'  => $fechaGraduacion,
            'observaciones'     => $observaciones
        ]);
        return (int)$this->lastInsertId();
    }
}
