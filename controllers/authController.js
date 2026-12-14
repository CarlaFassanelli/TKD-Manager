const Usuario = require('../models/Usuario');
const Alumno = require('../models/Alumno');

const SESSION_DURATION_DEFAULT = 1000 * 60 * 60 * 24;      // 24 horas
const SESSION_DURATION_REMEMBER = 1000 * 60 * 60 * 24 * 30; // 30 días

class AuthController {
    static showLogin(req, res) {
        if (req.session && req.session.usuario_id) {
            return res.redirect(req.session.usuario_rol === 'alumno' ? '/portal-alumno' : '/dashboard');
        }
        res.render('auth/login', {
            error: res.locals.loginError,
            exito: res.locals.loginSuccess
        });
    }

    static async login(req, res) {
        const email = (req.body.email || '').trim();
        const password = (req.body.password || '').trim();
        const recordarme = Boolean(req.body.recordarme);

        if (!email || !password) {
            req.session.login_error = 'Por favor complete todos los campos.';
            return res.redirect('/login');
        }

        try {
            const usuario = await Usuario.findByEmail(email);

            if (!usuario || !(await Usuario.verificarPassword(password, usuario.password_hash))) {
                req.session.login_error = 'Credenciales incorrectas. Verifique su correo o contraseña.';
                return res.redirect('/login');
            }

            // Si es rol alumno, asegurar vinculación con la tabla alumnos
            let idAlumno = usuario.id_alumno;
            if (usuario.rol === 'alumno' && !idAlumno) {
                const alumnoEncontrado = await Usuario.findAlumnoByEmail(usuario.email);
                if (alumnoEncontrado) {
                    idAlumno = alumnoEncontrado.id;
                } else {
                    idAlumno = await Alumno.crearFichaAutomatica(usuario.nombre, usuario.email);
                }
                await Usuario.asociarAlumno(usuario.id, idAlumno);
            }

            // Configurar duración de sesión según checkbox "Recordarme"
            req.session.cookie.maxAge = recordarme ? SESSION_DURATION_REMEMBER : SESSION_DURATION_DEFAULT;

            req.session.usuario_id = usuario.id;
            req.session.usuario_nombre = usuario.nombre;
            req.session.usuario_email = usuario.email;
            req.session.usuario_rol = usuario.rol;
            req.session.id_alumno = idAlumno;

            req.session.save(() => {
                res.redirect(usuario.rol === 'alumno' ? '/portal-alumno' : '/dashboard');
            });
        } catch (err) {
            console.error('Login error:', err);
            req.session.login_error = 'Ocurrió un error al procesar el inicio de sesión.';
            res.redirect('/login');
        }
    }

    static showRegister(req, res) {
        if (req.session && req.session.usuario_id) {
            return res.redirect(req.session.usuario_rol === 'alumno' ? '/portal-alumno' : '/dashboard');
        }
        res.render('auth/register', {
            error: res.locals.registerError
        });
    }

    static async register(req, res) {
        const nombre = (req.body.nombre || '').trim();
        const email = (req.body.email || '').trim();
        const password = (req.body.password || '').trim();
        const passwordConfirm = (req.body.password_confirm || '').trim();
        const tipoCuenta = (req.body.tipo_cuenta || 'profesor').trim().toLowerCase();
        const rol = tipoCuenta === 'alumno' ? 'alumno' : 'profesor';

        if (!nombre || !email || !password) {
            req.session.register_error = 'Todos los campos son obligatorios.';
            return res.redirect('/register');
        }

        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email)) {
            req.session.register_error = 'El formato de correo electrónico no es válido.';
            return res.redirect('/register');
        }

        if (password.length < 6) {
            req.session.register_error = 'La contraseña debe contener al menos 6 caracteres.';
            return res.redirect('/register');
        }

        if (password !== passwordConfirm) {
            req.session.register_error = 'Las contraseñas ingresadas no coinciden.';
            return res.redirect('/register');
        }

        try {
            const existingUser = await Usuario.findByEmail(email);
            if (existingUser) {
                req.session.register_error = 'El correo electrónico ya se encuentra registrado. Intenta iniciar sesión.';
                return res.redirect('/register');
            }

            let idAlumno = null;
            if (rol === 'alumno') {
                const alumnoExistente = await Usuario.findAlumnoByEmail(email);
                idAlumno = alumnoExistente
                    ? alumnoExistente.id
                    : await Alumno.crearFichaAutomatica(nombre, email, req.body.dni);
            }

            const nuevoId = await Usuario.crear(nombre, email, password, rol, idAlumno);

            req.session.usuario_id = nuevoId;
            req.session.usuario_nombre = nombre;
            req.session.usuario_email = email;
            req.session.usuario_rol = rol;
            req.session.id_alumno = idAlumno;

            req.session.save(() => {
                res.redirect(rol === 'alumno' ? '/portal-alumno' : '/dashboard');
            });
        } catch (err) {
            console.error('Register error:', err);
            req.session.register_error = 'Error al procesar el registro: ' + err.message;
            res.redirect('/register');
        }
    }

    static logout(req, res) {
        if (req.session) {
            req.session.destroy(() => {
                res.redirect('/login');
            });
        } else {
            res.redirect('/login');
        }
    }
}

module.exports = AuthController;
