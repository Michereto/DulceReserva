-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1:3307
-- Tiempo de generación: 23-12-2026 a las 21:24:48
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
-- Base de datos: `dulcereserva`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_encargo`
--

CREATE TABLE `detalle_encargo` (
  `id_detalle` int(11) NOT NULL,
  `id_encargo` int(11) NOT NULL,
  `id_variedad` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `detalle_encargo`
--

INSERT INTO `detalle_encargo` (`id_detalle`, `id_encargo`, `id_variedad`, `cantidad`) VALUES
(1, 3, 1, 45),
(2, 4, 1, 50),
(3, 5, 1, 35),
(4, 6, 1, 60),
(5, 7, 1, 40),
(6, 8, 1, 100);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `encargos`
--

CREATE TABLE `encargos` (
  `id_encargo` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `nombre_cliente` varchar(150) NOT NULL,
  `telefono` varchar(20) NOT NULL,
  `fecha` date NOT NULL,
  `hora` time NOT NULL,
  `observaciones` text DEFAULT NULL,
  `estado` enum('pendiente','preparado','recogido','cancelado') NOT NULL DEFAULT 'pendiente',
  `fecha_creacion` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `encargos`
--

INSERT INTO `encargos` (`id_encargo`, `id_usuario`, `nombre_cliente`, `telefono`, `fecha`, `hora`, `observaciones`, `estado`, `fecha_creacion`) VALUES
(3, 2, 'Ana López', '600000001', '2027-02-01', '09:00:00', NULL, 'pendiente', '2026-12-23 21:14:16'),
(4, 2, 'Carlos Ruiz', '600000002', '2027-02-02', '10:00:00', NULL, 'pendiente', '2026-12-23 21:14:16'),
(5, 2, 'Laura García', '600000003', '2027-02-02', '17:00:00', NULL, 'pendiente', '2026-12-23 21:15:51'),
(6, 2, 'Pedro Martín', '600000004', '2027-02-03', '11:30:00', NULL, 'pendiente', '2026-12-23 21:15:51'),
(7, 2, 'María Sánchez', '600000005', '2027-02-03', '18:00:00', NULL, 'pendiente', '2026-12-23 21:17:01'),
(8, 2, 'David Pérez', '600000006', '2027-02-04', '12:00:00', NULL, 'cancelado', '2026-12-23 21:17:01');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id_producto` int(11) NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `imagen` varchar(255) DEFAULT NULL,
  `limite_diario` int(11) DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id_producto`, `nombre`, `descripcion`, `imagen`, `limite_diario`, `activo`) VALUES
(3, 'Milhojas individuales', 'Milhojas de tamaño individual.', NULL, 100, 1),
(5, 'Roscón de Reyes', 'Roscón de Reyes disponible en diferentes variedades.', NULL, 200, 1),
(7, 'Tarta de milhojas', 'Tarta de milhojas disponible para diferentes números de personas.', NULL, NULL, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `rol` enum('administrador','tienda','obrador') NOT NULL DEFAULT 'obrador',
  `activo` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `nombre`, `email`, `password`, `rol`, `activo`) VALUES
(1, 'Administrador', 'admin@dulcereserva.test', '$2y$10$sksjxbyqD5e/RgjwWLDDG.gGDxY3Ykn7cQ/qOrMl/Qw7gLxqmlZq2', 'administrador', 1),
(2, 'Trabajador tienda', 'tienda@dulcereserva.test', '$2y$10$YyZaMHxq6w789mT8kUbv2.T6NbvgDvM2bFdhCrlW9BflSIZ3eIoCO', 'tienda', 1),
(3, 'Trabajador obrador', 'obrador@dulcereserva.test', '$2y$10$HMEDqbef5KRYrmb07fFn1eVOFSRL2.LadcFbxu6OT/AvDJX8gyxwO', 'obrador', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `variedades`
--

CREATE TABLE `variedades` (
  `id_variedad` int(11) NOT NULL,
  `id_producto` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `variedades`
--

INSERT INTO `variedades` (`id_variedad`, `id_producto`, `nombre`, `activo`) VALUES
(1, 3, 'Sin variedad', 1),
(2, 5, 'Normal', 1),
(3, 5, 'Crema', 1),
(4, 5, 'Nata', 1),
(5, 5, 'Trufa', 1),
(6, 7, '8 personas', 1),
(7, 7, '10 personas', 1),
(8, 7, '12 personas', 1),
(9, 7, '15 personas', 1),
(10, 7, '20 personas', 1);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `detalle_encargo`
--
ALTER TABLE `detalle_encargo`
  ADD PRIMARY KEY (`id_detalle`),
  ADD KEY `id_encargo` (`id_encargo`),
  ADD KEY `id_variedad` (`id_variedad`);

--
-- Indices de la tabla `encargos`
--
ALTER TABLE `encargos`
  ADD PRIMARY KEY (`id_encargo`),
  ADD KEY `id_encargo` (`id_encargo`),
  ADD KEY `fecha` (`fecha`),
  ADD KEY `fk_encargos_usuarios` (`id_usuario`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id_producto`),
  ADD UNIQUE KEY `nombre` (`nombre`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indices de la tabla `variedades`
--
ALTER TABLE `variedades`
  ADD PRIMARY KEY (`id_variedad`),
  ADD KEY `id_producto` (`id_producto`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `detalle_encargo`
--
ALTER TABLE `detalle_encargo`
  MODIFY `id_detalle` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `encargos`
--
ALTER TABLE `encargos`
  MODIFY `id_encargo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id_producto` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `variedades`
--
ALTER TABLE `variedades`
  MODIFY `id_variedad` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `detalle_encargo`
--
ALTER TABLE `detalle_encargo`
  ADD CONSTRAINT `fk_detalle_encargos` FOREIGN KEY (`id_encargo`) REFERENCES `encargos` (`id_encargo`),
  ADD CONSTRAINT `fk_detalle_variedades` FOREIGN KEY (`id_variedad`) REFERENCES `variedades` (`id_variedad`);

--
-- Filtros para la tabla `encargos`
--
ALTER TABLE `encargos`
  ADD CONSTRAINT `fk_encargos_usuarios` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`);

--
-- Filtros para la tabla `variedades`
--
ALTER TABLE `variedades`
  ADD CONSTRAINT `fk_variedades_productos` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id_producto`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
