-- P1-02 / Fase A: expansion del esquema.
-- Crea los catalogos y columnas nuevas sin eliminar nada de lo existente.
-- Ejecutar con: mysql <base> < 20261127_p1_02_a_schema.sql

CREATE TABLE IF NOT EXISTS `schema_migrations` (
  `version` varchar(100) NOT NULL,
  `applied_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`version`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Categorias raiz del diccionario (Modulo 1).
CREATE TABLE IF NOT EXISTS `categorias` (
  `id_categoria` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(120) NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id_categoria`),
  UNIQUE KEY `uq_categorias_nombre` (`nombre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- La tabla existente se conserva como catalogo de subcategorias.
ALTER TABLE `categorias_equipos`
  ADD COLUMN `id_categoria_padre` int NULL AFTER `id_categoria`,
  ADD COLUMN `activo` tinyint(1) NOT NULL DEFAULT 1 AFTER `descripcion`,
  ADD KEY `idx_categoria_padre` (`id_categoria_padre`),
  ADD CONSTRAINT `fk_categoria_padre`
    FOREIGN KEY (`id_categoria_padre`) REFERENCES `categorias` (`id_categoria`);

CREATE TABLE IF NOT EXISTS `municipios` (
  `id_municipio` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(120) NOT NULL,
  `departamento` varchar(120) NOT NULL,
  `codigo_dane` varchar(10) DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id_municipio`),
  UNIQUE KEY `uq_municipio` (`nombre`, `departamento`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE `sedes`
  ADD COLUMN `id_municipio` int NULL AFTER `id`,
  ADD KEY `idx_sedes_municipio` (`id_municipio`),
  ADD CONSTRAINT `fk_sedes_municipio`
    FOREIGN KEY (`id_municipio`) REFERENCES `municipios` (`id_municipio`);

CREATE TABLE IF NOT EXISTS `pisos` (
  `id_piso` int NOT NULL AUTO_INCREMENT,
  `id_sede` int NOT NULL,
  `nombre` varchar(80) NOT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id_piso`),
  UNIQUE KEY `uq_piso` (`id_sede`, `nombre`),
  CONSTRAINT `fk_pisos_sede` FOREIGN KEY (`id_sede`) REFERENCES `sedes` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `areas` (
  `id_area` int NOT NULL AUTO_INCREMENT,
  `id_piso` int NOT NULL,
  `nombre` varchar(120) NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id_area`),
  UNIQUE KEY `uq_area` (`id_piso`, `nombre`),
  CONSTRAINT `fk_areas_piso` FOREIGN KEY (`id_piso`) REFERENCES `pisos` (`id_piso`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE `inventario`
  ADD COLUMN `id_area` int NULL AFTER `id_ubicacion`,
  ADD KEY `idx_inventario_area` (`id_area`),
  ADD CONSTRAINT `fk_inventario_area`
    FOREIGN KEY (`id_area`) REFERENCES `areas` (`id_area`);

ALTER TABLE `inventario_fisico`
  MODIFY COLUMN `serial` varchar(100) NULL,
  MODIFY COLUMN `marca` int NULL,
  MODIFY COLUMN `modelo` int NULL,
  ADD COLUMN `id_area` int NULL AFTER `id_inventario`,
  ADD COLUMN `cantidad` int NOT NULL DEFAULT 1 AFTER `serial`,
  ADD COLUMN `unidad_medida` varchar(30) NOT NULL DEFAULT 'Unidad' AFTER `cantidad`,
  ADD KEY `idx_inventario_fisico_area` (`id_area`),
  ADD CONSTRAINT `fk_inventario_fisico_area`
    FOREIGN KEY (`id_area`) REFERENCES `areas` (`id_area`);

CREATE TABLE IF NOT EXISTS `estados_base` (
  `id_estado_base` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(60) NOT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id_estado_base`),
  UNIQUE KEY `uq_estado_base` (`nombre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE `estado_inventario`
  ADD COLUMN `id_estado_base` int NULL AFTER `nombre`,
  ADD KEY `idx_estado_base` (`id_estado_base`),
  ADD CONSTRAINT `fk_estado_base`
    FOREIGN KEY (`id_estado_base`) REFERENCES `estados_base` (`id_estado_base`);

-- Especificaciones dinamicas por subcategoria.
CREATE TABLE IF NOT EXISTS `atributos` (
  `id_atributo` int NOT NULL AUTO_INCREMENT,
  `id_categoria` int NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `tipo_dato` enum('texto','numero','fecha','booleano','opcion','opcion_multiple') NOT NULL DEFAULT 'texto',
  `requerido` tinyint(1) NOT NULL DEFAULT 0,
  `orden` int NOT NULL DEFAULT 0,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id_atributo`),
  UNIQUE KEY `uq_atributo_categoria` (`id_categoria`, `nombre`),
  CONSTRAINT `fk_atributos_subcategoria`
    FOREIGN KEY (`id_categoria`) REFERENCES `categorias_equipos` (`id_categoria`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `atributo_opciones` (
  `id_opcion` int NOT NULL AUTO_INCREMENT,
  `id_atributo` int NOT NULL,
  `valor` varchar(100) NOT NULL,
  `orden` int NOT NULL DEFAULT 0,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id_opcion`),
  UNIQUE KEY `uq_opcion_atributo` (`id_atributo`, `valor`),
  CONSTRAINT `fk_opciones_atributo`
    FOREIGN KEY (`id_atributo`) REFERENCES `atributos` (`id_atributo`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `inventario_atributos` (
  `id_valor` int NOT NULL AUTO_INCREMENT,
  `id_inventario_fisico` int NOT NULL,
  `id_atributo` int NOT NULL,
  `id_opcion` int DEFAULT NULL,
  `valor_texto` varchar(500) DEFAULT NULL,
  `valor_numero` decimal(15,4) DEFAULT NULL,
  `valor_fecha` date DEFAULT NULL,
  `valor_booleano` tinyint(1) DEFAULT NULL,
  `fecha_actualizacion` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_valor`),
  UNIQUE KEY `uq_valor_atributo` (`id_inventario_fisico`, `id_atributo`),
  KEY `idx_valor_atributo` (`id_atributo`),
  KEY `idx_valor_opcion` (`id_opcion`),
  CONSTRAINT `fk_valores_activo`
    FOREIGN KEY (`id_inventario_fisico`) REFERENCES `inventario_fisico` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_valores_atributo`
    FOREIGN KEY (`id_atributo`) REFERENCES `atributos` (`id_atributo`) ON DELETE CASCADE,
  CONSTRAINT `fk_valores_opcion`
    FOREIGN KEY (`id_opcion`) REFERENCES `atributo_opciones` (`id_opcion`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `inventario_atributo_opciones` (
  `id_valor_opcion` int NOT NULL AUTO_INCREMENT,
  `id_inventario_fisico` int NOT NULL,
  `id_atributo` int NOT NULL,
  `id_opcion` int NOT NULL,
  PRIMARY KEY (`id_valor_opcion`),
  UNIQUE KEY `uq_valor_opcion` (`id_inventario_fisico`, `id_atributo`, `id_opcion`),
  KEY `idx_valor_opcion_atributo` (`id_atributo`),
  CONSTRAINT `fk_multi_activo`
    FOREIGN KEY (`id_inventario_fisico`) REFERENCES `inventario_fisico` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_multi_atributo`
    FOREIGN KEY (`id_atributo`) REFERENCES `atributos` (`id_atributo`) ON DELETE CASCADE,
  CONSTRAINT `fk_multi_opcion`
    FOREIGN KEY (`id_opcion`) REFERENCES `atributo_opciones` (`id_opcion`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Evidencias fotograficas o documentales por activo fisico.
CREATE TABLE IF NOT EXISTS `activo_evidencias` (
  `id_evidencia` int NOT NULL AUTO_INCREMENT,
  `id_inventario_fisico` int NOT NULL,
  `ruta` varchar(500) NOT NULL,
  `tipo` varchar(30) NOT NULL DEFAULT 'foto',
  `descripcion` varchar(255) DEFAULT NULL,
  `usuario_cedula` int DEFAULT NULL,
  `fecha_creacion` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_evidencia`),
  KEY `idx_evidencias_activo` (`id_inventario_fisico`),
  KEY `idx_evidencias_usuario` (`usuario_cedula`),
  CONSTRAINT `fk_evidencias_activo`
    FOREIGN KEY (`id_inventario_fisico`) REFERENCES `inventario_fisico` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_evidencias_usuario`
    FOREIGN KEY (`usuario_cedula`) REFERENCES `usuarios` (`usuario_cedula`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE `marca`
  ADD COLUMN `activo` tinyint(1) NOT NULL DEFAULT 1;

ALTER TABLE `modelo_marca`
  ADD COLUMN `activo` tinyint(1) NOT NULL DEFAULT 1;
