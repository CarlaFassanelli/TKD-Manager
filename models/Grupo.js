const db = require('../config/db');

class Grupo {
    static async getAll(busqueda = null, estado = null) {
        let sql = `
            SELECT g.*, COUNT(i.id) as total_alumnos
            FROM grupos g
            LEFT JOIN inscripciones i ON g.id = i.id_grupo
            WHERE 1=1
        `;
        const params = [];

        if (estado && ['activo', 'inactivo'].includes(estado)) {
            sql += ' AND g.estado = ?';
            params.push(estado);
        }

        if (busqueda && busqueda.trim()) {
            sql += ' AND (g.nombre LIKE ? OR g.dias_horarios LIKE ? OR g.descripcion LIKE ?)';
            const termino = `%${busqueda.trim()}%`;
            params.push(termino, termino, termino);
        }

        sql += ' GROUP BY g.id ORDER BY g.nombre ASC';
        const [rows] = await db.query(sql, params);
        return rows;
    }

    static async findById(id) {
        const sql = `
            SELECT g.*, COUNT(i.id) as total_alumnos
            FROM grupos g
            LEFT JOIN inscripciones i ON g.id = i.id_grupo
            WHERE g.id = ?
            GROUP BY g.id
            LIMIT 1
        `;
        const [rows] = await db.query(sql, [id]);
        return rows[0] || null;
    }

    static async crear(data) {
        const sql = `
            INSERT INTO grupos (nombre, dias_horarios, descripcion, estado)
            VALUES (?, ?, ?, ?)
        `;
        const [result] = await db.query(sql, [
            data.nombre,
            data.dias_horarios,
            data.descripcion || null,
            data.estado || 'activo'
        ]);
        return result.insertId;
    }

    static async actualizar(id, data) {
        const sql = `
            UPDATE grupos SET
                nombre = ?,
                dias_horarios = ?,
                descripcion = ?,
                estado = ?
            WHERE id = ?
        `;
        await db.query(sql, [
            data.nombre,
            data.dias_horarios,
            data.descripcion || null,
            data.estado || 'activo',
            id
        ]);
        return true;
    }

    static async eliminar(id) {
        await db.query('DELETE FROM grupos WHERE id = ?', [id]);
        return true;
    }

    static async getAlumnosInscritos(idGrupo) {
        const sql = `
            SELECT a.*, c.nombre as cinturon_nombre, c.color_hex, c.color_texto, i.fecha_inscripcion
            FROM inscripciones i
            JOIN alumnos a ON i.id_alumno = a.id
            JOIN cinturones c ON a.id_cinturon_actual = c.id
            WHERE i.id_grupo = ?
            ORDER BY a.apellido ASC, a.nombre ASC
        `;
        const [rows] = await db.query(sql, [idGrupo]);
        return rows;
    }

    static async getAlumnosDisponibles(idGrupo) {
        const sql = `
            SELECT a.*, c.nombre as cinturon_nombre, c.color_hex, c.color_texto
            FROM alumnos a
            JOIN cinturones c ON a.id_cinturon_actual = c.id
            WHERE a.estado = 'activo'
            AND a.id NOT IN (SELECT id_alumno FROM inscripciones WHERE id_grupo = ?)
            ORDER BY a.apellido ASC, a.nombre ASC
        `;
        const [rows] = await db.query(sql, [idGrupo]);
        return rows;
    }

    static async asignarAlumno(idGrupo, idAlumno) {
        const sql = `
            INSERT IGNORE INTO inscripciones (id_alumno, id_grupo, fecha_inscripcion)
            VALUES (?, ?, CURRENT_DATE)
        `;
        await db.query(sql, [idAlumno, idGrupo]);
        return true;
    }

    static async desasignarAlumno(idGrupo, idAlumno) {
        const sql = 'DELETE FROM inscripciones WHERE id_grupo = ? AND id_alumno = ?';
        await db.query(sql, [idGrupo, idAlumno]);
        return true;
    }

    static async getGruposAlumno(idAlumno) {
        const sql = `
            SELECT g.*, i.fecha_inscripcion
            FROM inscripciones i
            JOIN grupos g ON i.id_grupo = g.id
            WHERE i.id_alumno = ?
            ORDER BY g.nombre ASC
        `;
        const [rows] = await db.query(sql, [idAlumno]);
        return rows;
    }
}

module.exports = Grupo;
