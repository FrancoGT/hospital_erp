-- Esquema y datos iniciales de hospital_erp (base: apihospital).
-- Docker lo importa automáticamente solo al crear el volumen de MySQL.
-- Las contraseñas de users están en MD5 (heredado de CI3); el login las
-- migra a password_hash() en el primer inicio de sesión correcto.

-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Versión del servidor:         5.7.33 - MySQL Community Server (GPL)
-- SO del servidor:              Win64
-- HeidiSQL Versión:             11.2.0.6213
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Volcando estructura de base de datos para apihospital

-- Volcando estructura para tabla apihospital.areas
CREATE TABLE IF NOT EXISTS `areas` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `status` tinyint(4) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla apihospital.areas: ~2 rows (aproximadamente)
/*!40000 ALTER TABLE `areas` DISABLE KEYS */;
INSERT INTO `areas` (`id`, `nombre`, `created_at`, `updated_at`, `status`) VALUES
	(1, 'Terapia Intensiva', '2021-12-15 18:05:13', NULL, 1),
	(2, 'Urgencias', '2021-12-15 18:05:25', NULL, 1);
/*!40000 ALTER TABLE `areas` ENABLE KEYS */;

-- Volcando estructura para tabla apihospital.departamentos
CREATE TABLE IF NOT EXISTS `departamentos` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `status` tinyint(4) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla apihospital.departamentos: ~3 rows (aproximadamente)
/*!40000 ALTER TABLE `departamentos` DISABLE KEYS */;
INSERT INTO `departamentos` (`id`, `nombre`, `created_at`, `updated_at`, `status`) VALUES
	(1, 'Pediatría', '2021-12-15 18:06:21', NULL, 1),
	(2, 'Farmacia', '2021-12-15 18:08:14', NULL, 1),
	(3, 'Cirugía', '2021-12-15 18:08:30', NULL, 1);
/*!40000 ALTER TABLE `departamentos` ENABLE KEYS */;

-- Volcando estructura para tabla apihospital.failed_jobs
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla apihospital.failed_jobs: ~0 rows (aproximadamente)
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;

-- Volcando estructura para tabla apihospital.genero
CREATE TABLE IF NOT EXISTS `genero` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `status` tinyint(4) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla apihospital.genero: ~2 rows (aproximadamente)
/*!40000 ALTER TABLE `genero` DISABLE KEYS */;
INSERT INTO `genero` (`id`, `nombre`, `created_at`, `updated_at`, `status`) VALUES
	(1, 'Masculino', '2021-12-15 12:20:17', NULL, 1),
	(2, 'Femenino', '2021-12-15 12:20:42', NULL, 1);
/*!40000 ALTER TABLE `genero` ENABLE KEYS */;

-- Volcando estructura para procedimiento apihospital.get_areas
DELIMITER //
CREATE PROCEDURE `get_areas`()
BEGIN
	SELECT * FROM areas WHERE status=1;
END//
DELIMITER ;

-- Volcando estructura para procedimiento apihospital.get_departamentos
DELIMITER //
CREATE PROCEDURE `get_departamentos`()
BEGIN
	SELECT * FROM departamentos WHERE status=1;
END//
DELIMITER ;

-- Volcando estructura para procedimiento apihospital.get_generos
DELIMITER //
CREATE PROCEDURE `get_generos`()
BEGIN
	SELECT * FROM genero WHERE status=1;
END//
DELIMITER ;

-- Volcando estructura para procedimiento apihospital.get_grupos_sanguineos
DELIMITER //
CREATE PROCEDURE `get_grupos_sanguineos`()
BEGIN
	SELECT * FROM grupos_sanguineos WHERE status=1;
END//
DELIMITER ;

-- Volcando estructura para procedimiento apihospital.get_tipos_documento
DELIMITER //
CREATE PROCEDURE `get_tipos_documento`()
BEGIN
	SELECT * FROM tipos_documento WHERE status=1;
END//
DELIMITER ;

-- Volcando estructura para procedimiento apihospital.get_trabajadores
DELIMITER //
CREATE PROCEDURE `get_trabajadores`()
BEGIN
	SELECT * FROM trabajador_personal WHERE status=1;
END//
DELIMITER ;

