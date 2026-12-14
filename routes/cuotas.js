const express = require('express');
const router = express.Router();
const CuotasController = require('../controllers/cuotasController');
const { requireAuth, requireProfessorOrAdmin } = require('../middleware/auth');

router.get('/cuotas', requireAuth, requireProfessorOrAdmin, CuotasController.index);
router.post('/cuotas/generar', requireAuth, requireProfessorOrAdmin, CuotasController.generarMes);
router.post('/cuotas/pagar', requireAuth, requireProfessorOrAdmin, CuotasController.registrarPago);
router.post('/cuotas/anular', requireAuth, requireProfessorOrAdmin, CuotasController.anularPago);

module.exports = router;
