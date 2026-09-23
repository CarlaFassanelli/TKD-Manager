<?php
/**
 * TKD Manager — Modelo Grupo e Inscripciones
 * Práctica Profesional 3
 */

namespace App\Models;

use App\Core\Model;

class Grupo extends Model {
    /**
     * Obtiene todos los grupos con el conteo de alumnos inscritos
     */
    public function getAll(?string $busqueda = null, ?string $estado = null): array {
        $sql = "
            SELECT g.*, COUNT(i.id) as total_alumnos
            FROM grupos g
            LEFT JOIN inscripciones i ON g.id = i.id_grupo
            WHERE 1=1
        ";
        $params = [];

        if (!empty($estado) && in_array($estado, ['activo', 'inactivo'])) {
            $sql .= " AND g.estado = :estado";
            $params['estado'] = $estado;
        }

        if (!empty($busqueda)) {
            $sql .= " AND (g.nombre LIKE :b1 OR g.dias_horarios LIKE :b2 OR g.descripcion LIKE :b3)";
            $termino = "%{$busqueda}%";
            $params['b1'] = $termino;
            $params['b2'] = $termino;
            $params['b3'] = $termino;
        }

        $sql .= " GROUP BY g.id ORDER BY g.nombre ASC";
        return $this->fetchAll($sql, $params);
    }

    /**
     * Busca un grupo por su ID
     */
    public function findById(int $id): ?array {
        $sql = "
            SELECT g.*, COUNT(i.id) as total_alumnos
            FROM grupos g
            LEFT JOIN inscripciones i ON g.id = i.id_grupo
            WHERE g.id = :id
            GROUP BY g.id
            LIMIT 1
        ";
        return $this->fetchOne($sql, ['id' => $id]);
    }

    /**
     * Crea un nuevo grupo de clase
     */
    public function crear(array $data): int {
        $sql = "
            INSERT INTO grupos (nombre, dias_horarios, descripcion, estado)
            VALUES (:nombre, :dias_horarios, :descripcion, :estado)
        ";
        $this->query($sql, [
            'nombre'        => $data['nombre'],
            'dias_horarios' => $data['dias_horarios'],
            'descripcion'   => !empty($data['descripcion']) ? $data['descripcion'] : null,
            'estado'        => $data['estado'] ?? 'activo'
        ]);
        return (int)$this->lastInsertId();
    }

    /**
     * Actualiza los datos de un grupo
     */
    public function actualizar(int $id, array $data): bool {
        $sql = "
            UPDATE grupos SET
                nombre = :nombre,
                dias_horarios = :dias_horarios,
                descripcion = :descripcion,
                estado = :estado
            WHERE id = :id
        ";
        $this->query($sql, [
            'id'            => $id,
            'nombre'        => $data['nombre'],
            'dias_horarios' => $data['dias_horarios'],
            'descripcion'   => !empty($data['descripcion']) ? $data['descripcion'] : null,
            'estado'        => $data['estado'] ?? 'activo'
        ]);
        return true;
    }

    /**
     * Elimina un grupo
     */
    public function eliminar(int $id): bool {
        $sql = "DELETE FROM grupos WHERE id = :id";
        $this->query($sql, ['id' => $id]);
        return true;
    }

    /**
     * Obtiene los alumnos inscritos en un grupo determinado
     */
    public function getAlumnosInscritos(int $idGrupo): array {
        $sql = "
            SELECT a.*, c.nombre as cinturon_nombre, c.color_hex, c.color_texto, i.fecha_inscripcion
            FROM inscripciones i
            JOIN alumnos a ON i.id_alumno = a.id
            JOIN cinturones c ON a.id_cinturon_actual = c.id
            WHERE i.id_grupo = :id_grupo
            ORDER BY a.apellido ASC, a.nombre ASC
        ";
        return $this->fetchAll($sql, ['id_grupo' => $idGrupo]);
    }

    /**
     * Obtiene los alumnos activos disponibles que NO están en este grupo
     */
    public function getAlumnosDisponibles(int $idGrupo): array {
        $sql = "
            SELECT a.*, c.nombre as cinturon_nombre, c.color_hex, c.color_texto
            FROM alumnos a
            JOIN cinturones c ON a.id_cinturon_actual = c.id
            WHERE a.estado = 'activo'
            AND a.id NOT IN (SELECT id_alumno FROM inscripciones WHERE id_grupo = :id_grupo)
            ORDER BY a.apellido ASC, a.nombre ASC
        ";
        return $this->fetchAll($sql, ['id_grupo' => $idGrupo]);
    }

    /**
     * Inscribe un alumno a un grupo
     */
    public function asignarAlumno(int $idGrupo, int $idAlumno): bool {
        $sql = "
            INSERT IGNORE INTO inscripciones (id_alumno, id_grupo, fecha_inscripcion)
            VALUES (:id_alumno, :id_grupo, CURRENT_DATE)
        ";
        $this->query($sql, [
            'id_alumno' => $idAlumno,
            'id_grupo'  => $idGrupo
        ]);
        return true;
    }

    /**
     * Desasigna a un alumno de un grupo
     */
    public function desasignarAlumno(int $idGrupo, int $idAlumno): bool {
        $sql = "DELETE FROM inscripciones WHERE id_grupo = :id_grupo AND id_alumno = :id_alumno";
        $this->query($sql, [
            'id_grupo'  => $idGrupo,
            'id_alumno' => $idAlumno
        ]);
        return true;
    }
}
