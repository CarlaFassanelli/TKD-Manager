<?php
$pageTitle = 'Gestión de Alumnos';
$activeNav = 'alumnos';
require_once VIEWS_PATH . '/layouts/header.php';
require_once VIEWS_PATH . '/layouts/sidebar.php';
?>

<main class="main-content">
    <!-- TOPBAR -->
    <div class="topbar">
        <div class="topbar-left">
            <h1>Alumnos y Cinturones</h1>
            <p>Listado general, inscripciones y control de graduaciones.</p>
        </div>
        <div class="topbar-actions">
            <button class="btn btn-primary" onclick="openModal('modal-nuevo-alumno')">
                <i class="fas fa-user-plus"></i> Nuevo Alumno
            </button>
        </div>
    </div>

    <!-- ALERTAS / MENSAJES -->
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

    <!-- FILTROS Y BÚSQUEDA -->
    <div class="card" style="margin-bottom:24px;padding:18px 24px;">
        <form method="GET" action="<?= BASE_URL ?>/alumnos" style="display:flex;gap:16px;align-items:center;flex-wrap:wrap;">
            <div class="search-bar" style="max-width:320px;flex:1;">
                <i class="fas fa-search"></i>
                <input type="text" name="q" value="<?= htmlspecialchars($busqueda ?? '') ?>" placeholder="Buscar por nombre, apellido, DNI..." />
            </div>

            <div class="store-selector">
                <label for="estado"><i class="fas fa-filter"></i> Estado:</label>
                <select name="estado" id="estado" onchange="this.form.submit()">
                    <option value="">Todos</option>
                    <option value="activo" <?= ($estadoFiltro ?? '') === 'activo' ? 'selected' : '' ?>>Solo Activos</option>
                    <option value="inactivo" <?= ($estadoFiltro ?? '') === 'inactivo' ? 'selected' : '' ?>>Inactivos</option>
                </select>
            </div>

            <button type="submit" class="btn btn-secondary btn-sm">
                <i class="fas fa-filter"></i> Filtrar
            </button>

            <?php if (!empty($busqueda) || !empty($estadoFiltro)): ?>
                <a href="<?= BASE_URL ?>/alumnos" class="btn btn-ghost btn-sm">
                    <i class="fas fa-times"></i> Limpiar
                </a>
            <?php endif; ?>
        </form>
    </div>

    <!-- TABLA DE ALUMNOS -->
    <div class="card">
        <?php if (empty($alumnos)): ?>
            <div class="empty-state">
                <i class="fas fa-user-ninja"></i>
                <h3>No se encontraron alumnos</h3>
                <p>No hay alumnos que coincidan con los criterios de búsqueda.</p>
                <button class="btn btn-primary" onclick="openModal('modal-nuevo-alumno')">
                    <i class="fas fa-user-plus"></i> Registrar Primer Alumno
                </button>
            </div>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Alumno</th>
                            <th>DNI</th>
                            <th>Cinturón Actual</th>
                            <th>Contacto</th>
                            <th>Fecha Ingreso</th>
                            <th>Estado</th>
                            <th style="text-align:right;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($alumnos as $al): ?>
                            <tr>
                                <td>
                                    <div style="display:flex;align-items:center;gap:12px;">
                                        <div class="sidebar-avatar" style="width:36px;height:36px;font-size:14px;border-radius:50%;">
                                            <?= strtoupper(substr($al['nombre'], 0, 1)) ?>
                                        </div>
                                        <div>
                                            <strong style="font-size:15px;"><?= htmlspecialchars($al['apellido'] . ', ' . $al['nombre']) ?></strong>
                                            <?php if (!empty($al['fecha_nacimiento'])): ?>
                                                <div style="font-size:12px;color:var(--text-muted);">
                                                    <?= date('d/m/Y', strtotime($al['fecha_nacimiento'])) ?> (<?= date_diff(date_create($al['fecha_nacimiento']), date_create('today'))->y ?> años)
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </td>
                                <td><strong><?= htmlspecialchars($al['dni']) ?></strong></td>
                                <td>
                                    <span class="badge" style="background:<?= htmlspecialchars($al['color_hex']) ?>; color:<?= htmlspecialchars($al['color_texto']) ?>; border:1px solid rgba(0,0,0,0.18); font-weight:800;">
                                        <i class="fas fa-award"></i> <?= htmlspecialchars($al['cinturon_nombre']) ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if (!empty($al['telefono'])): ?>
                                        <div><i class="fas fa-phone" style="font-size:11px;color:var(--text-muted);"></i> <?= htmlspecialchars($al['telefono']) ?></div>
                                    <?php endif; ?>
                                    <?php if (!empty($al['email'])): ?>
                                        <div style="font-size:12px;color:var(--text-muted);"><i class="fas fa-envelope" style="font-size:11px;"></i> <?= htmlspecialchars($al['email']) ?></div>
                                    <?php endif; ?>
                                </td>
                                <td><?= date('d/m/Y', strtotime($al['fecha_ingreso'])) ?></td>
                                <td>
                                    <?php if ($al['estado'] === 'activo'): ?>
                                        <span class="badge badge-success"><i class="fas fa-check"></i> Activo</span>
                                    <?php else: ?>
                                        <span class="badge badge-danger"><i class="fas fa-ban"></i> Inactivo</span>
                                    <?php endif; ?>
                                </td>
                                <td style="text-align:right;">
                                    <div style="display:inline-flex;gap:6px;">
                                        <!-- Graduar -->
                                        <button class="btn btn-sm btn-ghost" title="Graduar / Ascender Cinturón" onclick='abrirGraduar(<?= json_encode($al) ?>)'>
                                            <i class="fas fa-award"></i>
                                        </button>
                                        <!-- Ver Historial -->
                                        <a href="<?= BASE_URL ?>/alumnos/historial?id=<?= $al['id'] ?>" class="btn btn-sm btn-secondary" title="Ver Ficha e Historial">
                                            <i class="fas fa-history"></i>
                                        </a>
                                        <!-- Editar -->
                                        <button class="btn btn-sm btn-secondary" title="Editar datos" onclick='abrirEditar(<?= json_encode($al) ?>)'>
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <!-- Eliminar (Solo Admin) -->
                                        <?php if (($_SESSION['usuario_rol'] ?? '') === 'admin'): ?>
                                            <form action="<?= BASE_URL ?>/alumnos/eliminar" method="POST" style="display:inline;" onsubmit="return confirm('¿Seguro que deseas eliminar a <?= addslashes($al['nombre'] . ' ' . $al['apellido']) ?>?');">
                                                <input type="hidden" name="id" value="<?= $al['id'] ?>" />
                                                <button type="submit" class="btn btn-sm btn-danger" title="Eliminar Alumno (Solo Administrador)">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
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
     MODAL: NUEVO ALUMNO
