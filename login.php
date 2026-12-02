<?php
declare(strict_types=1);
require_once __DIR__ . '/app.php';
if (signed_in()) {
    go(!empty($_SESSION['user']['debe_cambiar_clave']) ? 'mi_cuenta.php' : 'dashboard.php');
}

$total = (int) $cn->query('SELECT COUNT(*) AS total FROM usuarios')->fetch_assoc()['total'];
$error = $total === 0
    ? 'No hay usuarios registrados. Revisa que estés utilizando tu base de datos original.'
    : '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $total > 0) {
    verify_csrf();
    $dni = trim((string) ($_POST['dni'] ?? ''));
    $password = (string) ($_POST['contrasena'] ?? '');
    $attempts = (int) ($_SESSION['login_attempts'] ?? 0);
    $since = (int) ($_SESSION['login_since'] ?? 0);
    if (time() - $since > 120) {
        $attempts = 0;
        $_SESSION['login_since'] = time();
    }

    if ($attempts >= 8) {
        $error = 'Demasiados intentos. Inténtalo nuevamente en unos minutos.';
    } elseif (!preg_match('/^\d{8}$/D', $dni)) {
        $error = 'Ingresa un DNI válido de ocho dígitos.';
    } else {
        $flagSql = seguridad_instalada() ? 'u.debe_cambiar_clave' : '0 AS debe_cambiar_clave';
        $stmt = $cn->prepare('SELECT u.id_usuario, u.id_personal, u.contrasena, u.rol, p.nombres, p.apellidos, p.dni, ' . $flagSql . '
                              FROM usuarios u INNER JOIN personal p ON p.id_personal = u.id_personal
                              WHERE p.dni = ? AND u.estado = 1 AND p.estado = 1 LIMIT 1');
        $stmt->bind_param('s', $dni);
        $stmt->execute();
        $account = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if ($account && password_verify($password, $account['contrasena'])) {
            session_regenerate_id(true);
            unset($account['contrasena']);
            $_SESSION['user'] = $account;
            $_SESSION['authenticated_at'] = time();
            unset($_SESSION['login_attempts'], $_SESSION['login_since']);
            go(!empty($account['debe_cambiar_clave']) ? 'mi_cuenta.php' : 'dashboard.php');
        }
        $_SESSION['login_attempts'] = $attempts + 1;
        $error = 'DNI o contraseña incorrectos, o cuenta desactivada.';
    }
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#103b30">
    <title>Iniciar sesión · I.E. César Vallejo</title>
    <link rel="stylesheet" href="css/base.css?v=31">
    <link rel="stylesheet" href="css/bienvenida.css?v=31">
    <link rel="stylesheet" href="css/login_final.css?v=1">
    <link rel="stylesheet" href="css/contrasenas.css?v=1">
    <script defer src="js/contrasenas.js?v=1"></script>
    <script defer src="js/app.js?v=31"></script>
    <script defer src="js/bienvenida.js?v=31"></script>
</head>
<body class="cv-login-body">
    <div class="welcome-intro" id="welcome-intro" <?= $error !== '' ? 'data-skip-intro="true"' : '' ?> aria-label="Presentación institucional" hidden>
        <div class="welcome-intro-content">
            <div class="intro-crest-frame">
                <img src="img/escudo.png" alt="Escudo de la I.E. César Vallejo" width="150" height="172">
            </div>
            <span class="intro-eyebrow">INSTITUCIÓN EDUCATIVA N.° 86157</span>
            <h2>César Vallejo</h2>
            <p>Sistema de Gestión de Asistencia y Horarios</p>
            <div class="intro-progress" aria-hidden="true"><span></span></div>
        </div>
        <button type="button" class="intro-skip" id="intro-skip">Omitir presentación</button>
    </div>

    <main class="cv-layout">
        <section class="cv-identity" aria-label="Identidad institucional">
            <div class="cv-orbit cv-orbit-one" aria-hidden="true"></div>
            <div class="cv-orbit cv-orbit-two" aria-hidden="true"></div>
            <div class="cv-sparkle cv-sparkle-one" aria-hidden="true"></div>
            <div class="cv-sparkle cv-sparkle-two" aria-hidden="true"></div>

            <header class="cv-school">
                <span class="cv-school-symbol" aria-hidden="true">
                    <svg viewBox="0 0 32 32" fill="none"><path d="M16 2.7 28 9.5V22.5L16 29.3 4 22.5V9.5L16 2.7Z" stroke="currentColor" stroke-width="1.4"/><path d="m10 17 4 4 8-9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </span>
                <div>
                    <strong>Institución Educativa N.° 86157</strong>
                    <span>César Vallejo · Santiago de Huiña</span>
                </div>
            </header>

            <div class="cv-identity-main">
                <div class="cv-crest-scene" aria-hidden="true">
                    <span class="cv-crest-halo"></span>
                    <span class="cv-crest-ring cv-crest-ring-outer"></span>
                    <span class="cv-crest-ring cv-crest-ring-inner"></span>
                    <img src="img/escudo.png" alt="" width="178" height="210">
                </div>
                <div class="cv-identity-copy">
                    <span class="cv-overline"><span></span> PLATAFORMA INSTITUCIONAL</span>
                    <h1>Gestión de<br><em>Asistencia</em><br>y Horarios</h1>
                    <p>Un espacio seguro para organizar los horarios y registrar la asistencia del personal de nuestra institución.</p>
                    <div class="cv-capabilities" aria-label="Funciones del sistema">
                        <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="8.5"/><path d="M12 7v5l3.5 2" stroke-linecap="round"/></svg> Control de asistencia</span>
                        <span class="cv-cap-divider" aria-hidden="true"></span>
                        <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="4" y="5" width="16" height="15" rx="2"/><path d="M8 3v4m8-4v4M4 10h16" stroke-linecap="round"/></svg> Gestión de horarios</span>
                    </div>
                </div>
            </div>

            <footer class="cv-identity-footer">
                <span><i aria-hidden="true"></i> HUARMEY · ÁNCASH · PERÚ</span>
                <span class="cv-time" data-clock>Hora local de Perú</span>
            </footer>
        </section>

        <section class="cv-access" aria-label="Iniciar sesión">
            <header class="cv-access-header">
                <span class="cv-access-status"><i aria-hidden="true"></i> ÁREA DE PERSONAL</span>
                <span class="cv-lock-badge" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="5" y="10" width="14" height="11" rx="2.6"/><path d="M8 10V7a4 4 0 0 1 8 0v3M12 14v3" stroke-linecap="round"/></svg>
                </span>
            </header>

            <div class="cv-access-center">
                <div class="cv-access-heading">
                    <span class="cv-access-kicker">ACCESO INSTITUCIONAL</span>
                    <h2>Bienvenido al<br><span>sistema.</span></h2>
                    <p>Ingresa tu DNI y contraseña para acceder a tu espacio de trabajo.</p>
                </div>

                <?php show_flash(); ?>
                <?php if ($error): ?>
                    <div class="alert alert-error" role="alert"><?= e($error) ?></div>
                <?php endif; ?>

                <form method="post" class="cv-access-form" data-login-form autocomplete="on">
                    <?= csrf_field() ?>

                    <div class="cv-form-field">
                        <label for="dni">Número de DNI</label>
                        <div class="cv-input-wrap">
                            <span class="cv-field-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="3" y="5" width="18" height="14" rx="2.6"/><circle cx="9" cy="11" r="2"/><path d="M6 16c.8-1.7 5.2-1.7 6 0M15 10h3M15 14h3" stroke-linecap="round"/></svg>
                            </span>
                            <input id="dni" name="dni" type="text" inputmode="numeric" maxlength="8"
                                   pattern="[0-9]{8}" autocomplete="username" placeholder="Ingresa tus 8 dígitos"
                                   required value="<?= e((string) ($_POST['dni'] ?? '')) ?>">
                        </div>
                    </div>

                    <div class="cv-form-field">
                        <label for="contrasena">Contraseña</label>
                        <div class="cv-input-wrap">
                            <span class="cv-field-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="5" y="10" width="14" height="11" rx="2.6"/><path d="M8 10V7a4 4 0 0 1 8 0v3M12 14v3" stroke-linecap="round"/></svg>
                            </span>
                            <input id="contrasena" name="contrasena" type="password"
                                   autocomplete="current-password" placeholder="Ingresa tu contraseña" required>
                            <button class="cv-password-toggle" type="button" data-password-toggle aria-label="Mostrar contraseña" aria-pressed="false">Mostrar</button>
                        </div>
                    </div>

                    <button class="cv-submit" type="submit">
                        <span data-submit-label>Iniciar sesión</span>
                        <span class="cv-submit-arrow" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M5 12h14m-5-5 5 5-5 5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </span>
                    </button>
                </form>

                <div class="cv-forgot"><a href="recuperar.php">¿Olvidaste tu contraseña?</a></div>
                <div class="cv-safe-message">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="m12 2 8 3v6c0 5.1-3.6 8.3-8 11-4.4-2.7-8-5.9-8-11V5l8-3Z"/><path d="m9 12 2 2 4-4" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    Acceso exclusivo para personal autorizado
                </div>
            </div>

            <footer class="cv-access-footer">
                <span>¿No tienes una cuenta? Solicítala a la dirección del colegio.</span>
                <small>© 2026 · I.E. César Vallejo</small>
            </footer>
        </section>
    </main>
</body>
</html>
