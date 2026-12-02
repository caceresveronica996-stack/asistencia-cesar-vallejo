<?php
declare(strict_types=1);
require_once __DIR__ . '/app.php';

// Protección: la inicialización solo se permite desde el mismo equipo.
$remote = (string) ($_SERVER['REMOTE_ADDR'] ?? '');
if (!in_array($remote, ['127.0.0.1', '::1'], true)) {
    http_response_code(403);
    exit('La configuración inicial solo está disponible desde la computadora donde está instalado XAMPP.');
}

$total = (int) $cn->query('SELECT COUNT(*) AS total FROM usuarios')->fetch_assoc()['total'];
$already = $total > 0;
$error = '';

if (!$already && $_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $dni = trim((string) ($_POST['dni'] ?? ''));
    $nombres = trim((string) ($_POST['nombres'] ?? ''));
    $apellidos = trim((string) ($_POST['apellidos'] ?? ''));
    $password = (string) ($_POST['contrasena'] ?? '');
    if (!preg_match('/^\d{8}$/D', $dni)) {
        $error = 'El DNI debe tener exactamente ocho dígitos.';
    } elseif ($nombres === '' || $apellidos === '' || strlen($nombres) > 100 || strlen($apellidos) > 100) {
        $error = 'Completa nombres y apellidos (máximo 100 caracteres cada uno).';
    } elseif (strlen($password) < 10 || strlen($password) > 72 || str_contains($password, chr(0))) {
        $error = 'La contraseña debe tener entre 10 y 72 bytes.';
    } else {
        try {
            $cn->begin_transaction();
            $cargoNombre = 'Dirección';
            $stmt = $cn->prepare('SELECT id_cargo FROM cargos WHERE nombre_cargo = ? LIMIT 1');
            $stmt->bind_param('s', $cargoNombre);
            $stmt->execute();
            $row = $stmt->get_result()->fetch_assoc();
            $stmt->close();
            if ($row) {
                $idCargo = (int) $row['id_cargo'];
            } else {
                $desc = 'Dirección y administración institucional';
                $stmt = $cn->prepare('INSERT INTO cargos (nombre_cargo, descripcion, estado) VALUES (?, ?, 1)');
                $stmt->bind_param('ss', $cargoNombre, $desc);
                $stmt->execute();
                $idCargo = $cn->insert_id;
                $stmt->close();
            }
            $stmt = $cn->prepare('INSERT INTO personal (dni, nombres, apellidos, id_cargo, estado) VALUES (?, ?, ?, ?, 1)');
            $stmt->bind_param('sssi', $dni, $nombres, $apellidos, $idCargo);
            $stmt->execute();
            $idPersonal = (int) $cn->insert_id;
            $stmt->close();

            $hash = password_hash($password, PASSWORD_DEFAULT);
            $rol = 'administrador';
            $stmt = $cn->prepare('INSERT INTO usuarios (id_personal, contrasena, rol, estado) VALUES (?, ?, ?, 1)');
            $stmt->bind_param('iss', $idPersonal, $hash, $rol);
            $stmt->execute();
            $stmt->close();
            $cn->commit();
            flash('Cuenta administradora creada. Ingresa con tu DNI y contraseña.');
            go('login.php');
        } catch (mysqli_sql_exception $e) {
            $cn->rollback();
            error_log('Instalación inicial: ' . $e->getMessage());
            $error = $e->getCode() === 1062 ? 'Ese DNI ya está registrado en personal.' : 'No se pudo crear el usuario inicial. Verifica que existan las siete tablas de la base de datos.';
        }
    }
}
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Configuración inicial · César Vallejo</title><link rel="stylesheet" href="assets/app.css"><link rel="stylesheet" href="css/contrasenas.css?v=1"><script defer src="js/contrasenas.js?v=1"></script></head>
<body class="login-body"><div class="setup-wrap"><div class="setup-card">
<img class="setup-crest" src="assets/escudo.png" alt="Escudo del colegio"><span class="kicker">PRIMER ACCESO</span>
<h1>Configurar administrador</h1>
<?php if ($already): ?>
    <p>El sistema ya tiene usuarios registrados. La configuración inicial está deshabilitada por seguridad.</p>
    <a class="btn btn-primary" href="login.php">Ir al inicio de sesión →</a>
<?php else: ?>
    <p class="muted">Crea la primera cuenta para la persona que administrará el sistema. <strong>No se generan contraseñas por defecto.</strong></p>
    <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
    <form class="form-stack" method="post"><?= csrf_field() ?>
       <label for="dni">DNI de la administradora o administrador</label><input id="dni" name="dni" inputmode="numeric" maxlength="8" pattern="[0-9]{8}" required value="<?= e((string)($_POST['dni'] ?? '')) ?>">
       <label for="nombres">Nombres</label><input id="nombres" name="nombres" maxlength="100" required value="<?= e((string)($_POST['nombres'] ?? '')) ?>">
       <label for="apellidos">Apellidos</label><input id="apellidos" name="apellidos" maxlength="100" required value="<?= e((string)($_POST['apellidos'] ?? '')) ?>">
       <label for="contrasena">Contraseña (mínimo 10 caracteres)</label><input id="contrasena" name="contrasena" type="password" minlength="10" maxlength="72" autocomplete="new-password" required>
       <button class="btn btn-primary btn-full">Crear administrador →</button>
    </form>
    <p class="form-help">Usa datos ficticios para la demostración académica. Después de configurar, elimina <code>instalar.php</code> de la carpeta pública.</p>
<?php endif; ?>
</div></div></body></html>
