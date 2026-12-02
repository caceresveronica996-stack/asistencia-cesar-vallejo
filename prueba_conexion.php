<?php
require 'conexion.php';

header('Content-Type: text/html; charset=UTF-8');
header('Cache-Control: no-store');

$resultado = mysqli_query($cn, 'SELECT DATABASE() AS base_datos');
$fila = mysqli_fetch_assoc($resultado);

if ($fila && $fila['base_datos'] === $bd) {
    echo 'Conexión exitosa a la base de datos ' . htmlspecialchars($fila['base_datos'], ENT_QUOTES, 'UTF-8');
} else {
    http_response_code(503);
    echo 'No se pudo verificar la base de datos seleccionada.';
}
