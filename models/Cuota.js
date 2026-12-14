const db = require('../config/db');

class Cuota {
    static async getAll(mes, anio, estado = null, busqueda = null) {
        let sql = `
            SELECT
                c.*,
                a.nombre,
                a.apellido,
                a.dni,
                a.telefono,
                ct.nombre as cinturon_nombre,
                ct.color_hex,
                ct.color_texto
            FROM cuotas c
            JOIN alumnos a ON c.id_alumno = a.id
            JOIN cinturones ct ON a.id_cinturon_actual = ct.id
            WHERE c.mes = ? AND c.anio = ?
        `;
        const params = [mes, anio];

        if (estado && ['pendiente', 'pagado', 'vencido'].includes(estado)) {
            sql += ' AND c.estado = ?';
            params.push(estado);
        }

        if (busqueda && busqueda.trim()) {
            sql += ' AND (a.nombre LIKE ? OR a.apellido LIKE ? OR a.dni LIKE ?)';
            const term = `%${busqueda.trim()}%`;
            params.push(term, term, term);
        }

        sql += ' ORDER BY c.estado DESC, a.apellido ASC, a.nombre ASC';
        const [rows] = await db.query(sql, params);
        return rows;
    }

    static async findById(id) {
        const sql = `
            SELECT
                c.*,
                a.nombre,
                a.apellido,
                a.dni,
                a.telefono,
                a.email,
                ct.nombre as cinturon_nombre,
                ct.color_hex,
                ct.color_texto
            FROM cuotas c
            JOIN alumnos a ON c.id_alumno = a.id
            JOIN cinturones ct ON a.id_cinturon_actual = ct.id
            WHERE c.id = ?
            LIMIT 1
        `;
        const [rows] = await db.query(sql, [id]);
        return rows[0] || null;
    }

    static async generarCuotasMes(mes, anio, montoDefault) {
        const sql = `
            INSERT IGNORE INTO cuotas (id_alumno, mes, anio, monto, estado)
            SELECT id, ?, ?, ?, 'pendiente'
            FROM alumnos
            WHERE estado = 'activo'
        `;
        const [result] = await db.query(sql, [mes, anio, montoDefault]);
        return result.affectedRows;
    }

    static async registrarPago(idCuota, metodoPago, fechaPago, observaciones = null) {
        const sql = `
            UPDATE cuotas SET
                estado = 'pagado',
                metodo_pago = ?,
                fecha_pago = ?,
                observaciones = ?
            WHERE id = ?
        `;
        await db.query(sql, [metodoPago, fechaPago, observaciones || null, idCuota]);
        return true;
    }

    static async anularPago(idCuota) {
        const sql = `
            UPDATE cuotas SET
                estado = 'pendiente',
                metodo_pago = NULL,
                fecha_pago = NULL
            WHERE id = ?
        `;
        await db.query(sql, [idCuota]);
        return true;
    }

    static async getTotalesMes(mes, anio) {
        const sql = `
            SELECT
                COUNT(*) as total_cuotas,
                COUNT(CASE WHEN estado = 'pagado' THEN 1 END) as cantidad_pagadas,
                COUNT(CASE WHEN estado != 'pagado' THEN 1 END) as cantidad_pendientes,
                COALESCE(SUM(CASE WHEN estado = 'pagado' THEN monto END), 0) as total_recaudado,
                COALESCE(SUM(CASE WHEN estado != 'pagado' THEN monto END), 0) as total_pendiente
            FROM cuotas
            WHERE mes = ? AND anio = ?
        `;
        const [rows] = await db.query(sql, [mes, anio]);
        return rows[0] || {
            total_cuotas: 0,
            cantidad_pagadas: 0,
            cantidad_pendientes: 0,
            total_recaudado: 0,
            total_pendiente: 0
        };
    }

    static async getCuotasAlumno(idAlumno) {
        const sql = `
            SELECT c.*
            FROM cuotas c
            WHERE c.id_alumno = ?
            ORDER BY c.anio DESC, c.mes DESC
        `;
        const [rows] = await db.query(sql, [idAlumno]);
        return rows;
    }
}

module.exports = Cuota;
