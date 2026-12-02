<?php
require_once __DIR__ . '/app.php';
$admin = require_login('administrador');
$mensaje = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    if (!correo_configurado()) {
        $mensaje = 'El correo no está configurado correctamente. Revisa que usuario y remitente sean el mismo Gmail, y que clave sea una contraseña de aplicación de Google.';
    } else {
        $cfg = require __DIR__ . '/includes/correo_config.php';
        $ok = enviar_correo((string)$cfg['usuario'], 'Prueba de correo · César Vallejo',
             "Esta es una prueba de envío desde el sistema César Vallejo.
No necesitas responder este mensaje.");
        $mensaje = $ok ? 'Prueba enviada correctamente al Gmail configurado. Revisa Recibidos y Spam.'
                       : correo_ultimo_error();
    }
}
app_header('Diagnóstico del correo', $admin, 'usuarios');
?>
<section class="panel security-setup">
    <h2>Comprobar envío de correo</h2>
    <p>Esta prueba envía un mensaje al mismo Gmail configurado para el sistema. No modifica contraseñas, usuarios ni asistencias.</p>
    <?php if ($mensaje): ?><div class="alert <?= str_starts_with($mensaje, 'Prueba enviada')?'alert-ok':'alert-error' ?>"><?= e($mensaje) ?></div><?php endif; ?>
    <p><strong>Configuración:</strong> <?= correo_configurado()?'Gmail configurado':'Incompleta' ?></p>
    <form method="post"><?= csrf_field() ?><button class="btn btn-primary" type="submit">Enviar correo de prueba</button></form>
    <p class="security-help">No compartas el contenido de tu archivo <code>correo_config.php</code> ni contraseñas en capturas. Si la prueba falla, el administrador puede revisar el registro de Apache.</p>
    <p><a class="text-link" href="usuarios.php">Volver a Usuarios y permisos</a></p>
</section>
<?php app_footer(); ?>
