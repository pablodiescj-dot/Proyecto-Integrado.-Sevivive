-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 10-12-2025 a las 21:41:00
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
-- Base de datos: `sevivive`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `actividades`
--

CREATE TABLE `actividades` (
  `id` int(11) NOT NULL,
  `id_ofertante` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `type` varchar(50) NOT NULL,
  `description` varchar(500) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `date` date NOT NULL,
  `total_seats` int(3) NOT NULL,
  `seats_filled` int(3) NOT NULL DEFAULT 0,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp(),
  `price` int(3) NOT NULL DEFAULT 0,
  `visada` int(1) DEFAULT 0,
  `visada_por` int(11) DEFAULT NULL,
  `fecha_visado` timestamp NULL DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci COMMENT='Tabla de actividades';

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `administradores`
--

CREATE TABLE `administradores` (
  `id` int(8) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `surname` varchar(100) NOT NULL,
  `email` varchar(125) NOT NULL,
  `password_` varchar(300) NOT NULL,
  `role_` int(1) NOT NULL DEFAULT 1 COMMENT '1 = administrador',
  `token` varchar(64) NOT NULL,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp(),
  `activo` int(1) DEFAULT 1
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci COMMENT='Tabla de administradores';

--
-- Volcado de datos para la tabla `administradores`
--

INSERT INTO `administradores` (`id`, `first_name`, `surname`, `email`, `password_`, `role_`, `token`, `fecha_creacion`, `activo`) VALUES
(4, 'Super', 'Admin', 'admin@sevivive.com', '$2y$10$oxC45ztPKxRCP9oH9AvTL.wJukNmtQr2M2c0cNRKMswxjM920iAwm', 1, 'c2492a4ad8f7b092081e41a7c03001d', '2025-12-08 18:02:51', 1),
(6, 'Nuevo', 'Admin', 'nuevoadmin@sevivive.com', '$2y$10$ISYFKftWDHi9sbzlUIFQeO2BAxM21ONQ7IlTN5SZDquq/GBy1ZC32', 1, '', '2025-12-08 20:52:40', 1),
(7, 'Ejemplo', 'De admin', 'admin@admin.com', '$2y$10$7NNh9edTnCQr42lMPEZwlOvWiZJyve8KNPW0P/TZK4xi8ROOjGSmm', 1, '', '2025-12-09 21:16:37', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `demandantes`
--

CREATE TABLE `demandantes` (
  `id` int(8) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `surname` varchar(100) NOT NULL,
  `address_` varchar(300) NOT NULL,
  `email` varchar(125) NOT NULL,
  `password_` varchar(300) NOT NULL,
  `role_` int(1) NOT NULL,
  `token` varchar(64) NOT NULL,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp(),
  `activo` int(1) NOT NULL,
  `profile_image` varchar(255) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `demandantes`
--

INSERT INTO `demandantes` (`id`, `first_name`, `surname`, `address_`, `email`, `password_`, `role_`, `token`, `fecha_creacion`, `activo`, `profile_image`) VALUES
(10, 'Pablo', 'Díaz Hernández', 'Flor de Porcelana', 'pablodiescj@gmail.com', '$2y$10$jEjZ1yiOORKyfMtJdb/nbuQBmgc6HbUd5spTBS41FOObASpf4kSzi', 3, '843ce5cc07ca95fe8857c638ef55accb', '2025-12-07 20:47:37', 1, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gestores`
--

CREATE TABLE `gestores` (
  `id` int(8) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `surname` varchar(100) NOT NULL,
  `email` varchar(125) NOT NULL,
  `password_` varchar(300) NOT NULL,
  `role_` int(1) NOT NULL DEFAULT 2 COMMENT '2 = gestor',
  `token` varchar(64) NOT NULL,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp(),
  `activo` int(1) DEFAULT 1,
  `creado_por_admin` int(8) NOT NULL COMMENT 'ID del administrador que creó el gestor'
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci COMMENT='Tabla de gestores creada por administradores';

--
-- Volcado de datos para la tabla `gestores`
--

INSERT INTO `gestores` (`id`, `first_name`, `surname`, `email`, `password_`, `role_`, `token`, `fecha_creacion`, `activo`, `creado_por_admin`) VALUES
(1, 'Juan', 'Gestor', 'gestor@sevivive.com', '$2y$10$xM6eH5YxGGIZo7Q.VmFW4OdLlndAcjjBSFF1tKPZRnUTRWWr0UJQK', 2, '', '2025-12-08 18:57:15', 1, 1),
(2, 'Pablo', 'Hernández', 'pablodiescj@gmail.com', '$2y$10$b3nWJ1xaIlwGoCVHPN0IZOBsBurZEav1s4L3WOgjHD26svnFEIPkW', 2, '', '2025-12-08 19:40:01', 1, 4);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `inscripciones`
--

CREATE TABLE `inscripciones` (
  `id_inscripcion` int(11) NOT NULL,
  `id_actividad` int(11) DEFAULT NULL,
  `id_usuario` int(11) DEFAULT NULL,
  `fecha_inscripcion` timestamp NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `inscripciones`
--

INSERT INTO `inscripciones` (`id_inscripcion`, `id_actividad`, `id_usuario`, `fecha_inscripcion`) VALUES
(7, 13, 6, '2025-12-08 16:12:56'),
(14, 15, 6, '2025-12-08 22:10:01');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `mensajes`
--

CREATE TABLE `mensajes` (
  `id` int(11) NOT NULL,
  `remitente_id` int(11) NOT NULL,
  `remitente_tipo` enum('ofertante','demandante') NOT NULL,
  `destinatario_id` int(11) NOT NULL,
  `destinatario_tipo` enum('ofertante','demandante') NOT NULL,
  `asunto` varchar(255) NOT NULL,
  `mensaje` text NOT NULL,
  `fecha` datetime DEFAULT current_timestamp(),
  `leido` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `mensajes`
--

INSERT INTO `mensajes` (`id`, `remitente_id`, `remitente_tipo`, `destinatario_id`, `destinatario_tipo`, `asunto`, `mensaje`, `fecha`, `leido`) VALUES
(1, 6, 'ofertante', 10, 'ofertante', 'Sin asunto', 'sdsddds', '2025-12-10 20:30:50', 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ofertantes`
--

CREATE TABLE `ofertantes` (
  `id` int(8) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `surname` varchar(100) NOT NULL,
  `address_` varchar(300) NOT NULL,
  `email` varchar(125) NOT NULL,
  `password_` varchar(300) NOT NULL,
  `role_` int(1) NOT NULL,
  `token` varchar(64) NOT NULL,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp(),
  `activo` int(1) DEFAULT NULL,
  `profile_image` varchar(255) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci COMMENT='Tabla de ofertantes';

--
-- Volcado de datos para la tabla `ofertantes`
--

INSERT INTO `ofertantes` (`id`, `first_name`, `surname`, `address_`, `email`, `password_`, `role_`, `token`, `fecha_creacion`, `activo`, `profile_image`) VALUES
(6, 'Pablo', 'Díaz Hernández', 'Flor de Porcelana', 'pablodiescj@gmail.com', '$2y$10$tbZgJgjJp09A3px8CfrHtOEFfLccTQzohXHPnHANlGei0oWp.3ORm', 4, 'e8703b386fcb375254e959cf8dcc31987a9ac347ca7004cf995df3e13e5354f6', '2025-12-07 12:50:57', 1, '69374cc445671_IMG_1227.jpg');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `actividades`
--
ALTER TABLE `actividades`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `administradores`
--
ALTER TABLE `administradores`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indices de la tabla `demandantes`
--
ALTER TABLE `demandantes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indices de la tabla `gestores`
--
ALTER TABLE `gestores`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `creado_por_admin` (`creado_por_admin`);

--
-- Indices de la tabla `inscripciones`
--
ALTER TABLE `inscripciones`
  ADD PRIMARY KEY (`id_inscripcion`),
  ADD KEY `id_actividad` (`id_actividad`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- Indices de la tabla `mensajes`
--
ALTER TABLE `mensajes`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `ofertantes`
--
ALTER TABLE `ofertantes`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `actividades`
--
ALTER TABLE `actividades`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT de la tabla `administradores`
--
ALTER TABLE `administradores`
  MODIFY `id` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `demandantes`
--
ALTER TABLE `demandantes`
  MODIFY `id` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de la tabla `gestores`
--
ALTER TABLE `gestores`
  MODIFY `id` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `inscripciones`
--
ALTER TABLE `inscripciones`
  MODIFY `id_inscripcion` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT de la tabla `mensajes`
--
ALTER TABLE `mensajes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `ofertantes`
--
ALTER TABLE `ofertantes`
  MODIFY `id` int(8) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
