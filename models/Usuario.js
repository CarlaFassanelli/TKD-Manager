const db = require('../config/db');
const bcrypt = require('bcryptjs');

class Usuario {
    static async findByEmail(email) {
        const [rows] = await db.query('SELECT * FROM usuarios WHERE email = ? LIMIT 1', [email]);
        return rows[0] || null;
    }

    static async findById(id) {
        const [rows] = await db.query('SELECT id, nombre, email, rol, id_alumno, creado_en FROM usuarios WHERE id = ? LIMIT 1', [id]);
        return rows[0] || null;
    }

    static async verificarPassword(passwordPlana, passwordHash) {
        if (!passwordHash) return false;
        // En PHP bcrypt genera prefijo $2y$; bcryptjs soporta $2a$ y $2b$
        const normalizedHash = passwordHash.replace(/^\$2y\$/, '$2a$');
        return bcrypt.compare(passwordPlana, normalizedHash);
    }

    static async crear(nombre, email, passwordPlana, rol = 'profesor', idAlumno = null) {
        const hash = await bcrypt.hash(passwordPlana, 10);
        const [result] = await db.query(
            'INSERT INTO usuarios (nombre, email, password_hash, rol, id_alumno) VALUES (?, ?, ?, ?, ?)',
            [nombre, email, hash, rol, idAlumno]
        );
        return result.insertId;
    }

    static async asociarAlumno(usuarioId, idAlumno) {
        await db.query('UPDATE usuarios SET id_alumno = ? WHERE id = ?', [idAlumno, usuarioId]);
        return true;
    }

    static async findAlumnoByEmail(email) {
        if (!email) return null;
        const [rows] = await db.query('SELECT * FROM alumnos WHERE email = ? LIMIT 1', [email]);
        return rows[0] || null;
    }

    static async findAlumnoByDni(dni) {
        if (!dni) return null;
        const [rows] = await db.query('SELECT * FROM alumnos WHERE dni = ? LIMIT 1', [dni]);
        return rows[0] || null;
    }
}

module.exports = Usuario;
