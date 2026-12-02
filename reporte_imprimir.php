<?php
/** Reporte para impresión A4: documento separado del panel administrativo. */
require __DIR__ . '/app.php';
$user = require_login('administrador');

$desde = (string)($_GET['desde'] ?? date('Y-m-01'));
$hasta = (string)($_GET['hasta'] ?? date('Y-m-d'));
$id = max(0, (int)($_GET['personal'] ?? 0));
$filtro = (string)($_GET['filtro'] ?? 'todos');
$filtros = [
    'todos'      => 'Todos los registros',
    'tardanza'   => 'Tardanzas',
    'anticipada' => 'Salidas anticipadas',
    'incompleta' => 'Marcaciones incompletas',
    'completa'   => 'Jornadas completas',
];
if (!isset($filtros[$filtro])) $filtro = 'todos';
if (!fecha_valida($desde) || !fecha_valida($hasta) || $desde > $hasta) {
    http_response_code(400);
    exit('El periodo seleccionado no es válido. Regresa a Reportes y revisa las fechas.');
}

$nombrePersonal = 'Todo el personal';
if ($id > 0) {
    $q = $cn->prepare('SELECT apellidos, nombres FROM personal WHERE id_personal = ? LIMIT 1');
    $q->bind_param('i', $id);
    $q->execute();
    $p = $q->get_result()->fetch_assoc();
    $q->close();
    $nombrePersonal = $p ? $p['apellidos'].' '.$p['nombres'] : 'Trabajador no encontrado';
}

$sql = 'SELECT a.*, p.dni, p.nombres, p.apellidos, c.nombre_cargo
        FROM asistencias a
        INNER JOIN personal p ON a.id_personal = p.id_personal
        INNER JOIN cargos c ON c.id_cargo = p.id_cargo
        WHERE a.fecha BETWEEN ? AND ? AND (? = 0 OR a.id_personal = ?)';
