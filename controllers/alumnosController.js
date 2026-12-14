const Alumno = require('../models/Alumno');
const Cinturon = require('../models/Cinturon');
const { getTodayLocal } = require('../utils/helpers');

class AlumnosController {
    static async index(req, res) {
        const busqueda = (req.query.q || '').trim();
        const estado = (req.query.estado || '').trim();

        try {
            const [alumnos, cinturones] = await Promise.all([
                Alumno.getAll(busqueda || null, estado || null),
                Cinturon.getAll()
            ]);

            res.render('alumnos/index', {
                pageTitle: 'Gestión de Alumnos',
                activeNav: 'alumnos',
                extraJs: ['alumnos.js'],
                alumnos,
                cinturones,
                busqueda,
                estadoFiltro: estado
            });
        } catch (err) {
            console.error('Error fetching alumnos:', err);
            res.render('alumnos/index', {
                pageTitle: 'Gestión de Alumnos',
                activeNav: 'alumnos',
                extraJs: ['alumnos.js'],
                alumnos: [],
                cinturones: [],
                busqueda,
                estadoFiltro: estado
            });
        }
    }

    static async crear(req, res) {
        const nombre = (req.body.nombre || '').trim();
        const apellido = (req.body.apellido || '').trim();
        const dni = (req.body.dni || '').trim();
        const idCinturon = parseInt(req.body.id_cinturon_actual, 10) || 1;
        const fechaIngreso = (req.body.fecha_ingreso || '').trim() || getTodayLocal();
        const fechaNacimiento = (req.body.fecha_nacimiento || '').trim();
        const telefono = (req.body.telefono || '').trim();
        const email = (req.body.email || '').trim();
        const estado = (req.body.estado || 'activo').trim();
        const observaciones = (req.body.observaciones || '').trim();

        if (!nombre || !apellido || !dni) {
            req.session.flash_error = 'Nombre, apellido y DNI son campos obligatorios.';
            return res.redirect('/alumnos');
        }

        try {
            const existeDni = await Alumno.findByDni(dni);
            if (existeDni) {
                req.session.flash_error = `El DNI ${dni} ya se encuentra registrado para otro alumno.`;
                return res.redirect('/alumnos');
            }

            await Alumno.crear({
                nombre,
                apellido,
                dni,
                fecha_nacimiento: fechaNacimiento || null,
                telefono: telefono || null,
                email: email || null,
                fecha_ingreso: fechaIngreso,
                id_cinturon_actual: idCinturon,
                estado,
                observaciones: observaciones || null
            });

            req.session.flash_success = `¡Alumno ${nombre} ${apellido} registrado con éxito!`;
        } catch (err) {
            console.error('Error creating alumno:', err);
            req.session.flash_error = 'Error al registrar el alumno: ' + err.message;
        }

        res.redirect('/alumnos');
    }

    static async editar(req, res) {
        const id = parseInt(req.body.id, 10) || 0;
        const nombre = (req.body.nombre || '').trim();
        const apellido = (req.body.apellido || '').trim();
        const dni = (req.body.dni || '').trim();
        const fechaIngreso = (req.body.fecha_ingreso || '').trim();
        const fechaNacimiento = (req.body.fecha_nacimiento || '').trim();
        const telefono = (req.body.telefono || '').trim();
        const email = (req.body.email || '').trim();
        const estado = (req.body.estado || 'activo').trim();
        const observaciones = (req.body.observaciones || '').trim();

        if (id <= 0 || !nombre || !apellido || !dni) {
            req.session.flash_error = 'Datos incompletos para actualizar el alumno.';
            return res.redirect('/alumnos');
        }

        try {
            const existeDni = await Alumno.findByDni(dni, id);
            if (existeDni) {
                req.session.flash_error = `El DNI ${dni} ya pertenece a otro alumno registrado.`;
                return res.redirect('/alumnos');
            }

            await Alumno.actualizar(id, {
                nombre,
                apellido,
                dni,
                fecha_nacimiento: fechaNacimiento || null,
                telefono: telefono || null,
                email: email || null,
                fecha_ingreso: fechaIngreso || getTodayLocal(),
                estado,
                observaciones: observaciones || null
            });

            req.session.flash_success = `Datos de ${nombre} ${apellido} actualizados correctamente.`;
        } catch (err) {
            console.error('Error updating alumno:', err);
            req.session.flash_error = 'Error al actualizar el alumno: ' + err.message;
        }

        res.redirect('/alumnos');
    }

    static async historial(req, res) {
        const id = parseInt(req.query.id, 10) || 0;

        try {
            const alumno = await Alumno.findById(id);
            if (!alumno) {
                req.session.flash_error = 'Alumno no encontrado.';
                return res.redirect('/alumnos');
            }

            const [historial, cinturones] = await Promise.all([
                Cinturon.getHistorialAlumno(id),
                Cinturon.getAll()
            ]);

            res.render('alumnos/historial', {
                pageTitle: 'Ficha del Alumno',
                activeNav: 'alumnos',
                alumno,
                historial,
                cinturones
            });
        } catch (err) {
            console.error('Error fetching alumno historial:', err);
            req.session.flash_error = 'Error al cargar la ficha del alumno.';
            res.redirect('/alumnos');
        }
    }

    static async graduar(req, res) {
        const idAlumno = parseInt(req.body.id_alumno, 10) || 0;
        const idNuevoCinturon = parseInt(req.body.id_cinturon, 10) || 0;
        const fechaGraduacion = (req.body.fecha_graduacion || '').trim() || getTodayLocal();
        const observaciones = (req.body.observaciones || '').trim();

        if (idAlumno <= 0 || idNuevoCinturon <= 0) {
            req.session.flash_error = 'Datos inválidos para graduar al alumno.';
            return res.redirect('/alumnos');
        }

        try {
            await Alumno.graduar(idAlumno, idNuevoCinturon, fechaGraduacion, observaciones || null);
            req.session.flash_success = '¡Graduación registrada con éxito en el historial del alumno!';
        } catch (err) {
            console.error('Error graduando alumno:', err);
            req.session.flash_error = 'Error al registrar la graduación: ' + err.message;
        }

        const redirectUrl = req.body.desde_historial ? `/alumnos/historial?id=${idAlumno}` : '/alumnos';
        res.redirect(redirectUrl);
    }

    static async eliminar(req, res) {
        const id = parseInt(req.body.id, 10) || 0;

        if (id <= 0) {
            req.session.flash_error = 'ID de alumno no válido.';
            return res.redirect('/alumnos');
        }

        try {
            const alumno = await Alumno.findById(id);
            const nombreCompleto = alumno ? `${alumno.nombre} ${alumno.apellido}` : `ID #${id}`;
            await Alumno.eliminar(id);
            req.session.flash_success = `El alumno "${nombreCompleto}" ha sido eliminado correctamente del sistema.`;
        } catch (err) {
            console.error('Error deleting alumno:', err);
            req.session.flash_error = 'No se pudo eliminar el alumno: ' + err.message;
        }

        res.redirect('/alumnos');
    }
}

module.exports = AlumnosController;
