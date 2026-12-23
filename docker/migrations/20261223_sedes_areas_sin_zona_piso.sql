-- ============================================================================
-- Relacion entre sedes y areas / dependencias.
-- La zona y el piso dejan de hacer parte de la ubicacion del activo: las
-- columnas historicas se conservan para no perder trazabilidad, pero la
-- aplicacion ya no las solicita ni las escribe.
-- Idempotente: se puede ejecutar sobre una base existente sin duplicar datos.
-- ============================================================================

SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS `schema_migrations` (
  `version` varchar(100) NOT NULL,
  `applied_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`version`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------------
-- 1. Areas / dependencias asociadas a cada sede.
-- ---------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `sedes_areas` (
  `id_sede` int NOT NULL,
  `id_area` int NOT NULL,
  PRIMARY KEY (`id_sede`, `id_area`),
  KEY `idx_sedes_areas_area` (`id_area`),
  CONSTRAINT `sedes_areas_sede_FK` FOREIGN KEY (`id_sede`) REFERENCES `sedes` (`id`) ON DELETE CASCADE,
  CONSTRAINT `sedes_areas_area_FK` FOREIGN KEY (`id_area`) REFERENCES `cat_areas` (`id_area`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------------
-- 2. Asociacion inicial: las areas existentes quedan disponibles para todas
--    las sedes actuales. Desde Catalogos > Areas / Dependencias se puede
--    ajustar la asociacion de cada area.
-- ---------------------------------------------------------------------------
INSERT IGNORE INTO `sedes_areas` (`id_sede`, `id_area`)
SELECT s.`id`, a.`id_area`
FROM `sedes` s
CROSS JOIN `cat_areas` a
WHERE NOT EXISTS (
  SELECT 1 FROM `schema_migrations`
  WHERE `version` = '20261223_sedes_areas_sin_zona_piso'
);

INSERT INTO `schema_migrations` (`version`, `applied_at`)
SELECT '20261223_sedes_areas_sin_zona_piso', NOW()
WHERE NOT EXISTS (
  SELECT 1 FROM `schema_migrations` WHERE `version` = '20261223_sedes_areas_sin_zona_piso'
);
