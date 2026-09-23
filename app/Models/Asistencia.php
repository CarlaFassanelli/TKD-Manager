<?php
/**
 * TKD Manager — Modelo Asistencia
 * Práctica Profesional 3
 */

namespace App\Models;

use App\Core\Model;

class Asistencia extends Model {
    /**
     * Obtiene los alumnos de un grupo con el estado de asistencia para una fecha determinada
     */
    public function getPlanillaAsistencia(int $idGrupo, string $fecha): array {
        $sql = "
            SELECT 
                a.id as id_alumno,
                a.nombre,
                a.apellido,
                a.dni,
                c.nombre as cinturon_nombre,
                c.color_hex,
                c.color_texto,
                COALESCE(ast.estado, 'presente') as estado_asistencia,
                ast.observaciones as asistencia_observaciones,
                CASE WHEN ast.id IS NOT NULL THEN 1 ELSE 0 END as ya_registrado
            FROM inscripciones i
            JOIN alumnos a ON i.id_alumno = a.id
            JOIN cinturones c ON a.id_cinturon_actual = c.id
            LEFT JOIN asistencias ast ON ast.id_grupo = i.id_grupo 
                                      AND ast.id_alumno = a.id 
                                      AND ast.fecha = :fecha
            WHERE i.id_grupo = :id_grupo AND a.estado = 'activo'
            ORDER BY a.apellido ASC, a.nombre ASC
        ";
        return $this->fetchAll($sql, [
            'id_grupo' => $idGrupo,
            'fecha'    => $fecha
        ]);
    }

    /**
     * Guarda o actualiza las asistencias de un grupo en una fecha (Lote)
     */
    public function guardarLote(int $idGrupo, string $fecha, array $asistencias): bool {
        $sql = "
            INSERT INTO asistencias (id_grupo, id_alumno, fecha, estado, observaciones)
            VALUES (:id_grupo, :id_alumno, :fecha, :estado, :observaciones)
            ON DUPLICATE KEY UPDATE 
                estado = VALUES(estado),
                observaciones = VALUES(observaciones)
        ";

        $stmt = $this->db->prepare($sql);

        foreach ($asistencias as $idAlumno => $datos) {
            $estado = is_array($datos) ? ($datos['estado'] ?? 'presente') : $datos;
            $observaciones = is_array($datos) ? ($datos['observaciones'] ?? null) : null;

            if (!in_array($estado, ['presente', 'ausente', 'justificado'])) {
                $estado = 'presente';
            }

            $stmt->execute([
                'id_grupo'      => $idGrupo,
                'id_alumno'     => (int)$idAlumno,
                'fecha'         => $fecha,
                'estado'        => $estado,
                'observaciones' => $observaciones
            ]);
        }

        return true;
    }

    /**
     * Obtiene el porcentaje de asistencia de cada alumno en un grupo
     */
    public function getEstadisticasAlumnosGrupo(int $idGrupo): array {
        $sql = "
            SELECT 
                a.id as id_alumno,
                a.nombre,
                a.apellido,
                c.nombre as cinturon_nombre,
                c.color_hex,
                c.color_texto,
                COUNT(ast.id) as total_clases,
                COUNT(CASE WHEN ast.estado = 'presente' THEN 1 END) as total_presentes,
                COUNT(CASE WHEN ast.estado = 'ausente' THEN 1 END) as total_ausentes,
                COUNT(CASE WHEN ast.estado = 'justificado' THEN 1 END) as total_justificados,
                CASE 
                    WHEN COUNT(ast.id) > 0 
                    THEN ROUND((COUNT(CASE WHEN ast.estado = 'presente' THEN 1 END) / COUNT(ast.id)) * 100)
                    ELSE 0 
                END as porcentaje_asistencia
            FROM inscripciones i
            JOIN alumnos a ON i.id_alumno = a.id
            JOIN cinturones c ON a.id_cinturon_actual = c.id
            LEFT JOIN asistencias ast ON ast.id_grupo = i.id_grupo AND ast.id_alumno = a.id
            WHERE i.id_grupo = :id_grupo
            GROUP BY a.id
            ORDER BY porcentaje_asistencia DESC, a.apellido ASC
        ";
        return $this->fetchAll($sql, ['id_grupo' => $idGrupo]);
    }

    /**
     * Obtiene las fechas recientes en las que se tomó asistencia en este grupo
     */
    public function getHistorialFechasGrupo(int $idGrupo, int $limit = 10): array {
        $sql = "
            SELECT 
                fecha,
                COUNT(id) as total_evaluados,
                COUNT(CASE WHEN estado = 'presente' THEN 1 END) as presentes,
                COUNT(CASE WHEN estado = 'ausente' THEN 1 END) as ausentes,
                COUNT(CASE WHEN estado = 'justificado' THEN 1 END) as justificados,
                ROUND((COUNT(CASE WHEN estado = 'presente' THEN 1 END) / COUNT(id)) * 100) as porcentaje_dia
            FROM asistencias
            WHERE id_grupo = :id_grupo
            GROUP BY fecha
            ORDER BY fecha DESC
            LIMIT " . (int)$limit;
        
        return $this->fetchAll($sql, ['id_grupo' => $idGrupo]);
    }
}
