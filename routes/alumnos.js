const express = require('express');
const router = express.Router();
const AlumnosController = require('../controllers/alumnosController');
const { requireAuth, requireProfessorOrAdmin } = require('../middleware/auth');

router.get('/alumnos', requireAuth, requireProfessorOrAdmin, AlumnosController.index);
router.post('/alumnos/crear', requireAuth, requireProfessorOrAdmin, AlumnosController.crear);
router.post('/alumnos/editar', requireAuth, requireProfessorOrAdmin, AlumnosController.editar);
router.post('/alumnos/eliminar', requireAuth, requireProfessorOrAdmin, AlumnosController.eliminar);
router.get('/alumnos/historial', requireAuth, requireProfessorOrAdmin, AlumnosController.historial);
router.post('/alumnos/graduar', requireAuth, requireProfessorOrAdmin, AlumnosController.graduar);

module.exports = router;
