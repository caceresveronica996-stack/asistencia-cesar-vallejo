<?php
declare(strict_types=1);
require_once __DIR__ . '/app.php';
$user = require_login('administrador');
$sql = '
    SELECT
        c.id_cargo,
        c.nombre_cargo,
        c.descripcion,
        c.estado,
        COUNT(p.id_personal) AS asignados
    FROM cargos AS c
    LEFT JOIN personal AS p
        ON p.id_cargo = c.id_cargo AND p.estado = 1
    GROUP BY
        c.id_cargo,
        c.nombre_cargo,
        c.descripcion,
        c.estado
    ORDER BY c.nombre_cargo
';

$cargos = $cn->query($sql)->fetch_all(MYSQLI_ASSOC);
$idEditar = (int)($_GET['editar'] ?? 0);
$editar = null;
foreach ($cargos as $cargo) {
    if ((int)$cargo['id_cargo'] === $idEditar) $editar = $cargo;
}
app_header('Gestión de cargos', $user, 'cargos');
?>
<div class="section-intro reveal">
    <div>
        <span class="kicker">GESTIÓN INSTITUCIONAL / CATÁLOGO</span>
        <h2>Cargos del personal</h2>
        <p>Organiza los puestos de la institución y asígnalos a tus trabajadores.</p>
    </div>
    <a class="btn btn-soft" href="personal.php">Ver trabajadores ↗</a>
</div>

<div class="content-grid content-grid-personal reveal">
    <section class="panel">
        <div class="panel-heading">
            <div>
                <span class="kicker">LISTADO ACTUAL</span>
                <h3>Cargos registrados</h3>
            </div>
            <span class="subtle-tag"><?= count($cargos) ?> cargos</span>
        </div>

        <div class="search-form instant-search">
            <span class="search-symbol" aria-hidden="true">⌕</span>
            <input
                type="search"
                data-filter-input="cargos-list"
                placeholder="Filtrar cargos de esta lista..."
                aria-label="Filtrar cargos"
            >
            <span class="search-shortcut">Búsqueda rápida</span>
        </div>

        <div class="table-scroll">
            <table id="cargos-list">
                <thead>
                    <tr>
                        <th>Cargo</th>
                        <th>Trabajadores activos</th>
                        <th>Estado</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cargos as $cargo): ?>
                        <tr data-filter-row>
                            <td>
                                <strong><?= e($cargo['nombre_cargo']) ?></strong>
                                <span class="cell-secondary"><?= e($cargo['descripcion'] ?: 'Sin descripción') ?></span>
                            </td>
                            <td><?= (int) $cargo['asignados'] ?></td>
                            <td>
                                <span class="pill <?= (int) $cargo['estado'] ? 'pill-green' : 'pill-gray' ?>">
                                    <?= (int) $cargo['estado'] ? 'Activo' : 'Inactivo' ?>
                                </span>
                            </td>
                            <td><div class="row-actions">
                                <a class="text-link" href="cargos.php?editar=<?= (int)$cargo['id_cargo'] ?>">Editar</a>
                                <form action="cargo_estado.php" method="post" data-confirm="¿Cambiar el estado de este cargo?">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id_cargo" value="<?= (int) $cargo['id_cargo'] ?>">
                                    <button class="text-link" type="submit">
                                        <?= (int) $cargo['estado'] ? 'Desactivar' : 'Activar' ?>
                                    </button>
                                </form>
                            </div></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$cargos): ?>
                        <tr><td colspan="4" class="empty-state">No hay cargos registrados todavía.</td></tr>
                    <?php endif; ?>
                    <tr data-no-match hidden><td colspan="4" class="empty-state">No se encontraron coincidencias.</td></tr>
                </tbody>
            </table>
        </div>
    </section>

    <aside class="panel form-panel">
        <div class="panel-heading">
            <div>
                <span class="kicker"><?= $editar ? 'MODIFICACIÓN' : 'NUEVO CARGO' ?></span>
                <h3><?= $editar ? 'Editar cargo' : 'Registrar cargo' ?></h3>
                <p class="muted">Completa los datos para agregar un cargo.</p>
            </div>
        </div>
        <form class="form-stack" action="cargo_guardar.php" method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="id_cargo" value="<?= (int)($editar['id_cargo'] ?? 0) ?>">
            <label for="nombre_cargo">Nombre del cargo</label>
            <input id="nombre_cargo" name="nombre_cargo" maxlength="100" required placeholder="Ej. Docente" value="<?= e($editar['nombre_cargo'] ?? '') ?>">
            <label for="descripcion">Descripción <span class="optional">(opcional)</span></label>
            <input id="descripcion" name="descripcion" maxlength="255" placeholder="Ej. Personal docente" value="<?= e($editar['descripcion'] ?? '') ?>">
            <button class="btn btn-primary btn-full" type="submit">Guardar cargo <span>↗</span></button>
            <?php if ($editar): ?><a class="btn btn-outline btn-full" href="cargos.php">Cancelar edición</a><?php endif; ?>
        </form>
        <div class="form-info">Los cargos se utilizarán al registrar trabajadores.</div>
    </aside>
</div>
<?php app_footer(); ?>
