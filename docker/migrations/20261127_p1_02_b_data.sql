-- P1-02 / Fase B: datos, catalogos y migracion de la informacion existente.
-- Ejecutar con: mysql <base> < 20261127_p1_02_b_data.sql

-- Categorias raiz del diccionario.
INSERT IGNORE INTO `categorias` (`id_categoria`, `nombre`, `descripcion`, `activo`) VALUES
  (1, 'Tecnología e Infraestructura', 'Equipos de tecnología, comunicaciones y respaldo', 1),
  (2, 'Muebles y Enseres', 'Mobiliario y dotación de oficinas y aulas', 1),
  (3, 'Herramientas e Insumos', 'Herramientas y equipos de campo', 1),
  (4, 'Textos y Publicaciones', 'Material bibliográfico y didáctico', 1);

-- Las 5 categorias existentes pasan a ser subcategorias de Tecnología.
UPDATE `categorias_equipos`
SET `id_categoria_padre` = 1
WHERE `id_categoria` IN (1,2,3,4,5) AND `id_categoria_padre` IS NULL;

-- Subcategorias nuevas del Modulo 1.
INSERT IGNORE INTO `categorias_equipos`
  (`id_categoria`, `id_categoria_padre`, `nombre_categoria`, `descripcion`, `activo`) VALUES
  (6, 1, 'Monitores', 'Pantallas y monitores de video', 1),
  (7, 1, 'Impresoras', 'Equipos de impresión', 1),
  (8, 1, 'Escáneres', 'Equipos de digitalización', 1),
  (9, 2, 'Escritorios y Mesas', 'Muebles de trabajo y reunión', 1),
  (10, 2, 'Sillas y Asientos', 'Sillas, bancas y asientos', 1),
  (11, 2, 'Archivadores y Estanterías', 'Almacenamiento y archivo', 1),
  (12, 2, 'Mobiliario de Aula', 'Dotación de aulas y talleres', 1),
  (13, 3, 'Herramienta Eléctrica/Inalámbrica', 'Herramientas con alimentación eléctrica o batería', 1),
  (14, 3, 'Herramienta Manual', 'Herramientas de operación manual', 1),
  (15, 3, 'Equipos de Campo/Jardinería', 'Equipos para trabajo de campo', 1),
  (16, 3, 'Kits Operativos', 'Kits y conjuntos de herramientas', 1),
  (17, 4, 'Cartillas Pedagógicas', 'Cartillas y material de formación', 1),
  (18, 4, 'Libros Institucionales', 'Libros y publicaciones de FUNDAEC', 1),
  (19, 4, 'Guías de Estudio', 'Guías y material de apoyo', 1),
  (20, 4, 'Material Didáctico', 'Material didáctico y de aula', 1);

-- Catalogo provisional de municipios y sedes.
-- La sede y las areas deben ser confirmadas por FUNDAEC en el levantamiento oficial.
INSERT IGNORE INTO `municipios`
  (`id_municipio`, `nombre`, `departamento`, `codigo_dane`, `activo`) VALUES
  (1, 'Cali', 'Valle del Cauca', '76001', 1);

UPDATE `sedes` SET `id_municipio` = 1 WHERE `id_municipio` IS NULL;

INSERT IGNORE INTO `pisos` (`id_piso`, `id_sede`, `nombre`, `activo`) VALUES
  (1, 1, 'Piso 1', 1),
  (2, 2, 'Piso 1', 1);

INSERT IGNORE INTO `areas` (`id_area`, `id_piso`, `nombre`, `descripcion`, `activo`) VALUES
  (1, 1, 'Oficina Principal', 'Sede administrativa central', 1),
  (2, 1, 'Sala de Sistemas', 'Area de servidores y redes', 1),
  (3, 1, 'Bodega', 'Almacenamiento de equipos', 1),
  (4, 1, 'Recepcion', 'Area de atencion al publico', 1),
  (5, 2, 'Sucursal Norte', 'Oficina secundaria', 1);

-- Migracion de la ubicacion plana a la jerarquia nueva.
UPDATE `inventario`
SET `id_area` = `id_ubicacion`
WHERE `id_area` IS NULL AND `id_ubicacion` IS NOT NULL;

UPDATE `inventario_fisico` f
JOIN `inventario` i ON i.id_inventario = f.id_inventario
SET f.`id_area` = i.`id_area`
WHERE f.`id_area` IS NULL AND i.`id_area` IS NOT NULL;

-- Estados base del diccionario, conservando los estados operativos actuales.
INSERT IGNORE INTO `estados_base` (`id_estado_base`, `nombre`, `activo`) VALUES
  (1, 'Stock', 1),
  (2, 'En Uso', 1),
  (3, 'En Mantenimiento', 1),
  (4, 'Dado de Baja', 1);

UPDATE `estado_inventario`
SET `id_estado_base` = CASE `id`
  WHEN 1 THEN 1
  WHEN 2 THEN 3
  WHEN 3 THEN 3
  WHEN 4 THEN 2
  WHEN 5 THEN 2
  ELSE `id_estado_base`
END
WHERE `id_estado_base` IS NULL;

INSERT IGNORE INTO `estado_inventario` (`id`, `nombre`, `id_estado_base`) VALUES
  (6, 'DADO DE BAJA', 4);

