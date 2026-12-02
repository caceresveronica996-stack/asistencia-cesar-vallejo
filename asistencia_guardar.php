<?php
require 'app.php';
$user = require_login('administrador');
verify_csrf();
$id = (int)($_POST['id_asistencia'] ?? 0);
$tipo = (string)($_POST['tipo_correccion'] ?? '');
$entrada = (string)($_POST['entrada'] ?? '');
$salida = (string)($_POST['salida'] ?? '');
$motivo = trim((string)($_POST['motivo'] ?? ''));
$transaccion = false;
$patron = '/^(?:[01]\d|2[0-3]):[0-5]\d(?::[0-5]\d)?$/D';
try {
    if ($id<1 || !in_array($tipo, ['ingreso','salida','ambos'], true) || $motivo==='' || strlen($motivo)<5 || strlen($motivo)>1000) throw new DomainException('Completa las horas y el motivo de la corrección.');
    $cn->begin_transaction();
    $transaccion = true;
    $stmt=$cn->prepare('SELECT * FROM asistencias WHERE id_asistencia = ? FOR UPDATE');
    $stmt->bind_param('i',$id);$stmt->execute();$a=mysqli_fetch_assoc($stmt->get_result());$stmt->close();
    if (!$a) throw new DomainException('Asistencia no encontrada.');
    $fecha=$a['fecha']; $ahora=date('Y-m-d H:i:s');
    $cambiarIngreso = $tipo === 'ingreso' || $tipo === 'ambos';
    $cambiarSalida = $tipo === 'salida' || $tipo === 'ambos';
    // Los campos que no se eligieron conservan el valor original de MySQL.
    if ($cambiarIngreso && !preg_match($patron,$entrada)) throw new DomainException('Ingresa una hora de entrada válida.');
    if ($cambiarSalida && !preg_match($patron,$salida)) throw new DomainException('Ingresa una hora de salida válida.');
    $ingreso=$cambiarIngreso ? $fecha.' '.$entrada.(strlen($entrada)===5?':00':'') : $a['hora_ingreso'];
    $egreso=$cambiarSalida ? $fecha.' '.$salida.(strlen($salida)===5?':00':'') : $a['hora_salida'];
    if (!$ingreso) throw new DomainException('Primero debe existir una hora de ingreso para corregir la salida.');
    if ($ingreso > $ahora || ($egreso !== null && ($egreso < $ingreso || $egreso > $ahora))) throw new DomainException('No se permiten horas futuras ni una salida anterior al ingreso.');
    $tardanza=minutos_retraso($ingreso,$fecha.' '.$a['entrada_programada']);
    $anticipada=$egreso ? minutos_retraso($fecha.' '.$a['salida_programada'],$egreso) : 0;
    $nuevos=['hora_ingreso'=>$ingreso,'hora_salida'=>$egreso,'minutos_tardanza'=>$tardanza,'minutos_salida_anticipada'=>$anticipada];
    $responsable=(int)$user['id_usuario'];$cantidad=0;
    foreach ($nuevos as $campo=>$valor) {
        $anterior=$a[$campo]===null?null:(string)$a[$campo];
        $nuevo=$valor===null?null:(string)$valor;
        if ($anterior===$nuevo) continue;
        $stmt=$cn->prepare('INSERT INTO registro_cambios (id_asistencia, id_usuario, fecha_cambio, campo_modificado, valor_anterior, valor_nuevo, motivo) VALUES (?, ?, ?, ?, ?, ?, ?)');
        $stmt->bind_param('iisssss',$id,$responsable,$ahora,$campo,$anterior,$nuevo,$motivo);$stmt->execute();$stmt->close();$cantidad++;
    }
    if ($cantidad) {
        $stmt=$cn->prepare('UPDATE asistencias SET hora_ingreso = ?, hora_salida = ?, minutos_tardanza = ?, minutos_salida_anticipada = ? WHERE id_asistencia = ?');
        $stmt->bind_param('ssiii',$ingreso,$egreso,$tardanza,$anticipada,$id);$stmt->execute();$stmt->close();
    }
    $cn->commit();flash($cantidad?'Corrección realizada y registrada en el historial.':'No se detectaron cambios.');
} catch (Throwable $e) {
    if ($transaccion) $cn->rollback();
    error_log($e->getMessage());flash($e instanceof DomainException?$e->getMessage():'No se pudo guardar la corrección.','error');
}
go('asistencia_editar.php?id='.$id);
