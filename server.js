const express = require('express');
const path = require('path');
const session = require('express-session');
require('dotenv').config({ quiet: true });

const db = require('./config/db');
const routes = require('./routes');
const { viewHelpers } = require('./middleware/auth');
const { escapeHtml } = require('./utils/helpers');

const app = express();
const PORT = process.env.PORT || 8000;
const IS_PRODUCTION = process.env.APP_ENV === 'production';

// Motor de plantillas EJS
app.set('view engine', 'ejs');
app.set('views', path.join(__dirname, 'views'));

// Archivos estáticos (CSS, JS, imágenes)
app.use(express.static(path.join(__dirname, 'public')));

// Parseo de formularios y JSON
app.use(express.urlencoded({ extended: true }));
app.use(express.json());

// Sesiones
app.use(session({
    secret: process.env.SESSION_SECRET || 'tkd_manager_session_secret_key_2026',
    resave: false,
    saveUninitialized: false,
    cookie: {
        secure: IS_PRODUCTION,
        httpOnly: true,
        sameSite: 'lax',
        maxAge: 1000 * 60 * 60 * 24 // 24 horas
    }
}));

// Helpers globales para vistas EJS y mensajes flash
app.use(viewHelpers);

// Rutas de la aplicación
app.use('/', routes);

// Manejo 404
app.use((req, res) => {
    if (req.session && req.session.usuario_id) {
        if (req.session.usuario_rol === 'alumno') {
            return res.redirect('/portal-alumno');
        }
        return res.redirect('/dashboard');
    }
    return res.redirect('/');
});

// Manejo centralizado de errores
app.use((err, req, res, next) => {
    console.error('Error no controlado en la aplicación:', err);
    const detalle = IS_PRODUCTION
        ? 'Ocurrió un problema inesperado. Por favor intentá nuevamente más tarde.'
        : escapeHtml(err.message || 'Error interno del servidor.');

    res.status(500).send(`
        <!DOCTYPE html>
        <html lang="es">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Error del Servidor - TKD Manager</title>
            <style>
                body { font-family: Inter, sans-serif; background: #f8fafc; color: #0f172a; display: flex; align-items: center; justify-content: center; min-height: 100vh; margin: 0; padding: 20px; }
                .card { background: #ffffff; padding: 32px; border-radius: 16px; border: 1px solid #e2e8f0; max-width: 480px; width: 100%; text-align: center; box-shadow: 0 10px 25px rgba(15, 23, 42, 0.08); }
                h2 { color: #b91c1c; margin: 0 0 12px; }
                p { color: #475569; margin: 0 0 20px; line-height: 1.5; }
                .btn { display: inline-block; background: #b91c1c; color: #ffffff; padding: 10px 22px; border-radius: 10px; text-decoration: none; font-weight: 700; }
            </style>
        </head>
        <body>
            <div class="card">
                <h2>Ocurrió un error en el servidor</h2>
                <p>${detalle}</p>
                <a href="/" class="btn">Volver al Inicio</a>
            </div>
        </body>
        </html>
    `);
});

// Iniciar servidor solo si es ejecutado directamente
if (require.main === module) {
    app.listen(PORT, async () => {
        console.log('===================================================');
        console.log('       TKD Manager — Servidor Node.js + Express');
        console.log('===================================================');
        console.log(` Servidor escuchando en: http://localhost:${PORT}`);
        console.log(` Entorno: ${process.env.APP_ENV || 'local'}`);

        try {
            await db.query('SELECT 1');
            console.log(` Conexión a MySQL: EXITOSA (${process.env.DB_NAME || 'tkd_manager'})`);
        } catch (dbErr) {
            console.error(` Error al conectar a MySQL: ${dbErr.message}`);
        }
        console.log('===================================================');
    });
}

module.exports = app;
