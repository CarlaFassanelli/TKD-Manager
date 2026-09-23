<?php
$pageTitle = 'Ficha del Alumno';
$activeNav = 'alumnos';
require_once VIEWS_PATH . '/layouts/header.php';
require_once VIEWS_PATH . '/layouts/sidebar.php';
?>

<main class="main-content">
    <!-- TOPBAR -->
    <div class="topbar">
        <div class="topbar-left">
            <div style="display:flex;align-items:center;gap:12px;">
                <a href="<?= BASE_URL ?>/alumnos" class="btn btn-secondary btn-icon" title="Volver al listado">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <div>
                    <h1><?= htmlspecialchars($alumno['nombre'] . ' ' . $alumno['apellido']) ?></h1>
                    <p>Ficha técnica e historial de graduaciones y cinturones.</p>
                </div>
            </div>
        </div>
        <div class="topbar-actions">
            <button class="btn btn-primary" onclick="openModal('modal-graduar-historial')">
                <i class="fas fa-award"></i> Registrar Nueva Graduación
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

    <!-- TARJETAS SUPERIORES -->
    <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(320px, 1fr));gap:24px;margin-bottom:28px;">
        
        <!-- Tarjeta de Datos Personales -->
        <div class="card">
            <h3 class="card-title"><i class="fas fa-id-card" style="color:var(--accent);margin-right:8px;"></i> Datos Personales</h3>
            <div style="display:flex;flex-direction:column;gap:12px;font-size:14px;">
                <div style="display:flex;justify-content:space-between;border-bottom:1px solid var(--border);padding-bottom:8px;">
                    <span style="color:var(--text-muted);">DNI:</span>
                    <strong><?= htmlspecialchars($alumno['dni']) ?></strong>
                </div>
                <div style="display:flex;justify-content:space-between;border-bottom:1px solid var(--border);padding-bottom:8px;">
                    <span style="color:var(--text-muted);">Fecha de Nacimiento:</span>
                    <span><?= !empty($alumno['fecha_nacimiento']) ? date('d/m/Y', strtotime($alumno['fecha_nacimiento'])) : 'No registrada' ?></span>
                </div>
                <div style="display:flex;justify-content:space-between;border-bottom:1px solid var(--border);padding-bottom:8px;">
                    <span style="color:var(--text-muted);">Teléfono / WhatsApp:</span>
                    <span><?= !empty($alumno['telefono']) ? htmlspecialchars($alumno['telefono']) : 'No registrado' ?></span>
                </div>
                <div style="display:flex;justify-content:space-between;border-bottom:1px solid var(--border);padding-bottom:8px;">
                    <span style="color:var(--text-muted);">Correo Electrónico:</span>
                    <span><?= !empty($alumno['email']) ? htmlspecialchars($alumno['email']) : 'No registrado' ?></span>
                </div>
                <div style="display:flex;justify-content:space-between;padding-bottom:4px;">
                    <span style="color:var(--text-muted);">Fecha de Ingreso:</span>
                    <strong><?= date('d/m/Y', strtotime($alumno['fecha_ingreso'])) ?></strong>
                </div>
            </div>
        </div>

        <!-- Tarjeta de Estado Marcial -->
        <div class="card" style="display:flex;flex-direction:column;justify-content:space-between;">
            <div>
                <h3 class="card-title"><i class="fas fa-medal" style="color:var(--accent);margin-right:8px;"></i> Cinturón Actual</h3>
                <div style="text-align:center;padding:20px 0;">
                    <span class="badge" style="background:<?= htmlspecialchars($alumno['color_hex']) ?>; color:<?= htmlspecialchars($alumno['color_texto']) ?>; border:2px solid rgba(0,0,0,0.2); font-size:18px; padding:10px 24px; font-weight:900; border-radius:999px;">
                        <i class="fas fa-award"></i> <?= htmlspecialchars($alumno['cinturon_nombre']) ?>
                    </span>
                </div>
            </div>
            
            <div style="background:var(--bg-input);padding:14px;border-radius:var(--radius-sm);border:1px solid var(--border);">
                <div style="display:flex;justify-content:space-between;align-items:center;">
                    <span style="font-size:13px;color:var(--text-secondary);">Estado Académico:</span>
                    <?php if ($alumno['estado'] === 'activo'): ?>
                        <span class="badge badge-success"><i class="fas fa-check"></i> Activo</span>
                    <?php else: ?>
                        <span class="badge badge-danger"><i class="fas fa-ban"></i> Inactivo</span>
                    <?php endif; ?>
                </div>
                <?php if (!empty($alumno['observaciones'])): ?>
                    <div style="margin-top:10px;font-size:13px;color:var(--text-muted);border-top:1px solid var(--border);padding-top:8px;">
                        <strong>Obs:</strong> <?= nl2br(htmlspecialchars($alumno['observaciones'])) ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

    </div>

    <!-- HISTORIAL CRONOLÓGICO DE GRADUACIONES -->
    <div class="card">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;">
            <h3 class="card-title" style="margin-bottom:0;"><i class="fas fa-history" style="color:var(--accent);margin-right:8px;"></i> Historial de Graduaciones</h3>
            <button class="btn btn-sm btn-primary" onclick="openModal('modal-graduar-historial')">
                <i class="fas fa-plus"></i> Registrar Examen
            </button>
        </div>

        <?php if (empty($historial)): ?>
            <div class="empty-state">
                <i class="fas fa-award"></i>
                <h3>Sin graduaciones registradas</h3>
                <p>No se encontraron registros previos de exámenes o cinturones.</p>
            </div>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Fecha de Examen</th>
                            <th>Cinturón Obtenido</th>
                            <th>Observaciones / Mesa Evaluadora</th>
                            <th>Registro</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($historial as $h): ?>
                            <tr>
                                <td>
                                    <strong><i class="fas fa-calendar-day" style="color:var(--accent);margin-right:6px;"></i> <?= date('d/m/Y', strtotime($h['fecha_graduacion'])) ?></strong>
                                </td>
                                <td>
                                    <span class="badge" style="background:<?= htmlspecialchars($h['color_hex']) ?>; color:<?= htmlspecialchars($h['color_texto']) ?>; border:1px solid rgba(0,0,0,0.18); font-weight:800; font-size:13px;">
                                        <i class="fas fa-award"></i> <?= htmlspecialchars($h['cinturon_nombre']) ?>
                                    </span>
                                </td>
                                <td>
                                    <span style="color:var(--text-secondary);"><?= !empty($h['observaciones']) ? htmlspecialchars($h['observaciones']) : '<em style="color:var(--text-muted);">Sin observaciones</em>' ?></span>
                                </td>
                                <td>
                                    <small style="color:var(--text-muted);"><?= date('d/m/Y H:i', strtotime($h['creado_en'])) ?></small>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</main>

