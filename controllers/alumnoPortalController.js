const Alumno = require('../models/Alumno');
const Grupo = require('../models/Grupo');
const Cinturon = require('../models/Cinturon');
const Asistencia = require('../models/Asistencia');
const Cuota = require('../models/Cuota');
const Planilla = require('../models/Planilla');
const Usuario = require('../models/Usuario');
const { escapeHtml } = require('../utils/helpers');

class AlumnoPortalController {
    static async index(req, res) {
        try {
            let idAlumno = req.session.id_alumno;

            // Si no está en sesión, buscar por email o crear ficha automática
            if (!idAlumno && req.session.usuario_email) {
                const alumnoExistente = await Usuario.findAlumnoByEmail(req.session.usuario_email);
                idAlumno = alumnoExistente
                    ? alumnoExistente.id
                    : await Alumno.crearFichaAutomatica(req.session.usuario_nombre, req.session.usuario_email);

                req.session.id_alumno = idAlumno;
                await Usuario.asociarAlumno(req.session.usuario_id, idAlumno);
            }

            const alumno = idAlumno ? await Alumno.findById(idAlumno) : null;

            if (!alumno) {
                // Limpiar credenciales sin perder el mensaje flash de error
                delete req.session.usuario_id;
                delete req.session.usuario_nombre;
                delete req.session.usuario_email;
                delete req.session.usuario_rol;
                delete req.session.id_alumno;
                req.session.login_error = 'No se encontraron los datos del alumno vinculado a esta cuenta.';
                return req.session.save(() => res.redirect('/login'));
            }

            const [
                grupos,
                asistencias,
                statsAsistencia,
                cinturonesHistorial,
                todosCinturones,
                cuotas,
                planillas
            ] = await Promise.all([
                Grupo.getGruposAlumno(idAlumno),
                Asistencia.getAsistenciasAlumno(idAlumno, 30),
                Asistencia.getEstadisticasAlumno(idAlumno),
                Cinturon.getHistorialAlumno(idAlumno),
                Cinturon.getAll(),
                Cuota.getCuotasAlumno(idAlumno),
                Planilla.getPlanillasAlumno(idAlumno)
            ]);

            const siguienteCinturon = todosCinturones.find(c => c.orden > alumno.cinturon_orden) || null;

            res.render('alumno/portal', {
                pageTitle: 'Mi Portal de Alumno',
                activeNav: 'portal',
                extraCss: ['portal.css'],
                extraJs: ['portal.js'],
                alumno,
                grupos,
                asistencias,
                statsAsistencia,
                cinturonesHistorial,
                siguienteCinturon,
                cuotas,
                planillas
            });
        } catch (err) {
            console.error('Error al cargar portal del alumno:', err);
            const msg = process.env.APP_ENV === 'production'
                ? 'Ocurrió un error inesperado al cargar tu portal.'
                : escapeHtml(err.message);

            res.status(500).send(`
                <div style="font-family:Inter,sans-serif;padding:40px;text-align:center;">
                    <h2 style="color:#b91c1c;">Error al cargar el portal del alumno</h2>
                    <p style="color:#475569;">${msg}</p>
                    <a href="/login" style="color:#1e3a5f;font-weight:700;">Volver al inicio de sesión</a>
                </div>
            `);
        }
    }
}

module.exports = AlumnoPortalController;
