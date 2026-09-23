<?php
$pageTitle = 'Cuotas y Pagos';
$activeNav = 'cuotas';
require_once VIEWS_PATH . '/layouts/header.php';
require_once VIEWS_PATH . '/layouts/sidebar.php';
?>

<main class="main-content">
    <!-- TOPBAR -->
    <div class="topbar">
        <div class="topbar-left">
            <h1>Gestión de Cuotas y Finanzas</h1>
            <p>Control mensual de pagos, saldos pendientes y emisión de comprobantes.</p>
        </div>
        <div class="topbar-actions">
            <button class="btn btn-primary" onclick="openModal('modal-generar-mes')">
                <i class="fas fa-magic"></i> Generar Cuotas del Mes
            </button>
        </div>
    </div>

    <!-- ALERTAS -->
    <?php if (!empty($mensajeExito)): ?>
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i>
            <span><?= htmlspecialchars($mensajeExito) ?></span>
        </div>
    <?php endif; ?>

    <?php if (!empty($mensajeError)): ?>
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-circle"></i>
            <span><?= htmlspecialchars($mensajeError) ?></span>
        </div>
    <?php endif; ?>

    <!-- TARJETAS DE BALANCE MENSUAL -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon success"><i class="fas fa-hand-holding-usd"></i></div>
            <div class="stat-info">
                <div class="stat-label">Total Recaudado (<?= $nombresMeses[$mes] ?>)</div>
                <div class="stat-value" style="color:var(--success);">$<?= number_format($totales['total_recaudado'], 0, ',', '.') ?></div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon danger"><i class="fas fa-clock"></i></div>
            <div class="stat-info">
                <div class="stat-label">Total Pendiente (<?= $nombresMeses[$mes] ?>)</div>
                <div class="stat-value" style="color:var(--danger);">$<?= number_format($totales['total_pendiente'], 0, ',', '.') ?></div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon info"><i class="fas fa-check-circle"></i></div>
            <div class="stat-info">
                <div class="stat-label">Cuotas Pagadas</div>
                <div class="stat-value"><?= (int)$totales['cantidad_pagadas'] ?> / <?= (int)$totales['total_cuotas'] ?></div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon warning"><i class="fas fa-exclamation-circle"></i></div>
            <div class="stat-info">
                <div class="stat-label">Cuotas Pendientes</div>
                <div class="stat-value"><?= (int)$totales['cantidad_pendientes'] ?></div>
            </div>
        </div>
    </div>

    <!-- FILTROS DE PERÍODO Y BÚSQUEDA -->
    <div class="card" style="margin-bottom:24px;padding:18px 24px;">
        <form method="GET" action="<?= BASE_URL ?>/cuotas" style="display:flex;gap:14px;align-items:center;flex-wrap:wrap;">
            
            <div class="store-selector">
                <label for="filtro-mes"><i class="fas fa-calendar"></i> Mes:</label>
                <select name="mes" id="filtro-mes" onchange="this.form.submit()">
                    <?php foreach ($nombresMeses as $numMes => $nombreMes): ?>
                        <option value="<?= $numMes ?>" <?= ($mes === $numMes) ? 'selected' : '' ?>>
                            <?= $nombreMes ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="store-selector">
                <label for="filtro-anio"><i class="fas fa-calendar-alt"></i> Año:</label>
                <select name="anio" id="filtro-anio" onchange="this.form.submit()">
                    <?php for ($y = date('Y') + 1; $y >= 2024; $y--): ?>
                        <option value="<?= $y ?>" <?= ($anio === $y) ? 'selected' : '' ?>><?= $y ?></option>
                    <?php endfor; ?>
                </select>
            </div>

            <div class="store-selector">
                <label for="filtro-estado"><i class="fas fa-filter"></i> Estado:</label>
                <select name="estado" id="filtro-estado" onchange="this.form.submit()">
                    <option value="">Todos</option>
                    <option value="pagado" <?= ($estadoFiltro === 'pagado') ? 'selected' : '' ?>>Solo Pagados</option>
                    <option value="pendiente" <?= ($estadoFiltro === 'pendiente') ? 'selected' : '' ?>>Solo Pendientes</option>
                </select>
            </div>

            <div class="search-bar" style="flex:1;min-width:200px;">
                <i class="fas fa-search"></i>
                <input type="text" name="q" value="<?= htmlspecialchars($busqueda) ?>" placeholder="Buscar alumno o DNI..." />
            </div>

            <button type="submit" class="btn btn-secondary btn-sm"><i class="fas fa-filter"></i> Filtrar</button>

            <?php if (!empty($busqueda) || !empty($estadoFiltro)): ?>
                <a href="<?= BASE_URL ?>/cuotas?mes=<?= $mes ?>&anio=<?= $anio ?>" class="btn btn-ghost btn-sm"><i class="fas fa-times"></i> Limpiar</a>
            <?php endif; ?>
        </form>
    </div>

    <!-- TABLA DE CUOTAS -->
    <div class="card">
        <?php if (empty($cuotas)): ?>
            <div class="empty-state" style="padding:48px 20px;">
                <i class="fas fa-file-invoice-dollar"></i>
                <h3>No hay cuotas registradas para este período</h3>
                <p>Genera las cuotas del mes para todos los alumnos activos o cambia los filtros de búsqueda.</p>
                <button class="btn btn-primary" onclick="openModal('modal-generar-mes')">
                    <i class="fas fa-magic"></i> Generar Cuotas de <?= $nombresMeses[$mes] ?> <?= $anio ?>
                </button>
            </div>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Alumno</th>
                            <th>Período</th>
                            <th>Importe</th>
                            <th>Estado</th>
                            <th>Medio de Pago</th>
                            <th>Fecha de Pago</th>
                            <th style="text-align:right;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cuotas as $c): ?>
                            <tr>
                                <td>
                                    <div style="display:flex;align-items:center;gap:10px;">
                                        <div class="sidebar-avatar" style="width:32px;height:32px;font-size:13px;border-radius:50%;">
                                            <?= strtoupper(substr($c['nombre'], 0, 1)) ?>
                                        </div>
                                        <div>
                                            <strong><?= htmlspecialchars($c['apellido'] . ', ' . $c['nombre']) ?></strong>
                                            <div style="font-size:11px;color:var(--text-muted);">
                                                DNI: <?= htmlspecialchars($c['dni']) ?> &bull; 
                                                <span style="font-weight:700;color:<?= htmlspecialchars($c['color_texto']) ?>;background:<?= htmlspecialchars($c['color_hex']) ?>;padding:1px 6px;border-radius:999px;border:1px solid rgba(0,0,0,0.15);">
                                                    <?= htmlspecialchars($c['cinturon_nombre']) ?>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <strong><?= $nombresMeses[(int)$c['mes']] ?> <?= $c['anio'] ?></strong>
                                </td>
                                <td>
                                    <strong style="font-size:15px;">$<?= number_format($c['monto'], 0, ',', '.') ?></strong>
                                </td>
                                <td>
                                    <?php if ($c['estado'] === 'pagado'): ?>
                                        <span class="badge badge-success"><i class="fas fa-check"></i> Pagado</span>
                                    <?php else: ?>
                                        <span class="badge badge-warning"><i class="fas fa-clock"></i> Pendiente</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($c['estado'] === 'pagado'): ?>
                                        <span class="badge badge-accent">
                                            <?= htmlspecialchars(ucfirst($c['metodo_pago'] ?? 'N/A')) ?>
                                        </span>
                                    <?php else: ?>
                                        <span style="color:var(--text-muted);font-size:13px;">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!empty($c['fecha_pago'])): ?>
                                        <small><?= date('d/m/Y', strtotime($c['fecha_pago'])) ?></small>
                                    <?php else: ?>
                                        <span style="color:var(--text-muted);font-size:13px;">-</span>
                                    <?php endif; ?>
                                </td>
                                <td style="text-align:right;">
                                    <?php if ($c['estado'] === 'pendiente'): ?>
                                        <button class="btn btn-sm btn-success" title="Registrar Cobro" onclick='abrirCobro(<?= json_encode($c) ?>, "<?= $nombresMeses[(int)$c['mes']] ?>")'>
                                            <i class="fas fa-cash-register"></i> Cobrar
                                        </button>
                                    <?php else: ?>
                                        <div style="display:inline-flex;gap:6px;">
                                            <button class="btn btn-sm btn-secondary" title="Ver Comprobante" onclick='abrirComprobante(<?= json_encode($c) ?>, "<?= $nombresMeses[(int)$c['mes']] ?>")'>
                                                <i class="fas fa-receipt"></i> Recibo
                                            </button>
                                            <form action="<?= BASE_URL ?>/cuotas/anular" method="POST" style="display:inline;" onsubmit="return confirm('¿Anular el pago de esta cuota y regresarla a pendiente?');">
                                                <input type="hidden" name="id_cuota" value="<?= $c['id'] ?>" />
                                                <input type="hidden" name="mes" value="<?= $mes ?>" />
                                                <input type="hidden" name="anio" value="<?= $anio ?>" />
                                                <button type="submit" class="btn btn-sm btn-ghost" title="Anular Pago" style="color:var(--danger);border-color:rgba(220,38,38,0.3);">
                                                    <i class="fas fa-undo"></i>
                                                </button>
                                            </form>
                                        </div>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</main>

