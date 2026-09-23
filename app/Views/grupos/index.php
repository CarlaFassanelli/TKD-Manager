<?php
$pageTitle = 'Grupos y Clases';
$activeNav = 'grupos';
require_once VIEWS_PATH . '/layouts/header.php';
require_once VIEWS_PATH . '/layouts/sidebar.php';
?>

<main class="main-content">
    <!-- TOPBAR -->
    <div class="topbar">
        <div class="topbar-left">
            <h1>Grupos y Clases</h1>
            <p>Organización de horarios, niveles e inscripción de alumnos.</p>
        </div>
        <div class="topbar-actions">
            <button class="btn btn-primary" onclick="openModal('modal-nuevo-grupo')">
                <i class="fas fa-plus"></i> Nuevo Grupo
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

    <!-- LAYOUT DE 2 COLUMNAS (GRUPOS + ALUMNOS INSCRITOS) -->
    <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(360px, 1fr));gap:24px;align-items:start;">
        
        <!-- COLUMNA IZQUIERDA: LISTA DE GRUPOS -->
        <div>
            <div class="card" style="margin-bottom:20px;padding:16px 20px;">
                <form method="GET" action="<?= BASE_URL ?>/grupos" style="display:flex;gap:12px;align-items:center;">
                    <div class="search-bar" style="flex:1;">
                        <i class="fas fa-search"></i>
                        <input type="text" name="q" value="<?= htmlspecialchars($busqueda ?? '') ?>" placeholder="Buscar grupo o día..." />
                    </div>
                    <button type="submit" class="btn btn-secondary btn-sm"><i class="fas fa-filter"></i></button>
                    <?php if (!empty($busqueda)): ?>
                        <a href="<?= BASE_URL ?>/grupos" class="btn btn-ghost btn-sm"><i class="fas fa-times"></i></a>
                    <?php endif; ?>
                </form>
            </div>

            <?php if (empty($grupos)): ?>
                <div class="card">
                    <div class="empty-state" style="padding:40px 20px;">
                        <i class="fas fa-users"></i>
                        <h3>No hay grupos creados</h3>
                        <p>Comienza creando tus grupos de Taekwondo (ej: Infantiles, Adultos, etc.).</p>
                        <button class="btn btn-primary btn-sm" onclick="openModal('modal-nuevo-grupo')">
                            <i class="fas fa-plus"></i> Crear Primer Grupo
                        </button>
                    </div>
                </div>
            <?php else: ?>
                <div style="display:flex;flex-direction:column;gap:16px;">
                    <?php foreach ($grupos as $g): 
                        $isSelected = ((int)$g['id'] === (int)$idGrupoSeleccionado);
                    ?>
                        <div class="card" style="cursor:pointer;border-color:<?= $isSelected ? 'var(--accent)' : 'var(--border)' ?>;background:<?= $isSelected ? 'var(--bg-card-hover)' : 'var(--bg-card)' ?>;" onclick="window.location.href='<?= BASE_URL ?>/grupos?id=<?= $g['id'] ?>'">
                            <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:12px;">
                                <div>
                                    <div style="display:flex;align-items:center;gap:8px;margin-bottom:4px;">
                                        <h3 style="font-size:17px;font-weight:800;margin:0;"><?= htmlspecialchars($g['nombre']) ?></h3>
                                        <?php if ($g['estado'] === 'activo'): ?>
                                            <span class="badge badge-success" style="font-size:10px;">Activo</span>
                                        <?php else: ?>
                                            <span class="badge badge-danger" style="font-size:10px;">Inactivo</span>
                                        <?php endif; ?>
                                    </div>
                                    <div style="color:var(--accent);font-size:13px;font-weight:700;margin-bottom:6px;">
                                        <i class="fas fa-clock"></i> <?= htmlspecialchars($g['dias_horarios']) ?>
                                    </div>
                                    <?php if (!empty($g['descripcion'])): ?>
                                        <p style="font-size:13px;color:var(--text-secondary);margin:0;"><?= htmlspecialchars($g['descripcion']) ?></p>
                                    <?php endif; ?>
                                </div>
                                <span class="badge badge-info" style="font-size:12px;white-space:nowrap;">
                                    <i class="fas fa-user-ninja"></i> <?= (int)$g['total_alumnos'] ?> alumnos
                                </span>
                            </div>

                            <div style="display:flex;justify-content:space-between;align-items:center;margin-top:16px;padding-top:12px;border-top:1px solid var(--border);" onclick="event.stopPropagation();">
                                <span style="font-size:12px;color:var(--text-muted);">
                                    <?= $isSelected ? '<strong><i class="fas fa-eye"></i> Seleccionado</strong>' : 'Clic para ver alumnos' ?>
                                </span>
                                <div style="display:flex;gap:6px;">
                                    <button class="btn btn-sm btn-secondary" title="Editar Grupo" onclick='abrirEditarGrupo(<?= json_encode($g) ?>)'>
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <?php if (($_SESSION['usuario_rol'] ?? '') === 'admin'): ?>
                                        <form action="<?= BASE_URL ?>/grupos/eliminar" method="POST" style="display:inline;" onsubmit="return confirm('¿Seguro que deseas eliminar este grupo? Se desvincularán los alumnos.');">
                                            <input type="hidden" name="id" value="<?= $g['id'] ?>" />
                                            <button type="submit" class="btn btn-sm btn-danger" title="Eliminar Grupo (Solo Administrador)">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- COLUMNA DERECHA: ALUMNOS INSCRITOS EN EL GRUPO SELECCIONADO -->
        <div>
            <?php if ($grupoActivo): ?>
                <div class="card">
                    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;flex-wrap:wrap;gap:12px;">
                        <div>
                            <span class="badge badge-accent" style="margin-bottom:6px;">Grupo Seleccionado</span>
                            <h2 style="font-size:20px;font-weight:900;margin:0;"><?= htmlspecialchars($grupoActivo['nombre']) ?></h2>
                            <small style="color:var(--text-secondary);"><i class="fas fa-calendar-alt"></i> <?= htmlspecialchars($grupoActivo['dias_horarios']) ?></small>
                        </div>
                        <button class="btn btn-primary btn-sm" onclick="openModal('modal-asignar-alumno')">
                            <i class="fas fa-user-plus"></i> Inscribir Alumno
                        </button>
                    </div>

                    <!-- TABLA DE ALUMNOS INSCRITOS -->
                    <?php if (empty($alumnosInscritos)): ?>
                        <div class="empty-state" style="padding:40px 10px;">
                            <i class="fas fa-user-friends"></i>
                            <h3>No hay alumnos en este grupo</h3>
                            <p>Asigna alumnos activos para comenzar a tomar asistencia.</p>
                            <button class="btn btn-primary btn-sm" onclick="openModal('modal-asignar-alumno')">
                                <i class="fas fa-user-plus"></i> Inscribir Alumnos
                            </button>
                        </div>
                    <?php else: ?>
                        <div class="table-wrap">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Alumno</th>
                                        <th>Cinturón</th>
                                        <th>Teléfono</th>
                                        <th style="text-align:right;">Acción</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($alumnosInscritos as $ai): ?>
                                        <tr>
                                            <td>
                                                <strong><?= htmlspecialchars($ai['apellido'] . ', ' . $ai['nombre']) ?></strong>
                                                <div style="font-size:12px;color:var(--text-muted);">DNI: <?= htmlspecialchars($ai['dni']) ?></div>
                                            </td>
                                            <td>
                                                <span class="badge" style="background:<?= htmlspecialchars($ai['color_hex']) ?>; color:<?= htmlspecialchars($ai['color_texto']) ?>; border:1px solid rgba(0,0,0,0.18); font-weight:800; font-size:11px;">
                                                    <?= htmlspecialchars($ai['cinturon_nombre']) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <small><?= !empty($ai['telefono']) ? htmlspecialchars($ai['telefono']) : '-' ?></small>
                                            </td>
                                            <td style="text-align:right;">
                                                <form action="<?= BASE_URL ?>/grupos/desasignar" method="POST" style="display:inline;" onsubmit="return confirm('¿Desvincular a <?= addslashes($ai['nombre'] . ' ' . $ai['apellido']) ?> de este grupo?');">
                                                    <input type="hidden" name="id_grupo" value="<?= $grupoActivo['id'] ?>" />
                                                    <input type="hidden" name="id_alumno" value="<?= $ai['id'] ?>" />
                                                    <button type="submit" class="btn btn-sm btn-ghost" title="Desvincular del grupo" style="color:var(--danger);border-color:rgba(220,38,38,0.3);">
                                                        <i class="fas fa-user-minus"></i>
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
            <?php else: ?>
                <div class="card" style="text-align:center;padding:50px 20px;">
                    <i class="fas fa-arrow-left" style="font-size:36px;color:var(--text-muted);margin-bottom:14px;opacity:0.6;"></i>
                    <h3>Selecciona un grupo</h3>
                    <p style="color:var(--text-secondary);">Selecciona un grupo a la izquierda para ver y gestionar a sus alumnos inscritos.</p>
                </div>
            <?php endif; ?>
        </div>

    </div>
