const express = require('express');
const router = express.Router();
const GruposController = require('../controllers/gruposController');
const { requireAuth, requireProfessorOrAdmin, requireAdmin } = require('../middleware/auth');

router.get('/grupos', requireAuth, requireProfessorOrAdmin, GruposController.index);
router.post('/grupos/crear', requireAuth, requireProfessorOrAdmin, GruposController.crear);
router.post('/grupos/editar', requireAuth, requireProfessorOrAdmin, GruposController.editar);
router.post('/grupos/eliminar', requireAuth, requireAdmin, GruposController.eliminar);
router.post('/grupos/asignar', requireAuth, requireProfessorOrAdmin, GruposController.asignarAlumno);
router.post('/grupos/desasignar', requireAuth, requireProfessorOrAdmin, GruposController.desasignarAlumno);

module.exports = router;
