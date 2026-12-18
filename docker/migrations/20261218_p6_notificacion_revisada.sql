-- ============================================================================
-- P6: estado de revision para notificaciones.
-- Las alertas criticas permanecen pendientes hasta marcarse como revisadas.
-- Idempotente y compatible con MySQL 8 / TiDB Cloud.
-- ============================================================================

SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS `schema_migrations` (
  `version` varchar(100) NOT NULL,
  `applied_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`version`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET @col_revisada := (
  SELECT COUNT(*)
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'notificacion'
    AND COLUMN_NAME = 'revisada'
);
SET @sql_revisada := IF(
  @col_revisada = 0,
  'ALTER TABLE `notificacion` ADD COLUMN `revisada` tinyint(1) NOT NULL DEFAULT ''0'' AFTER `leida`',
  'SELECT 1'
);
PREPARE stmt_revisada FROM @sql_revisada;
EXECUTE stmt_revisada;
DEALLOCATE PREPARE stmt_revisada;

SET @idx_revisada := (
  SELECT COUNT(*)
  FROM information_schema.STATISTICS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'notificacion'
    AND INDEX_NAME = 'idx_notificacion_revisada'
);
SET @sql_idx_revisada := IF(
  @idx_revisada = 0,
  'ALTER TABLE `notificacion` ADD KEY `idx_notificacion_revisada` (`revisada`)',
  'SELECT 1'
);
PREPARE stmt_idx_revisada FROM @sql_idx_revisada;
EXECUTE stmt_idx_revisada;
DEALLOCATE PREPARE stmt_idx_revisada;

-- Las notificaciones historicas ya leidas se consideran revisadas para no
-- convertirlas en pendientes nuevas al desplegar la funcionalidad.
UPDATE `notificacion`
SET `revisada` = 1
WHERE `leida` = 1
  AND `revisada` = 0
  AND NOT EXISTS (
    SELECT 1 FROM `schema_migrations`
    WHERE `version` = '20261218_p6_notificacion_revisada'
  );

INSERT INTO `schema_migrations` (`version`, `applied_at`)
SELECT '20261218_p6_notificacion_revisada', NOW()
WHERE NOT EXISTS (
  SELECT 1 FROM `schema_migrations`
  WHERE `version` = '20261218_p6_notificacion_revisada'
);