</main>

<!-- ==========================================================
     MODAL: NUEVO GRUPO
=========================================================== -->
<div class="modal-overlay" id="modal-nuevo-grupo">
    <div class="modal" style="max-width:520px;">
        <div class="modal-header">
            <h3 class="modal-title"><i class="fas fa-plus" style="color:var(--accent);margin-right:8px;"></i> Crear Nuevo Grupo</h3>
            <button class="modal-close" onclick="closeModal('modal-nuevo-grupo')">&times;</button>
        </div>

        <form action="<?= BASE_URL ?>/grupos/crear" method="POST">
            <div class="form-group">
                <label class="form-label" for="nuevo-nombre-grupo">Nombre del Grupo *</label>
                <input type="text" id="nuevo-nombre-grupo" name="nombre" class="form-control" placeholder="Ej: Infantiles (4 a 8 años)" required />
            </div>

            <div class="form-group">
                <label class="form-label" for="nuevo-dias-horarios">Días y Horarios *</label>
                <input type="text" id="nuevo-dias-horarios" name="dias_horarios" class="form-control" placeholder="Ej: Lunes y Miércoles 18:00 a 19:00 hs" required />
            </div>

            <div class="form-group">
                <label class="form-label" for="nuevo-estado-grupo">Estado</label>
                <select id="nuevo-estado-grupo" name="estado" class="form-control">
                    <option value="activo" selected>Activo</option>
                    <option value="inactivo">Inactivo</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="nuevo-desc-grupo">Descripción / Nivel</label>
                <textarea id="nuevo-desc-grupo" name="descripcion" class="form-control" placeholder="Observaciones sobre edades, cinturones o sala..." rows="2"></textarea>
            </div>

            <div style="display:flex;justify-content:flex-end;gap:12px;margin-top:20px;">
                <button type="button" class="btn btn-secondary" onclick="closeModal('modal-nuevo-grupo')">Cancelar</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Guardar Grupo</button>
            </div>
        </form>
    </div>
