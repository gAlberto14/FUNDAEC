-- ============================================================================
-- Migracion: registro individual de activos fisicos (sin lotes)
-- Ejecutar UNA SOLA VEZ sobre una base de datos existente.
-- Para instalaciones nuevas, docker/database.sql ya contiene estos cambios.
-- ============================================================================

SET FOREIGN_KEY_CHECKS = 0;

-- ----------------------------------------------------------------------------
-- Catalogos de ubicacion
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `cat_municipios` (
  `id_municipio` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `departamento` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_municipio`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `cat_pisos` (
  `id_piso` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(50) NOT NULL,
  PRIMARY KEY (`id_piso`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `cat_areas` (
  `id_area` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  PRIMARY KEY (`id_area`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Categorias oficiales del Modulo 1 y sus subcategorias
-- ----------------------------------------------------------------------------
INSERT IGNORE INTO `categorias_equipos` (`id_categoria`, `nombre_categoria`, `descripcion`) VALUES
(6, 'Tecnologia e Infraestructura', 'Computadores, monitores, impresoras y escaneres'),
(7, 'Muebles y Enseres', 'Mobiliario de oficina, aulas y almacenamiento'),
(8, 'Herramientas e Insumos', 'Herramientas manuales, electricas y kits operativos'),
(9, 'Textos y Publicaciones', 'Cartillas, libros, guias y material didactico');

CREATE TABLE IF NOT EXISTS `subcategorias_equipos` (
  `id_subcategoria` int NOT NULL AUTO_INCREMENT,
  `id_categoria` int NOT NULL,
  `nombre_subcategoria` varchar(100) NOT NULL,
  `slug` varchar(50) NOT NULL,
  PRIMARY KEY (`id_subcategoria`),
  UNIQUE KEY `uq_subcategoria_slug` (`slug`),
  KEY `subcategorias_categoria_FK` (`id_categoria`),
  CONSTRAINT `subcategorias_categoria_FK` FOREIGN KEY (`id_categoria`) REFERENCES `categorias_equipos` (`id_categoria`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `subcategorias_equipos` (`id_subcategoria`, `id_categoria`, `nombre_subcategoria`, `slug`) VALUES
(1, 6, 'Computador', 'computador'),
(2, 6, 'Monitor', 'monitor'),
(3, 6, 'Impresora', 'impresora'),
(4, 6, 'Escaner', 'escaner'),
(5, 7, 'Escritorios y Mesas', 'escritorio'),
(6, 7, 'Sillas y Asientos', 'silla'),
(7, 7, 'Archivadores y Estanterias', 'archivador'),
(8, 7, 'Mobiliario de Aula', 'mobiliario_aula'),
(9, 8, 'Herramienta Electrica/Inalambrica', 'herramienta_electrica'),
(10, 8, 'Herramienta Manual', 'herramienta_manual'),
(11, 8, 'Equipos de Campo/Jardineria', 'equipo_campo'),
(12, 8, 'Kits Operativos', 'kit_operativo'),
(13, 9, 'Cartillas Pedagogicas', 'cartilla'),
(14, 9, 'Libros Institucionales', 'libro'),
(15, 9, 'Guias de Estudio', 'guia'),
(16, 9, 'Material Didactico', 'material_didactico');

-- ----------------------------------------------------------------------------
-- Estados del documento tecnico
-- ----------------------------------------------------------------------------
INSERT IGNORE INTO `estado_inventario` (`id`, `nombre`) VALUES
(6, 'EN USO'),
(7, 'DADO DE BAJA');

-- ----------------------------------------------------------------------------
-- Datos iniciales de catalogos
-- ----------------------------------------------------------------------------
INSERT IGNORE INTO `cat_municipios` (`id_municipio`, `nombre`, `departamento`) VALUES
(1, 'Cali', 'Valle del Cauca'),
(2, 'Palmira', 'Valle del Cauca'),
(3, 'Buenaventura', 'Valle del Cauca'),
(4, 'Bogota D.C.', 'Cundinamarca'),
(5, 'Medellin', 'Antioquia');

INSERT IGNORE INTO `cat_pisos` (`id_piso`, `nombre`) VALUES
(1, 'Piso 1'),
(2, 'Piso 2'),
(3, 'Piso 3'),
(4, 'Sotano'),
(5, 'Sin piso');

INSERT IGNORE INTO `cat_areas` (`id_area`, `nombre`) VALUES
(1, 'Administracion'),
(2, 'Sistemas'),
(3, 'Bodega'),
(4, 'Recepcion'),
(5, 'Sala de Sistemas'),
(6, 'Aulas'),
(7, 'Mantenimiento');

-- Marcas y modelos de referencia para el formulario
INSERT IGNORE INTO `marca` (`mar_id`, `mar_nombre`) VALUES
(1, 'ASUS'),
(2, 'HP'),
(3, 'DELL'),
(4, 'LENOVO'),
(5, 'EPSON'),
(6, 'CANON'),
(7, 'SAMSUNG'),
(8, 'LOGITECH'),
(9, 'GENERICO');

-- ----------------------------------------------------------------------------
-- Ubicacion por sede
-- ----------------------------------------------------------------------------
ALTER TABLE `sedes`
  ADD COLUMN `id_municipio` int DEFAULT NULL AFTER `direccion`,
  ADD KEY `sedes_municipio_FK` (`id_municipio`),
  ADD CONSTRAINT `sedes_municipio_FK` FOREIGN KEY (`id_municipio`) REFERENCES `cat_municipios` (`id_municipio`) ON DELETE SET NULL;

UPDATE `sedes` SET `id_municipio` = 1 WHERE `id_municipio` IS NULL;

-- ----------------------------------------------------------------------------
-- Campos nuevos del activo fisico
-- ----------------------------------------------------------------------------
ALTER TABLE `inventario_fisico`
  ADD COLUMN `id_subcategoria` int DEFAULT NULL AFTER `id_categoria`,
  ADD COLUMN `id_sede` int DEFAULT NULL AFTER `vida_util_anos`,
  ADD COLUMN `id_municipio` int DEFAULT NULL AFTER `id_sede`,
  ADD COLUMN `id_piso` int DEFAULT NULL AFTER `id_municipio`,
  ADD COLUMN `id_area` int DEFAULT NULL AFTER `id_piso`,
  ADD COLUMN `motivo_cambio` varchar(255) DEFAULT NULL AFTER `id_area`,
  ADD COLUMN `observaciones` text DEFAULT NULL AFTER `motivo_cambio`,
  ADD COLUMN `foto` varchar(255) DEFAULT NULL AFTER `observaciones`,
  ADD COLUMN `procesador` varchar(150) DEFAULT NULL,
  ADD COLUMN `sistema_operativo` varchar(100) DEFAULT NULL,
  ADD COLUMN `tipo_computadora` varchar(50) DEFAULT NULL,
  ADD COLUMN `tamano_pulgadas` decimal(5,2) DEFAULT NULL,
  ADD COLUMN `entradas_video` json DEFAULT NULL,
  ADD COLUMN `tipo_impresora` varchar(100) DEFAULT NULL,
  ADD COLUMN `tecnologia_impresion` varchar(100) DEFAULT NULL,
  ADD COLUMN `tamanos_papel` json DEFAULT NULL,
  ADD COLUMN `conectividad` json DEFAULT NULL,
  ADD COLUMN `velocidad_ppm` decimal(6,2) DEFAULT NULL,
  ADD COLUMN `resolucion_dpi` varchar(50) DEFAULT NULL,
  ADD COLUMN `tipo_escaner` varchar(100) DEFAULT NULL,
  ADD COLUMN `tamano_max_papel` varchar(100) DEFAULT NULL,
  ADD COLUMN `material` varchar(100) DEFAULT NULL,
  ADD COLUMN `color` varchar(50) DEFAULT NULL,
  ADD COLUMN `dimensiones` varchar(100) DEFAULT NULL,
  ADD COLUMN `tipo_alimentacion` varchar(50) DEFAULT NULL,
  ADD COLUMN `potencia_voltaje` varchar(50) DEFAULT NULL,
  ADD COLUMN `unidad_medida` varchar(30) DEFAULT NULL,
  ADD COLUMN `accesorios` text DEFAULT NULL,
  ADD COLUMN `titulo_obra` varchar(255) DEFAULT NULL,
  ADD COLUMN `isbn` varchar(50) DEFAULT NULL,
  ADD COLUMN `edicion_anio` varchar(50) DEFAULT NULL,
  ADD COLUMN `cantidad_stock` int DEFAULT NULL,
  ADD COLUMN `estanteria_pasillo` varchar(100) DEFAULT NULL,
  ADD UNIQUE KEY `uq_inventario_fisico_codigo` (`codigo`),
  ADD KEY `idx_inventario_subcategoria` (`id_subcategoria`),
  ADD KEY `idx_inventario_sede` (`id_sede`),
  ADD KEY `idx_inventario_municipio` (`id_municipio`),
  ADD KEY `idx_inventario_piso` (`id_piso`),
  ADD KEY `idx_inventario_area` (`id_area`),
  ADD CONSTRAINT `inventario_fisico_subcategoria_FK` FOREIGN KEY (`id_subcategoria`) REFERENCES `subcategorias_equipos` (`id_subcategoria`) ON DELETE SET NULL,
  ADD CONSTRAINT `inventario_fisico_sede_FK` FOREIGN KEY (`id_sede`) REFERENCES `sedes` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `inventario_fisico_municipio_FK` FOREIGN KEY (`id_municipio`) REFERENCES `cat_municipios` (`id_municipio`) ON DELETE SET NULL,
  ADD CONSTRAINT `inventario_fisico_piso_FK` FOREIGN KEY (`id_piso`) REFERENCES `cat_pisos` (`id_piso`) ON DELETE SET NULL,
  ADD CONSTRAINT `inventario_fisico_area_FK` FOREIGN KEY (`id_area`) REFERENCES `cat_areas` (`id_area`) ON DELETE SET NULL;

-- ----------------------------------------------------------------------------
-- Componentes dinamicos de computadores
-- ----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `activo_discos` (
  `id_disco` int NOT NULL AUTO_INCREMENT,
  `id_activo` int NOT NULL,
  `capacidad` varchar(50) DEFAULT NULL,
  `unidad` varchar(10) DEFAULT NULL,
  `tipo` varchar(20) DEFAULT NULL,
  `serial` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_disco`),
  KEY `activo_discos_activo_FK` (`id_activo`),
  CONSTRAINT `activo_discos_activo_FK` FOREIGN KEY (`id_activo`) REFERENCES `inventario_fisico` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `activo_memorias` (
  `id_memoria` int NOT NULL AUTO_INCREMENT,
  `id_activo` int NOT NULL,
  `capacidad` varchar(50) DEFAULT NULL,
  `tipo` varchar(20) DEFAULT NULL,
  `slot` varchar(20) DEFAULT NULL,
  `serial` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_memoria`),
  KEY `activo_memorias_activo_FK` (`id_activo`),
  CONSTRAINT `activo_memorias_activo_FK` FOREIGN KEY (`id_activo`) REFERENCES `inventario_fisico` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `activo_perifericos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_activo` int NOT NULL,
  `id_periferico` int NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_activo_periferico` (`id_activo`, `id_periferico`),
  KEY `activo_perifericos_periferico_FK` (`id_periferico`),
  CONSTRAINT `activo_perifericos_activo_FK` FOREIGN KEY (`id_activo`) REFERENCES `inventario_fisico` (`id`) ON DELETE CASCADE,
  CONSTRAINT `activo_perifericos_periferico_FK` FOREIGN KEY (`id_periferico`) REFERENCES `inventario_fisico` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Modelo como texto libre: se elimina el catalogo modelo_marca
-- ----------------------------------------------------------------------------
SET @fk_modelo_marca := (
  SELECT CONSTRAINT_NAME
  FROM information_schema.KEY_COLUMN_USAGE
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'inventario_fisico'
    AND COLUMN_NAME = 'modelo'
    AND REFERENCED_TABLE_NAME = 'modelo_marca'
  LIMIT 1
);

SET @sql_drop_fk_modelo := IF(
  @fk_modelo_marca IS NULL,
  'SELECT 1',
  CONCAT('ALTER TABLE `inventario_fisico` DROP FOREIGN KEY `', @fk_modelo_marca, '`')
);
PREPARE stmt_drop_fk_modelo FROM @sql_drop_fk_modelo;
EXECUTE stmt_drop_fk_modelo;
DEALLOCATE PREPARE stmt_drop_fk_modelo;

SET @idx_modelo_marca := (
  SELECT INDEX_NAME
  FROM information_schema.STATISTICS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'inventario_fisico'
    AND INDEX_NAME = 'inventario_fisico_modelo_marca_FK'
  LIMIT 1
);

SET @sql_drop_idx_modelo := IF(
  @idx_modelo_marca IS NULL,
  'SELECT 1',
  'ALTER TABLE `inventario_fisico` DROP INDEX `inventario_fisico_modelo_marca_FK`'
);
PREPARE stmt_drop_idx_modelo FROM @sql_drop_idx_modelo;
EXECUTE stmt_drop_idx_modelo;
DEALLOCATE PREPARE stmt_drop_idx_modelo;

ALTER TABLE `inventario_fisico`
  MODIFY COLUMN `modelo` varchar(100) NOT NULL;

DROP TABLE IF EXISTS `modelo_marca`;

SET FOREIGN_KEY_CHECKS = 1;
