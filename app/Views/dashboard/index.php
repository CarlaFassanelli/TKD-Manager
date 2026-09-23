<?php
$pageTitle = 'Dashboard';
$activeNav = 'dashboard';
require_once VIEWS_PATH . '/layouts/header.php';
require_once VIEWS_PATH . '/layouts/sidebar.php';
?>

<!-- CONTENIDO PRINCIPAL -->
<main class="main-content">
    <div class="topbar">
        <div class="topbar-left">
            <h1>Dashboard</h1>
            <p>Bienvenido, <strong><?= htmlspecialchars($_SESSION['usuario_nombre'] ?? 'Profesor') ?></strong>. Resumen general de la academia.</p>
        </div>
        <div class="topbar-actions">
            <a href="<?= BASE_URL ?>/alumnos" class="btn btn-primary">
                <i class="fas fa-user-plus"></i> Nuevo Alumno
            </a>
            <a href="<?= BASE_URL ?>/asistencias" class="btn btn-secondary">
                <i class="fas fa-clipboard-check"></i> Tomar Asistencia
            </a>
        </div>
    </div>

    <!-- TARJETAS DE ESTADÍSTICAS -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon accent"><i class="fas fa-user-ninja"></i></div>
            <div class="stat-info">
                <div class="stat-label">Alumnos Activos</div>
                <div class="stat-value"><?= number_format($totalAlumnos) ?></div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon info"><i class="fas fa-users"></i></div>
            <div class="stat-info">
                <div class="stat-label">Grupos / Clases</div>
                <div class="stat-value"><?= number_format($totalGrupos) ?></div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon warning"><i class="fas fa-clock"></i></div>
            <div class="stat-info">
                <div class="stat-label">Cuotas Pendientes</div>
                <div class="stat-value"><?= number_format($cuotasPendientes) ?></div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon success"><i class="fas fa-dollar-sign"></i></div>
            <div class="stat-info">
                <div class="stat-label">Ingresos del Mes</div>
                <div class="stat-value">$<?= number_format($ingresosMes, 0, ',', '.') ?></div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon accent"><i class="fas fa-percentage"></i></div>
            <div class="stat-info">
                <div class="stat-label">Asistencia Promedio</div>
                <div class="stat-value"><?= $asistenciaPromedio ?>%</div>
            </div>
        </div>
    </div>

    <!-- PANELES DE RESUMEN -->
    <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(360px, 1fr));gap:24px;margin-top:20px;">
        
        <!-- Próximas Clases / Grupos -->
        <div class="card">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;">
                <h2 class="card-title" style="margin-bottom:0;"><i class="fas fa-calendar-alt" style="color:var(--accent);margin-right:8px;"></i> Grupos y Clases</h2>
                <a href="<?= BASE_URL ?>/grupos" class="btn btn-sm btn-secondary">Ver todos</a>
            </div>

            <?php if (empty($proximasClases)): ?>
                <div class="empty-state" style="padding:30px 10px;">
                    <i class="fas fa-users"></i>
                    <h3>No hay grupos creados</h3>
                    <p>Crea tu primer grupo para comenzar a asignar alumnos y tomar asistencia.</p>
                    <a href="<?= BASE_URL ?>/grupos" class="btn btn-sm btn-primary">Crear Grupo</a>
                </div>
            <?php else: ?>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Grupo</th>
                                <th>Horarios</th>
                                <th style="text-align:center;">Alumnos</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($proximasClases as $clase): ?>
                                <tr>
                                    <td><strong><?= htmlspecialchars($clase['nombre']) ?></strong></td>
                                    <td><span style="color:var(--text-secondary);font-size:13px;"><?= htmlspecialchars($clase['dias_horarios']) ?></span></td>
                                    <td style="text-align:center;"><span class="badge badge-info"><?= (int)$clase['total_alumnos'] ?> inscritos</span></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

        <!-- Últimos Pagos Registrados -->
        <div class="card">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;">
                <h2 class="card-title" style="margin-bottom:0;"><i class="fas fa-receipt" style="color:var(--success);margin-right:8px;"></i> Últimos Pagos</h2>
                <a href="<?= BASE_URL ?>/cuotas" class="btn btn-sm btn-secondary">Ver cuotas</a>
            </div>

            <?php if (empty($ultimosPagos)): ?>
                <div class="empty-state" style="padding:30px 10px;">
                    <i class="fas fa-money-bill-wave"></i>
                    <h3>Sin pagos registrados</h3>
                    <p>Los pagos confirmados aparecerán en este historial reciente.</p>
                </div>
            <?php else: ?>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Alumno</th>
                                <th>Monto</th>
                                <th>Fecha</th>
                                <th>Medio</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($ultimosPagos as $pago): ?>
                                <tr>
                                    <td>
                                        <strong><?= htmlspecialchars($pago['nombre'] . ' ' . $pago['apellido']) ?></strong>
                                    </td>
                                    <td><span style="font-weight:700;color:var(--success);">$<?= number_format($pago['monto'], 0, ',', '.') ?></span></td>
                                    <td><small style="color:var(--text-muted);"><?= $pago['fecha_pago'] ? date('d/m/Y', strtotime($pago['fecha_pago'])) : '-' ?></small></td>
                                    <td>
                                        <span class="badge badge-accent">
                                            <?= htmlspecialchars(ucfirst($pago['metodo_pago'] ?? 'N/A')) ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

    </div>
</main>

<?php require_once VIEWS_PATH . '/layouts/footer.php'; ?>