-- Volcando estructura para procedimiento apihospital.get_trabajador_by_id
DELIMITER //
CREATE PROCEDURE `get_trabajador_by_id`(id_trabajador BIGINT)
BEGIN
	SELECT * FROM trabajador_personal WHERE id = id_trabajador LIMIT 1;
END//
DELIMITER ;

-- Volcando estructura para procedimiento apihospital.get_turnos_asistenciales_by_id
DELIMITER //
CREATE PROCEDURE `get_turnos_asistenciales_by_id`(id_trabajador BIGINT)
BEGIN
	SELECT * FROM turno AS tu INNER JOIN turno_asistencial AS tua ON tu.id=tua.turno_id WHERE tu.trabajador_id=id_trabajador AND tu.status=1;
END//
DELIMITER ;

-- Volcando estructura para procedimiento apihospital.get_turno_asistencial_by_id
DELIMITER //
CREATE PROCEDURE `get_turno_asistencial_by_id`(id_turno BIGINT)
BEGIN
	SELECT * FROM turno AS t INNER JOIN turno_asistencial ta ON t.id=ta.turno_id WHERE t.id=id_turno;
END//
DELIMITER ;

-- Volcando estructura para tabla apihospital.grupos_sanguineos
CREATE TABLE IF NOT EXISTS `grupos_sanguineos` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `status` tinyint(4) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla apihospital.grupos_sanguineos: ~3 rows (aproximadamente)
/*!40000 ALTER TABLE `grupos_sanguineos` DISABLE KEYS */;
INSERT INTO `grupos_sanguineos` (`id`, `nombre`, `created_at`, `updated_at`, `status`) VALUES
	(1, 'A', '2021-12-15 18:10:28', NULL, 1),
	(2, 'B', '2021-12-15 18:10:38', NULL, 1),
	(3, 'AB', '2021-12-15 18:10:58', NULL, 1);
/*!40000 ALTER TABLE `grupos_sanguineos` ENABLE KEYS */;

