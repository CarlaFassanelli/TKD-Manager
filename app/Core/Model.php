<?php
/**
 * TKD Manager — Modelo Base
 * Práctica Profesional 3
 */

namespace App\Core;

use PDO;
use Database;

abstract class Model {
    protected PDO $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    /**
     * Ejecuta una consulta preparada con parámetros
     */
    protected function query(string $sql, array $params = []): \PDOStatement {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    /**
     * Retorna todos los registros de una consulta
     */
    protected function fetchAll(string $sql, array $params = []): array {
        return $this->query($sql, $params)->fetchAll();
    }

    /**
     * Retorna un único registro
     */
    protected function fetchOne(string $sql, array $params = []): ?array {
        $result = $this->query($sql, $params)->fetch();
        return $result ?: null;
    }

    /**
     * Retorna el último ID insertado
     */
    protected function lastInsertId(): string {
        return $this->db->lastInsertId();
    }
}
