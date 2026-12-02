<?php
require 'app.php';
require_login('administrador');
verify_csrf();
$id = (int)($_POST['personal'] ?? 0);
$dia = (int)($_POST['dia'] ?? 0);
$accion = $_POST['accion'] ?? '';
$volver = 'horarios.php?personal='.$id;
if ($id < 1 || $dia < 1 || $dia > 7 || !in_array($accion, ['guardar','activar','desactivar'], true)) {
    flash('Selecciona un trabajador y día válidos.', 'error'); go('horarios.php');
}
$entrada = $_POST['entrada'] ?? '';
$salida = $_POST['salida'] ?? '';
if ($accion === 'guardar' && (!hora_valida($entrada) || !hora_valida($salida) || $entrada >= $salida)) {
    flash('La salida debe ser posterior a la entrada dentro del mismo día.', 'error'); go($volver.'&dia='.$dia);
}
try {
    $cn->begin_transaction();
    $stmt = $cn->prepare('SELECT estado FROM personal WHERE id_personal = ? FOR UPDATE');
    $stmt->bind_param('i',$id); $stmt->execute();
    $persona = mysqli_fetch_assoc($stmt->get_result()); $stmt->close();
    if (!$persona || (!(int)$persona['estado'] && $accion !== 'desactivar')) throw new DomainException('El trabajador debe estar activo.');
    $stmt = $cn->prepare('SELECT id_horario, estado FROM horarios WHERE id_personal = ? AND dia_semana = ?');
    $stmt->bind_param('ii',$id,$dia); $stmt->execute();
    $actual = mysqli_fetch_assoc($stmt->get_result()); $stmt->close();
    if ($accion === 'guardar') {
        if ($actual && (int)($_POST['id_horario'] ?? 0) !== (int)$actual['id_horario']) throw new DomainException('Ese día ya tiene horario. Selecciona Editar.');
        if (!$actual && (int)($_POST['id_horario'] ?? 0) !== 0) throw new DomainException('El horario ya no está disponible.');
        if ($actual) {
            $stmt = $cn->prepare('UPDATE horarios SET hora_entrada = ?, hora_salida = ? WHERE id_horario = ?');
            $stmt->bind_param('ssi',$entrada,$salida,$actual['id_horario']);
        } else {
            $stmt = $cn->prepare('INSERT INTO horarios (id_personal, dia_semana, hora_entrada, hora_salida, estado) VALUES (?, ?, ?, ?, 1)');
            $stmt->bind_param('iiss',$id,$dia,$entrada,$salida);
        }
        $mensaje = $actual ? 'Horario actualizado.' : 'Horario registrado.';
    } else {
        if (!$actual) throw new DomainException('No existe un horario para ese día.');
        $estado = $accion === 'activar' ? 1 : 0;
        $stmt = $cn->prepare('UPDATE horarios SET estado = ? WHERE id_horario = ?');
        $stmt->bind_param('ii',$estado,$actual['id_horario']);
        $mensaje = $estado ? 'Horario activado.' : 'Horario desactivado.';
    }
    $stmt->execute(); $stmt->close(); $cn->commit(); flash($mensaje);
} catch (Throwable $e) {
    $cn->rollback(); error_log($e->getMessage());
    flash($e instanceof DomainException ? $e->getMessage() : 'No se pudo guardar el horario.', 'error');
}
go($volver);
