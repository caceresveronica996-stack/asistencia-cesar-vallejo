<?php
require 'app.php';
$esReporte = $esReporte ?? false;
$user = require_login($esReporte?'administrador':null);
$admin = $user['rol'] === 'administrador';
$pagina = $esReporte?'reportes.php':'asistencias.php';
$desde = (string)($_GET['desde'] ?? date('Y-m-01'));
$hasta = (string)($_GET['hasta'] ?? date('Y-m-d'));
$id = $admin ? max(0,(int)($_GET['personal'] ?? 0)) : (int)$user['id_personal'];
$filtro = (string)($_GET['filtro'] ?? 'todos');
$validos = ['todos','tardanza','anticipada','incompleta','completa'];
if (!in_array($filtro,$validos,true)) $filtro='todos';
$error = '';
$filas = [];
$personas = $admin ? mysqli_query($cn,'SELECT id_personal, nombres, apellidos, dni FROM personal ORDER BY apellidos, nombres')->fetch_all(MYSQLI_ASSOC) : [];
if (!fecha_valida($desde) || !fecha_valida($hasta) || $desde > $hasta) {
    $error = 'Selecciona un rango de fechas válido.';
} else {
    $sql = 'SELECT a.*, p.dni, p.nombres, p.apellidos, c.nombre_cargo FROM asistencias a INNER JOIN personal p ON a.id_personal = p.id_personal INNER JOIN cargos c ON c.id_cargo = p.id_cargo WHERE a.fecha BETWEEN ? AND ? AND (? = 0 OR a.id_personal = ?)';
    if ($filtro==='tardanza') $sql.=' AND a.minutos_tardanza > 0';
    if ($filtro==='anticipada') $sql.=' AND a.minutos_salida_anticipada > 0';
    if ($filtro==='incompleta') $sql.=' AND (a.hora_ingreso IS NULL OR a.hora_salida IS NULL)';
    if ($filtro==='completa') $sql.=' AND a.hora_ingreso IS NOT NULL AND a.hora_salida IS NOT NULL';
    $sql.=' ORDER BY a.fecha DESC, p.apellidos, p.nombres';
    $stmt=$cn->prepare($sql); $stmt->bind_param('ssii',$desde,$hasta,$id,$id); $stmt->execute();
    $resultado=$stmt->get_result(); while ($fila=mysqli_fetch_assoc($resultado)) $filas[]=$fila; $stmt->close();
}
if ($esReporte && isset($_GET['csv']) && !$error) {
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="asistencias_'.$desde.'_'.$hasta.'.csv"');
    $salida = fopen('php://output','w'); fwrite($salida,"\xEF\xBB\xBF");
    fputcsv($salida,['DNI','Trabajador','Cargo actual','Fecha','Entrada programada','Salida programada','Ingreso','Salida','Tardanza (min)','Salida anticipada (min)'],';','"','');
    foreach ($filas as $a) {
        $datos = [$a['dni'],$a['nombres'].' '.$a['apellidos'],$a['nombre_cargo'],$a['fecha'],$a['entrada_programada'],$a['salida_programada'],$a['hora_ingreso'],$a['hora_salida'],$a['minutos_tardanza'],$a['minutos_salida_anticipada']];
        foreach ($datos as &$v) { $v=(string)$v; if (preg_match('/^[\s]*[=+@-]/u',$v) || preg_match('/^[\t\r\n]/',$v)) $v="'".$v; } unset($v);
        fputcsv($salida,$datos,';','"','');
    }
    fclose($salida); exit;
}
$nombreSeleccionado = 'Todos';
if ($admin && $id) {
    foreach ($personas as $p) {
        if ((int)$p['id_personal'] === $id) {
            $nombreSeleccionado = $p['apellidos'].' '.$p['nombres'];
            break;
        }
    }
}
$total = count($filas); $tardanzas = 0; $anticipadas = 0; $completas = 0;
foreach ($filas as $a) { if ((int)$a['minutos_tardanza']>0) $tardanzas++; if ((int)$a['minutos_salida_anticipada']>0) $anticipadas++; if ($a['hora_ingreso'] && $a['hora_salida']) $completas++; }
app_header($esReporte?'Reportes de asistencia':($admin?'Control de asistencias':'Mi historial de asistencia'),$user,$esReporte?'reportes':'asistencias');
?>
<div class="section-intro"><div><h2><?= $esReporte?'Consulta y exportación':'Registros de asistencia' ?></h2><p>Consulta las marcaciones guardadas por periodo. Los días sin registro no aparecen como asistencias.</p></div><?php if ($admin && !$esReporte): ?><a class="btn btn-soft" href="reportes.php">Generar reporte</a><?php elseif (!$admin): ?><a class="btn btn-soft" href="marcar.php">Marcar asistencia</a><?php endif; ?></div>
<section class="panel module-panel no-print">
<form class="module-filters" method="get" action="<?= e($pagina) ?>">
    <div><label for="desde">Desde</label><input type="date" id="desde" name="desde" value="<?= e($desde) ?>" required></div>
    <div><label for="hasta">Hasta</label><input type="date" id="hasta" name="hasta" value="<?= e($hasta) ?>" required></div>
    <?php if ($admin): ?><div><label for="personal">Trabajador</label><select id="personal" name="personal"><option value="0">Todos</option><?php foreach ($personas as $p): ?><option value="<?= (int)$p['id_personal'] ?>" <?= $id===(int)$p['id_personal']?'selected':'' ?>><?= e($p['apellidos'].' '.$p['nombres'].' · '.$p['dni']) ?></option><?php endforeach; ?></select></div><?php endif; ?>
    <div><label for="filtro">Incidencia</label><select id="filtro" name="filtro"><?php foreach (['todos'=>'Todas','tardanza'=>'Tardanzas','anticipada'=>'Salidas anticipadas','incompleta'=>'Sin entrada o salida','completa'=>'Jornadas completas'] as $v=>$label): ?><option value="<?= e($v) ?>" <?= $filtro===$v?'selected':'' ?>><?= e($label) ?></option><?php endforeach; ?></select></div>
    <button class="btn btn-primary">Aplicar filtros</button><a class="btn btn-outline" href="<?= e($pagina) ?>">Limpiar</a>
