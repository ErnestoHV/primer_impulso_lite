-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 22, 2026 at 11:56 AM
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
(1, 'Benemérita Universidad Autónoma de Puebla', 2026, '1778085315_0c2a1c24aa5d1e269553.pdf', '1777527251_48026116e0d4de0153e1.png', 1, 1),
(2, 'Benemérita Universidad Autónoma de Puebla', 2024, '1779442953_b26063e57d1e44ecba6f.docx', NULL, 8, 1),
(3, 'Benemérita Universidad Autónoma de Puebla', 2023, '1779442989_3ba937b4ae89a47aea24.docx', NULL, 9, 3),
(4, 'Benemérita Universidad Autónoma de Puebla', 2025, '1779443026_a758edce86e1d502a4c8.docx', NULL, 10, 1),
(5, 'Benemérita Universidad Autónoma de Puebla', 2024, '1779443122_2da3db636dbe44c99036.docx', NULL, 11, 3),
(6, 'Benemérita Universidad Autónoma de Puebla', 2026, '1779443162_60c3f40b08d08084c031.docx', NULL, 12, 2),
(7, 'Benemérita Universidad Autónoma de Puebla', 2024, '1779443190_3c6254f70d883f2458a4.docx', NULL, 13, 1),
(8, 'Benemérita Universidad Autónoma de Puebla', 2025, '1779443231_51289dbd4ae42747b1bf.docx', NULL, 14, 2),
(9, 'Benemérita Universidad Autónoma de Puebla', 2023, '1779443288_0d2189e3f817800e39e2.docx', NULL, 15, 3),
(10, 'Benemérita Universidad Autónoma de Puebla', 2025, '1779443388_dedf978c0fd4f620226e.docx', NULL, 16, 1),
(11, 'Benemérita Universidad Autónoma de Puebla', 2024, '1779443438_254d3f03e9880b2af2cb.docx', NULL, 17, 2),
(12, 'Benemérita Universidad Autónoma de Puebla', 2026, '1779443485_91f47856fa5cf0477d16.docx', NULL, 18, 3),
(13, 'Benemérita Universidad Autónoma de Puebla', 2023, '1779443523_6749c6e19dc38dbd60d0.docx', NULL, 19, 2),
(14, 'Benemérita Universidad Autónoma de Puebla', 2025, '1779443606_6e4117e394e47f38eb91.docx', NULL, 20, 1),
(15, 'Benemérita Universidad Autónoma de Puebla', 2024, '1779443637_49559b24f7458a1b6829.docx', NULL, 21, 3),
(16, 'Benemérita Universidad Autónoma de Puebla', 2026, '1779443664_32793b7d4213ed1aacad.docx', NULL, 22, 2);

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
(1, 'JC Industrial', 'Empresa manufacturera 100% mexicana', 'https://www.google.com/', '1122334455', '1777950429_27eb8449a04957f1436d.jpeg', 2),
(2, 'TechSolutions MX', 'Empresa mexicana especializada en desarrollo de software a medida, consultoría tecnológica y transformación digital para el sector industrial y financiero.', 'https://www.techsolutionsmx.com/', '5511223344', NULL, 5),
(3, 'AutoIndustria del Centro', 'Empresa integradora de sistemas de automatización industrial con presencia en el Bajío. Especialistas en programación de PLC, robótica colaborativa y mantenimiento preventivo de líneas de producción.', 'https://www.autoindustriacentro.com/', '4491234567', NULL, 6),
(4, 'Nexus Digital', 'Agencia de transformación digital enfocada en marketing tecnológico, diseño UX/UI y desarrollo de plataformas e-commerce para empresas en crecimiento en México y Latinoamérica.', 'https://www.nexusdigital.mx/', '3336789012', NULL, 7);

-- --------------------------------------------------------

--
-- Table structure for table `notificaciones`
--

