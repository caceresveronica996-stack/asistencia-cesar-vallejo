<?php
require 'app.php';
require_login('administrador');
verify_csrf();
$id = (int)($_POST['id_cargo'] ?? 0);
$nombre = trim((string)($_POST['nombre_cargo'] ?? ''));
$descripcion = trim((string)($_POST['descripcion'] ?? ''));
if ($id < 0 || $nombre === '' || strlen($nombre) > 100 || strlen($descripcion) > 255) {
    flash('Revisa el nombre y la descripción del cargo.', 'error');
    go('cargos.php');
}
$stmt = $cn->prepare('SELECT id_cargo FROM cargos WHERE nombre_cargo = ? AND id_cargo <> ? LIMIT 1');
$stmt->bind_param('si', $nombre, $id);
$stmt->execute();
$existe = mysqli_fetch_assoc($stmt->get_result());
$stmt->close();
if ($existe) {
    flash('Ya existe un cargo con ese nombre.', 'error');
    go('cargos.php' . ($id ? '?editar='.$id : ''));
}
if ($id) {
    $stmt = $cn->prepare('UPDATE cargos SET nombre_cargo = ?, descripcion = ? WHERE id_cargo = ?');
    $stmt->bind_param('ssi', $nombre, $descripcion, $id);
} else {
    $stmt = $cn->prepare('INSERT INTO cargos (nombre_cargo, descripcion, estado) VALUES (?, ?, 1)');
    $stmt->bind_param('ss', $nombre, $descripcion);
}
$stmt->execute();
$stmt->close();
flash($id ? 'Cargo actualizado.' : 'Cargo registrado correctamente.');
go('cargos.php');
