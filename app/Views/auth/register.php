<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Crear Cuenta - TKD Manager</title>
    <meta name="description" content="Registro de profesores y administradores en TKD Manager." />
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Outfit:wght@600;700;800;900&display=swap" rel="stylesheet">
    <!-- Estilos CSS Reutilizados -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/main.css" />
</head>
<body>

    <!-- NAVBAR SIMPLE -->
    <nav class="navbar" id="main-navbar">
        <div class="nav-container">
            <a href="<?= BASE_URL ?>/login" class="nav-brand">
                <span class="brand-icon"><i class="fas fa-medal"></i></span>
                TKD Manager
            </a>
            <div class="nav-right">
                <a href="<?= BASE_URL ?>/login" class="btn btn-outline btn-sm">
                    <i class="fas fa-sign-in-alt"></i> Iniciar Sesión
                </a>
                <button class="theme-toggle-btn" id="nav-theme-toggle" aria-label="Alternar modo oscuro" title="Alternar modo oscuro">
                    <i class="fas fa-moon" id="nav-theme-icon"></i>
                </button>
            </div>
        </div>
    </nav>

    <div class="auth-page">
        <div class="auth-card" style="max-width:460px;">
            <div class="auth-logo">
                <div class="auth-logo-icon">
                    <i class="fas fa-user-plus"></i>
                </div>
                <h1>Crear Cuenta</h1>
                <p>Registro para Profesores e Instructores</p>
            </div>

            <!-- MENSAJE DE ERROR -->
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i>
                    <span><?= htmlspecialchars($error) ?></span>
                </div>
            <?php endif; ?>

            <form action="<?= BASE_URL ?>/register" method="POST" id="register-form">
                <div class="form-group">
                    <label class="form-label" for="nombre">Nombre Completo *</label>
                    <div class="input-icon-wrap">
                        <i class="fas fa-user"></i>
                        <input type="text" id="nombre" name="nombre" class="form-control" placeholder="Ej: Sabonim Carlos Ruiz" required autofocus />
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="email">Correo Electrónico *</label>
                    <div class="input-icon-wrap">
                        <i class="fas fa-envelope"></i>
                        <input type="email" id="email" name="email" class="form-control" placeholder="tu@email.com" required autocomplete="email" />
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">Contraseña *</label>
                    <div class="input-icon-wrap">
                        <i class="fas fa-lock"></i>
                        <input type="password" id="password" name="password" class="form-control" placeholder="Mínimo 6 caracteres" required minlength="6" autocomplete="new-password" />
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="password_confirm">Confirmar Contraseña *</label>
                    <div class="input-icon-wrap">
                        <i class="fas fa-check-double"></i>
                        <input type="password" id="password_confirm" name="password_confirm" class="form-control" placeholder="Repite tu contraseña" required minlength="6" autocomplete="new-password" />
                    </div>
                </div>

                <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;margin-top:10px;" id="submit-btn">
                    <i class="fas fa-user-check"></i> Registrarse e Iniciar Sesión
                </button>
            </form>

            <div class="auth-footer" style="margin-top:24px;">
                ¿Ya tienes una cuenta? <a href="<?= BASE_URL ?>/login" style="font-weight:700;">Inicia sesión</a>
            </div>
        </div>
    </div>

    <!-- Scripts de Modo Oscuro -->
    <script>
        const themeToggleBtn = document.getElementById('nav-theme-toggle');
        const themeIcon = document.getElementById('nav-theme-icon');

        function applyTheme(theme) {
            if (theme === 'dark') {
                document.body.classList.add('dark-mode');
                if (themeIcon) {
                    themeIcon.classList.remove('fa-moon');
                    themeIcon.classList.add('fa-sun');
                }
            } else {
                document.body.classList.remove('dark-mode');
                if (themeIcon) {
                    themeIcon.classList.remove('fa-sun');
                    themeIcon.classList.add('fa-moon');
                }
            }
        }

        const savedTheme = localStorage.getItem('tkd_theme') || 'light';
        applyTheme(savedTheme);

        if (themeToggleBtn) {
            themeToggleBtn.addEventListener('click', () => {
                const isDark = document.body.classList.contains('dark-mode');
                const newTheme = isDark ? 'light' : 'dark';
                localStorage.setItem('tkd_theme', newTheme);
                applyTheme(newTheme);
            });
        }
    </script>
</body>
</html>
