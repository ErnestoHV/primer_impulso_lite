-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 30, 2026 at 07:49 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `primer_impulso_update2`
--

-- --------------------------------------------------------

--
-- Table structure for table `carrera`
--

CREATE TABLE `carrera` (
  `id_carrera` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `carrera`
--

INSERT INTO `carrera` (`id_carrera`, `nombre`) VALUES
(1, 'Ingeniería en Sistemas y Tecnologías de la Información Industrial'),
(2, 'Ingeniería en Procesos y Gestión Industrial'),
(3, 'Ingeniería en Automatización y Autotrónica');

-- --------------------------------------------------------

--
-- Table structure for table `egresado`
--

CREATE TABLE `egresado` (
  `id_egresado` int(11) NOT NULL,
  `universidad` varchar(250) NOT NULL,
  `anio_egreso` int(11) NOT NULL,
  `cv` varchar(255) DEFAULT NULL,
  `foto_perfil` varchar(255) DEFAULT NULL,
  `usuario_id_usuario` int(11) NOT NULL,
  `carrera_id_carrera` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `egresado`
--

INSERT INTO `egresado` (`id_egresado`, `universidad`, `anio_egreso`, `cv`, `foto_perfil`, `usuario_id_usuario`, `carrera_id_carrera`) VALUES
(1, 'Benemérita Universidad Autónoma de Puebla', 2026, '1777528038_8190ed06f793e7af14a1.pdf', '1777527251_48026116e0d4de0153e1.png', 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `empresa`
--

CREATE TABLE `empresa` (
  `id_empresa` int(11) NOT NULL,
  `nombre_e` varchar(150) NOT NULL,
  `descripcion` text NOT NULL,
  `sitio_web` varchar(250) NOT NULL,
  `telefono` varchar(25) NOT NULL,
  `foto_perfil` varchar(255) DEFAULT NULL,
  `usuario_id_usuario2` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `empresa`
--

INSERT INTO `empresa` (`id_empresa`, `nombre_e`, `descripcion`, `sitio_web`, `telefono`, `foto_perfil`, `usuario_id_usuario2`) VALUES
(1, 'JC Industrial', 'Empresa manufacturera 100% mexicana', 'https://www.google.com/', '1122334455', NULL, 2);

-- --------------------------------------------------------

--
-- Table structure for table `oferta`
--

CREATE TABLE `oferta` (
  `id_oferta` int(11) NOT NULL,
  `titulo` varchar(150) NOT NULL,
  `descripcion` text NOT NULL,
  `salario` varchar(45) NOT NULL,
  `ubicacion` varchar(250) NOT NULL,
  `fecha_publicacion` datetime NOT NULL,
  `empresa_id_empresa` int(11) NOT NULL,
  `estado_oferta` varchar(45) NOT NULL,
  `jornada` varchar(45) NOT NULL,
  `modalidad` varchar(45) NOT NULL,
  `requisitos` text NOT NULL,
  `beneficios` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `oferta`
--

INSERT INTO `oferta` (`id_oferta`, `titulo`, `descripcion`, `salario`, `ubicacion`, `fecha_publicacion`, `empresa_id_empresa`, `estado_oferta`, `jornada`, `modalidad`, `requisitos`, `beneficios`) VALUES
(1, 'Desarrollador Web Senior', 'Texto interesante', '21000', 'Puebla', '2026-04-15 04:32:35', 1, 'Activa', 'Tiempo completo', 'Presencial', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `postulaciones`
--

CREATE TABLE `postulaciones` (
  `id_postulaciones` int(11) NOT NULL,
  `fecha_postulacion` date NOT NULL,
  `estado` enum('Enviado','En revision','Aceptado','Rechazado') NOT NULL,
  `egresado_id_egresado` int(11) NOT NULL,
  `oferta_id_oferta` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `usuario`
--

CREATE TABLE `usuario` (
  `id_usuario` int(11) NOT NULL,
  `nombre_u` varchar(45) NOT NULL,
  `apellido_pa` varchar(45) NOT NULL,
  `apellido_ma` varchar(45) NOT NULL,
  `telefono_u` varchar(25) NOT NULL,
  `correo` varchar(255) NOT NULL,
  `passwork` varchar(255) NOT NULL,
  `tipo_usuario` enum('Egresado','Empresa','Admin') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `usuario`
--

INSERT INTO `usuario` (`id_usuario`, `nombre_u`, `apellido_pa`, `apellido_ma`, `telefono_u`, `correo`, `passwork`, `tipo_usuario`) VALUES
(1, 'Ernesto', 'Hernández', 'Velázquez', '2761571819', 'e@gmail.com', 'e10adc3949ba59abbe56e057f20f883e', 'Egresado'),
(2, 'Juan', 'Pérez', 'López', '1234567890', 'j@gmail.com', 'c33367701511b4f6020ec61ded352059', 'Empresa');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `carrera`
--
ALTER TABLE `carrera`
  ADD PRIMARY KEY (`id_carrera`);

--
-- Indexes for table `egresado`
--
ALTER TABLE `egresado`
  ADD PRIMARY KEY (`id_egresado`),
  ADD KEY `carrera_id_carrera` (`carrera_id_carrera`),
  ADD KEY `usuario_id_usuario` (`usuario_id_usuario`);

--
-- Indexes for table `empresa`
--
ALTER TABLE `empresa`
  ADD PRIMARY KEY (`id_empresa`),
  ADD KEY `usuario_id_usuario2` (`usuario_id_usuario2`);

--
-- Indexes for table `oferta`
--
ALTER TABLE `oferta`
  ADD PRIMARY KEY (`id_oferta`),
  ADD KEY `empresa_id_empresa` (`empresa_id_empresa`);

--
-- Indexes for table `postulaciones`
--
ALTER TABLE `postulaciones`
  ADD PRIMARY KEY (`id_postulaciones`),
  ADD KEY `egresado_id_egresado` (`egresado_id_egresado`),
  ADD KEY `oferta_id_oferta` (`oferta_id_oferta`);

--
-- Indexes for table `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`id_usuario`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `carrera`
--
ALTER TABLE `carrera`
  MODIFY `id_carrera` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `egresado`
--
ALTER TABLE `egresado`
  MODIFY `id_egresado` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `empresa`
--
ALTER TABLE `empresa`
  MODIFY `id_empresa` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `oferta`
--
ALTER TABLE `oferta`
  MODIFY `id_oferta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `postulaciones`
--
ALTER TABLE `postulaciones`
  MODIFY `id_postulaciones` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `usuario`
--
ALTER TABLE `usuario`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `egresado`
--
ALTER TABLE `egresado`
  ADD CONSTRAINT `carrera_id_carrera` FOREIGN KEY (`carrera_id_carrera`) REFERENCES `carrera` (`id_carrera`),
  ADD CONSTRAINT `usuario_id_usuario` FOREIGN KEY (`usuario_id_usuario`) REFERENCES `usuario` (`id_usuario`);

--
-- Constraints for table `empresa`
--
ALTER TABLE `empresa`
  ADD CONSTRAINT `usuario_id_usuario2` FOREIGN KEY (`usuario_id_usuario2`) REFERENCES `usuario` (`id_usuario`);

--
-- Constraints for table `oferta`
--
ALTER TABLE `oferta`
  ADD CONSTRAINT `empresa_id_empresa` FOREIGN KEY (`empresa_id_empresa`) REFERENCES `empresa` (`id_empresa`);

--
-- Constraints for table `postulaciones`
--
ALTER TABLE `postulaciones`
  ADD CONSTRAINT `egresado_id_egresado` FOREIGN KEY (`egresado_id_egresado`) REFERENCES `egresado` (`id_egresado`),
  ADD CONSTRAINT `oferta_id_oferta` FOREIGN KEY (`oferta_id_oferta`) REFERENCES `oferta` (`id_oferta`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
