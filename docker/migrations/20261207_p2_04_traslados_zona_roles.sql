-- ============================================================================
-- P2-04: la zona (sedes_zonas) forma parte de la ubicacion del activo.
-- P1-04: normalizacion final de los tres roles institucionales.
-- Idempotente: se puede ejecutar sobre una base existente sin duplicar datos.
-- ============================================================================

SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS `schema_migrations` (
  `version` varchar(100) NOT NULL,
  `applied_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`version`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------------
-- 1. Columnas de zona en el historial de traslados.
-- ---------------------------------------------------------------------------
SET @col_zona_origen = (
  SELECT COUNT(*) FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'traslados' AND COLUMN_NAME = 'id_zona_origen'
);
SET @sql_zona_origen = IF(
  @col_zona_origen = 0,
  'ALTER TABLE `traslados` ADD COLUMN `id_zona_origen` int DEFAULT NULL AFTER `id_area_origen`',
  'SELECT 1'
);
PREPARE stmt_zona_origen FROM @sql_zona_origen;
EXECUTE stmt_zona_origen;
DEALLOCATE PREPARE stmt_zona_origen;

SET @col_zona_destino = (
  SELECT COUNT(*) FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'traslados' AND COLUMN_NAME = 'id_zona_destino'
);
SET @sql_zona_destino = IF(
  @col_zona_destino = 0,
  'ALTER TABLE `traslados` ADD COLUMN `id_zona_destino` int DEFAULT NULL AFTER `id_area_destino`',
  'SELECT 1'
);
PREPARE stmt_zona_destino FROM @sql_zona_destino;
EXECUTE stmt_zona_destino;
DEALLOCATE PREPARE stmt_zona_destino;

SET @idx_zona_origen = (
  SELECT COUNT(*) FROM information_schema.STATISTICS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'traslados' AND INDEX_NAME = 'idx_traslado_zona_origen'
);
SET @sql_idx_zona_origen = IF(
  @idx_zona_origen = 0,
  'ALTER TABLE `traslados` ADD KEY `idx_traslado_zona_origen` (`id_zona_origen`)',
  'SELECT 1'
);
PREPARE stmt_idx_zona_origen FROM @sql_idx_zona_origen;
EXECUTE stmt_idx_zona_origen;
DEALLOCATE PREPARE stmt_idx_zona_origen;

SET @idx_zona_destino = (
  SELECT COUNT(*) FROM information_schema.STATISTICS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'traslados' AND INDEX_NAME = 'idx_traslado_zona_destino'
);
SET @sql_idx_zona_destino = IF(
  @idx_zona_destino = 0,
  'ALTER TABLE `traslados` ADD KEY `idx_traslado_zona_destino` (`id_zona_destino`)',
  'SELECT 1'
);
PREPARE stmt_idx_zona_destino FROM @sql_idx_zona_destino;
EXECUTE stmt_idx_zona_destino;
DEALLOCATE PREPARE stmt_idx_zona_destino;

-- ---------------------------------------------------------------------------
-- 2. Tres roles institucionales. "Recursos Humanos" queda como apoyo PQRS.
-- ---------------------------------------------------------------------------
UPDATE `roles`
SET `rol_nombre` = 'OPERARIO/DIGITADOR'
WHERE UPPER(TRIM(`rol_nombre`)) = 'OPERADOR LOGISTICO';

INSERT INTO `roles` (`rol_nombre`)
SELECT 'OPERARIO/DIGITADOR'
WHERE NOT EXISTS (SELECT 1 FROM `roles` WHERE UPPER(TRIM(`rol_nombre`)) = 'OPERARIO/DIGITADOR');

INSERT INTO `roles` (`rol_nombre`)
SELECT 'AUDITOR INSTITUCIONAL'
WHERE NOT EXISTS (SELECT 1 FROM `roles` WHERE UPPER(TRIM(`rol_nombre`)) = 'AUDITOR INSTITUCIONAL');

-- El rol "Ingeniero" no hace parte del modelo de tres roles. Si tuviera
-- usuarios, se reasignan al perfil operativo antes de retirarlo.
SET @rol_operario = (
  SELECT `rol_id` FROM `roles` WHERE UPPER(TRIM(`rol_nombre`)) = 'OPERARIO/DIGITADOR' LIMIT 1
);
SET @rol_ingeniero = (
  SELECT `rol_id` FROM `roles` WHERE UPPER(TRIM(`rol_nombre`)) = 'INGENIERO' LIMIT 1
);

UPDATE `usuarios`
SET `rol` = @rol_operario
WHERE @rol_operario IS NOT NULL AND `rol` = @rol_ingeniero;

DELETE rp FROM `rol_permiso` rp
JOIN `roles` r ON r.`rol_id` = rp.`rol_id`
WHERE UPPER(TRIM(r.`rol_nombre`)) = 'INGENIERO';

DELETE rn FROM `rol_notificacion` rn
JOIN `roles` r ON r.`rol_id` = rn.`rol_id`
WHERE UPPER(TRIM(r.`rol_nombre`)) = 'INGENIERO';

DELETE FROM `roles` WHERE UPPER(TRIM(`rol_nombre`)) = 'INGENIERO';

-- ---------------------------------------------------------------------------
-- 3. Matriz de permisos visible en Usuarios > Roles. El control real de rutas
--    vive en App\Security\Permisos; aqui solo se evita que la interfaz muestre
--    permisos que el rol no puede ejercer.
-- ---------------------------------------------------------------------------
DELETE rp FROM `rol_permiso` rp
JOIN `roles` r ON r.`rol_id` = rp.`rol_id`
WHERE UPPER(TRIM(r.`rol_nombre`)) IN (
  'OPERARIO/DIGITADOR', 'AUDITOR INSTITUCIONAL', 'RECURSOS HUMANOS'
);

INSERT IGNORE INTO `rol_permiso` (`rol_id`, `permiso_id`)
SELECT r.`rol_id`, p.`id`
FROM `roles` r
JOIN `permisos` p ON p.`id` IN (1,2,3,4,5,6,7)
WHERE UPPER(TRIM(r.`rol_nombre`)) = 'ADMINISTRADOR';

INSERT IGNORE INTO `rol_permiso` (`rol_id`, `permiso_id`)
SELECT r.`rol_id`, p.`id`
FROM `roles` r
JOIN `permisos` p ON p.`id` IN (1,2,3)
WHERE UPPER(TRIM(r.`rol_nombre`)) = 'OPERARIO/DIGITADOR';

INSERT IGNORE INTO `rol_permiso` (`rol_id`, `permiso_id`)
SELECT r.`rol_id`, p.`id`
FROM `roles` r
JOIN `permisos` p ON p.`id` IN (1,4,5)
WHERE UPPER(TRIM(r.`rol_nombre`)) = 'AUDITOR INSTITUCIONAL';

INSERT IGNORE INTO `rol_permiso` (`rol_id`, `permiso_id`)
SELECT r.`rol_id`, p.`id`
FROM `roles` r
JOIN `permisos` p ON p.`id` IN (1)
WHERE UPPER(TRIM(r.`rol_nombre`)) = 'RECURSOS HUMANOS';

-- ---------------------------------------------------------------------------
-- 4. Acciones usadas por la bitacora de auditoria.
-- ---------------------------------------------------------------------------
INSERT INTO `accion` (`nombre`)
SELECT 'INGRESAR' WHERE NOT EXISTS (SELECT 1 FROM `accion` WHERE `nombre` = 'INGRESAR');
INSERT INTO `accion` (`nombre`)
SELECT 'TRASLADAR' WHERE NOT EXISTS (SELECT 1 FROM `accion` WHERE `nombre` = 'TRASLADAR');

INSERT INTO `schema_migrations` (`version`, `applied_at`)
SELECT '20261207_p2_04_traslados_zona_roles', NOW()
WHERE NOT EXISTS (
  SELECT 1 FROM `schema_migrations` WHERE `version` = '20261207_p2_04_traslados_zona_roles'
);
