-- ============================================================================
-- Categoria SST (Seguridad y Salud en el Trabajo) para inventario fisico:
-- subcategorias 31-36, atributos EAV y opciones de seleccion.
-- Ejecutar UNA SOLA VEZ sobre una base de datos existente.
-- Para instalaciones nuevas, docker/database.sql ya contiene estos datos.
-- ============================================================================

SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS `schema_migrations` (
  `version` varchar(100) NOT NULL,
  `applied_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`version`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Categoria y subcategorias SST
-- ----------------------------------------------------------------------------
INSERT INTO `categorias_equipos` (`id_categoria`, `nombre_categoria`, `descripcion`) VALUES
(11, 'Seguridad y Salud en el Trabajo (SST)', 'Extintores, camillas, botiquines, EPP, señalización y equipos de emergencia')
ON DUPLICATE KEY UPDATE
  `nombre_categoria` = VALUES(`nombre_categoria`),
  `descripcion` = VALUES(`descripcion`);

INSERT INTO `subcategorias_equipos` (`id_subcategoria`, `id_categoria`, `nombre_subcategoria`, `slug`) VALUES
(31, 11, 'Extintor', 'extintor'),
(32, 11, 'Camilla', 'camilla'),
(33, 11, 'Botiquín', 'botiquin'),
(34, 11, 'Elementos de protección personal (EPP)', 'epp'),
(35, 11, 'Señalización', 'senalizacion'),
(36, 11, 'Equipo de emergencia', 'equipo_emergencia')
ON DUPLICATE KEY UPDATE
  `id_categoria` = VALUES(`id_categoria`),
  `nombre_subcategoria` = VALUES(`nombre_subcategoria`),
  `slug` = VALUES(`slug`);

-- ----------------------------------------------------------------------------
-- Atributos por subcategoria SST
-- ----------------------------------------------------------------------------
INSERT INTO `atributos`
  (`id_atributo`, `id_categoria`, `id_subcategoria`, `nombre`, `slug`, `tipo_dato`, `unidad`, `requerido`, `orden`, `activo`)
VALUES
-- Extintor (31)
(42, 11, 31, 'Tipo de extintor', 'tipo_extintor', 'opcion', NULL, 0, 1, 1),
(43, 11, 31, 'Capacidad', 'capacidad_extintor', 'texto', NULL, 0, 2, 1),
(44, 11, 31, 'Fecha de última recarga', 'fecha_ultima_recarga', 'texto', NULL, 0, 3, 1),
(45, 11, 31, 'Frecuencia de recarga', 'frecuencia_recarga_meses', 'numero', 'meses', 0, 4, 1),
(46, 11, 31, 'Próximo vencimiento', 'fecha_proximo_vencimiento', 'texto', NULL, 0, 5, 1),
(47, 11, 31, 'Estado de presión', 'estado_presion', 'opcion', NULL, 0, 6, 1),
(48, 11, 31, 'Responsable de inspección', 'responsable_inspeccion', 'texto', NULL, 0, 7, 1),
-- Camilla (32)
(49, 11, 32, 'Tipo de camilla', 'tipo_camilla', 'opcion', NULL, 0, 1, 1),
(50, 11, 32, 'Capacidad de carga', 'capacidad_carga_kg', 'numero', 'kg', 0, 2, 1),
(51, 11, 32, 'Material de la camilla', 'material_camilla', 'texto', NULL, 0, 3, 1),
(52, 11, 32, 'Dimensiones', 'dimensiones', 'texto', NULL, 0, 4, 1),
(53, 11, 32, 'Fecha de última inspección', 'fecha_ultima_inspeccion', 'texto', NULL, 0, 5, 1),
(54, 11, 32, 'Frecuencia de inspección', 'frecuencia_inspeccion_meses', 'numero', 'meses', 0, 6, 1),
(55, 11, 32, 'Próxima inspección', 'fecha_proxima_inspeccion', 'texto', NULL, 0, 7, 1),
(56, 11, 32, 'Accesorios', 'accesorios', 'texto', NULL, 0, 8, 1),
-- Botiquín (33)
(57, 11, 33, 'Tipo de botiquín', 'tipo_botiquin', 'opcion', NULL, 0, 1, 1),
(58, 11, 33, 'Contenido del botiquín', 'contenido_botiquin', 'texto', NULL, 0, 2, 1),
(59, 11, 33, 'Fecha de vencimiento de insumos', 'fecha_vencimiento_insumos', 'texto', NULL, 0, 3, 1),
(60, 11, 33, 'Frecuencia de revisión', 'frecuencia_revision_meses', 'numero', 'meses', 0, 4, 1),
(61, 11, 33, 'Responsable del botiquín', 'responsable_botiquin', 'texto', NULL, 0, 5, 1),
-- EPP (34)
(62, 11, 34, 'Tipo de EPP', 'tipo_epp', 'opcion_multiple', NULL, 0, 1, 1),
(63, 11, 34, 'Talla', 'talla_epp', 'texto', NULL, 0, 2, 1),
(64, 11, 34, 'Fecha de entrega', 'fecha_entrega_epp', 'texto', NULL, 0, 3, 1),
(65, 11, 34, 'Fecha de vencimiento', 'fecha_vencimiento_epp', 'texto', NULL, 0, 4, 1),
(66, 11, 34, 'Frecuencia de reposición', 'frecuencia_reposicion_meses', 'numero', 'meses', 0, 5, 1),
(67, 11, 34, 'Responsable de entrega', 'responsable_entrega_epp', 'texto', NULL, 0, 6, 1),
-- Señalización (35)
(68, 11, 35, 'Tipo de señalización', 'tipo_senalizacion', 'opcion', NULL, 0, 1, 1),
(69, 11, 35, 'Material', 'material_senal', 'texto', NULL, 0, 2, 1),
(70, 11, 35, 'Dimensiones', 'dimensiones_senal', 'texto', NULL, 0, 3, 1),
(71, 11, 35, 'Cantidad', 'cantidad_senal', 'numero', NULL, 0, 4, 1),
(72, 11, 35, 'Fecha de instalación', 'fecha_instalacion_senal', 'texto', NULL, 0, 5, 1),
(73, 11, 35, 'Estado de la señal', 'estado_senal', 'opcion', NULL, 0, 6, 1),
-- Equipo de emergencia (36)
(74, 11, 36, 'Tipo de equipo de emergencia', 'tipo_equipo_emergencia', 'opcion', NULL, 0, 1, 1),
(75, 11, 36, 'Fecha de última revisión', 'fecha_ultima_revision', 'texto', NULL, 0, 2, 1),
(76, 11, 36, 'Frecuencia de revisión', 'frecuencia_revision_meses', 'numero', 'meses', 0, 3, 1),
(77, 11, 36, 'Próxima revisión', 'fecha_proxima_revision', 'texto', NULL, 0, 4, 1),
(78, 11, 36, 'Accesorios', 'accesorios_equipo', 'texto', NULL, 0, 5, 1),
(79, 11, 36, 'Responsable', 'responsable_equipo', 'texto', NULL, 0, 6, 1)
ON DUPLICATE KEY UPDATE
  `id_categoria` = VALUES(`id_categoria`),
  `id_subcategoria` = VALUES(`id_subcategoria`),
  `nombre` = VALUES(`nombre`),
  `slug` = VALUES(`slug`),
  `tipo_dato` = VALUES(`tipo_dato`),
  `unidad` = VALUES(`unidad`),
  `requerido` = VALUES(`requerido`),
  `orden` = VALUES(`orden`),
  `activo` = VALUES(`activo`);

-- ----------------------------------------------------------------------------
-- Opciones de los atributos de tipo opcion / opcion_multiple
-- ----------------------------------------------------------------------------
INSERT INTO `atributo_opciones`
  (`id_opcion`, `id_atributo`, `valor`, `orden`, `activo`)
VALUES
-- tipo_extintor (42)
(57, 42, 'Polvo químico seco ABC', 1, 1),
(58, 42, 'CO2', 2, 1),
(59, 42, 'Agua presurizada', 3, 1),
(60, 42, 'Espuma AFFF', 4, 1),
(61, 42, 'Clase K', 5, 1),
(62, 42, 'Halón', 6, 1),
(63, 42, 'Otro', 7, 1),
-- estado_presion (47)
(64, 47, 'Óptima', 1, 1),
(65, 47, 'Baja', 2, 1),
(66, 47, 'Requiere recarga', 3, 1),
-- tipo_camilla (49)
(67, 49, 'Rígida', 1, 1),
(68, 49, 'Plegable', 2, 1),
(69, 49, 'Tabla espinal', 3, 1),
(70, 49, 'Cuchara', 4, 1),
(71, 49, 'Otro', 5, 1),
-- tipo_botiquin (57)
(72, 57, 'Portátil', 1, 1),
(73, 57, 'Fijo', 2, 1),
(74, 57, 'Vehículo', 3, 1),
(75, 57, 'Otro', 4, 1),
-- tipo_epp (62)
(76, 62, 'Casco', 1, 1),
(77, 62, 'Guantes', 2, 1),
(78, 62, 'Gafas de protección', 3, 1),
(79, 62, 'Protección auditiva', 4, 1),
(80, 62, 'Arnés de seguridad', 5, 1),
(81, 62, 'Botas de seguridad', 6, 1),
(82, 62, 'Mascarilla', 7, 1),
(83, 62, 'Otro', 8, 1),
-- tipo_senalizacion (68)
(84, 68, 'Evacuación', 1, 1),
(85, 68, 'Prohibición', 2, 1),
(86, 68, 'Obligación', 3, 1),
(87, 68, 'Advertencia', 4, 1),
(88, 68, 'Emergencia', 5, 1),
(89, 68, 'Otro', 6, 1),
-- estado_senal (73)
(90, 73, 'Legible', 1, 1),
(91, 73, 'Deteriorada', 2, 1),
(92, 73, 'No legible', 3, 1),
-- tipo_equipo_emergencia (74)
(93, 74, 'DEA', 1, 1),
(94, 74, 'Lavaojos', 2, 1),
(95, 74, 'Ducha de emergencia', 3, 1),
(96, 74, 'Inmovilizador', 4, 1),
(97, 74, 'Collarín', 5, 1),
(98, 74, 'Kit de derrames', 6, 1),
(99, 74, 'Otro', 7, 1)
ON DUPLICATE KEY UPDATE
  `id_atributo` = VALUES(`id_atributo`),
  `valor` = VALUES(`valor`),
  `orden` = VALUES(`orden`),
  `activo` = VALUES(`activo`);

INSERT INTO `schema_migrations` (`version`, `applied_at`)
SELECT '20261219_p7_sst_inventario', NOW()
WHERE NOT EXISTS (
  SELECT 1 FROM `schema_migrations` WHERE `version` = '20261219_p7_sst_inventario'
);
