        <!-- SIDEBAR DE NAVEGACIÓN -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <div class="sidebar-user">
                    <div class="sidebar-avatar-wrap">
                        <div class="sidebar-avatar" id="sidebar-avatar">
                            <?= strtoupper(substr($_SESSION['usuario_nombre'] ?? 'P', 0, 1)) ?>
                        </div>
                        <div class="sidebar-status-dot"></div>
                    </div>
                    <div class="sidebar-user-info">
                        <div class="sidebar-username"><?= htmlspecialchars($_SESSION['usuario_nombre'] ?? 'Profesor') ?></div>
                        <div class="sidebar-role"><?= (($_SESSION['usuario_rol'] ?? '') === 'admin') ? 'ADMINISTRADOR' : 'PROFESOR' ?></div>
                    </div>
                </div>
            </div>

            <nav class="sidebar-nav">
                <div class="sidebar-section-label">Principal</div>
                <a href="<?= BASE_URL ?>/dashboard" class="sidebar-link <?= ($activeNav ?? '') === 'dashboard' ? 'active' : '' ?>">
                    <i class="fas fa-th-large"></i> Dashboard
                </a>

                <div class="sidebar-section-label">Academia</div>
                <a href="<?= BASE_URL ?>/alumnos" class="sidebar-link <?= ($activeNav ?? '') === 'alumnos' ? 'active' : '' ?>">
                    <i class="fas fa-user-ninja"></i> Alumnos y Cinturones
                </a>
                <a href="<?= BASE_URL ?>/grupos" class="sidebar-link <?= ($activeNav ?? '') === 'grupos' ? 'active' : '' ?>">
                    <i class="fas fa-users"></i> Grupos y Clases
                </a>
                <a href="<?= BASE_URL ?>/asistencias" class="sidebar-link <?= ($activeNav ?? '') === 'asistencias' ? 'active' : '' ?>">
                    <i class="fas fa-clipboard-check"></i> Asistencias
                </a>
                <a href="<?= BASE_URL ?>/planillas" class="sidebar-link <?= ($activeNav ?? '') === 'planillas' ? 'active' : '' ?>">
                    <i class="fas fa-file-alt"></i> Planillas
                </a>

                <div class="sidebar-section-label">Finanzas</div>
                <a href="<?= BASE_URL ?>/cuotas" class="sidebar-link <?= ($activeNav ?? '') === 'cuotas' ? 'active' : '' ?>">
                    <i class="fas fa-file-invoice-dollar"></i> Cuotas y Pagos
                </a>
            </nav>

            <div class="sidebar-footer">
                <a href="<?= BASE_URL ?>/logout" class="btn btn-secondary" style="width:100%;justify-content:center;">
                    <i class="fas fa-sign-out-alt"></i> Cerrar sesión
                </a>
            </div>
        </aside>

        <div class="sidebar-overlay" id="sidebar-overlay"></div>
        <button class="sidebar-toggle" id="sidebar-toggle" aria-label="Abrir menú"><i class="fas fa-bars"></i></button>
