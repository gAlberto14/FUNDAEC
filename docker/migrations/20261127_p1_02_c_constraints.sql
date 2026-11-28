-- P1-02 / Fase C: consolidacion de restricciones y retiro del esquema plano.
-- Aplicar SOLO despues de actualizar el codigo a id_area y atributos dinamicos.
-- Ejecutar con: mysql <base> < 20261127_p1_02_c_constraints.sql

ALTER TABLE `marca`
  ADD UNIQUE KEY `uq_marca_nombre` (`mar_nombre`);

ALTER TABLE `modelo_marca`
  ADD UNIQUE KEY `uq_modelo_marca` (`mar_id`, `mod_nombre`);

ALTER TABLE `sedes`
  MODIFY COLUMN `id_municipio` int NOT NULL,
  ADD UNIQUE KEY `uq_sede_municipio` (`id_municipio`, `nombre`);

ALTER TABLE `categorias_equipos`
  MODIFY COLUMN `id_categoria_padre` int NOT NULL,
  ADD UNIQUE KEY `uq_subcategoria` (`id_categoria_padre`, `nombre_categoria`);

ALTER TABLE `inventario_fisico`
  MODIFY COLUMN `id_area` int NOT NULL,
  MODIFY COLUMN `codigo` varchar(100) NOT NULL,
  ADD UNIQUE KEY `uq_inventario_fisico_codigo` (`codigo`);

ALTER TABLE `estado_inventario`
  MODIFY COLUMN `id_estado_base` int NOT NULL;

-- Retiro del esquema de ubicacion plano. Los datos ya fueron migrados a areas.
ALTER TABLE `inventario` DROP FOREIGN KEY `inventario_ubicacion_FK`;
ALTER TABLE `inventario` DROP COLUMN `id_ubicacion`;
DROP TABLE `ubicacion`;

-- Retiro de la tabla de especificaciones de texto; sus datos quedaron en
-- inventario_atributos / atributos.
DROP TABLE `especificaciones`;

INSERT INTO `schema_migrations` (`version`, `applied_at`)
SELECT '20261127_p1_02', NOW()
WHERE NOT EXISTS (
  SELECT 1 FROM `schema_migrations` WHERE `version` = '20261127_p1_02'
);
