<?php
// Restablecimiento asistido: solo la directora puede crear una clave temporal.
require_once __DIR__ . '/app.php';
$admin = require_login('administrador');
verify_csrf();
$id = filter_var($_POST['id_usuario'] ?? '', FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]);
if (!$id || !seguridad_instalada()) {
    flash('No se pudo iniciar el restablecimiento. Verifica que la actualización esté instalada.', 'error');
    go('usuarios.php');
}
$stmt = $cn->prepare('SELECT u.id_usuario, p.dni, p.nombres, p.apellidos
    FROM usuarios u JOIN personal p ON p.id_personal=u.id_personal
    WHERE u.id_usuario=? AND u.rol=? AND u.estado=1 AND p.estado=1 LIMIT 1');
$rol='personal';
$stmt->bind_param('is',$id,$rol);
$stmt->execute();
$cuenta=$stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$cuenta) {
    flash('Cuenta no encontrada o sin permiso para restablecer.', 'error');
    go('usuarios.php');
}
// Generar una clave aleatoria de 18 caracteres: letras, dígitos y símbolos.
$alfabeto='ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789';
$temporal='Cv9!';
for ($i=0;$i<14;$i++) { $temporal .= $alfabeto[random_int(0,strlen($alfabeto)-1)]; }
$hash=password_hash($temporal, PASSWORD_DEFAULT);
$stmt=$cn->prepare('UPDATE usuarios SET contrasena=?,debe_cambiar_clave=1 WHERE id_usuario=? AND rol=?');
$stmt->bind_param('sis',$hash,$id,$rol);
$stmt->execute();
$stmt->close();
$_SESSION['clave_temporal_mostrar'] = [
    'clave'=>$temporal,
    'nombre'=>$cuenta['nombres'].' '.$cuenta['apellidos'],
    'dni'=>$cuenta['dni'],
];
flash('Acceso restablecido. El trabajador tendrá que cambiar su contraseña temporal.');
go('usuarios.php');
