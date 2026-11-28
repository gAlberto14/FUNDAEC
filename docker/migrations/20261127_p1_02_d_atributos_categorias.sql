-- P1-02 / Fase D: atributos dinamicos de las categorias 2, 3 y 4.
-- Complementa el diccionario de datos del Modulo 1.
-- Ejecutar con: mysql <base> < 20261127_p1_02_d_atributos_categorias.sql

-- Muebles y Enseres (subcategorias 9 a 12).
INSERT IGNORE INTO `atributos`
  (`id_atributo`, `id_categoria`, `nombre`, `tipo_dato`, `requerido`, `orden`, `activo`) VALUES
  (29, 9, 'Material predominante', 'opcion', 0, 10, 1),
  (30, 9, 'Color', 'texto', 0, 20, 1),
  (31, 9, 'Dimensiones aproximadas', 'texto', 0, 30, 1),
  (32, 9, 'Cantidad por lote', 'numero', 0, 40, 1),
  (33, 10, 'Material predominante', 'opcion', 0, 10, 1),
  (34, 10, 'Color', 'texto', 0, 20, 1),
  (35, 10, 'Dimensiones aproximadas', 'texto', 0, 30, 1),
  (36, 10, 'Cantidad por lote', 'numero', 0, 40, 1),
  (37, 11, 'Material predominante', 'opcion', 0, 10, 1),
  (38, 11, 'Color', 'texto', 0, 20, 1),
  (39, 11, 'Dimensiones aproximadas', 'texto', 0, 30, 1),
  (40, 11, 'Cantidad por lote', 'numero', 0, 40, 1),
  (41, 12, 'Material predominante', 'opcion', 0, 10, 1),
  (42, 12, 'Color', 'texto', 0, 20, 1),
  (43, 12, 'Dimensiones aproximadas', 'texto', 0, 30, 1),
  (44, 12, 'Cantidad por lote', 'numero', 0, 40, 1),
  (45, 13, 'Marca', 'texto', 0, 10, 1),
  (46, 13, 'Tipo de alimentación', 'opcion', 0, 20, 1),
  (47, 13, 'Potencia/Voltaje', 'texto', 0, 30, 1),
  (48, 13, 'Unidad de medida', 'opcion', 0, 40, 1),
  (49, 13, 'Accesorios', 'texto', 0, 50, 1),
  (50, 14, 'Marca', 'texto', 0, 10, 1),
  (51, 14, 'Tipo de alimentación', 'opcion', 0, 20, 1),
  (52, 14, 'Potencia/Voltaje', 'texto', 0, 30, 1),
  (53, 14, 'Unidad de medida', 'opcion', 0, 40, 1),
  (54, 14, 'Accesorios', 'texto', 0, 50, 1),
  (55, 15, 'Marca', 'texto', 0, 10, 1),
  (56, 15, 'Tipo de alimentación', 'opcion', 0, 20, 1),
  (57, 15, 'Potencia/Voltaje', 'texto', 0, 30, 1),
  (58, 15, 'Unidad de medida', 'opcion', 0, 40, 1),
  (59, 15, 'Accesorios', 'texto', 0, 50, 1),
  (60, 16, 'Marca', 'texto', 0, 10, 1),
  (61, 16, 'Tipo de alimentación', 'opcion', 0, 20, 1),
  (62, 16, 'Potencia/Voltaje', 'texto', 0, 30, 1),
  (63, 16, 'Unidad de medida', 'opcion', 0, 40, 1),
  (64, 16, 'Accesorios', 'texto', 0, 50, 1),
  (65, 17, 'Título de la obra', 'texto', 0, 10, 1),
  (66, 17, 'ISBN o referencia editorial', 'texto', 0, 20, 1),
  (67, 17, 'Edición/Año', 'texto', 0, 30, 1),
  (68, 17, 'Cantidad en stock', 'numero', 0, 40, 1),
  (69, 17, 'Estantería/Pasillo', 'texto', 0, 50, 1),
  (70, 17, 'Valor unitario/lote', 'numero', 0, 60, 1),
  (71, 18, 'Título de la obra', 'texto', 0, 10, 1),
  (72, 18, 'ISBN o referencia editorial', 'texto', 0, 20, 1),
  (73, 18, 'Edición/Año', 'texto', 0, 30, 1),
  (74, 18, 'Cantidad en stock', 'numero', 0, 40, 1),
  (75, 18, 'Estantería/Pasillo', 'texto', 0, 50, 1),
  (76, 18, 'Valor unitario/lote', 'numero', 0, 60, 1),
  (77, 19, 'Título de la obra', 'texto', 0, 10, 1),
  (78, 19, 'ISBN o referencia editorial', 'texto', 0, 20, 1),
  (79, 19, 'Edición/Año', 'texto', 0, 30, 1),
  (80, 19, 'Cantidad en stock', 'numero', 0, 40, 1),
  (81, 19, 'Estantería/Pasillo', 'texto', 0, 50, 1),
  (82, 19, 'Valor unitario/lote', 'numero', 0, 60, 1),
  (83, 20, 'Título de la obra', 'texto', 0, 10, 1),
  (84, 20, 'ISBN o referencia editorial', 'texto', 0, 20, 1),
  (85, 20, 'Edición/Año', 'texto', 0, 30, 1),
  (86, 20, 'Cantidad en stock', 'numero', 0, 40, 1),
  (87, 20, 'Estantería/Pasillo', 'texto', 0, 50, 1),
  (88, 20, 'Valor unitario/lote', 'numero', 0, 60, 1);

