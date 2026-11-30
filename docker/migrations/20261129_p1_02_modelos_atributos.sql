-- ============================================================================
-- P1-02: catalogo de modelos y especificaciones dinamicas normalizadas.
-- Ejecutar UNA SOLA VEZ sobre una base existente.
-- Para instalaciones nuevas, docker/database.sql ya crea las tablas y este
-- script se encarga de los datos iniciales.
-- ============================================================================

SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS `schema_migrations` (
  `version` varchar(100) NOT NULL,
  `applied_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`version`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `modelos` (
  `id_modelo` int NOT NULL AUTO_INCREMENT,
  `id_marca` int NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id_modelo`),
  UNIQUE KEY `uq_modelo_marca_nombre` (`id_marca`, `nombre`),
  KEY `idx_modelo_marca` (`id_marca`),
  CONSTRAINT `modelos_marca_FK` FOREIGN KEY (`id_marca`) REFERENCES `marca` (`mar_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `atributos` (
  `id_atributo` int NOT NULL AUTO_INCREMENT,
  `id_categoria` int NOT NULL,
  `id_subcategoria` int DEFAULT NULL,
  `nombre` varchar(150) NOT NULL,
  `slug` varchar(80) NOT NULL,
  `tipo_dato` enum('texto','numero','decimal','booleano','opcion','opcion_multiple') NOT NULL DEFAULT 'texto',
  `unidad` varchar(30) DEFAULT NULL,
  `requerido` tinyint(1) NOT NULL DEFAULT '0',
  `orden` int NOT NULL DEFAULT '0',
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id_atributo`),
  UNIQUE KEY `uq_atributo_categoria_slug` (`id_categoria`, `slug`, `id_subcategoria`),
  KEY `idx_atributo_subcategoria` (`id_subcategoria`),
  CONSTRAINT `atributos_categoria_FK` FOREIGN KEY (`id_categoria`) REFERENCES `categorias_equipos` (`id_categoria`) ON DELETE CASCADE,
  CONSTRAINT `atributos_subcategoria_FK` FOREIGN KEY (`id_subcategoria`) REFERENCES `subcategorias_equipos` (`id_subcategoria`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `atributo_opciones` (
  `id_opcion` int NOT NULL AUTO_INCREMENT,
  `id_atributo` int NOT NULL,
  `valor` varchar(150) NOT NULL,
  `orden` int NOT NULL DEFAULT '0',
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id_opcion`),
  UNIQUE KEY `uq_opcion_atributo_valor` (`id_atributo`, `valor`),
  KEY `idx_opcion_atributo` (`id_atributo`),
  CONSTRAINT `atributo_opciones_atributo_FK` FOREIGN KEY (`id_atributo`) REFERENCES `atributos` (`id_atributo`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `inventario_atributos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_activo` int NOT NULL,
  `id_atributo` int NOT NULL,
  `id_opcion` int DEFAULT NULL,
  `valor_texto` text,
  `valor_numero` decimal(12,2) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_inventario_atributo_opcion` (`id_activo`, `id_atributo`, `id_opcion`),
  KEY `idx_inventario_atributo` (`id_activo`),
  KEY `idx_atributo_valor` (`id_atributo`),
  KEY `fk_inventario_atributo_opcion` (`id_opcion`),
  CONSTRAINT `inventario_atributos_activo_FK` FOREIGN KEY (`id_activo`) REFERENCES `inventario_fisico` (`id`) ON DELETE CASCADE,
  CONSTRAINT `inventario_atributos_atributo_FK` FOREIGN KEY (`id_atributo`) REFERENCES `atributos` (`id_atributo`) ON DELETE CASCADE,
  CONSTRAINT `inventario_atributos_opcion_FK` FOREIGN KEY (`id_opcion`) REFERENCES `atributo_opciones` (`id_opcion`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Agrega la FK de modelo solo si la columna todavia no existe.
SET @col_modelo := (
  SELECT COUNT(*)
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'inventario_fisico'
    AND COLUMN_NAME = 'id_modelo'
);
SET @sql_col_modelo := IF(
  @col_modelo = 0,
  'ALTER TABLE `inventario_fisico` ADD COLUMN `id_modelo` int DEFAULT NULL AFTER `modelo`',
  'SELECT 1'
);
PREPARE stmt_col_modelo FROM @sql_col_modelo;
EXECUTE stmt_col_modelo;
DEALLOCATE PREPARE stmt_col_modelo;

SET @idx_modelo := (
  SELECT COUNT(*)
  FROM information_schema.STATISTICS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'inventario_fisico'
    AND INDEX_NAME = 'idx_inventario_modelo'
);
SET @sql_idx_modelo := IF(
  @idx_modelo = 0,
  'ALTER TABLE `inventario_fisico` ADD KEY `idx_inventario_modelo` (`id_modelo`)',
  'SELECT 1'
);
PREPARE stmt_idx_modelo FROM @sql_idx_modelo;
EXECUTE stmt_idx_modelo;
DEALLOCATE PREPARE stmt_idx_modelo;

SET @fk_modelo := (
  SELECT COUNT(*)
  FROM information_schema.KEY_COLUMN_USAGE
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'inventario_fisico'
    AND COLUMN_NAME = 'id_modelo'
    AND REFERENCED_TABLE_NAME = 'modelos'
);
SET @sql_fk_modelo := IF(
  @fk_modelo = 0,
  'ALTER TABLE `inventario_fisico` ADD CONSTRAINT `inventario_fisico_modelo_FK` FOREIGN KEY (`id_modelo`) REFERENCES `modelos` (`id_modelo`) ON DELETE SET NULL',
  'SELECT 1'
);
PREPARE stmt_fk_modelo FROM @sql_fk_modelo;
EXECUTE stmt_fk_modelo;
DEALLOCATE PREPARE stmt_fk_modelo;

-- Crea los modelos que ya estan escritos en los activos existentes.
INSERT INTO `modelos` (`id_marca`, `nombre`, `activo`)
SELECT DISTINCT f.marca, f.modelo, 1
FROM `inventario_fisico` f
WHERE f.modelo IS NOT NULL
  AND f.modelo <> ''
  AND NOT EXISTS (
      SELECT 1 FROM `modelos` m
      WHERE m.id_marca = f.marca AND m.nombre = f.modelo
  );

UPDATE `inventario_fisico` f
JOIN `modelos` m ON m.id_marca = f.marca AND m.nombre = f.modelo
SET f.id_modelo = m.id_modelo
WHERE f.id_modelo IS NULL;

-- Definiciones de atributos por categoria/subcategoria.
INSERT IGNORE INTO `atributos`
  (`id_atributo`, `id_categoria`, `id_subcategoria`, `nombre`, `slug`, `tipo_dato`, `unidad`, `requerido`, `orden`, `activo`)
VALUES
(1,6,1,'Procesador','procesador','texto',NULL,0,1,1),
(2,6,1,'Sistema operativo','sistema_operativo','texto',NULL,0,2,1),
(3,6,1,'Tipo de computadora','tipo_computadora','opcion',NULL,0,3,1),
(4,6,2,'Tamaño (pulgadas)','tamano_pulgadas','decimal','pulg',0,1,1),
(5,6,2,'Entradas de video','entradas_video','opcion_multiple',NULL,0,2,1),
(6,6,3,'Tipo de impresora','tipo_impresora','opcion',NULL,0,1,1),
(7,6,3,'Tecnología de impresión','tecnologia_impresion','opcion',NULL,0,2,1),
(8,6,3,'Tamaños de papel','tamanos_papel','opcion_multiple',NULL,0,3,1),
(9,6,3,'Conectividad','conectividad','opcion_multiple',NULL,0,4,1),
(10,6,3,'Velocidad (ppm)','velocidad_ppm','decimal','ppm',0,5,1),
(11,6,3,'Resolución (dpi)','resolucion_dpi','texto',NULL,0,6,1),
(12,6,4,'Tipo de escáner','tipo_escaner','opcion',NULL,0,1,1),
(13,6,4,'Resolución (dpi)','resolucion_dpi','texto',NULL,0,2,1),
(14,6,4,'Velocidad (ppm)','velocidad_ppm','decimal','ppm',0,3,1),
(15,6,4,'Tamaño máximo de papel','tamano_max_papel','opcion',NULL,0,4,1),
(16,6,4,'Conectividad','conectividad','opcion_multiple',NULL,0,5,1),
(17,7,NULL,'Material predominante','material','opcion',NULL,0,1,1),
(18,7,NULL,'Color','color','texto',NULL,0,2,1),
(19,7,NULL,'Alto','dim_alto','decimal','cm',0,3,1),
(20,7,NULL,'Ancho','dim_ancho','decimal','cm',0,4,1),
(21,7,NULL,'Fondo','dim_fondo','decimal','cm',0,5,1),
(22,8,NULL,'Tipo de alimentación','tipo_alimentacion','opcion',NULL,0,1,1),
(23,8,NULL,'Potencia / voltaje','potencia_voltaje','texto',NULL,0,2,1),
(24,8,NULL,'Unidad de medida','unidad_medida','opcion',NULL,0,3,1),
(25,8,NULL,'Accesorios','accesorios','texto',NULL,0,4,1),
(26,9,NULL,'Título de la obra','titulo_obra','texto',NULL,0,1,1),
(27,9,NULL,'ISBN / referencia','isbn','texto',NULL,0,2,1),
(28,9,NULL,'Edición / año','edicion_anio','texto',NULL,0,3,1),
(29,9,NULL,'Cantidad en stock','cantidad_stock','numero',NULL,0,4,1),
(30,9,NULL,'Estantería / pasillo','estanteria_pasillo','texto',NULL,0,5,1);

INSERT IGNORE INTO `atributo_opciones`
  (`id_opcion`, `id_atributo`, `valor`, `orden`, `activo`)
VALUES
(1,3,'Portátil',1,1),
(2,3,'Desktop',2,1),
(3,3,'Todo en Uno',3,1),
(4,3,'Servidor',4,1),
(5,5,'VGA',1,1),
(6,5,'HDMI',2,1),
(7,5,'DisplayPort',3,1),
(8,5,'DVI',4,1),
(9,5,'USB-C',5,1),
(10,6,'Láser',1,1),
(11,6,'Inyección de tinta',2,1),
(12,6,'Matricial',3,1),
(13,6,'Térmica',4,1),
(14,6,'Multifuncional',5,1),
(15,7,'Láser',1,1),
(16,7,'Inyección',2,1),
(17,7,'Impacto',3,1),
(18,7,'Térmica directa',4,1),
(19,7,'Sublimación',5,1),
(20,8,'A4',1,1),
(21,8,'Carta',2,1),
(22,8,'Oficio',3,1),
(23,8,'Etiqueta',4,1),
(24,8,'Personalizado',5,1),
(25,9,'USB',1,1),
(26,9,'Ethernet',2,1),
(27,9,'Wi-Fi',3,1),
(28,9,'Bluetooth',4,1),
(29,9,'Serial/Paralelo',5,1),
(30,12,'Plano',1,1),
(31,12,'Cama plana',2,1),
(32,12,'Alimentador automático',3,1),
(33,12,'Portátil',4,1),
(34,12,'Código de barras',5,1),
(35,15,'A4',1,1),
(36,15,'Carta',2,1),
(37,15,'Oficio',3,1),
(38,15,'Legal',4,1),
(39,15,'Personalizado',5,1),
(40,16,'USB',1,1),
(41,16,'Ethernet',2,1),
(42,16,'WiFi',3,1),
(43,16,'Bluetooth',4,1),
(44,16,'Otro',5,1),
(45,17,'Madera',1,1),
(46,17,'Metal',2,1),
(47,17,'Polipropileno',3,1),
(48,17,'Mixto',4,1),
(49,22,'Manual',1,1),
(50,22,'Eléctrica 110V',2,1),
(51,22,'Eléctrica 220V',3,1),
(52,22,'Batería',4,1),
(53,22,'Combustión',5,1),
(54,24,'Unidad',1,1),
(55,24,'Kit',2,1),
(56,24,'Caja',3,1);

INSERT INTO `schema_migrations` (`version`, `applied_at`)
SELECT '20261129_p1_02_modelos_atributos', NOW()
WHERE NOT EXISTS (
  SELECT 1 FROM `schema_migrations` WHERE `version` = '20261129_p1_02_modelos_atributos'
);
