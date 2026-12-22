-- ============================================================================
-- Registro directo de perifericos y desvinculacion con motivo.
-- Los perifericos dejan de ser obligatoriamente activos existentes: se
-- capturan tipo, serial, modelo y marca en activo_perifericos. La
-- desvinculacion conserva el registro con fecha y motivo.
-- Idempotente y compatible con MySQL 8 / TiDB Cloud.
-- ============================================================================

SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS `schema_migrations` (
  `version` varchar(100) NOT NULL,
  `applied_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`version`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- El periferico ya no requiere apuntar a otro activo fisico.
ALTER TABLE `activo_perifericos`
  MODIFY COLUMN `id_periferico` int DEFAULT NULL;

SET @col_per_tipo := (
  SELECT COUNT(*)
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'activo_perifericos'
    AND COLUMN_NAME = 'tipo'
);
SET @sql_per_tipo := IF(
  @col_per_tipo = 0,
  'ALTER TABLE `activo_perifericos` ADD COLUMN `tipo` varchar(100) DEFAULT NULL AFTER `id_periferico`',
  'SELECT 1'
);
PREPARE stmt_per_tipo FROM @sql_per_tipo;
EXECUTE stmt_per_tipo;
DEALLOCATE PREPARE stmt_per_tipo;

SET @col_per_serial := (
  SELECT COUNT(*)
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'activo_perifericos'
    AND COLUMN_NAME = 'serial'
);
SET @sql_per_serial := IF(
  @col_per_serial = 0,
  'ALTER TABLE `activo_perifericos` ADD COLUMN `serial` varchar(100) DEFAULT NULL AFTER `tipo`',
  'SELECT 1'
);
PREPARE stmt_per_serial FROM @sql_per_serial;
EXECUTE stmt_per_serial;
DEALLOCATE PREPARE stmt_per_serial;

SET @col_per_modelo := (
  SELECT COUNT(*)
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'activo_perifericos'
    AND COLUMN_NAME = 'modelo'
);
SET @sql_per_modelo := IF(
  @col_per_modelo = 0,
  'ALTER TABLE `activo_perifericos` ADD COLUMN `modelo` varchar(150) DEFAULT NULL AFTER `serial`',
  'SELECT 1'
);
PREPARE stmt_per_modelo FROM @sql_per_modelo;
EXECUTE stmt_per_modelo;
DEALLOCATE PREPARE stmt_per_modelo;

SET @col_per_marca := (
  SELECT COUNT(*)
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'activo_perifericos'
    AND COLUMN_NAME = 'marca'
);
SET @sql_per_marca := IF(
  @col_per_marca = 0,
  'ALTER TABLE `activo_perifericos` ADD COLUMN `marca` varchar(100) DEFAULT NULL AFTER `modelo`',
  'SELECT 1'
);
PREPARE stmt_per_marca FROM @sql_per_marca;
EXECUTE stmt_per_marca;
DEALLOCATE PREPARE stmt_per_marca;

SET @col_per_fecha := (
  SELECT COUNT(*)
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'activo_perifericos'
    AND COLUMN_NAME = 'fecha_registro'
);
SET @sql_per_fecha := IF(
  @col_per_fecha = 0,
  'ALTER TABLE `activo_perifericos` ADD COLUMN `fecha_registro` datetime DEFAULT NULL AFTER `marca`',
  'SELECT 1'
);
PREPARE stmt_per_fecha FROM @sql_per_fecha;
EXECUTE stmt_per_fecha;
DEALLOCATE PREPARE stmt_per_fecha;

SET @col_per_desv := (
  SELECT COUNT(*)
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'activo_perifericos'
    AND COLUMN_NAME = 'desvinculado_en'
);
SET @sql_per_desv := IF(
  @col_per_desv = 0,
  'ALTER TABLE `activo_perifericos` ADD COLUMN `desvinculado_en` datetime DEFAULT NULL AFTER `fecha_registro`',
  'SELECT 1'
);
PREPARE stmt_per_desv FROM @sql_per_desv;
EXECUTE stmt_per_desv;
DEALLOCATE PREPARE stmt_per_desv;

SET @col_per_motivo := (
  SELECT COUNT(*)
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'activo_perifericos'
    AND COLUMN_NAME = 'motivo_desvinculacion'
);
SET @sql_per_motivo := IF(
  @col_per_motivo = 0,
  'ALTER TABLE `activo_perifericos` ADD COLUMN `motivo_desvinculacion` varchar(255) DEFAULT NULL AFTER `desvinculado_en`',
  'SELECT 1'
);
PREPARE stmt_per_motivo FROM @sql_per_motivo;
EXECUTE stmt_per_motivo;
DEALLOCATE PREPARE stmt_per_motivo;

SET @idx_per_activo := (
  SELECT COUNT(*)
  FROM information_schema.STATISTICS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'activo_perifericos'
    AND INDEX_NAME = 'idx_perifericos_activo'
);
SET @sql_per_activo := IF(
  @idx_per_activo = 0,
  'ALTER TABLE `activo_perifericos` ADD KEY `idx_perifericos_activo` (`id_activo`)',
  'SELECT 1'
);
PREPARE stmt_per_activo FROM @sql_per_activo;
EXECUTE stmt_per_activo;
DEALLOCATE PREPARE stmt_per_activo;

SET @idx_per_desv := (
  SELECT COUNT(*)
  FROM information_schema.STATISTICS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'activo_perifericos'
    AND INDEX_NAME = 'idx_perifericos_desvinculado'
);
SET @sql_per_desv := IF(
  @idx_per_desv = 0,
  'ALTER TABLE `activo_perifericos` ADD KEY `idx_perifericos_desvinculado` (`desvinculado_en`)',
  'SELECT 1'
);
PREPARE stmt_per_desv FROM @sql_per_desv;
EXECUTE stmt_per_desv;
DEALLOCATE PREPARE stmt_per_desv;

INSERT INTO `schema_migrations` (`version`, `applied_at`)
SELECT '20261220_perifericos_registro', NOW()
WHERE NOT EXISTS (
  SELECT 1 FROM `schema_migrations`
  WHERE `version` = '20261220_perifericos_registro'
);