=========================================================== -->
<div class="modal-overlay" id="modal-nuevo-alumno">
    <div class="modal" style="max-width:600px;">
        <div class="modal-header">
            <h3 class="modal-title"><i class="fas fa-user-plus" style="color:var(--accent);margin-right:8px;"></i> Registrar Nuevo Alumno</h3>
            <button class="modal-close" onclick="closeModal('modal-nuevo-alumno')">&times;</button>
        </div>

        <form action="<?= BASE_URL ?>/alumnos/crear" method="POST">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                <div class="form-group">
                    <label class="form-label" for="nuevo-nombre">Nombre *</label>
                    <input type="text" id="nuevo-nombre" name="nombre" class="form-control" placeholder="Ej: Lucas" required />
                </div>
                <div class="form-group">
                    <label class="form-label" for="nuevo-apellido">Apellido *</label>
                    <input type="text" id="nuevo-apellido" name="apellido" class="form-control" placeholder="Ej: Pérez" required />
                </div>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                <div class="form-group">
                    <label class="form-label" for="nuevo-dni">DNI / Documento *</label>
                    <input type="text" id="nuevo-dni" name="dni" class="form-control" placeholder="Sin puntos ni espacios" required />
                </div>
                <div class="form-group">
                    <label class="form-label" for="nuevo-cinturon">Cinturón Inicial *</label>
                    <select id="nuevo-cinturon" name="id_cinturon_actual" class="form-control" required>
                        <?php foreach ($cinturones as $c): ?>
                            <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nombre']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                <div class="form-group">
                    <label class="form-label" for="nuevo-nacimiento">Fecha de Nacimiento</label>
                    <input type="date" id="nuevo-nacimiento" name="fecha_nacimiento" class="form-control" />
                </div>
                <div class="form-group">
                    <label class="form-label" for="nuevo-ingreso">Fecha de Ingreso</label>
                    <input type="date" id="nuevo-ingreso" name="fecha_ingreso" class="form-control" value="<?= date('Y-m-d') ?>" required />
                </div>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                <div class="form-group">
                    <label class="form-label" for="nuevo-telefono">Teléfono / WhatsApp</label>
                    <input type="tel" id="nuevo-telefono" name="telefono" class="form-control" placeholder="Ej: 11 2345-6789" />
                </div>
                <div class="form-group">
                    <label class="form-label" for="nuevo-email">Correo Electrónico</label>
                    <input type="email" id="nuevo-email" name="email" class="form-control" placeholder="alumno@correo.com" />
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="nuevo-estado">Estado</label>
                <select id="nuevo-estado" name="estado" class="form-control">
                    <option value="activo" selected>Activo</option>
                    <option value="inactivo">Inactivo</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="nuevo-obs">Observaciones / Ficha Médica</label>
                <textarea id="nuevo-obs" name="observaciones" class="form-control" placeholder="Alergias, tutor a cargo, detalles adicionales..." rows="2"></textarea>
            </div>

            <div style="display:flex;justify-content:flex-end;gap:12px;margin-top:20px;">
                <button type="button" class="btn btn-secondary" onclick="closeModal('modal-nuevo-alumno')">Cancelar</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Guardar Alumno</button>
            </div>
        </form>
    </div>
