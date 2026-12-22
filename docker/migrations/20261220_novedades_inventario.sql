-- ============================================================================
-- Registro de novedades de activos fisicos y control de revision.
-- Cada novedad puede requerir revision; si es asi genera una alerta para los
-- administradores que se cierra al marcarla como revisada.
-- Idempotente y compatible con MySQL 8 / TiDB Cloud.
-- ============================================================================

SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS `schema_migrations` (
  `version` varchar(100) NOT NULL,
  `applied_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`version`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `novedades_inventario` (
  `id_novedad` int NOT NULL AUTO_INCREMENT,
  `id_activo` int NOT NULL,
  `descripcion` text NOT NULL,
  `requiere_revision` tinyint(1) NOT NULL DEFAULT '0',
  `revisada` tinyint(1) NOT NULL DEFAULT '0',
  `registrado_por` int NOT NULL,
  `fecha_registro` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `revisada_por` int DEFAULT NULL,
  `fecha_revision` datetime DEFAULT NULL,
  PRIMARY KEY (`id_novedad`),
  KEY `idx_novedad_activo` (`id_activo`),
  KEY `idx_novedad_revision` (`requiere_revision`, `revisada`),
  KEY `idx_novedad_usuario` (`registrado_por`),
  KEY `idx_novedad_revisor` (`revisada_por`),
  CONSTRAINT `novedades_inventario_activo_FK` FOREIGN KEY (`id_activo`) REFERENCES `inventario_fisico` (`id`) ON DELETE CASCADE,
  CONSTRAINT `novedades_inventario_usuario_FK` FOREIGN KEY (`registrado_por`) REFERENCES `usuarios` (`usuario_cedula`),
  CONSTRAINT `novedades_inventario_revisor_FK` FOREIGN KEY (`revisada_por`) REFERENCES `usuarios` (`usuario_cedula`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `schema_migrations` (`version`, `applied_at`)
SELECT '20261220_novedades_inventario', NOW()
WHERE NOT EXISTS (
  SELECT 1 FROM `schema_migrations`
  WHERE `version` = '20261220_novedades_inventario'
);
