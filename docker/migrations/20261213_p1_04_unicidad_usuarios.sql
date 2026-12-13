-- ============================================================================
-- P1-04: unicidad de correo electronico y nombre de usuario.
--
-- Compatible con MySQL 8 y TiDB Cloud. No usa procedimientos almacenados,
-- DELIMITER ni SIGNAL, porque TiDB Cloud no soporta stored procedures.
--
-- Estrategia:
--   1. Normaliza espacios.
--   2. Valida duplicados insertandolos en tablas con indices unicos. Si hay
--      duplicados, el INSERT falla y el nombre de la tabla indica el problema.
--   3. Crea los indices unicos solo si no existen (PREPARE dinamico).
--
-- Idempotente: se puede ejecutar varias veces.
-- ============================================================================

SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS `schema_migrations` (
  `version` varchar(100) NOT NULL,
  `applied_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`version`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------------
-- 1. Normalizar espacios antes de validar.
-- ---------------------------------------------------------------------------
UPDATE `usuarios` SET `correo` = TRIM(`correo`);
UPDATE `credenciales_ingreso` SET `nombre_usuario` = TRIM(`nombre_usuario`);

-- ---------------------------------------------------------------------------
-- 2. Validar duplicados. Si algun INSERT falla con "Duplicate entry",
--    revisar la tabla p104_error_* que aparece en el mensaje.
-- ---------------------------------------------------------------------------
DROP TABLE IF EXISTS `p104_error_correos_duplicados`;
CREATE TABLE `p104_error_correos_duplicados` (
  `correo` varchar(250) NOT NULL,
  UNIQUE KEY `uq_p104_correo_duplicado` (`correo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `p104_error_correos_duplicados` (`correo`)
SELECT `correo` FROM `usuarios`;

DROP TABLE `p104_error_correos_duplicados`;

DROP TABLE IF EXISTS `p104_error_usuarios_duplicados`;
CREATE TABLE `p104_error_usuarios_duplicados` (
  `nombre_usuario` varchar(100) NOT NULL,
  UNIQUE KEY `uq_p104_usuario_duplicado` (`nombre_usuario`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `p104_error_usuarios_duplicados` (`nombre_usuario`)
SELECT `nombre_usuario` FROM `credenciales_ingreso`;

DROP TABLE `p104_error_usuarios_duplicados`;

DROP TABLE IF EXISTS `p104_error_credenciales_duplicadas`;
CREATE TABLE `p104_error_credenciales_duplicadas` (
  `usuario_cedula` int NOT NULL,
  UNIQUE KEY `uq_p104_credencial_duplicada` (`usuario_cedula`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `p104_error_credenciales_duplicadas` (`usuario_cedula`)
SELECT `usuario_cedula` FROM `credenciales_ingreso`;

DROP TABLE `p104_error_credenciales_duplicadas`;

-- ---------------------------------------------------------------------------
-- 3. Crear indices unicos solo si no existen.
--    TiDB y MySQL aceptan PREPARE/EXECUTE para estas sentencias.
-- ---------------------------------------------------------------------------
SET @idx_correo = (
  SELECT COUNT(*) FROM information_schema.STATISTICS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'usuarios'
    AND INDEX_NAME = 'uq_usuarios_correo'
);
SET @sql_correo = IF(
  @idx_correo = 0,
  'ALTER TABLE `usuarios` ADD UNIQUE KEY `uq_usuarios_correo` (`correo`)',
  'SELECT 1'
);
PREPARE stmt_correo FROM @sql_correo;
EXECUTE stmt_correo;
DEALLOCATE PREPARE stmt_correo;

SET @idx_usuario = (
  SELECT COUNT(*) FROM information_schema.STATISTICS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'credenciales_ingreso'
    AND INDEX_NAME = 'uq_credenciales_usuario'
);
SET @sql_usuario = IF(
  @idx_usuario = 0,
  'ALTER TABLE `credenciales_ingreso` ADD UNIQUE KEY `uq_credenciales_usuario` (`nombre_usuario`)',
  'SELECT 1'
);
PREPARE stmt_usuario FROM @sql_usuario;
EXECUTE stmt_usuario;
DEALLOCATE PREPARE stmt_usuario;

SET @idx_credencial = (
  SELECT COUNT(*) FROM information_schema.STATISTICS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'credenciales_ingreso'
    AND INDEX_NAME = 'uq_credenciales_usuario_cedula'
);
SET @sql_credencial = IF(
  @idx_credencial = 0,
  'ALTER TABLE `credenciales_ingreso` ADD UNIQUE KEY `uq_credenciales_usuario_cedula` (`usuario_cedula`)',
  'SELECT 1'
);
PREPARE stmt_credencial FROM @sql_credencial;
EXECUTE stmt_credencial;
DEALLOCATE PREPARE stmt_credencial;

INSERT INTO `schema_migrations` (`version`, `applied_at`)
SELECT '20261213_p1_04_unicidad_usuarios', NOW()
WHERE NOT EXISTS (
  SELECT 1 FROM `schema_migrations` WHERE `version` = '20261213_p1_04_unicidad_usuarios'
);