</div>

<!-- ==========================================================
     MODAL: EDITAR GRUPO
=========================================================== -->
<div class="modal-overlay" id="modal-editar-grupo">
    <div class="modal" style="max-width:520px;">
        <div class="modal-header">
            <h3 class="modal-title"><i class="fas fa-edit" style="color:var(--accent);margin-right:8px;"></i> Editar Grupo</h3>
            <button class="modal-close" onclick="closeModal('modal-editar-grupo')">&times;</button>
        </div>

        <form action="<?= BASE_URL ?>/grupos/editar" method="POST">
            <input type="hidden" id="edit-id-grupo" name="id" value="" />

            <div class="form-group">
                <label class="form-label" for="edit-nombre-grupo">Nombre del Grupo *</label>
                <input type="text" id="edit-nombre-grupo" name="nombre" class="form-control" required />
            </div>

            <div class="form-group">
                <label class="form-label" for="edit-dias-horarios">Días y Horarios *</label>
                <input type="text" id="edit-dias-horarios" name="dias_horarios" class="form-control" required />
            </div>

            <div class="form-group">
                <label class="form-label" for="edit-estado-grupo">Estado</label>
                <select id="edit-estado-grupo" name="estado" class="form-control">
                    <option value="activo">Activo</option>
                    <option value="inactivo">Inactivo</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="edit-desc-grupo">Descripción</label>
                <textarea id="edit-desc-grupo" name="descripcion" class="form-control" rows="2"></textarea>
            </div>

            <div style="display:flex;justify-content:flex-end;gap:12px;margin-top:20px;">
                <button type="button" class="btn btn-secondary" onclick="closeModal('modal-editar-grupo')">Cancelar</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Guardar Cambios</button>
            </div>
        </form>
    </div>
