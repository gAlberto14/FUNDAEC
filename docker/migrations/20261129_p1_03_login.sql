-- ============================================================================
-- P1-03: login, cookies, bloqueo por intentos fallidos y Ley 1581.
-- Ejecutar UNA SOLA VEZ sobre una base existente.
-- Para instalaciones nuevas, docker/database.sql ya contiene estos cambios.
-- ============================================================================

CREATE TABLE IF NOT EXISTS `schema_migrations` (
  `version` varchar(100) NOT NULL,
  `applied_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`version`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `intentos_login` (
  `clave_intento` varchar(280) NOT NULL,
  `intentos_fallidos` int unsigned NOT NULL DEFAULT '0',
  `bloqueado_hasta` datetime DEFAULT NULL,
  `ultimo_intento` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ultima_ip` varchar(45) DEFAULT NULL,
  PRIMARY KEY (`clave_intento`),
  KEY `idx_intentos_bloqueado` (`bloqueado_hasta`),
  KEY `idx_intentos_ultimo` (`ultimo_intento`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `configuracion`
  (`clave`, `valor`, `tipo`, `categoria`, `descripcion`, `ultima_modificacion`, `modificado_por`)
SELECT
  'login_bloqueo_minutos', '15', 'numero', 'seguridad',
  'Minutos de bloqueo tras superar los intentos fallidos de login', NOW(), NULL
WHERE NOT EXISTS (
  SELECT 1 FROM `configuracion` WHERE `clave` = 'login_bloqueo_minutos'
);

-- Migra la credencial que quedo en texto plano en el dump inicial.
-- La clave resultante corresponde al valor historico de prueba "1234".
UPDATE `credenciales_ingreso`
SET `contrasenia` = '$2y$10$cfJF256M.HCEXukPfHVUBOstnb4j0paQXhicfOVEebnWur0T16aSS',
    `fecha_cambio_password` = COALESCE(`fecha_cambio_password`, NOW())
WHERE `nombre_usuario` = 'PR1'
  AND `contrasenia` NOT LIKE '$2y$%';

INSERT INTO `schema_migrations` (`version`, `applied_at`)
SELECT '20261129_p1_03_login', NOW()
WHERE NOT EXISTS (
  SELECT 1 FROM `schema_migrations` WHERE `version` = '20261129_p1_03_login'
);
