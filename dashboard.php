<?php
declare(strict_types=1);
require_once __DIR__ . '/app.php';
$user = require_login();
$isAdmin = $user['rol'] === 'administrador';

if ($isAdmin) {
    $staff = (int) $cn->query('SELECT COUNT(*) AS total FROM personal WHERE estado = 1')->fetch_assoc()['total'];
    $today = date('Y-m-d');
    $stmt = $cn->prepare('SELECT COUNT(hora_ingreso) AS total, COALESCE(SUM(hora_ingreso IS NOT NULL AND minutos_tardanza > 0), 0) AS tardanzas FROM asistencias WHERE fecha = ?');
    $stmt->bind_param('s', $today);
    $stmt->execute();
    $stat = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    $pending = (int) $cn->query("SELECT COUNT(*) AS total FROM solicitudes WHERE estado = 'Pendiente'")->fetch_assoc()['total'];
    $sql = 'SELECT p.dni, p.nombres, p.apellidos, a.fecha, a.hora_ingreso, a.minutos_tardanza
            FROM asistencias a INNER JOIN personal p ON p.id_personal = a.id_personal
            ORDER BY a.fecha DESC, a.id_asistencia DESC LIMIT 6';
    $recent = $cn->query($sql)->fetch_all(MYSQLI_ASSOC);
} else {
    $idPersonal = (int) $user['id_personal'];
    $stmt = $cn->prepare('SELECT COUNT(*) AS total FROM asistencias WHERE id_personal = ?');
    $stmt->bind_param('i', $idPersonal);
    $stmt->execute();
    $myTotal = (int) $stmt->get_result()->fetch_assoc()['total'];
    $stmt->close();
    $stmt = $cn->prepare('SELECT dia_semana, hora_entrada, hora_salida FROM horarios WHERE id_personal = ? AND estado = 1 ORDER BY dia_semana');
    $stmt->bind_param('i', $idPersonal);
    $stmt->execute();
    $mySchedule = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    $stmt = $cn->prepare('SELECT fecha, hora_ingreso, hora_salida, minutos_tardanza FROM asistencias WHERE id_personal = ? ORDER BY fecha DESC LIMIT 5');
    $stmt->bind_param('i', $idPersonal);
    $stmt->execute();
    $myAttendance = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    $fechaHoy = date('Y-m-d');
    $stmt = $cn->prepare('SELECT hora_ingreso, hora_salida FROM asistencias WHERE id_personal = ? AND fecha = ?');
    $stmt->bind_param('is', $idPersonal, $fechaHoy);
    $stmt->execute();
    $hoy = mysqli_fetch_assoc($stmt->get_result());
    $stmt->close();
}

if ($isAdmin) {
    $daysBack = date('Y-m-d', strtotime('-6 days'));
    $weekly = [];
    $stmt = $cn->prepare(
        'SELECT fecha, COUNT(*) AS total
         FROM asistencias
         WHERE fecha BETWEEN ? AND ?
         GROUP BY fecha'
    );
    $stmt->bind_param('ss', $daysBack, $today);
    $stmt->execute();
    foreach ($stmt->get_result()->fetch_all(MYSQLI_ASSOC) as $row) {
        $weekly[$row['fecha']] = (int) $row['total'];
    }
    $stmt->close();
    $weekPeak = max(1, ...array_values($weekly ?: [1]));
}

app_header($isAdmin ? 'Panel administrativo' : 'Mi panel de asistencia', $user);
?>
<section class="welcome-bar reveal">
    <div class="welcome-copy">
        <span class="welcome-badge"><?= $isAdmin ? 'PANEL DE ADMINISTRACIÓN' : 'MI ESPACIO PERSONAL' ?></span>
        <h2>¡Hola, <?= e($user['nombres']) ?>! <span class="wave">✦</span></h2>
        <p><?= $isAdmin
            ? 'Así marcha la actividad de tu institución hoy.'
            : 'Consulta tu horario y tus registros de asistencia.' ?></p>
        <?php if ($isAdmin): ?>
            <div class="welcome-actions">
                <a href="personal.php" class="btn btn-welcome">+ Registrar personal <span>↗</span></a>
                <a href="cargos.php" class="welcome-link">Ver cargos →</a>
            </div>
        <?php endif; ?>
    </div>
    <div class="welcome-art" aria-hidden="true">
        <div class="welcome-art-ring"></div>
        <div class="welcome-art-logo"><img src="img/escudo.png" alt=""></div>
        <span class="art-spark art-spark-one">✦</span>
        <span class="art-spark art-spark-two">✧</span>
    </div>