</div>

<!-- ==========================================================
     MODAL: ASIGNAR / INSCRIBIR ALUMNO
=========================================================== -->
<?php if ($grupoActivo): ?>
<div class="modal-overlay" id="modal-asignar-alumno">
    <div class="modal" style="max-width:500px;">
        <div class="modal-header">
            <h3 class="modal-title"><i class="fas fa-user-plus" style="color:var(--accent);margin-right:8px;"></i> Inscribir Alumno</h3>
            <button class="modal-close" onclick="closeModal('modal-asignar-alumno')">&times;</button>
        </div>

        <form action="<?= BASE_URL ?>/grupos/asignar" method="POST">
            <input type="hidden" name="id_grupo" value="<?= $grupoActivo['id'] ?>" />

            <div style="background:var(--bg-input);padding:12px;border-radius:var(--radius-sm);margin-bottom:18px;border:1px solid var(--border);">
                <div style="font-size:12px;color:var(--text-muted);">Inscribiendo en:</div>
                <strong style="font-size:15px;"><?= htmlspecialchars($grupoActivo['nombre']) ?></strong>
                <div style="font-size:12px;color:var(--accent);margin-top:3px;"><?= htmlspecialchars($grupoActivo['dias_horarios']) ?></div>
            </div>

            <?php if (empty($alumnosDisponibles)): ?>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i>
                    <span>No hay alumnos activos disponibles para agregar (todos los alumnos ya están inscritos o no hay alumnos activos registrados).</span>
                </div>
            <?php else: ?>
                <div class="form-group">
                    <label class="form-label" for="select-alumno-disponible">Seleccionar Alumno Activo *</label>
                    <select id="select-alumno-disponible" name="id_alumno" class="form-control" required>
                        <option value="">-- Seleccionar Alumno --</option>
                        <?php foreach ($alumnosDisponibles as $ad): ?>
                            <option value="<?= $ad['id'] ?>">
                                <?= htmlspecialchars($ad['apellido'] . ', ' . $ad['nombre']) ?> (DNI: <?= $ad['dni'] ?> - <?= $ad['cinturon_nombre'] ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            <?php endif; ?>

            <div style="display:flex;justify-content:flex-end;gap:12px;margin-top:20px;">
                <button type="button" class="btn btn-secondary" onclick="closeModal('modal-asignar-alumno')">Cancelar</button>
                <?php if (!empty($alumnosDisponibles)): ?>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-plus"></i> Inscribir</button>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<script>
function abrirEditarGrupo(g) {
    document.getElementById('edit-id-grupo').value = g.id;
    document.getElementById('edit-nombre-grupo').value = g.nombre;
    document.getElementById('edit-dias-horarios').value = g.dias_horarios;
    document.getElementById('edit-estado-grupo').value = g.estado;
    document.getElementById('edit-desc-grupo').value = g.descripcion || '';
    openModal('modal-editar-grupo');
}
</script>

<?php require_once VIEWS_PATH . '/layouts/footer.php'; ?>
