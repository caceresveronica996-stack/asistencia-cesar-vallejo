<?php
require_once __DIR__ . '/app.php';
$user = require_login();
if (!seguridad_instalada()) {
    app_header('Mi cuenta y seguridad', $user, 'cuenta');
    echo '<section class="panel"><h2>Actualización requerida</h2><p>La base de datos aún no está preparada para gestionar correos y contraseñas.</p>';
    if ($user['rol'] === 'administrador') echo '<a class="btn btn-primary" href="activar_mejoras.php">Activar mejoras de seguridad</a>';
    else echo '<p>Solicita a administración que active la actualización del sistema.</p>';
    echo '</section>';
    app_footer();
    exit;
}
$idPersonal = (int)$user['id_personal'];
$stmt = $cn->prepare('SELECT p.dni,p.nombres,p.apellidos,p.correo,p.correo_verificado_en,c.nombre_cargo FROM personal p JOIN cargos c ON c.id_cargo=p.id_cargo WHERE p.id_personal=? LIMIT 1');
$stmt->bind_param('i', $idPersonal);
$stmt->execute();
$persona = $stmt->get_result()->fetch_assoc();
$stmt->close();
$pendiente = null;
$stmt = $cn->prepare('SELECT correo_pendiente, vence_en FROM verificaciones_correo WHERE id_usuario=?');
$idUsuario=(int)$user['id_usuario'];
$stmt->bind_param('i',$idUsuario);
$stmt->execute();
$pendiente=$stmt->get_result()->fetch_assoc();
$stmt->close();
$sesionReciente = !empty($_SESSION['authenticated_at']) && time()-(int)$_SESSION['authenticated_at'] <= 15*60;
app_header('Mi cuenta y seguridad',$user,'cuenta');
?>
<section class="section-intro"><div><span class="kicker">CUENTA PERSONAL</span><h2>Seguridad y recuperación de acceso</h2><p>Actualiza tu contraseña y registra un correo opcional que te ayudará si olvidas tu clave.</p></div></section>
<div class="security-grid">
    <section class="panel security-panel">
        <div class="panel-heading"><div><h3>Cambiar mi contraseña</h3><p class="muted">Puedes cambiar tu clave cuando lo necesites. No necesitas recordar la contraseña inicial de demostración.</p></div><span class="pill pill-green">Acceso protegido</span></div>
        <?php if (!empty($user['debe_cambiar_clave'])): ?><div class="alert alert-error">Debes cambiar la contraseña temporal para continuar utilizando el sistema.</div><?php endif; ?>
        <form method="post" action="cuenta_clave_guardar.php" class="form-stack">
            <?= csrf_field() ?>
            <label for="actual">Contraseña actual</label><input id="actual" name="actual" type="password" autocomplete="current-password" required>
            <label for="nueva">Nueva contraseña</label><input id="nueva" name="nueva" type="password" minlength="10" maxlength="72" autocomplete="new-password" required>
            <label for="confirmacion">Confirmar nueva contraseña</label><input id="confirmacion" name="confirmacion" type="password" minlength="10" maxlength="72" autocomplete="new-password" required>
            <p class="security-help">Mínimo 10 caracteres, al menos una letra y un número. No reutilices la contraseña anterior.</p>
            <button class="btn btn-primary" type="submit">Guardar nueva contraseña</button>
        </form>
    </section>
    <section class="panel security-panel">
        <div class="panel-heading"><div><h3>Información de mi cuenta</h3><p class="muted">Datos proporcionados por la institución.</p></div></div>
        <div class="account-detail"><span>Trabajador</span><strong><?= e($persona['nombres'].' '.$persona['apellidos']) ?></strong></div>
        <div class="account-detail"><span>DNI</span><strong><?= e($persona['dni']) ?></strong></div>
        <div class="account-detail"><span>Cargo</span><strong><?= e($persona['nombre_cargo']) ?></strong></div>
        <div class="account-detail"><span>Correo verificado</span><strong><?= !empty($persona['correo_verificado_en']) ? e($persona['correo']) : 'Sin correo verificado' ?></strong></div>
        <p class="security-help">Si olvidaste tu contraseña, utiliza «¿Olvidaste tu contraseña?» en el inicio de sesión. Si no tienes un correo verificado, administración puede generar una contraseña temporal.</p>
    </section>
    <section class="panel security-panel">
        <div class="panel-heading"><div><h3>Correo de recuperación</h3><p class="muted">Opcional. Añade un correo al que tengas acceso para recuperar tu cuenta si olvidas la contraseña.</p></div></div>
        <?php if (!correo_configurado()): ?>
            <p class="alert alert-error">El servicio de correo aún no está configurado. Administración debe configurar el archivo protegido <code>includes/correo_config.php</code>. No se enviarán mensajes hasta entonces.</p>
        <?php endif; ?>
        <form method="post" action="cuenta_correo_enviar.php" class="form-stack">
            <?= csrf_field() ?>
            <label for="correo">Correo electrónico personal</label>
            <input type="email" id="correo" name="correo" maxlength="190" placeholder="nombre@ejemplo.com" autocomplete="email" value="<?= e((string)($persona['correo'] ?? '')) ?>" required>
            <?php if ($sesionReciente): ?>
                <p class="account-hint">Como acabas de iniciar sesión, no tienes que volver a escribir tu contraseña para registrar el correo.</p>
            <?php else: ?>
                <label for="verificar_actual">Confirmar contraseña de este sistema</label>
                <input type="password" id="verificar_actual" name="contrasena" autocomplete="current-password" placeholder="La misma que usas para iniciar sesión">
                <p class="security-help">Si no la recuerdas, cierra sesión y vuelve a ingresar. Durante los siguientes 15 minutos no se te volverá a pedir.</p>
            <?php endif; ?>
            <button class="btn btn-primary" type="submit" <?= correo_configurado() ? '' : 'disabled' ?>>Enviar código de verificación</button>
        </form>
        <?php if ($pendiente): ?>
          <div class="security-verify">
            <p><strong>Verificación pendiente:</strong> <?= e($pendiente['correo_pendiente']) ?></p>
            <p class="security-help">Revisa la bandeja de entrada y Spam. El código tiene seis dígitos y vence en 15 minutos (máximo cinco intentos).</p>
            <form method="post" action="cuenta_correo_verificar.php" class="form-stack">
              <?= csrf_field() ?>
              <label for="codigo">Código recibido</label>
              <input id="codigo" name="codigo" inputmode="numeric" maxlength="6" pattern="[0-9]{6}" placeholder="000000" required>
              <button class="btn btn-primary">Verificar mi correo</button>
            </form>
          </div>
        <?php endif; ?>
    </section>
</div>
<?php app_footer(); ?>
