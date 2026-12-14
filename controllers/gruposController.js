const Grupo = require('../models/Grupo');

class GruposController {
    static async index(req, res) {
        const busqueda = (req.query.q || '').trim();
        const estado = (req.query.estado || '').trim();
        let idGrupoSeleccionado = parseInt(req.query.id, 10) || 0;

        try {
            const grupos = await Grupo.getAll(busqueda || null, estado || null);

            if (idGrupoSeleccionado <= 0 && grupos.length > 0) {
                idGrupoSeleccionado = grupos[0].id;
            }

            let grupoActivo = null;
            let alumnosInscritos = [];
            let alumnosDisponibles = [];

            if (idGrupoSeleccionado > 0) {
                grupoActivo = await Grupo.findById(idGrupoSeleccionado);
                if (grupoActivo) {
                    [alumnosInscritos, alumnosDisponibles] = await Promise.all([
                        Grupo.getAlumnosInscritos(idGrupoSeleccionado),
                        Grupo.getAlumnosDisponibles(idGrupoSeleccionado)
                    ]);
                }
            }

            res.render('grupos/index', {
                pageTitle: 'Grupos y Clases',
                activeNav: 'grupos',
                extraJs: ['grupos.js'],
                grupos,
                grupoActivo,
                alumnosInscritos,
                alumnosDisponibles,
                busqueda,
                estadoFiltro: estado,
                idGrupoSeleccionado
            });
        } catch (err) {
            console.error('Error in grupos index:', err);
            res.render('grupos/index', {
                pageTitle: 'Grupos y Clases',
                activeNav: 'grupos',
                extraJs: ['grupos.js'],
                grupos: [],
                grupoActivo: null,
                alumnosInscritos: [],
                alumnosDisponibles: [],
                busqueda,
                estadoFiltro: estado,
                idGrupoSeleccionado: 0
            });
        }
    }

    static async crear(req, res) {
        const nombre = (req.body.nombre || '').trim();
        const diasHorarios = (req.body.dias_horarios || '').trim();
        const descripcion = (req.body.descripcion || '').trim();
        const estado = (req.body.estado || 'activo').trim();

        if (!nombre || !diasHorarios) {
            req.session.flash_error = 'El nombre del grupo y los días/horarios son obligatorios.';
            return res.redirect('/grupos');
        }

        try {
            const nuevoId = await Grupo.crear({
                nombre,
                dias_horarios: diasHorarios,
                descripcion: descripcion || null,
                estado
            });

            req.session.flash_success = `¡Grupo '${nombre}' creado correctamente!`;
            res.redirect(`/grupos?id=${nuevoId}`);
        } catch (err) {
            console.error('Error creating grupo:', err);
            req.session.flash_error = 'Error al crear el grupo: ' + err.message;
            res.redirect('/grupos');
        }
    }

    static async editar(req, res) {
        const id = parseInt(req.body.id, 10) || 0;
        const nombre = (req.body.nombre || '').trim();
        const diasHorarios = (req.body.dias_horarios || '').trim();
        const descripcion = (req.body.descripcion || '').trim();
        const estado = (req.body.estado || 'activo').trim();

        if (id <= 0 || !nombre || !diasHorarios) {
            req.session.flash_error = 'Datos incompletos para actualizar el grupo.';
            return res.redirect('/grupos');
        }

        try {
            await Grupo.actualizar(id, {
                nombre,
                dias_horarios: diasHorarios,
                descripcion: descripcion || null,
                estado
            });

            req.session.flash_success = `Grupo '${nombre}' actualizado con éxito.`;
        } catch (err) {
            console.error('Error updating grupo:', err);
            req.session.flash_error = 'Error al actualizar el grupo: ' + err.message;
        }

        res.redirect(`/grupos?id=${id}`);
    }

    static async asignarAlumno(req, res) {
        const idGrupo = parseInt(req.body.id_grupo, 10) || 0;
        const idAlumno = parseInt(req.body.id_alumno, 10) || 0;

        if (idGrupo <= 0 || idAlumno <= 0) {
            req.session.flash_error = 'Debe seleccionar un alumno válido para inscribir.';
            return res.redirect('/grupos');
        }

        try {
            await Grupo.asignarAlumno(idGrupo, idAlumno);
            req.session.flash_success = 'Alumno inscrito en el grupo exitosamente.';
        } catch (err) {
            console.error('Error assigning alumno to grupo:', err);
            req.session.flash_error = 'Error al inscribir el alumno: ' + err.message;
        }

        res.redirect(`/grupos?id=${idGrupo}`);
    }

    static async desasignarAlumno(req, res) {
        const idGrupo = parseInt(req.body.id_grupo, 10) || 0;
        const idAlumno = parseInt(req.body.id_alumno, 10) || 0;

        if (idGrupo <= 0 || idAlumno <= 0) {
            req.session.flash_error = 'Parámetros inválidos para desvincular alumno.';
            return res.redirect('/grupos');
        }

        try {
            await Grupo.desasignarAlumno(idGrupo, idAlumno);
            req.session.flash_success = 'El alumno ha sido desvinculado del grupo.';
        } catch (err) {
            console.error('Error unassigning alumno from grupo:', err);
            req.session.flash_error = 'Error al desvincular alumno: ' + err.message;
        }

        res.redirect(`/grupos?id=${idGrupo}`);
    }

    static async eliminar(req, res) {
        const id = parseInt(req.body.id, 10) || 0;

        if (id <= 0) {
            req.session.flash_error = 'ID de grupo inválido.';
            return res.redirect('/grupos');
        }

        try {
            await Grupo.eliminar(id);
            req.session.flash_success = 'El grupo y sus asignaciones han sido eliminados.';
        } catch (err) {
            console.error('Error deleting grupo:', err);
            req.session.flash_error = 'Error al eliminar el grupo: ' + err.message;
        }

        res.redirect('/grupos');
    }
}

module.exports = GruposController;
