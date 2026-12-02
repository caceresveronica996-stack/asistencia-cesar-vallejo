<?php
declare(strict_types=1);
require_once __DIR__ . '/app.php';
$user = require_login('administrador');
verify_csrf();
$id = filter_var($_POST['id_personal'] ?? '', FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]);
if (!$id) { flash('Trabajador inválido.', 'error'); go('personal.php'); }

$stmt = $cn->prepare('SELECT p.estado, c.estado AS estado_cargo, u.rol AS rol_usuario
                      FROM personal p
                      INNER JOIN cargos c ON p.id_cargo = c.id_cargo
                      LEFT JOIN usuarios u ON u.id_personal = p.id_personal
                      WHERE p.id_personal = ? LIMIT 1');
$stmt->bind_param('i', $id);
$stmt->execute();
$target = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$target || $target['rol_usuario'] === 'administrador') {
    flash('No se puede cambiar el estado de este registro.', 'error');
    go('personal.php');
}
$newState = (int) $target['estado'] === 1 ? 0 : 1;
if ($newState === 1 && (int) $target['estado_cargo'] !== 1) {
    flash('Activa el cargo o asigna otro cargo activo antes de reactivar al trabajador.', 'error');
    go('personal.php');
}
$stmt = $cn->prepare('UPDATE personal SET estado = ? WHERE id_personal = ?');
$stmt->bind_param('ii', $newState, $id);
$stmt->execute();
$stmt->close();
flash($newState ? 'Trabajador activado.' : 'Trabajador desactivado. No podrá ingresar hasta volver a activarse.');
go('personal.php');
