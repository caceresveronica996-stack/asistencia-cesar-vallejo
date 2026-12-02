<?php
require_once __DIR__ . '/app.php';
$user = require_login();
verify_csrf();
$actual = (string)($_POST['actual'] ?? '');
$nueva = (string)($_POST['nueva'] ?? '');
$confirmacion = (string)($_POST['confirmacion'] ?? '');
if (!clave_valida($nueva) || $nueva !== $confirmacion) {
    flash('La nueva contraseña debe tener 10 a 72 caracteres, contener letras y números y coincidir con la confirmación.', 'error');
    go('mi_cuenta.php');
}
$id = (int)$user['id_usuario'];
$stmt=$cn->prepare('SELECT contrasena FROM usuarios WHERE id_usuario=? LIMIT 1');
$stmt->bind_param('i',$id); $stmt->execute(); $fila=$stmt->get_result()->fetch_assoc(); $stmt->close();
if (!$fila || !password_verify($actual,$fila['contrasena'])) {
    flash('La contraseña actual es incorrecta.', 'error'); go('mi_cuenta.php');
}
if (password_verify($nueva,$fila['contrasena'])) { flash('La nueva contraseña debe ser diferente de la anterior.', 'error'); go('mi_cuenta.php'); }
$hash=password_hash($nueva,PASSWORD_DEFAULT);
if (seguridad_instalada()) {
    $stmt=$cn->prepare('UPDATE usuarios SET contrasena=?, debe_cambiar_clave=0 WHERE id_usuario=?');
} else {
    $stmt=$cn->prepare('UPDATE usuarios SET contrasena=? WHERE id_usuario=?');
}
$stmt->bind_param('si',$hash,$id);$stmt->execute();$stmt->close();
session_regenerate_id(true);
$_SESSION['authenticated_at'] = time();
flash('Contraseña actualizada correctamente.');
go('mi_cuenta.php');
