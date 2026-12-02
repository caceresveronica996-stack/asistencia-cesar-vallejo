<?php
require 'conexion.php';
$sql = file_get_contents('bd_asistenciacv (1).sql');
if ($cn->multi_query($sql)) {
    do {
        if ($res = $cn->store_result()) { $res->free(); }
    } while ($cn->more_results() && $cn->next_result());
    echo "<h1>BASE DE DATOS IMPORTADA CON EXITO</h1>";
} else {
    echo "Error: " . $cn->error;
}
