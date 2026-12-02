<?php
require_once __DIR__ . '/app.php';
$user=require_login(); verify_csrf();
if (!seguridad_instalada()) { flash('Primero activa la actualización de seguridad.', 'error'); go('mi_cuenta.php'); }
if (!correo_configurado()) { flash('El envío de correo aún no está configurado.', 'error'); go('mi_cuenta.php'); }
$id=(int)$user['id_usuario'];
$correo=strtolower(trim((string)($_POST['correo'] ?? '')));
$actual=(string)($_POST['contrasena'] ?? '');
if (strlen($correo)>190 || !filter_var($correo,FILTER_VALIDATE_EMAIL)) { flash('Ingresa un correo electrónico válido.','error'); go('mi_cuenta.php'); }
$stmt=$cn->prepare('SELECT contrasena FROM usuarios WHERE id_usuario=? LIMIT 1');
$stmt->bind_param('i',$id);$stmt->execute();$auth=$stmt->get_result()->fetch_assoc();$stmt->close();
$autenticacionReciente = !empty($_SESSION['authenticated_at']) && (time() - (int)$_SESSION['authenticated_at'] <= 15 * 60);
if (!$auth || (!$autenticacionReciente && !password_verify($actual,$auth['contrasena']))) {
    flash('Por seguridad, vuelve a iniciar sesión y registra tu correo durante los siguientes 15 minutos. También puedes confirmar con tu contraseña actual.', 'error');
    go('mi_cuenta.php');
}
// No permitir que dos trabajadores confirmen el mismo correo.
$stmt=$cn->prepare('SELECT id_personal FROM personal WHERE correo=? AND id_personal<>? LIMIT 1');
$pid=(int)$user['id_personal'];
$stmt->bind_param('si',$correo,$pid);$stmt->execute();$duplicado=$stmt->get_result()->fetch_assoc();$stmt->close();
if ($duplicado) { flash('Este correo ya está vinculado a otra cuenta.','error');go('mi_cuenta.php'); }
$stmt=$cn->prepare('SELECT vence_en, intentos FROM verificaciones_correo WHERE id_usuario=?');
$stmt->bind_param('i',$id);$stmt->execute();$anterior=$stmt->get_result()->fetch_assoc();$stmt->close();
if ($anterior && strtotime($anterior['vence_en']) > time()) {
    flash('Ya se envió un código. Espera a que caduque para solicitar otro.','error');go('mi_cuenta.php');
}
$codigo=(string)random_int(100000,999999);
$hash=password_hash($codigo,PASSWORD_DEFAULT);
$vence=date('Y-m-d H:i:s',time()+15*60);
$contenido="Hola,\n\nTu código de verificación para la I.E. César Vallejo es: $codigo\n\nCaduca en 15 minutos. Si no solicitaste este código, ignora este mensaje.\n\nNunca compartas este código.";
if (!enviar_correo($correo,'Verificación de correo - César Vallejo',$contenido)) {flash('No se pudo enviar el código de verificación. Inténtalo nuevamente más tarde o informa a administración.','error');go('mi_cuenta.php');}
$stmt=$cn->prepare('INSERT INTO verificaciones_correo(id_usuario,correo_pendiente,codigo_hash,vence_en,intentos) VALUES(?,?,?,?,0) ON DUPLICATE KEY UPDATE correo_pendiente=VALUES(correo_pendiente),codigo_hash=VALUES(codigo_hash),vence_en=VALUES(vence_en),intentos=0');
$stmt->bind_param('isss',$id,$correo,$hash,$vence);$stmt->execute();$stmt->close();
flash('Se envió un código al correo indicado. Introdúcelo para completar la verificación.');go('mi_cuenta.php');
