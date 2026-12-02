<?php
declare(strict_types=1);
require_once __DIR__ . '/app.php';
$user = require_login('administrador');
verify_csrf();

$id = filter_var($_POST['id_personal'] ?? '0', FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
if ($id === false) {
    flash('Identificador de trabajador inválido.', 'error');
    go('personal.php');
}
$idOriginal = $id;
$dni = trim((string) ($_POST['dni'] ?? ''));
$nombres = trim((string) ($_POST['nombres'] ?? ''));
$apellidos = trim((string) ($_POST['apellidos'] ?? ''));
$telefono = trim((string) ($_POST['telefono'] ?? ''));
$idCargo = filter_var($_POST['id_cargo'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$password = (string) ($_POST['contrasena'] ?? '');
$telefono = $telefono === '' ? null : $telefono;

if (!preg_match('/^\d{8}$/D', $dni) || $nombres === '' || $apellidos === '' || strlen($nombres) > 100 || strlen($apellidos) > 100 || strlen($telefono ?? '') > 15 || !$idCargo || ($password !== '' && !clave_valida($password))) {
    flash('Revisa el formulario: DNI de 8 dígitos, nombres/apellidos, cargo y contraseña de 10 a 72 bytes si la asignas.', 'error');
    go('personal.php' . ($id ? '?editar=' . $id : ''));
}

$stmt = $cn->prepare('SELECT id_cargo FROM cargos WHERE id_cargo = ? AND estado = 1 LIMIT 1');
$stmt->bind_param('i', $idCargo);
$stmt->execute();
$validCargo = (bool) $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$validCargo) {
    flash('El cargo seleccionado no está disponible.', 'error');
    go('personal.php' . ($id ? '?editar=' . $id : ''));
}

try {
    $isUpdate = $id > 0;
    $cn->begin_transaction();
    if ($id > 0) {
        $stmt = $cn->prepare('SELECT p.id_personal, u.rol AS rol_usuario, u.id_usuario
                              FROM personal p LEFT JOIN usuarios u ON u.id_personal = p.id_personal
                              WHERE p.id_personal = ? LIMIT 1');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $current = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if (!$current) { throw new RuntimeException('Trabajador no encontrado.'); }

        $stmt = $cn->prepare('UPDATE personal SET dni = ?, nombres = ?, apellidos = ?, telefono = ?, id_cargo = ? WHERE id_personal = ?');
        $stmt->bind_param('ssssii', $dni, $nombres, $apellidos, $telefono, $idCargo, $id);
        $stmt->execute();
        $stmt->close();
        if ($password !== '' && $current['rol_usuario'] !== 'administrador') {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            if ($current['id_usuario']) {
                $stmt = $cn->prepare('UPDATE usuarios SET contrasena = ?' . (seguridad_instalada() ? ', debe_cambiar_clave = 1' : '') . ' WHERE id_personal = ? AND rol = ?');
                $roleStaff = 'personal';
                $stmt->bind_param('sis', $hash, $id, $roleStaff);
            } else {
                $roleStaff = 'personal';
                $stmt = $cn->prepare(seguridad_instalada() ? 'INSERT INTO usuarios (id_personal, contrasena, rol, estado, debe_cambiar_clave) VALUES (?, ?, ?, 1, 1)' : 'INSERT INTO usuarios (id_personal, contrasena, rol, estado) VALUES (?, ?, ?, 1)');
                $stmt->bind_param('iss', $id, $hash, $roleStaff);
            }
            $stmt->execute();
            $stmt->close();
        }
    } else {
        $stmt = $cn->prepare('INSERT INTO personal (dni, nombres, apellidos, telefono, id_cargo, estado) VALUES (?, ?, ?, ?, ?, 1)');
        $stmt->bind_param('ssssi', $dni, $nombres, $apellidos, $telefono, $idCargo);
        $stmt->execute();
        $id = (int) $cn->insert_id;
        $stmt->close();
        if ($password !== '') {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $roleStaff = 'personal';
            $stmt = $cn->prepare(seguridad_instalada() ? 'INSERT INTO usuarios (id_personal, contrasena, rol, estado, debe_cambiar_clave) VALUES (?, ?, ?, 1, 1)' : 'INSERT INTO usuarios (id_personal, contrasena, rol, estado) VALUES (?, ?, ?, 1)');
            $stmt->bind_param('iss', $id, $hash, $roleStaff);
            $stmt->execute();
            $stmt->close();
        }
    }
    $cn->commit();
    flash('Trabajador ' . ($isUpdate ? 'actualizado' : 'registrado') . ' correctamente.');
    go('personal.php');
} catch (Throwable $e) {
    $cn->rollback();
    error_log('Guardar personal: ' . $e->getMessage());
    $message = $e instanceof mysqli_sql_exception && $e->getCode() === 1062
        ? 'Ya existe un trabajador con ese DNI.'
        : 'No se pudo guardar el trabajador. Revisa los datos y la base de datos.';
    flash($message, 'error');
    go('personal.php' . ($idOriginal ? '?editar=' . $idOriginal : ''));
}