CREATE TABLE `notificaciones` (
  `id` int(10) UNSIGNED NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `tipo` varchar(40) NOT NULL,
  `mensaje` varchar(255) NOT NULL,
  `url_destino` varchar(255) DEFAULT NULL,
  `leida` tinyint(1) NOT NULL DEFAULT 0,
  `fecha_creacion` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notificaciones`
--

INSERT INTO `notificaciones` (`id`, `usuario_id`, `tipo`, `mensaje`, `url_destino`, `leida`, `fecha_creacion`) VALUES
(1, 2, 'nueva_postulacion', 'Nuevo postulante para \" Especialista en Redes y Ciberseguridad\"', 'empresa/oferta/ver/15', 1, '2026-05-07 10:21:12'),
(2, 1, 'estado_cambiado', 'Tu postulación a \" Especialista en Redes y Ciberseguridad\" fue en revisión', 'egresado/postulaciones', 1, '2026-05-07 10:23:06'),
(3, 1, 'estado_cambiado', 'Tu postulación a \" Especialista en Redes y Ciberseguridad\" fue aceptada ✅', 'egresado/postulaciones', 1, '2026-05-07 10:23:33'),
(4, 2, 'nueva_postulacion', 'Nuevo postulante para \"Desarrollador Web Fullstack\"', 'empresa/oferta/ver/11', 1, '2026-05-11 12:56:54');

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
(4, 'Arquitecto de Proyectos Junior', 'Buscamos un Arquitecto Junior con vocación de servicio y sensibilidad hacia el patrimonio urbano para integrarse a nuestro despacho de diseño y construcción. Participarás en proyectos de arquitectura residencial, comercial y de rehabilitación de espacios, desde la conceptualización hasta la supervisión en obra.\r\n\r\nResponsabilidades:\r\n- Elaborar planos arquitectónicos, de instalaciones y de detalle usando AutoCAD y Revit.\r\n- Desarrollar renders y presentaciones de propuestas para clientes.\r\n- Apoyar en la supervisión de obra y verificación de avances.\r\n- Gestionar permisos de construcción ante autoridades municipales.\r\n- Elaborar presupuestos y números generadores de obra.\r\n- Coordinar con proveedores y contratistas durante la ejecución de proyectos.', '13500', 'Tlaxcala de Xicohténcatl, Tlaxcala (Centro)', '2026-05-02 07:23:24', 1, 'Activa', 'Tiempo completo', 'Presencial', 'Egresado de Arquitectura o Diseño Urbano y Arquitectónico.\r\nManejo de AutoCAD (indispensable).\r\nConocimientos básicos de Revit o SketchUp.\r\nCapacidad de elaborar presupuestos y cómputos métricos.\r\nDisponibilidad para visitas de obra en campo.\r\nManejo de paquetería Office (Word y Excel).\r\nCarnet de conducir vigente (deseable).', 'Sueldo base de $13,500 MXN mensuales con revisión semestral.\r\nPrestaciones de ley completas desde el primer día (IMSS, vacaciones, aguinaldo).\r\nVales de despensa mensuales por $800 MXN.\r\nCapacitación en software BIM pagada por el despacho.\r\nParticipación activa en proyectos reales desde el primer mes.\r\nAmbiente de trabajo creativo y colaborativo con equipo multidisciplinario.'),
(5, 'Desarrollador de Software Junior', 'Buscamos un desarrollador junior para integrarse al equipo de desarrollo interno. Participará en el diseño, codificación y pruebas de aplicaciones web utilizadas en los procesos de manufactura de la planta.', '15000', 'Querétaro, Qro.', '2026-05-04 10:27:09', 1, 'Activa', 'Tiempo completo', 'Presencial', 'Carrera en Sistemas o afín\r\nConocimientos en PHP o Python\r\nManejo de bases de datos SQL\r\nDisponibilidad para trabajar en planta', 'Prestaciones de ley\r\nSeguro de gastos médicos menores\r\nComedor en instalaciones\r\nCapacitación continua'),
(6, 'Analista de Procesos Industriales', 'Empresa del sector manufacturero solicita analista para la revisión y mejora de procesos productivos. El candidato colaborará directamente con el área de ingeniería para identificar áreas de oportunidad y proponer soluciones basadas en datos.', '18000', 'San Luis Potosí, S.L.P.', '2026-05-04 10:28:14', 1, 'Activa', 'Tiempo completo', 'Presencial', 'Egresado de Ingeniería en Procesos o Industrial\r\nConocimiento en metodología Lean o Six Sigma\r\nManejo de Excel avanzado\r\nExperiencia o proyecto escolar relacionado', 'Sueldo competitivo\r\nBono de puntualidad\r\nVales de despensa\r\nPlan de crecimiento interno'),
(7, 'Técnico en Automatización', 'Solicitamos técnico para programación y mantenimiento de sistemas automatizados en líneas de producción. El puesto requiere interacción constante con PLCs, sensores y actuadores en entorno industrial.', '13500', 'Celaya, Gto.', '2026-05-04 10:28:58', 1, 'Activa', 'Tiempo completo', 'Presencial', 'Carrera en Automatización o Mecatrónica\r\nManejo de PLC Siemens o Allen Bradley\r\nLectura de planos eléctricos\r\nDisposición para trabajar en turnos', 'Prestaciones superiores a las de ley\r\nUniformes y equipo de protección\r\nCaja de ahorro\r\nTransporte desde punto de reunión'),
(8, 'Coordinador de Mejora Continua', 'Empresa de logística y distribución busca coordinador para liderar iniciativas de mejora en sus centros de operación. Será responsable de implementar metodologías de eficiencia y dar seguimiento a indicadores clave de desempeño.', '22000', 'León, Gto.', '2026-05-04 10:29:51', 1, 'Activa', 'Tiempo completo', 'Híbrido', 'Ingeniería en Procesos, Industrial o afín\r\nConocimiento en Kaizen, 5S o Lean Manufacturing\r\nHabilidad para presentar resultados a dirección\r\nInglés básico-intermedio', 'Bono semestral por resultados\r\nSeguro de vida\r\nFondo de ahorro\r\nHorario flexible un día por semana'),
(9, 'Soporte Técnico en Infraestructura TI', 'Empresa de servicios busca técnico de soporte para atender incidentes relacionados con redes, servidores y equipos de cómputo en instalaciones del cliente. Se requiere disposición para moverse entre distintas ubicaciones dentro de la ciudad.', '13000', 'Aguascalientes, Ags.', '2026-05-04 10:30:29', 1, 'Activa', 'Tiempo completo', 'Presencial', 'Carrera en Sistemas o Tecnologías de la Información\r\nConocimientos en redes TCP/IP\r\nManejo de sistemas Windows Server\r\nActitud de servicio al cliente', 'Prestaciones de ley completas\r\nGastos de traslado cubiertos\r\nCelular corporativo\r\nCapacitación en certificaciones'),
(10, 'Ingeniero de Manufactura', 'Empresa del sector automotriz solicita ingeniero para el área de manufactura. Será responsable de dar seguimiento a los procesos de ensamble, controlar la calidad del producto en línea y gestionar la documentación técnica del área.', '20000', 'Silao, Gto.', '2026-05-04 10:31:10', 1, 'Activa', 'Tiempo completo', 'Presencial', 'Ingeniería en Procesos, Manufactura o afín\r\nConocimiento de normas ISO 9001 o IATF\r\nManejo de herramientas de calidad (AMEF, 8D)\r\nInglés intermedio deseable', 'Seguro de gastos médicos mayores\r\nFondo de ahorro empresarial\r\nBono anual\r\nPrograma de becas para posgrado'),
(11, 'Desarrollador Web Fullstack', 'Startup tecnológica en crecimiento busca desarrollador fullstack para construir y mantener plataformas digitales orientadas al sector industrial. Se valorará experiencia en proyectos propios o universitarios.', '19000', 'Remoto (México)', '2026-05-04 10:31:59', 1, 'Activa', 'Tiempo completo', 'Remoto', 'Carrera en Sistemas o Computación\r\nManejo de JavaScript y algún framework backend\r\nConocimiento de bases de datos relacionales\r\nPortafolio o repositorio de proyectos', '100% remoto\r\nHorario flexible\r\nEquipo de trabajo proporcionado\r\nDías de descanso adicionales'),
(12, 'Analista de Datos e Indicadores', 'Empresa del sector financiero busca analista para construir dashboards, automatizar reportes y dar soporte a la toma de decisiones gerenciales mediante el análisis de datos operativos y comerciales.', '14500', 'Ciudad de México, CDMX', '2026-05-04 10:32:47', 1, 'Activa', 'Tiempo completo', 'Híbrido', 'Carrera en Sistemas, Procesos o afín\r\nManejo de Excel avanzado o Power BI\r\nConocimientos de SQL básico\r\nCapacidad analítica y atención al detalle', 'Vales de restaurante\r\nSeguro de gastos médicos\r\nAcceso a plataformas de cursos en línea\r\nPosibilidad de home office dos días a la semana'),
(13, 'Supervisor de Producción', 'Planta de manufactura solicita supervisor para gestionar el turno nocturno en líneas de producción de componentes electrónicos. Coordinará un equipo de 15 personas y será responsable de cumplir los objetivos diarios de producción.', '17000', 'Monterrey, N.L.', '2026-05-04 10:33:45', 1, 'Activa', 'Tiempo completo', 'Presencial', 'Ingeniería en Procesos, Industrial o Automatización\r\nExperiencia o práctica profesional en manufactura\r\nLiderazgo y comunicación asertiva\r\nDisponibilidad para turno nocturno', 'Bono nocturno adicional al salario base\r\nTransporte de regreso a casa\r\nComedor nocturno gratuito\r\nCrecimiento a coordinador en 12 meses'),
(14, 'Practicante de Automatización Industrial', 'Empresa integradora de sistemas busca practicante para apoyar en proyectos de automatización en campo. El candidato participará en la programación de PLCs y en el levantamiento de especificaciones técnicas con clientes.', '5500', 'Querétaro, Qro.', '2026-05-04 10:34:21', 1, 'Activa', 'Medio tiempo', 'Presencial', 'Estudiante o egresado reciente de Automatización o Mecatrónica\r\nConocimientos básicos de PLC\r\nInterés en trabajo de campo\r\nCarta de presentación institucional', 'Beca mensual\r\nPosibilidad de contratación al concluir\r\nMentoría directa con ingenieros senior\r\nViáticos cubiertos en visitas a cliente'),
(15, ' Especialista en Redes y Ciberseguridad', 'Empresa de telecomunicaciones busca especialista para la administración de la infraestructura de red de sus clientes corporativos y para implementar políticas de seguridad perimetral. Se trabajará de forma remota con visitas técnicas esporádicas.', '25000', 'Guadalajara, Jal.', '2026-05-04 10:38:39', 1, 'Activa', 'Tiempo completo', 'Híbrido', 'Carrera en Sistemas o Redes\r\nConocimiento en firewalls, VPN y protocolos de red\r\nDeseable certificación CompTIA Security+ o equivalente\r\nInglés técnico para lectura de documentación', 'Salario competitivo en el mercado\r\nApoyo para certificaciones internacionales\r\nSeguro de gastos médicos mayores\r\nBono de desempeño trimestral');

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

--
-- Dumping data for table `postulaciones`
--

INSERT INTO `postulaciones` (`id_postulaciones`, `fecha_postulacion`, `estado`, `carta_presentacion`, `retroalimentacion`, `egresado_id_egresado`, `oferta_id_oferta`) VALUES
(1, '2026-05-05', 'Rechazado', NULL, 'Te falta experiencia', 1, 2),
(2, '2026-05-05', 'Aceptado', NULL, 'Estamos cortos de personal', 1, 3),
(3, '2026-05-07', 'Aceptado', NULL, NULL, 1, 15),
(4, '2026-05-11', 'Enviado', NULL, NULL, 1, 11),
(5, '2026-05-08', 'En revision', NULL, NULL, 2, 2),
(6, '2026-05-08', 'Enviado', NULL, NULL, 2, 3),
(7, '2026-05-09', 'Aceptado', NULL, 'Perfil muy completo, bienvenida al equipo.', 2, 11),
(8, '2026-05-09', 'Enviado', NULL, NULL, 2, 15),
(9, '2026-05-08', 'Rechazado', NULL, 'No cumple con los requisitos técnicos solicitados.', 3, 2),
(10, '2026-05-08', 'Aceptado', NULL, 'Excelente dominio de PLCs, candidato seleccionado.', 3, 3),
(11, '2026-05-10', 'Enviado', NULL, NULL, 3, 11),
(12, '2026-05-10', 'En revision', NULL, NULL, 3, 15),
(13, '2026-05-09', 'Enviado', NULL, NULL, 4, 2),
(14, '2026-05-09', 'En revision', NULL, NULL, 4, 3),
(15, '2026-05-11', 'Enviado', NULL, NULL, 4, 11),
(16, '2026-05-11', 'Rechazado', NULL, 'El perfil no corresponde a la especialidad requerida.', 4, 15),
(17, '2026-05-09', 'Aceptado', NULL, 'Candidato destacado, inicia el próximo lunes.', 5, 2),
(18, '2026-05-09', 'Enviado', NULL, NULL, 5, 3),
(19, '2026-05-12', 'En revision', NULL, NULL, 5, 11),
(20, '2026-05-12', 'Enviado', NULL, NULL, 5, 15),
(21, '2026-05-10', 'En revision', NULL, NULL, 6, 2),
(22, '2026-05-10', 'Enviado', NULL, NULL, 6, 3),
(23, '2026-05-13', 'Aceptado', NULL, 'Buen portafolio de proyectos web, pasa a entrevista.', 6, 11),
(24, '2026-05-13', 'Enviado', NULL, NULL, 6, 15),
(25, '2026-05-10', 'Rechazado', NULL, 'Falta experiencia práctica con frameworks modernos.', 7, 2),
(26, '2026-05-10', 'Enviado', NULL, NULL, 7, 3),
(27, '2026-05-14', 'Enviado', NULL, NULL, 7, 11),
(28, '2026-05-14', 'En revision', NULL, NULL, 7, 15),
(29, '2026-05-11', 'Enviado', NULL, NULL, 8, 2),
(30, '2026-05-11', 'Aceptado', NULL, 'Conocimiento sólido en automatización, candidata seleccionada.', 8, 3),
(31, '2026-05-14', 'En revision', NULL, NULL, 8, 11),
(32, '2026-05-14', 'Enviado', NULL, NULL, 8, 15),
(33, '2026-05-11', 'En revision', NULL, NULL, 9, 2),
(34, '2026-05-11', 'Enviado', NULL, NULL, 9, 3),
(35, '2026-05-15', 'Rechazado', NULL, 'No cuenta con el portafolio de proyectos requerido.', 9, 11),
(36, '2026-05-15', 'Aceptado', NULL, 'Certificaciones relevantes, pasa a segunda ronda.', 9, 15),
(37, '2026-05-12', 'Enviado', NULL, NULL, 10, 2),
(38, '2026-05-12', 'En revision', NULL, NULL, 10, 3),
(39, '2026-05-15', 'Enviado', NULL, NULL, 10, 11),
(40, '2026-05-15', 'Enviado', NULL, NULL, 10, 15),
(41, '2026-05-12', 'Aceptado', NULL, 'Candidato con gran potencial, bienvenido al equipo.', 11, 2),
(42, '2026-05-12', 'Rechazado', NULL, 'Perfil no alineado al puesto de automatización.', 11, 3),
(43, '2026-05-16', 'Enviado', NULL, NULL, 11, 11),
(44, '2026-05-16', 'En revision', NULL, NULL, 11, 15),
(45, '2026-05-13', 'En revision', NULL, NULL, 12, 2),
(46, '2026-05-13', 'Aceptado', NULL, 'Excelente manejo de instrumentación industrial, contratada.', 12, 3),
(47, '2026-05-16', 'Enviado', NULL, NULL, 12, 11),
(48, '2026-05-16', 'Enviado', NULL, NULL, 12, 15),
(49, '2026-05-13', 'Enviado', NULL, NULL, 13, 2),
(50, '2026-05-13', 'En revision', NULL, NULL, 13, 3),
(51, '2026-05-17', 'Aceptado', NULL, 'Repositorio de proyectos muy sólido, pasa a entrevista.', 13, 11),
(52, '2026-05-17', 'Rechazado', NULL, 'Necesita mayor experiencia en seguridad perimetral.', 13, 15),
(53, '2026-05-14', 'Rechazado', NULL, 'Falta manejo de frameworks frontend requeridos.', 14, 2),
(54, '2026-05-14', 'Enviado', NULL, NULL, 14, 3),
(55, '2026-05-17', 'En revision', NULL, NULL, 14, 11),
(56, '2026-05-17', 'Enviado', NULL, NULL, 14, 15),
(57, '2026-05-15', 'Enviado', NULL, NULL, 15, 2),
(58, '2026-05-15', 'Enviado', NULL, NULL, 15, 3),
(59, '2026-05-18', 'Aceptado', NULL, 'Perfil fullstack sólido, pasa a entrevista técnica.', 15, 11),
(60, '2026-05-18', 'En revision', NULL, NULL, 15, 15),
(61, '2026-05-15', 'En revision', NULL, NULL, 16, 2),
(62, '2026-05-15', 'Aceptado', NULL, 'Gran manejo de Siemens y Allen Bradley, candidata ideal.', 16, 3),
(63, '2026-05-19', 'Enviado', NULL, NULL, 16, 11),
(64, '2026-05-19', 'Aceptado', NULL, 'Certificación CompTIA Security+ validada, bienvenida.', 16, 15);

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
(2, 'Juan', 'Pérez', 'López', '1234567890', 'j@gmail.com', 'c33367701511b4f6020ec61ded352059', 'Empresa'),
(5, 'Roberto', 'Herrera', 'Castillo', '5511223344', 'roberto.herrera@techsolutionsmx.com', 'e10adc3949ba59abbe56e057f20f883e', 'Empresa'),
(6, 'Carmen', 'Vásquez', 'Ortega', '4491234567', 'carmen.vasquez@autoindustriacentro.com', 'e10adc3949ba59abbe56e057f20f883e', 'Empresa'),
(7, 'Luis', 'Méndez', 'Fuentes', '3336789012', 'luis.mendez@nexusdigital.mx', 'e10adc3949ba59abbe56e057f20f883e', 'Empresa'),
(8, 'Ana', 'García', 'Morales', '2221234567', 'ana.garcia.morales@gmail.com', 'e10adc3949ba59abbe56e057f20f883e', 'Egresado'),
(9, 'Carlos', 'Ramírez', 'Torres', '2227654321', 'carlos.ramirez.torres@gmail.com', 'e10adc3949ba59abbe56e057f20f883e', 'Egresado'),
(10, 'Sofía', 'López', 'Hernández', '4421112233', 'sofia.lopez.hdz@hotmail.com', 'e10adc3949ba59abbe56e057f20f883e', 'Egresado'),
(11, 'Miguel', 'Castro', 'Ruiz', '7223344556', 'miguel.castro.ruiz@gmail.com', 'e10adc3949ba59abbe56e057f20f883e', 'Egresado'),
(12, 'Valeria', 'Martínez', 'Sánchez', '8181234567', 'valeria.martinez.snz@gmail.com', 'e10adc3949ba59abbe56e057f20f883e', 'Egresado'),
(13, 'Diego', 'Flores', 'Guerrero', '4421234567', 'diego.flores.guerrero@outlook.com', 'e10adc3949ba59abbe56e057f20f883e', 'Egresado'),
(14, 'Fernanda', 'Reyes', 'Mendoza', '5519876543', 'fernanda.reyes.mza@gmail.com', 'e10adc3949ba59abbe56e057f20f883e', 'Egresado'),
(15, 'Rodrigo', 'Jiménez', 'Vega', '3339876543', 'rodrigo.jimenez.vega@gmail.com', 'e10adc3949ba59abbe56e057f20f883e', 'Egresado'),
(16, 'Paola', 'Romero', 'Díaz', '4441234567', 'paola.romero.diaz@hotmail.com', 'e10adc3949ba59abbe56e057f20f883e', 'Egresado'),
(17, 'Andrés', 'Gutiérrez', 'Peña', '8117654321', 'andres.gutierrez.pena@gmail.com', 'e10adc3949ba59abbe56e057f20f883e', 'Egresado'),
(18, 'Daniela', 'Morales', 'Fuentes', '2281234567', 'daniela.morales.fts@gmail.com', 'e10adc3949ba59abbe56e057f20f883e', 'Egresado'),
(19, 'Eduardo', 'Torres', 'Lara', '9511234567', 'eduardo.torres.lara@outlook.com', 'e10adc3949ba59abbe56e057f20f883e', 'Egresado'),
(20, 'Mariana', 'Soto', 'Aguilar', '6621234567', 'mariana.soto.aguilar@gmail.com', 'e10adc3949ba59abbe56e057f20f883e', 'Egresado'),
(21, 'Alejandro', 'Cruz', 'Vargas', '4611234567', 'alejandro.cruz.vargas@gmail.com', 'e10adc3949ba59abbe56e057f20f883e', 'Egresado'),
(22, 'Isabella', 'Núñez', 'Campos', '3221234567', 'isabella.nunez.campos@hotmail.com', 'e10adc3949ba59abbe56e057f20f883e', 'Egresado');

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
-- Indexes for table `notificaciones`
--
ALTER TABLE `notificaciones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_usuario` (`usuario_id`),
  ADD KEY `idx_usuario_leida` (`usuario_id`,`leida`);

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
  MODIFY `id_egresado` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `empresa`
--
ALTER TABLE `empresa`
  MODIFY `id_empresa` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `notificaciones`
--
ALTER TABLE `notificaciones`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `oferta`
--
ALTER TABLE `oferta`
  MODIFY `id_oferta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `postulaciones`
--
ALTER TABLE `postulaciones`
  MODIFY `id_postulaciones` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=65;

--
-- AUTO_INCREMENT for table `usuario`
--
ALTER TABLE `usuario`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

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
