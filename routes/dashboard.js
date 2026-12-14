const express = require('express');
const router = express.Router();
const DashboardController = require('../controllers/dashboardController');
const { requireAuth, requireProfessorOrAdmin } = require('../middleware/auth');

router.get('/dashboard', requireAuth, requireProfessorOrAdmin, DashboardController.index);

module.exports = router;
