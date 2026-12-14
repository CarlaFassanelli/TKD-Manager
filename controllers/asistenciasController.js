const Asistencia = require('../models/Asistencia');
const Grupo = require('../models/Grupo');
const { getTodayLocal, formatDate } = require('../utils/helpers');

class AsistenciasController {
    static async index(req, res) {
        const fecha = (req.query.fecha || '').trim() || getTodayLocal();

        try {
            const grupos = await Grupo.getAll(null, 'activo');
            let idGrupo = parseInt(req.query.id_grupo, 10) || 0;

            if (idGrupo <= 0 && grupos.length > 0) {
                idGrupo = grupos[0].id;
            }

            let grupoActivo = null;
            let planilla = [];
            let estadisticas = [];
            let historialFechas = [];
            let asistenciaPromedioGrupo = 0;

            if (idGrupo > 0) {
                grupoActivo = await Grupo.findById(idGrupo);
                if (grupoActivo) {
                    [planilla, estadisticas, historialFechas] = await Promise.all([
                        Asistencia.getPlanillaAsistencia(idGrupo, fecha),
                        Asistencia.getEstadisticasAlumnosGrupo(idGrupo),
                        Asistencia.getHistorialFechasGrupo(idGrupo)
                    ]);

                    if (estadisticas.length > 0) {
                        const totalPct = estadisticas.reduce((acc, row) => acc + (parseFloat(row.porcentaje_asistencia) || 0), 0);
                        asistenciaPromedioGrupo = Math.round(totalPct / estadisticas.length);
                    }
                }
            }

            res.render('asistencias/index', {
                pageTitle: 'Control de Asistencias',
                activeNav: 'asistencias',
                extraJs: ['asistencias.js'],
                grupos,
                grupoActivo,
                idGrupo,
                fecha,
                planilla,
                estadisticas,
                historialFechas,
                asistenciaPromedioGrupo
            });
        } catch (err) {
            console.error('Error in asistencias index:', err);
            res.render('asistencias/index', {
                pageTitle: 'Control de Asistencias',
                activeNav: 'asistencias',
                extraJs: ['asistencias.js'],
                grupos: [],
                grupoActivo: null,
                idGrupo: 0,
                fecha,
                planilla: [],
                estadisticas: [],
                historialFechas: [],
                asistenciaPromedioGrupo: 0
            });
        }
    }

    static async guardar(req, res) {
        const idGrupo = parseInt(req.body.id_grupo, 10) || 0;
        const fecha = (req.body.fecha || '').trim() || getTodayLocal();
        const asistencias = req.body.asistencia || {};

        if (idGrupo <= 0 || !fecha) {
            req.session.flash_error = 'Grupo o fecha no válidos para guardar asistencias.';
            return res.redirect('/asistencias');
        }

        if (Object.keys(asistencias).length === 0) {
            req.session.flash_error = 'No hay alumnos en la planilla para registrar.';
            return res.redirect(`/asistencias?id_grupo=${idGrupo}&fecha=${fecha}`);
        }

        try {
            await Asistencia.guardarLote(idGrupo, fecha, asistencias);
            req.session.flash_success = `¡Asistencia guardada correctamente para el ${formatDate(fecha)}!`;
        } catch (err) {
            console.error('Error saving asistencias:', err);
            req.session.flash_error = 'Error al registrar asistencias: ' + err.message;
        }

        res.redirect(`/asistencias?id_grupo=${idGrupo}&fecha=${fecha}`);
    }
}

module.exports = AsistenciasController;
