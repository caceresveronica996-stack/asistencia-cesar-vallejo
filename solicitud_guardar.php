<?php
require 'app.php';
$user = require_login();
verify_csrf();
$accion = $_POST['accion'] ?? '';
try {
    if ($user['rol'] === 'personal' && $accion === 'crear') {
        $id = (int)$user['id_personal'];
        $tipo = $_POST['tipo'] ?? '';
        $fecha = $_POST['fecha'] ?? '';
        $motivo = trim((string)($_POST['motivo'] ?? ''));
        if (!in_array($tipo,['Corrección','Salida anticipada'],true) || !fecha_valida($fecha) || $fecha > date('Y-m-d') || $motivo === '' || strlen($motivo)>1000) throw new DomainException('Completa el tipo, la fecha y el motivo correctamente.');
        $cn->begin_transaction();
        $stmt = $cn->prepare('SELECT id_personal FROM personal WHERE id_personal = ? AND estado = 1 FOR UPDATE');
        $stmt->bind_param('i',$id); $stmt->execute(); $persona = mysqli_fetch_assoc($stmt->get_result()); $stmt->close();
        if (!$persona) throw new DomainException('Tu registro no está activo.');
        $stmt = $cn->prepare('SELECT id_asistencia, minutos_salida_anticipada FROM asistencias WHERE id_personal = ? AND fecha = ?');
        $stmt->bind_param('is',$id,$fecha); $stmt->execute(); $a = mysqli_fetch_assoc($stmt->get_result()); $stmt->close();
        if ($tipo==='Salida anticipada' && (!$a || !(int)$a['minutos_salida_anticipada'])) throw new DomainException('No hay una salida anticipada registrada para esa fecha.');
        $stmt = $cn->prepare("SELECT id_solicitud FROM solicitudes WHERE id_personal = ? AND fecha_referencia = ? AND tipo = ? AND estado = 'Pendiente' LIMIT 1");
        $stmt->bind_param('iss',$id,$fecha,$tipo); $stmt->execute(); $existe = mysqli_fetch_assoc($stmt->get_result()); $stmt->close();
        if ($existe) throw new DomainException('Ya tienes una solicitud pendiente de ese tipo para esa fecha.');
        $asistencia = $a ? (int)$a['id_asistencia'] : null; $ahora = date('Y-m-d H:i:s');
        $stmt = $cn->prepare('INSERT INTO solicitudes (id_personal, id_asistencia, tipo, fecha_referencia, motivo, fecha_solicitud) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->bind_param('iissss',$id,$asistencia,$tipo,$fecha,$motivo,$ahora); $stmt->execute(); $stmt->close();
        $cn->commit(); flash('Solicitud enviada correctamente.');
    } elseif ($user['rol'] === 'administrador' && in_array($accion,['Aprobada','Rechazada'],true)) {
        $id = (int)($_POST['id_solicitud'] ?? 0); $revisor = (int)$user['id_usuario'];
        $nota = trim((string)($_POST['nota'] ?? '')); $ahora = date('Y-m-d H:i:s');
        if ($id < 1 || strlen($nota)>1000 || ($accion==='Rechazada' && $nota==='')) throw new DomainException('Ingresa una observación válida para el rechazo.');
        $stmt = $cn->prepare("UPDATE solicitudes SET estado = ?, id_usuario_revisor = ?, fecha_revision = ?, observacion_revision = ? WHERE id_solicitud = ? AND estado = 'Pendiente'");
        $stmt->bind_param('sissi',$accion,$revisor,$ahora,$nota,$id); $stmt->execute(); $cambio = $stmt->affected_rows; $stmt->close();
        if (!$cambio) throw new DomainException('La solicitud no existe o ya fue revisada.');
        flash('Solicitud revisada. Las marcaciones no se modificaron.');
    } else {
        http_response_code(403); exit('No tienes permiso para esta acción.');
    }
} catch (Throwable $e) {
    $cn->rollback(); error_log($e->getMessage());
    flash($e instanceof DomainException ? $e->getMessage() : 'No se pudo procesar la solicitud.', 'error');
}
go('solicitudes.php');
