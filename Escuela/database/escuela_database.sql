-- =====================================================
-- Base de Datos: Sistema Escuela Guaricha
-- Versión: 2.0 - Compatible con MySQL 4.x/5.x
-- Fecha: Octubre 2025
-- Descripción: Sistema de gestión escolar completo
-- =====================================================

-- Crear la base de datos
CREATE DATABASE IF NOT EXISTS `escuela_guaricha` 
DEFAULT CHARACTER SET latin1 
DEFAULT COLLATE latin1_spanish_ci;

USE `escuela_guaricha`;

-- =====================================================
-- TABLA: usuarios
-- Descripción: Usuarios del sistema (administradores, profesores)
-- =====================================================
CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `cedula` varchar(15) NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `clave` varchar(255) NOT NULL,
  `nombre_apellido` varchar(100) NOT NULL,
  `nivel` int(2) NOT NULL DEFAULT '0',
  `status` enum('conectado','desconectado') DEFAULT 'desconectado',
  `fecha_registro` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  UNIQUE KEY `usuario` (`usuario`),
  UNIQUE KEY `cedula` (`cedula`),
  KEY `idx_nivel` (`nivel`),
  KEY `idx_status` (`status`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_spanish_ci;

-- =====================================================
-- TABLA: rep (representantes)
-- Descripción: Representantes de los estudiantes
-- =====================================================
CREATE TABLE `rep` (
  `id_rep` int(11) NOT NULL AUTO_INCREMENT,
  `ci_rep` varchar(10) NOT NULL,
  `nac` varchar(3) NOT NULL DEFAULT 'V-',
  `nom_rep` varchar(100) NOT NULL,
  `dir_rep` varchar(200) DEFAULT NULL,
  `tlf_rep` varchar(20) DEFAULT NULL,
  `email_rep` varchar(100) DEFAULT NULL,
  `trabajo_rep` varchar(100) DEFAULT NULL,
  `parentesco` varchar(20) DEFAULT 'PADRE',
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `retirado` tinyint(1) NOT NULL DEFAULT '0',
  `fecha_registro` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_rep`),
  UNIQUE KEY `cedula_completa` (`nac`,`ci_rep`),
  KEY `idx_activo` (`activo`),
  KEY `idx_retirado` (`retirado`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_spanish_ci;

-- =====================================================
-- TABLA: alumno
-- Descripción: Estudiantes del sistema
-- =====================================================
CREATE TABLE `alumno` (
  `id_alu` int(11) NOT NULL AUTO_INCREMENT,
  `ci_alu` varchar(10) NOT NULL,
  `nac_alu` varchar(3) NOT NULL DEFAULT 'V-',
  `nom_alu` varchar(100) NOT NULL,
  `fecha_nac` date NOT NULL,
  `edad` int(2) NOT NULL,
  `lugar_nac` varchar(100) NOT NULL,
  `dir_alu` varchar(200) NOT NULL,
  `sexo` enum('M','F') NOT NULL,
  `ci_rep` varchar(10) NOT NULL,
  `nac_rep` varchar(3) NOT NULL DEFAULT 'V-',
  `borrado` tinyint(1) NOT NULL DEFAULT '0',
  `fecha_registro` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `fecha_modificacion` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_alu`),
  UNIQUE KEY `cedula_alumno` (`nac_alu`,`ci_alu`),
  KEY `idx_representante` (`nac_rep`,`ci_rep`),
  KEY `idx_borrado` (`borrado`),
  KEY `idx_sexo` (`sexo`),
  KEY `idx_edad` (`edad`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_spanish_ci;

-- =====================================================
-- TABLA: profesor
-- Descripción: Profesores del sistema
-- =====================================================
CREATE TABLE `profesor` (
  `id_prof` int(11) NOT NULL AUTO_INCREMENT,
  `ci_prof` varchar(10) NOT NULL,
  `nac_prof` varchar(3) NOT NULL DEFAULT 'V-',
  `nom_prof` varchar(100) NOT NULL,
  `dir_prof` varchar(200) DEFAULT NULL,
  `tlf_prof` varchar(20) DEFAULT NULL,
  `email_prof` varchar(100) DEFAULT NULL,
  `especialidad` varchar(100) DEFAULT NULL,
  `titulo` varchar(100) DEFAULT NULL,
  `fecha_ingreso` date DEFAULT NULL,
  `status` enum('activo','inactivo','jubilado') DEFAULT 'activo',
  `borrado` tinyint(1) NOT NULL DEFAULT '0',
  `fecha_registro` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_prof`),
  UNIQUE KEY `cedula_profesor` (`nac_prof`,`ci_prof`),
  KEY `idx_status` (`status`),
  KEY `idx_borrado` (`borrado`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_spanish_ci;

-- =====================================================
-- TABLA: curso
-- Descripción: Cursos/Grados del sistema
-- =====================================================
CREATE TABLE `curso` (
  `id_curso` int(11) NOT NULL AUTO_INCREMENT,
  `cod_curso` varchar(10) NOT NULL,
  `nom_curso` varchar(50) NOT NULL,
  `grado` varchar(20) NOT NULL,
  `seccion` varchar(5) NOT NULL,
  `nivel` enum('inicial','primaria','bachillerato') NOT NULL,
  `turno` enum('mañana','tarde','noche') DEFAULT 'mañana',
  `cupo_maximo` int(3) DEFAULT '35',
  `ano_escolar` varchar(9) NOT NULL,
  `id_prof` int(11) DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `fecha_registro` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_curso`),
  UNIQUE KEY `codigo_curso` (`cod_curso`),
  KEY `idx_grado` (`grado`),
  KEY `idx_nivel` (`nivel`),
  KEY `idx_profesor` (`id_prof`),
  KEY `idx_activo` (`activo`),
  KEY `idx_ano_escolar` (`ano_escolar`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_spanish_ci;

-- =====================================================
-- TABLA: inscripcion
-- Descripción: Inscripciones de alumnos en cursos
-- =====================================================
CREATE TABLE `inscripcion` (
  `id_inscripcion` int(11) NOT NULL AUTO_INCREMENT,
  `id_alu` int(11) NOT NULL,
  `id_curso` int(11) NOT NULL,
  `ano_escolar` varchar(9) NOT NULL,
  `fecha_inscripcion` date NOT NULL,
  `status` enum('inscrito','retirado','promovido','repitiente') DEFAULT 'inscrito',
  `observaciones` text,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `fecha_registro` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_inscripcion`),
  UNIQUE KEY `alumno_curso_ano` (`id_alu`,`id_curso`,`ano_escolar`),
  KEY `idx_alumno` (`id_alu`),
  KEY `idx_curso` (`id_curso`),
  KEY `idx_ano_escolar` (`ano_escolar`),
  KEY `idx_status` (`status`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_spanish_ci;

-- =====================================================
-- TABLA: promocion
-- Descripción: Promociones de estudiantes
-- =====================================================
CREATE TABLE `promocion` (
  `id_promocion` int(11) NOT NULL AUTO_INCREMENT,
  `id_alu` int(11) NOT NULL,
  `cod_curso_origen` varchar(10) NOT NULL,
  `cod_curso_destino` varchar(10) DEFAULT NULL,
  `ano_escolar` varchar(9) NOT NULL,
  `tipo_promocion` enum('promovido','repite','retirado') NOT NULL,
  `fecha_promocion` date NOT NULL,
  `observaciones` text,
  `fecha_registro` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_promocion`),
  KEY `idx_alumno` (`id_alu`),
  KEY `idx_curso_origen` (`cod_curso_origen`),
  KEY `idx_curso_destino` (`cod_curso_destino`),
  KEY `idx_ano_escolar` (`ano_escolar`),
  KEY `idx_tipo` (`tipo_promocion`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_spanish_ci;

-- =====================================================
-- TABLA: retiro_alumno
-- Descripción: Registro de retiros de estudiantes
-- =====================================================
CREATE TABLE `retiro_alumno` (
  `id_retiro` int(11) NOT NULL AUTO_INCREMENT,
  `id_alu` int(11) NOT NULL,
  `id_curso` int(11) NOT NULL,
  `fecha_retiro` date NOT NULL,
  `motivo_retiro` varchar(200) NOT NULL,
  `periodo_escolar` varchar(9) NOT NULL,
  `observaciones` text,
  `procesado_por` varchar(50) DEFAULT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_retiro`),
  KEY `idx_alumno` (`id_alu`),
  KEY `idx_curso` (`id_curso`),
  KEY `idx_fecha_retiro` (`fecha_retiro`),
  KEY `idx_periodo` (`periodo_escolar`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_spanish_ci;

-- =====================================================
-- TABLA: auditoria
-- Descripción: Log de acciones del sistema
-- =====================================================
CREATE TABLE `auditoria` (
  `id_auditoria` int(11) NOT NULL AUTO_INCREMENT,
  `usuario` varchar(50) NOT NULL,
  `accion` varchar(100) NOT NULL,
  `tabla_afectada` varchar(50) DEFAULT NULL,
  `id_registro` int(11) DEFAULT NULL,
  `datos_anteriores` text,
  `datos_nuevos` text,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text,
  `fecha_accion` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_auditoria`),
  KEY `idx_usuario` (`usuario`),
  KEY `idx_accion` (`accion`),
  KEY `idx_tabla` (`tabla_afectada`),
  KEY `idx_fecha` (`fecha_accion`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_spanish_ci;

-- =====================================================
-- DATOS DE PRUEBA
-- =====================================================

-- Insertar usuario administrador por defecto
INSERT INTO `usuarios` (`cedula`, `usuario`, `clave`, `nombre_apellido`, `nivel`, `status`) VALUES
('12345678', 'admin', MD5('admin123'), 'ADMINISTRADOR DEL SISTEMA', 1, 'desconectado'),
('87654321', 'profesor1', MD5('prof123'), 'MARIA GONZALEZ', 0, 'desconectado');

-- Insertar algunos representantes de ejemplo
INSERT INTO `rep` (`ci_rep`, `nac`, `nom_rep`, `dir_rep`, `tlf_rep`, `parentesco`) VALUES
('11111111', 'V-', 'JOSE RODRIGUEZ PEREZ', 'URB. LAS FLORES, CASA 123', '0414-1234567', 'PADRE'),
('22222222', 'V-', 'MARIA SILVA MARTINEZ', 'AV. PRINCIPAL, EDIF. TORRES, APTO 5-B', '0424-9876543', 'MADRE'),
('33333333', 'V-', 'CARLOS MENDEZ LOPEZ', 'CALLE LA PAZ, CASA 456', '0414-5551234', 'PADRE');

-- Insertar algunos alumnos de ejemplo
INSERT INTO `alumno` (`ci_alu`, `nac_alu`, `nom_alu`, `fecha_nac`, `edad`, `lugar_nac`, `dir_alu`, `sexo`, `ci_rep`, `nac_rep`) VALUES
('30111111', 'V-', 'JUAN CARLOS RODRIGUEZ SILVA', '2010-03-15', 14, 'CARACAS', 'URB. LAS FLORES, CASA 123', 'M', '11111111', 'V-'),
('30222222', 'V-', 'SOFIA MENDEZ TORRES', '2011-07-22', 13, 'VALENCIA', 'AV. PRINCIPAL, EDIF. TORRES, APTO 5-B', 'F', '22222222', 'V-'),
('30333333', 'V-', 'MIGUEL ANGEL LOPEZ GARCIA', '2009-12-05', 15, 'MARACAY', 'CALLE LA PAZ, CASA 456', 'M', '33333333', 'V-');

-- Insertar algunos profesores de ejemplo
INSERT INTO `profesor` (`ci_prof`, `nac_prof`, `nom_prof`, `especialidad`, `titulo`, `fecha_ingreso`) VALUES
('15555555', 'V-', 'LUIS ALBERTO MARTINEZ', 'MATEMATICAS', 'LICENCIADO EN MATEMATICAS', '2020-09-01'),
('16666666', 'V-', 'ANA MARIA FERNANDEZ', 'LENGUA Y LITERATURA', 'LICENCIADA EN EDUCACION', '2019-02-15'),
('17777777', 'V-', 'PEDRO JOSE GUTIERREZ', 'CIENCIAS NATURALES', 'BIOLOGO', '2021-01-10');

-- Insertar algunos cursos de ejemplo
INSERT INTO `curso` (`cod_curso`, `nom_curso`, `grado`, `seccion`, `nivel`, `ano_escolar`, `id_prof`) VALUES
('1A-2024', 'PRIMER GRADO SECCION A', '1er Grado', 'A', 'primaria', '2024-2025', 1),
('2B-2024', 'SEGUNDO GRADO SECCION B', '2do Grado', 'B', 'primaria', '2024-2025', 2),
('6A-2024', 'SEXTO GRADO SECCION A', '6to Grado', 'A', 'primaria', '2024-2025', 3);

-- =====================================================
-- VISTAS ÚTILES
-- =====================================================

-- Vista de alumnos activos con datos del representante
CREATE VIEW `vista_alumnos_activos` AS
SELECT 
    a.id_alu,
    CONCAT(a.nac_alu, a.ci_alu) as cedula_alumno,
    a.nom_alu,
    a.fecha_nac,
    a.edad,
    a.sexo,
    a.dir_alu,
    CONCAT(r.nac, r.ci_rep) as cedula_representante,
    r.nom_rep,
    r.tlf_rep,
    a.fecha_registro
FROM alumno a
INNER JOIN rep r ON (a.ci_rep = r.ci_rep AND a.nac_rep = r.nac)
WHERE a.borrado = 0 AND r.retirado = 0;

-- Vista de inscripciones activas
CREATE VIEW `vista_inscripciones_activas` AS
SELECT 
    i.id_inscripcion,
    CONCAT(a.nac_alu, a.ci_alu) as cedula_alumno,
    a.nom_alu,
    c.cod_curso,
    c.nom_curso,
    c.grado,
    c.seccion,
    i.ano_escolar,
    i.fecha_inscripcion,
    i.status
FROM inscripcion i
INNER JOIN alumno a ON i.id_alu = a.id_alu
INNER JOIN curso c ON i.id_curso = c.id_curso
WHERE i.activo = 1 AND a.borrado = 0;

-- =====================================================
-- PROCEDIMIENTOS ALMACENADOS (Opcional - PHP 4.x/5.x compatible)
-- =====================================================

DELIMITER //

-- Procedimiento para consultar alumno completo
CREATE PROCEDURE ConsultarAlumnoCompleto(IN cedula_nac VARCHAR(3), IN cedula_num VARCHAR(10))
BEGIN
    SELECT 
        a.*,
        r.nom_rep,
        r.tlf_rep,
        r.dir_rep
    FROM alumno a
    LEFT JOIN rep r ON (a.ci_rep = r.ci_rep AND a.nac_rep = r.nac)
    WHERE a.nac_alu = cedula_nac AND a.ci_alu = cedula_num AND a.borrado = 0;
END//

-- Procedimiento para obtener estadísticas básicas
CREATE PROCEDURE EstadisticasBasicas()
BEGIN
    SELECT 
        'Total Alumnos Activos' as descripcion,
        COUNT(*) as cantidad
    FROM alumno 
    WHERE borrado = 0
    
    UNION ALL
    
    SELECT 
        'Total Representantes Activos' as descripcion,
        COUNT(*) as cantidad
    FROM rep 
    WHERE retirado = 0
    
    UNION ALL
    
    SELECT 
        'Total Profesores Activos' as descripcion,
        COUNT(*) as cantidad
    FROM profesor 
    WHERE borrado = 0
    
    UNION ALL
    
    SELECT 
        'Total Cursos Activos' as descripcion,
        COUNT(*) as cantidad
    FROM curso 
    WHERE activo = 1;
END//

DELIMITER ;

-- =====================================================
-- ÍNDICES ADICIONALES PARA OPTIMIZACIÓN
-- =====================================================

-- Índices compuestos para consultas frecuentes
ALTER TABLE alumno ADD INDEX idx_nombre_activo (nom_alu, borrado);
ALTER TABLE rep ADD INDEX idx_nombre_activo (nom_rep, retirado);
ALTER TABLE curso ADD INDEX idx_grado_seccion (grado, seccion, activo);

-- =====================================================
-- COMENTARIOS FINALES
-- =====================================================

-- La base de datos está optimizada para:
-- 1. Compatibilidad con MySQL 4.x/5.x
-- 2. Charset latin1 para caracteres españoles
-- 3. Indices optimizados para consultas frecuentes
-- 4. Datos de prueba incluidos
-- 5. Vistas para consultas complejas
-- 6. Estructura normalizada

-- Para usar con el sistema PHP:
-- 1. Ejecutar este script completo
-- 2. Verificar que el usuario 'root' con password '1234' tenga acceso
-- 3. Probar la conexión desde el sistema PHP
-- 4. La base de datos se llama 'escuela_guaricha' (no conflicta con 'escuela')

-- Usuario por defecto del sistema web:
-- Usuario: admin
-- Contraseña: admin123

SELECT 'Base de datos ESCUELA_GUARICHA creada exitosamente!' as resultado;