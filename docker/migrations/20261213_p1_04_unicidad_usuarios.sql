-- ============================================================================
-- P1-04: unicidad de correo electronico y nombre de usuario.
--
-- La aplicacion valida estos campos antes de guardar, pero la base tambien
-- debe impedir duplicados. Si existen datos duplicados, la migracion se
-- detiene con un mensaje claro para depurarlos antes de continuar.
-- Idempotente: se puede ejecutar varias veces.
-- ============================================================================

SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS `schema_migrations` (
  `version` varchar(100) NOT NULL,
  `applied_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`version`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Normalizar espacios antes de validar. El indice unico no ignora espacios.
UPDATE `usuarios` SET `correo` = TRIM(`correo`);
UPDATE `credenciales_ingreso` SET `nombre_usuario` = TRIM(`nombre_usuario`);

DROP PROCEDURE IF EXISTS `p104_validar_unicidad_usuarios`;

DELIMITER $$
CREATE PROCEDURE `p104_validar_unicidad_usuarios`()
BEGIN
  DECLARE v_correo_vacios INT DEFAULT 0;
  DECLARE v_usuario_vacios INT DEFAULT 0;
  DECLARE v_correo_dup INT DEFAULT 0;
  DECLARE v_usuario_dup INT DEFAULT 0;
  DECLARE v_credencial_dup INT DEFAULT 0;

  SELECT COUNT(*) INTO v_correo_vacios
  FROM `usuarios` WHERE `correo` = '';

  SELECT COUNT(*) INTO v_usuario_vacios
  FROM `credenciales_ingreso` WHERE `nombre_usuario` = '';

  SELECT COUNT(*) INTO v_correo_dup
  FROM (
    SELECT `correo` FROM `usuarios`
    GROUP BY `correo` HAVING COUNT(*) > 1
  ) d;

  SELECT COUNT(*) INTO v_usuario_dup
  FROM (
    SELECT `nombre_usuario` FROM `credenciales_ingreso`
    GROUP BY `nombre_usuario` HAVING COUNT(*) > 1
  ) d;

  SELECT COUNT(*) INTO v_credencial_dup
  FROM (
    SELECT `usuario_cedula` FROM `credenciales_ingreso`
    GROUP BY `usuario_cedula` HAVING COUNT(*) > 1
  ) d;

  IF v_correo_vacios > 0 THEN
    SIGNAL SQLSTATE '45000'
      SET MESSAGE_TEXT = 'P1-04: hay usuarios sin correo. Depure antes de aplicar la migracion.';
  ELSEIF v_usuario_vacios > 0 THEN
    SIGNAL SQLSTATE '45000'
      SET MESSAGE_TEXT = 'P1-04: hay credenciales sin nombre de usuario. Depure antes.';
  ELSEIF v_correo_dup > 0 THEN
    SIGNAL SQLSTATE '45000'
      SET MESSAGE_TEXT = 'P1-04: hay correos duplicados en usuarios. Depure antes.';
  ELSEIF v_usuario_dup > 0 THEN
    SIGNAL SQLSTATE '45000'
      SET MESSAGE_TEXT = 'P1-04: hay nombres de usuario duplicados. Depure antes.';
  ELSEIF v_credencial_dup > 0 THEN
    SIGNAL SQLSTATE '45000'
      SET MESSAGE_TEXT = 'P1-04: hay usuarios con mas de una credencial. Depure antes.';
  END IF;
END$$
DELIMITER ;

CALL `p104_validar_unicidad_usuarios`();
DROP PROCEDURE IF EXISTS `p104_validar_unicidad_usuarios`;

-- ---------------------------------------------------------------------------
-- Indices unicos (se crean solo si no existen).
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