-- Atributos dinamicos de las subcategorias de Tecnologia.
INSERT IGNORE INTO `atributos`
  (`id_atributo`, `id_categoria`, `nombre`, `tipo_dato`, `requerido`, `orden`, `activo`) VALUES
  (1, 1, 'Procesador', 'texto', 1, 10, 1),
  (2, 1, 'Sistema Operativo', 'texto', 1, 20, 1),
  (3, 1, 'Tipo de computadora', 'opcion', 1, 30, 1),
  (4, 1, 'RAM', 'texto', 0, 40, 1),
  (5, 1, 'Disco', 'texto', 0, 50, 1),
  (6, 2, 'Soporte VLAN y QoS', 'booleano', 0, 10, 1),
  (7, 2, 'Administrable', 'booleano', 0, 20, 1),
  (8, 2, 'Puertos', 'numero', 0, 30, 1),
  (9, 2, 'Firewall integrado', 'booleano', 0, 40, 1),
  (10, 2, 'VPN soportada', 'booleano', 0, 50, 1),
  (11, 4, 'Firewall integrado', 'booleano', 0, 10, 1),
  (12, 4, 'VPN soportada', 'booleano', 0, 20, 1),
  (13, 4, 'Resolución', 'texto', 0, 30, 1),
  (14, 5, 'Autonomía', 'texto', 0, 10, 1),
  (15, 5, 'Capacidad VA', 'numero', 0, 20, 1),
  (16, 6, 'Tamaño en pulgadas', 'numero', 1, 10, 1),
  (17, 6, 'Entradas de video', 'opcion_multiple', 0, 20, 1),
  (18, 7, 'Tipo de impresora', 'texto', 1, 10, 1),
  (19, 7, 'Tecnología de impresión', 'texto', 0, 20, 1),
  (20, 7, 'Tamaño de papel soportado', 'opcion_multiple', 0, 30, 1),
  (21, 7, 'Conectividad', 'opcion_multiple', 0, 40, 1),
  (22, 7, 'Velocidad (ppm)', 'numero', 0, 50, 1),
  (23, 7, 'Resolución (dpi)', 'texto', 0, 60, 1),
  (24, 8, 'Tipo de escáner', 'texto', 1, 10, 1),
  (25, 8, 'Resolución (dpi)', 'texto', 0, 20, 1),
  (26, 8, 'Velocidad (ppm)', 'numero', 0, 30, 1),
  (27, 8, 'Tamaño máximo de papel', 'texto', 0, 40, 1),
  (28, 8, 'Conectividad', 'opcion_multiple', 0, 50, 1);

INSERT IGNORE INTO `atributo_opciones` (`id_atributo`, `valor`, `orden`, `activo`) VALUES
  (3, 'Portátil', 10, 1),
  (3, 'Desktop', 20, 1),
  (3, 'Todo en Uno', 30, 1),
  (3, 'Servidor', 40, 1),
  (17, 'VGA', 10, 1),
  (17, 'HDMI', 20, 1),
  (17, 'DisplayPort', 30, 1),
  (17, 'DVI', 40, 1),
  (17, 'USB-C', 50, 1),
  (20, 'A4', 10, 1),
  (20, 'Carta', 20, 1),
  (20, 'Oficio', 30, 1),
  (20, 'Etiqueta', 40, 1),
  (20, 'Personalizado', 50, 1),
  (21, 'USB', 10, 1),
  (21, 'Ethernet', 20, 1),
  (21, 'Wi-Fi', 30, 1),
  (21, 'Bluetooth', 40, 1),
  (21, 'Serial/Paralelo', 50, 1),
  (28, 'USB', 10, 1),
  (28, 'Ethernet', 20, 1),
  (28, 'Wi-Fi', 30, 1),
  (28, 'Bluetooth', 40, 1),
  (28, 'Otro', 50, 1);

-- Migracion de las 10 especificaciones historicas a atributos dinamicos.
CREATE TEMPORARY TABLE `_p1_02_spec_map` (
  `id_especificacion` int NOT NULL PRIMARY KEY,
  `id_atributo` int NOT NULL,
  `valor_texto` varchar(500) DEFAULT NULL,
  `valor_booleano` tinyint(1) DEFAULT NULL
);

INSERT INTO `_p1_02_spec_map`
  (`id_especificacion`, `id_atributo`, `valor_texto`, `valor_booleano`) VALUES
  (1, 1, 'Intel Core i7 11th Gen', NULL),
  (2, 4, '16GB DDR4', NULL),
  (3, 5, 'SSD 512GB', NULL),
  (4, 1, 'Intel Core i5', NULL),
  (5, 4, '8GB', NULL),
  (6, 6, NULL, 1),
  (7, 7, NULL, 1),
  (8, 9, NULL, 1),
  (9, 10, NULL, 1),
  (10, 14, '45 minutos', NULL);

INSERT INTO `inventario_atributos`
  (`id_inventario_fisico`, `id_atributo`, `valor_texto`, `valor_booleano`)
SELECT e.`id_inventario`, m.`id_atributo`, m.`valor_texto`, m.`valor_booleano`
FROM `especificaciones` e
JOIN `_p1_02_spec_map` m ON m.`id_especificacion` = e.`id_especificacion`
ON DUPLICATE KEY UPDATE
  `valor_texto` = VALUES(`valor_texto`),
  `valor_booleano` = VALUES(`valor_booleano`);

DROP TEMPORARY TABLE `_p1_02_spec_map`;
