-- ============================================================================
-- Formularios de inventario por categoria, sedes y zonas creadas por el usuario
-- Ejecutar UNA SOLA VEZ sobre una base de datos existente.
-- Para instalaciones nuevas, docker/database.sql ya contiene estos cambios.
-- ============================================================================

SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS `schema_migrations` (
  `version` varchar(100) NOT NULL,
  `applied_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`version`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Zonas o ubicaciones internas de cada sede
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `sedes_zonas` (
  `id_zona` int NOT NULL AUTO_INCREMENT,
  `id_sede` int NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id_zona`),
  UNIQUE KEY `uq_sede_zona` (`id_sede`, `nombre`),
  KEY `sedes_zonas_sede_FK` (`id_sede`),
  CONSTRAINT `sedes_zonas_sede_FK` FOREIGN KEY (`id_sede`) REFERENCES `sedes` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Columna id_zona en el activo fisico, solo si todavia no existe.
SET @col_zona := (
  SELECT COUNT(*)
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'inventario_fisico'
    AND COLUMN_NAME = 'id_zona'
);
SET @sql_col_zona := IF(
  @col_zona = 0,
  'ALTER TABLE `inventario_fisico` ADD COLUMN `id_zona` int DEFAULT NULL AFTER `id_area`',
  'SELECT 1'
);
PREPARE stmt_col_zona FROM @sql_col_zona;
EXECUTE stmt_col_zona;
DEALLOCATE PREPARE stmt_col_zona;

SET @idx_zona := (
  SELECT COUNT(*)
  FROM information_schema.STATISTICS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'inventario_fisico'
    AND INDEX_NAME = 'idx_inventario_zona'
);
SET @sql_idx_zona := IF(
  @idx_zona = 0,
  'ALTER TABLE `inventario_fisico` ADD KEY `idx_inventario_zona` (`id_zona`)',
  'SELECT 1'
);
PREPARE stmt_idx_zona FROM @sql_idx_zona;
EXECUTE stmt_idx_zona;
DEALLOCATE PREPARE stmt_idx_zona;

SET @fk_zona := (
  SELECT COUNT(*)
  FROM information_schema.KEY_COLUMN_USAGE
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'inventario_fisico'
    AND COLUMN_NAME = 'id_zona'
    AND REFERENCED_TABLE_NAME = 'sedes_zonas'
);
SET @sql_fk_zona := IF(
  @fk_zona = 0,
  'ALTER TABLE `inventario_fisico` ADD CONSTRAINT `inventario_fisico_zona_FK` FOREIGN KEY (`id_zona`) REFERENCES `sedes_zonas` (`id_zona`) ON DELETE SET NULL',
  'SELECT 1'
);
PREPARE stmt_fk_zona FROM @sql_fk_zona;
EXECUTE stmt_fk_zona;
DEALLOCATE PREPARE stmt_fk_zona;

-- ----------------------------------------------------------------------------
-- Categorias y subcategorias oficiales del inventario
-- ----------------------------------------------------------------------------
INSERT INTO `categorias_equipos` (`id_categoria`, `nombre_categoria`, `descripcion`) VALUES
(6, 'Tecnología', 'Computadores, impresoras, monitores, periféricos y equipos audiovisuales'),
(7, 'Muebles', 'Sillas, escritorios, archivadores y mobiliario de aula'),
(8, 'Herramientas', 'Herramientas eléctricas, manuales, equipos de campo y kits operativos'),
(9, 'Textos', 'Cartillas, libros, guías y material didáctico'),
(10, 'Enseres', 'Neveras, ventiladores, aires acondicionados y electrodomésticos')
ON DUPLICATE KEY UPDATE
  `nombre_categoria` = VALUES(`nombre_categoria`),
  `descripcion` = VALUES(`descripcion`);

INSERT INTO `subcategorias_equipos` (`id_subcategoria`, `id_categoria`, `nombre_subcategoria`, `slug`) VALUES
(1, 6, 'Computador', 'computador'),
(2, 6, 'Impresora', 'impresora'),
(3, 6, 'Monitor', 'monitor'),
(4, 6, 'Scanner', 'escaner'),
(17, 6, 'Teclado', 'teclado'),
(18, 6, 'Mouse', 'mouse'),
(19, 6, 'Video Beam', 'video_beam'),
(20, 6, 'Cámara de video', 'camara_video'),
(21, 6, 'Video grabadora de audio', 'videograbadora_audio'),
(22, 6, 'Parlante', 'parlante'),
(5, 7, 'Escritorio y mesa', 'escritorio'),
(6, 7, 'Sillas y asientos', 'silla'),
(7, 7, 'Archivador y estantería', 'archivador'),
(8, 7, 'Mueble de aula', 'mobiliario_aula'),
(9, 8, 'Herramienta eléctrica/inalámbrica', 'herramienta_electrica'),
(10, 8, 'Herramienta manual', 'herramienta_manual'),
(11, 8, 'Equipo de campo y jardinería', 'equipo_campo'),
(12, 8, 'Kit operativos', 'kit_operativo'),
(13, 9, 'Cartillas pedagógicas', 'cartilla'),
(14, 9, 'Libros institucionales', 'libro'),
(15, 9, 'Guías de estudio', 'guia'),
(16, 9, 'Material didáctico', 'material_didactico'),
(23, 10, 'Nevera', 'nevera'),
(24, 10, 'Ventilador', 'ventilador'),
(25, 10, 'Aire acondicionado', 'aire_acondicionado'),
(26, 10, 'Horno microondas', 'horno_microondas'),
(27, 10, 'Licuadora', 'licuadora'),
(28, 10, 'Cafetera', 'cafetera'),
(29, 10, 'Estufa', 'estufa'),
(30, 10, 'Robot aspiradora', 'robot_aspiradora')
ON DUPLICATE KEY UPDATE
  `id_categoria` = VALUES(`id_categoria`),
  `nombre_subcategoria` = VALUES(`nombre_subcategoria`);