INSERT IGNORE INTO `atributo_opciones` (`id_atributo`, `valor`, `orden`, `activo`) VALUES
  (29, 'Madera', 10, 1), (29, 'Metal', 20, 1), (29, 'Polipropileno', 30, 1), (29, 'Mixto', 40, 1),
  (33, 'Madera', 10, 1), (33, 'Metal', 20, 1), (33, 'Polipropileno', 30, 1), (33, 'Mixto', 40, 1),
  (37, 'Madera', 10, 1), (37, 'Metal', 20, 1), (37, 'Polipropileno', 30, 1), (37, 'Mixto', 40, 1),
  (41, 'Madera', 10, 1), (41, 'Metal', 20, 1), (41, 'Polipropileno', 30, 1), (41, 'Mixto', 40, 1),
  (46, 'Manual', 10, 1), (46, 'Eléctrica 110V', 20, 1), (46, 'Eléctrica 220V', 30, 1), (46, 'Batería', 40, 1), (46, 'Combustión', 50, 1),
  (51, 'Manual', 10, 1), (51, 'Eléctrica 110V', 20, 1), (51, 'Eléctrica 220V', 30, 1), (51, 'Batería', 40, 1), (51, 'Combustión', 50, 1),
  (56, 'Manual', 10, 1), (56, 'Eléctrica 110V', 20, 1), (56, 'Eléctrica 220V', 30, 1), (56, 'Batería', 40, 1), (56, 'Combustión', 50, 1),
  (61, 'Manual', 10, 1), (61, 'Eléctrica 110V', 20, 1), (61, 'Eléctrica 220V', 30, 1), (61, 'Batería', 40, 1), (61, 'Combustión', 50, 1),
  (48, 'Unidad', 10, 1), (48, 'Kit', 20, 1), (48, 'Caja', 30, 1),
  (53, 'Unidad', 10, 1), (53, 'Kit', 20, 1), (53, 'Caja', 30, 1),
  (58, 'Unidad', 10, 1), (58, 'Kit', 20, 1), (58, 'Caja', 30, 1),
  (63, 'Unidad', 10, 1), (63, 'Kit', 20, 1), (63, 'Caja', 30, 1);

INSERT INTO `schema_migrations` (`version`, `applied_at`)
SELECT '20261127_p1_02_d_atributos', NOW()
WHERE NOT EXISTS (
  SELECT 1 FROM `schema_migrations` WHERE `version` = '20261127_p1_02_d_atributos'
);