</div>

<!-- ==========================================================
     MODAL: EDITAR ALUMNO
=========================================================== -->
<div class="modal-overlay" id="modal-editar-alumno">
    <div class="modal" style="max-width:600px;">
        <div class="modal-header">
            <h3 class="modal-title"><i class="fas fa-user-edit" style="color:var(--accent);margin-right:8px;"></i> Editar Alumno</h3>
            <button class="modal-close" onclick="closeModal('modal-editar-alumno')">&times;</button>
        </div>

        <form action="<?= BASE_URL ?>/alumnos/editar" method="POST">
            <input type="hidden" id="edit-id" name="id" value="" />

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                <div class="form-group">
                    <label class="form-label" for="edit-nombre">Nombre *</label>
                    <input type="text" id="edit-nombre" name="nombre" class="form-control" required />
                </div>
                <div class="form-group">
                    <label class="form-label" for="edit-apellido">Apellido *</label>
                    <input type="text" id="edit-apellido" name="apellido" class="form-control" required />
                </div>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                <div class="form-group">
                    <label class="form-label" for="edit-dni">DNI / Documento *</label>
                    <input type="text" id="edit-dni" name="dni" class="form-control" required />
                </div>
                <div class="form-group">
                    <label class="form-label" for="edit-estado">Estado</label>
                    <select id="edit-estado" name="estado" class="form-control">
                        <option value="activo">Activo</option>
                        <option value="inactivo">Inactivo</option>
                    </select>
                </div>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                <div class="form-group">
                    <label class="form-label" for="edit-nacimiento">Fecha de Nacimiento</label>
                    <input type="date" id="edit-nacimiento" name="fecha_nacimiento" class="form-control" />
                </div>
                <div class="form-group">
                    <label class="form-label" for="edit-ingreso">Fecha de Ingreso</label>
                    <input type="date" id="edit-ingreso" name="fecha_ingreso" class="form-control" required />
                </div>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                <div class="form-group">
                    <label class="form-label" for="edit-telefono">Teléfono</label>
                    <input type="tel" id="edit-telefono" name="telefono" class="form-control" />
                </div>
                <div class="form-group">
                    <label class="form-label" for="edit-email">Correo Electrónico</label>
                    <input type="email" id="edit-email" name="email" class="form-control" />
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="edit-obs">Observaciones</label>
                <textarea id="edit-obs" name="observaciones" class="form-control" rows="2"></textarea>
            </div>

            <div style="display:flex;justify-content:flex-end;gap:12px;margin-top:20px;">
                <button type="button" class="btn btn-secondary" onclick="closeModal('modal-editar-alumno')">Cancelar</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Guardar Cambios</button>
            </div>
        </form>
    </div>