</form>
</section>
<?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php else: ?>
<div class="stats-grid compact-stats"><article class="stat-card"><span class="stat-label">Registros</span><strong><?= $total ?></strong></article><article class="stat-card"><span class="stat-label">Jornadas completas</span><strong><?= $completas ?></strong></article><article class="stat-card"><span class="stat-label">Tardanzas</span><strong><?= $tardanzas ?></strong></article><article class="stat-card"><span class="stat-label">Salidas anticipadas</span><strong><?= $anticipadas ?></strong></article></div>
<section class="panel"><div class="panel-heading"><div><h3><?= $esReporte?'Reporte de asistencia':'Detalle de marcaciones' ?></h3><p class="muted">Periodo: <?= e(date('d/m/Y', strtotime($desde))) ?> al <?= e(date('d/m/Y', strtotime($hasta))) ?></p></div>
    <?php if ($esReporte): ?><div class="inline-actions no-print"><a class="btn btn-primary" href="<?= e($pagina.'?'.http_build_query(['desde'=>$desde,'hasta'=>$hasta,'personal'=>$id,'filtro'=>$filtro,'csv'=>1])) ?>">Exportar CSV</a><a class="btn btn-outline" href="<?= e('reporte_imprimir.php?'.http_build_query(['desde'=>$desde,'hasta'=>$hasta,'personal'=>$id,'filtro'=>$filtro])) ?>" target="_blank" rel="noopener">Vista A4 / PDF</a></div><?php endif; ?>
