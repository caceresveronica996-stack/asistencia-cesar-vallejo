<?php
declare(strict_types=1);
require_once __DIR__ . '/app.php';
require_login('administrador');
verify_csrf();
$id = filter_var($_POST['id_cargo'] ?? '', FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]);
if (!$id) { flash('Cargo inválido.', 'error'); go('cargos.php'); }
$stmt = $cn->prepare('SELECT estado FROM cargos WHERE id_cargo = ? LIMIT 1');
$stmt->bind_param('i', $id);
$stmt->execute();
$record = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$record) { flash('Cargo no encontrado.', 'error'); go('cargos.php'); }
$newState = (int)$record['estado'] === 1 ? 0 : 1;
if ($newState === 0) {
    $stmt = $cn->prepare('SELECT COUNT(*) AS total FROM personal WHERE id_cargo = ? AND estado = 1');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $total = (int)$stmt->get_result()->fetch_assoc()['total'];
    $stmt->close();
    if ($total > 0) { flash('No se puede desactivar un cargo asignado a trabajadores activos.', 'error'); go('cargos.php'); }
}
$stmt = $cn->prepare('UPDATE cargos SET estado = ? WHERE id_cargo = ?');
$stmt->bind_param('ii', $newState, $id);
$stmt->execute();
$stmt->close();
flash($newState ? 'Cargo activado.' : 'Cargo desactivado.');
go('cargos.php');
