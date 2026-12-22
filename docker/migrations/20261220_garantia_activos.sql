-- ============================================================================
-- Garantia general de activos fisicos.
-- Agrega casilla, duracion en meses y fecha de vencimiento calculada.
-- Idempotente y compatible con MySQL 8 / TiDB Cloud.
-- ============================================================================

SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS `schema_migrations` (
  `version` varchar(100) NOT NULL,
  `applied_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`version`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET @col_tiene_garantia := (
  SELECT COUNT(*)
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'inventario_fisico'
    AND COLUMN_NAME = 'tiene_garantia'
);
SET @sql_tiene_garantia := IF(
  @col_tiene_garantia = 0,
  'ALTER TABLE `inventario_fisico` ADD COLUMN `tiene_garantia` tinyint(1) NOT NULL DEFAULT ''0'' AFTER `vida_util_anos`',
  'SELECT 1'
);
PREPARE stmt_tiene_garantia FROM @sql_tiene_garantia;
EXECUTE stmt_tiene_garantia;
DEALLOCATE PREPARE stmt_tiene_garantia;

SET @col_garantia_meses := (
  SELECT COUNT(*)
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'inventario_fisico'
    AND COLUMN_NAME = 'garantia_meses'
);
SET @sql_garantia_meses := IF(
  @col_garantia_meses = 0,
  'ALTER TABLE `inventario_fisico` ADD COLUMN `garantia_meses` int DEFAULT NULL AFTER `tiene_garantia`',
  'SELECT 1'
);
PREPARE stmt_garantia_meses FROM @sql_garantia_meses;
EXECUTE stmt_garantia_meses;
DEALLOCATE PREPARE stmt_garantia_meses;

SET @col_garantia_fin := (
  SELECT COUNT(*)
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'inventario_fisico'
    AND COLUMN_NAME = 'garantia_fin'
);
SET @sql_garantia_fin := IF(
  @col_garantia_fin = 0,
  'ALTER TABLE `inventario_fisico` ADD COLUMN `garantia_fin` date DEFAULT NULL AFTER `garantia_meses`',
  'SELECT 1'
);
PREPARE stmt_garantia_fin FROM @sql_garantia_fin;
EXECUTE stmt_garantia_fin;
DEALLOCATE PREPARE stmt_garantia_fin;

SET @idx_garantia_fin := (
  SELECT COUNT(*)
  FROM information_schema.STATISTICS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'inventario_fisico'
    AND INDEX_NAME = 'idx_inventario_garantia_fin'
);
SET @sql_idx_garantia_fin := IF(
  @idx_garantia_fin = 0,
  'ALTER TABLE `inventario_fisico` ADD KEY `idx_inventario_garantia_fin` (`garantia_fin`)',
  'SELECT 1'
);
PREPARE stmt_idx_garantia_fin FROM @sql_idx_garantia_fin;
EXECUTE stmt_idx_garantia_fin;
DEALLOCATE PREPARE stmt_idx_garantia_fin;

INSERT INTO `schema_migrations` (`version`, `applied_at`)
SELECT '20261220_garantia_activos', NOW()
WHERE NOT EXISTS (
  SELECT 1 FROM `schema_migrations`
  WHERE `version` = '20261220_garantia_activos'
);
