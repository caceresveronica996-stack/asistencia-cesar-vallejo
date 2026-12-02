<?php
require_once __DIR__ . '/app.php';
$user=require_login();verify_csrf();
if (!seguridad_instalada()) go('mi_cuenta.php');
$codigo=trim((string)($_POST['codigo'] ?? ''));
if (!preg_match('/^[0-9]{6}$/D',$codigo)) { flash('El código debe tener seis dígitos.','error');go('mi_cuenta.php'); }
$id=(int)$user['id_usuario'];$pid=(int)$user['id_personal'];
$cn->begin_transaction();
try {
    $stmt=$cn->prepare('SELECT correo_pendiente,codigo_hash,vence_en,intentos FROM verificaciones_correo WHERE id_usuario=? LIMIT 1 FOR UPDATE');
    $stmt->bind_param('i',$id);$stmt->execute();$fila=$stmt->get_result()->fetch_assoc();$stmt->close();
    if (!$fila || strtotime($fila['vence_en']) < time() || (int)$fila['intentos'] >= 5) {
        $cn->commit(); flash('El código ya no es válido. Solicita uno nuevo.','error');go('mi_cuenta.php');
    }
    $stmt=$cn->prepare('UPDATE verificaciones_correo SET intentos=intentos+1 WHERE id_usuario=?');
    $stmt->bind_param('i',$id);$stmt->execute();$stmt->close();
    if (!password_verify($codigo,$fila['codigo_hash'])) {
        $cn->commit();flash('Código incorrecto.','error');go('mi_cuenta.php');
    }
    $correo=$fila['correo_pendiente'];
    $stmt=$cn->prepare('UPDATE personal SET correo=?,correo_verificado_en=NOW() WHERE id_personal=?');
    $stmt->bind_param('si',$correo,$pid);$stmt->execute();$stmt->close();
    $stmt=$cn->prepare('DELETE FROM verificaciones_correo WHERE id_usuario=?');
    $stmt->bind_param('i',$id);$stmt->execute();$stmt->close();
    $cn->commit();flash('Correo verificado. Ya podrás recuperar tu cuenta mediante ese correo.');
} catch (Throwable $e) {
    $cn->rollback();error_log('Verificación correo: '.$e->getMessage());flash('No se pudo verificar el correo. Intenta con otra dirección o consulta a administración.','error');
}
go('mi_cuenta.php');
