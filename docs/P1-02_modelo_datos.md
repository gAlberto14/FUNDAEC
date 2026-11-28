# P1-02 — Contrato de datos

Documento de referencia para P1-05 y P2. Resume las tablas creadas o modificadas
en P1-02 y las convenciones que deben respetar los formularios administrativos.

## 1. Categorías y subcategorías

- `categorias`: las 4 categorías raíz del Módulo 1.
  - Tecnología e Infraestructura
  - Muebles y Enseres
  - Herramientas e Insumos
  - Textos y Publicaciones
- `categorias_equipos`: catálogo de **subcategorías**. Conserva el nombre histórico
  de la tabla para no romper reportes existentes.
  - `id_categoria`: PK de la subcategoría.
  - `id_categoria_padre`: FK a `categorias.id_categoria`.
  - `activo`: baja lógica.
- `inventario_fisico.id_categoria` sigue apuntando a la subcategoría.

## 2. Ubicación

- `municipios(id_municipio, nombre, departamento, codigo_dane, activo)`
- `sedes(id, id_municipio, nombre, direccion, activo)`
- `pisos(id_piso, id_sede, nombre, activo)`
- `areas(id_area, id_piso, nombre, descripcion, activo)`

Reglas:

- `inventario.id_area`: ubicación por defecto del lote o activo maestro.
- `inventario_fisico.id_area`: ubicación exacta de la unidad física. Es obligatoria.
- Para mostrar la jerarquía: `areas -> pisos -> sedes -> municipios`.
- `sedes.id_municipio` e `inventario_fisico.id_area` son `NOT NULL`.

## 3. Activos

- `inventario_fisico`:
  - `codigo`: obligatorio y único.
  - `serial`: opcional y único cuando existe (permite lotes sin serial).
  - `cantidad` y `unidad_medida`: soporte para activos por lote.
  - `marca` y `modelo`: opcionales para categorías que no los usan.
  - `id_area`: ubicación de la unidad.
- `activo_evidencias`:
  - `id_inventario_fisico`, `ruta`, `tipo`, `descripcion`, `usuario_cedula`, `fecha_creacion`.
  - Permite varias fotos o documentos por activo.

## 4. Especificaciones dinámicas

- `atributos`: definición por subcategoría.
  - `id_categoria` = subcategoría (`categorias_equipos.id_categoria`).
  - `tipo_dato`: `texto`, `numero`, `fecha`, `booleano`, `opcion`, `opcion_multiple`.
  - `requerido`, `orden`, `activo`.
- `atributo_opciones`: valores permitidos para atributos de tipo opción.
- `inventario_atributos`: valor escalar por unidad física y atributo.
  - `id_opcion` para selección simple.
  - `valor_texto`, `valor_numero`, `valor_fecha`, `valor_booleano` según el tipo.
- `inventario_atributo_opciones`: selección múltiple por unidad y atributo.

Regla: un atributo pertenece a una subcategoría; una unidad física solo puede
tener valores de atributos de su subcategoría.

## 5. Estados

- `estados_base`: Stock, En Uso, En Mantenimiento, Dado de Baja.
- `estado_inventario.id_estado_base`: mapea los estados operativos actuales.
  - DISPONIBLE -> Stock
  - ALQUILER / PRESTAMO -> En Uso
  - MANTENIMIENTO / NO DISPONIBLE -> En Mantenimiento
  - DADO DE BAJA -> Dado de Baja

## 6. Datos provisionales a confirmar con FUNDAEC

- `municipios` solo tiene Cali / Valle del Cauca.
- Ambas sedes se asignaron provisionalmente a Cali.
- Las 5 áreas actuales se mapearon a Piso 1 de cada sede.
- La sede oficial, pisos y áreas deben validarse en el levantamiento.

## 7. Migraciones

Orden de ejecución:

1. `20261127_p1_02_a_schema.sql`
2. `20261127_p1_02_b_data.sql`
3. `20261127_p1_02_c_constraints.sql`
4. `20261127_p1_02_d_atributos_categorias.sql`
5. `20261127_p1_03_login.sql`

En Docker se montan en `/docker-entrypoint-initdb.d/` después de `init.sql`.
