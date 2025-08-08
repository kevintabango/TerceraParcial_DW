-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 08-08-2025 a las 23:03:55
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
-- Base de datos: `bd_login`
--

DELIMITER $$
--
-- Procedimientos
--
CREATE DEFINER=`root`@`localhost` PROCEDURE `SP_INSERT_PACIENTE` (IN `p_nombre` VARCHAR(100), IN `p_apellido` VARCHAR(100), IN `p_fecha_nacimiento` DATE, IN `p_genero` ENUM('Masculino','Femenino','Otro'), IN `p_direccion` VARCHAR(255), IN `p_telefono` VARCHAR(20), IN `p_email` VARCHAR(100))   BEGIN
    INSERT INTO Paciente (
        nombre, apellido, fecha_nacimiento, genero, direccion, telefono, email
    ) VALUES (
        p_nombre, p_apellido, p_fecha_nacimiento, p_genero, p_direccion, p_telefono, p_email
    );
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `SP_SELECT_PACIENTE` ()   BEGIN
    SELECT * FROM Paciente ORDER BY id ASC;
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `paciente`
--

CREATE TABLE `paciente` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `apellido` varchar(100) NOT NULL,
  `fecha_nacimiento` date NOT NULL,
  `genero` enum('Masculino','Femenino','Otro') NOT NULL,
  `direccion` varchar(255) DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `paciente`
--

INSERT INTO `paciente` (`id`, `nombre`, `apellido`, `fecha_nacimiento`, `genero`, `direccion`, `telefono`, `email`, `fecha_registro`) VALUES
(4, 'Juan ', 'Pablo', '0000-00-00', 'Masculino', 'avenida la victoria', '0925784136', 'juanpablo@gmail.com', '2025-08-08 12:53:42'),
(5, 'linda', 'balarezo', '2007-02-08', 'Femenino', 'barrio los soles', '098745632', 'linda@gmail.com', '2025-08-08 13:38:08'),
(6, 'sebastian', 'enrique', '2010-08-08', 'Masculino', 'barrio 19 de enero', '0987456322', 'sebas@gamil.com', '2025-08-08 14:34:59'),
(7, 'Erick', 'Ipiales', '1998-05-08', 'Masculino', 'avenida carchi', '098745632', 'errick@gmail.com', '2025-08-08 17:40:36'),
(8, 'esteban', 'ruiz', '2000-10-08', 'Masculino', 'avenida otavalo y cifuentes', '098745632', 'esteban@gmail.com', '2025-08-08 20:18:45'),
(9, 'jhonatan', 'ruiz', '2022-08-07', 'Masculino', 'barrio bosquesitos', '098745212', 'company@gmail.com', '2025-08-08 21:01:51');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `username`, `password`) VALUES
(1, 'admin', '1234'),
(2, 'kevintabango', '12345');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `paciente`
--
ALTER TABLE `paciente`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `paciente`
--
ALTER TABLE `paciente`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
