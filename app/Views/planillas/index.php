<?php
$pageTitle = 'Planillas';
$activeNav = 'planillas';
require_once VIEWS_PATH . '/layouts/header.php';
require_once VIEWS_PATH . '/layouts/sidebar.php';
?>

<main class="main-content">
    <!-- TOPBAR -->
    <div class="topbar">
        <div class="topbar-left">
            <h1>Entrega de Planillas</h1>
            <p>Registro de planillas de examen y torneo entregadas a los alumnos.</p>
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

    <!-- FORMULARIO DE REGISTRO -->
    <div class="card" style="margin-bottom:28px;">
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:20px;">
            <i class="fas fa-file-alt" style="color:var(--accent);font-size:18px;"></i>
            <h2 style="font-size:18px;font-weight:800;margin:0;">Registrar entrega de planilla</h2>
        </div>

        <form action="<?= BASE_URL ?>/planillas/registrar" method="POST" id="form-planilla">
            <div style="display:flex;gap:18px;align-items:flex-end;flex-wrap:wrap;">

                <!-- Alumno -->
                <div style="flex:1;min-width:240px;">
                    <label class="form-label" for="id_alumno"><i class="fas fa-user-ninja"></i> Alumno *</label>
                    <select name="id_alumno" id="id_alumno" class="form-control" required>
                        <option value="">Seleccionar alumno</option>
                        <?php foreach ($alumnos as $al): ?>
                            <option value="<?= $al['id'] ?>">
                                <?= htmlspecialchars($al['apellido'] . ', ' . $al['nombre']) ?> — DNI: <?= htmlspecialchars($al['dni']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Tipo de planilla -->
                <div style="min-width:180px;">
                    <label class="form-label" for="tipo"><i class="fas fa-file-signature"></i> Tipo de planilla *</label>
                    <select name="tipo" id="tipo" class="form-control" required>
                        <option value="">Seleccionar tipo</option>
                        <option value="examen">Examen</option>
                        <option value="torneo">Torneo</option>
                    </select>
                </div>

                <!-- Fecha de entrega -->
                <div style="width:190px;">
                    <label class="form-label" for="fecha_entrega"><i class="fas fa-calendar-alt"></i> Fecha de entrega *</label>
                    <input type="date" name="fecha_entrega" id="fecha_entrega" class="form-control" value="<?= date('Y-m-d') ?>" required />
                </div>

                <!-- Botón -->
                <div>
                    <button type="submit" class="btn btn-primary" id="btn-registrar-planilla">
                        <i class="fas fa-plus-circle"></i> Registrar entrega
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- HISTORIAL DE ENTREGAS -->
    <div class="card">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;flex-wrap:wrap;gap:12px;">
            <div style="display:flex;align-items:center;gap:10px;">
                <i class="fas fa-history" style="color:var(--accent);font-size:18px;"></i>
                <h2 style="font-size:18px;font-weight:800;margin:0;">Historial de entregas</h2>
            </div>
            <?php if (!empty($entregas)): ?>
                <span class="badge badge-accent" style="font-size:12px;"><?= count($entregas) ?> registro<?= count($entregas) !== 1 ? 's' : '' ?></span>
            <?php endif; ?>
        </div>

        <?php if (empty($entregas)): ?>
            <div class="empty-state">
                <i class="fas fa-folder-open"></i>
                <h3>No hay entregas registradas</h3>
                <p>Las planillas entregadas a los alumnos aparecerán aquí.</p>
            </div>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Alumno</th>
                            <th>Tipo de planilla</th>
                            <th>Fecha de entrega</th>
                            <th style="text-align:right;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($entregas as $e): ?>
                            <tr>
                                <td>
                                    <div style="display:flex;align-items:center;gap:10px;">
                                        <div class="sidebar-avatar" style="width:32px;height:32px;font-size:13px;border-radius:50%;">
                                            <?= strtoupper(substr($e['nombre'], 0, 1)) ?>
                                        </div>
                                        <div>
                                            <strong><?= htmlspecialchars($e['apellido'] . ', ' . $e['nombre']) ?></strong>
                                            <div style="font-size:11px;color:var(--text-muted);">DNI: <?= htmlspecialchars($e['dni']) ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <?php if ($e['tipo'] === 'examen'): ?>
                                        <span class="badge badge-info" style="font-size:12px;font-weight:700;">
                                            <i class="fas fa-file-alt"></i> Examen
                                        </span>
                                    <?php else: ?>
                                        <span class="badge badge-warning" style="font-size:12px;font-weight:700;">
                                            <i class="fas fa-trophy"></i> Torneo
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <i class="fas fa-calendar-day" style="color:var(--accent);margin-right:6px;"></i>
                                    <strong><?= date('d/m/Y', strtotime($e['fecha_entrega'])) ?></strong>
                                </td>
                                <td style="text-align:right;">
                                    <form action="<?= BASE_URL ?>/planillas/eliminar" method="POST" style="display:inline;" onsubmit="return confirm('¿Estás seguro de eliminar este registro de entrega?');">
                                        <input type="hidden" name="id" value="<?= $e['id'] ?>" />
                                        <button type="submit" class="btn btn-sm btn-danger" title="Eliminar registro">
                                            <i class="fas fa-trash-alt"></i> Eliminar
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php require_once VIEWS_PATH . '/layouts/footer.php'; ?>
