<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>TKD Manager — Sistema de Gestión para Academias de Taekwondo</title>
    <meta name="description" content="TKD Manager te permite administrar alumnos, grupos, asistencias, cuotas y el progreso de tu academia de Taekwondo desde un solo lugar." />
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Outfit:wght@600;700;800;900&display=swap" rel="stylesheet">
    <!-- Estilos CSS Reutilizados -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/main.css" />
    <style>
        /* =============================================
           LANDING PAGE — STITCH DESIGN SYSTEM
        ============================================= */

        /* --- HERO --- */
        .hero {
            min-height: calc(100vh - var(--nav-h));
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 130px 24px 90px;
            background: radial-gradient(circle at 50% 15%, rgba(30, 58, 95, 0.08) 0%, transparent 65%), var(--bg-primary);
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: -160px;
            right: -100px;
            width: 480px;
            height: 480px;
            background: radial-gradient(circle, rgba(192, 57, 43, 0.08) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        .hero::after {
            content: '';
            position: absolute;
            bottom: -100px;
            left: -100px;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(30, 58, 95, 0.08) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        .hero-content {
            max-width: 780px;
            position: relative;
            z-index: 1;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--bg-card);
            color: var(--primary);
            padding: 7px 18px;
            border-radius: var(--radius-full);
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 28px;
            border: 1px solid var(--border);
            box-shadow: var(--shadow-sm);
            letter-spacing: 0.02em;
        }

        .hero-badge i {
            color: var(--accent);
        }

        .hero h1 {
            font-size: clamp(34px, 5.5vw, 54px);
            font-weight: 900;
            line-height: 1.15;
            letter-spacing: -0.03em;
            color: var(--text-primary);
            margin-bottom: 22px;
        }

        .hero h1 .accent-text {
            color: var(--accent);
            position: relative;
            display: inline-block;
        }

        .hero-subtitle {
            font-size: clamp(16px, 2.2vw, 18px);
            color: var(--text-secondary);
            line-height: 1.7;
            max-width: 620px;
            margin: 0 auto 38px;
        }

        .hero-buttons {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 14px;
            flex-wrap: wrap;
        }

        /* --- SECCIONES GENERALES --- */
        .landing-section {
            padding: 90px 24px;
        }

        .landing-section.alt-bg {
            background: var(--bg-secondary);
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
        }

        .section-inner {
            max-width: 1140px;
            margin: 0 auto;
        }

        .section-header {
            text-align: center;
            margin-bottom: 56px;
        }

        .section-header h2 {
            font-size: clamp(26px, 3.8vw, 36px);
            font-weight: 800;
            letter-spacing: -0.03em;
            color: var(--text-primary);
            margin-bottom: 12px;
        }

        .section-header p {
            font-size: 16px;
            color: var(--text-secondary);
            max-width: 560px;
            margin: 0 auto;
        }

        /* --- TARJETAS DE FUNCIONALIDADES --- */
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 24px;
        }

        .feature-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 32px 28px;
            transition: var(--transition);
            box-shadow: var(--shadow-sm);
        }

        .feature-card:hover {
            border-color: var(--border-light);
            transform: translateY(-4px);
            box-shadow: var(--shadow-md);
        }

        .feature-icon {
            width: 52px;
            height: 52px;
            background: var(--primary-subtle);
            border: 1px solid rgba(30, 58, 95, 0.12);
            border-radius: var(--radius);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            color: var(--primary);
            margin-bottom: 20px;
            transition: var(--transition-fast);
        }

        .feature-card:hover .feature-icon {
            background: var(--primary);
            color: #ffffff;
            transform: scale(1.05);
        }

        .feature-card h3 {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 10px;
            color: var(--text-primary);
        }

        .feature-card p {
            font-size: 14px;
            color: var(--text-secondary);
            line-height: 1.65;
        }

        /* --- PASOS (CÓMO FUNCIONA) --- */
        .steps-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(290px, 1fr));
            gap: 32px;
        }

        .step-card {
            text-align: center;
            padding: 36px 26px;
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
        }

        .step-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-md);
        }

        .step-number {
            width: 56px;
            height: 56px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: #ffffff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            font-weight: 800;
            font-family: var(--font-heading);
            margin: 0 auto 22px;
            box-shadow: 0 6px 18px var(--primary-glow);
        }

        .step-card h3 {
            font-size: 19px;
            font-weight: 700;
            margin-bottom: 10px;
            color: var(--text-primary);
        }

        .step-card p {
            font-size: 14px;
            color: var(--text-secondary);
            line-height: 1.7;
        }

        /* --- CTA FINAL --- */
        .cta-section {
            padding: 90px 24px;
            text-align: center;
            background: var(--bg-primary);
        }

        .cta-card {
            max-width: 680px;
            margin: 0 auto;
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: var(--radius-xl);
            padding: 56px 44px;
            box-shadow: var(--shadow-lg);
            position: relative;
            overflow: hidden;
        }

        .cta-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary) 0%, var(--accent) 100%);
        }

        .cta-card h2 {
            font-size: clamp(24px, 3.4vw, 32px);
            font-weight: 800;
            margin-bottom: 28px;
            color: var(--text-primary);
            letter-spacing: -0.02em;
            line-height: 1.3;
        }

        .cta-card .cta-link {
            display: block;
            margin-top: 22px;
            font-size: 14px;
            color: var(--text-secondary);
        }

        .cta-card .cta-link a {
            font-weight: 700;
            color: var(--primary);
        }

        .cta-card .cta-link a:hover {
            color: var(--accent);
            text-decoration: underline;
        }

        /* --- FOOTER --- */
        .landing-footer {
            text-align: center;
            padding: 32px 24px;
            border-top: 1px solid var(--border);
            font-size: 13px;
            color: var(--text-muted);
            background: var(--bg-card);
        }

        /* --- RESPONSIVE --- */
        @media (max-width: 768px) {
            .hero {
                padding: 110px 20px 70px;
            }

            .landing-section {
                padding: 60px 20px;
            }

            .features-grid {
                grid-template-columns: 1fr;
            }

            .steps-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .cta-card {
                padding: 38px 24px;
            }

            .hero-buttons .btn {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>

    <!-- ===== NAVBAR ===== -->
    <nav class="navbar" id="main-navbar">
        <div class="nav-container">
            <a href="<?= BASE_URL ?>/" class="nav-brand">
                <span class="brand-icon"><i class="fas fa-medal"></i></span>
                TKD Manager
            </a>
            <div class="nav-right">
                <a href="<?= BASE_URL ?>/login" class="btn btn-secondary btn-sm" id="nav-login-btn">
                    <i class="fas fa-sign-in-alt"></i> Iniciar sesión
                </a>
                <a href="<?= BASE_URL ?>/register" class="btn btn-primary btn-sm" id="nav-register-btn">
                    <i class="fas fa-user-plus"></i> Registrarse
                </a>
                <button class="theme-toggle-btn" id="nav-theme-toggle" aria-label="Alternar modo oscuro" title="Alternar modo oscuro">
                    <i class="fas fa-moon" id="nav-theme-icon"></i>
                </button>
            </div>
        </div>
    </nav>

    <!-- ===== HERO ===== -->
    <section class="hero" id="hero">
        <div class="hero-content">
            <div class="hero-badge">
                <i class="fas fa-bolt"></i> Sistema de gestión para academias
            </div>
            <h1>Gestioná tu academia de Taekwondo de forma <span class="accent-text">simple y profesional.</span></h1>
            <p class="hero-subtitle">TKD Manager te permite administrar alumnos, grupos, asistencias, cuotas y el progreso de tu academia desde un solo lugar.</p>
            <div class="hero-buttons">
                <a href="<?= BASE_URL ?>/login" class="btn btn-primary btn-lg" id="hero-login-btn">
                    <i class="fas fa-sign-in-alt"></i> Iniciar sesión
                </a>
                <a href="<?= BASE_URL ?>/register" class="btn btn-outline btn-lg" id="hero-register-btn">
                    <i class="fas fa-user-plus"></i> Registrarse
                </a>
            </div>
        </div>
    </section>

    <!-- ===== FUNCIONALIDADES ===== -->
    <section class="landing-section alt-bg" id="funcionalidades">
        <div class="section-inner">
            <div class="section-header">
                <h2>Todo lo que necesitás para gestionar tu academia</h2>
                <p>Herramientas diseñadas para simplificar la administración diaria de tu escuela de Taekwondo.</p>
            </div>
            <div class="features-grid">
                <!-- Alumnos y cinturones -->
                <div class="feature-card" id="feature-alumnos">
                    <div class="feature-icon"><i class="fas fa-user-graduate"></i></div>
                    <h3>Alumnos y cinturones</h3>
                    <p>Gestión completa de alumnos con seguimiento de su progreso y graduaciones.</p>
                </div>
                <!-- Grupos y clases -->
                <div class="feature-card" id="feature-grupos">
                    <div class="feature-icon"><i class="fas fa-users"></i></div>
                    <h3>Grupos y clases</h3>
                    <p>Organización de grupos por categorías, horarios e inscripciones de alumnos.</p>
                </div>
                <!-- Asistencias -->
                <div class="feature-card" id="feature-asistencias">
                    <div class="feature-icon"><i class="fas fa-clipboard-check"></i></div>
                    <h3>Asistencias</h3>
                    <p>Registro y control de asistencia diaria de todos los alumnos de la academia.</p>
                </div>
                <!-- Cuotas y pagos -->
                <div class="feature-card" id="feature-cuotas">
                    <div class="feature-icon"><i class="fas fa-money-bill-wave"></i></div>
                    <h3>Cuotas y pagos</h3>
                    <p>Control de cuotas mensuales, pagos pendientes e ingresos registrados.</p>
                </div>
                <!-- Historial de cinturones -->
                <div class="feature-card" id="feature-historial">
                    <div class="feature-icon"><i class="fas fa-medal"></i></div>
                    <h3>Historial de cinturones</h3>
                    <p>Seguimiento detallado de graduaciones y evolución de cada alumno.</p>
                </div>
                <!-- Dashboard -->
                <div class="feature-card" id="feature-dashboard">
                    <div class="feature-icon"><i class="fas fa-chart-line"></i></div>
                    <h3>Dashboard</h3>
                    <p>Resumen general con la información más importante de tu academia en un solo vistazo.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== CÓMO FUNCIONA ===== -->
    <section class="landing-section" id="como-funciona">
        <div class="section-inner">
            <div class="section-header">
                <h2>¿Cómo funciona?</h2>
                <p>Empezá a gestionar tu academia en 3 simples pasos.</p>
            </div>
            <div class="steps-grid">
                <div class="step-card" id="step-1">
                    <div class="step-number">1</div>
                    <h3>Registrate</h3>
                    <p>Creá tu cuenta para acceder al sistema de gestión de tu academia.</p>
                </div>
                <div class="step-card" id="step-2">
                    <div class="step-number">2</div>
                    <h3>Organizá tu academia</h3>
                    <p>Administrá alumnos, grupos, clases y registrá la asistencia diaria.</p>
                </div>
                <div class="step-card" id="step-3">
                    <div class="step-number">3</div>
                    <h3>Controlá todo desde tu panel</h3>
                    <p>Gestioná cuotas, pagos y seguí el progreso de todos tus alumnos.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== CTA FINAL ===== -->
    <section class="cta-section" id="cta">
        <div class="cta-card">
            <h2>Comenzá a gestionar tu academia de una manera más simple.</h2>
            <a href="<?= BASE_URL ?>/register" class="btn btn-primary btn-lg" id="cta-register-btn">
                <i class="fas fa-user-plus"></i> Crear cuenta
            </a>
            <div class="cta-link">
                ¿Ya tenés una cuenta? <a href="<?= BASE_URL ?>/login">Iniciá sesión</a>
            </div>
        </div>
    </section>

    <!-- ===== FOOTER ===== -->
    <footer class="landing-footer" id="landing-footer">
        <p>&copy; <?= date('Y') ?> TKD Manager — Sistema de Gestión para Academias de Taekwondo</p>
    </footer>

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

        // Navbar scroll effect
        window.addEventListener('scroll', () => {
            const nav = document.getElementById('main-navbar');
            if (nav) {
                nav.classList.toggle('scrolled', window.scrollY > 20);
            }
        });
    </script>
</body>
</html>
