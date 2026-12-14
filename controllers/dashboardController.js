const db = require('../config/db');

class DashboardController {
    static async index(req, res) {
        let totalAlumnos = 0;
        let totalGrupos = 0;
        let cuotasPendientes = 0;
        let ingresosMes = 0;
        let asistenciaPromedio = 0;
        let alumnosNuevosMes = 0;
        let gruposNuevosMes = 0;
        let pagosMes = 0;
        let ultimosPagos = [];
        let proximasClases = [];

        const now = new Date();
        const mesActual = now.getMonth() + 1;
        const anioActual = now.getFullYear();

        try {
            const [
                [alumnosRes],
                [gruposRes],
                [cuotasResumenRes],
                [nuevosAlumnosRes],
                [nuevosGruposRes],
                [asistRes],
                [pagosListRes],
                [clasesRes]
            ] = await Promise.all([
                db.query("SELECT COUNT(*) as total FROM alumnos WHERE estado = 'activo'"),
                db.query("SELECT COUNT(*) as total FROM grupos WHERE estado = 'activo'"),
                db.query(
                    `SELECT
                        COUNT(CASE WHEN estado != 'pagado' THEN 1 END) as pendientes,
                        COUNT(CASE WHEN estado = 'pagado' THEN 1 END) as pagadas,
                        COALESCE(SUM(CASE WHEN estado = 'pagado' THEN monto END), 0) as ingresos
                     FROM cuotas
                     WHERE mes = ? AND anio = ?`,
                    [mesActual, anioActual]
                ),
                db.query(
                    "SELECT COUNT(*) as total FROM alumnos WHERE estado = 'activo' AND YEAR(creado_en) = YEAR(CURDATE()) AND MONTH(creado_en) = MONTH(CURDATE())"
                ),
                db.query(
                    "SELECT COUNT(*) as total FROM grupos WHERE estado = 'activo' AND YEAR(creado_en) = YEAR(CURDATE()) AND MONTH(creado_en) = MONTH(CURDATE())"
                ),
                db.query(`
                    SELECT
                        COUNT(CASE WHEN estado = 'presente' THEN 1 END) as presentes,
                        COUNT(*) as total
                    FROM asistencias
                    WHERE fecha >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
                `),
                db.query(`
                    SELECT c.*, a.nombre, a.apellido, a.dni
                    FROM cuotas c
                    JOIN alumnos a ON c.id_alumno = a.id
                    WHERE c.estado = 'pagado'
                    ORDER BY c.fecha_pago DESC, c.id DESC
                    LIMIT 5
                `),
                db.query(`
                    SELECT g.*, COUNT(i.id) as total_alumnos
                    FROM grupos g
                    LEFT JOIN inscripciones i ON g.id = i.id_grupo
                    WHERE g.estado = 'activo'
                    GROUP BY g.id
                    ORDER BY g.nombre ASC
                    LIMIT 5
                `)
            ]);

            totalAlumnos = alumnosRes[0]?.total || 0;
            totalGrupos = gruposRes[0]?.total || 0;
            cuotasPendientes = cuotasResumenRes[0]?.pendientes || 0;
            pagosMes = cuotasResumenRes[0]?.pagadas || 0;
            ingresosMes = parseFloat(cuotasResumenRes[0]?.ingresos || 0);
            alumnosNuevosMes = nuevosAlumnosRes[0]?.total || 0;
            gruposNuevosMes = nuevosGruposRes[0]?.total || 0;

            if (asistRes[0] && asistRes[0].total > 0) {
                asistenciaPromedio = Math.round((asistRes[0].presentes / asistRes[0].total) * 100);
            }

            ultimosPagos = pagosListRes;
            proximasClases = clasesRes;
        } catch (err) {
            console.error('Error fetching dashboard statistics:', err);
        }

        res.render('dashboard/index', {
            pageTitle: 'Dashboard',
            activeNav: 'dashboard',
            extraCss: ['dashboard-home.css'],
            totalAlumnos,
            totalGrupos,
            cuotasPendientes,
            ingresosMes,
            asistenciaPromedio,
            alumnosNuevosMes,
            gruposNuevosMes,
            pagosMes,
            ultimosPagos,
            proximasClases
        });
    }
}

module.exports = DashboardController;
