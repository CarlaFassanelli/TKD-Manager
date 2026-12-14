const Cuota = require('../models/Cuota');
const { NOMBRES_MESES, getTodayLocal } = require('../utils/helpers');

class CuotasController {
    static async index(req, res) {
        const now = new Date();
        let mes = parseInt(req.query.mes, 10) || (now.getMonth() + 1);
        let anio = parseInt(req.query.anio, 10) || now.getFullYear();
        const estado = (req.query.estado || '').trim();
        const busqueda = (req.query.q || '').trim();

        if (mes < 1 || mes > 12) mes = now.getMonth() + 1;
        if (anio < 2020 || anio > 2035) anio = now.getFullYear();

        try {
            const [cuotas, totales] = await Promise.all([
                Cuota.getAll(mes, anio, estado || null, busqueda || null),
                Cuota.getTotalesMes(mes, anio)
            ]);

            res.render('cuotas/index', {
                pageTitle: 'Cuotas y Pagos',
                activeNav: 'cuotas',
                extraJs: ['cuotas.js'],
                cuotas,
                totales,
                mes,
                anio,
                estadoFiltro: estado,
                busqueda,
                nombresMeses: NOMBRES_MESES
            });
        } catch (err) {
            console.error('Error in cuotas index:', err);
            res.render('cuotas/index', {
                pageTitle: 'Cuotas y Pagos',
                activeNav: 'cuotas',
                extraJs: ['cuotas.js'],
                cuotas: [],
                totales: { total_cuotas: 0, cantidad_pagadas: 0, cantidad_pendientes: 0, total_recaudado: 0, total_pendiente: 0 },
                mes,
                anio,
                estadoFiltro: estado,
                busqueda,
                nombresMeses: NOMBRES_MESES
            });
        }
    }

    static async generarMes(req, res) {
        const now = new Date();
        const mes = parseInt(req.body.mes, 10) || (now.getMonth() + 1);
        const anio = parseInt(req.body.anio, 10) || now.getFullYear();
        const monto = parseFloat(req.body.monto) || 0;

        if (monto <= 0) {
            req.session.flash_error = 'Debe ingresar un importe de cuota válido mayor a 0.';
            return res.redirect(`/cuotas?mes=${mes}&anio=${anio}`);
        }

        try {
            const generadas = await Cuota.generarCuotasMes(mes, anio, monto);
            if (generadas > 0) {
                req.session.flash_success = `¡Se han generado ${generadas} cuotas para el período seleccionado!`;
            } else {
                req.session.flash_error = 'No se generaron nuevas cuotas (las cuotas de este mes ya habían sido generadas previamente o no hay alumnos activos).';
            }
        } catch (err) {
            console.error('Error generating cuotas:', err);
            req.session.flash_error = 'Error al generar cuotas: ' + err.message;
        }

        res.redirect(`/cuotas?mes=${mes}&anio=${anio}`);
    }

    static async registrarPago(req, res) {
        const idCuota = parseInt(req.body.id_cuota, 10) || 0;
        const metodoPago = (req.body.metodo_pago || 'efectivo').trim();
        const fechaPago = (req.body.fecha_pago || '').trim() || getTodayLocal();
        const observaciones = (req.body.observaciones || '').trim();
        const mes = parseInt(req.body.mes, 10) || (new Date().getMonth() + 1);
        const anio = parseInt(req.body.anio, 10) || new Date().getFullYear();

        if (idCuota <= 0 || !['efectivo', 'transferencia', 'debito', 'credito', 'otro'].includes(metodoPago)) {
            req.session.flash_error = 'Datos de pago inválidos.';
            return res.redirect(`/cuotas?mes=${mes}&anio=${anio}`);
        }

        try {
            await Cuota.registrarPago(idCuota, metodoPago, fechaPago, observaciones || null);
            req.session.flash_success = '¡Pago registrado exitosamente!';
        } catch (err) {
            console.error('Error registering pago:', err);
            req.session.flash_error = 'Error al registrar el pago: ' + err.message;
        }

        res.redirect(`/cuotas?mes=${mes}&anio=${anio}`);
    }

    static async anularPago(req, res) {
        const idCuota = parseInt(req.body.id_cuota, 10) || 0;
        const mes = parseInt(req.body.mes, 10) || (new Date().getMonth() + 1);
        const anio = parseInt(req.body.anio, 10) || new Date().getFullYear();

        if (idCuota <= 0) {
            req.session.flash_error = 'ID de cuota inválido.';
            return res.redirect(`/cuotas?mes=${mes}&anio=${anio}`);
        }

        try {
            await Cuota.anularPago(idCuota);
            req.session.flash_success = 'El pago ha sido anulado. La cuota vuelve a figurar como pendiente.';
        } catch (err) {
            console.error('Error anular pago:', err);
            req.session.flash_error = 'Error al anular pago: ' + err.message;
        }

        res.redirect(`/cuotas?mes=${mes}&anio=${anio}`);
    }
}

module.exports = CuotasController;
