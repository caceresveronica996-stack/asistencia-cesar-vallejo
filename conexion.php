<?php
$servidor = getenv('MYSQLHOST') ?: "localhost";
$usuario  = getenv('MYSQLUSER') ?: "root";
$clave    = getenv('MYSQLPASSWORD') !== false ? getenv('MYSQLPASSWORD') : "";
$bd       = getenv('MYSQLDATABASE') ?: "bd_asistenciacv";
$puerto   = (int)(getenv('MYSQLPORT') ?: 3307);

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $cn = new mysqli($servidor, $usuario, $clave, $bd, $puerto);
    $cn->set_charset("utf8mb4");
} catch (mysqli_sql_exception $e) {
    error_log($e->getMessage());
    http_response_code(503);
    exit("Error de conexión. Revisa MySQL y conexion.php.");
}