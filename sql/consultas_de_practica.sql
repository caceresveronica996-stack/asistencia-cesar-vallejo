-- SISTEMA WEB DE ASISTENCIA - CONSULTAS PARA PRACTICAR LAS SESIONES 10 Y 11.
-- Selecciona primero la base de datos bd_asistenciacv en phpMyAdmin.
-- Estas consultas son de SOLO LECTURA: no modifican registros.

-- 1) Mostrar todos los trabajadores (SELECT y ORDER BY).
SELECT id_personal, dni, nombres, apellidos FROM personal ORDER BY apellidos ASC;

-- 2) Mostrar solo trabajadores activos (WHERE).
SELECT dni, nombres, apellidos FROM personal WHERE estado = 1 ORDER BY nombres ASC;

-- 3) Buscar por parte del apellido (LIKE).
SELECT dni, nombres, apellidos FROM personal WHERE apellidos LIKE '%ar%' ORDER BY apellidos;

-- 4) Mostrar trabajadores y cargos (INNER JOIN).
SELECT p.dni, p.nombres, p.apellidos, c.nombre_cargo AS cargo
FROM personal p INNER JOIN cargos c ON p.id_cargo = c.id_cargo ORDER BY p.apellidos;

-- 5) Consultar cinco primeros registros de personal (LIMIT).
SELECT id_personal, nombres, apellidos FROM personal ORDER BY id_personal ASC LIMIT 5;

-- 6) Asistencias con nombre de trabajador (JOIN, orden y fecha).
SELECT p.nombres, p.apellidos, a.fecha, a.hora_ingreso, a.minutos_tardanza
FROM asistencias a INNER JOIN personal p ON a.id_personal = p.id_personal
ORDER BY a.fecha DESC, p.apellidos;

-- 7) Contar trabajadores por cargo, incluyendo cargos vacíos (LEFT JOIN, GROUP BY).
SELECT c.nombre_cargo, COUNT(p.id_personal) AS cantidad
FROM cargos c LEFT JOIN personal p ON p.id_cargo = c.id_cargo AND p.estado = 1
GROUP BY c.id_cargo, c.nombre_cargo ORDER BY cantidad DESC;

-- 8) Total de asistencias por fecha (COUNT, GROUP BY).
SELECT fecha, COUNT(*) AS total_asistencias
FROM asistencias GROUP BY fecha ORDER BY fecha DESC;

-- 9) Personas con más de una tardanza registrada (HAVING).
SELECT p.nombres, p.apellidos, COUNT(a.id_asistencia) AS dias_tarde
FROM personal p INNER JOIN asistencias a ON a.id_personal = p.id_personal
WHERE a.minutos_tardanza > 0
GROUP BY p.id_personal, p.nombres, p.apellidos
HAVING COUNT(a.id_asistencia) > 1 ORDER BY dias_tarde DESC;

-- 10) Consultar horarios activos con nombres de trabajadores (JOIN, WHERE).
SELECT p.nombres, p.apellidos, h.dia_semana, h.hora_entrada, h.hora_salida
FROM horarios h INNER JOIN personal p ON h.id_personal = p.id_personal
WHERE h.estado = 1 ORDER BY p.apellidos, h.dia_semana;
