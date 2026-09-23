<?php
/**
 * TKD Manager — Modelo Usuario
 * Práctica Profesional 3
 */

namespace App\Models;

use App\Core\Model;

class Usuario extends Model {
    /**
     * Busca un usuario por su correo electrónico
     */
    public function findByEmail(string $email): ?array {
        $sql = "SELECT * FROM usuarios WHERE email = :email LIMIT 1";
        return $this->fetchOne($sql, ['email' => $email]);
    }

    /**
     * Busca un usuario por su ID
     */
    public function findById(int $id): ?array {
        $sql = "SELECT id, nombre, email, rol, creado_en FROM usuarios WHERE id = :id LIMIT 1";
        return $this->fetchOne($sql, ['id' => $id]);
    }

    /**
     * Verifica la contraseña usando password_verify
     */
    public function verificarPassword(string $passwordPlana, string $passwordHash): bool {
        return password_verify($passwordPlana, $passwordHash);
    }

    /**
     * Registra un nuevo usuario directamente
     */
    public function crear(string $nombre, string $email, string $passwordPlana, string $rol = 'profesor'): int {
        $hash = password_hash($passwordPlana, PASSWORD_BCRYPT);
        $sql = "
            INSERT INTO usuarios (nombre, email, password_hash, rol) 
            VALUES (:nombre, :email, :password_hash, :rol)
        ";
        $this->query($sql, [
            'nombre'        => $nombre,
            'email'         => $email,
            'password_hash' => $hash,
            'rol'           => $rol
        ]);
        return (int)$this->lastInsertId();
    }
}
