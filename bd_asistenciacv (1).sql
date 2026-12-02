-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1:3307:3307
-- Tiempo de generación: 30-11-2026 a las 14:00:47
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `bd_asistenciacv`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asistencias`
--

CREATE TABLE `asistencias` (
  `id_asistencia` int(11) NOT NULL,
  `id_personal` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `hora_ingreso` datetime DEFAULT NULL,
  `hora_salida` datetime DEFAULT NULL,
  `entrada_programada` time NOT NULL,
  `salida_programada` time NOT NULL,
  `minutos_tardanza` int(11) NOT NULL DEFAULT 0,
  `minutos_salida_anticipada` int(11) NOT NULL DEFAULT 0,
  `observacion` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `asistencias`
--

INSERT INTO `asistencias` (`id_asistencia`, `id_personal`, `fecha`, `hora_ingreso`, `hora_salida`, `entrada_programada`, `salida_programada`, `minutos_tardanza`, `minutos_salida_anticipada`, `observacion`) VALUES
(1, 4, '2026-11-16', '2026-11-16 07:25:00', '2026-11-16 13:33:00', '07:30:00', '13:30:00', 0, 0, 'Datos ficticios - demostración académica'),
(2, 4, '2026-11-17', '2026-11-17 07:30:00', '2026-11-17 13:33:00', '07:30:00', '13:30:00', 0, 0, 'Datos ficticios - demostración académica'),
(3, 4, '2026-11-18', '2026-11-18 07:38:00', '2026-11-18 13:33:00', '07:30:00', '13:30:00', 8, 0, 'Datos ficticios - demostración académica'),
(4, 4, '2026-11-19', '2026-11-19 07:27:00', '2026-11-19 13:33:00', '07:30:00', '13:30:00', 0, 0, 'Datos ficticios - demostración académica'),
(5, 5, '2026-11-16', '2026-11-16 07:30:00', '2026-11-16 13:33:00', '07:30:00', '13:30:00', 0, 0, 'Datos ficticios - demostración académica'),
(6, 5, '2026-11-17', '2026-11-17 07:38:00', '2026-11-17 13:33:00', '07:30:00', '13:30:00', 8, 0, 'Datos ficticios - demostración académica'),
(7, 5, '2026-11-18', '2026-11-18 07:27:00', '2026-11-18 13:33:00', '07:30:00', '13:30:00', 0, 0, 'Datos ficticios - demostración académica'),
(8, 5, '2026-11-19', '2026-11-19 07:42:00', '2026-11-19 13:33:00', '07:30:00', '13:30:00', 12, 0, 'Datos ficticios - demostración académica'),
(9, 5, '2026-11-20', '2026-11-20 07:33:00', NULL, '07:30:00', '13:30:00', 3, 0, 'Datos ficticios - demostración académica'),
(10, 6, '2026-11-16', '2026-11-16 07:38:00', '2026-11-16 13:33:00', '07:30:00', '13:30:00', 8, 0, 'Datos ficticios - demostración académica'),
(11, 6, '2026-11-17', '2026-11-17 07:27:00', '2026-11-17 13:10:00', '07:30:00', '13:30:00', 0, 20, 'Datos ficticios - demostración académica'),
(12, 6, '2026-11-18', '2026-11-18 07:42:00', '2026-11-18 13:33:00', '07:30:00', '13:30:00', 12, 0, 'Datos ficticios - demostración académica'),
(13, 6, '2026-11-19', '2026-11-19 07:28:00', '2026-11-19 13:33:00', '07:30:00', '13:30:00', 0, 0, 'Datos ficticios - demostración académica'),
(14, 6, '2026-11-20', '2026-11-20 07:28:00', NULL, '07:30:00', '13:30:00', 0, 0, 'Datos ficticios - demostración académica'),
(15, 7, '2026-11-16', '2026-11-16 07:27:00', '2026-11-16 13:33:00', '07:30:00', '13:30:00', 0, 0, 'Datos ficticios - demostración académica'),
(16, 7, '2026-11-17', '2026-11-17 07:42:00', '2026-11-17 13:33:00', '07:30:00', '13:30:00', 12, 0, 'Datos ficticios - demostración académica'),
(17, 7, '2026-11-18', '2026-11-18 07:28:00', '2026-11-18 13:33:00', '07:30:00', '13:30:00', 0, 0, 'Datos ficticios - demostración académica'),
(18, 7, '2026-11-19', '2026-11-19 07:30:00', NULL, '07:30:00', '13:30:00', 0, 0, 'Datos ficticios - demostración académica'),
(19, 7, '2026-11-20', '2026-11-20 07:39:00', NULL, '07:30:00', '13:30:00', 9, 0, 'Datos ficticios - demostración académica'),
(20, 8, '2026-11-16', '2026-11-16 07:27:00', '2026-11-16 13:48:00', '07:15:00', '13:45:00', 12, 0, 'Datos ficticios - demostración académica'),
(21, 8, '2026-11-17', '2026-11-17 07:13:00', '2026-11-17 13:48:00', '07:15:00', '13:45:00', 0, 0, 'Datos ficticios - demostración académica'),
(22, 8, '2026-11-18', '2026-11-18 07:15:00', '2026-11-18 13:48:00', '07:15:00', '13:45:00', 0, 0, 'Datos ficticios - demostración académica'),
(23, 8, '2026-11-19', '2026-11-19 07:19:00', '2026-11-19 13:48:00', '07:15:00', '13:45:00', 4, 0, 'Datos ficticios - demostración académica'),
(24, 8, '2026-11-20', '2026-11-20 07:11:00', NULL, '07:15:00', '13:45:00', 0, 0, 'Datos ficticios - demostración académica'),
(25, 9, '2026-11-16', '2026-11-16 07:13:00', '2026-11-16 13:48:00', '07:15:00', '13:45:00', 0, 0, 'Datos ficticios - demostración académica'),
(26, 9, '2026-11-17', '2026-11-17 07:15:00', '2026-11-17 13:48:00', '07:15:00', '13:45:00', 0, 0, 'Datos ficticios - demostración académica'),
(27, 9, '2026-11-18', '2026-11-18 07:19:00', '2026-11-18 13:25:00', '07:15:00', '13:45:00', 4, 20, 'Datos ficticios - demostración académica'),
(28, 9, '2026-11-19', '2026-11-19 07:10:00', '2026-11-19 13:48:00', '07:15:00', '13:45:00', 0, 0, 'Datos ficticios - demostración académica'),
(29, 9, '2026-11-20', '2026-11-20 07:15:00', NULL, '07:15:00', '13:45:00', 0, 0, 'Datos ficticios - demostración académica'),
(30, 10, '2026-11-16', '2026-11-16 08:00:00', '2026-11-16 14:03:00', '08:00:00', '14:00:00', 0, 0, 'Datos ficticios - demostración académica'),
(31, 10, '2026-11-17', '2026-11-17 08:04:00', '2026-11-17 14:03:00', '08:00:00', '14:00:00', 4, 0, 'Datos ficticios - demostración académica'),
(32, 10, '2026-11-18', '2026-11-18 07:55:00', '2026-11-18 14:03:00', '08:00:00', '14:00:00', 0, 0, 'Datos ficticios - demostración académica'),
(33, 10, '2026-11-19', '2026-11-19 08:00:00', '2026-11-19 14:03:00', '08:00:00', '14:00:00', 0, 0, 'Datos ficticios - demostración académica'),
(34, 11, '2026-11-16', '2026-11-16 07:04:00', '2026-11-16 12:50:00', '07:00:00', '13:00:00', 4, 10, 'Datos ficticios - demostración académica'),
(35, 11, '2026-11-17', '2026-11-17 06:55:00', '2026-11-17 13:03:00', '07:00:00', '13:00:00', 0, 0, 'Datos ficticios - demostración académica'),
(36, 11, '2026-11-18', '2026-11-18 07:00:00', '2026-11-18 13:03:00', '07:00:00', '13:00:00', 0, 0, 'Datos ficticios - demostración académica'),
(37, 11, '2026-11-19', '2026-11-19 07:08:00', '2026-11-19 13:03:00', '07:00:00', '13:00:00', 8, 0, 'Datos ficticios - demostración académica'),
(64, 10, '2026-11-20', '2026-11-20 09:36:34', NULL, '08:00:00', '14:00:00', 97, 0, NULL),
(65, 4, '2026-11-23', '2026-11-23 07:30:58', '2026-11-23 12:25:10', '07:30:00', '13:30:00', 1, 65, NULL),
(66, 4, '2026-11-24', '2026-11-24 08:30:00', '2026-11-24 13:30:00', '07:30:00', '13:30:00', 60, 0, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cargos`
--

