const Planilla = require('../models/Planilla');
const Alumno = require('../models/Alumno');
const { formatDate } = require('../utils/helpers');

class PlanillasController {
    static async index(req, res) {
        try {
            const [alumnos, entregas] = await Promise.all([
                Alumno.getAll(null, 'activo'),
                Planilla.getAll()
            ]);

            res.render('planillas/index', {
                pageTitle: 'Planillas',
                activeNav: 'planillas',
                alumnos,
                entregas
            });
        } catch (err) {
            console.error('Error in planillas index:', err);
            res.render('planillas/index', {
                pageTitle: 'Planillas',
                activeNav: 'planillas',
                alumnos: [],
                entregas: []
            });
        }
    }

    static async registrar(req, res) {
        const idAlumno = parseInt(req.body.id_alumno, 10) || 0;
        const tipo = (req.body.tipo || '').trim();
        const fechaEntrega = (req.body.fecha_entrega || '').trim();

        if (idAlumno <= 0) {
            req.session.flash_error = 'Debe seleccionar un alumno.';
            return res.redirect('/planillas');
        }

        if (!['examen', 'torneo'].includes(tipo)) {
            req.session.flash_error = 'Debe seleccionar un tipo de planilla válido (Examen o Torneo).';
            return res.redirect('/planillas');
        }

        if (!fechaEntrega) {
            req.session.flash_error = 'Debe indicar una fecha de entrega válida.';
            return res.redirect('/planillas');
        }

        try {
            const alumno = await Alumno.findById(idAlumno);
            if (!alumno) {
                req.session.flash_error = 'El alumno seleccionado no existe en el sistema.';
                return res.redirect('/planillas');
            }

            const existe = await Planilla.existeRegistro(idAlumno, tipo, fechaEntrega);
            const tipoLabel = tipo === 'examen' ? 'Examen' : 'Torneo';

            if (existe) {
                req.session.flash_error = `Ya existe un registro de planilla de ${tipoLabel} para este alumno en la fecha ${formatDate(fechaEntrega)}.`;
                return res.redirect('/planillas');
            }

            await Planilla.registrar(idAlumno, tipo, fechaEntrega);
            req.session.flash_success = `Planilla de ${tipoLabel} registrada correctamente para ${alumno.nombre} ${alumno.apellido}.`;
        } catch (err) {
            console.error('Error registering planilla:', err);
            req.session.flash_error = 'Error al registrar la entrega: ' + err.message;
        }

        res.redirect('/planillas');
    }

    static async eliminar(req, res) {
        const id = parseInt(req.body.id, 10) || 0;

        if (id <= 0) {
            req.session.flash_error = 'Registro no válido para eliminar.';
            return res.redirect('/planillas');
        }

        try {
            const registro = await Planilla.findById(id);
            if (!registro) {
                req.session.flash_error = 'El registro no existe o ya fue eliminado.';
                return res.redirect('/planillas');
            }

            await Planilla.eliminar(id);
            req.session.flash_success = 'Registro de entrega eliminado correctamente.';
        } catch (err) {
            console.error('Error deleting planilla:', err);
            req.session.flash_error = 'Error al eliminar el registro: ' + err.message;
        }

        res.redirect('/planillas');
    }
}

module.exports = PlanillasController;
