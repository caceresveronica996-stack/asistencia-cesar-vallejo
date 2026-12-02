<?php
require 'app.php';
$user = require_login('administrador');
$id = (int)($_GET['id'] ?? 0);
$stmt = $cn->prepare('SELECT a.*, p.nombres, p.apellidos, p.dni FROM asistencias a INNER JOIN personal p ON a.id_personal = p.id_personal WHERE a.id_asistencia = ?');
$stmt->bind_param('i',$id); $stmt->execute(); $a = mysqli_fetch_assoc($stmt->get_result()); $stmt->close();
if (!$a) { flash('Asistencia no encontrada.', 'error'); go('asistencias.php'); }
$stmt=$cn->prepare('SELECT r.*, p.nombres, p.apellidos FROM registro_cambios r INNER JOIN usuarios u ON r.id_usuario = u.id_usuario INNER JOIN personal p ON u.id_personal = p.id_personal WHERE r.id_asistencia = ? ORDER BY r.id_cambio DESC');
$stmt->bind_param('i',$id); $stmt->execute(); $cambios = $stmt->get_result()->fetch_all(MYSQLI_ASSOC); $stmt->close();
app_header('Corrección de asistencia',$user,'asistencias');
?>
<div class="section-intro"><div><h2><?= e($a['nombres'].' '.$a['apellidos']) ?></h2><p><?= e($a['dni'].' · '.$a['fecha']) ?> · Programación: <?= e($a['entrada_programada'].' a '.$a['salida_programada']) ?></p></div><a class="btn btn-soft" href="asistencias.php">Volver al listado</a></div>
<div class="content-grid content-grid-personal">
<section class="panel"><div class="panel-heading"><h3>Historial de correcciones</h3><span class="subtle-tag">Auditoría</span></div><div class="table-scroll"><table><thead><tr><th>Fecha / responsable</th><th>Campo</th><th>Anterior</th><th>Nuevo</th><th>Motivo</th></tr></thead><tbody>
<?php foreach ($cambios as $c): ?><tr><td><?= e($c['fecha_cambio']) ?><span class="cell-secondary"><?= e($c['nombres'].' '.$c['apellidos']) ?></span></td><td><?= e(['hora_ingreso'=>'Hora de ingreso','hora_salida'=>'Hora de salida','minutos_tardanza'=>'Minutos de tardanza','minutos_salida_anticipada'=>'Salida anticipada (min)'][$c['campo_modificado']] ?? str_replace('_',' ',$c['campo_modificado'])) ?></td><td><?= e($c['valor_anterior'] ?? '—') ?></td><td><?= e($c['valor_nuevo'] ?? '—') ?></td><td><?= e($c['motivo']) ?></td></tr><?php endforeach; ?>
<?php if (!$cambios): ?><tr><td colspan="5" class="empty-state">No hay correcciones registradas.</td></tr><?php endif; ?></tbody></table></div></section>
<aside class="panel form-panel"><div class="panel-heading"><div><h3>Corregir marcación</h3><p class="muted">Selecciona el dato que necesitas corregir.</p></div></div>
    <div class="correction-current" aria-label="Marcaciones actuales">
        <div><span>Ingreso registrado</span><strong><?= e(mostrar_hora($a['hora_ingreso'])) ?></strong></div>
        <div><span>Salida registrada</span><strong><?= e(mostrar_hora($a['hora_salida'])) ?></strong></div>
    </div>
    <form method="post" action="asistencia_guardar.php" class="form-stack" data-confirm="¿Guardar la corrección con su motivo en el historial?">
        <?= csrf_field() ?><input type="hidden" name="id_asistencia" value="<?= $id ?>">
        <label for="tipo_correccion">¿Qué deseas corregir?</label>
        <select id="tipo_correccion" name="tipo_correccion" required>
            <option value="ingreso">Solo el ingreso</option>
            <option value="salida">Solo la salida</option>
            <option value="ambos">Ingreso y salida</option>
        </select>
        <div data-correction-field="ingreso"><label for="entrada">Nueva hora de ingreso</label><input type="time" step="1" id="entrada" name="entrada" value="<?= e($a['hora_ingreso'] ? substr($a['hora_ingreso'],11,8) : '') ?>" required></div>
        <div data-correction-field="salida"><label for="salida">Nueva hora de salida</label><input type="time" step="1" id="salida" name="salida" value="<?= e($a['hora_salida'] ? substr($a['hora_salida'],11,8) : '') ?>"></div>
        <label for="motivo">Motivo de la corrección</label><textarea name="motivo" id="motivo" rows="3" maxlength="1000" minlength="5" required placeholder="Explica por qué corresponde el cambio"></textarea>
        <p class="form-help">Los demás datos se conservarán. El cambio quedará identificado con su responsable y motivo.</p>
        <button type="submit" class="btn btn-primary btn-full">Guardar corrección</button>
    </form>
</aside></div>
<script>
(function () {
    const tipo = document.getElementById('tipo_correccion');
    const campos = ['ingreso', 'salida'];
    function actualizar() {
        campos.forEach(function (campo) {
            const contenedor = document.querySelector('[data-correction-field="' + campo + '"]');
            const input = contenedor.querySelector('input');
            const visible = tipo.value === 'ambos' || tipo.value === campo;
            contenedor.hidden = !visible;
            input.disabled = !visible;
            input.required = visible;
        });
    }
    tipo.addEventListener('change', actualizar);
    actualizar();
})();
</script>
<?php app_footer(); ?>
