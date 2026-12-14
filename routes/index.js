const express = require('express');
const router = express.Router();

const authRoutes = require('./auth');
const homeRoutes = require('./home');
const dashboardRoutes = require('./dashboard');
const alumnosRoutes = require('./alumnos');
const gruposRoutes = require('./grupos');
const asistenciasRoutes = require('./asistencias');
const cuotasRoutes = require('./cuotas');
const planillasRoutes = require('./planillas');
const alumnoPortalRoutes = require('./alumnoPortal');

router.use('/', authRoutes);
router.use('/', homeRoutes);
router.use('/', dashboardRoutes);
router.use('/', alumnosRoutes);
router.use('/', gruposRoutes);
router.use('/', asistenciasRoutes);
router.use('/', cuotasRoutes);
router.use('/', planillasRoutes);
router.use('/', alumnoPortalRoutes);

module.exports = router;
