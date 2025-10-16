-- =====================================================
-- Base de Datos BÁSICA: Sistema Escuela Guaricha
-- Versión: Estructura mínima para funcionamiento
-- =====================================================

-- Crear la base de datos
CREATE DATABASE IF NOT EXISTS `escuela_guaricha` 
DEFAULT CHARACTER SET latin1 
DEFAULT COLLATE latin1_spanish_ci;

USE `escuela_guaricha`;

-- =====================================================
-- TABLAS ESENCIALES PARA EL SISTEMA
-- =====================================================

-- Tabla de usuarios del sistema
CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `cedula` varchar(15) NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `clave` varchar(255) NOT NULL,
  `nombre_apellido` varchar(100) NOT NULL,
  `nivel` int(2) NOT NULL DEFAULT '0',
  `status` varchar(20) DEFAULT 'desconectado',
  PRIMARY KEY (`id`),
  UNIQUE KEY `usuario` (`usuario`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- Tabla de representantes
CREATE TABLE `rep` (
  `id_rep` int(11) NOT NULL AUTO_INCREMENT,
  `ci_rep` varchar(10) NOT NULL,
  `nac` varchar(3) NOT NULL DEFAULT 'V-',
  `nom_rep` varchar(100) NOT NULL,
  `dir_rep` varchar(200) DEFAULT NULL,
  `tlf_rep` varchar(20) DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `retirado` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id_rep`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- Tabla de alumnos (principal)
CREATE TABLE `alumno` (
  `id_alu` int(11) NOT NULL AUTO_INCREMENT,
  `ci_alu` varchar(10) NOT NULL,
  `nac_alu` varchar(3) NOT NULL DEFAULT 'V-',
  `nom_alu` varchar(100) NOT NULL,
  `fecha_nac` date NOT NULL,
  `edad` int(2) NOT NULL,
  `lugar_nac` varchar(100) NOT NULL,
  `dir_alu` varchar(200) NOT NULL,
  `sexo` varchar(1) NOT NULL,
  `ci_rep` varchar(10) NOT NULL,
  `nac_rep` varchar(3) NOT NULL DEFAULT 'V-',
  `borrado` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id_alu`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- Tabla de profesores
CREATE TABLE `profesor` (
  `id_prof` int(11) NOT NULL AUTO_INCREMENT,
  `ci_prof` varchar(10) NOT NULL,
  `nac_prof` varchar(3) NOT NULL DEFAULT 'V-',
  `nom_prof` varchar(100) NOT NULL,
  `dir_prof` varchar(200) DEFAULT NULL,
  `tlf_prof` varchar(20) DEFAULT NULL,
  `borrado` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id_prof`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- Tabla de cursos
CREATE TABLE `curso` (
  `id_curso` int(11) NOT NULL AUTO_INCREMENT,
  `cod_curso` varchar(10) NOT NULL,
  `nom_curso` varchar(50) NOT NULL,
  `grado` varchar(20) NOT NULL,
  `seccion` varchar(5) NOT NULL,
  `ano_escolar` varchar(9) NOT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id_curso`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- =====================================================
-- DATOS BÁSICOS PARA PRUEBAS
-- =====================================================

-- Usuario administrador
INSERT INTO `usuarios` (`cedula`, `usuario`, `clave`, `nombre_apellido`, `nivel`) VALUES
('12345678', 'admin', MD5('admin123'), 'ADMINISTRADOR DEL SISTEMA', 1);

-- Representante de ejemplo
INSERT INTO `rep` (`ci_rep`, `nac`, `nom_rep`, `dir_rep`, `tlf_rep`) VALUES
('11111111', 'V-', 'JOSE RODRIGUEZ', 'CALLE PRINCIPAL 123', '0414-1234567');

-- Alumno de ejemplo
INSERT INTO `alumno` (`ci_alu`, `nac_alu`, `nom_alu`, `fecha_nac`, `edad`, `lugar_nac`, `dir_alu`, `sexo`, `ci_rep`, `nac_rep`) VALUES
('30111111', 'V-', 'JUAN RODRIGUEZ', '2010-03-15', 14, 'CARACAS', 'CALLE PRINCIPAL 123', 'M', '11111111', 'V-');

-- Profesor de ejemplo  
INSERT INTO `profesor` (`ci_prof`, `nac_prof`, `nom_prof`) VALUES
('15555555', 'V-', 'MARIA MARTINEZ');

-- Curso de ejemplo
INSERT INTO `curso` (`cod_curso`, `nom_curso`, `grado`, `seccion`, `ano_escolar`) VALUES
('1A-2024', 'PRIMER GRADO A', '1er Grado', 'A', '2024-2025');

SELECT 'Base de datos básica creada exitosamente!' as resultado;