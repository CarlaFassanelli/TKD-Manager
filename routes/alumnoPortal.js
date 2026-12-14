const express = require('express');
const router = express.Router();
const AlumnoPortalController = require('../controllers/alumnoPortalController');
const { requireAuth, requireAlumno } = require('../middleware/auth');

router.get('/portal-alumno', requireAuth, requireAlumno, AlumnoPortalController.index);

module.exports = router;