</div>
<div class="table-scroll"><table class="attendance-table"><thead><tr><?php if ($admin): ?><th>Trabajador</th><?php endif; ?><th>Fecha</th><th>Programado</th><th>Ingreso</th><th>Salida</th><th>Tardanza</th><th>Salida anticipada</th><?php if ($admin && !$esReporte): ?><th>Acción</th><?php endif; ?></tr></thead><tbody>
<?php foreach ($filas as $a): ?><tr><?php if ($admin): ?><td><strong><?= e($a['nombres'].' '.$a['apellidos']) ?></strong><span class="cell-secondary"><?= e($a['dni'].' · '.$a['nombre_cargo']) ?></span></td><?php endif; ?><td><?= e($a['fecha']) ?></td><td><?= e(substr($a['entrada_programada'],0,5).' – '.substr($a['salida_programada'],0,5)) ?></td><td><?= e(mostrar_hora($a['hora_ingreso'])) ?></td><td><?= e(mostrar_hora($a['hora_salida'])) ?></td><td class="<?= (int)$a['minutos_tardanza']?'incidence':'' ?>"><?= $a['hora_ingreso']?(int)$a['minutos_tardanza'].' min':'—' ?></td><td class="<?= (int)$a['minutos_salida_anticipada']?'incidence':'' ?>"><?= $a['hora_salida']?(int)$a['minutos_salida_anticipada'].' min':'—' ?></td><?php if ($admin && !$esReporte): ?><td><a class="text-link" href="asistencia_editar.php?id=<?= (int)$a['id_asistencia'] ?>">Corregir / historial</a></td><?php endif; ?></tr><?php endforeach; ?>
<?php if (!$filas): ?><tr><td colspan="<?= $admin?($esReporte?7:8):6 ?>" class="empty-state">No hay asistencias para los filtros seleccionados.</td></tr><?php endif; ?>
</tbody></table></div></section>
<?php endif; ?>
<?php if ($esReporte && !$error): ?>
<section class="print-document" aria-label="Documento de impresión del reporte de asistencias">
  <header class="print-letterhead">
    <img src="img/escudo.png" alt="Escudo de la I.E. N.° 86157 César Vallejo" class="print-school-logo">
    <div class="print-letterhead-text">
      <div class="print-institution">INSTITUCIÓN EDUCATIVA N.° 86157 «CÉSAR VALLEJO» DE HUIÑA</div>
      <h1>REPORTE DE ASISTENCIAS DEL PERSONAL</h1>
      <p>Control de asistencias y horarios · Documento generado desde el sistema institucional</p>
    </div>
  </header>
  <div class="print-metadata">
     <div><b>Periodo:</b> <?= e(date('d/m/Y',strtotime($desde))) ?> al <?= e(date('d/m/Y',strtotime($hasta))) ?></div>
     <div><b>Trabajador:</b> <?= e($nombreSeleccionado) ?></div>
     <div><b>Filtro:</b> <?= e(['todos'=>'Todas las incidencias','tardanza'=>'Tardanzas','anticipada'=>'Salidas anticipadas','incompleta'=>'Marcaciones incompletas','completa'=>'Jornadas completas'][$filtro]) ?></div>
     <div><b>Emitido:</b> <?= e(date('d/m/Y H:i')) ?></div>
  </div>
  <div class="print-totals">
    <span><b>Registros:</b> <?= $total ?></span>
    <span><b>Jornadas completas:</b> <?= $completas ?></span>
    <span><b>Tardanzas:</b> <?= $tardanzas ?></span>
    <span><b>Salidas anticipadas:</b> <?= $anticipadas ?></span>
  </div>
  <table class="print-attendance-table">
    <colgroup><col style="width:30%"><col style="width:12%"><col style="width:15%"><col style="width:11%"><col style="width:11%"><col style="width:10%"><col style="width:11%"></colgroup>
    <thead><tr><th>Trabajador / DNI</th><th>Fecha</th><th>Horario</th><th>Ingreso</th><th>Salida</th><th>Tardanza</th><th>Salida anticipada</th></tr></thead>
    <tbody>
      <?php foreach ($filas as $a): ?>
      <tr>
        <td class="print-worker"><strong><?= e($a['apellidos'].' '.$a['nombres']) ?></strong><small><?= e($a['dni'].' · '.$a['nombre_cargo']) ?></small></td>
        <td><?= e(date('d/m/Y',strtotime($a['fecha']))) ?></td>
        <td><?= e(substr($a['entrada_programada'],0,5).'–'.substr($a['salida_programada'],0,5)) ?></td>
        <td><?= e($a['hora_ingreso'] ? substr($a['hora_ingreso'],11,5) : '—') ?></td>
        <td><?= e($a['hora_salida'] ? substr($a['hora_salida'],11,5) : '—') ?></td>
        <td><?= $a['hora_ingreso'] ? (int)$a['minutos_tardanza'].' min' : '—' ?></td>
        <td><?= $a['hora_salida'] ? (int)$a['minutos_salida_anticipada'].' min' : '—' ?></td>
      </tr>
      <?php endforeach; ?>
      <?php if (!$filas): ?><tr><td colspan="7">Sin registros para los filtros seleccionados.</td></tr><?php endif; ?>
    </tbody>
  </table>
  <div class="print-footer-note">Reporte generado con datos registrados en el sistema. Las correcciones de asistencia se conservan en el historial de auditoría.</div>
</section>
<?php endif; ?>
<?php app_footer(); ?>