<!-- ==========================================================
     MODAL: GENERAR CUOTAS MASIVAS
=========================================================== -->
<div class="modal-overlay" id="modal-generar-mes">
    <div class="modal" style="max-width:480px;">
        <div class="modal-header">
            <h3 class="modal-title"><i class="fas fa-magic" style="color:var(--accent);margin-right:8px;"></i> Generar Cuotas del Mes</h3>
            <button class="modal-close" onclick="closeModal('modal-generar-mes')">&times;</button>
        </div>

        <form action="<?= BASE_URL ?>/cuotas/generar" method="POST">
            <p style="color:var(--text-secondary);font-size:14px;margin-bottom:16px;">
                Esta acción creará automáticamente la cuota mensual para todos los alumnos <strong>activos</strong> registrados.
            </p>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                <div class="form-group">
                    <label class="form-label" for="gen-mes">Mes *</label>
                    <select name="mes" id="gen-mes" class="form-control">
                        <?php foreach ($nombresMeses as $nm => $nom): ?>
                            <option value="<?= $nm ?>" <?= ($mes === $nm) ? 'selected' : '' ?>><?= $nom ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label" for="gen-anio">Año *</label>
                    <input type="number" name="anio" id="gen-anio" class="form-control" value="<?= $anio ?>" required />
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="gen-monto">Importe por Alumno ($) *</label>
                <div class="input-icon-wrap">
                    <i class="fas fa-dollar-sign"></i>
                    <input type="number" step="100" min="1" name="monto" id="gen-monto" class="form-control" placeholder="Ej: 25000" required autofocus />
                </div>
            </div>

            <div style="display:flex;justify-content:flex-end;gap:12px;margin-top:20px;">
                <button type="button" class="btn btn-secondary" onclick="closeModal('modal-generar-mes')">Cancelar</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-check"></i> Generar Cuotas</button>
            </div>
        </form>
    </div>
