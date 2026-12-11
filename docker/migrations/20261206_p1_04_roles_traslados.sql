-- ============================================================================
-- P1-03 / P1-04 / P1-05 / P2-02 / P2-04: roles, traslados, Habeas Data
-- y correccion de estados.
-- Ejecutar UNA SOLA VEZ sobre una base existente (se protege con schema_migrations).
-- ============================================================================

SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS `schema_migrations` (
  `version` varchar(100) NOT NULL,
  `applied_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`version`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------------
-- 1. Correccion de codigos de estado cruzados.
--    estado_inventario: 4 = ALQUILER, 5 = PRESTAMO. El codigo antiguo los
--    asignaba al reves; se intercambian los datos existentes UNA vez.
-- ---------------------------------------------------------------------------
UPDATE `inventario_fisico`
SET `estado` = CASE `estado` WHEN 4 THEN 5 WHEN 5 THEN 4 ELSE `estado` END
WHERE `estado` IN (4, 5)
  AND NOT EXISTS (
    SELECT 1 FROM `schema_migrations` WHERE `version` = '20261206_p1_04_p2_04'
  );

-- El marcador se registra justo despues del intercambio para que una reejecucion
-- (por ejemplo, tras un fallo mas adelante en la migracion) no vuelva a invertir
-- los estados.
INSERT INTO `schema_migrations` (`version`, `applied_at`)
SELECT '20261206_p1_04_p2_04', NOW()
WHERE NOT EXISTS (
  SELECT 1 FROM `schema_migrations` WHERE `version` = '20261206_p1_04_p2_04'
);

-- ---------------------------------------------------------------------------
-- 2. Tres roles institucionales (P1-04)
--    ADMINISTRADOR, OPERARIO/DIGITADOR y AUDITOR INSTITUCIONAL.
--    'Recursos Humanos' se conserva solo para la bandeja PQRS.
-- ---------------------------------------------------------------------------
UPDATE `roles`
SET `rol_nombre` = 'OPERARIO/DIGITADOR'
WHERE TRIM(`rol_nombre`) = 'OPERADOR LOGISTICO';

INSERT INTO `roles` (`rol_nombre`)
SELECT 'AUDITOR INSTITUCIONAL'
WHERE NOT EXISTS (SELECT 1 FROM `roles` WHERE `rol_nombre` = 'AUDITOR INSTITUCIONAL');

-- El auditor recibe alertas y avisos de sistema.
INSERT IGNORE INTO `rol_notificacion` (`rol_id`, `tipo_notificacion_id`)
SELECT r.`rol_id`, t.`id`
FROM `roles` r
JOIN `tipo_notificacion` t ON t.`nombre_tipo` IN ('alerta', 'sistema')
WHERE r.`rol_nombre` = 'AUDITOR INSTITUCIONAL';

-- ---------------------------------------------------------------------------
-- 3. Nuevas acciones de bitacora
-- ---------------------------------------------------------------------------
INSERT INTO `accion` (`nombre`)
SELECT 'INGRESAR' WHERE NOT EXISTS (SELECT 1 FROM `accion` WHERE `nombre` = 'INGRESAR');
INSERT INTO `accion` (`nombre`)
SELECT 'TRASLADAR' WHERE NOT EXISTS (SELECT 1 FROM `accion` WHERE `nombre` = 'TRASLADAR');

-- ---------------------------------------------------------------------------
-- 4. Evidencia de autorizacion Habeas Data (Ley 1581 de 2012)
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `consentimientos_habeas` (
  `id` int NOT NULL AUTO_INCREMENT,
  `usuario_cedula` int NOT NULL,
  `version_aviso` varchar(20) NOT NULL,
  `aceptado_en` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ip` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_habeas_usuario` (`usuario_cedula`),
  CONSTRAINT `habeas_usuario_FK` FOREIGN KEY (`usuario_cedula`) REFERENCES `usuarios` (`usuario_cedula`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------------
-- 6. Traslados con motivo obligatorio (P2-04)
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `traslados` (
  `id_traslado` int NOT NULL AUTO_INCREMENT,
  `id_activo` int NOT NULL,
  `id_sede_origen` int DEFAULT NULL,
  `id_municipio_origen` int DEFAULT NULL,
  `id_piso_origen` int DEFAULT NULL,
  `id_area_origen` int DEFAULT NULL,
  `id_sede_destino` int DEFAULT NULL,
  `id_municipio_destino` int DEFAULT NULL,
  `id_piso_destino` int DEFAULT NULL,
  `id_area_destino` int DEFAULT NULL,
  `motivo` varchar(255) NOT NULL,
  `realizado_por` int NOT NULL,
  `fecha_traslado` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_traslado`),
  KEY `idx_traslado_activo` (`id_activo`),
  KEY `idx_traslado_usuario` (`realizado_por`),
  CONSTRAINT `traslados_activo_FK` FOREIGN KEY (`id_activo`) REFERENCES `inventario_fisico` (`id`),
  CONSTRAINT `traslados_usuario_FK` FOREIGN KEY (`realizado_por`) REFERENCES `usuarios` (`usuario_cedula`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------------
-- 8. Un periferico solo puede asociarse a un computador (P2-02, "sin duplicidad")
--    Antes del indice unico se depuran duplicados dejando el registro mas antiguo.
-- ---------------------------------------------------------------------------
DELETE ap1 FROM `activo_perifericos` ap1
JOIN `activo_perifericos` ap2
  ON ap1.`id_periferico` = ap2.`id_periferico` AND ap1.`id` > ap2.`id`;

SET @idx_per := (
  SELECT COUNT(*) FROM information_schema.STATISTICS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'activo_perifericos'
    AND INDEX_NAME = 'uq_periferico_unico'
);
SET @sql_per := IF(
  @idx_per = 0,
  'ALTER TABLE `activo_perifericos` ADD UNIQUE KEY `uq_periferico_unico` (`id_periferico`)',
  'SELECT 1'
);
PREPARE stmt_per FROM @sql_per;
EXECUTE stmt_per;
DEALLOCATE PREPARE stmt_per;

-- ---------------------------------------------------------------------------
-- 9. Escaner: tamano maximo de papel pasa a seleccion multiple (seccion 2.2)
-- ---------------------------------------------------------------------------
UPDATE `atributos`
SET `tipo_dato` = 'opcion_multiple'
WHERE `slug` = 'tamano_max_papel';