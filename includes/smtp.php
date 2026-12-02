<?php
// Envío SMTP sencillo con STARTTLS; requiere OpenSSL y conexión a Internet.
function correo_configurado(): bool
{
    $ruta = __DIR__ . '/correo_config.php';
    if (!is_file($ruta)) return false;
    $cfg = require $ruta;
    return !empty($cfg['usuario']) && filter_var($cfg['usuario'],FILTER_VALIDATE_EMAIL)
        && !empty($cfg['clave']) && !empty($cfg['remitente'])
        && strtolower(trim((string)$cfg['usuario'])) === strtolower(trim((string)$cfg['remitente']))
        && !empty($cfg['url_sistema']) && !str_contains((string)$cfg['usuario'],'TU_CORREO');
}
function smtp_leer($socket, array $esperados): void
{
    $mensaje = '';
    do {
        $linea = fgets($socket, 512);
        if ($linea === false) throw new RuntimeException('Sin respuesta SMTP.');
        $mensaje .= $linea;
    } while (strlen($linea) >= 4 && $linea[3] === '-');
    $codigo = (int) substr($linea, 0, 3);
    if (!in_array($codigo, $esperados, true)) throw new RuntimeException('Respuesta SMTP inesperada (' . $codigo . ').');
}
function smtp_enviar_comando($socket, string $comando, array $esperados): void
{
    if (fwrite($socket, $comando . "\r\n") === false) throw new RuntimeException('No se pudo escribir en SMTP.');
    smtp_leer($socket, $esperados);
}
function correo_ultimo_error(): string
{
    // Mensajes para el diagnóstico administrador; nunca contienen credenciales.
    return (string)($GLOBALS['smtp_error_usuario'] ?? 'No se pudo enviar el mensaje. Inténtalo nuevamente.');
}
function enviar_correo(string $destinatario, string $asunto, string $cuerpo): bool
{
    $GLOBALS['smtp_error_usuario'] = '';

    if (!filter_var($destinatario, FILTER_VALIDATE_EMAIL) || !correo_configurado()) return false;
    $cfg = require __DIR__ . '/correo_config.php';
    if (!filter_var($cfg['remitente'], FILTER_VALIDATE_EMAIL)) return false;
    $servidor = (string) $cfg['servidor'];
    $puerto = (int) $cfg['puerto'];
    if (!in_array($puerto, [587, 465], true)) return false;
    $contexto = stream_context_create(['ssl' => [
        'verify_peer' => true,
        'verify_peer_name' => true,
        'allow_self_signed' => false,
        // Verificar el certificado contra smtp.gmail.com incluso al conectar por IP.
        'peer_name' => $servidor,
        'SNI_enabled' => true,
    ]]);
    $socket = null;
    try {
        // Priorizar IPv4: en algunas redes IPv6 no consigue abrir el puerto SMTP.
        $direcciones = @gethostbynamel($servidor) ?: [];
        $direcciones = array_values(array_unique(array_filter($direcciones, static fn($ip) => filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4))));
        if (!$direcciones) $direcciones = [$servidor];
        // Probar hasta dos IPv4 y finalmente el nombre DNS como respaldo.
        $destinos = array_slice($direcciones, 0, 2);
        if ($direcciones[0] !== $servidor) $destinos[] = $servidor;
        foreach ($destinos as $host) {
            $url = ($puerto === 465 ? 'ssl://' : 'tcp://') . $host . ':' . $puerto;
            $socket = @stream_socket_client($url, $error, $descripcion, 7, STREAM_CLIENT_CONNECT, $contexto);
            if ($socket) break;
        }
        if (!$socket) throw new RuntimeException('No se pudo conectar con el servidor SMTP (puerto o Internet).');
        stream_set_timeout($socket, 12);
        smtp_leer($socket, [220]);
        smtp_enviar_comando($socket, 'EHLO localhost', [250]);
        if ($puerto === 587) {
            smtp_enviar_comando($socket, 'STARTTLS', [220]);
            if (stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT) !== true) {
                throw new RuntimeException('No se pudo establecer conexión cifrada.');
            }
            smtp_enviar_comando($socket, 'EHLO localhost', [250]);
        }
        smtp_enviar_comando($socket, 'AUTH LOGIN', [334]);
        smtp_enviar_comando($socket, base64_encode((string) $cfg['usuario']), [334]);
        smtp_enviar_comando($socket, base64_encode((string) $cfg['clave']), [235]);
        smtp_enviar_comando($socket, 'MAIL FROM:<' . $cfg['remitente'] . '>', [250]);
        smtp_enviar_comando($socket, 'RCPT TO:<' . $destinatario . '>', [250, 251]);
        smtp_enviar_comando($socket, 'DATA', [354]);
        $asunto = str_replace(["\r", "\n"], ' ', $asunto);
        $nombre = str_replace(["\r", "\n"], ' ', (string) ($cfg['nombre'] ?? 'I.E. N.° 86157 César Vallejo de Huiña'));
        $cabeceras = [
            'From: =?UTF-8?B?' . base64_encode($nombre) . '?= <' . $cfg['remitente'] . '>',
            'To: <' . $destinatario . '>',
            'Subject: =?UTF-8?B?' . base64_encode($asunto) . '?=',
            'MIME-Version: 1.0',
            'Content-Type: text/plain; charset=UTF-8',
            'Content-Transfer-Encoding: 8bit',
            'Date: ' . date(DATE_RFC2822),
        ];
        $cuerpo = str_replace(["\r\n", "\r"], "\n", $cuerpo);
        $lineas = explode("\n", $cuerpo);
        $lineas = array_map(static fn($l) => str_starts_with($l, '.') ? '.' . $l : $l, $lineas);
        $mensaje = implode("\r\n", $cabeceras) . "\r\n\r\n" . implode("\r\n", $lineas) . "\r\n.\r\n";
        if (fwrite($socket, $mensaje) === false) throw new RuntimeException('No se pudo enviar el mensaje.');
        smtp_leer($socket, [250]);
        smtp_enviar_comando($socket, 'QUIT', [221]);
        fclose($socket);
        return true;
    } catch (Throwable $e) {
        error_log('Correo de recuperación: ' . $e->getMessage());
        if (is_resource($socket)) fclose($socket);
        $mensaje = $e->getMessage();
        if (str_contains($mensaje, '(535)')) {
            $GLOBALS['smtp_error_usuario'] = 'Gmail rechazó la autenticación. Verifica la contraseña de aplicación en la configuración SMTP.';
        } elseif (str_contains($mensaje, 'No se pudo conectar')) {
            $GLOBALS['smtp_error_usuario'] = 'No se pudo conectar con Gmail. Comprueba la red y el puerto 587 (IPv4).';
        } elseif (str_contains($mensaje, 'cifrada') || str_contains($mensaje, 'SMTP (') || str_contains($mensaje, 'Sin respuesta')) {
            $GLOBALS['smtp_error_usuario'] = 'La comunicación segura con Gmail no se completó. Revisa la conexión TLS.';
        } else {
            $GLOBALS['smtp_error_usuario'] = 'El servidor de correo rechazó o interrumpió el envío. Revisa el registro de Apache.';
        }
        return false;
    }
}