</div>

<!-- ==========================================================
     MODAL: REGISTRAR COBRO / PAGO
=========================================================== -->
<div class="modal-overlay" id="modal-cobro">
    <div class="modal" style="max-width:480px;">
        <div class="modal-header">
            <h3 class="modal-title"><i class="fas fa-cash-register" style="color:var(--success);margin-right:8px;"></i> Registrar Pago de Cuota</h3>
            <button class="modal-close" onclick="closeModal('modal-cobro')">&times;</button>
        </div>

        <form action="<?= BASE_URL ?>/cuotas/pagar" method="POST">
            <input type="hidden" id="cobro-id-cuota" name="id_cuota" value="" />
            <input type="hidden" name="mes" value="<?= $mes ?>" />
            <input type="hidden" name="anio" value="<?= $anio ?>" />

            <div style="background:var(--bg-input);padding:14px;border-radius:var(--radius-sm);margin-bottom:18px;border:1px solid var(--border);">
                <div style="font-size:12px;color:var(--text-muted);">Alumno:</div>
                <strong id="cobro-alumno-nombre" style="font-size:16px;">-</strong>
                <div style="display:flex;justify-content:space-between;margin-top:8px;font-size:13px;border-top:1px solid var(--border);padding-top:8px;">
                    <span>Período: <strong id="cobro-periodo">-</strong></span>
                    <span style="color:var(--success);font-weight:800;font-size:16px;">Monto: $<span id="cobro-monto">0</span></span>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="cobro-metodo">Método de Pago *</label>
                <select name="metodo_pago" id="cobro-metodo" class="form-control" required>
                    <option value="efectivo">Efectivo</option>
                    <option value="transferencia">Transferencia Bancaria / Mercado Pago</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="cobro-fecha">Fecha de Pago *</label>
                <input type="date" name="fecha_pago" id="cobro-fecha" class="form-control" value="<?= date('Y-m-d') ?>" required />
            </div>

            <div class="form-group">
                <label class="form-label" for="cobro-obs">Observaciones / N° Comprobante</label>
                <input type="text" name="observaciones" id="cobro-obs" class="form-control" placeholder="Ej: Transferencia Banco Nación #12345" />
            </div>

            <div style="display:flex;justify-content:flex-end;gap:12px;margin-top:20px;">
                <button type="button" class="btn btn-secondary" onclick="closeModal('modal-cobro')">Cancelar</button>
                <button type="submit" class="btn btn-success"><i class="fas fa-check-circle"></i> Confirmar Pago</button>
            </div>
        </form>
    </div>
</div>

<!-- ==========================================================
     MODAL: COMPROBANTE DE PAGO / RECIBO
