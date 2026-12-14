const db = require('../config/db');

class Planilla {
    static async getAll() {
        const sql = `
            SELECT ep.*, a.nombre, a.apellido, a.dni
            FROM entregas_planillas ep
            JOIN alumnos a ON ep.id_alumno = a.id
            ORDER BY ep.fecha_entrega DESC, ep.id DESC
        `;
        const [rows] = await db.query(sql);
        return rows;
    }

    static async registrar(idAlumno, tipo, fechaEntrega) {
        const sql = `
            INSERT INTO entregas_planillas (id_alumno, tipo, fecha_entrega)
            VALUES (?, ?, ?)
        `;
        const [result] = await db.query(sql, [idAlumno, tipo, fechaEntrega]);
        return result.insertId;
    }

    static async existeRegistro(idAlumno, tipo, fechaEntrega) {
        const sql = `
            SELECT COUNT(*) as total
            FROM entregas_planillas
            WHERE id_alumno = ? AND tipo = ? AND fecha_entrega = ?
        `;
        const [rows] = await db.query(sql, [idAlumno, tipo, fechaEntrega]);
        return rows[0] && rows[0].total > 0;
    }

    static async eliminar(id) {
        await db.query('DELETE FROM entregas_planillas WHERE id = ?', [id]);
        return true;
    }

    static async findById(id) {
        const [rows] = await db.query('SELECT * FROM entregas_planillas WHERE id = ? LIMIT 1', [id]);
        return rows[0] || null;
    }

    static async getPlanillasAlumno(idAlumno) {
        const sql = `
            SELECT ep.*
            FROM entregas_planillas ep
            WHERE ep.id_alumno = ?
            ORDER BY ep.fecha_entrega DESC, ep.id DESC
        `;
        const [rows] = await db.query(sql, [idAlumno]);
        return rows;
    }
}

module.exports = Planilla;
