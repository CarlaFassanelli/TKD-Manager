const db = require('../config/db');
const Cinturon = require('./Cinturon');
const { getTodayLocal } = require('../utils/helpers');

class Alumno {
    static async getAll(busqueda = null, estado = null) {
        let sql = `
            SELECT a.*, c.nombre as cinturon_nombre, c.color_hex, c.color_texto, c.orden as cinturon_orden
            FROM alumnos a
            JOIN cinturones c ON a.id_cinturon_actual = c.id
            WHERE 1=1
        `;
        const params = [];

        if (estado && ['activo', 'inactivo'].includes(estado)) {
            sql += ' AND a.estado = ?';
            params.push(estado);
        }

        if (busqueda && busqueda.trim()) {
            sql += ' AND (a.nombre LIKE ? OR a.apellido LIKE ? OR a.dni LIKE ? OR a.telefono LIKE ?)';
            const termino = `%${busqueda.trim()}%`;
            params.push(termino, termino, termino, termino);
        }

        sql += ' ORDER BY a.apellido ASC, a.nombre ASC';
        const [rows] = await db.query(sql, params);
        return rows;
    }

    static async findById(id) {
        const sql = `
            SELECT a.*, c.nombre as cinturon_nombre, c.color_hex, c.color_texto, c.orden as cinturon_orden
            FROM alumnos a
            JOIN cinturones c ON a.id_cinturon_actual = c.id
            WHERE a.id = ?
            LIMIT 1
        `;
        const [rows] = await db.query(sql, [id]);
        return rows[0] || null;
    }

    static async findByDni(dni, excludeId = null) {
        let sql = 'SELECT id, nombre, apellido, dni FROM alumnos WHERE dni = ?';
        const params = [dni];

        if (excludeId !== null && excludeId !== undefined) {
            sql += ' AND id != ?';
            params.push(excludeId);
        }

        sql += ' LIMIT 1';
        const [rows] = await db.query(sql, params);
        return rows[0] || null;
    }

    static async crear(data) {
        const fechaIngreso = data.fecha_ingreso || getTodayLocal();
        const sql = `
            INSERT INTO alumnos (nombre, apellido, dni, fecha_nacimiento, telefono, email, fecha_ingreso, id_cinturon_actual, estado, observaciones)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        `;
        const [result] = await db.query(sql, [
            data.nombre,
            data.apellido,
            data.dni,
            data.fecha_nacimiento || null,
            data.telefono || null,
            data.email || null,
            fechaIngreso,
            data.id_cinturon_actual,
            data.estado || 'activo',
            data.observaciones || null
        ]);

        const nuevoId = result.insertId;

        await Cinturon.registrarGraduacion(
            nuevoId,
            data.id_cinturon_actual,
            fechaIngreso,
            'Cinturón inicial al momento de ingreso.'
        );

        return nuevoId;
    }

    /**
     * Crea automáticamente una ficha básica de alumno al registrarse o iniciar sesión
     * como rol 'alumno' sin ficha previa vinculada.
     */
    static async crearFichaAutomatica(nombreCompleto, email, dniOpcional = null) {
        const partes = (nombreCompleto || 'Alumno').trim().split(/\s+/);
        const primerNombre = partes[0] || 'Alumno';
        const apellido = partes.slice(1).join(' ') || 'Alumno';

        let dni = (dniOpcional || '').trim();
        if (!dni) {
            // Generar DNI temporal único evitando colisiones
            for (let intento = 0; intento < 5; intento++) {
                const candidato = 'ALU-' + Math.floor(100000 + Math.random() * 900000);
                const existente = await this.findByDni(candidato);
                if (!existente) {
                    dni = candidato;
                    break;
                }
            }
            if (!dni) {
                dni = 'ALU-' + Date.now().toString().slice(-8);
            }
        }

        return this.crear({
            nombre: primerNombre,
            apellido,
            dni,
            email: email || null,
            id_cinturon_actual: 1,
            fecha_ingreso: getTodayLocal(),
            estado: 'activo'
        });
    }

    static async actualizar(id, data) {
        const sql = `
            UPDATE alumnos SET
                nombre = ?,
                apellido = ?,
                dni = ?,
                fecha_nacimiento = ?,
                telefono = ?,
                email = ?,
                fecha_ingreso = ?,
                estado = ?,
                observaciones = ?
            WHERE id = ?
        `;
        await db.query(sql, [
            data.nombre,
            data.apellido,
            data.dni,
            data.fecha_nacimiento || null,
            data.telefono || null,
            data.email || null,
            data.fecha_ingreso || getTodayLocal(),
            data.estado || 'activo',
            data.observaciones || null,
            id
        ]);
        return true;
    }

    static async graduar(idAlumno, idNuevoCinturon, fechaGraduacion, observaciones = null) {
        await db.query('UPDATE alumnos SET id_cinturon_actual = ? WHERE id = ?', [idNuevoCinturon, idAlumno]);
        await Cinturon.registrarGraduacion(idAlumno, idNuevoCinturon, fechaGraduacion, observaciones);
        return true;
    }

    static async eliminar(id) {
        await db.query('DELETE FROM alumnos WHERE id = ?', [id]);
        return true;
    }
}

module.exports = Alumno;