-- ----------------------------------------------------------------------------
-- Atributos propios de las nuevas subcategorias y de Enseres
-- ----------------------------------------------------------------------------
INSERT INTO `atributos`
  (`id_atributo`, `id_categoria`, `id_subcategoria`, `nombre`, `slug`, `tipo_dato`, `unidad`, `requerido`, `orden`, `activo`)
VALUES
(31, 10, NULL, 'Capacidad / tamaño', 'capacidad', 'texto', NULL, 0, 1, 1),
(32, 10, NULL, 'Voltaje / potencia', 'voltaje', 'texto', NULL, 0, 2, 1),
(33, 10, NULL, 'Color', 'color', 'texto', NULL, 0, 3, 1),
(34, 10, NULL, 'Dimensiones', 'dimensiones', 'texto', NULL, 0, 4, 1),
(35, 10, NULL, 'Accesorios', 'accesorios', 'texto', NULL, 0, 5, 1),
(36, 6, 17, 'Especificaciones adicionales', 'especificaciones_adicionales', 'texto', NULL, 0, 1, 1),
(37, 6, 18, 'Especificaciones adicionales', 'especificaciones_adicionales', 'texto', NULL, 0, 1, 1),
(38, 6, 19, 'Especificaciones adicionales', 'especificaciones_adicionales', 'texto', NULL, 0, 1, 1),
(39, 6, 20, 'Especificaciones adicionales', 'especificaciones_adicionales', 'texto', NULL, 0, 1, 1),
(40, 6, 21, 'Especificaciones adicionales', 'especificaciones_adicionales', 'texto', NULL, 0, 1, 1),
(41, 6, 22, 'Especificaciones adicionales', 'especificaciones_adicionales', 'texto', NULL, 0, 1, 1)
ON DUPLICATE KEY UPDATE
  `nombre` = VALUES(`nombre`),
  `tipo_dato` = VALUES(`tipo_dato`),
  `orden` = VALUES(`orden`),
  `activo` = VALUES(`activo`);

-- ----------------------------------------------------------------------------
-- Sedes y zonas del Excel de FUNDAEC / CUBR
-- ----------------------------------------------------------------------------
INSERT INTO `sedes` (`nombre`, `direccion`, `id_municipio`, `activo`)
SELECT 'FUNDAEC', NULL, NULL, 1
WHERE NOT EXISTS (SELECT 1 FROM `sedes` WHERE `nombre` = 'FUNDAEC');

INSERT INTO `sedes` (`nombre`, `direccion`, `id_municipio`, `activo`)
SELECT 'CUBR', NULL, NULL, 1
WHERE NOT EXISTS (SELECT 1 FROM `sedes` WHERE `nombre` = 'CUBR');

UPDATE `sedes` SET `activo` = 1 WHERE `nombre` IN ('FUNDAEC', 'CUBR');

INSERT IGNORE INTO `sedes_zonas` (`id_sede`, `nombre`, `activo`)
SELECT s.`id`, z.`nombre`, 1
FROM `sedes` s
JOIN (
  SELECT 'FUNDAEC' AS sede, 'Recepción' AS nombre
  UNION ALL SELECT 'FUNDAEC', 'Contabilidad'
  UNION ALL SELECT 'FUNDAEC', 'Programa PAS'
  UNION ALL SELECT 'FUNDAEC', 'Comunicaciones'
  UNION ALL SELECT 'FUNDAEC', 'Finanzas'
  UNION ALL SELECT 'FUNDAEC', 'Administración y RR:HH'
  UNION ALL SELECT 'FUNDAEC', 'Programas'
  UNION ALL SELECT 'FUNDAEC', 'Dirección'
  UNION ALL SELECT 'FUNDAEC', 'Cocina primer piso'
  UNION ALL SELECT 'FUNDAEC', 'Cocina tercer piso'
  UNION ALL SELECT 'FUNDAEC', 'Comedor primer piso'
  UNION ALL SELECT 'FUNDAEC', 'Comedor tercer piso'
  UNION ALL SELECT 'FUNDAEC', 'Salón de reuniones primer piso'
  UNION ALL SELECT 'FUNDAEC', 'Salón de reuniones tercer piso'
  UNION ALL SELECT 'FUNDAEC', 'Oficina Taraneh'
  UNION ALL SELECT 'CUBR', 'Oficina principal'
  UNION ALL SELECT 'CUBR', 'Cocina'
  UNION ALL SELECT 'CUBR', 'Comedor'
) z ON z.sede = s.`nombre`;

INSERT INTO `schema_migrations` (`version`, `applied_at`)
SELECT '20261203_inventario_formularios_categorias', NOW()
WHERE NOT EXISTS (
  SELECT 1 FROM `schema_migrations` WHERE `version` = '20261203_inventario_formularios_categorias'
);