-- Volcando estructura para tabla apihospital.migrations
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla apihospital.migrations: ~11 rows (aproximadamente)
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
	(1, '2014_10_12_000000_create_users_table', 1),
	(2, '2014_10_12_100000_create_password_resets_table', 1),
	(3, '2019_08_19_000000_create_failed_jobs_table', 1),
	(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
	(5, '2021_12_09_165444_areas', 1),
	(6, '2021_12_09_170541_grupos_sanguineos', 1),
	(7, '2021_12_09_170605_tipos_documento', 1),
	(8, '2021_12_09_170716_genero', 1),
	(9, '2021_12_09_170924_departamentos', 1),
	(10, '2021_12_16_233359_trabajador_personal', 1),
	(11, '2022_01_05_143314_turno_maestro', 1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;

-- Volcando estructura para tabla apihospital.password_resets
CREATE TABLE IF NOT EXISTS `password_resets` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  KEY `password_resets_email_index` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla apihospital.password_resets: ~0 rows (aproximadamente)
/*!40000 ALTER TABLE `password_resets` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_resets` ENABLE KEYS */;

-- Volcando estructura para tabla apihospital.personal_access_tokens
CREATE TABLE IF NOT EXISTS `personal_access_tokens` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint(20) unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla apihospital.personal_access_tokens: ~0 rows (aproximadamente)
/*!40000 ALTER TABLE `personal_access_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `personal_access_tokens` ENABLE KEYS */;

-- Volcando estructura para tabla apihospital.role
CREATE TABLE IF NOT EXISTS `role` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `status` tinyint(4) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla apihospital.role: ~4 rows (aproximadamente)
/*!40000 ALTER TABLE `role` DISABLE KEYS */;
INSERT INTO `role` (`id`, `nombre`, `created_at`, `updated_at`, `status`) VALUES
	(1, 'Administrador', '2021-12-15 18:14:16', NULL, 1),
	(2, 'Secretaria', '2021-12-15 18:14:35', NULL, 1),
	(3, 'Maestro', '2021-12-15 18:15:35', NULL, 1),
	(4, 'Trabajador', '2021-12-15 18:15:48', NULL, 1);
/*!40000 ALTER TABLE `role` ENABLE KEYS */;

-- Volcando estructura para tabla apihospital.tipos_documento
CREATE TABLE IF NOT EXISTS `tipos_documento` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `status` tinyint(4) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla apihospital.tipos_documento: ~2 rows (aproximadamente)
/*!40000 ALTER TABLE `tipos_documento` DISABLE KEYS */;
INSERT INTO `tipos_documento` (`id`, `nombre`, `created_at`, `updated_at`, `status`) VALUES
	(1, 'DNI', '2021-12-15 17:53:25', NULL, 1),
	(2, 'Carnet de Extranjería', '2021-12-15 17:56:38', NULL, 1);
/*!40000 ALTER TABLE `tipos_documento` ENABLE KEYS */;

-- Volcando estructura para tabla apihospital.trabajador_personal
CREATE TABLE IF NOT EXISTS `trabajador_personal` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `codigo_persona` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nro_documento` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipo_documento` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombres` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `apellido_paterno` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `apellido_materno` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sexo` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `fecha_nacimiento` date NOT NULL,
  `fecha_ingreso` date NOT NULL,
  `grupo_sanguineo` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `estado_civil` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `departamento` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `provincia` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `celular` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telefono_referencia` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipo_programacion` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `regimen` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `cargo` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `actividad` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `componente` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `departamento_laboral` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `area` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nivel_remunativo` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `condicion_laboral` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipo_laboral` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jefe_guardia` tinyint(4) NOT NULL,
  `especialista` tinyint(4) NOT NULL,
  `remuneracion` double(8,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `status` tinyint(4) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `trabajador_personal_codigo_persona_unique` (`codigo_persona`),
  UNIQUE KEY `trabajador_personal_nro_documento_unique` (`nro_documento`),
  UNIQUE KEY `trabajador_personal_email_unique` (`email`),
  UNIQUE KEY `trabajador_personal_celular_unique` (`celular`),
  UNIQUE KEY `trabajador_personal_telefono_referencia_unique` (`telefono_referencia`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla apihospital.trabajador_personal: ~7 rows (aproximadamente)
/*!40000 ALTER TABLE `trabajador_personal` DISABLE KEYS */;
INSERT INTO `trabajador_personal` (`id`, `codigo_persona`, `nro_documento`, `tipo_documento`, `nombres`, `apellido_paterno`, `apellido_materno`, `foto`, `sexo`, `fecha_nacimiento`, `fecha_ingreso`, `grupo_sanguineo`, `estado_civil`, `departamento`, `provincia`, `email`, `celular`, `telefono_referencia`, `tipo_programacion`, `regimen`, `cargo`, `actividad`, `componente`, `departamento_laboral`, `area`, `nivel_remunativo`, `condicion_laboral`, `tipo_laboral`, `jefe_guardia`, `especialista`, `remuneracion`, `created_at`, `updated_at`, `status`) VALUES
	(1, '1123', '134324', 'DNI', 'Tomas', 'Golcolea', 'Martinez', '', 'Masculino', '1994-09-24', '2021-12-15', 'A', 'Soltero', 'Arequipa', 'Arequipa', 'tomas.golcolea@ucsm.edu.pe', '98799', '4654645', 'RACIONAMIENTO', 'AFP', 'TECNICO EN ESTADISTICA I', 'GESTION ADMINISTRATIVA', 'GESTION ADMINISTRATIVA', 'UNIDAD DE ESTADISTICA E INFOR', 'UNIDAD DE ESTADISTICA E INFOR', 'SERVIDOR TECNICO TF', 'CONTRATOS TECNICOS/AUXILARES', 'ADMINISTRATIVOS 276', 0, 0, 2063.00, '2021-12-15 12:20:17', NULL, 1),
	(2, '200', '4534456', 'DNI', 'Roberta', 'Pardo', 'Rey', '', 'Femenino', '1999-12-09', '2021-12-02', 'A', 'Soltero', 'Arequipa', 'Arequipa', 'dgdfgdfg@ucsm.edu.pe', '78678768768', '768678', 'GUARDIAS', 'AFP', 'TECNICO EN ESTADISTICA I', 'GESTION ADMINISTRATIVA', 'GESTION ADMINISTRATIVA', 'UNIDAD DE ESTADISTICA E INFOR', 'UNIDAD DE ESTADISTICA E INFOR', 'SERVIDOR TECNICO TF', 'CONTRATOS TECNICOS/AUXILARES', 'ADMINISTRATIVOS 276', 0, 0, 600.00, '2021-12-17 03:11:16', NULL, 1),
	(3, '300', '4554654', 'DNI', 'Diego', 'Bustamante', 'Riveros', '', 'Masculino', '2021-12-02', '2021-12-02', 'B', 'Soltero', 'Arequipa', 'Arequipa', 'diego.bu@ucsm.edu.pe', '6756765776', '7867878', 'RETENES', 'AFP', 'TECNICO EN ESTADISTICA I', 'GESTION ADMINISTRATIVA', 'GESTION ADMINISTRATIVA', 'UNIDAD DE ESTADISTICA E INFOR', 'UNIDAD DE ESTADISTICA E INFOR', 'SERVIDOR TECNICO TF', 'CONTRATOS TECNICOS/AUXILARES', 'ADMINISTRATIVOS 276', 0, 0, 800.00, '2021-12-17 03:19:57', NULL, 1),
	(4, '4000', '3645646', 'DNI', 'Miguel', 'Arango', 'Acebes', '', 'Masculino', '1993-12-18', '2021-11-24', 'A', 'Soltero', 'Arequipa', 'Arequipa', 'miguel.f@ucsm.edu.pe', '3434546546546', '6456546', 'GUARDIAS', 'AFP', 'TECNICO EN ESTADISTICA I', 'GESTION ADMINISTRATIVA', 'GESTION ADMINISTRATIVA', 'UNIDAD DE ESTADISTICA E INFOR', 'UNIDAD DE ESTADISTICA E INFOR', 'SERVIDOR TECNICO TF', 'CONTRATOS TECNICOS/AUXILARES', 'ADMINISTRATIVOS 276', 0, 0, 800.00, '2021-12-17 03:23:21', NULL, 1),
	(5, '46456456', '378778567', 'DNI', 'Nikol', 'Lazarte', 'Diaz', '', 'Femenino', '1999-12-15', '2021-12-14', 'A', 'Soltero', 'Arequipa', 'Arequipa', 'nikol@ucsm.edu.pe', '89789789789', '6456767', 'RETENES', 'AFP', 'TECNICO EN ESTADISTICA I', 'GESTION ADMINISTRATIVA', 'GESTION ADMINISTRATIVA', 'UNIDAD DE ESTADISTICA E INFOR', 'UNIDAD DE ESTADISTICA E INFOR', 'SERVIDOR TECNICO TF', 'CONTRATOS TECNICOS/AUXILARES', 'ADMINISTRATIVOS 276', 0, 0, 900.00, '2021-12-22 02:09:11', NULL, 1),
	(6, '146777', '70459493', 'DNI', 'Gianella Nahomi', 'Alvarez', 'Tinajeros', '', 'Femenino', '1999-08-11', '2021-12-02', 'A', 'Soltero', 'Arequipa', 'Arequipa', 'giane.alvarez@ucsm.edu.pe', '935 425 812', '343534543', 'GUARDIAS', 'AFP', 'TECNICO EN ESTADISTICA I', 'GESTION ADMINISTRATIVA', 'GESTION ADMINISTRATIVA', 'UNIDAD DE ESTADISTICA E INFOR', 'UNIDAD DE ESTADISTICA E INFOR', 'SERVIDOR TECNICO TF', 'CONTRATOS TECNICOS/AUXILARES', 'ADMINISTRATIVOS 276', 0, 0, 500.00, '2021-12-22 02:13:36', NULL, 1),
	(7, '4546546', '224546456', 'DNI', 'Jonathan', 'Caipo', 'Huacasi', '', 'Masculino', '1994-11-29', '2021-12-14', 'B', 'Soltero', 'Arequipa', 'Arequipa', 'jonatham.c@ucsm.edu.pe', '934 723 980', '7867867867', 'GUARDIAS', 'AFP', 'TECNICO EN ESTADISTICA I', 'GESTION ADMINISTRATIVA', 'GESTION ADMINISTRATIVA', 'UNIDAD DE ESTADISTICA E INFOR', 'UNIDAD DE ESTADISTICA E INFOR', 'SERVIDOR TECNICO TF', 'CONTRATOS TECNICOS/AUXILARES', 'ADMINISTRATIVOS 276', 0, 0, 800.00, '2021-12-22 02:16:14', NULL, 1);
/*!40000 ALTER TABLE `trabajador_personal` ENABLE KEYS */;

-- Volcando estructura para tabla apihospital.turno
CREATE TABLE IF NOT EXISTS `turno` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `descripcion_turno` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `dia_turno` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `trabajador_id` bigint(20) unsigned NOT NULL,
  `status` tinyint(4) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `turno_trabajador_id_foreign` (`trabajador_id`),
  CONSTRAINT `turno_trabajador_id_foreign` FOREIGN KEY (`trabajador_id`) REFERENCES `trabajador_personal` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla apihospital.turno: ~0 rows (aproximadamente)
/*!40000 ALTER TABLE `turno` DISABLE KEYS */;
/*!40000 ALTER TABLE `turno` ENABLE KEYS */;

-- Volcando estructura para tabla apihospital.turno_administrativo
CREATE TABLE IF NOT EXISTS `turno_administrativo` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `manania` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jefe` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `turno_id` bigint(20) unsigned NOT NULL,
  `status` tinyint(4) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `turno_administrativo_turno_id_foreign` (`turno_id`),
  CONSTRAINT `turno_administrativo_turno_id_foreign` FOREIGN KEY (`turno_id`) REFERENCES `turno` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla apihospital.turno_administrativo: ~0 rows (aproximadamente)
/*!40000 ALTER TABLE `turno_administrativo` DISABLE KEYS */;
/*!40000 ALTER TABLE `turno_administrativo` ENABLE KEYS */;

-- Volcando estructura para tabla apihospital.turno_asistencial
CREATE TABLE IF NOT EXISTS `turno_asistencial` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `hora_entrada` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `hora_salida` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `info_horario` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipo` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `turno_id` bigint(20) unsigned NOT NULL,
  `status` tinyint(4) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `turno_asistencial_turno_id_foreign` (`turno_id`),
  CONSTRAINT `turno_asistencial_turno_id_foreign` FOREIGN KEY (`turno_id`) REFERENCES `turno` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla apihospital.turno_asistencial: ~0 rows (aproximadamente)
/*!40000 ALTER TABLE `turno_asistencial` DISABLE KEYS */;
/*!40000 ALTER TABLE `turno_asistencial` ENABLE KEYS */;

-- Volcando estructura para tabla apihospital.turno_maestro
CREATE TABLE IF NOT EXISTS `turno_maestro` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `info_horario` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `horario1` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `horario2` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `tipo` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` tinyint(4) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla apihospital.turno_maestro: ~0 rows (aproximadamente)
/*!40000 ALTER TABLE `turno_maestro` DISABLE KEYS */;
INSERT INTO `turno_maestro` (`id`, `info_horario`, `horario1`, `horario2`, `created_at`, `updated_at`, `tipo`, `status`) VALUES
	(1, '7:00 - 13:00', '7:00 - 13:00', 'No tiene', '2022-01-05 19:43:41', NULL, 'M', 1);
/*!40000 ALTER TABLE `turno_maestro` ENABLE KEYS */;

-- Volcando estructura para tabla apihospital.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `username` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `fullname` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `firstname` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lastname` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `role_id` bigint(20) unsigned NOT NULL,
  `status` tinyint(4) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_role_id_foreign` (`role_id`),
  CONSTRAINT `users_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `role` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla apihospital.users: ~2 rows (aproximadamente)
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` (`id`, `username`, `fullname`, `firstname`, `lastname`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role_id`, `status`) VALUES
	(1, 'admin', 'Steve Rojas', 'Steve', 'Rojas', 'steve.rojas@ucsm.edu.pe', NULL, '21232f297a57a5a743894a0e4a801fc3', NULL, '2021-12-15 18:37:43', NULL, 1, 1),
	(2, 'secret', 'Nicole Torres', 'Nicole', 'Torres', 'nicoltp@ucsm.edu.pe', NULL, '21232f297a57a5a743894a0e4a801fc3', NULL, '2022-01-05 10:33:49', NULL, 2, 1);
/*!40000 ALTER TABLE `users` ENABLE KEYS */;

/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
