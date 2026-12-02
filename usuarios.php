<?php
require 'app.php';
$user = require_login('administrador');
$sql='SELECT p.id_personal, p.dni, p.nombres, p.apellidos, p.estado AS estado_personal, c.nombre_cargo, u.id_usuario, u.rol, u.estado, ' . (seguridad_instalada() ? 'p.correo, p.correo_verificado_en' : 'NULL AS correo, NULL AS correo_verificado_en') . ' FROM personal p INNER JOIN cargos c ON p.id_cargo = c.id_cargo LEFT JOIN usuarios u ON p.id_personal = u.id_personal ORDER BY p.apellidos, p.nombres';
$personas=mysqli_query($cn,$sql)->fetch_all(MYSQLI_ASSOC);
$claveTemporal = $_SESSION['clave_temporal_mostrar'] ?? null;
unset($_SESSION['clave_temporal_mostrar']);
app_header('Usuarios y permisos',$user,'usuarios');
?>
<div class="section-intro"><div><h2>Cuentas de acceso</h2><p>Consulta cuentas, controla permisos y recupera accesos. Cada trabajador puede cambiar su contraseña desde «Mi cuenta y seguridad».</p></div><div class="inline-actions"><a href="diagnostico_correo.php" class="btn btn-outline">Probar correo</a><a href="personal.php" class="btn btn-soft">Gestionar personal</a></div></div>
<?php if ($claveTemporal): ?>
<section class="panel reset-result" role="status" aria-live="polite">
  <div class="panel-heading"><h3>Contraseña temporal generada</h3></div>
  <p>Entrega esta clave únicamente al trabajador indicado, de manera privada. Solo aparecerá una vez. Al iniciar sesión deberá crear su propia contraseña.</p>
  <div class="reset-worker"><strong><?= e($claveTemporal['nombre']) ?></strong><span>DNI: <?= e($claveTemporal['dni']) ?></span></div>
  <div class="reset-copy"><input type="text" value="<?= e($claveTemporal['clave']) ?>" id="clave-temp-mostrar" readonly aria-label="Contraseña temporal"><button type="button" class="btn btn-soft" data-copy-target="clave-temp-mostrar">Copiar clave</button></div>
  <p class="security-help">No guardes ni compartas esta clave por capturas o grupos de WhatsApp. Desaparecerá al abandonar esta página.</p>
</section>
<?php endif; ?>
<section class="panel"><div class="panel-heading"><h3>Usuarios de la institución</h3></div><div class="search-form"><input type="search" data-filter-input="usuarios-list" placeholder="Buscar trabajador o cargo" aria-label="Buscar usuario"></div><div class="table-scroll"><table id="usuarios-list"><thead><tr><th>Trabajador</th><th>Cargo actual</th><th>Rol</th><th>Acceso</th><th>Correo</th><th>Acciones</th></tr></thead><tbody>
<?php foreach ($personas as $p): $tiene = (bool)$p['id_usuario']; $activo=$tiene && (int)$p['estado'] && (int)$p['estado_personal']; ?><tr data-filter-row><td><strong><?= e($p['nombres'].' '.$p['apellidos']) ?></strong><span class="cell-secondary"><?= e($p['dni']) ?></span></td><td><?= e($p['nombre_cargo']) ?></td><td><?= $tiene?e($p['rol']):'—' ?></td><td><span class="pill <?= $activo?'pill-green':'pill-gray' ?>"><?= !$tiene?'Sin cuenta':($activo?'Habilitado':'Bloqueado') ?></span></td><td><?= !empty($p['correo_verificado_en']) ? 'Verificado' : 'Sin verificar' ?></td><td><div class="row-actions">
<?php if ($p['rol']!=='administrador'): ?><a class="text-link" href="personal.php?editar=<?= (int)$p['id_personal'] ?>"><?= $tiene?'Editar trabajador':'Crear cuenta' ?></a>
<?php if ($tiene && $activo && $p['rol']==='personal'): ?>
  <form action="usuario_restaurar.php" method="post" data-confirm="¿Generar una contraseña temporal para este trabajador? La contraseña anterior dejará de funcionar.">
    <?= csrf_field() ?><input type="hidden" name="id_usuario" value="<?= (int)$p['id_usuario'] ?>">
    <button class="text-link" type="submit">Restablecer acceso</button>
  </form>
<?php endif; ?>
<?php if ($tiene): ?><form action="usuario_estado.php" method="post" data-confirm="¿Cambiar el acceso de esta cuenta?"><?= csrf_field() ?><input type="hidden" name="id_usuario" value="<?= (int)$p['id_usuario'] ?>"><input type="hidden" name="estado" value="<?= (int)$p['estado']?0:1 ?>"><button class="text-link text-link-alt" <?= !(int)$p['estado'] && !(int)$p['estado_personal']?'disabled':'' ?>><?= (int)$p['estado']?'Bloquear':'Habilitar' ?></button></form><?php endif; ?>
<?php else: ?><span class="muted">Cuenta protegida</span><?php endif; ?></div></td></tr><?php endforeach; ?>
<?php if (!$personas): ?><tr><td colspan="6" class="empty-state">No hay trabajadores registrados.</td></tr><?php endif; ?><tr data-no-match hidden><td colspan="6" class="empty-state">No se encontraron coincidencias.</td></tr></tbody></table></div></section>
<?php app_footer(); ?>
