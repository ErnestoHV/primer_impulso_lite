-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 03, 2026 at 10:51 AM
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
(1, 'Benemérita Universidad Autónoma de Puebla', 2026, '1777708675_9d96344c8b2a714f48d8.pdf', '1777527251_48026116e0d4de0153e1.png', 1, 1);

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
(2, 'Desarrollador Web Junior', 'Buscamos un Desarrollador Web Junior con ganas de crecer profesionalmente dentro de un equipo dinámico y colaborativo. Serás responsable de apoyar en el diseño, desarrollo y mantenimiento de aplicaciones web internas y orientadas al cliente, asegurando estándares de calidad en el código y buenas prácticas de desarrollo.\r\n\r\nResponsabilidades:\r\n- Desarrollar y mantener interfaces de usuario responsivas usando HTML5, CSS3 y JavaScript.\r\n- Colaborar con el equipo de backend para integrar APIs REST.\r\n- Participar en revisiones de código y sesiones de planificación de sprints.\r\n- Documentar el código desarrollado y los procesos técnicos.\r\n- Identificar y corregir bugs reportados por el área de QA o usuarios finales.\r\n- Proponer mejoras técnicas orientadas al rendimiento y la experiencia de usuario.', '12000', 'Puebla, Puebla (Zona Angelópolis)', '2026-04-30 09:00:00', 1, 'Activa', 'Tiempo completo', 'Híbrido', 'Egresado de Ingeniería en Sistemas, TI o carrera afín.\r\nConocimientos en HTML5, CSS3 y JavaScript.\r\nManejo de al menos un framework frontend: Vue.js, React o Angular.\r\nConocimiento de bases de datos relacionales (MySQL o PostgreSQL).\r\nUso de Git para control de versiones.\r\nCapacidad de trabajo en equipo y comunicación efectiva.', 'Sueldo base de $12,000 MXN mensuales con revisión a los 6 meses.\r\nEsquema híbrido: 3 días presencial, 2 días home office.\r\nPrestaciones de ley completas desde el primer día.\r\nCapacitaciones y cursos pagados por la empresa.\r\nAmbiente de trabajo joven con oportunidad real de crecimiento interno.'),
(3, 'Ingeniero de Automatización Junior', 'Buscamos un Ingeniero de Automatización Junior para integrarse a nuestro equipo de planta. Serás responsable de apoyar en el diseño, programación y mantenimiento de sistemas automatizados en líneas de producción, asegurando la continuidad operativa y la mejora de procesos.\r\n\r\nResponsabilidades:\r\n- Programar y configurar PLCs y HMIs en planta.\r\n- Apoyar en el diagnóstico y corrección de fallas en sistemas automatizados.\r\n- Elaborar y actualizar diagramas eléctricos y de instrumentación.\r\n- Participar en proyectos de mejora continua y optimización de procesos.\r\n- Coordinar con el área de mantenimiento para garantizar la disponibilidad de equipos.', '14000', 'Apizaco, Tlaxcala (Parque Industrial)', '2026-05-02 06:47:24', 1, 'Activa', 'Tiempo completo', 'Presencial', 'Egresado de Ingeniería en Automatización, Mecatrónica o carrera afín.\r\nConocimientos en programación de PLCs (Allen Bradley o Siemens).\r\nManejo básico de instrumentación industrial.\r\nLectura e interpretación de planos eléctricos y neumáticos.\r\nDisponibilidad para trabajar en turnos rotativos.\r\nInglés técnico básico (lectura de manuales).', 'Sueldo base de $14,000 MXN mensuales con revisión a los 6 meses.\r\nPrestaciones de ley completas desde el primer día (IMSS, vacaciones, aguinaldo).\r\nFondo de ahorro del 5%.\r\nCapacitación técnica interna y certificaciones pagadas por la empresa.\r\nTransporte desde Apizaco centro hasta planta.\r\nComedor subsidiado en instalaciones.'),
(4, 'Arquitecto de Proyectos Junior', 'Buscamos un Arquitecto Junior con vocación de servicio y sensibilidad hacia el patrimonio urbano para integrarse a nuestro despacho de diseño y construcción. Participarás en proyectos de arquitectura residencial, comercial y de rehabilitación de espacios, desde la conceptualización hasta la supervisión en obra.\r\n\r\nResponsabilidades:\r\n- Elaborar planos arquitectónicos, de instalaciones y de detalle usando AutoCAD y Revit.\r\n- Desarrollar renders y presentaciones de propuestas para clientes.\r\n- Apoyar en la supervisión de obra y verificación de avances.\r\n- Gestionar permisos de construcción ante autoridades municipales.\r\n- Elaborar presupuestos y números generadores de obra.\r\n- Coordinar con proveedores y contratistas durante la ejecución de proyectos.', '13500', 'Tlaxcala de Xicohténcatl, Tlaxcala (Centro)', '2026-05-02 07:23:24', 1, 'Activa', 'Tiempo completo', 'Presencial', 'Egresado de Arquitectura o Diseño Urbano y Arquitectónico.\r\nManejo de AutoCAD (indispensable).\r\nConocimientos básicos de Revit o SketchUp.\r\nCapacidad de elaborar presupuestos y cómputos métricos.\r\nDisponibilidad para visitas de obra en campo.\r\nManejo de paquetería Office (Word y Excel).\r\nCarnet de conducir vigente (deseable).', 'Sueldo base de $13,500 MXN mensuales con revisión semestral.\r\nPrestaciones de ley completas desde el primer día (IMSS, vacaciones, aguinaldo).\r\nVales de despensa mensuales por $800 MXN.\r\nCapacitación en software BIM pagada por el despacho.\r\nParticipación activa en proyectos reales desde el primer mes.\r\nAmbiente de trabajo creativo y colaborativo con equipo multidisciplinario.');

-- --------------------------------------------------------

--
-- Table structure for table `postulaciones`
--

CREATE TABLE `postulaciones` (
  `id_postulaciones` int(11) NOT NULL,
  `fecha_postulacion` date NOT NULL,
  `estado` enum('Enviado','En revision','Aceptado','Rechazado','Cancelado') NOT NULL,
  `carta_presentacion` text DEFAULT NULL,
  `retroalimentacion` text DEFAULT NULL,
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
  MODIFY `id_oferta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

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

-- ============================================================
-- MIGRACIÓN: ejecutar sobre la BD existente (primer_impulso_update2)
-- Agrega carta_presentacion y retroalimentacion a postulaciones
-- ============================================================
ALTER TABLE `postulaciones`
  ADD COLUMN `carta_presentacion` TEXT NULL AFTER `estado`,
  ADD COLUMN `retroalimentacion`  TEXT NULL AFTER `carta_presentacion`;
