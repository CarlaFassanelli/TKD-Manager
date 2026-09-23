<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= htmlspecialchars($pageTitle ?? 'TKD Manager') ?> - Sistema de Gestión de Taekwondo</title>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Outfit:wght@600;700;800;900&display=swap" rel="stylesheet">
    <!-- Estilos CSS Reutilizados -->
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/main.css" />
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/dashboard.css" />
</head>
<body>

    <!-- NAVBAR SUPERIOR -->
    <nav class="navbar" id="main-navbar">
        <div class="nav-container">
            <a href="<?= BASE_URL ?>/dashboard" class="nav-brand">
                <span class="brand-icon"><i class="fas fa-medal"></i></span>
                TKD Manager
            </a>
            <div class="nav-right">
                <button class="theme-toggle-btn" id="nav-theme-toggle" aria-label="Alternar modo oscuro" title="Alternar modo oscuro">
                    <i class="fas fa-moon" id="nav-theme-icon"></i>
                </button>
            </div>
        </div>
    </nav>

    <div class="dashboard-layout">
