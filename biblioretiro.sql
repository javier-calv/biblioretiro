-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 06-08-2025 a las 22:53:31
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
-- Base de datos: `biblioretiro`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `libros`
--

CREATE TABLE `libros` (
  `id` int(11) NOT NULL,
  `titulo` varchar(100) NOT NULL,
  `autor` varchar(255) NOT NULL,
  `genero` varchar(100) NOT NULL,
  `disponibilidad` tinyint(1) NOT NULL,
  `isbn` int(255) NOT NULL,
  `cantidad_disponible` int(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `libros`
--

INSERT INTO `libros` (`id`, `titulo`, `autor`, `genero`, `disponibilidad`, `isbn`, `cantidad_disponible`) VALUES
(24, 'Cien años de soledad', 'Gabriel García Márquez', 'Realismo mágico', 1, 978, 100000),
(25, '1984', 'George Orwell', 'Distopía', 1, 978, 997),
(26, 'El nombre del viento', 'Patrick Rothfuss', 'Fantasía', 1, 978, 100),
(27, 'Orgullo y prejuicio', 'Jane Austen', 'Romance clásico', 1, 978, 999);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `prestamos`
--

CREATE TABLE `prestamos` (
  `id` int(255) NOT NULL,
  `id_usuario` int(255) NOT NULL,
  `id_libro` int(100) NOT NULL,
  `correo_usuario` varchar(50) NOT NULL,
  `fecha_devolucion` date NOT NULL,
  `fecha_prestamo` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `prestamos`
--

INSERT INTO `prestamos` (`id`, `id_usuario`, `id_libro`, `correo_usuario`, `fecha_devolucion`, `fecha_prestamo`) VALUES
(10, 27, 26, 'calvos@gmail.com', '2025-07-30', '2025-08-05'),
(11, 27, 26, 'calvos@gmail.com', '2025-08-09', '2025-08-05'),
(12, 28, 25, 'javier1@gmail.com', '2025-08-14', '2025-08-05'),
(17, 29, 25, 'calvo3@gmail.com', '2025-08-13', '2025-08-05'),
(19, 41, 25, 'javier5@gmail.com', '2025-08-13', '2025-08-05');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `contraseña` varchar(255) NOT NULL,
  `fecha_registro` timestamp(6) NOT NULL DEFAULT current_timestamp(6),
  `rol` enum('estudiante','profesor','administrador') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `email`, `contraseña`, `fecha_registro`, `rol`) VALUES
(27, 'javier', 'calvos@gmail.com', '$2y$10$Ui47NFPydFjF.0C6bIXbQ.l/Hreijtnlvm4aEHEU17xsjgen1siEq', '2025-08-04 20:30:41.167009', 'profesor'),
(28, 'javier1', 'javier1@gmail.com', '$2y$10$QtaCUyRpyTS5sD2h3oXRduwiIwn0bgX3CbH17Ib/Mqn22nYSKzf12', '2025-08-05 20:16:05.572895', 'estudiante'),
(29, 'javierprofe', 'calvo3@gmail.com', '$2y$10$7VFSSZfldQIO5MdBKm3fSO/ThQwRjLaa0Y1iOCpUvwTheGb1P4wQm', '2025-08-05 20:44:14.803061', 'profesor'),
(41, 'javieradmin2', 'javier5@gmail.com', '$2y$10$o/CrFmOlbVUP8XWQaXrTdee5UV6s4OYZj3Rt1XSCEI2mleuDHMpUS', '2025-08-05 22:11:59.918440', 'administrador');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `libros`
--
ALTER TABLE `libros`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `prestamos`
--
ALTER TABLE `prestamos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `nombre_usuario` (`id_usuario`),
  ADD KEY `id_usuario` (`id_usuario`),
  ADD KEY `id_libro` (`id_libro`),
  ADD KEY `correo_usuario` (`correo_usuario`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_email` (`email`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `libros`
--
ALTER TABLE `libros`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT de la tabla `prestamos`
--
ALTER TABLE `prestamos`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `prestamos`
--
ALTER TABLE `prestamos`
  ADD CONSTRAINT `prestamos_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `prestamos_ibfk_2` FOREIGN KEY (`id_libro`) REFERENCES `libros` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `prestamos_ibfk_3` FOREIGN KEY (`correo_usuario`) REFERENCES `usuarios` (`email`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
