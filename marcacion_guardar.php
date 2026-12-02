<?php
require 'app.php';
$user = require_login('personal');
verify_csrf();
$id = (int)$user['id_personal'];
$accion = $_POST['accion'] ?? '';
$motivo = trim((string)($_POST['motivo'] ?? ''));
try {
    $cn->begin_transaction();
    // Bloquea la fila del trabajador mientras se registra su jornada.
    $stmt = $cn->prepare('SELECT estado FROM personal WHERE id_personal = ? FOR UPDATE');
    $stmt->bind_param('i',$id); $stmt->execute();
    $persona = mysqli_fetch_assoc($stmt->get_result()); $stmt->close();
    if (!$persona || !(int)$persona['estado']) throw new DomainException('Tu registro está inactivo.');
    $ahora = date('Y-m-d H:i:s'); $fecha = substr($ahora,0,10); $dia = (int)date('N',strtotime($ahora));
    $stmt = $cn->prepare('SELECT * FROM asistencias WHERE id_personal = ? AND fecha = ? FOR UPDATE');
    $stmt->bind_param('is',$id,$fecha); $stmt->execute();
    $a = mysqli_fetch_assoc($stmt->get_result()); $stmt->close();
    if ($accion === 'entrada') {
        if ($a) throw new DomainException('Ya existe una asistencia para hoy. Solicita una corrección si corresponde.');
        $stmt = $cn->prepare('SELECT hora_entrada, hora_salida FROM horarios WHERE id_personal = ? AND dia_semana = ? AND estado = 1');
        $stmt->bind_param('ii',$id,$dia); $stmt->execute();
        $h = mysqli_fetch_assoc($stmt->get_result()); $stmt->close();
        if (!$h) throw new DomainException('No tienes un horario activo para hoy.');
        $tardanza = minutos_retraso($ahora,$fecha.' '.$h['hora_entrada']);
        $stmt = $cn->prepare('INSERT INTO asistencias (id_personal, fecha, hora_ingreso, entrada_programada, salida_programada, minutos_tardanza) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->bind_param('issssi',$id,$fecha,$ahora,$h['hora_entrada'],$h['hora_salida'],$tardanza);
        $stmt->execute(); $stmt->close();
        $mensaje = 'Ingreso registrado correctamente.';
    } elseif ($accion === 'salida') {
        if (!$a || !$a['hora_ingreso']) throw new DomainException('Primero registra tu ingreso.');
        if ($a['hora_salida']) throw new DomainException('Ya registraste tu salida de hoy.');
        if ($ahora < $a['hora_ingreso']) throw new DomainException('La hora del servidor es anterior al ingreso.');
        $anticipada = minutos_retraso($fecha.' '.$a['salida_programada'],$ahora);
        if ($anticipada && ($motivo === '' || strlen($motivo)> 1000)) throw new DomainException('Escribe una justificación válida para la salida anticipada.');
        $idAsistencia = (int)$a['id_asistencia'];
        $stmt = $cn->prepare('UPDATE asistencias SET hora_salida = ?, minutos_salida_anticipada = ? WHERE id_asistencia = ?');
        $stmt->bind_param('sii',$ahora,$anticipada,$idAsistencia); $stmt->execute(); $stmt->close();
        if ($anticipada) {
            $stmt = $cn->prepare("INSERT INTO solicitudes (id_personal, id_asistencia, tipo, fecha_referencia, motivo, fecha_solicitud) VALUES (?, ?, 'Salida anticipada', ?, ?, ?)");
            $stmt->bind_param('iisss',$id,$idAsistencia,$fecha,$motivo,$ahora); $stmt->execute(); $stmt->close();
        }
        $mensaje = $anticipada ? 'Salida registrada. Justificación enviada a administración.' : 'Salida registrada correctamente.';
    } else {
        throw new DomainException('Acción de marcación inválida.');
    }
    $cn->commit(); flash($mensaje);
} catch (Throwable $e) {
    $cn->rollback(); error_log($e->getMessage());
    flash($e instanceof DomainException ? $e->getMessage() : 'No se pudo registrar la marcación. Inténtalo nuevamente.', 'error');
}
go('marcar.php');
