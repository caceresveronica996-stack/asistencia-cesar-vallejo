<?php
require 'app.php';
require_login('administrador');
verify_csrf();
$id=(int)($_POST['id_usuario'] ?? 0);$estado=$_POST['estado'] ?? '';
if ($id<1 || !in_array($estado,['0','1'],true)) { flash('Solicitud inválida.','error'); go('usuarios.php'); }
$estado=(int)$estado;
$stmt=$cn->prepare("UPDATE usuarios u INNER JOIN personal p ON p.id_personal = u.id_personal SET u.estado = ? WHERE u.id_usuario = ? AND u.rol = 'personal' AND (? = 0 OR p.estado = 1)");
$stmt->bind_param('iii',$estado,$id,$estado);$stmt->execute();$cambio=$stmt->affected_rows;$stmt->close();
flash($cambio?'Estado de acceso actualizado.':'La cuenta no puede modificarse o ya tiene ese estado.',$cambio?'ok':'error');go('usuarios.php');
