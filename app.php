<?php
declare(strict_types=1);
date_default_timezone_set('America/Lima');

ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_name('asistencia_cv');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

require_once __DIR__ . '/conexion.php';
require_once __DIR__ . '/includes/seguridad_cuentas.php';

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function go(string $page): never
{
    header('Location: ' . $page);
    exit;
}
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}
function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}
function verify_csrf(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !hash_equals(csrf_token(), (string) ($_POST['csrf'] ?? ''))) {
        http_response_code(403);
        exit('Solicitud no autorizada. Actualiza la página e inténtalo nuevamente.');
    }
}
function flash(string $message, string $type = 'ok'): void
{
    $_SESSION['flash'] = ['message' => $message, 'type' => $type];
}
function show_flash(): void
{
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        echo '<div class="alert ' . ($f['type'] === 'error' ? 'alert-error' : 'alert-ok') . '">' . e($f['message']) . '</div>';
    }
}
function signed_in(): bool
{
    return !empty($_SESSION['user']['id_usuario']);
}
function require_login(?string $role = null): array
{
    global $cn;
    header('Cache-Control: no-store, private');
    if (!signed_in()) {
        go('login.php');
    }
    $id = (int) $_SESSION['user']['id_usuario'];
    $flagSql = seguridad_instalada() ? 'u.debe_cambiar_clave' : '0 AS debe_cambiar_clave';
    $stmt = $cn->prepare('SELECT u.id_usuario, u.id_personal, u.rol, p.nombres, p.apellidos, p.dni, ' . $flagSql . '
                          FROM usuarios u INNER JOIN personal p ON p.id_personal = u.id_personal
                          WHERE u.id_usuario = ? AND u.estado = 1 AND p.estado = 1 LIMIT 1');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if (!$user || !in_array($user['rol'], ['administrador', 'personal'], true)) {
        unset($_SESSION['user']);
        flash('Tu sesión ya no está activa.', 'error');
        go('login.php');
    }
    $_SESSION['user'] = $user;
    if (!empty($user['debe_cambiar_clave']) && !in_array(basename((string)($_SERVER['SCRIPT_NAME'] ?? '')), ['mi_cuenta.php','cuenta_clave_guardar.php','logout.php'], true)) {
        flash('Por seguridad debes reemplazar tu contraseña temporal.');
        go('mi_cuenta.php');
    }
    if ($role !== null && $user['rol'] !== $role) {
        http_response_code(403);
        exit('No tienes permiso para acceder a esta sección.');
    }
    return $user;
}
function app_header(string $pageTitle, array $user, string $active = 'inicio'): void
{
    $isAdmin = $user['rol'] === 'administrador';
    $fullName = trim($user['nombres'] . ' ' . $user['apellidos']);
    $roleLabel = $isAdmin ? 'Administración' : 'Personal';
    $homeClass = $active === 'inicio' ? 'selected' : '';
    $personalClass = $active === 'personal' ? 'selected' : '';
    $cargosClass = $active === 'cargos' ? 'selected' : '';

    require __DIR__ . '/includes/header.php';
}

function mb_initial(string $name): string
{
    return strtoupper(substr(trim($name), 0, 1));
}
function app_footer(): void
{
    require __DIR__ . '/includes/footer.php';
}

function fecha_valida($fecha): bool
{
    if (!is_string($fecha) || !preg_match('/^\d{4}-\d{2}-\d{2}$/D', $fecha)) return false;
    [$y, $m, $d] = array_map('intval', explode('-', $fecha));
    return $y >= 1000 && checkdate($m, $d, $y);
}

function hora_valida($hora): bool
{
    return is_string($hora) && preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/D', $hora) === 1;
}

function minutos_retraso(string $real, string $programado): int
{
    return max(0, (int)ceil((strtotime($real) - strtotime($programado)) / 60));
}

function mostrar_hora(?string $fechaHora): string
{
    return $fechaHora ? date('H:i:s', strtotime($fechaHora)) : '—';
}