</section>

<?php if ($isAdmin): ?>
    <section class="stats-grid reveal" aria-label="Indicadores del día">
        <article class="stat-card stat-personal">
            <span class="stat-label">Personal activo</span>
            <strong><?= $staff ?></strong>
            <small>Trabajadores registrados</small>
            <span class="stat-icon">♙</span>
            <span class="stat-line"></span>
        </article>
        <article class="stat-card stat-entradas">
            <span class="stat-label">Ingresos de hoy</span>
            <strong><?= (int) $stat['total'] ?></strong>
            <small>Registros de asistencia</small>
            <span class="stat-icon">✓</span>
            <span class="stat-line"></span>
        </article>
        <article class="stat-card stat-tardanzas">
            <span class="stat-label">Tardanzas de hoy</span>
            <strong><?= (int) $stat['tardanzas'] ?></strong>
            <small>Ingresos con retraso</small>
            <span class="stat-icon">◷</span>
            <span class="stat-line"></span>
        </article>
        <article class="stat-card stat-solicitudes">
            <span class="stat-label">Solicitudes pendientes</span>
            <strong><?= $pending ?></strong>
            <small>Por revisar</small>
            <span class="stat-icon">▤</span>
            <span class="stat-line"></span>
        </article>
    </section>

    <section class="dashboard-bottom reveal">
        <article class="panel chart-panel">
            <div class="panel-heading">
                <div>
                    <span class="kicker">VISTA SEMANAL</span>
                    <h3>Asistencias registradas</h3>
                    <p class="muted">Últimos 7 días · datos de MySQL</p>
                </div>
                <span class="subtle-tag">Esta semana</span>
            </div>
            <div class="weekly-chart" aria-label="Cantidad de asistencias por día">
                <?php for ($offset = 6; $offset >= 0; $offset--): ?>
                    <?php
                        $dateKey = date('Y-m-d', strtotime("-{$offset} days"));
                        $amount = $weekly[$dateKey] ?? 0;
                        $height = $amount > 0 ? max(9, round($amount * 100 / $weekPeak)) : 4;
                    ?>
                    <div class="chart-day" title="<?= e($dateKey) ?>: <?= $amount ?> asistencias">
                        <div class="chart-track">
                            <div class="chart-bar <?= $offset === 0 ? 'current' : '' ?>"
                                 style="--bar-height: <?= $height ?>%" data-count="<?= $amount ?>">
                                <span class="chart-count"><?= $amount ?></span>
                            </div>
                        </div>
                        <span class="chart-label"><?= e(['Dom', 'Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb'][(int) date('w', strtotime($dateKey))]) ?></span>
                    </div>
                <?php endfor; ?>
            </div>
            <p class="chart-note">Las barras se actualizarán a medida que se registren asistencias.</p>
        </article>

        <article class="panel quick-panel">
            <div class="panel-heading"><div><span class="kicker">ACCESOS RÁPIDOS</span><h3>¿Qué deseas hacer?</h3></div></div>
            <a class="quick-link" href="personal.php">
                <span class="quick-icon">♙</span>
                <span><strong>Gestionar personal</strong><small>Registrar y editar trabajadores</small></span>
                <b>↗</b>
            </a>
            <a class="quick-link" href="cargos.php">
                <span class="quick-icon gold">◇</span>
                <span><strong>Gestionar cargos</strong><small>Organizar los puestos del colegio</small></span>
                <b>↗</b>
            </a>
            <a class="quick-link" href="horarios.php"><span class="quick-icon">◷</span><span><strong>Asignar horarios</strong><small>Programación semanal individual</small></span><b>↗</b></a>
            <a class="quick-link" href="reportes.php"><span class="quick-icon gold">▤</span><span><strong>Consultar reportes</strong><small>Asistencias por trabajador y fechas</small></span><b>↗</b></a>
        </article>
    </section>

    <section class="panel activity-panel reveal">
        <div class="panel-heading">
            <div><span class="kicker">MOVIMIENTOS</span><h3>Últimos registros de asistencia</h3></div>
            <span class="subtle-tag">Información actualizada</span>
        </div>
        <div class="table-scroll">
            <table>
                <thead><tr><th>Trabajador</th><th>Fecha</th><th>Ingreso</th><th>Tardanza</th></tr></thead>
                <tbody>
                    <?php foreach ($recent as $item): ?>
                        <tr>
                            <td>
                                <strong><?= e($item['nombres'] . ' ' . $item['apellidos']) ?></strong>
                                <span class="cell-secondary">DNI <?= e($item['dni']) ?></span>
                            </td>
                            <td><?= e($item['fecha']) ?></td>
                            <td><?= $item['hora_ingreso'] ? e(substr($item['hora_ingreso'], 11, 5)) : '—' ?></td>
                            <td><span class="pill <?= (int) $item['minutos_tardanza'] > 0 ? 'pill-orange' : 'pill-green' ?>">
                                <?= (int) $item['minutos_tardanza'] > 0 ? (int) $item['minutos_tardanza'] . ' min' : 'Sin tardanza' ?>
                            </span></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (!$recent): ?>
                        <tr><td colspan="4" class="empty-state">Aún no hay asistencias registradas. Los movimientos aparecerán al registrar una jornada.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
