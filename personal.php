<?php
declare(strict_types=1);
require_once __DIR__ . '/app.php';
$user = require_login('administrador');

$cargos = $cn->query('SELECT id_cargo, nombre_cargo FROM cargos WHERE estado = 1 ORDER BY nombre_cargo')->fetch_all(MYSQLI_ASSOC);
$buscar = trim((string) ($_GET['q'] ?? ''));
if (strlen($buscar) > 100) $buscar = substr($buscar, 0, 100);

$sql = 'SELECT p.id_personal, p.dni, p.nombres, p.apellidos,
               p.telefono, p.id_cargo, p.estado, c.nombre_cargo,
               u.rol AS rol_usuario, u.id_usuario
        FROM personal p
        INNER JOIN cargos c ON c.id_cargo = p.id_cargo
        LEFT JOIN usuarios u ON u.id_personal = p.id_personal';

$orden = ' ORDER BY p.apellidos, p.nombres ';
$stmt = null;

if ($buscar !== '') {
    $pattern = '%' . $buscar . '%';
    $sql .= ' WHERE p.dni LIKE ? OR p.nombres LIKE ? OR p.apellidos LIKE ?';
    $stmt = $cn->prepare($sql . $orden);
    $stmt->bind_param('sss', $pattern, $pattern, $pattern);
    $stmt->execute();
    $resultado = $stmt->get_result();
} else {
    $resultado = mysqli_query($cn, $sql . $orden);
}

$personal = [];
while ($fila = mysqli_fetch_assoc($resultado)) {
    $personal[] = $fila;
}
mysqli_free_result($resultado);
if ($stmt !== null) {
    $stmt->close();
}

