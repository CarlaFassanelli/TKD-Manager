const express = require('express');
const router = express.Router();
const PlanillasController = require('../controllers/planillasController');
const { requireAuth, requireProfessorOrAdmin } = require('../middleware/auth');

router.get('/planillas', requireAuth, requireProfessorOrAdmin, PlanillasController.index);
router.post('/planillas/registrar', requireAuth, requireProfessorOrAdmin, PlanillasController.registrar);
router.post('/planillas/eliminar', requireAuth, requireProfessorOrAdmin, PlanillasController.eliminar);

module.exports = router;
