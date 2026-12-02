<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#104b39">
    <title><?= e($pageTitle) ?> · César Vallejo</title>
    <link rel="stylesheet" href="css/base.css?v=31">
    <link rel="stylesheet" href="css/acceso.css?v=31">
    <link rel="stylesheet" href="css/panel.css?v=31">
    <link rel="stylesheet" href="css/responsive.css?v=31">
    <link rel="stylesheet" href="css/panel_plus.css?v=31">
    <link rel="stylesheet" href="css/modulos.css?v=1">
    <link rel="stylesheet" href="css/interfaz_clara.css?v=1">
    <link rel="stylesheet" href="css/lectura_profesional.css?v=2">
    <link rel="stylesheet" href="css/contrasenas.css?v=1">
    <link rel="stylesheet" href="css/refinamiento_final.css?v=1">
    <script defer src="js/contrasenas.js?v=1"></script>
    <script defer src="js/app.js?v=31"></script>
    <script defer src="js/modulos.js?v=1"></script>
</head>
<body class="app-body">
    <div class="app-shell">
        <aside class="sidebar" id="sidebar">
            <a href="dashboard.php" class="brand">
                <span class="brand-icon"><img src="img/escudo.png" alt="Escudo de César Vallejo"></span>
                <span class="brand-text">
                    <strong>César Vallejo</strong>
                    <small>I.E. N.° 86157 · Huiña</small>
                </span>
            </a>

            <div class="sidebar-section">
                <span class="side-label">ESPACIO DE TRABAJO</span>
                <nav class="side-nav" aria-label="Navegación principal">
                    <a class="<?= $homeClass ?>" href="dashboard.php" <?= $homeClass ? 'aria-current="page"' : '' ?>>
                        <span class="nav-icon" aria-hidden="true">▦</span>
                        <span>Panel principal</span>
                    </a>
                    <?php if ($isAdmin): ?>
                        <a class="<?= $personalClass ?>" href="personal.php" <?= $personalClass ? 'aria-current="page"' : '' ?>>
                            <span class="nav-icon" aria-hidden="true">♙</span>
                            <span>Personal</span>
                        </a>
                        <a class="<?= $cargosClass ?>" href="cargos.php" <?= $cargosClass ? 'aria-current="page"' : '' ?>>
                            <span class="nav-icon" aria-hidden="true">◇</span>
                            <span>Cargos</span>
                        </a>
                        <a class="<?= $active === 'horarios' ? 'selected' : '' ?>" href="horarios.php"><span class="nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M7 3v4m10-4v4M3 10h18"/><circle cx="12" cy="15.5" r="3"/><path d="M12 14v2l1 1"/></svg></span><span>Horarios individuales</span></a>
                        <a class="<?= $active === 'asistencias' ? 'selected' : '' ?>" href="asistencias.php"><span class="nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M7 3v4m10-4v4M3 10h18m5 5 2 2 4-4"/></svg></span><span>Asistencias</span></a>
                        <a class="<?= $active === 'solicitudes' ? 'selected' : '' ?>" href="solicitudes.php"><span class="nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="5" y="3" width="14" height="18" rx="2"/><path d="M9 3h6v3H9zM9 11h6M9 15h6"/></svg></span><span>Solicitudes</span></a>
                        <a class="<?= $active === 'reportes' ? 'selected' : '' ?>" href="reportes.php"><span class="nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 20V11M10 20V5M16 20v-8M22 20V9M2 21h21"/></svg></span><span>Reportes</span></a>
                        <a class="<?= $active === 'usuarios' ? 'selected' : '' ?>" href="usuarios.php"><span class="nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg></span><span>Usuarios y permisos</span></a>
                    <?php else: ?>
                        <a class="<?= $active === 'marcar' ? 'selected' : '' ?>" href="marcar.php"><span class="nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></span><span>Registrar asistencia</span></a>
                        <a class="<?= $active === 'asistencias' ? 'selected' : '' ?>" href="asistencias.php"><span class="nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M7 3v4m10-4v4M3 10h18m5 5 2 2 4-4"/></svg></span><span>Mi historial</span></a>
                        <a class="<?= $active === 'solicitudes' ? 'selected' : '' ?>" href="solicitudes.php"><span class="nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="5" y="3" width="14" height="18" rx="2"/><path d="M9 3h6v3H9zM9 11h6M9 15h6"/></svg></span><span>Mis solicitudes</span></a>
                    <?php endif; ?>
                    <a class="<?= $active === 'cuenta' ? 'selected' : '' ?>" href="mi_cuenta.php"><span class="nav-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="8" cy="15" r="4"/><path d="M11 12l9-9m-3 3 3 3m-5-1 3 3"/></svg></span><span>Mi cuenta y seguridad</span></a>
                </nav>
            </div>
            <div class="sidebar-bottom">
                <div class="side-foot">
                    <span class="side-avatar"><?= e(mb_initial($user['nombres'])) ?></span>
                    <div class="side-identity">
                        <strong><?= e($fullName) ?></strong>
                        <small><?= e($roleLabel) ?></small>
                    </div>
                    <form action="logout.php" method="post" class="logout-form">
                        <?= csrf_field() ?>
                        <button type="submit" title="Cerrar sesión" aria-label="Cerrar sesión"><svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 17l5-5-5-5M15 12H3"/><path d="M12 3h7a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-7"/></svg></button>
                    </form>
                </div>
            </div>
        </aside>

        <div class="mobile-overlay" data-close-menu></div>
        <main class="main-content" id="contenido">
            <header class="topbar">
                <div class="topbar-left">
                    <button class="menu-toggle" type="button" data-menu-toggle aria-label="Abrir menú" aria-expanded="false">☰</button>
                    <div>
                        <span class="top-kicker">I.E. N.° 86157 · SISTEMA DE ASISTENCIA</span>
                        <h1><?= e($pageTitle) ?></h1>
                    </div>
                </div>
                <div class="top-meta">
                    <span class="system-indicator"><span class="status-dot"></span> Sistema local</span>
                    <span class="top-date" data-clock> <?= e(date('d/m/Y H:i')) ?> </span>
                    <span class="top-user-avatar"><?= e(mb_initial($user['nombres'])) ?></span>
                </div>
            </header>
            <?php if ($isAdmin && !seguridad_instalada()): ?>
                <div class="alert alert-error security-setup-banner">Para activar los nuevos módulos de contraseña y correo, <a href="activar_mejoras.php">actualiza la base de datos aquí</a>.</div>
            <?php endif; ?>
            <?php show_flash(); ?>
