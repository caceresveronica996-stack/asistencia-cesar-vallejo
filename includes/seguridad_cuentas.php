<?php
require_once __DIR__ . '/smtp.php';
function seguridad_instalada(): bool
{
    global $cn;
    static $resultado = null;
    if ($resultado === null) {
        $resultado = true;
        foreach ([['personal','correo'],['personal','correo_verificado_en'],['usuarios','debe_cambiar_clave']] as $campo) {
            $res = $cn->query("SHOW COLUMNS FROM `{$campo[0]}` LIKE '{$campo[1]}'");
            if ($res->num_rows === 0) $resultado = false;
            $res->free();
        }
        foreach (['verificaciones_correo','recuperaciones_clave'] as $tabla) {
            $res = $cn->query("SHOW TABLES LIKE '$tabla'");
            if ($res->num_rows === 0) $resultado = false;
            $res->free();
        }
    }
    return $resultado;
}
function clave_valida(string $clave): bool
{
    return strlen($clave) >= 10 && strlen($clave) <= 72 && preg_match('/[A-Za-z]/', $clave) && preg_match('/[0-9]/', $clave) && !str_contains($clave, "\0");
}
function enlace_de_recuperacion(string $token): string
{
    if (!is_file(__DIR__ . '/correo_config.php')) { return ''; }
    $cfg = require __DIR__ . '/correo_config.php';
    return rtrim((string) $cfg['url_sistema'], '/') . '/nueva_clave.php?token=' . rawurlencode($token);
}
