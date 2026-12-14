const db = require('../config/db');

class Asistencia {
    static async getPlanillaAsistencia(idGrupo, fecha) {
        const sql = `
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
                                      AND ast.fecha = ?
            WHERE i.id_grupo = ? AND a.estado = 'activo'
            ORDER BY a.apellido ASC, a.nombre ASC
        `;
        const [rows] = await db.query(sql, [fecha, idGrupo]);
        return rows;
    }

    static async guardarLote(idGrupo, fecha, asistencias) {
        const sql = `
            INSERT INTO asistencias (id_grupo, id_alumno, fecha, estado, observaciones)
            VALUES (?, ?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE
                estado = VALUES(estado),
                observaciones = VALUES(observaciones)
        `;

        // asistencias admite { [idAlumno]: 'presente' } o { [idAlumno]: { estado, observaciones } }
        for (const [idAlumnoKey, datos] of Object.entries(asistencias)) {
            const idAlumno = parseInt(idAlumnoKey, 10);
            if (!Number.isInteger(idAlumno) || idAlumno <= 0) continue;

            let estado = typeof datos === 'object' && datos !== null ? datos.estado : datos;
            const observaciones = typeof datos === 'object' && datos !== null ? datos.observaciones : null;

            if (!['presente', 'ausente', 'justificado'].includes(estado)) {
                estado = 'presente';
            }

            await db.query(sql, [
                idGrupo,
                idAlumno,
                fecha,
                estado,
                observaciones || null
            ]);
        }

        return true;
    }

    static async getEstadisticasAlumnosGrupo(idGrupo) {
        const sql = `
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
            WHERE i.id_grupo = ?
            GROUP BY a.id, a.nombre, a.apellido, c.id, c.nombre, c.color_hex, c.color_texto
            ORDER BY porcentaje_asistencia DESC, a.apellido ASC
        `;
        const [rows] = await db.query(sql, [idGrupo]);
        return rows;
    }

    static async getHistorialFechasGrupo(idGrupo, limit = 10) {
        const sql = `
            SELECT
                fecha,
                COUNT(id) as total_evaluados,
                COUNT(CASE WHEN estado = 'presente' THEN 1 END) as presentes,
                COUNT(CASE WHEN estado = 'ausente' THEN 1 END) as ausentes,
                COUNT(CASE WHEN estado = 'justificado' THEN 1 END) as justificados,
                ROUND((COUNT(CASE WHEN estado = 'presente' THEN 1 END) / COUNT(id)) * 100) as porcentaje_dia
            FROM asistencias
            WHERE id_grupo = ?
            GROUP BY fecha
            ORDER BY fecha DESC
            LIMIT ?
        `;
        const [rows] = await db.query(sql, [idGrupo, parseInt(limit, 10)]);
        return rows;
    }

    static async getAsistenciasAlumno(idAlumno, limit = 50) {
        const sql = `
            SELECT ast.*, g.nombre as grupo_nombre
            FROM asistencias ast
            JOIN grupos g ON ast.id_grupo = g.id
            WHERE ast.id_alumno = ?
            ORDER BY ast.fecha DESC
            LIMIT ?
        `;
        const [rows] = await db.query(sql, [idAlumno, parseInt(limit, 10)]);
        return rows;
    }

    static async getEstadisticasAlumno(idAlumno) {
        const sql = `
            SELECT
                COUNT(*) as total_clases,
                COUNT(CASE WHEN estado = 'presente' THEN 1 END) as total_presentes,
                COUNT(CASE WHEN estado = 'ausente' THEN 1 END) as total_ausentes,
                COUNT(CASE WHEN estado = 'justificado' THEN 1 END) as total_justificados,
                CASE
                    WHEN COUNT(*) > 0
                    THEN ROUND((COUNT(CASE WHEN estado = 'presente' THEN 1 END) / COUNT(*)) * 100)
                    ELSE 0
                END as porcentaje_asistencia
            FROM asistencias
            WHERE id_alumno = ?
        `;
        const [rows] = await db.query(sql, [idAlumno]);
        return rows[0] || {
            total_clases: 0,
            total_presentes: 0,
            total_ausentes: 0,
            total_justificados: 0,
            porcentaje_asistencia: 0
        };
    }
}

module.exports = Asistencia;