</div>

<!-- ==========================================================
     MODAL: GRADUAR CINTURÓN
=========================================================== -->
<div class="modal-overlay" id="modal-graduar-alumno">
    <div class="modal" style="max-width:480px;">
        <div class="modal-header">
            <h3 class="modal-title"><i class="fas fa-award" style="color:var(--accent);margin-right:8px;"></i> Graduar Alumno</h3>
            <button class="modal-close" onclick="closeModal('modal-graduar-alumno')">&times;</button>
        </div>

        <form action="<?= BASE_URL ?>/alumnos/graduar" method="POST">
            <input type="hidden" id="graduar-id-alumno" name="id_alumno" value="" />

            <div style="background:var(--bg-input);padding:14px;border-radius:var(--radius-sm);margin-bottom:20px;border:1px solid var(--border);">
                <div style="font-size:13px;color:var(--text-muted);">Alumno:</div>
                <strong id="graduar-nombre-alumno" style="font-size:16px;">-</strong>
                <div style="margin-top:6px;font-size:13px;">
                    Cinturón actual: <span id="graduar-cinturon-actual" class="badge badge-accent">-</span>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="graduar-nuevo-cinturon">Nuevo Cinturón *</label>
                <select id="graduar-nuevo-cinturon" name="id_cinturon" class="form-control" required>
                    <?php foreach ($cinturones as $c): ?>
                        <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="graduar-fecha">Fecha de Graduación / Examen *</label>
                <input type="date" id="graduar-fecha" name="fecha_graduacion" class="form-control" value="<?= date('Y-m-d') ?>" required />
            </div>

            <div class="form-group">
                <label class="form-label" for="graduar-obs">Observaciones del Examen</label>
                <textarea id="graduar-obs" name="observaciones" class="form-control" placeholder="Mesa de examen, puntaje, mesa evaluadora..." rows="2"></textarea>
            </div>

            <div style="display:flex;justify-content:flex-end;gap:12px;margin-top:20px;">
                <button type="button" class="btn btn-secondary" onclick="closeModal('modal-graduar-alumno')">Cancelar</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-medal"></i> Confirmar Graduación</button>
            </div>
        </form>
    </div>
</div>

<script>
function abrirEditar(al) {
    document.getElementById('edit-id').value = al.id;
    document.getElementById('edit-nombre').value = al.nombre;
    document.getElementById('edit-apellido').value = al.apellido;
    document.getElementById('edit-dni').value = al.dni;
    document.getElementById('edit-estado').value = al.estado;
    document.getElementById('edit-nacimiento').value = al.fecha_nacimiento || '';
    document.getElementById('edit-ingreso').value = al.fecha_ingreso || '';
    document.getElementById('edit-telefono').value = al.telefono || '';
    document.getElementById('edit-email').value = al.email || '';
    document.getElementById('edit-obs').value = al.observaciones || '';
    openModal('modal-editar-alumno');
}

function abrirGraduar(al) {
    document.getElementById('graduar-id-alumno').value = al.id;
    document.getElementById('graduar-nombre-alumno').textContent = al.nombre + ' ' + al.apellido;
    document.getElementById('graduar-cinturon-actual').textContent = al.cinturon_nombre;
    
    // Preseleccionar el siguiente cinturón si existe
    const select = document.getElementById('graduar-nuevo-cinturon');
    const ordenActual = parseInt(al.cinturon_orden) || 1;
    const siguienteId = parseInt(al.id_cinturon_actual) + 1;
    if (select.querySelector(`option[value="${siguienteId}"]`)) {
        select.value = siguienteId;
    } else {
        select.value = al.id_cinturon_actual;
    }

    openModal('modal-graduar-alumno');
}
</script>

<?php require_once VIEWS_PATH . '/layouts/footer.php'; ?>
