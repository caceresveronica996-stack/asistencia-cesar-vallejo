<?php
require 'app.php';
$user = require_login('administrador');
$dias = [1=>'Lunes','Martes','Miércoles','Jueves','Viernes','Sábado','Domingo'];
$personas = mysqli_query($cn, 'SELECT id_personal, dni, nombres, apellidos, estado FROM personal ORDER BY apellidos, nombres')->fetch_all(MYSQLI_ASSOC);
$id = max(0, (int) ($_GET['personal'] ?? 0));
if (!$id && $personas) $id = (int)$personas[0]['id_personal'];
$seleccionado = null;
foreach ($personas as $p) {
    if ((int)$p['id_personal'] === $id) $seleccionado = $p;
}
$horarios = [];
if ($seleccionado) {
    $stmt = $cn->prepare('SELECT id_horario, dia_semana, hora_entrada, hora_salida, estado FROM horarios WHERE id_personal = ? ORDER BY dia_semana');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $resultado = $stmt->get_result();
    while ($fila = mysqli_fetch_assoc($resultado)) $horarios[(int)$fila['dia_semana']] = $fila;
    $stmt->close();
}
$dia = (int)($_GET['dia'] ?? 0);
if (!isset($dias[$dia])) {
    // Por defecto, mostrar un día libre; si están ocupados, editar el primero.
    $dia = 1;
    foreach ($dias as $n => $nombreDia) {
        if (!isset($horarios[$n])) { $dia = $n; break; }
    }
}
$editar = $horarios[$dia] ?? null;
app_header('Horarios individuales', $user, 'horarios');
?>
<div class="section-intro"><div><h2>Programación semanal</h2><p>Asigna una jornada por día a cada trabajador.</p></div></div>
<section class="panel module-panel">
    <form method="get" class="module-filters">
        <div><label for="personal">Trabajador</label><select id="personal" name="personal" required>
            <?php foreach ($personas as $p): ?>
                <option value="<?= (int)$p['id_personal'] ?>" <?= $id === (int)$p['id_personal'] ? 'selected' : '' ?>><?= e($p['apellidos'].' '.$p['nombres'].' · '.$p['dni'].((int)$p['estado'] ? '' : ' (inactivo)')) ?></option>
            <?php endforeach; ?>
        </select></div>
        <button class="btn btn-primary" <?= !$personas ? 'disabled' : '' ?>>Consultar horario</button>
    </form>
</section>
<?php if ($seleccionado): ?>
<div class="content-grid content-grid-personal">
<section class="panel">
    <div class="panel-heading"><div><h3><?= e($seleccionado['nombres'].' '.$seleccionado['apellidos']) ?></h3><p class="muted">Horario de lunes a domingo</p></div><span class="subtle-tag"><?= count(array_filter($horarios, fn($h) => (int)$h['estado'] === 1)) ?> días activos</span></div>
    <div class="table-scroll"><table><thead><tr><th>Día</th><th>Entrada</th><th>Salida</th><th>Estado</th><th>Acciones</th></tr></thead><tbody>
    <?php foreach ($dias as $n=>$nombre): $h = $horarios[$n] ?? null; ?>
        <tr><td><strong><?= e($nombre) ?></strong></td><td><?= $h ? e(substr($h['hora_entrada'],0,5)) : '—' ?></td><td><?= $h ? e(substr($h['hora_salida'],0,5)) : '—' ?></td>
            <td><span class="pill <?= $h && (int)$h['estado'] ? 'pill-green' : 'pill-gray' ?>"><?= !$h ? 'Sin asignar' : ((int)$h['estado'] ? 'Activo' : 'Inactivo') ?></span></td>
            <td><div class="row-actions"><a class="text-link" href="horarios.php?personal=<?= $id ?>&amp;dia=<?= $n ?>"><?= $h ? 'Editar' : 'Asignar' ?></a>
            <?php if ($h): ?>
                <form method="post" action="horario_guardar.php" data-confirm="¿Cambiar el estado del horario?"><?= csrf_field() ?>
                    <input type="hidden" name="personal" value="<?= $id ?>"><input type="hidden" name="dia" value="<?= $n ?>"><input type="hidden" name="accion" value="<?= (int)$h['estado'] ? 'desactivar' : 'activar' ?>">
                    <button class="text-link text-link-alt" type="submit"><?= (int)$h['estado'] ? 'Desactivar' : 'Activar' ?></button>
                </form>
            <?php endif; ?></div></td></tr>
    <?php endforeach; ?>
    </tbody></table></div>
</section>
<aside class="panel form-panel">
    <div class="panel-heading"><div><h3><?= $editar ? 'Editar horario' : 'Asignar horario' ?></h3><p class="muted">Los cambios aplican a futuras marcaciones.</p></div></div>
    <form action="horario_guardar.php" method="post" class="form-stack">
        <?= csrf_field() ?><input type="hidden" name="personal" value="<?= $id ?>"><input type="hidden" name="accion" value="guardar"><input type="hidden" name="id_horario" value="<?= (int)($editar['id_horario'] ?? 0) ?>">
        <label for="dia">Día de la semana</label>
        <select id="dia" name="dia" required onchange="window.location.href='horarios.php?personal=<?= $id ?>&amp;dia='+this.value">
            <?php foreach ($dias as $n => $nombre): ?>
                <option value="<?= $n ?>" <?= $dia === $n ? 'selected' : '' ?>><?= e($nombre) ?> · <?= isset($horarios[$n]) ? 'Editar horario' : 'Asignar horario' ?></option>
            <?php endforeach; ?>
        </select>
        <p class="form-help">Puedes elegir cualquiera de los siete días. Si ya tiene horario, se cargarán sus datos para editarlo.</p>
        <label for="entrada">Hora de entrada</label><input type="time" id="entrada" name="entrada" required value="<?= e(substr($editar['hora_entrada'] ?? '08:00',0,5)) ?>">
        <label for="salida">Hora de salida</label><input type="time" id="salida" name="salida" required value="<?= e(substr($editar['hora_salida'] ?? '13:30',0,5)) ?>">
        <button class="btn btn-primary btn-full" <?= !(int)$seleccionado['estado'] || (!$editar && count($horarios)===7) ? 'disabled' : '' ?>>Guardar horario</button>
        <?php if ($editar): ?><a class="btn btn-outline" href="horarios.php?personal=<?= $id ?>">Cancelar edición</a><?php endif; ?>
    </form>
    <?php if (!(int)$seleccionado['estado']): ?><p class="form-help">Activa al trabajador antes de asignar o modificar horarios.</p><?php endif; ?>
</aside>
</div>
<?php else: ?><div class="panel empty-state">Registra un trabajador para asignarle horarios.</div><?php endif; ?>
<?php app_footer(); ?>