=========================================================== -->
<div class="modal-overlay" id="modal-comprobante">
    <div class="modal" style="max-width:500px;">
        <div class="modal-header">
            <h3 class="modal-title"><i class="fas fa-receipt" style="color:var(--accent);margin-right:8px;"></i> Comprobante de Pago</h3>
            <button class="modal-close" onclick="closeModal('modal-comprobante')">&times;</button>
        </div>

        <div id="comprobante-imprimible" style="background:var(--bg-card);border:2px dashed var(--border);border-radius:var(--radius);padding:24px;margin-bottom:20px;">
            <div style="text-align:center;border-bottom:1px solid var(--border);padding-bottom:16px;margin-bottom:16px;">
                <div class="auth-logo-icon" style="width:44px;height:44px;font-size:18px;margin:0 auto 8px;">
                    <i class="fas fa-medal"></i>
                </div>
                <h2 style="font-size:18px;font-weight:900;margin:0;">TKD MANAGER</h2>
                <small style="color:var(--text-muted);">Recibo Oficial de Cuota</small>
            </div>

            <div style="display:flex;flex-direction:column;gap:10px;font-size:14px;">
                <div style="display:flex;justify-content:space-between;">
                    <span style="color:var(--text-muted);">Alumno:</span>
                    <strong id="recibo-alumno">-</strong>
                </div>
                <div style="display:flex;justify-content:space-between;">
                    <span style="color:var(--text-muted);">DNI:</span>
                    <span id="recibo-dni">-</span>
                </div>
                <div style="display:flex;justify-content:space-between;">
                    <span style="color:var(--text-muted);">Período abonado:</span>
                    <strong id="recibo-periodo">-</strong>
                </div>
                <div style="display:flex;justify-content:space-between;">
                    <span style="color:var(--text-muted);">Medio de Pago:</span>
                    <span id="recibo-medio" class="badge badge-accent">-</span>
                </div>
                <div style="display:flex;justify-content:space-between;">
                    <span style="color:var(--text-muted);">Fecha de Pago:</span>
                    <span id="recibo-fecha">-</span>
                </div>
                <div style="display:flex;justify-content:space-between;border-top:1.5px solid var(--border);padding-top:12px;margin-top:6px;">
                    <span style="font-size:16px;font-weight:800;">Total Abonado:</span>
                    <span style="font-size:20px;font-weight:900;color:var(--success);">$<span id="recibo-monto">0</span></span>
                </div>
                <div id="recibo-obs-wrap" style="font-size:12px;color:var(--text-muted);margin-top:6px;display:none;">
                    Obs: <span id="recibo-obs"></span>
                </div>
            </div>

            <div style="text-align:center;margin-top:20px;padding-top:12px;border-top:1px solid var(--border);font-size:11px;color:var(--text-muted);">
                <i class="fas fa-check-circle" style="color:var(--success);"></i> Estado: PAGADO &bull; Emitido por TKD Manager
            </div>
        </div>

        <div style="display:flex;justify-content:flex-end;gap:12px;">
            <button type="button" class="btn btn-secondary" onclick="closeModal('modal-comprobante')">Cerrar</button>
            <button type="button" class="btn btn-primary" onclick="window.print()"><i class="fas fa-print"></i> Imprimir</button>
        </div>
    </div>
</div>

<script>
function abrirCobro(c, nombreMes) {
    document.getElementById('cobro-id-cuota').value = c.id;
    document.getElementById('cobro-alumno-nombre').textContent = c.nombre + ' ' + c.apellido;
    document.getElementById('cobro-periodo').textContent = nombreMes + ' ' + c.anio;
    document.getElementById('cobro-monto').textContent = Number(c.monto).toLocaleString('es-AR');
    openModal('modal-cobro');
}

function abrirComprobante(c, nombreMes) {
    document.getElementById('recibo-alumno').textContent = c.nombre + ' ' + c.apellido;
    document.getElementById('recibo-dni').textContent = c.dni;
    document.getElementById('recibo-periodo').textContent = nombreMes + ' ' + c.anio;
    document.getElementById('recibo-medio').textContent = c.metodo_pago ? c.metodo_pago.toUpperCase() : 'N/A';
    document.getElementById('recibo-fecha').textContent = c.fecha_pago ? new Date(c.fecha_pago + 'T00:00:00').toLocaleDateString('es-AR') : '-';
    document.getElementById('recibo-monto').textContent = Number(c.monto).toLocaleString('es-AR');
    
    const obsWrap = document.getElementById('recibo-obs-wrap');
    if (c.observaciones) {
        document.getElementById('recibo-obs').textContent = c.observaciones;
        obsWrap.style.display = 'block';
    } else {
        obsWrap.style.display = 'none';
    }

    openModal('modal-comprobante');
}
</script>

<?php require_once VIEWS_PATH . '/layouts/footer.php'; ?>
