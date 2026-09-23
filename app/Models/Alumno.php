<?php
/**
 * TKD Manager — Modelo Alumno
 * Práctica Profesional 3
 */

namespace App\Models;

use App\Core\Model;

class Alumno extends Model {
    /**
     * Obtiene todos los alumnos con información de su cinturón actual
     */
    public function getAll(?string $busqueda = null, ?string $estado = null): array {
        $sql = "
            SELECT a.*, c.nombre as cinturon_nombre, c.color_hex, c.color_texto, c.orden as cinturon_orden
            FROM alumnos a
            JOIN cinturones c ON a.id_cinturon_actual = c.id
            WHERE 1=1
        ";
        $params = [];

        if (!empty($estado) && in_array($estado, ['activo', 'inactivo'])) {
            $sql .= " AND a.estado = :estado";
            $params['estado'] = $estado;
        }

        if (!empty($busqueda)) {
            $sql .= " AND (a.nombre LIKE :b1 OR a.apellido LIKE :b2 OR a.dni LIKE :b3 OR a.telefono LIKE :b4)";
            $termino = "%{$busqueda}%";
            $params['b1'] = $termino;
            $params['b2'] = $termino;
            $params['b3'] = $termino;
            $params['b4'] = $termino;
        }

        $sql .= " ORDER BY a.apellido ASC, a.nombre ASC";
        return $this->fetchAll($sql, $params);
    }

    /**
     * Busca un alumno por su ID
     */
    public function findById(int $id): ?array {
        $sql = "
            SELECT a.*, c.nombre as cinturon_nombre, c.color_hex, c.color_texto, c.orden as cinturon_orden
            FROM alumnos a
            JOIN cinturones c ON a.id_cinturon_actual = c.id
            WHERE a.id = :id
            LIMIT 1
        ";
        return $this->fetchOne($sql, ['id' => $id]);
    }

    /**
     * Verifica si ya existe un DNI registrado (excluyendo opcionalmente un ID)
     */
    public function findByDni(string $dni, ?int $excludeId = null): ?array {
        $sql = "SELECT id, nombre, apellido, dni FROM alumnos WHERE dni = :dni";
        $params = ['dni' => $dni];

        if ($excludeId !== null) {
            $sql .= " AND id != :exclude_id";
            $params['exclude_id'] = $excludeId;
        }

        $sql .= " LIMIT 1";
        return $this->fetchOne($sql, $params);
    }

    /**
     * Crea un nuevo alumno y registra su primer cinturón en el historial
     */
    public function crear(array $data): int {
        $sql = "
            INSERT INTO alumnos (nombre, apellido, dni, fecha_nacimiento, telefono, email, fecha_ingreso, id_cinturon_actual, estado, observaciones)
            VALUES (:nombre, :apellido, :dni, :fecha_nacimiento, :telefono, :email, :fecha_ingreso, :id_cinturon_actual, :estado, :observaciones)
        ";
        $this->query($sql, [
            'nombre'             => $data['nombre'],
            'apellido'           => $data['apellido'],
            'dni'                => $data['dni'],
            'fecha_nacimiento'   => !empty($data['fecha_nacimiento']) ? $data['fecha_nacimiento'] : null,
            'telefono'           => !empty($data['telefono']) ? $data['telefono'] : null,
            'email'              => !empty($data['email']) ? $data['email'] : null,
            'fecha_ingreso'      => !empty($data['fecha_ingreso']) ? $data['fecha_ingreso'] : date('Y-m-d'),
            'id_cinturon_actual' => $data['id_cinturon_actual'],
            'estado'             => $data['estado'] ?? 'activo',
            'observaciones'      => !empty($data['observaciones']) ? $data['observaciones'] : null
        ]);

        $nuevoId = (int)$this->lastInsertId();

        // Registrar en historial de cinturones
        $cinturonModel = new Cinturon();
        $cinturonModel->registrarGraduacion(
            $nuevoId,
            (int)$data['id_cinturon_actual'],
            !empty($data['fecha_ingreso']) ? $data['fecha_ingreso'] : date('Y-m-d'),
            'Cinturón inicial al momento de ingreso.'
        );

        return $nuevoId;
    }

    /**
     * Actualiza los datos de un alumno
     */
    public function actualizar(int $id, array $data): bool {
        $sql = "
            UPDATE alumnos SET
                nombre = :nombre,
                apellido = :apellido,
                dni = :dni,
                fecha_nacimiento = :fecha_nacimiento,
                telefono = :telefono,
                email = :email,
                fecha_ingreso = :fecha_ingreso,
                estado = :estado,
                observaciones = :observaciones
            WHERE id = :id
        ";
        $this->query($sql, [
            'id'               => $id,
            'nombre'           => $data['nombre'],
            'apellido'         => $data['apellido'],
            'dni'              => $data['dni'],
            'fecha_nacimiento' => !empty($data['fecha_nacimiento']) ? $data['fecha_nacimiento'] : null,
            'telefono'         => !empty($data['telefono']) ? $data['telefono'] : null,
            'email'            => !empty($data['email']) ? $data['email'] : null,
            'fecha_ingreso'    => !empty($data['fecha_ingreso']) ? $data['fecha_ingreso'] : date('Y-m-d'),
            'estado'           => $data['estado'] ?? 'activo',
            'observaciones'    => !empty($data['observaciones']) ? $data['observaciones'] : null
        ]);
        return true;
    }

    /**
     * Promueve de cinturón al alumno y guarda el evento en el historial
     */
    public function graduar(int $idAlumno, int $idNuevoCinturon, string $fechaGraduacion, ?string $observaciones = null): bool {
        // Actualizar cinturón actual
        $sql = "UPDATE alumnos SET id_cinturon_actual = :id_cinturon WHERE id = :id";
        $this->query($sql, [
            'id_cinturon' => $idNuevoCinturon,
            'id'          => $idAlumno
        ]);

        // Registrar en historial
        $cinturonModel = new Cinturon();
        $cinturonModel->registrarGraduacion($idAlumno, $idNuevoCinturon, $fechaGraduacion, $observaciones);

        return true;
    }

    /**
     * Elimina un alumno del sistema
     */
    public function eliminar(int $id): bool {
        $sql = "DELETE FROM alumnos WHERE id = :id";
        $this->query($sql, ['id' => $id]);
        return true;
    }
}
