<?php
require_once __DIR__ . '/app.php';
header('Cache-Control: no-store, private');
$mensaje='';
$avisar = !correo_configurado() || !seguridad_instalada();
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verify_csrf();
    $dni=trim((string)($_POST['dni']??''));
    // Siempre responder lo mismo para no revelar si existe una cuenta o un correo.
    $mensaje='Si tu cuenta tiene un correo verificado, recibirás un enlace para recuperar el acceso. Revisa también la carpeta de correo no deseado.';
    if (!$avisar && preg_match('/^[0-9]{8}$/D',$dni)) {
        $ahora=time();
        $ultimo=(int)($_SESSION['solicitud_recuperacion']??0);
        if ($ahora-$ultimo>=60) {
            $_SESSION['solicitud_recuperacion']=$ahora;
            $stmt=$cn->prepare('SELECT u.id_usuario,p.correo FROM usuarios u JOIN personal p ON p.id_personal=u.id_personal WHERE p.dni=? AND p.correo_verificado_en IS NOT NULL AND p.correo IS NOT NULL AND u.estado=1 AND p.estado=1 LIMIT 1');
            $stmt->bind_param('s',$dni);$stmt->execute();$persona=$stmt->get_result()->fetch_assoc();$stmt->close();
            if ($persona) {
                $uid=(int)$persona['id_usuario'];
                $stmt=$cn->prepare('SELECT COUNT(*) n FROM recuperaciones_clave WHERE id_usuario=? AND creado_en > DATE_SUB(NOW(),INTERVAL 1 HOUR)');
                $stmt->bind_param('i',$uid);$stmt->execute();$n=(int)$stmt->get_result()->fetch_assoc()['n'];$stmt->close();
                if ($n < 3) {
                    $token=bin2hex(random_bytes(32));
                    $hash=hash('sha256',$token);
                    $vence=gmdate('Y-m-d H:i:s',time()+20*60);
                    $stmt=$cn->prepare('INSERT INTO recuperaciones_clave(id_usuario,token_hash,vence_en) VALUES (?,?,?)');
                    $stmt->bind_param('iss',$uid,$hash,$vence);$stmt->execute();$nuevoId=$cn->insert_id;$stmt->close();
                    $enlace=enlace_de_recuperacion($token);
                    $texto="Se solicitó restablecer la contraseña de tu cuenta de la I.E. César Vallejo.\n\nAbre este enlace desde el equipo donde se encuentra el sistema:\n$enlace\n\nEl enlace caduca en 20 minutos y solo se puede usar una vez.\nSi no realizaste esta solicitud, ignora este mensaje.";
                    if (enviar_correo($persona['correo'],'Recuperar acceso - César Vallejo',$texto)) {
                        $stmt=$cn->prepare('UPDATE recuperaciones_clave SET usado=1 WHERE id_usuario=? AND id<>? AND usado=0');
                        $stmt->bind_param('ii',$uid,$nuevoId);$stmt->execute();$stmt->close();
                    } else {
                        $stmt=$cn->prepare('DELETE FROM recuperaciones_clave WHERE id=?');
                        $stmt->bind_param('i',$nuevoId);$stmt->execute();$stmt->close();
                    }
                }
            }
        }
    }
}
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="referrer" content="no-referrer"><title>Recuperar acceso · César Vallejo</title><link rel="stylesheet" href="css/seguridad.css?v=1"></head>
<body class="recovery-body"><main class="recovery-card">
<img class="recovery-logo" src="img/escudo.png" alt="Escudo institucional">
<p class="security-eyebrow">I.E. N.° 86157 · HUIÑA</p><h1>Recuperar mi contraseña</h1>
<p>Ingresa tu DNI. Si ya verificaste un correo en tu cuenta, recibirás un enlace de recuperación que vence en 20 minutos.</p>
<?php if ($avisar): ?><div class="security-warning">La recuperación automática todavía no está activa. Si olvidaste tu contraseña, comunícate con administración. Para activar correos, configura el servicio SMTP y la actualización de base de datos.</div><?php endif; ?>
<?php if ($mensaje): ?><div class="security-success" role="status"><?= e($mensaje) ?></div><?php endif; ?>
<form class="security-form" method="post"><?= csrf_field() ?><label for="dni">Número de DNI</label><input id="dni" name="dni" inputmode="numeric" pattern="[0-9]{8}" maxlength="8" placeholder="8 dígitos" required><button type="submit" <?= $avisar?'disabled':'' ?>>Enviar enlace de recuperación</button></form>
<p class="security-foot">¿No registraste un correo o perdiste acceso a él? Solicita a la dirección del colegio un restablecimiento.</p><a class="security-back" href="login.php">Volver al inicio de sesión</a>
</main></body></html>
