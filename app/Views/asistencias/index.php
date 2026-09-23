<?php
$pageTitle = 'Control de Asistencias';
$activeNav = 'asistencias';
require_once VIEWS_PATH . '/layouts/header.php';
require_once VIEWS_PATH . '/layouts/sidebar.php';
?>

<main class="main-content">
    <!-- TOPBAR -->
    <div class="topbar">
        <div class="topbar-left">
            <h1>Toma de Asistencias</h1>
            <p>Control diario por clase, porcentaje de presentismo y seguimiento histórico.</p>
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

    <!-- SELECTOR DE GRUPO Y FECHA -->
    <div class="card" style="margin-bottom:24px;padding:20px 24px;">
        <form method="GET" action="<?= BASE_URL ?>/asistencias" style="display:flex;gap:18px;align-items:flex-end;flex-wrap:wrap;">
            
            <div style="flex:1;min-width:220px;">
                <label class="form-label" for="id_grupo"><i class="fas fa-users"></i> Seleccionar Grupo / Clase *</label>
                <select name="id_grupo" id="id_grupo" class="form-control" onchange="this.form.submit()">
                    <?php if (empty($grupos)): ?>
                        <option value="">No hay grupos creados</option>
                    <?php else: ?>
                        <?php foreach ($grupos as $g): ?>
                            <option value="<?= $g['id'] ?>" <?= ((int)$g['id'] === (int)$idGrupo) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($g['nombre']) ?> (<?= htmlspecialchars($g['dias_horarios']) ?>)
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>

            <div style="width:200px;">
                <label class="form-label" for="fecha"><i class="fas fa-calendar-alt"></i> Fecha de la Clase *</label>
                <input type="date" name="fecha" id="fecha" class="form-control" value="<?= htmlspecialchars($fecha) ?>" onchange="this.form.submit()" />
            </div>

            <div style="display:flex;gap:8px;">
                <button type="submit" class="btn btn-primary" title="Cargar Planilla">
                    <i class="fas fa-sync-alt"></i> Cargar Planilla
                </button>
                <button type="button" class="btn btn-secondary" onclick="irAHoy()" title="Cargar fecha de hoy">
                    Hoy
                </button>
            </div>
        </form>
    </div>

    <?php if (!$grupoActivo): ?>
        <div class="card">
            <div class="empty-state">
                <i class="fas fa-calendar-times"></i>
                <h3>No hay grupos disponibles</h3>
                <p>Primero debes crear un grupo e inscribir alumnos para poder registrar asistencias.</p>
                <a href="<?= BASE_URL ?>/grupos" class="btn btn-primary">Ir a Grupos</a>
            </div>
        </div>
    <?php elseif (empty($planilla)): ?>
        <div class="card">
            <div class="empty-state">
                <i class="fas fa-user-ninja"></i>
                <h3>No hay alumnos inscritos en este grupo</h3>
                <p>Inscribe alumnos en <strong><?= htmlspecialchars($grupoActivo['nombre']) ?></strong> para tomar asistencia.</p>
                <a href="<?= BASE_URL ?>/grupos?id=<?= $grupoActivo['id'] ?>" class="btn btn-primary">
                    <i class="fas fa-user-plus"></i> Inscribir Alumnos
                </a>
            </div>
        </div>
    <?php else: ?>

        <!-- PLANILLA DE ASISTENCIA -->
        <form action="<?= BASE_URL ?>/asistencias/guardar" method="POST">
            <input type="hidden" name="id_grupo" value="<?= $grupoActivo['id'] ?>" />
            <input type="hidden" name="fecha" value="<?= htmlspecialchars($fecha) ?>" />

            <div class="card" style="margin-bottom:28px;">
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;flex-wrap:wrap;gap:12px;">
                    <div>
                        <h2 style="font-size:20px;font-weight:900;margin:0;">
                            <i class="fas fa-clipboard-list" style="color:var(--accent);margin-right:8px;"></i>
                            Planilla: <?= htmlspecialchars($grupoActivo['nombre']) ?>
                        </h2>
                        <small style="color:var(--text-secondary);">
                            Fecha: <strong><?= date('d/m/Y', strtotime($fecha)) ?></strong> &bull; Total alumnos: <strong><?= count($planilla) ?></strong>
                        </small>
                    </div>

                    <div style="display:flex;gap:10px;align-items:center;">
                        <button type="button" class="btn btn-sm btn-secondary" onclick="marcarTodos('presente')">
                            <i class="fas fa-check-double" style="color:var(--success);"></i> Marcar Todos Presentes
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Guardar Asistencia
                        </button>
                    </div>
                </div>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Alumno</th>
                                <th>Cinturón</th>
                                <th style="text-align:center;width:340px;">Estado de Asistencia</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($planilla as $al): ?>
                                <tr>
                                    <td>
                                        <div style="display:flex;align-items:center;gap:10px;">
                                            <div class="sidebar-avatar" style="width:32px;height:32px;font-size:13px;border-radius:50%;">
                                                <?= strtoupper(substr($al['nombre'], 0, 1)) ?>
                                            </div>
                                            <div>
                                                <strong><?= htmlspecialchars($al['apellido'] . ', ' . $al['nombre']) ?></strong>
                                                <div style="font-size:11px;color:var(--text-muted);">DNI: <?= htmlspecialchars($al['dni']) ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge" style="background:<?= htmlspecialchars($al['color_hex']) ?>; color:<?= htmlspecialchars($al['color_texto']) ?>; border:1px solid rgba(0,0,0,0.18); font-size:11px; font-weight:800;">
                                            <?= htmlspecialchars($al['cinturon_nombre']) ?>
                                        </span>
                                    </td>
                                    <td style="text-align:center;">
                                        <div style="display:inline-flex;gap:8px;background:var(--bg-input);padding:4px 8px;border-radius:999px;border:1px solid var(--border);">
                                            
                                            <!-- Presente -->
                                            <label style="display:flex;align-items:center;gap:4px;cursor:pointer;padding:4px 10px;border-radius:999px;font-size:13px;font-weight:700;color:var(--success);">
                                                <input type="radio" name="asistencia[<?= $al['id_alumno'] ?>]" value="presente" <?= ($al['estado_asistencia'] === 'presente') ? 'checked' : '' ?> />
                                                Presente
                                            </label>

                                            <!-- Ausente -->
                                            <label style="display:flex;align-items:center;gap:4px;cursor:pointer;padding:4px 10px;border-radius:999px;font-size:13px;font-weight:700;color:var(--danger);">
                                                <input type="radio" name="asistencia[<?= $al['id_alumno'] ?>]" value="ausente" <?= ($al['estado_asistencia'] === 'ausente') ? 'checked' : '' ?> />
                                                Ausente
                                            </label>

                                            <!-- Justificado -->
                                            <label style="display:flex;align-items:center;gap:4px;cursor:pointer;padding:4px 10px;border-radius:999px;font-size:13px;font-weight:700;color:var(--warning);">
                                                <input type="radio" name="asistencia[<?= $al['id_alumno'] ?>]" value="justificado" <?= ($al['estado_asistencia'] === 'justificado') ? 'checked' : '' ?> />
                                                Justificado
                                            </label>

                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div style="display:flex;justify-content:flex-end;margin-top:20px;padding-top:16px;border-top:1px solid var(--border);">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="fas fa-save"></i> Guardar Asistencia de la Clase
                    </button>
                </div>
            </div>
        </form>

        <!-- SECCIÓN DE ESTADÍSTICAS E HISTORIAL DEL GRUPO -->
        <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(360px, 1fr));gap:24px;">
            
            <!-- Estadísticas individuales de Alumnos -->
            <div class="card">
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;">
                    <h3 class="card-title" style="margin-bottom:0;"><i class="fas fa-chart-pie" style="color:var(--accent);margin-right:8px;"></i> Asistencia por Alumno</h3>
                    <span class="badge badge-accent">Promedio: <?= $asistenciaPromedioGrupo ?>%</span>
                </div>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Alumno</th>
                                <th style="text-align:center;">Clases</th>
                                <th style="text-align:center;">Presentes</th>
                                <th style="text-align:right;">% Asistencia</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($estadisticas as $est): 
                                $pct = (int)$est['porcentaje_asistencia'];
                                $badgeClass = $pct >= 75 ? 'badge-success' : ($pct >= 50 ? 'badge-warning' : 'badge-danger');
                            ?>
                                <tr>
                                    <td>
                                        <strong><?= htmlspecialchars($est['apellido'] . ', ' . $est['nombre']) ?></strong>
                                    </td>
                                    <td style="text-align:center;"><?= (int)$est['total_clases'] ?></td>
                                    <td style="text-align:center;color:var(--success);font-weight:700;"><?= (int)$est['total_presentes'] ?></td>
                                    <td style="text-align:right;">
                                        <span class="badge <?= $badgeClass ?>" style="font-size:12px;font-weight:800;">
                                            <?= $pct ?>%
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Clases Anteriores Registradas -->
            <div class="card">
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;">
                    <h3 class="card-title" style="margin-bottom:0;"><i class="fas fa-history" style="color:var(--info);margin-right:8px;"></i> Clases Anteriores</h3>
                    <small style="color:var(--text-muted);">Últimas 10 clases</small>
                </div>

                <?php if (empty($historialFechas)): ?>
                    <div class="empty-state" style="padding:24px 10px;">
                        <i class="fas fa-calendar-check"></i>
                        <h3>Sin historial de clases</h3>
                        <p>Las clases guardadas quedarán archivadas aquí.</p>
                    </div>
                <?php else: ?>
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <th>Fecha</th>
                                <th style="text-align:center;">Presentes / Total</th>
                                <th style="text-align:center;">Presentismo</th>
                                <th style="text-align:right;">Acción</th>
                            </thead>
                            <tbody>
                                <?php foreach ($historialFechas as $hf): ?>
                                    <tr>
                                        <td>
                                            <strong><i class="fas fa-calendar-day" style="color:var(--accent);margin-right:6px;"></i> <?= date('d/m/Y', strtotime($hf['fecha'])) ?></strong>
                                        </td>
                                        <td style="text-align:center;">
                                            <span style="color:var(--success);font-weight:700;"><?= $hf['presentes'] ?></span> / <?= $hf['total_evaluados'] ?>
                                        </td>
                                        <td style="text-align:center;">
                                            <span class="badge <?= (int)$hf['porcentaje_dia'] >= 75 ? 'badge-success' : 'badge-warning' ?>">
                                                <?= (int)$hf['porcentaje_dia'] ?>%
                                            </span>
                                        </td>
                                        <td style="text-align:right;">
                                            <a href="<?= BASE_URL ?>/asistencias?id_grupo=<?= $grupoActivo['id'] ?>&fecha=<?= $hf['fecha'] ?>" class="btn btn-sm btn-secondary" title="Ver / Editar Asistencia">
                                                <i class="fas fa-edit"></i> Ver
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>

        </div>

    <?php endif; ?>
</main>

<script>
function irAHoy() {
    const hoy = new Date().toISOString().split('T')[0];
    document.getElementById('fecha').value = hoy;
    document.getElementById('fecha').form.submit();
}

function marcarTodos(estado) {
    document.querySelectorAll(`input[type="radio"][value="${estado}"]`).forEach(radio => {
        radio.checked = true;
    });
}
</script>

<?php require_once VIEWS_PATH . '/layouts/footer.php'; ?>