if ($filtro === 'tardanza') $sql .= ' AND a.minutos_tardanza > 0';
if ($filtro === 'anticipada') $sql .= ' AND a.minutos_salida_anticipada > 0';
if ($filtro === 'incompleta') $sql .= ' AND (a.hora_ingreso IS NULL OR a.hora_salida IS NULL)';
if ($filtro === 'completa') $sql .= ' AND a.hora_ingreso IS NOT NULL AND a.hora_salida IS NOT NULL';
$sql .= ' ORDER BY a.fecha DESC, p.apellidos, p.nombres';
$stmt = $cn->prepare($sql);
$stmt->bind_param('ssii', $desde, $hasta, $id, $id);
$stmt->execute();
$filas = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$parametros = http_build_query(['desde'=>$desde,'hasta'=>$hasta,'personal'=>$id,'filtro'=>$filtro]);
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Reporte de asistencias · I.E. 86157</title>
<style>
  :root { color-scheme: light; }
  *, *::before, *::after { box-sizing: border-box; }
  html { font-family: Arial, Helvetica, sans-serif; color: #18212a; }
  body { margin:0; background:#e8ecef; font-size:12px; }
  .toolbar { display:flex; justify-content:space-between; align-items:center; gap:16px; max-width:210mm; padding:12px 0; margin:0 auto; }
  .toolbar p { margin:0; color:#4c5a65; font-size:13px; }
  .toolbar-actions { display:flex; gap:8px; }
  .toolbar a, .toolbar button { display:inline-flex; justify-content:center; align-items:center; padding:10px 15px; border:1px solid #aab9b1; border-radius:6px; background:#fff; color:#174e3c; font:600 13px Arial,sans-serif; text-decoration:none; white-space:nowrap; cursor:pointer; }
  .toolbar button { background:#135b41; color:white; border-color:#135b41; }
  .sheet { width:210mm; min-height:297mm; padding:14mm 13mm; margin:0 auto 30px; background:white; box-shadow:0 5px 20px #0002; }
  .letterhead { display:flex; align-items:center; gap:12px; border-bottom:1.5px solid #1f2937; padding-bottom:12px; margin-bottom:14px; }
  .letterhead img { display:block; width:49px; height:56px; object-fit:contain; flex:none; }
  .letterhead h1 { font:700 15px/1.25 Arial,sans-serif; margin:6px 0 4px; color:#18212a; }
  .letterhead p { margin:0; font-size:10px; line-height:1.4; color:#42515e; }
  .school { font-size:10px; font-weight:700; letter-spacing:.025em; }
  .meta { margin:0 0 13px; font-size:11px; line-height:1.45; }
  .meta p { margin:0 0 5px; overflow-wrap:break-word; }
  .meta strong { font-weight:700; }
  .results { font-size:11px; font-weight:700; padding:7px 0; margin-bottom:8px; border-top:1px solid #b7c1c8; }
  table { border-collapse:collapse; border-spacing:0; width:100%; table-layout:fixed; }
  col.date { width:16%; } col.worker { width:37%; } col.time { width:10%; } col.issue { width:27%; }
  th, td { text-align:left; border:1px solid #b6c0c7; padding:6px 6px; vertical-align:top; overflow-wrap:break-word; word-break:normal; }
  th { background:#eff1f2; font-size:10px; font-weight:700; }
  td { font-size:10px; line-height:1.35; }
  td small { display:block; font-size:9px; color:#4b5964; margin-top:2px; }
  td.worker { font-weight:700; }
  td.worker small { font-weight:400; }
  td.time { white-space:nowrap; font-variant-numeric:tabular-nums; }
  .issue-item { display:block; }
  tbody tr { break-inside:avoid; page-break-inside:avoid; }
  thead { display:table-header-group; }
  tfoot { display:table-footer-group; }
  .empty { text-align:center; padding:22px 10px; font-size:11px; color:#42515e; }
  .footnote { color:#54616b; font-size:9px; margin:13px 0 0; line-height:1.4; }
  @page { size:A4 portrait; margin:14mm 13mm; }
  @media print {
    html, body { margin:0!important; padding:0!important; width:auto!important; background:white!important; }
    .toolbar { display:none!important; }
    .sheet { margin:0!important; padding:0!important; min-height:0!important; width:auto!important; box-shadow:none!important; }
    .letterhead { margin-top:0; }
    th { background:#eff1f2!important; -webkit-print-color-adjust:exact; print-color-adjust:exact; }
    table { width:100%!important; }
    tr, .letterhead, .meta, .results { break-inside:avoid; page-break-inside:avoid; }
  }
  @media screen and (max-width:850px) {
    .toolbar { padding:12px 16px; max-width:100%; flex-direction:column; }
    .sheet { max-width:100%; min-height:0; margin-bottom:20px; }
  }
</style>
</head>
<body>
  <div class="toolbar">
    <p>Vista previa del reporte en papel <strong>A4 vertical</strong></p>
    <div class="toolbar-actions">
      <a href="<?= e('reportes.php?'.$parametros) ?>">Volver</a>
      <button type="button" onclick="window.print()">Imprimir / Guardar PDF</button>
    </div>
  </div>
  <main class="sheet">
    <header class="letterhead">
      <img src="img/escudo.png" alt="Escudo oficial de la I.E. 86157">
      <div>
        <div class="school">I.E. N.° 86157 «CÉSAR VALLEJO» DE HUIÑA</div>
        <h1>REPORTE DE ASISTENCIAS</h1>
        <p>Registro de ingresos y salidas del personal</p>
      </div>
    </header>
    <section class="meta" aria-label="Información del reporte">
      <p><strong>Periodo:</strong> <?= e(date('d/m/Y',strtotime($desde))) ?> al <?= e(date('d/m/Y',strtotime($hasta))) ?> &nbsp; | &nbsp; <strong>Filtro:</strong> <?= e($filtros[$filtro]) ?></p>
      <p><strong>Personal:</strong> <?= e($nombrePersonal) ?></p>
    </section>
    <div class="results">Total de registros: <?= count($filas) ?></div>
    <table aria-label="Detalle de registros de asistencia">
      <colgroup><col class="date"><col class="worker"><col class="time"><col class="time"><col class="issue"></colgroup>
      <thead><tr><th>Fecha</th><th>Personal</th><th>Ingreso</th><th>Salida</th><th>Observación</th></tr></thead>
      <tbody>
      <?php foreach ($filas as $a):
          $observaciones=[];
          if (!$a['hora_ingreso']) $observaciones[]='Sin ingreso';
          if (!$a['hora_salida']) $observaciones[]='Sin salida';
          if ($a['hora_ingreso'] && (int)$a['minutos_tardanza'] > 0) $observaciones[]='Tardanza: '.(int)$a['minutos_tardanza'].' min';
          if ($a['hora_salida'] && (int)$a['minutos_salida_anticipada'] > 0) $observaciones[]='Salida anticipada: '.(int)$a['minutos_salida_anticipada'].' min';
          if (!$observaciones) $observaciones[]='Sin incidencias';
      ?>
        <tr>
          <td><?= e(date('d/m/Y',strtotime($a['fecha']))) ?></td>
          <td class="worker"><?= e($a['apellidos'].' '.$a['nombres']) ?><small>DNI: <?= e($a['dni']) ?></small></td>
          <td class="time"><?= e($a['hora_ingreso'] ? date('H:i',strtotime($a['hora_ingreso'])) : '—') ?></td>
          <td class="time"><?= e($a['hora_salida'] ? date('H:i',strtotime($a['hora_salida'])) : '—') ?></td>
          <td><?php foreach ($observaciones as $obs): ?><span class="issue-item"><?= e($obs) ?></span><?php endforeach; ?></td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$filas): ?><tr><td class="empty" colspan="5">No hay registros para el periodo y los filtros seleccionados.</td></tr><?php endif; ?>
      </tbody>
    </table>
    <p class="footnote">Documento de consulta. Las correcciones de asistencia permanecen registradas en el sistema.</p>
  </main>
</body>
</html>