<?php else: ?>
    <section class="stats-grid stats-grid-two reveal">
        <article class="stat-card">
            <span class="stat-label">Mis asistencias registradas</span>
            <strong><?= $myTotal ?></strong>
            <small>Historial personal</small>
        </article>
        <article class="stat-card">
            <span class="stat-label">Estado de marcación</span>
            <strong class="stat-soon"><?= !empty($hoy['hora_salida']) ? 'Jornada finalizada' : (!empty($hoy['hora_ingreso']) ? 'En jornada' : 'Sin ingreso') ?></strong>
            <a class="text-link" href="marcar.php">Registrar o consultar marcación →</a>
        </article>
    </section>
    <section class="content-grid reveal">
        <div class="panel">
            <div class="panel-heading"><h3>Mi horario semanal</h3><span class="subtle-tag">Solo lectura</span></div>
            <div class="table-scroll">
                <table>
                    <thead><tr><th>Día</th><th>Entrada</th><th>Salida</th></tr></thead>
                    <tbody>
                        <?php $days = [1 => 'Lunes', 2 => 'Martes', 3 => 'Miércoles', 4 => 'Jueves', 5 => 'Viernes', 6 => 'Sábado', 7 => 'Domingo']; ?>
                        <?php foreach ($mySchedule as $item): ?>
                            <tr>
                                <td><?= e($days[(int) $item['dia_semana']] ?? 'Sin asignar') ?></td>
                                <td><?= e(substr($item['hora_entrada'], 0, 5)) ?></td>
                                <td><?= e(substr($item['hora_salida'], 0, 5)) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (!$mySchedule): ?>
                            <tr><td colspan="3" class="empty-state">La administración todavía no ha asignado horarios.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="panel">
            <div class="panel-heading"><h3>Mis últimas asistencias</h3></div>
            <div class="table-scroll">
                <table>
                    <thead><tr><th>Fecha</th><th>Ingreso</th><th>Salida</th></tr></thead>
                    <tbody>
                        <?php foreach ($myAttendance as $item): ?>
                            <tr>
                                <td><?= e($item['fecha']) ?></td>
                                <td><?= $item['hora_ingreso'] ? e(substr($item['hora_ingreso'], 11, 5)) : '—' ?></td>
                                <td><?= $item['hora_salida'] ? e(substr($item['hora_salida'], 11, 5)) : '—' ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (!$myAttendance): ?>
                            <tr><td colspan="3" class="empty-state">Aún no hay asistencias registradas.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
<?php endif; ?>
<?php app_footer(); ?>
