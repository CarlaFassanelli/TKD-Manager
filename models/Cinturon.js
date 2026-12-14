const db = require('../config/db');

class Cinturon {
    static async getAll() {
        const [rows] = await db.query('SELECT * FROM cinturones ORDER BY orden ASC');
        return rows;
    }

    static async findById(id) {
        const [rows] = await db.query('SELECT * FROM cinturones WHERE id = ? LIMIT 1', [id]);
        return rows[0] || null;
    }

    static async getHistorialAlumno(idAlumno) {
        const sql = `
            SELECT h.*, c.nombre as cinturon_nombre, c.orden, c.color_hex, c.color_texto
            FROM historial_cinturones h
            JOIN cinturones c ON h.id_cinturon = c.id
            WHERE h.id_alumno = ?
            ORDER BY h.fecha_graduacion DESC, h.id DESC
        `;
        const [rows] = await db.query(sql, [idAlumno]);
        return rows;
    }

    static async registrarGraduacion(idAlumno, idCinturon, fechaGraduacion, observaciones = null) {
        const sql = `
            INSERT INTO historial_cinturones (id_alumno, id_cinturon, fecha_graduacion, observaciones)
            VALUES (?, ?, ?, ?)
        `;
        const [result] = await db.query(sql, [idAlumno, idCinturon, fechaGraduacion, observaciones]);
        return result.insertId;
    }
}

module.exports = Cinturon;