CREATE TABLE `cargos` (
  `id_cargo` int(11) NOT NULL,
  `nombre_cargo` varchar(100) NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `estado` tinyint(4) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `cargos`
--

INSERT INTO `cargos` (`id_cargo`, `nombre_cargo`, `descripcion`, `estado`) VALUES
(1, 'Dirección', 'Dirección y administración institucional', 1),
(2, 'Docente', 'Personal Docente', 1),
(3, 'Administrativo', 'Apoyo administrativo', 1),
(4, 'Auxiliar', 'Personal de apoyo', 1),
(5, 'Personal de servicio', 'Mantenimiento y servicios', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `horarios`
--

CREATE TABLE `horarios` (
  `id_horario` int(11) NOT NULL,
  `id_personal` int(11) NOT NULL,
  `dia_semana` tinyint(4) NOT NULL,
  `hora_entrada` time NOT NULL,
  `hora_salida` time NOT NULL,
  `estado` tinyint(4) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `horarios`
--

INSERT INTO `horarios` (`id_horario`, `id_personal`, `dia_semana`, `hora_entrada`, `hora_salida`, `estado`) VALUES
(1, 4, 1, '07:30:00', '13:30:00', 1),
(2, 4, 2, '07:30:00', '13:30:00', 1),
(3, 4, 3, '07:30:00', '13:30:00', 1),
(4, 4, 4, '07:30:00', '13:30:00', 1),
(5, 4, 5, '07:30:00', '13:30:00', 1),
(6, 5, 1, '07:30:00', '13:30:00', 1),
(7, 5, 2, '07:30:00', '13:30:00', 1),
(8, 5, 3, '07:30:00', '13:30:00', 1),
(9, 5, 4, '07:30:00', '13:30:00', 1),
(10, 5, 5, '07:30:00', '13:30:00', 1),
(11, 6, 1, '07:30:00', '13:30:00', 1),
(12, 6, 2, '07:30:00', '13:30:00', 1),
(13, 6, 3, '07:30:00', '13:30:00', 1),
(14, 6, 4, '07:30:00', '13:30:00', 1),
(15, 6, 5, '07:30:00', '13:30:00', 1),
(16, 7, 1, '07:30:00', '13:30:00', 1),
(17, 7, 2, '07:30:00', '13:30:00', 1),
(18, 7, 3, '07:30:00', '13:30:00', 1),
(19, 7, 4, '07:30:00', '13:30:00', 1),
(20, 7, 5, '07:30:00', '13:30:00', 1),
(21, 8, 1, '07:15:00', '13:45:00', 1),
(22, 8, 2, '07:15:00', '13:45:00', 1),
(23, 8, 3, '07:15:00', '13:45:00', 1),
(24, 8, 4, '07:15:00', '13:45:00', 1),
(25, 8, 5, '07:15:00', '13:45:00', 1),
(26, 9, 1, '07:15:00', '13:45:00', 1),
(27, 9, 2, '07:15:00', '13:45:00', 1),
(28, 9, 3, '07:15:00', '13:45:00', 1),
(29, 9, 4, '07:15:00', '13:45:00', 1),
(30, 9, 5, '07:15:00', '13:45:00', 1),
(31, 10, 1, '07:30:00', '13:30:00', 1),
(32, 10, 2, '07:30:00', '13:30:00', 1),
(33, 10, 3, '07:30:00', '13:30:00', 1),
(34, 10, 4, '07:30:00', '13:30:00', 1),
(35, 10, 5, '07:30:00', '13:30:00', 1),
(36, 11, 1, '06:00:00', '08:00:00', 1),
(37, 11, 2, '06:00:00', '08:00:00', 1),
(38, 11, 3, '06:00:00', '08:00:00', 1),
(39, 11, 4, '06:00:00', '08:00:00', 1),
(40, 11, 5, '06:00:00', '08:00:00', 1),
(64, 1, 1, '07:00:00', '14:30:00', 1),
(65, 1, 2, '07:00:00', '13:30:00', 1),
(66, 1, 3, '07:00:00', '13:30:00', 1),
(67, 1, 4, '07:00:00', '13:30:00', 1),
(68, 1, 5, '07:00:00', '13:30:00', 1),
(69, 1, 6, '08:00:00', '13:30:00', 0),
(70, 1, 7, '08:00:00', '13:30:00', 0),
(71, 3, 1, '08:00:00', '13:30:00', 1),
(72, 3, 2, '08:00:00', '13:30:00', 1),
(73, 3, 3, '08:00:00', '13:30:00', 1),
(74, 3, 4, '08:00:00', '13:30:00', 1),
(75, 3, 5, '08:00:00', '13:30:00', 1),
(76, 3, 6, '08:00:00', '13:30:00', 0),
(77, 3, 7, '08:00:00', '13:30:00', 0),
(78, 10, 6, '07:30:00', '13:30:00', 0),
(79, 10, 7, '08:00:00', '13:30:00', 0),
(80, 8, 6, '08:00:00', '13:30:00', 0),
(81, 8, 7, '08:00:00', '13:30:00', 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `personal`
--

CREATE TABLE `personal` (
  `id_personal` int(11) NOT NULL,
  `dni` varchar(8) NOT NULL,
  `nombres` varchar(100) NOT NULL,
  `apellidos` varchar(100) NOT NULL,
  `id_cargo` int(11) NOT NULL,
  `telefono` varchar(15) DEFAULT NULL,
  `estado` tinyint(4) NOT NULL DEFAULT 1,
  `correo` varchar(190) DEFAULT NULL,
  `correo_verificado_en` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `personal`
--

INSERT INTO `personal` (`id_personal`, `dni`, `nombres`, `apellidos`, `id_cargo`, `telefono`, `estado`, `correo`, `correo_verificado_en`) VALUES
(1, '60906961', 'Maria Veronica', 'Agurto Marchan', 1, '929679729', 1, 'veroinstituto28@gmail.com', '2026-11-24 12:55:34'),
(3, '42257000', 'Samuel', 'Alvarez Mendoza', 2, '900000001', 1, NULL, NULL),
(4, '99002601', 'Valeria', 'Ríos Salazar', 2, '900000006', 1, 'saraguerre17@gmail.com', '2026-11-24 12:54:15'),
(5, '99002602', 'Diego', 'Luna Vega', 2, '900000003', 1, NULL, NULL),
(6, '99002603', 'Camila', 'Vega Paredes', 2, '900000009', 1, NULL, NULL),
(7, '99002604', 'Mateo', 'Soto Campos', 2, '900000008', 1, NULL, NULL),
(8, '99002605', 'Lucía', 'Mora Ruiz', 4, '900000004', 1, NULL, NULL),
(9, '99002606', 'Andrés', 'Paz Flores', 4, '900000005', 1, NULL, NULL),
(10, '99002607', 'Elena', 'Cruz Prado', 3, '900000002', 1, 'agurtomirtha4@gmail.com', '2026-11-29 11:35:25'),
(11, '99002608', 'Gabriel', 'Roca León', 5, '900000007', 1, NULL, NULL),
(14, '60906962', 'Kiara', 'Cotillo Duran', 3, '900000088', 1, 'caceresveronica996@gmail.com', '2026-11-29 11:44:06');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `recuperaciones_clave`
--

CREATE TABLE `recuperaciones_clave` (
  `id` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `token_hash` char(64) NOT NULL,
  `vence_en` datetime NOT NULL,
  `usado` tinyint(4) NOT NULL DEFAULT 0,
  `creado_en` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `recuperaciones_clave`
--

INSERT INTO `recuperaciones_clave` (`id`, `id_usuario`, `token_hash`, `vence_en`, `usado`, `creado_en`) VALUES
(1, 3, '2731acfae2ea3b1b733ea7b8ffb30da5942cafea60418cf6284cb6e3ad2ad9bb', '2026-11-24 18:17:24', 1, '2026-11-24 12:57:24'),
(2, 3, '7e18df1bc44c8ec66219aae1aeef1f0004d8c8bb6beaefbc49c0bbfb8d9f92a4', '2026-11-24 18:19:01', 1, '2026-11-24 12:59:01'),
(3, 1, 'f4756c616cff96be249592e23363b505574a9378fbd9f4ff3eb655138575b94c', '2026-11-24 18:24:40', 1, '2026-11-24 13:04:40'),
(4, 9, '38c3fc583c5d288eec444c411f813e2e300fec29b89de4a5dd20b502d159d642', '2026-11-29 16:58:58', 1, '2026-11-29 11:38:58');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `registro_cambios`
--

CREATE TABLE `registro_cambios` (
  `id_cambio` int(11) NOT NULL,
  `id_asistencia` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `fecha_cambio` datetime NOT NULL,
  `campo_modificado` varchar(50) NOT NULL,
  `valor_anterior` varchar(255) DEFAULT NULL,
  `valor_nuevo` varchar(255) DEFAULT NULL,
  `motivo` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `registro_cambios`
--

INSERT INTO `registro_cambios` (`id_cambio`, `id_asistencia`, `id_usuario`, `fecha_cambio`, `campo_modificado`, `valor_anterior`, `valor_nuevo`, `motivo`) VALUES
(1, 65, 1, '2026-11-24 11:19:02', 'hora_ingreso', '2026-11-23 11:28:58', '2026-11-23 07:30:58', 'se olvidó de registrar asistencia al ingresar'),
(2, 65, 1, '2026-11-24 11:19:02', 'minutos_tardanza', '239', '1', 'se olvidó de registrar asistencia al ingresar'),
(3, 66, 1, '2026-11-29 11:31:05', 'hora_ingreso', '2026-11-24 11:43:26', '2026-11-24 08:30:00', 'Poq si'),
(4, 66, 1, '2026-11-29 11:31:05', 'hora_salida', NULL, '2026-11-24 13:30:00', 'Poq si'),
(5, 66, 1, '2026-11-29 11:31:05', 'minutos_tardanza', '254', '60', 'Poq si');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `solicitudes`
--

CREATE TABLE `solicitudes` (
  `id_solicitud` int(11) NOT NULL,
  `id_usuario_revisor` int(11) DEFAULT NULL,
  `id_personal` int(11) NOT NULL,
  `id_asistencia` int(11) DEFAULT NULL,
  `tipo` varchar(30) NOT NULL,
  `fecha_referencia` date NOT NULL,
  `motivo` text NOT NULL,
  `estado` varchar(20) NOT NULL DEFAULT 'Pendiente',
  `fecha_solicitud` datetime NOT NULL,
  `fecha_revision` datetime DEFAULT NULL,
  `observacion_revision` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `solicitudes`
--

INSERT INTO `solicitudes` (`id_solicitud`, `id_usuario_revisor`, `id_personal`, `id_asistencia`, `tipo`, `fecha_referencia`, `motivo`, `estado`, `fecha_solicitud`, `fecha_revision`, `observacion_revision`) VALUES
(1, NULL, 6, 11, 'Salida anticipada', '2026-11-17', '[DEMO] Cita médica programada; solicito justificar mi salida anticipada.', 'Pendiente', '2026-11-17 13:15:00', NULL, NULL),
(2, 1, 7, 18, 'Corrección', '2026-11-19', '[DEMO] Olvidé registrar la salida. Solicito revisión de la marcación.', 'Aprobada', '2026-11-19 14:00:00', '2026-11-29 10:07:21', ''),
(3, NULL, 9, 27, 'Salida anticipada', '2026-11-18', '[DEMO] Motivo familiar; solicito revisión de la salida anticipada.', 'Pendiente', '2026-11-18 13:30:00', NULL, NULL),
(4, 1, 4, 65, 'Salida anticipada', '2026-11-23', 'toy mal', 'Rechazada', '2026-11-23 12:25:10', '2026-11-23 12:28:42', 'no hay argumento');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(11) NOT NULL,
  `id_personal` int(11) NOT NULL,
  `contrasena` varchar(255) NOT NULL,
  `rol` varchar(20) NOT NULL,
  `estado` tinyint(4) NOT NULL DEFAULT 1,
  `debe_cambiar_clave` tinyint(4) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `id_personal`, `contrasena`, `rol`, `estado`, `debe_cambiar_clave`) VALUES
(1, 1, '$2y$10$vFg6F1ekE/TP8T06oR32T.ftUsMZjik9tYF2CXN.Btzp1bE3NZfr2', 'administrador', 1, 0),
(2, 3, '$2y$10$2OiBDGTwWW0P8TKPaCfxhOoTOZApkZEGqBFqcQ.TV4ofX4HhXmsbC', 'personal', 1, 0),
(3, 4, '$2y$10$toJH7qHwwlEzfhW9bBFXf.PSsgzs1BgQ9vjPFlmcqcO6r2HFK7.qK', 'personal', 1, 0),
(4, 5, '$2y$12$vSdLO5iZUnd3saOPk/hYRek6pTR2jOyCztAENpcM75X7/hY1li2Ra', 'personal', 1, 0),
(5, 6, '$2y$12$vSdLO5iZUnd3saOPk/hYRek6pTR2jOyCztAENpcM75X7/hY1li2Ra', 'personal', 1, 0),
(6, 7, '$2y$12$vSdLO5iZUnd3saOPk/hYRek6pTR2jOyCztAENpcM75X7/hY1li2Ra', 'personal', 1, 0),
(7, 8, '$2y$12$vSdLO5iZUnd3saOPk/hYRek6pTR2jOyCztAENpcM75X7/hY1li2Ra', 'personal', 1, 0),
(8, 9, '$2y$12$vSdLO5iZUnd3saOPk/hYRek6pTR2jOyCztAENpcM75X7/hY1li2Ra', 'personal', 1, 0),
(9, 10, '$2y$10$xYL3WUW82lMrVV6nRrgYCOX0qxt9zPeL8pZULf7xeMHNAGtg1tBQS', 'personal', 1, 0),
(10, 11, '$2y$12$vSdLO5iZUnd3saOPk/hYRek6pTR2jOyCztAENpcM75X7/hY1li2Ra', 'personal', 1, 0),
(11, 14, '$2y$10$yUSIQml2v/W1i1F8w542dukBh.W5/YNGKE94ksFgc1kYw4HP7gOJq', 'personal', 1, 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `verificaciones_correo`
--

CREATE TABLE `verificaciones_correo` (
  `id_usuario` int(11) NOT NULL,
  `correo_pendiente` varchar(190) NOT NULL,
  `codigo_hash` varchar(255) NOT NULL,
  `vence_en` datetime NOT NULL,
  `intentos` tinyint(4) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `asistencias`
--
ALTER TABLE `asistencias`
  ADD PRIMARY KEY (`id_asistencia`),
  ADD UNIQUE KEY `uq_asistencia_personal_fecha` (`id_personal`,`fecha`),
  ADD KEY `asistencias_FKIndex1` (`id_personal`);

--
-- Indices de la tabla `cargos`
--
ALTER TABLE `cargos`
  ADD PRIMARY KEY (`id_cargo`);

--
-- Indices de la tabla `horarios`
--
ALTER TABLE `horarios`
  ADD PRIMARY KEY (`id_horario`),
  ADD UNIQUE KEY `uq_horario_personal_dia` (`id_personal`,`dia_semana`),
  ADD KEY `horarios_FKIndex1` (`id_personal`);

--
-- Indices de la tabla `personal`
--
ALTER TABLE `personal`
  ADD PRIMARY KEY (`id_personal`),
  ADD UNIQUE KEY `uq_personal_dni` (`dni`),
  ADD UNIQUE KEY `uq_correo_personal` (`correo`),
  ADD KEY `personal_FKIndex1` (`id_cargo`);

--
-- Indices de la tabla `recuperaciones_clave`
--
ALTER TABLE `recuperaciones_clave`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_token_hash` (`token_hash`),
  ADD KEY `idx_recuperacion_usuario` (`id_usuario`,`vence_en`);

--
-- Indices de la tabla `registro_cambios`
--
ALTER TABLE `registro_cambios`
  ADD PRIMARY KEY (`id_cambio`),
  ADD KEY `registro_cambios_FKIndex1` (`id_asistencia`),
  ADD KEY `registro_cambios_FKIndex2` (`id_usuario`);

--
-- Indices de la tabla `solicitudes`
--
ALTER TABLE `solicitudes`
  ADD PRIMARY KEY (`id_solicitud`),
  ADD KEY `solicitudes_FKIndex1` (`id_personal`),
  ADD KEY `solicitudes_FKIndex2` (`id_asistencia`),
  ADD KEY `solicitudes_FKIndex3` (`id_usuario_revisor`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `uq_usuarios_personal` (`id_personal`),
  ADD KEY `usuarios_FKIndex1` (`id_personal`);

--
-- Indices de la tabla `verificaciones_correo`
--
ALTER TABLE `verificaciones_correo`
  ADD PRIMARY KEY (`id_usuario`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `asistencias`
--
ALTER TABLE `asistencias`
  MODIFY `id_asistencia` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=67;

--
-- AUTO_INCREMENT de la tabla `cargos`
--
ALTER TABLE `cargos`
  MODIFY `id_cargo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `horarios`
--
ALTER TABLE `horarios`
  MODIFY `id_horario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=82;

--
-- AUTO_INCREMENT de la tabla `personal`
--
ALTER TABLE `personal`
  MODIFY `id_personal` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT de la tabla `recuperaciones_clave`
--
ALTER TABLE `recuperaciones_clave`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `registro_cambios`
--
ALTER TABLE `registro_cambios`
  MODIFY `id_cambio` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `solicitudes`
--
ALTER TABLE `solicitudes`
  MODIFY `id_solicitud` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `asistencias`
--
ALTER TABLE `asistencias`
  ADD CONSTRAINT `asistencias_ibfk_1` FOREIGN KEY (`id_personal`) REFERENCES `personal` (`id_personal`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `horarios`
--
ALTER TABLE `horarios`
  ADD CONSTRAINT `horarios_ibfk_1` FOREIGN KEY (`id_personal`) REFERENCES `personal` (`id_personal`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `personal`
--
ALTER TABLE `personal`
  ADD CONSTRAINT `personal_ibfk_1` FOREIGN KEY (`id_cargo`) REFERENCES `cargos` (`id_cargo`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `recuperaciones_clave`
--
ALTER TABLE `recuperaciones_clave`
  ADD CONSTRAINT `recuperaciones_clave_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON DELETE CASCADE;

--
-- Filtros para la tabla `registro_cambios`
--
ALTER TABLE `registro_cambios`
  ADD CONSTRAINT `registro_cambios_ibfk_1` FOREIGN KEY (`id_asistencia`) REFERENCES `asistencias` (`id_asistencia`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `registro_cambios_ibfk_2` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `solicitudes`
--
ALTER TABLE `solicitudes`
  ADD CONSTRAINT `solicitudes_ibfk_1` FOREIGN KEY (`id_personal`) REFERENCES `personal` (`id_personal`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `solicitudes_ibfk_2` FOREIGN KEY (`id_asistencia`) REFERENCES `asistencias` (`id_asistencia`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `solicitudes_ibfk_3` FOREIGN KEY (`id_usuario_revisor`) REFERENCES `usuarios` (`id_usuario`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `usuarios_ibfk_1` FOREIGN KEY (`id_personal`) REFERENCES `personal` (`id_personal`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Filtros para la tabla `verificaciones_correo`
--
ALTER TABLE `verificaciones_correo`
  ADD CONSTRAINT `verificaciones_correo_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