<!-- MODAL GRADUAR DESDE HISTORIAL -->
<div class="modal-overlay" id="modal-graduar-historial">
    <div class="modal" style="max-width:480px;">
        <div class="modal-header">
            <h3 class="modal-title"><i class="fas fa-award" style="color:var(--accent);margin-right:8px;"></i> Registrar Graduación</h3>
            <button class="modal-close" onclick="closeModal('modal-graduar-historial')">&times;</button>
        </div>

        <form action="<?= BASE_URL ?>/alumnos/graduar" method="POST">
            <input type="hidden" name="id_alumno" value="<?= $alumno['id'] ?>" />
            <input type="hidden" name="desde_historial" value="1" />

            <div class="form-group">
                <label class="form-label" for="historial-nuevo-cinturon">Nuevo Cinturón *</label>
                <select id="historial-nuevo-cinturon" name="id_cinturon" class="form-control" required>
                    <?php foreach ($cinturones as $c): ?>
                        <option value="<?= $c['id'] ?>" <?= ((int)$c['id'] === (int)$alumno['id_cinturon_actual'] + 1) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($c['nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="historial-fecha">Fecha del Examen *</label>
                <input type="date" id="historial-fecha" name="fecha_graduacion" class="form-control" value="<?= date('Y-m-d') ?>" required />
            </div>

            <div class="form-group">
                <label class="form-label" for="historial-obs">Observaciones del Examen</label>
                <textarea id="historial-obs" name="observaciones" class="form-control" placeholder="Mesa examinadora, evaluación técnica, etc." rows="2"></textarea>
            </div>

            <div style="display:flex;justify-content:flex-end;gap:12px;margin-top:20px;">
                <button type="button" class="btn btn-secondary" onclick="closeModal('modal-graduar-historial')">Cancelar</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-medal"></i> Registrar Graduación</button>
            </div>
        </form>
    </div>
</div>

<?php require_once VIEWS_PATH . '/layouts/footer.php'; ?>
