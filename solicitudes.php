<?php
require 'app.php';
$user = require_login();
$admin = $user['rol'] === 'administrador';
$estado = (string)($_GET['estado'] ?? '');
if (!in_array($estado, ['', 'Pendiente','Aprobada','Rechazada'], true)) $estado = '';
$id = (int)$user['id_personal'];
$sql = 'SELECT s.*, p.dni, p.nombres, p.apellidos FROM solicitudes s INNER JOIN personal p ON p.id_personal = s.id_personal';
if ($admin) {
    $stmt = $cn->prepare($sql.' WHERE (? = \'\' OR s.estado = ?) ORDER BY s.fecha_solicitud DESC, s.id_solicitud DESC');
    $stmt->bind_param('ss',$estado,$estado);
} else {
    $stmt = $cn->prepare($sql.' WHERE s.id_personal = ? AND (? = \'\' OR s.estado = ?) ORDER BY s.fecha_solicitud DESC, s.id_solicitud DESC');
    $stmt->bind_param('iss',$id,$estado,$estado);
}
$stmt->execute(); $solicitudes = $stmt->get_result()->fetch_all(MYSQLI_ASSOC); $stmt->close();
app_header($admin?'Solicitudes y justificaciones':'Mis solicitudes',$user,'solicitudes');
?>
<div class="section-intro"><div><h2><?= $admin?'Revisión de solicitudes':'Justificaciones y correcciones' ?></h2><p><?= $admin?'Revisa y responde las solicitudes del personal.':'Solicita una revisión de tus marcaciones a administración.' ?></p></div></div>
<div class="<?= $admin?'':'content-grid content-grid-personal' ?>">
<section class="panel module-panel">
    <form method="get" class="module-filters"><div><label for="estado">Estado</label><select id="estado" name="estado"><option value="">Todos</option><?php foreach (['Pendiente','Aprobada','Rechazada'] as $e): ?><option <?= $estado===$e?'selected':'' ?>><?= e($e) ?></option><?php endforeach; ?></select></div><button class="btn btn-soft">Filtrar</button></form>
    <div class="panel-heading"><h3>Solicitudes registradas</h3><span class="subtle-tag"><?= count($solicitudes) ?> registros</span></div>
    <?php if (!$solicitudes): ?><p class="empty-state">No hay solicitudes con este filtro.</p><?php endif; ?>
    <?php foreach ($solicitudes as $s): ?>
    <article class="request-item">
        <div class="request-heading"><div><h3><?= e($s['tipo']) ?> · <?= e($s['fecha_referencia']) ?></h3><?php if ($admin): ?><p class="muted"><?= e($s['nombres'].' '.$s['apellidos'].' · '.$s['dni']) ?></p><?php endif; ?></div><span class="pill <?= $s['estado']==='Pendiente'?'pill-orange':($s['estado']==='Aprobada'?'pill-green':'pill-gray') ?>"><?= e($s['estado']) ?></span></div>
        <p class="request-text"><?= e($s['motivo']) ?></p><small class="muted">Enviada: <?= e($s['fecha_solicitud']) ?></small>
        <?php if ($s['fecha_revision']): ?><p class="form-help">Revisión: <?= e($s['fecha_revision']) ?> · <?= e($s['observacion_revision'] ?? '') ?></p><?php endif; ?>
        <?php if ($admin && $s['estado']==='Pendiente'): ?>
        <form method="post" action="solicitud_guardar.php" class="form-stack"><?= csrf_field() ?><input type="hidden" name="id_solicitud" value="<?= (int)$s['id_solicitud'] ?>"><label for="nota<?= (int)$s['id_solicitud'] ?>">Observación de revisión (obligatoria al rechazar)</label><textarea id="nota<?= (int)$s['id_solicitud'] ?>" name="nota" rows="2" maxlength="1000"></textarea><div class="inline-actions"><button class="btn btn-primary" name="accion" value="Aprobada">Aprobar</button><button class="btn btn-outline" name="accion" value="Rechazada">Rechazar</button></div></form>
        <?php endif; ?>
        <?php if ($admin && $s['estado']==='Aprobada' && $s['tipo']==='Corrección' && !$s['id_asistencia']): ?><p class="form-help">No existe una marcación vinculada a esta fecha. La aprobación no genera una asistencia automáticamente.</p><?php endif; ?>
        <?php if ($admin && $s['estado']==='Aprobada' && $s['tipo']==='Corrección' && $s['id_asistencia']): ?><a class="text-link" href="asistencia_editar.php?id=<?= (int)$s['id_asistencia'] ?>">Revisar y corregir marcación</a><?php endif; ?>
    </article>
    <?php endforeach; ?>
</section>
<?php if (!$admin): ?>
<aside class="panel form-panel"><div class="panel-heading"><div><h3>Nueva solicitud</h3><p class="muted">Indica la fecha y el motivo. La decisión la toma administración.</p></div></div>
<form method="post" action="solicitud_guardar.php" class="form-stack"><?= csrf_field() ?><input type="hidden" name="accion" value="crear">
    <label for="tipo">Tipo</label><select id="tipo" name="tipo"><option>Corrección</option><option>Salida anticipada</option></select>
    <label for="fecha">Fecha de referencia</label><input type="date" id="fecha" name="fecha" required max="<?= e(date('Y-m-d')) ?>" value="<?= e(date('Y-m-d')) ?>">
    <label for="motivo">Motivo</label><textarea id="motivo" name="motivo" required maxlength="1000" rows="5"></textarea>
    <button class="btn btn-primary btn-full">Enviar solicitud</button>
</form></aside>
<?php endif; ?></div>
<?php app_footer(); ?>
