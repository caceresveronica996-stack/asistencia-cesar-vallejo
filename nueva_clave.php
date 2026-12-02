<?php
require_once __DIR__ . '/app.php';
header('Cache-Control: no-store, private');
header('Referrer-Policy: no-referrer');
$token=(string)($_POST['token']??$_GET['token']??'');
$error=''; $correcto=false;
if (!seguridad_instalada() || !preg_match('/^[a-f0-9]{64}$/D',$token)) {
    $error='El enlace no es válido o la recuperación no está disponible.';
} else {
    $hash=hash('sha256',$token);
    $stmt=$cn->prepare('SELECT id FROM recuperaciones_clave WHERE token_hash=? AND usado=0 AND vence_en>UTC_TIMESTAMP() LIMIT 1');
    $stmt->bind_param('s',$hash);$stmt->execute();$valida=$stmt->get_result()->fetch_assoc();$stmt->close();
    if (!$valida) $error='Este enlace ya se usó o ha caducado. Solicita uno nuevo.';
}
if ($_SERVER['REQUEST_METHOD']==='POST' && !$error) {
    verify_csrf();
    $clave=(string)($_POST['contrasena']??'');
    $confirmar=(string)($_POST['confirmar']??'');
    if (!clave_valida($clave) || $clave!==$confirmar) $error='La clave debe tener entre 10 y 72 caracteres, una letra y un número, y coincidir con la confirmación.';
    else {
        $cn->begin_transaction();
        try {
            $stmt=$cn->prepare('SELECT r.id,r.id_usuario,u.contrasena FROM recuperaciones_clave r JOIN usuarios u ON u.id_usuario=r.id_usuario JOIN personal p ON p.id_personal=u.id_personal WHERE r.token_hash=? AND r.usado=0 AND r.vence_en>UTC_TIMESTAMP() AND u.estado=1 AND p.estado=1 FOR UPDATE');
            $stmt->bind_param('s',$hash);$stmt->execute();$reg=$stmt->get_result()->fetch_assoc();$stmt->close();
            if (!$reg) throw new RuntimeException('El enlace ya no es válido.');
            if (password_verify($clave,$reg['contrasena'])) throw new RuntimeException('La nueva contraseña debe ser distinta de la anterior.');
            $nuevo=password_hash($clave,PASSWORD_DEFAULT);$uid=(int)$reg['id_usuario'];
            $stmt=$cn->prepare('UPDATE usuarios SET contrasena=?,debe_cambiar_clave=0 WHERE id_usuario=?');
            $stmt->bind_param('si',$nuevo,$uid);$stmt->execute();$stmt->close();
            $stmt=$cn->prepare('UPDATE recuperaciones_clave SET usado=1 WHERE id_usuario=?');
            $stmt->bind_param('i',$uid);$stmt->execute();$stmt->close();
            $cn->commit(); $correcto=true;
        } catch (Throwable $e) {
            $cn->rollback();
            $error=$e instanceof RuntimeException?$e->getMessage():'No se pudo actualizar la contraseña. Vuelve a solicitar un enlace.';
        }
    }
}
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="referrer" content="no-referrer"><title>Nueva contraseña · César Vallejo</title><link rel="stylesheet" href="css/seguridad.css?v=1"><link rel="stylesheet" href="css/contrasenas.css?v=1"><script defer src="js/contrasenas.js?v=1"></script></head>
<body class="recovery-body"><main class="recovery-card"><img class="recovery-logo" src="img/escudo.png" alt="Escudo institucional"><p class="security-eyebrow">I.E. N.° 86157 · HUIÑA</p><h1>Establecer nueva contraseña</h1>
<?php if ($correcto): ?><div class="security-success">Tu contraseña se actualizó. Ya puedes iniciar sesión con la nueva clave.</div>
<?php else: ?>
<?php if ($error): ?><div class="security-warning" role="alert"><?= e($error) ?></div><?php endif; ?>
<?php if (!$error || ($_SERVER['REQUEST_METHOD']==='POST' && !str_contains($error,'enlace'))): ?>
<form method="post" class="security-form"><?= csrf_field() ?><input type="hidden" name="token" value="<?= e($token) ?>"><label for="contrasena">Nueva contraseña</label><input type="password" name="contrasena" id="contrasena" minlength="10" maxlength="72" autocomplete="new-password" required><label for="confirmar">Confirmar contraseña</label><input type="password" name="confirmar" id="confirmar" minlength="10" maxlength="72" autocomplete="new-password" required><p class="security-foot">Mínimo 10 caracteres, con letras y números.</p><button type="submit">Guardar nueva contraseña</button></form>
<?php endif; ?>
<?php endif; ?>
<a href="login.php" class="security-back">Volver al inicio de sesión</a></main></body></html>
