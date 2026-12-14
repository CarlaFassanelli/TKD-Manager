const express = require('express');
const router = express.Router();
const AsistenciasController = require('../controllers/asistenciasController');
const { requireAuth, requireProfessorOrAdmin } = require('../middleware/auth');

router.get('/asistencias', requireAuth, requireProfessorOrAdmin, AsistenciasController.index);
router.post('/asistencias/guardar', requireAuth, requireProfessorOrAdmin, AsistenciasController.guardar);

module.exports = router;
