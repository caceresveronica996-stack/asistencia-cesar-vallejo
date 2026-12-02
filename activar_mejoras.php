<?php
require_once __DIR__ . '/app.php';
$user = require_login('administrador');
$aviso = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    try {
        $check = $cn->query("SHOW COLUMNS FROM personal LIKE 'correo'");
        if ($check->num_rows === 0) {
            $cn->query('ALTER TABLE personal ADD COLUMN correo VARCHAR(190) NULL DEFAULT NULL, ADD COLUMN correo_verificado_en DATETIME NULL DEFAULT NULL');
            $cn->query('ALTER TABLE personal ADD UNIQUE KEY uq_correo_personal (correo)');
        }
        $check = $cn->query("SHOW COLUMNS FROM usuarios LIKE 'debe_cambiar_clave'");
        if ($check->num_rows === 0) {
            $cn->query('ALTER TABLE usuarios ADD COLUMN debe_cambiar_clave TINYINT NOT NULL DEFAULT 0');
        }
        $cn->query('CREATE TABLE IF NOT EXISTS verificaciones_correo (
            id_usuario INT NOT NULL PRIMARY KEY,
            correo_pendiente VARCHAR(190) NOT NULL,
            codigo_hash VARCHAR(255) NOT NULL,
            vence_en DATETIME NOT NULL,
            intentos TINYINT NOT NULL DEFAULT 0,
            FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');
        $cn->query('CREATE TABLE IF NOT EXISTS recuperaciones_clave (
            id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
            id_usuario INT NOT NULL,
            token_hash CHAR(64) NOT NULL,
            vence_en DATETIME NOT NULL,
            usado TINYINT NOT NULL DEFAULT 0,
            creado_en DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY uq_token_hash (token_hash),
            INDEX idx_recuperacion_usuario (id_usuario, vence_en),
            FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');
        flash('La base de datos se ha actualizado. Las cuentas y asistencias existentes se conservaron.');
        go('mi_cuenta.php');
    } catch (Throwable $e) {
        error_log('Actualización de seguridad: ' . $e->getMessage());
        $aviso = 'No se pudo completar la actualización. Haz una copia de seguridad y revisa los permisos de MySQL.';
    }
}
app_header('Activar seguridad de cuentas', $user, 'cuenta');
?>
<section class="panel security-setup">
  <h2>Actualizar seguridad de las cuentas</h2>
  <p>Esta actualización añade correo opcional y verificado, recuperación de contraseña y cambio de contraseña personal. <strong>No elimina ni sustituye los registros existentes.</strong></p>
  <?php if ($aviso): ?><div class="alert alert-error"><?= e($aviso) ?></div><?php endif; ?>
  <?php if (seguridad_instalada()): ?>
    <p class="alert alert-ok">La actualización ya está instalada.</p><a class="btn btn-primary" href="mi_cuenta.php">Ir a Mi cuenta</a>
  <?php else: ?>
    <p>Antes de continuar, exporta una copia de <code>bd_asistenciacv</code> desde phpMyAdmin. La operación modifica solamente el esquema de algunas tablas y crea dos tablas nuevas.</p>
    <form method="post"><?= csrf_field() ?><button class="btn btn-primary" type="submit">Aplicar actualización a MySQL</button></form>
  <?php endif; ?>
</section>
<?php app_footer(); ?>
