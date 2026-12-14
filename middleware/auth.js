const {
    NOMBRES_MESES,
    getTodayLocal,
    formatDate,
    formatDateTime,
    formatMoney,
    calculateAge,
    splitHorario,
    getInitials
} = require('../utils/helpers');

function requireAuth(req, res, next) {
    if (!req.session || !req.session.usuario_id) {
        return res.redirect('/login');
    }
    next();
}

function requireProfessorOrAdmin(req, res, next) {
    if (!req.session || !req.session.usuario_id) {
        return res.redirect('/login');
    }
    if (req.session.usuario_rol === 'alumno') {
        return res.redirect('/portal-alumno');
    }
    next();
}

function requireAlumno(req, res, next) {
    if (!req.session || !req.session.usuario_id) {
        return res.redirect('/login');
    }
    if (req.session.usuario_rol !== 'alumno') {
        return res.redirect('/dashboard');
    }
    next();
}

function requireAdmin(req, res, next) {
    if (!req.session || !req.session.usuario_id) {
        return res.redirect('/login');
    }
    if (req.session.usuario_rol !== 'admin') {
        req.session.flash_error = 'Permiso denegado: Solo un administrador puede realizar esta acción.';
        return res.redirect(req.get('Referrer') || '/dashboard');
    }
    next();
}

function viewHelpers(req, res, next) {
    res.locals.BASE_URL = '';
    res.locals.session = req.session || {};
    res.locals.usuario_id = req.session?.usuario_id || null;
    res.locals.usuario_nombre = req.session?.usuario_nombre || null;
    res.locals.usuario_email = req.session?.usuario_email || null;
    res.locals.usuario_rol = req.session?.usuario_rol || null;
    res.locals.id_alumno = req.session?.id_alumno || null;

    // Mensajes flash (extraer y limpiar de sesión)
    res.locals.mensajeExito = req.session?.flash_success || null;
    res.locals.mensajeError = req.session?.flash_error || null;
    res.locals.loginError = req.session?.login_error || null;
    res.locals.loginSuccess = req.session?.login_success || null;
    res.locals.registerError = req.session?.register_error || null;

    if (req.session) {
        delete req.session.flash_success;
        delete req.session.flash_error;
        delete req.session.login_error;
        delete req.session.login_success;
        delete req.session.register_error;
    }

    // Helpers globales para plantillas EJS
    res.locals.todayDate = getTodayLocal();
    res.locals.NOMBRES_MESES = NOMBRES_MESES;
    res.locals.formatDate = formatDate;
    res.locals.formatDateTime = formatDateTime;
    res.locals.formatMoney = formatMoney;
    res.locals.calculateAge = calculateAge;
    res.locals.splitHorario = splitHorario;
    res.locals.tkd_iniciales = getInitials;

    next();
}

module.exports = {
    requireAuth,
    requireProfessorOrAdmin,
    requireAlumno,
    requireAdmin,
    viewHelpers
};
