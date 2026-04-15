-- ============================================================
-- Base de datos: primer_impulso
-- Estructura: primer_impulso_update_ivette.sql
-- Datos:       primer_impulso_data_desktop.sql
-- Generado:    2026-04-14
-- ============================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

-- ============================================================
-- ESTRUCTURA DE TABLAS (nueva BDD - update_ivette)
-- ============================================================

-- --------------------------------------------------------
-- Tabla: beneficios  (NUEVA)
-- --------------------------------------------------------
CREATE TABLE `beneficios` (
  `id_beneficios` int(11) NOT NULL,
  `descripcion_b` varchar(500) NOT NULL,
  `oferta_id_oferta1` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Tabla: carrera
-- --------------------------------------------------------
CREATE TABLE `carrera` (
  `id_carrera` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Tabla: egresado
-- --------------------------------------------------------
CREATE TABLE `egresado` (
  `id_egresado` int(11) NOT NULL,
  `universidad` varchar(250) NOT NULL,
  `anio_egreso` int(11) NOT NULL,
  `cv` varchar(255) DEFAULT NULL,
  `foto_perfil` varchar(255) DEFAULT NULL,
  `usuario_id_usuario` int(11) NOT NULL,
  `carrera_id_carrera` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Tabla: empresa
-- --------------------------------------------------------
CREATE TABLE `empresa` (
  `id_empresa` int(11) NOT NULL,
  `nombre_e` varchar(150) NOT NULL,
  `descripcion` text NOT NULL,
  `sitio_web` varchar(250) NOT NULL,
  `telefono` varchar(25) NOT NULL,
  `foto_perfil` varchar(255) DEFAULT NULL,
  `usuario_id_usuario2` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Tabla: oferta  (MODIFICADA: + estado_oferta, jornada, modalidad;
--                              fecha_publicacion DATE -> DATETIME)
-- --------------------------------------------------------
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
  `modalidad` varchar(45) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Tabla: postulaciones
-- --------------------------------------------------------
CREATE TABLE `postulaciones` (
  `id_postulaciones` int(11) NOT NULL,
  `fecha_postulacion` date NOT NULL,
  `estado` enum('Enviado','En revision','Aceptado','Rechazado') NOT NULL,
  `egresado_id_egresado` int(11) NOT NULL,
  `oferta_id_oferta` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Tabla: requisitos  (NUEVA)
-- --------------------------------------------------------
CREATE TABLE `requisitos` (
  `id_requisitos` int(11) NOT NULL,
  `descripcion_r` varchar(500) NOT NULL,
  `oferta_id_oferta2` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- Tabla: usuario
-- --------------------------------------------------------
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

-- ============================================================
-- DATOS (de primer_impulso_data_desktop.sql)
-- ============================================================

-- Tabla: carrera
INSERT INTO `carrera` (`id_carrera`, `nombre`) VALUES
(1, 'Ingeniería en Sistemas y Tecnologías de la Información Industrial'),
(2, 'Ingeniería en Procesos y Gestión Industrial'),
(3, 'Ingeniería en Automatización y Autotrónica');

-- Tabla: usuario
INSERT INTO `usuario` (`id_usuario`, `nombre_u`, `apellido_pa`, `apellido_ma`, `telefono_u`, `correo`, `passwork`, `tipo_usuario`) VALUES
(1, 'Ernesto', 'Hernández', 'Velázquez', '2761571819', 'e@gmail.com', 'e10adc3949ba59abbe56e057f20f883e', 'Egresado'),
(2, 'Juan',    'Pérez',     'López',     '1234567890', 'j@gmail.com', 'c33367701511b4f6020ec61ded352059', 'Empresa');

-- Tabla: egresado
INSERT INTO `egresado` (`id_egresado`, `universidad`, `anio_egreso`, `cv`, `foto_perfil`, `usuario_id_usuario`, `carrera_id_carrera`) VALUES
(1, 'Benemérita Universidad Autónoma de Puebla', 2026, '1775111295_804ec36210e34f428205.docx', '1775109370_817fb5ab9aa11396b371.jpg', 1, 1);

-- Tabla: empresa
INSERT INTO `empresa` (`id_empresa`, `nombre_e`, `descripcion`, `sitio_web`, `telefono`, `foto_perfil`, `usuario_id_usuario2`) VALUES
(1, 'JC Industrial', 'Empresa manufacturera 100% mexicana', 'https://www.google.com/', '1122334455', NULL, 2);

-- Tablas sin datos iniciales: oferta, postulaciones, beneficios, requisitos

-- ============================================================
-- ÍNDICES Y LLAVES PRIMARIAS
-- ============================================================

ALTER TABLE `beneficios`
  ADD PRIMARY KEY (`id_beneficios`),
  ADD KEY `oferta_id_oferta1` (`oferta_id_oferta1`);

ALTER TABLE `carrera`
  ADD PRIMARY KEY (`id_carrera`);

ALTER TABLE `egresado`
  ADD PRIMARY KEY (`id_egresado`),
  ADD KEY `carrera_id_carrera` (`carrera_id_carrera`),
  ADD KEY `usuario_id_usuario` (`usuario_id_usuario`);

ALTER TABLE `empresa`
  ADD PRIMARY KEY (`id_empresa`),
  ADD KEY `usuario_id_usuario2` (`usuario_id_usuario2`);

ALTER TABLE `oferta`
  ADD PRIMARY KEY (`id_oferta`),
  ADD KEY `empresa_id_empresa` (`empresa_id_empresa`);

ALTER TABLE `postulaciones`
  ADD PRIMARY KEY (`id_postulaciones`),
  ADD KEY `egresado_id_egresado` (`egresado_id_egresado`),
  ADD KEY `oferta_id_oferta` (`oferta_id_oferta`);

ALTER TABLE `requisitos`
  ADD PRIMARY KEY (`id_requisitos`),
  ADD KEY `oferta_id_oferta2` (`oferta_id_oferta2`);

ALTER TABLE `usuario`
  ADD PRIMARY KEY (`id_usuario`);

-- ============================================================
-- AUTO_INCREMENT
-- ============================================================

ALTER TABLE `beneficios`
  MODIFY `id_beneficios` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `carrera`
  MODIFY `id_carrera` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

ALTER TABLE `egresado`
  MODIFY `id_egresado` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

ALTER TABLE `empresa`
  MODIFY `id_empresa` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

ALTER TABLE `oferta`
  MODIFY `id_oferta` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `postulaciones`
  MODIFY `id_postulaciones` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `requisitos`
  MODIFY `id_requisitos` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `usuario`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

-- ============================================================
-- RESTRICCIONES (FOREIGN KEYS)
-- ============================================================

ALTER TABLE `beneficios`
  ADD CONSTRAINT `oferta_id_oferta1` FOREIGN KEY (`oferta_id_oferta1`) REFERENCES `oferta` (`id_oferta`);

ALTER TABLE `egresado`
  ADD CONSTRAINT `carrera_id_carrera` FOREIGN KEY (`carrera_id_carrera`) REFERENCES `carrera` (`id_carrera`),
  ADD CONSTRAINT `usuario_id_usuario` FOREIGN KEY (`usuario_id_usuario`) REFERENCES `usuario` (`id_usuario`);

ALTER TABLE `empresa`
  ADD CONSTRAINT `usuario_id_usuario2` FOREIGN KEY (`usuario_id_usuario2`) REFERENCES `usuario` (`id_usuario`);

ALTER TABLE `oferta`
  ADD CONSTRAINT `empresa_id_empresa` FOREIGN KEY (`empresa_id_empresa`) REFERENCES `empresa` (`id_empresa`);

ALTER TABLE `postulaciones`
  ADD CONSTRAINT `egresado_id_egresado` FOREIGN KEY (`egresado_id_egresado`) REFERENCES `egresado` (`id_egresado`),
  ADD CONSTRAINT `oferta_id_oferta` FOREIGN KEY (`oferta_id_oferta`) REFERENCES `oferta` (`id_oferta`);

ALTER TABLE `requisitos`
  ADD CONSTRAINT `oferta_id_oferta2` FOREIGN KEY (`oferta_id_oferta2`) REFERENCES `oferta` (`id_oferta`);

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