$editing = null;
if (isset($_GET['editar']) && ctype_digit((string) $_GET['editar'])) {
    $editId = (int) $_GET['editar'];
    $stmt = $cn->prepare('SELECT p.id_personal, p.dni, p.nombres, p.apellidos, p.telefono, p.id_cargo, u.rol AS rol_usuario, u.id_usuario
                         FROM personal p LEFT JOIN usuarios u ON u.id_personal = p.id_personal WHERE p.id_personal = ? LIMIT 1');
    $stmt->bind_param('i', $editId);
    $stmt->execute();
    $editing = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}
app_header('Gestión de personal', $user, 'personal');
?>
<div class="section-intro reveal">
    <div>
        <span class="kicker">GESTIÓN INSTITUCIONAL / PERSONAL</span>
        <h2>Trabajadores de la institución</h2>
        <p>Consulta, registra y actualiza la información del personal.</p>
    </div>
    <a class="btn btn-soft" href="personal.php">+ Nuevo registro</a>
</div>

<div class="content-grid content-grid-personal reveal">
    <section class="panel">
        <div class="panel-heading">
            <div>
                <span class="kicker">DIRECTORIO</span>
                <h3>Listado de personal</h3>
            </div>
            <span class="subtle-tag"><?= count($personal) ?> <?= count($personal) === 1 ? 'resultado' : 'resultados' ?></span>
        </div>

        <form class="search-form" method="get" role="search">
            <span class="search-symbol">⌕</span>
            <input type="search" name="q" id="buscar-personal" placeholder="Buscar por DNI, nombres o apellidos..."
                   value="<?= e($buscar) ?>">
            <button type="submit" class="btn btn-soft">Buscar ↗</button>
        </form>

        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th>Trabajador</th>
                        <th>DNI</th>
                        <th>Cargo</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($personal as $item): ?>
                        <tr>
                            <td>
                                <strong><?= e($item['nombres'] . ' ' . $item['apellidos']) ?></strong>
                                <span class="cell-secondary"><?= e($item['telefono'] ?: 'Sin teléfono') ?></span>
                            </td>
                            <td><?= e($item['dni']) ?></td>
                            <td><?= e($item['nombre_cargo']) ?></td>
                            <td>
                                <span class="pill <?= (int) $item['estado'] === 1 ? 'pill-green' : 'pill-gray' ?>">
                                    <?= (int) $item['estado'] === 1 ? 'Activo' : 'Inactivo' ?>
                                </span>
                            </td>
                            <td>
                                <div class="row-actions">
                                    <a class="text-link" href="personal.php?editar=<?= (int) $item['id_personal'] ?>">Editar</a>
                                    <?php if ($item['rol_usuario'] !== 'administrador'): ?>
                                        <form action="personal_estado.php" method="post"
                                              data-confirm="¿Cambiar el estado de este trabajador?">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="id_personal" value="<?= (int) $item['id_personal'] ?>">
                                            <button class="text-link text-link-alt" type="submit">
                                                <?= (int) $item['estado'] === 1 ? 'Desactivar' : 'Activar' ?>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$personal): ?>
                        <tr><td colspan="5" class="empty-state">No se encontraron trabajadores con ese filtro.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <aside class="panel form-panel">
        <div class="panel-heading">
            <div>
                <span class="kicker"><?= $editing ? 'MODIFICACIÓN' : 'NUEVO REGISTRO' ?></span>
                <h3><?= $editing ? 'Editar trabajador' : 'Registrar trabajador' ?></h3>
                <p class="muted">El teléfono y la contraseña son opcionales.</p>
            </div>
        </div>

        <?php if (!$cargos): ?>
            <div class="alert alert-error">Primero registra un cargo activo.</div>
        <?php endif; ?>

        <form class="form-stack" action="personal_guardar.php" method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="id_personal" value="<?= (int) ($editing['id_personal'] ?? 0) ?>">

            <label for="dni">DNI</label>
            <input id="dni" name="dni" pattern="[0-9]{8}" maxlength="8" inputmode="numeric" required
                   placeholder="8 dígitos" value="<?= e((string) ($editing['dni'] ?? '')) ?>">

            <label for="nombres">Nombres</label>
            <input id="nombres" name="nombres" maxlength="100" required
                   placeholder="Nombres del trabajador" value="<?= e((string) ($editing['nombres'] ?? '')) ?>">

            <label for="apellidos">Apellidos</label>
            <input id="apellidos" name="apellidos" maxlength="100" required
                   placeholder="Apellidos del trabajador" value="<?= e((string) ($editing['apellidos'] ?? '')) ?>">

            <label for="cargo">Cargo</label>
            <select id="cargo" name="id_cargo" required>
                <option value="">Selecciona un cargo</option>
                <?php foreach ($cargos as $cargo): ?>
                    <option value="<?= (int) $cargo['id_cargo'] ?>"
                        <?= (int) ($editing['id_cargo'] ?? 0) === (int) $cargo['id_cargo'] ? 'selected' : '' ?>>
                        <?= e($cargo['nombre_cargo']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="telefono">Teléfono <span class="optional">(opcional)</span></label>
            <input id="telefono" name="telefono" maxlength="15" placeholder="Ej. 987654321"
                   value="<?= e((string) ($editing['telefono'] ?? '')) ?>">

            <?php if (!$editing || $editing['rol_usuario'] !== 'administrador'): ?>
                <label for="contrasena">Contraseña de acceso <span class="optional">(opcional)</span></label>
                <div class="input-shell form-password">
                    <input id="contrasena" name="contrasena" type="password" autocomplete="new-password"
                           minlength="10" maxlength="72" placeholder="Mínimo 10 caracteres">
                    <button class="password-toggle" type="button" data-password-toggle
                            aria-pressed="false" aria-label="Mostrar contraseña">Mostrar</button>
                </div>
                <span class="form-help">
                    <?= $editing
                        ? 'Si se deja vacío, no cambia la contraseña. Si no tiene cuenta, puedes crearla aquí.'
                        : 'Si asignas contraseña, el trabajador podrá acceder con su DNI.' ?>
                </span>
            <?php else: ?>
                <p class="form-help">Las contraseñas de administradores no se modifican desde aquí.</p>
            <?php endif; ?>

            <button class="btn btn-primary btn-full" type="submit" <?= !$cargos ? 'disabled' : '' ?>>
                <?= $editing ? 'Guardar cambios' : 'Registrar trabajador' ?> <span>↗</span>
            </button>
            <?php if ($editing): ?>
                <a class="btn btn-outline btn-full" href="personal.php">Cancelar edición</a>
            <?php endif; ?>
        </form>
    </aside>
</div>
<div class="info-note">
    <strong>Importante:</strong> Desactivar un trabajador conserva su historial de asistencia.
</div>
<?php app_footer(); ?>
