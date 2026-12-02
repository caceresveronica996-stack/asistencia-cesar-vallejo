<?php
require 'app.php';
$user = require_login('personal');
$id = (int)$user['id_personal'];
$fecha = date('Y-m-d');
$dia = (int)date('N');
$stmt = $cn->prepare('SELECT hora_entrada, hora_salida FROM horarios WHERE id_personal = ? AND dia_semana = ? AND estado = 1');
$stmt->bind_param('ii',$id,$dia); $stmt->execute();
$horario = mysqli_fetch_assoc($stmt->get_result()); $stmt->close();
$stmt = $cn->prepare('SELECT * FROM asistencias WHERE id_personal = ? AND fecha = ?');
$stmt->bind_param('is',$id,$fecha); $stmt->execute();
$asistencia = mysqli_fetch_assoc($stmt->get_result()); $stmt->close();
$entrada = $asistencia['entrada_programada'] ?? $horario['hora_entrada'] ?? null;
$salida = $asistencia['salida_programada'] ?? $horario['hora_salida'] ?? null;
$marcoEntrada = !empty($asistencia['hora_ingreso']);
$marcoSalida = !empty($asistencia['hora_salida']);
$anticipada = $marcoEntrada && !$marcoSalida && date('H:i:s') < $salida;
app_header('Registrar asistencia', $user, 'marcar');
?>
<div class="section-intro"><div><h2>Mi jornada de hoy</h2><p>Fecha: <?= e(date('d/m/Y')) ?> · Hora oficial de Lima.</p></div></div>
<div class="content-grid">
<section class="panel marking-panel">
    <div class="panel-heading"><h3>Control de jornada</h3><span class="pill <?= $marcoSalida?'pill-green':($marcoEntrada?'pill-orange':'pill-gray') ?>"><?= $marcoSalida?'Jornada finalizada':($marcoEntrada?'En jornada':'Sin ingreso') ?></span></div>
    <div class="mark-clock" data-mark-clock><?= e(date('H:i:s')) ?></div>
    <p class="muted">Las horas guardadas se obtienen del servidor, no del reloj editable del dispositivo.</p>
    <div class="mark-times"><div><small>Entrada programada</small><strong><?= $entrada?e(substr($entrada,0,5)):'—' ?></strong></div><div><small>Salida programada</small><strong><?= $salida?e(substr($salida,0,5)):'—' ?></strong></div></div>
    <?php if ($asistencia && !$marcoEntrada): ?>
        <div class="info-note">Existe una jornada sin ingreso registrado. Envía una solicitud de corrección.</div>
    <?php elseif (!$marcoEntrada && !$horario): ?>
        <div class="info-note">No tienes un horario activo para hoy. Comunícate con administración.</div>
    <?php elseif (!$marcoSalida): ?>
        <form action="marcacion_guardar.php" method="post" class="form-stack" data-confirm="¿Confirmas tu <?= $marcoEntrada?'salida':'entrada' ?>?">
            <?= csrf_field() ?><input type="hidden" name="accion" value="<?= $marcoEntrada?'salida':'entrada' ?>">
            <?php if ($marcoEntrada): ?>
                <label for="motivo">Justificación de salida anticipada <?= $anticipada?'(obligatoria ahora)':'(solo si corresponde)' ?></label>
                <textarea id="motivo" name="motivo" rows="3" maxlength="1000" <?= $anticipada?'required':'' ?> placeholder="Describe el motivo si sales antes del horario."></textarea>
            <?php endif; ?>
            <button class="btn btn-primary btn-full" type="submit"><?= $marcoEntrada?'Registrar salida':'Registrar ingreso' ?></button>
        </form>
    <?php else: ?><div class="info-note">Tus marcaciones de hoy están registradas. Consulta el historial para verlas.</div><?php endif; ?>
</section>
<aside class="panel"><div class="panel-heading"><h3>Mis marcaciones</h3></div>
    <div class="mark-times"><div><small>Ingreso registrado</small><strong><?= e(mostrar_hora($asistencia['hora_ingreso'] ?? null)) ?></strong></div><div><small>Salida registrada</small><strong><?= e(mostrar_hora($asistencia['hora_salida'] ?? null)) ?></strong></div></div>
    <p>Tardanza: <strong><?= (int)($asistencia['minutos_tardanza'] ?? 0) ?> min</strong></p>
    <p>Salida anticipada: <strong><?= (int)($asistencia['minutos_salida_anticipada'] ?? 0) ?> min</strong></p>
    <a href="asistencias.php" class="btn btn-soft">Ver mi historial</a>
</aside>
</div>
<?php app_footer(); ?>
