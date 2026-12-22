<?php
namespace App\Controller;

use App\Models\Database;
use PDO;

class InventarioFisicoController
{
    /**
     * Listado de activos fisicos individuales (ya no se agrupan por lotes).
     */
    public function index()
    {
        $db = (new Database())->getConnection();

        $filtros = [
            'q' => trim((string) ($_GET['q'] ?? '')),
            'categoria' => max(0, (int) ($_GET['categoria'] ?? 0)),
            'estado' => max(0, (int) ($_GET['estado'] ?? 0)),
            'sede' => max(0, (int) ($_GET['sede'] ?? 0)),
            'orden' => (string) ($_GET['orden'] ?? 'recientes'),
        ];
        if (!in_array($filtros['orden'], ['recientes', 'nombre_asc', 'nombre_desc', 'codigo_asc'], true)) {
            $filtros['orden'] = 'recientes';
        }
        $porPagina = 10;
        $paginaActual = max(1, (int) ($_GET['pagina'] ?? 1));

        $desdeSql = "FROM inventario_fisico f
                     JOIN inventario i ON f.id_inventario = i.id_inventario
                     LEFT JOIN categorias_equipos c ON f.id_categoria = c.id_categoria
                     LEFT JOIN subcategorias_equipos s ON f.id_subcategoria = s.id_subcategoria
                     LEFT JOIN marca m ON f.marca = m.mar_id
                     LEFT JOIN sedes se ON f.id_sede = se.id
                     LEFT JOIN cat_municipios mu ON f.id_municipio = mu.id_municipio
                     LEFT JOIN cat_pisos pi ON f.id_piso = pi.id_piso
                     LEFT JOIN cat_areas ar ON f.id_area = ar.id_area
                     LEFT JOIN sedes_zonas z ON f.id_zona = z.id_zona
                     LEFT JOIN estado_inventario ei ON f.estado = ei.id";

        $condiciones = ['i.activo = 1', 'i.tipo_inventario = 1'];
        $parametros = [];
        if ($filtros['q'] !== '') {
            $like = '%' . $filtros['q'] . '%';
            $condiciones[] = "(f.nombre_activo LIKE :q1 OR f.codigo LIKE :q2 OR f.serial LIKE :q3 OR f.modelo LIKE :q4 OR m.mar_nombre LIKE :q5 OR c.nombre_categoria LIKE :q6 OR s.nombre_subcategoria LIKE :q7)";
            foreach (range(1, 7) as $indiceQ) {
                $parametros[':q' . $indiceQ] = $like;
            }
        }
        if ($filtros['categoria'] > 0) {
            $condiciones[] = 'f.id_categoria = :categoria';
            $parametros[':categoria'] = $filtros['categoria'];
        }
        if ($filtros['estado'] > 0) {
            $condiciones[] = 'f.estado = :estado';
            $parametros[':estado'] = $filtros['estado'];
        }
        if ($filtros['sede'] > 0) {
            $condiciones[] = 'f.id_sede = :sede';
            $parametros[':sede'] = $filtros['sede'];
        }
        $whereSql = 'WHERE ' . implode(' AND ', $condiciones);

        $stmtTotal = $db->prepare("SELECT COUNT(*) {$desdeSql} {$whereSql}");
        $stmtTotal->execute($parametros);
        $totalActivos = (int) $stmtTotal->fetchColumn();
        $totalPaginas = max(1, (int) ceil($totalActivos / $porPagina));
        $paginaActual = min($paginaActual, $totalPaginas);
        $offset = ($paginaActual - 1) * $porPagina;

        $ordenSql = match ($filtros['orden']) {
            'nombre_asc' => 'f.nombre_activo ASC, f.id DESC',
            'nombre_desc' => 'f.nombre_activo DESC, f.id DESC',
            'codigo_asc' => 'f.codigo ASC, f.id DESC',
            default => 'f.id DESC',
        };

        $sqlFisicos = "SELECT
                            f.*,
                            c.nombre_categoria,
                            s.nombre_subcategoria,
                            s.slug AS subcategoria_slug,
                            m.mar_nombre,
                            se.nombre AS sede_nombre,
                            mu.nombre AS municipio_nombre,
                            pi.nombre AS piso_nombre,
                            ar.nombre AS area_nombre,
                            z.nombre AS zona_nombre,
                            ei.nombre AS estado_nombre
                       {$desdeSql}
                       {$whereSql}
                       ORDER BY {$ordenSql}
                       LIMIT {$porPagina} OFFSET {$offset}";
        $stmtFisicos = $db->prepare($sqlFisicos);
        $stmtFisicos->execute($parametros);
        $inventario_fisico = $stmtFisicos->fetchAll(PDO::FETCH_ASSOC);

        // Componentes dinamicos: discos, memorias y perifericos asociados.
        $discosPorActivo = [];
        foreach ($db->query("SELECT * FROM activo_discos ORDER BY id_activo, id_disco")->fetchAll(PDO::FETCH_ASSOC) as $disco) {
            $discosPorActivo[$disco['id_activo']][] = $disco;
        }

        $memoriasPorActivo = [];
        foreach ($db->query("SELECT * FROM activo_memorias ORDER BY id_activo, id_memoria")->fetchAll(PDO::FETCH_ASSOC) as $memoria) {
            $memoriasPorActivo[$memoria['id_activo']][] = $memoria;
        }

        $perifericosPorActivo = [];
        $sqlPerifericos = "SELECT ap.id AS id_enlace,
                                  ap.id_activo,
                                  ap.id_periferico,
                                  COALESCE(ap.tipo, f.nombre_activo, 'Periférico') AS tipo,
                                  COALESCE(ap.serial, f.serial) AS serial,
                                  COALESCE(ap.modelo, f.modelo) AS modelo,
                                  COALESCE(ap.marca, m.mar_nombre) AS marca,
                                  ap.fecha_registro
                           FROM activo_perifericos ap
                           LEFT JOIN inventario_fisico f ON ap.id_periferico = f.id
                           LEFT JOIN marca m ON f.marca = m.mar_id
                           WHERE ap.desvinculado_en IS NULL
                           ORDER BY ap.id_activo, ap.id";
        foreach ($db->query($sqlPerifericos)->fetchAll(PDO::FETCH_ASSOC) as $periferico) {
            $perifericosPorActivo[$periferico['id_activo']][] = $periferico;
        }

        $novedadesPorActivo = [];
        $sqlNovedades = "SELECT n.id_novedad, n.id_activo, n.descripcion, n.requiere_revision,
                                n.revisada, n.fecha_registro, n.fecha_revision,
                                TRIM(CONCAT(COALESCE(u.primer_nombre, ''), ' ', COALESCE(u.primer_apellido, ''))) AS registrado_por,
                                CASE
                                    WHEN ur.usuario_cedula IS NOT NULL
                                    THEN TRIM(CONCAT(COALESCE(ur.primer_nombre, ''), ' ', COALESCE(ur.primer_apellido, '')))
                                    ELSE NULL
                                END AS revisada_por
                         FROM novedades_inventario n
                         LEFT JOIN usuarios u ON u.usuario_cedula = n.registrado_por
                         LEFT JOIN usuarios ur ON ur.usuario_cedula = n.revisada_por
                         ORDER BY n.id_activo, n.fecha_registro DESC, n.id_novedad DESC";
        foreach ($db->query($sqlNovedades)->fetchAll(PDO::FETCH_ASSOC) as $novedad) {
            $novedadesPorActivo[$novedad['id_activo']][] = $novedad;
        }

        $atributosPorActivo = [];
        if ($inventario_fisico) {
            $idsActivos = array_map(static function ($fila) {
                return (int) $fila['id'];
            }, $inventario_fisico);
            $marcadores = implode(',', array_fill(0, count($idsActivos), '?'));

            $sqlAtributos = "SELECT ia.id_activo, ia.id_atributo, ia.valor_texto, ia.valor_numero,
                                    a.nombre, a.slug, a.tipo_dato, a.unidad,
                                    o.valor AS opcion_valor
                             FROM inventario_atributos ia
                             JOIN atributos a ON a.id_atributo = ia.id_atributo
                             LEFT JOIN atributo_opciones o ON o.id_opcion = ia.id_opcion
                             WHERE ia.id_activo IN ($marcadores)
                             ORDER BY ia.id_activo, a.orden, a.id_atributo, o.orden";

            $stmtAtributos = $db->prepare($sqlAtributos);
            $stmtAtributos->execute($idsActivos);

            foreach ($stmtAtributos->fetchAll(PDO::FETCH_ASSOC) as $filaAtributo) {
                $idActivo = (int) $filaAtributo['id_activo'];
                $idAtributo = (int) $filaAtributo['id_atributo'];

                if (!isset($atributosPorActivo[$idActivo][$idAtributo])) {
                    $atributosPorActivo[$idActivo][$idAtributo] = [
                        'slug' => (string) $filaAtributo['slug'],
                        'nombre' => $filaAtributo['nombre'],
                        'tipo_dato' => $filaAtributo['tipo_dato'],
                        'valores' => [],
                    ];
                }

                $valorEditable = null;
                if ($filaAtributo['opcion_valor'] !== null) {
                    $valor = (string) $filaAtributo['opcion_valor'];
                    $valorEditable = $valor;
                } elseif ($filaAtributo['valor_numero'] !== null) {
                    $valorEditable = rtrim(rtrim(number_format((float) $filaAtributo['valor_numero'], 2, '.', ''), '0'), '.');
                    $valor = $valorEditable;
                    if (!empty($filaAtributo['unidad'])) {
                        $valor .= ' ' . $filaAtributo['unidad'];
                    }
                } else {
                    $valor = trim((string) $filaAtributo['valor_texto']);
                    $valorEditable = $valor;
                }

                if ($valor !== '' && !in_array($valor, $atributosPorActivo[$idActivo][$idAtributo]['valores'], true)) {
                    $atributosPorActivo[$idActivo][$idAtributo]['valores'][] = $valor;
                    if (!array_key_exists('valor_editable', $atributosPorActivo[$idActivo][$idAtributo])) {
                        $atributosPorActivo[$idActivo][$idAtributo]['valor_editable'] = $valorEditable;
                    }
                }
            }
        }

        foreach ($inventario_fisico as &$fisico) {
            $fisico['discos'] = $discosPorActivo[$fisico['id']] ?? [];
            $fisico['memorias'] = $memoriasPorActivo[$fisico['id']] ?? [];
            $fisico['perifericos'] = $perifericosPorActivo[$fisico['id']] ?? [];
            $fisico['novedades'] = $novedadesPorActivo[$fisico['id']] ?? [];
            $fisico['atributos'] = array_values($atributosPorActivo[$fisico['id']] ?? []);
        }
        unset($fisico);

        // Catalogos para el formulario de registro individual.
        $categorias = $db->query("SELECT c.id_categoria, c.nombre_categoria, c.descripcion
                                  FROM categorias_equipos c
                                  WHERE c.id_categoria IN (6, 7, 8, 9, 10, 11)
                                    AND EXISTS (
                                      SELECT 1 FROM subcategorias_equipos s
                                      WHERE s.id_categoria = c.id_categoria
                                  )
                                  ORDER BY FIELD(c.id_categoria, 6, 7, 8, 9, 10, 11)")->fetchAll(PDO::FETCH_ASSOC);

        $subcategorias = $db->query("SELECT id_subcategoria, id_categoria, nombre_subcategoria, slug
                                     FROM subcategorias_equipos
                                     ORDER BY id_categoria, id_subcategoria")->fetchAll(PDO::FETCH_ASSOC);

        $marcas = $db->query("SELECT * FROM marca ORDER BY mar_nombre")->fetchAll(PDO::FETCH_ASSOC);
        $modelos = $db->query("SELECT id_modelo, id_marca, nombre
                               FROM modelos
                               WHERE activo = 1
                               ORDER BY nombre")->fetchAll(PDO::FETCH_ASSOC);
        $sedes = $db->query("SELECT id, nombre, id_municipio FROM sedes WHERE activo = 1 ORDER BY nombre")->fetchAll(PDO::FETCH_ASSOC);
        $zonas = $db->query("SELECT id_zona, id_sede, nombre
                             FROM sedes_zonas
                             WHERE activo = 1
                             ORDER BY nombre")->fetchAll(PDO::FETCH_ASSOC);
        $municipios = $db->query("SELECT * FROM cat_municipios ORDER BY nombre")->fetchAll(PDO::FETCH_ASSOC);
        $pisos = $db->query("SELECT * FROM cat_pisos ORDER BY id_piso")->fetchAll(PDO::FETCH_ASSOC);
        $areas = $db->query("SELECT * FROM cat_areas ORDER BY nombre")->fetchAll(PDO::FETCH_ASSOC);
        $estados = $db->query("SELECT * FROM estado_inventario
                               WHERE id IN (1, 3, 6, 7)
                               ORDER BY FIELD(id, 1, 6, 3, 7)")->fetchAll(PDO::FETCH_ASSOC);
        $estadosEdicion = $db->query("SELECT * FROM estado_inventario ORDER BY id")->fetchAll(PDO::FETCH_ASSOC);
        $categoriasFiltro = $db->query("SELECT id_categoria, nombre_categoria FROM categorias_equipos ORDER BY nombre_categoria")->fetchAll(PDO::FETCH_ASSOC);

        $rolActual = (string) ($_SESSION['user_role'] ?? '');
        $puedeCrear = \App\Security\Permisos::puede('inventario_fisico.crear', $rolActual);
        $puedeEditar = \App\Security\Permisos::puede('inventario_fisico.editar', $rolActual);
        $puedeEliminar = \App\Security\Permisos::puede('inventario_fisico.eliminar', $rolActual);
        $puedeRegistrarNovedad = \App\Security\Permisos::puede('inventario_fisico.registrar_novedad', $rolActual);
        $puedeTrasladar = \App\Security\Permisos::puede('traslados.registrar', $rolActual);
        $puedeEscribir = $puedeCrear || $puedeEditar;

        $currentView = 'inventarios';

        include __DIR__ . '/../View/InventarioFisico.php';
    }

    /**
     * Guarda UN activo fisico independiente. No crea lotes ni cantidades.
     */
    public function guardarActivoFisico()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: /inventario/fisico");
            exit;
        }

        $db = (new Database())->getConnection();

        try {
            $db->beginTransaction();

            $idCategoria = (int) ($_POST['id_categoria'] ?? 0);
            $tipoFormulario = $this->tipoFormulario($idCategoria);

            $camposObligatorios = [
                'nombre_activo' => 'Nombre del activo',
                'id_categoria' => 'Categoria',
                'id_subcategoria' => 'Subcategoria',
                'estado' => 'Estado actual',
                'fecha_incorporacion' => 'Fecha de incorporacion',
            ];

            foreach ($camposObligatorios as $campo => $etiqueta) {
                if (trim((string)($_POST[$campo] ?? '')) === '') {
                    throw new \Exception("El campo {$etiqueta} es obligatorio.");
                }
            }

            // Sede: se puede seleccionar una existente o crearla en el momento.
            $idSede = (int) ($_POST['id_sede'] ?? 0);
            $nuevaSede = trim((string) ($_POST['nueva_sede'] ?? ''));
            $idMunicipio = (int) ($_POST['id_municipio'] ?? 0);

            if ($nuevaSede !== '') {
                if ($idMunicipio <= 0) {
                    throw new \Exception("Debes seleccionar el municipio de la nueva sede.");
                }
                $idSede = $this->crearSede($db, $nuevaSede, $idMunicipio);
            }

            if ($idSede <= 0) {
                throw new \Exception("Debes seleccionar o crear una sede.");
            }

            if ($idMunicipio <= 0) {
                $stmtMunicipioSede = $db->prepare("SELECT id_municipio FROM sedes WHERE id = ?");
                $stmtMunicipioSede->execute([$idSede]);
                $idMunicipio = (int) $stmtMunicipioSede->fetchColumn();
            }

            if ($idMunicipio <= 0) {
                throw new \Exception("Debes seleccionar el municipio o ciudad.");
            }

            // Zona / ubicacion: se puede seleccionar una existente o crearla.
            $idZona = (int) ($_POST['id_zona'] ?? 0);
            $nuevaZona = trim((string) ($_POST['nueva_zona'] ?? ''));

            if ($nuevaZona !== '') {
                $idZona = $this->crearZona($db, $idSede, $nuevaZona);
            }

            if ($idZona <= 0) {
                throw new \Exception("Debes seleccionar o crear una zona / ubicacion.");
            }

            $stmtZona = $db->prepare("SELECT id_zona, id_sede FROM sedes_zonas WHERE id_zona = ? AND activo = 1");
            $stmtZona->execute([$idZona]);
            $zona = $stmtZona->fetch(PDO::FETCH_ASSOC);

            if (!$zona || (int) $zona['id_sede'] !== $idSede) {
                throw new \Exception("La zona seleccionada no pertenece a la sede elegida.");
            }

            // Piso y area completan la ubicacion exacta exigida para el
            // levantamiento fisico (P2-03) y para el historial de traslados.
            $idPiso = (int) ($_POST['id_piso'] ?? 0);
            $idArea = (int) ($_POST['id_area'] ?? 0);

            if ($idPiso <= 0 || $idArea <= 0) {
                throw new \Exception("Debes seleccionar el piso y el área del activo.");
            }

            $stmtPiso = $db->prepare("SELECT COUNT(*) FROM cat_pisos WHERE id_piso = ?");
            $stmtPiso->execute([$idPiso]);
            if ((int) $stmtPiso->fetchColumn() === 0) {
                throw new \Exception("El piso seleccionado no existe.");
            }

            $stmtArea = $db->prepare("SELECT COUNT(*) FROM cat_areas WHERE id_area = ?");
            $stmtArea->execute([$idArea]);
            if ((int) $stmtArea->fetchColumn() === 0) {
                throw new \Exception("El área seleccionada no existe.");
            }

            $nombreActivo = trim((string)$_POST['nombre_activo']);

            $stmtCategoria = $db->prepare("SELECT COUNT(*) FROM categorias_equipos WHERE id_categoria = ?");
            $stmtCategoria->execute([$idCategoria]);
            if ((int) $stmtCategoria->fetchColumn() === 0) {
                throw new \Exception("La categoría seleccionada no es válida.");
            }

            $serial = trim((string)($_POST['serial'] ?? ''));
            $generarSerial = !empty($_POST['generar_serial']);

            if ($generarSerial || $serial === '') {
                $serial = $this->generarSerialAutomatico($db, true);
            }

            if (mb_strlen($serial) > 100) {
                throw new \Exception("El serial no puede superar 100 caracteres.");
            }

            // El codigo de activo fijo es interno: 2 letras del tipo de
            // inventario + 2 letras del nombre + consecutivo del tipo.
            $codigo = $this->generarCodigoActivo($db, $idCategoria, $nombreActivo);

            $stmtDuplicado = $db->prepare("SELECT COUNT(*) FROM inventario_fisico WHERE codigo = ? OR serial = ?");
            $stmtDuplicado->execute([$codigo, $serial]);
            if ((int)$stmtDuplicado->fetchColumn() > 0) {
                throw new \Exception("El código de activo fijo o el serial ya se encuentran registrados.");
            }

            // La subcategoria determina los campos tecnicos que se guardan.
            $stmtSub = $db->prepare("SELECT s.id_subcategoria, s.slug, s.id_categoria
                                     FROM subcategorias_equipos s
                                     WHERE s.id_subcategoria = ?");
            $stmtSub->execute([(int)$_POST['id_subcategoria']]);
            $subcategoria = $stmtSub->fetch(PDO::FETCH_ASSOC);

            if (!$subcategoria) {
                throw new \Exception("La subcategoria seleccionada no es valida.");
            }

            if ((int)$subcategoria['id_categoria'] !== $idCategoria) {
                throw new \Exception("La subcategoria no corresponde a la categoria seleccionada.");
            }

            $slug = $subcategoria['slug'];
            $marcaId = (int) ($_POST['marca'] ?? 0);
            $idModelo = (int) ($_POST['id_modelo'] ?? 0);
            $modeloNuevo = trim((string) ($_POST['modelo_nuevo'] ?? ''));

            if ($tipoFormulario === 'tecnologia') {
                if ($marcaId <= 0) {
                    throw new \Exception("El campo Marca es obligatorio para los activos de tecnologia.");
                }

                if ($idModelo <= 0 && $modeloNuevo === '') {
                    throw new \Exception("El campo Modelo es obligatorio para los activos de tecnologia.");
                }
            }

            if ($marcaId <= 0) {
                $marcaId = $this->marcaGenerica($db);
            }

            if ($idModelo > 0) {
                $stmtModelo = $db->prepare("SELECT id_modelo, nombre, id_marca
                                            FROM modelos
                                            WHERE id_modelo = ? AND activo = 1");
                $stmtModelo->execute([$idModelo]);
                $modelo = $stmtModelo->fetch(PDO::FETCH_ASSOC);

                if (!$modelo || (int) $modelo['id_marca'] !== $marcaId) {
                    throw new \Exception("El modelo seleccionado no corresponde a la marca.");
                }

                $nombreModelo = $modelo['nombre'];
            } elseif ($modeloNuevo !== '') {
                $stmtModelo = $db->prepare("INSERT INTO modelos (id_marca, nombre, activo)
                                            VALUES (?, ?, 1)
                                            ON DUPLICATE KEY UPDATE id_modelo = LAST_INSERT_ID(id_modelo), activo = 1");
                $stmtModelo->execute([$marcaId, $modeloNuevo]);
                $idModelo = (int) $db->lastInsertId();

                $stmtModelo = $db->prepare("SELECT nombre FROM modelos WHERE id_modelo = ?");
                $stmtModelo->execute([$idModelo]);
                $nombreModelo = (string) $stmtModelo->fetchColumn();

                if ($nombreModelo === '') {
                    throw new \Exception("No fue posible registrar el modelo.");
                }
            } else {
                $idModelo = 0;
                $nombreModelo = 'No aplica';
            }

            // 1. Cabecera del inventario: un registro por activo.
            $stmtInventario = $db->prepare("INSERT INTO inventario (nombre, tipo_inventario, id_ubicacion, activo, stock_total, fecha_creacion)
                                            VALUES (?, 1, NULL, 1, 1, NOW())");
            $stmtInventario->execute([$nombreActivo]);
            $idInventario = (int)$db->lastInsertId();

            [$tieneGarantia, $garantiaMeses, $garantiaFin] = $this->datosGarantia(
                $_POST,
                (string) $_POST['fecha_incorporacion']
            );

            // 2. Datos comunes del activo.
            $datos = [
                'nombre_activo' => $nombreActivo,
                'serial' => $serial,
                'estado' => (int)$_POST['estado'],
                'fecha_incorporacion' => $_POST['fecha_incorporacion'],
                'fecha_baja' => !empty($_POST['fecha_baja']) ? $_POST['fecha_baja'] : null,
                'valor_unitario' => ($_POST['valor_unitario'] ?? '') !== '' ? $_POST['valor_unitario'] : null,
                'id_categoria' => (int)$_POST['id_categoria'],
                'id_subcategoria' => (int)$_POST['id_subcategoria'],
                'id_inventario' => $idInventario,
                'marca' => $marcaId,
                'modelo' => $nombreModelo,
                'id_modelo' => $idModelo > 0 ? $idModelo : null,
                'codigo' => $codigo,
                'iva' => 19,
                'vida_util_anos' => !empty($_POST['vida_util_anos']) ? (int)$_POST['vida_util_anos'] : 5,
                'tiene_garantia' => $tieneGarantia,
                'garantia_meses' => $garantiaMeses,
                'garantia_fin' => $garantiaFin,
                'id_sede' => $idSede,
                'id_municipio' => $idMunicipio,
                'id_piso' => $idPiso,
                'id_area' => $idArea,
                'id_zona' => $idZona,
                'motivo_cambio' => trim((string)($_POST['motivo_cambio'] ?? '')) ?: null,
                'observaciones' => trim((string)($_POST['observaciones'] ?? '')) ?: null,
            ];

            // 3. Campos tecnicos por subcategoria.
            switch ($slug) {
                case 'computador':
                    $datos['procesador'] = trim((string)($_POST['procesador'] ?? '')) ?: null;
                    $datos['sistema_operativo'] = trim((string)($_POST['sistema_operativo'] ?? '')) ?: null;
                    $datos['tipo_computadora'] = trim((string)($_POST['tipo_computadora'] ?? '')) ?: null;
                    break;

                case 'monitor':
                    $datos['tamano_pulgadas'] = ($_POST['monitor_tamano_pulgadas'] ?? '') !== '' ? $_POST['monitor_tamano_pulgadas'] : null;
                    $datos['entradas_video'] = $this->jsonOpciones($_POST['monitor_entradas_video'] ?? []);
                    break;

                case 'impresora':
                    $datos['tipo_impresora'] = trim((string)($_POST['impresora_tipo'] ?? '')) ?: null;
                    $datos['tecnologia_impresion'] = trim((string)($_POST['impresora_tecnologia'] ?? '')) ?: null;
                    $datos['tamanos_papel'] = $this->jsonOpciones($_POST['impresora_tamanos_papel'] ?? []);
                    $datos['conectividad'] = $this->jsonOpciones($_POST['impresora_conectividad'] ?? []);
                    $datos['velocidad_ppm'] = ($_POST['impresora_velocidad_ppm'] ?? '') !== '' ? $_POST['impresora_velocidad_ppm'] : null;
                    $datos['resolucion_dpi'] = trim((string)($_POST['impresora_resolucion_dpi'] ?? '')) ?: null;
                    break;

                case 'escaner':
                    $datos['tipo_escaner'] = trim((string)($_POST['escaner_tipo'] ?? '')) ?: null;
                    $datos['resolucion_dpi'] = trim((string)($_POST['escaner_resolucion_dpi'] ?? '')) ?: null;
                    $datos['velocidad_ppm'] = ($_POST['escaner_velocidad_ppm'] ?? '') !== '' ? $_POST['escaner_velocidad_ppm'] : null;
                    $datos['tamano_max_papel'] = $this->jsonOpciones($_POST['escaner_tamano_max_papel'] ?? []);
                    $datos['conectividad'] = $this->jsonOpciones($_POST['escaner_conectividad'] ?? []);
                    break;

                case 'escritorio':
                case 'silla':
                case 'archivador':
                case 'mobiliario_aula':
                    $datos['material'] = trim((string)($_POST['material'] ?? '')) ?: null;
                    $datos['color'] = trim((string)($_POST['color'] ?? '')) ?: null;
                    $datos['dimensiones'] = $this->formatearDimensiones($_POST);
                    break;

                case 'herramienta_electrica':
                case 'herramienta_manual':
                case 'equipo_campo':
                case 'kit_operativo':
                    $datos['tipo_alimentacion'] = trim((string)($_POST['tipo_alimentacion'] ?? '')) ?: null;
                    $datos['potencia_voltaje'] = trim((string)($_POST['potencia_voltaje'] ?? '')) ?: null;
                    $datos['unidad_medida'] = trim((string)($_POST['unidad_medida'] ?? '')) ?: null;
                    $datos['accesorios'] = trim((string)($_POST['accesorios'] ?? '')) ?: null;
                    break;

                case 'cartilla':
                case 'libro':
                case 'guia':
                case 'material_didactico':
                    $datos['titulo_obra'] = trim((string)($_POST['titulo_obra'] ?? '')) ?: null;
                    $datos['isbn'] = trim((string)($_POST['isbn'] ?? '')) ?: null;
                    $datos['edicion_anio'] = trim((string)($_POST['edicion_anio'] ?? '')) ?: null;
                    $datos['cantidad_stock'] = ($_POST['cantidad_stock'] ?? '') !== '' ? (int)$_POST['cantidad_stock'] : 1;
                    $datos['estanteria_pasillo'] = trim((string)($_POST['estanteria_pasillo'] ?? '')) ?: null;
                    break;

                case 'nevera':
                case 'ventilador':
                case 'aire_acondicionado':
                case 'horno_microondas':
                case 'licuadora':
                case 'cafetera':
                case 'estufa':
                case 'robot_aspiradora':
                    $datos['color'] = trim((string)($_POST['color'] ?? '')) ?: null;
                    $datos['dimensiones'] = trim((string)($_POST['dimensiones'] ?? '')) ?: null;
                    $datos['potencia_voltaje'] = trim((string)($_POST['voltaje'] ?? '')) ?: null;
                    $datos['accesorios'] = trim((string)($_POST['accesorios'] ?? '')) ?: null;
                    break;
            }

            // 4. Evidencia fotografica (opcional).
            $datos['foto'] = $this->guardarFoto();

            // 5. Insertar el activo fisico.
            $columnas = array_keys($datos);
            $sqlFisico = "INSERT INTO inventario_fisico (" . implode(', ', $columnas) . ")
                          VALUES (:" . implode(', :', $columnas) . ")";
            $stmtFisico = $db->prepare($sqlFisico);
            $stmtFisico->execute($datos);
            $idActivo = (int)$db->lastInsertId();

            // 6. Especificaciones normalizadas (EAV).
            $this->prepararDatosSst($subcategoria, $_POST);
            $this->guardarAtributos($db, $idActivo, $subcategoria, $_POST);

            // 7. Componentes dinamicos de computadores.
            if ($slug === 'computador') {
                $this->guardarDiscos($db, $idActivo, $_POST['discos'] ?? []);
                $this->guardarMemorias($db, $idActivo, $_POST['memorias'] ?? []);
                $this->guardarPerifericos($db, $idActivo, $_POST['perifericos'] ?? []);
            }

            // 8. Auditoria.
            $bitacora = new \App\Models\Auditoria($db);
            $bitacora->crear(
                'CREAR',
                "Nuevo activo fisico registrado: {$nombreActivo} ({$codigo}) - ID: {$idActivo}",
                'INVENTARIO_FISICO'
            );

            $db->commit();
            header("Location: /inventario/fisico?success=1");
            exit;

        } catch (\Exception $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            header("Location: /inventario/fisico?error=" . urlencode($e->getMessage()));
            exit;
        }
    }

    /**
     * Edita los datos editables del activo (P2-03). La ubicacion se cambia
     * exclusivamente con Traslados para conservar el motivo y el historial.
     */
    public function actualizarActivoFisico()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /inventario/fisico');
            exit;
        }

        $db = (new Database())->getConnection();

        try {
            $db->beginTransaction();

            $idActivo = (int) ($_POST['id_activo'] ?? 0);
            if ($idActivo <= 0) {
                throw new \InvalidArgumentException('Activo inválido.');
            }

            $stmt = $db->prepare('SELECT * FROM inventario_fisico WHERE id = ? FOR UPDATE');
            $stmt->execute([$idActivo]);
            $activo = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$activo) {
                throw new \InvalidArgumentException('El activo no existe.');
            }

            $nombre = trim((string) ($_POST['nombre_activo'] ?? ''));
            if ($nombre === '') {
                throw new \InvalidArgumentException('El nombre del activo es obligatorio.');
            }
            if (mb_strlen($nombre) > 150) {
                throw new \InvalidArgumentException('El nombre no puede superar 150 caracteres.');
            }

            $serial = trim((string) ($_POST['serial'] ?? ''));
            $serialActual = trim((string) ($activo['serial'] ?? ''));
            // Solo se permite generar serial automatico cuando el activo no tiene uno.
            $generarSerial = !empty($_POST['generar_serial']) && $serialActual === '';
            if ($generarSerial) {
                $serial = $this->generarSerialAutomatico($db, true);
                $_POST['serial'] = $serial;
            } elseif ($serial === '') {
                $serial = $serialActual;
                if ($serial === '') {
                    $serial = $this->generarSerialAutomatico($db, true);
                    $_POST['serial'] = $serial;
                }
            }
            if (mb_strlen($serial) > 100) {
                throw new \InvalidArgumentException('El serial no puede superar 100 caracteres.');
            }

            $stmtSerial = $db->prepare('SELECT COUNT(*) FROM inventario_fisico WHERE serial = ? AND id <> ?');
            $stmtSerial->execute([$serial, $idActivo]);
            if ((int) $stmtSerial->fetchColumn() > 0) {
                throw new \InvalidArgumentException('El serial ya pertenece a otro activo.');
            }

            $valorRaw = trim((string) ($_POST['valor_unitario'] ?? ''));
            if ($valorRaw !== '' && (!is_numeric($valorRaw) || (float) $valorRaw < 0)) {
                throw new \InvalidArgumentException('El valor unitario debe ser un número positivo.');
            }

            $vidaRaw = trim((string) ($_POST['vida_util_anos'] ?? ''));
            $vidaUtil = $vidaRaw === '' ? null : (int) $vidaRaw;
            if ($vidaUtil !== null && ($vidaUtil < 1 || $vidaUtil > 50)) {
                throw new \InvalidArgumentException('La vida útil debe estar entre 1 y 50 años.');
            }

            // Si el activo esta en prestamo/alquiler el select se bloquea en la
            // vista y no se envia; en ese caso se conserva el estado actual.
            $estado = array_key_exists('estado', $_POST)
                ? (int) $_POST['estado']
                : (int) $activo['estado'];
            $stmtEstado = $db->prepare('SELECT COUNT(*) FROM estado_inventario WHERE id = ?');
            $stmtEstado->execute([$estado]);
            if ((int) $stmtEstado->fetchColumn() === 0) {
                throw new \InvalidArgumentException('El estado seleccionado no es válido.');
            }

            $estadoActual = (int) $activo['estado'];
            $cambioEstado = $estado !== $estadoActual;
            $motivo = trim((string) ($_POST['motivo_cambio'] ?? ''));

            if ($cambioEstado && in_array($estadoActual, [4, 5], true)) {
                throw new \InvalidArgumentException(
                    'El activo está en préstamo o alquiler: su estado se gestiona desde esos módulos.'
                );
            }
            if ($cambioEstado && in_array($estado, [4, 5], true)) {
                throw new \InvalidArgumentException(
                    'Los estados de préstamo y alquiler solo se asignan desde sus módulos.'
                );
            }
            if ($cambioEstado && $motivo === '') {
                throw new \InvalidArgumentException('El motivo es obligatorio cuando cambia el estado.');
            }
            if (mb_strlen($motivo) > 255) {
                throw new \InvalidArgumentException('El motivo no puede superar 255 caracteres.');
            }

            [$tieneGarantia, $garantiaMeses, $garantiaFin] = $this->datosGarantia(
                $_POST,
                (string) ($activo['fecha_incorporacion'] ?? '')
            );

            $foto = $this->guardarFoto();
            $sets = [
                'nombre_activo = :nombre',
                'serial = :serial',
                'valor_unitario = :valor',
                'vida_util_anos = :vida',
                'tiene_garantia = :tiene_garantia',
                'garantia_meses = :garantia_meses',
                'garantia_fin = :garantia_fin',
                'estado = :estado',
                'observaciones = :observaciones',
            ];
            $params = [
                ':nombre' => $nombre,
                ':serial' => $serial,
                ':valor' => $valorRaw === '' ? null : $valorRaw,
                ':vida' => $vidaUtil,
                ':tiene_garantia' => $tieneGarantia,
                ':garantia_meses' => $garantiaMeses,
                ':garantia_fin' => $garantiaFin,
                ':estado' => $estado,
                ':observaciones' => trim((string) ($_POST['observaciones'] ?? '')) ?: null,
                ':id' => $idActivo,
            ];

            $subcategoria = null;
            if (!empty($activo['id_subcategoria'])) {
                $stmtSub = $db->prepare(
                    'SELECT id_subcategoria, id_categoria, slug
                     FROM subcategorias_equipos
                     WHERE id_subcategoria = ?'
                );
                $stmtSub->execute([(int) $activo['id_subcategoria']]);
                $subcategoria = $stmtSub->fetch(PDO::FETCH_ASSOC) ?: null;
                if ($subcategoria && (int) $subcategoria['id_categoria'] !== (int) $activo['id_categoria']) {
                    $subcategoria = null;
                }
            }

            $actualizarAtributos = $this->agregarDatosTecnicosEdicion($activo, $_POST, $sets, $params, $subcategoria);

            if ($cambioEstado || $motivo !== '') {
                $sets[] = 'motivo_cambio = :motivo';
                $params[':motivo'] = $motivo !== '' ? $motivo : null;
            }
            if ($foto !== null) {
                $sets[] = 'foto = :foto';
                $params[':foto'] = $foto;
            }
            if ($cambioEstado) {
                $sets[] = 'fecha_baja = :fecha_baja';
                $params[':fecha_baja'] = $estado === 7 ? date('Y-m-d') : null;
            }

            $db->prepare('UPDATE inventario_fisico SET ' . implode(', ', $sets) . ' WHERE id = :id')
                ->execute($params);

            if ($foto !== null) {
                $this->eliminarFotoLocal($activo['foto'] ?? null);
            }

            if ($actualizarAtributos && $subcategoria) {
                $this->guardarAtributos($db, $idActivo, $subcategoria, $_POST);
            }

            $this->desvincularPerifericos(
                $db,
                $idActivo,
                $_POST['perifericos_eliminar'] ?? [],
                $_POST['perifericos_motivo'] ?? []
            );
            $this->guardarPerifericos($db, $idActivo, $_POST['perifericos'] ?? []);

            if ($cambioEstado) {
                $db->prepare('INSERT INTO historial_inventario (id_inventario, accion, observacion) VALUES (?, ?, ?)')
                    ->execute([$idActivo, 'Cambio de estado', mb_substr($motivo, 0, 255)]);
            }

            (new \App\Models\Auditoria($db))->crear(
                'EDITAR',
                mb_substr("Activo actualizado: {$nombre} ({$activo['codigo']}) - ID: {$idActivo}", 0, 255),
                'INVENTARIO_FISICO'
            );

            $db->commit();
            header('Location: /inventario/fisico?msg=actualizado');
        } catch (\Exception $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            $mensaje = $e instanceof \InvalidArgumentException
                ? $e->getMessage()
                : 'No fue posible actualizar el activo.';
            if (!($e instanceof \InvalidArgumentException)) {
                error_log('[INVENTARIO] ' . $e->getMessage());
            }
            header('Location: /inventario/fisico?error=' . urlencode($mensaje));
        }
        exit;
    }

    /**
     * Registra una novedad sobre un activo fisico. Si requiere revision,
     * genera una alerta critica persistente para los administradores.
     */
    public function registrarNovedad()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /inventario/fisico');
            exit;
        }

        $db = (new Database())->getConnection();

        try {
            $db->beginTransaction();

            $idActivo = (int) ($_POST['id_activo'] ?? 0);
            $descripcion = trim((string) ($_POST['descripcion'] ?? ''));
            $requiereRevision = ((string) ($_POST['requiere_revision'] ?? '0')) === '1' ? 1 : 0;

            if ($idActivo <= 0) {
                throw new \InvalidArgumentException('Activo inválido.');
            }
            if ($descripcion === '') {
                throw new \InvalidArgumentException('La descripción de la novedad es obligatoria.');
            }
            if (mb_strlen($descripcion) > 1000) {
                throw new \InvalidArgumentException('La descripción de la novedad no puede superar 1000 caracteres.');
            }

            $stmtActivo = $db->prepare(
                'SELECT f.id, f.nombre_activo, f.codigo, f.serial
                 FROM inventario_fisico f
                 JOIN inventario i ON i.id_inventario = f.id_inventario
                 WHERE f.id = ? AND i.activo = 1 AND i.tipo_inventario = 1
                 FOR UPDATE'
            );
            $stmtActivo->execute([$idActivo]);
            $activo = $stmtActivo->fetch(PDO::FETCH_ASSOC);
            if (!$activo) {
                throw new \InvalidArgumentException('El activo no existe.');
            }

            $usuarioId = (int) ($_SESSION['user_id'] ?? 0);
            if ($usuarioId <= 0) {
                throw new \InvalidArgumentException('La sesión no está activa.');
            }

            $db->prepare(
                'INSERT INTO novedades_inventario
                    (id_activo, descripcion, requiere_revision, registrado_por, fecha_registro)
                 VALUES (?, ?, ?, ?, NOW())'
            )->execute([$idActivo, $descripcion, $requiereRevision, $usuarioId]);
            $idNovedad = (int) $db->lastInsertId();

            $observacionHistorial = ($requiereRevision === 1 ? 'Requiere revisión. ' : '') . $descripcion;
            $db->prepare(
                'INSERT INTO historial_inventario (id_inventario, accion, observacion)
                 VALUES (?, ?, ?)'
            )->execute([
                $idActivo,
                'Novedad registrada',
                mb_substr($observacionHistorial, 0, 255),
            ]);

            $stmtUsuario = $db->prepare(
                "SELECT TRIM(CONCAT(primer_nombre, ' ', COALESCE(primer_apellido, '')))
                 FROM usuarios
                 WHERE usuario_cedula = ?"
            );
            $stmtUsuario->execute([$usuarioId]);
            $nombreUsuario = trim((string) $stmtUsuario->fetchColumn());
            if ($nombreUsuario === '') {
                $nombreUsuario = 'Usuario #' . $usuarioId;
            }

            $nombreActivo = (string) $activo['nombre_activo'];
            $codigoActivo = trim((string) ($activo['codigo'] ?? ''));
            $serialActivo = trim((string) ($activo['serial'] ?? ''));
            $referenciaActivo = $nombreActivo . ($codigoActivo !== '' ? " ({$codigoActivo})" : '');
            if ($serialActivo !== '') {
                $referenciaActivo .= " SN: {$serialActivo}";
            }

            if ($requiereRevision === 1) {
                $titulo = 'Novedad requiere revisión: ' . $nombreActivo
                    . ($codigoActivo !== '' ? " ({$codigoActivo})" : '');
                $descripcionNotif = "Se registró una novedad que requiere revisión en el activo {$referenciaActivo}. "
                    . "Registrada por: {$nombreUsuario}. Descripción: {$descripcion}";
                $prioridad = 'alta';
            } else {
                $titulo = 'Novedad registrada: ' . $nombreActivo
                    . ($codigoActivo !== '' ? " ({$codigoActivo})" : '');
                $descripcionNotif = "Se registró una novedad en el activo {$referenciaActivo}. "
                    . "Registrada por: {$nombreUsuario}. Descripción: {$descripcion}";
                $prioridad = 'media';
            }

            $notificacion = new \App\Models\Notificacion($db);
            $resultadoNotificacion = $notificacion->crearParaAdministradores(
                'alerta',
                mb_substr($titulo, 0, 255),
                $descripcionNotif,
                $prioridad,
                $idNovedad,
                'novedad'
            );
            if ($resultadoNotificacion === false) {
                throw new \RuntimeException('No fue posible notificar a los administradores.');
            }

            (new \App\Models\Auditoria($db))->crear(
                'CREAR',
                mb_substr(
                    "Novedad registrada en {$nombreActivo} ({$codigoActivo}) - ID activo: {$idActivo}"
                        . ($requiereRevision === 1 ? ' [Requiere revisión]' : ''),
                    0,
                    255
                ),
                'INVENTARIO_FISICO'
            );

            $db->commit();
            header('Location: /inventario/fisico?msg=' . ($requiereRevision === 1 ? 'novedad_revision' : 'novedad'));
        } catch (\Exception $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            $mensaje = $e instanceof \InvalidArgumentException
                ? $e->getMessage()
                : 'No fue posible registrar la novedad.';
            if (!($e instanceof \InvalidArgumentException)) {
                error_log('[INVENTARIO] ' . $e->getMessage());
            }
            header('Location: /inventario/fisico?error=' . urlencode($mensaje));
        }
        exit;
    }

    /**
     * Elimina un activo sin historial operativo. Si ya tiene prestamos,
     * alquileres o traslados se conserva para no romper la trazabilidad.
     */
    public function eliminarActivoFisico()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /inventario/fisico');
            exit;
        }

        $db = (new Database())->getConnection();

        try {
            $db->beginTransaction();

            $idActivo = (int) ($_POST['id_activo'] ?? 0);
            if ($idActivo <= 0) {
                throw new \InvalidArgumentException('Activo inválido.');
            }

            $stmt = $db->prepare('SELECT id, nombre_activo, codigo, id_inventario, foto FROM inventario_fisico WHERE id = ? FOR UPDATE');
            $stmt->execute([$idActivo]);
            $activo = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$activo) {
                throw new \InvalidArgumentException('El activo no existe.');
            }

            foreach (['prestamo' => 'id_activo_fisico', 'alquiler' => 'activo', 'traslados' => 'id_activo', 'novedades_inventario' => 'id_activo'] as $tabla => $columna) {
                $stmt = $db->prepare("SELECT COUNT(*) FROM `{$tabla}` WHERE `{$columna}` = ?");
                $stmt->execute([$idActivo]);
                if ((int) $stmt->fetchColumn() > 0) {
                    throw new \InvalidArgumentException(
                        'No se puede eliminar: el activo tiene préstamos, alquileres, traslados o novedades registradas. '
                        . 'Cámbiele el estado a "Dado de baja" para conservar el historial.'
                    );
                }
            }

            $db->prepare('DELETE FROM inventario_fisico WHERE id = ?')->execute([$idActivo]);

            $idInventario = (int) $activo['id_inventario'];
            if ($idInventario > 0) {
                $stmt = $db->prepare('SELECT COUNT(*) FROM inventario_fisico WHERE id_inventario = ?');
                $stmt->execute([$idInventario]);
                if ((int) $stmt->fetchColumn() === 0) {
                    $db->prepare('DELETE FROM inventario WHERE id_inventario = ?')->execute([$idInventario]);
                }
            }

            $this->eliminarFotoLocal($activo['foto'] ?? null);

            (new \App\Models\Auditoria($db))->crear(
                'ELIMINAR',
                mb_substr("Activo eliminado: {$activo['nombre_activo']} ({$activo['codigo']}) - ID: {$idActivo}", 0, 255),
                'INVENTARIO_FISICO'
            );

            $db->commit();
            header('Location: /inventario/fisico?msg=eliminado');
        } catch (\Exception $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            $mensaje = $e instanceof \InvalidArgumentException
                ? $e->getMessage()
                : 'No fue posible eliminar el activo.';
            if (!($e instanceof \InvalidArgumentException)) {
                error_log('[INVENTARIO] ' . $e->getMessage());
            }
            header('Location: /inventario/fisico?error=' . urlencode($mensaje));
        }
        exit;
    }

    public function obtenerUnidadesDisponibles()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id_inventario'])) {
            $db = (new Database())->getConnection();
            $idInventario = $_GET['id_inventario'];

            $sql = "SELECT id, codigo, serial
                    FROM inventario_fisico
                    WHERE id_inventario = ? AND estado = 1
                    ORDER BY codigo";

            $stmt = $db->prepare($sql);
            $stmt->execute([$idInventario]);
            $unidades = $stmt->fetchAll(PDO::FETCH_ASSOC);

            header('Content-Type: application/json');
            echo json_encode($unidades);
            exit;
        }
    }

    /**
     * Vista previa del siguiente serial automatico (secuencia global SN001...).
     */
    public function obtenerSiguienteSerial()
    {
        header('Content-Type: application/json; charset=UTF-8');

        try {
            $db = (new Database())->getConnection();
            echo json_encode([
                'serial' => $this->generarSerialAutomatico($db),
            ], JSON_UNESCAPED_UNICODE);
        } catch (\Throwable $e) {
            error_log('[INVENTARIO] ' . $e->getMessage());
            http_response_code(500);
            echo json_encode(['error' => 'No fue posible calcular el serial.'], JSON_UNESCAPED_UNICODE);
        }
        exit;
    }

    private function jsonOpciones($valores): ?string
    {
        if (!is_array($valores)) {
            $valores = $valores !== '' ? [$valores] : [];
        }

        $valores = array_values(array_filter(array_map(static function ($valor) {
            return trim((string)$valor);
        }, $valores), static function ($valor) {
            return $valor !== '';
        }));

        return $valores ? json_encode($valores, JSON_UNESCAPED_UNICODE) : null;
    }

    /**
     * Valida la garantia general y calcula su fecha de vencimiento desde la
     * fecha de incorporacion del activo.
     *
     * @return array{0:int,1:?int,2:?string}
     */
    private function datosGarantia(array $post, string $fechaIncorporacion): array
    {
        $tiene = ((string) ($post['tiene_garantia'] ?? '0')) === '1';
        if (!$tiene) {
            return [0, null, null];
        }

        $mesesRaw = trim((string) ($post['garantia_meses'] ?? ''));
        if ($mesesRaw === '' || !ctype_digit($mesesRaw)) {
            throw new \InvalidArgumentException('Debes indicar la duración de la garantía en meses.');
        }

        $meses = (int) $mesesRaw;
        if ($meses < 1 || $meses > 240) {
            throw new \InvalidArgumentException('La garantía debe tener entre 1 y 240 meses de duración.');
        }

        $fecha = \DateTimeImmutable::createFromFormat('!Y-m-d', $fechaIncorporacion);
        if (!$fecha || $fecha->format('Y-m-d') !== $fechaIncorporacion) {
            throw new \InvalidArgumentException('La fecha de incorporación no es válida para calcular la garantía.');
        }

        $fin = $fecha->modify('+' . $meses . ' months');

        return [1, $meses, $fin->format('Y-m-d')];
    }

    private function formatearDimensiones(array $datos): ?string
    {
        $alto = trim((string)($datos['dim_alto'] ?? ''));
        $ancho = trim((string)($datos['dim_ancho'] ?? ''));
        $fondo = trim((string)($datos['dim_fondo'] ?? ''));

        $partes = array_filter([$alto, $ancho, $fondo], static function ($valor) {
            return $valor !== '';
        });

        if (!$partes) {
            return null;
        }

        return implode(' x ', $partes) . ' cm';
    }

    /**
     * Agrega los campos tecnicos editables de Muebles, Herramientas, Textos,
     * Enseres y SST. Devuelve true cuando corresponde regenerar los atributos EAV.
     */
    private function agregarDatosTecnicosEdicion(array $activo, array &$post, array &$sets, array &$params, ?array $subcategoria = null): bool
    {
        $idCategoria = (int) ($activo['id_categoria'] ?? 0);
        $texto = static function (array $origen, string $campo): string {
            $valor = $origen[$campo] ?? '';
            return is_scalar($valor) ? trim((string) $valor) : '';
        };

        switch ($idCategoria) {
            case 7: // Muebles
                $material = $texto($post, 'material');
                if ($material !== '' && !in_array($material, ['Madera', 'Metal', 'Polipropileno', 'Mixto'], true)) {
                    throw new \InvalidArgumentException('El material seleccionado no es valido.');
                }
                $color = $texto($post, 'color');
                if (mb_strlen($color) > 50) {
                    throw new \InvalidArgumentException('El color no puede superar 50 caracteres.');
                }
                foreach (['dim_alto' => 'Alto', 'dim_ancho' => 'Ancho', 'dim_fondo' => 'Fondo'] as $campo => $etiqueta) {
                    $valor = $texto($post, $campo);
                    if ($valor !== '' && (!is_numeric($valor) || (float) $valor < 0 || (float) $valor > 99999)) {
                        throw new \InvalidArgumentException("{$etiqueta} debe ser un numero positivo.");
                    }
                }

                $sets[] = 'material = :material';
                $sets[] = 'color = :color';
                $sets[] = 'dimensiones = :dimensiones';
                $params[':material'] = $material !== '' ? $material : null;
                $params[':color'] = $color !== '' ? $color : null;
                $params[':dimensiones'] = $this->formatearDimensiones($post);
                return true;

            case 8: // Herramientas
                $tipoAlimentacion = $texto($post, 'tipo_alimentacion');
                if ($tipoAlimentacion !== ''
                    && !in_array($tipoAlimentacion, ['Manual', 'Eléctrica 110V', 'Eléctrica 220V', 'Batería', 'Combustión'], true)
                ) {
                    throw new \InvalidArgumentException('El tipo de alimentacion seleccionado no es valido.');
                }
                $potencia = $texto($post, 'potencia_voltaje');
                if (mb_strlen($potencia) > 50) {
                    throw new \InvalidArgumentException('La potencia o voltaje no puede superar 50 caracteres.');
                }
                $unidad = $texto($post, 'unidad_medida');
                if ($unidad !== '' && !in_array($unidad, ['Unidad', 'Kit', 'Caja'], true)) {
                    throw new \InvalidArgumentException('La unidad de medida seleccionada no es valida.');
                }
                $accesorios = $texto($post, 'accesorios');

                $sets[] = 'tipo_alimentacion = :tipo_alimentacion';
                $sets[] = 'potencia_voltaje = :potencia_voltaje';
                $sets[] = 'unidad_medida = :unidad_medida';
                $sets[] = 'accesorios = :accesorios';
                $params[':tipo_alimentacion'] = $tipoAlimentacion !== '' ? $tipoAlimentacion : null;
                $params[':potencia_voltaje'] = $potencia !== '' ? $potencia : null;
                $params[':unidad_medida'] = $unidad !== '' ? $unidad : null;
                $params[':accesorios'] = $accesorios !== '' ? $accesorios : null;
                return true;

            case 9: // Textos
                $titulo = $texto($post, 'titulo_obra');
                if (mb_strlen($titulo) > 255) {
                    throw new \InvalidArgumentException('El titulo de la obra no puede superar 255 caracteres.');
                }
                $isbn = $texto($post, 'isbn');
                if (mb_strlen($isbn) > 50) {
                    throw new \InvalidArgumentException('El ISBN o referencia no puede superar 50 caracteres.');
                }
                $edicion = $texto($post, 'edicion_anio');
                if (mb_strlen($edicion) > 50) {
                    throw new \InvalidArgumentException('La edicion o anio no puede superar 50 caracteres.');
                }
                $cantidadRaw = $texto($post, 'cantidad_stock');
                if ($cantidadRaw !== ''
                    && (preg_match('/^\d+$/', $cantidadRaw) !== 1 || (int) $cantidadRaw > 2147483647)
                ) {
                    throw new \InvalidArgumentException('La cantidad en stock debe ser un numero entero positivo.');
                }
                $estanteria = $texto($post, 'estanteria_pasillo');
                if (mb_strlen($estanteria) > 100) {
                    throw new \InvalidArgumentException('La estanteria o pasillo no puede superar 100 caracteres.');
                }

                $sets[] = 'titulo_obra = :titulo_obra';
                $sets[] = 'isbn = :isbn';
                $sets[] = 'edicion_anio = :edicion_anio';
                $sets[] = 'cantidad_stock = :cantidad_stock';
                $sets[] = 'estanteria_pasillo = :estanteria_pasillo';
                $params[':titulo_obra'] = $titulo !== '' ? $titulo : null;
                $params[':isbn'] = $isbn !== '' ? $isbn : null;
                $params[':edicion_anio'] = $edicion !== '' ? $edicion : null;
                $params[':cantidad_stock'] = $cantidadRaw !== '' ? (int) $cantidadRaw : null;
                $params[':estanteria_pasillo'] = $estanteria !== '' ? $estanteria : null;
                return true;

            case 10: // Enseres
                $color = $texto($post, 'color');
                if (mb_strlen($color) > 50) {
                    throw new \InvalidArgumentException('El color no puede superar 50 caracteres.');
                }
                $dimensiones = $texto($post, 'dimensiones');
                if (mb_strlen($dimensiones) > 100) {
                    throw new \InvalidArgumentException('Las dimensiones no pueden superar 100 caracteres.');
                }
                $voltaje = $texto($post, 'voltaje');
                if (mb_strlen($voltaje) > 50) {
                    throw new \InvalidArgumentException('El voltaje o potencia no puede superar 50 caracteres.');
                }
                $accesorios = $texto($post, 'accesorios');

                $sets[] = 'color = :color';
                $sets[] = 'dimensiones = :dimensiones';
                $sets[] = 'potencia_voltaje = :potencia_voltaje';
                $sets[] = 'accesorios = :accesorios';
                $params[':color'] = $color !== '' ? $color : null;
                $params[':dimensiones'] = $dimensiones !== '' ? $dimensiones : null;
                $params[':potencia_voltaje'] = $voltaje !== '' ? $voltaje : null;
                $params[':accesorios'] = $accesorios !== '' ? $accesorios : null;
                return true;

            case 11: // Seguridad y Salud en el Trabajo (SST)
                $this->prepararDatosSst($subcategoria ?? [], $post);
                return true;
        }

        return false;
    }

    private function guardarFoto(): ?string
    {
        if (empty($_FILES['foto']['name']) || ($_FILES['foto']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return null;
        }

        if (($_FILES['foto']['size'] ?? 0) > 5 * 1024 * 1024) {
            throw new \Exception("La fotografia no puede superar los 5 MB.");
        }

        $tiposPermitidos = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];

        $mime = function_exists('mime_content_type')
            ? mime_content_type($_FILES['foto']['tmp_name'])
            : ($_FILES['foto']['type'] ?? '');

        if (!isset($tiposPermitidos[$mime])) {
            throw new \Exception("La fotografia debe ser un archivo JPG, PNG o WEBP.");
        }

        $directorio = __DIR__ . '/../../public/uploads/inventario';
        if (!is_dir($directorio) && !mkdir($directorio, 0775, true) && !is_dir($directorio)) {
            throw new \Exception("No fue posible crear el directorio de fotografias.");
        }

        $nombreArchivo = 'activo_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $tiposPermitidos[$mime];

        if (!move_uploaded_file($_FILES['foto']['tmp_name'], $directorio . '/' . $nombreArchivo)) {
            throw new \Exception("No fue posible guardar la fotografia del activo.");
        }

        return '/uploads/inventario/' . $nombreArchivo;
    }

    private function eliminarFotoLocal(?string $ruta): void
    {
        if ($ruta === null || !str_starts_with($ruta, '/uploads/inventario/')) {
            return;
        }

        $archivo = __DIR__ . '/../../public/uploads/inventario/' . basename($ruta);
        if (is_file($archivo)) {
            @unlink($archivo);
        }
    }

    private function guardarDiscos(PDO $db, int $idActivo, array $discos): void
    {
        $stmt = $db->prepare("INSERT INTO activo_discos (id_activo, capacidad, unidad, tipo, serial)
                              VALUES (?, ?, ?, ?, ?)");

        foreach ($discos as $disco) {
            if (!is_array($disco)) {
                continue;
            }

            $capacidad = trim((string)($disco['capacidad'] ?? ''));
            $serial = trim((string)($disco['serial'] ?? ''));

            if ($capacidad === '' && $serial === '') {
                continue;
            }

            $stmt->execute([
                $idActivo,
                $capacidad ?: null,
                trim((string)($disco['unidad'] ?? '')) ?: null,
                trim((string)($disco['tipo'] ?? '')) ?: null,
                $serial ?: null,
            ]);
        }
    }

    private function guardarMemorias(PDO $db, int $idActivo, array $memorias): void
    {
        $stmt = $db->prepare("INSERT INTO activo_memorias (id_activo, capacidad, tipo, slot, serial)
                              VALUES (?, ?, ?, ?, ?)");

        foreach ($memorias as $memoria) {
            if (!is_array($memoria)) {
                continue;
            }

            $capacidad = trim((string)($memoria['capacidad'] ?? ''));
            $serial = trim((string)($memoria['serial'] ?? ''));

            if ($capacidad === '' && $serial === '') {
                continue;
            }

            $stmt->execute([
                $idActivo,
                $capacidad ?: null,
                trim((string)($memoria['tipo'] ?? '')) ?: null,
                trim((string)($memoria['slot'] ?? '')) ?: null,
                $serial ?: null,
            ]);
        }
    }

    /**
     * Registra perifericos directos (tipo, serial, modelo y marca) asociados
     * a un activo fisico.
     */
    private function guardarPerifericos(PDO $db, int $idActivo, array $perifericos): void
    {
        $filas = $this->normalizarPerifericos($perifericos);
        if ($filas === []) {
            return;
        }

        $stmt = $db->prepare("INSERT INTO activo_perifericos
                                (id_activo, id_periferico, tipo, serial, modelo, marca, fecha_registro)
                              VALUES (?, NULL, ?, ?, ?, ?, NOW())");

        foreach ($filas as $fila) {
            $stmt->execute([
                $idActivo,
                $fila['tipo'],
                $fila['serial'],
                $fila['modelo'],
                $fila['marca'],
            ]);
        }
    }

    /**
     * Valida las filas de perifericos enviadas por el formulario.
     *
     * @return array<int, array{tipo:string,serial:?string,modelo:?string,marca:?string}>
     */
    private function normalizarPerifericos(array $perifericos): array
    {
        $filas = [];

        foreach ($perifericos as $periferico) {
            if (!is_array($periferico)) {
                continue;
            }

            $tipo = trim((string) ($periferico['tipo'] ?? ''));
            $serial = trim((string) ($periferico['serial'] ?? ''));
            $modelo = trim((string) ($periferico['modelo'] ?? ''));
            $marca = trim((string) ($periferico['marca'] ?? ''));

            if ($tipo === '' && $serial === '' && $modelo === '' && $marca === '') {
                continue;
            }

            if ($tipo === '') {
                throw new \InvalidArgumentException('El tipo del periférico es obligatorio.');
            }
            if (mb_strlen($tipo) > 100) {
                throw new \InvalidArgumentException('El tipo del periférico no puede superar 100 caracteres.');
            }
            if (mb_strlen($serial) > 100) {
                throw new \InvalidArgumentException('El serial del periférico no puede superar 100 caracteres.');
            }
            if (mb_strlen($modelo) > 150) {
                throw new \InvalidArgumentException('El modelo del periférico no puede superar 150 caracteres.');
            }
            if (mb_strlen($marca) > 100) {
                throw new \InvalidArgumentException('La marca del periférico no puede superar 100 caracteres.');
            }

            $filas[] = [
                'tipo' => $tipo,
                'serial' => $serial !== '' ? $serial : null,
                'modelo' => $modelo !== '' ? $modelo : null,
                'marca' => $marca !== '' ? $marca : null,
            ];
        }

        return $filas;
    }

    /**
     * Desvincula perifericos existentes conservando el registro, la fecha y
     * el motivo obligatorio en el historial del activo.
     */
    private function desvincularPerifericos(PDO $db, int $idActivo, array $ids, array $motivos): void
    {
        $ids = array_values(array_unique(array_filter(
            array_map('intval', $ids),
            static fn (int $id): bool => $id > 0
        )));

        if ($ids === []) {
            return;
        }

        $stmtPeriferico = $db->prepare(
            "SELECT ap.id, ap.tipo, ap.serial, ap.modelo, ap.marca,
                    f.nombre_activo, f.codigo
             FROM activo_perifericos ap
             LEFT JOIN inventario_fisico f ON ap.id_periferico = f.id
             WHERE ap.id = ? AND ap.id_activo = ? AND ap.desvinculado_en IS NULL"
        );
        $stmtActualizar = $db->prepare(
            "UPDATE activo_perifericos
             SET desvinculado_en = NOW(), motivo_desvinculacion = ?
             WHERE id = ?"
        );
        $stmtHistorial = $db->prepare(
            "INSERT INTO historial_inventario (id_inventario, accion, observacion)
             VALUES (?, ?, ?)"
        );

        foreach ($ids as $idEnlace) {
            $motivoRaw = $motivos[$idEnlace] ?? $motivos[(string) $idEnlace] ?? '';
            $motivo = is_scalar($motivoRaw) ? trim((string) $motivoRaw) : '';

            if ($motivo === '') {
                throw new \InvalidArgumentException(
                    'El motivo es obligatorio para desvincular un periférico.'
                );
            }
            if (mb_strlen($motivo) > 255) {
                throw new \InvalidArgumentException(
                    'El motivo de desvinculación no puede superar 255 caracteres.'
                );
            }

            $stmtPeriferico->execute([$idEnlace, $idActivo]);
            $periferico = $stmtPeriferico->fetch(PDO::FETCH_ASSOC);
            if (!$periferico) {
                throw new \InvalidArgumentException(
                    'El periférico no pertenece al activo o ya fue desvinculado.'
                );
            }

            $stmtActualizar->execute([$motivo, $idEnlace]);

            $nombre = trim((string) ($periferico['tipo'] ?? ''));
            if ($nombre === '') {
                $nombre = trim((string) ($periferico['nombre_activo'] ?? 'Periférico'));
            }
            $identificador = trim((string) ($periferico['serial'] ?? ''));
            if ($identificador === '') {
                $identificador = trim((string) ($periferico['codigo'] ?? ''));
            }

            $detalle = 'Periférico desvinculado: ' . $nombre;
            if ($identificador !== '') {
                $detalle .= ' (' . $identificador . ')';
            }
            $detalle .= '. Motivo: ' . $motivo;

            $stmtHistorial->execute([
                $idActivo,
                'Desvinculación de periférico',
                mb_substr($detalle, 0, 255),
            ]);
        }
    }

    /**
     * Guarda las especificaciones en las tablas normalizadas atributos /
     * inventario_atributos, usando el catalogo de atributos por categoria.
     */
    private function guardarAtributos(PDO $db, int $idActivo, array $subcategoria, array $post): void
    {
        $slug = (string) ($subcategoria['slug'] ?? '');
        $mapa = $this->mapaAtributos()[$slug] ?? [];

        if ($mapa === []) {
            return;
        }

        $stmtAtributos = $db->prepare("SELECT id_atributo, slug, tipo_dato
                                       FROM atributos
                                       WHERE activo = 1
                                         AND id_categoria = ?
                                         AND (id_subcategoria = ? OR id_subcategoria IS NULL)
                                       ORDER BY orden, id_atributo");
        $stmtAtributos->execute([
            (int) $subcategoria['id_categoria'],
            (int) $subcategoria['id_subcategoria'],
        ]);

        $db->prepare("DELETE FROM inventario_atributos WHERE id_activo = ?")->execute([$idActivo]);

        $stmtInsertar = $db->prepare("INSERT INTO inventario_atributos
                                          (id_activo, id_atributo, id_opcion, valor_texto, valor_numero)
                                      VALUES (?, ?, ?, ?, ?)");
        $stmtOpcion = $db->prepare("SELECT id_opcion
                                    FROM atributo_opciones
                                    WHERE id_atributo = ? AND valor = ? AND activo = 1
                                    LIMIT 1");

        foreach ($stmtAtributos->fetchAll(PDO::FETCH_ASSOC) as $atributo) {
            $campo = $mapa[$atributo['slug']] ?? null;
            if ($campo === null) {
                continue;
            }

            $tipo = $atributo['tipo_dato'];

            if ($tipo === 'opcion' || $tipo === 'opcion_multiple') {
                $valores = $post[$campo] ?? [];
                if (!is_array($valores)) {
                    $valores = $valores !== '' ? [$valores] : [];
                }

                foreach (array_unique(array_map('trim', $valores)) as $valor) {
                    if ($valor === '') {
                        continue;
                    }

                    $stmtOpcion->execute([(int) $atributo['id_atributo'], $valor]);
                    $idOpcion = (int) $stmtOpcion->fetchColumn();

                    if ($idOpcion <= 0) {
                        throw new \InvalidArgumentException("La opcion '{$valor}' no es valida para {$atributo['slug']}.");
                    }

                    $stmtInsertar->execute([
                        $idActivo,
                        (int) $atributo['id_atributo'],
                        $idOpcion,
                        null,
                        null,
                    ]);
                }

                continue;
            }

            $valor = trim((string) ($post[$campo] ?? ''));
            if ($valor === '') {
                continue;
            }

            if (str_starts_with((string) $atributo['slug'], 'fecha_')) {
                $fecha = \DateTimeImmutable::createFromFormat('!Y-m-d', $valor);
                if (!$fecha || $fecha->format('Y-m-d') !== $valor) {
                    throw new \InvalidArgumentException("La fecha de {$atributo['nombre']} no es valida.");
                }
            }

            if ($tipo === 'numero' || $tipo === 'decimal') {
                if (!is_numeric($valor)) {
                    throw new \InvalidArgumentException("El valor de {$atributo['slug']} debe ser numerico.");
                }
                if (str_starts_with((string) $atributo['slug'], 'frecuencia_') && (int) $valor < 1) {
                    throw new \InvalidArgumentException("La frecuencia de {$atributo['nombre']} debe ser mayor a cero.");
                }

                $stmtInsertar->execute([
                    $idActivo,
                    (int) $atributo['id_atributo'],
                    null,
                    null,
                    (float) $valor,
                ]);

                continue;
            }

            $stmtInsertar->execute([
                $idActivo,
                (int) $atributo['id_atributo'],
                null,
                $valor,
                null,
            ]);
        }
    }

    private function tipoFormulario(int $idCategoria): string
    {
        return match ($idCategoria) {
            7 => 'muebles',
            8 => 'herramientas',
            9 => 'textos',
            10 => 'enseres',
            11 => 'sst',
            default => 'tecnologia',
        };
    }

    /**
     * Completa fechas de vencimiento/revision de SST a partir de la fecha base
     * y la frecuencia en meses, sin sobrescribir una fecha ingresada a mano.
     */
    private function prepararDatosSst(array $subcategoria, array &$post): void
    {
        $slug = (string) ($subcategoria['slug'] ?? '');
        $texto = static function (array $origen, string $campo): string {
            $valor = $origen[$campo] ?? '';
            return is_scalar($valor) ? trim((string) $valor) : '';
        };

        switch ($slug) {
            case 'extintor':
                $post['fecha_proximo_vencimiento'] = $this->calcularProximaFecha(
                    $texto($post, 'fecha_ultima_recarga'),
                    $texto($post, 'frecuencia_recarga_meses'),
                    $texto($post, 'fecha_proximo_vencimiento')
                );
                break;

            case 'camilla':
                $post['fecha_proxima_inspeccion'] = $this->calcularProximaFecha(
                    $texto($post, 'fecha_ultima_inspeccion'),
                    $texto($post, 'frecuencia_inspeccion_meses'),
                    $texto($post, 'fecha_proxima_inspeccion')
                );
                break;

            case 'equipo_emergencia':
                $post['fecha_proxima_revision'] = $this->calcularProximaFecha(
                    $texto($post, 'fecha_ultima_revision'),
                    $texto($post, 'frecuencia_revision_meses'),
                    $texto($post, 'fecha_proxima_revision')
                );
                break;
        }
    }

    private function calcularProximaFecha(string $fechaBase, string $mesesRaw, string $fechaManual): string
    {
        $fechaManual = trim($fechaManual);
        if ($fechaManual !== '') {
            return $fechaManual;
        }

        $fechaBase = trim($fechaBase);
        $mesesRaw = trim($mesesRaw);
        if ($fechaBase === '' || $mesesRaw === '' || !ctype_digit($mesesRaw)) {
            return '';
        }

        $meses = (int) $mesesRaw;
        if ($meses < 1) {
            return '';
        }

        $fecha = \DateTimeImmutable::createFromFormat('!Y-m-d', $fechaBase);
        if (!$fecha || $fecha->format('Y-m-d') !== $fechaBase) {
            return '';
        }

        return $fecha->modify("+{$meses} months")->format('Y-m-d');
    }

    /**
     * Prefijo de dos letras del tipo de inventario seleccionado.
     * Textos usa TX para no chocar con Tecnologia (TE); SST usa la sigla SS.
     */
    private function prefijoTipoInventario(int $idCategoria): string
    {
        return match ($idCategoria) {
            6 => 'TE',
            7 => 'MU',
            8 => 'HE',
            9 => 'TX',
            10 => 'EN',
            11 => 'SS',
            default => 'XX',
        };
    }

    /**
     * Primeras dos letras del nombre del producto, sin tildes ni simbolos.
     */
    private function prefijoProducto(string $texto): string
    {
        $texto = strtr($texto, [
            'Á' => 'A', 'À' => 'A', 'Ä' => 'A', 'Â' => 'A', 'á' => 'a', 'à' => 'a', 'ä' => 'a', 'â' => 'a',
            'É' => 'E', 'È' => 'E', 'Ë' => 'E', 'Ê' => 'E', 'é' => 'e', 'è' => 'e', 'ë' => 'e', 'ê' => 'e',
            'Í' => 'I', 'Ì' => 'I', 'Ï' => 'I', 'Î' => 'I', 'í' => 'i', 'ì' => 'i', 'ï' => 'i', 'î' => 'i',
            'Ó' => 'O', 'Ò' => 'O', 'Ö' => 'O', 'Ô' => 'O', 'ó' => 'o', 'ò' => 'o', 'ö' => 'o', 'ô' => 'o',
            'Ú' => 'U', 'Ù' => 'U', 'Ü' => 'U', 'Û' => 'U', 'ú' => 'u', 'ù' => 'u', 'ü' => 'u', 'û' => 'u',
            'Ñ' => 'N', 'ñ' => 'n',
        ]);

        $limpio = preg_replace('/[^A-Za-z0-9]/', '', $texto) ?? '';
        $prefijo = strtoupper(substr($limpio, 0, 2));

        return $prefijo !== '' ? $prefijo : 'XX';
    }

    /**
     * Codigo interno: 2 letras del tipo + 2 del nombre + consecutivo propio
     * del tipo de inventario (cada tipo empieza en 01).
     */
    private function generarCodigoActivo(PDO $db, int $idCategoria, string $nombreActivo): string
    {
        $prefijoTipo = $this->prefijoTipoInventario($idCategoria);
        $base = $prefijoTipo . $this->prefijoProducto($nombreActivo);

        $stmt = $db->prepare("SELECT codigo FROM inventario_fisico WHERE id_categoria = ? FOR UPDATE");
        $stmt->execute([$idCategoria]);

        $patron = '/^' . preg_quote($prefijoTipo, '/') . '[A-Z]{2}(\d+)$/';
        $maximo = 0;
        foreach ($stmt->fetchAll(PDO::FETCH_COLUMN) as $codigoExistente) {
            if (preg_match($patron, strtoupper((string) $codigoExistente), $coincidencia)) {
                $maximo = max($maximo, (int) $coincidencia[1]);
            }
        }

        $siguiente = $maximo + 1;
        $stmtExiste = $db->prepare("SELECT COUNT(*) FROM inventario_fisico WHERE codigo = ?");
        do {
            $codigo = $base . str_pad((string) $siguiente, 2, '0', STR_PAD_LEFT);
            $stmtExiste->execute([$codigo]);
            $existe = (int) $stmtExiste->fetchColumn() > 0;
            if ($existe) {
                $siguiente++;
            }
        } while ($existe);

        return $codigo;
    }

    /**
     * Serial automatico global SN001, SN002... independiente del tipo de
     * inventario seleccionado.
     */
    private function generarSerialAutomatico(PDO $db, bool $bloquear = false): string
    {
        $sql = "SELECT serial FROM inventario_fisico WHERE serial REGEXP '^SN[0-9]+$'"
            . ($bloquear ? ' FOR UPDATE' : '');
        $maximo = 0;

        foreach ($db->query($sql)->fetchAll(PDO::FETCH_COLUMN) as $serialExistente) {
            $numero = (int) substr((string) $serialExistente, 2);
            if ($numero > $maximo) {
                $maximo = $numero;
            }
        }

        $siguiente = $maximo + 1;
        $stmtExiste = $db->prepare("SELECT COUNT(*) FROM inventario_fisico WHERE serial = ?");
        do {
            $serial = 'SN' . str_pad((string) $siguiente, 3, '0', STR_PAD_LEFT);
            $stmtExiste->execute([$serial]);
            $existe = (int) $stmtExiste->fetchColumn() > 0;
            if ($existe) {
                $siguiente++;
            }
        } while ($existe);

        return $serial;
    }

    private function crearSede(PDO $db, string $nombre, int $idMunicipio): int
    {
        $stmt = $db->prepare("SELECT id FROM sedes WHERE nombre = ? LIMIT 1");
        $stmt->execute([$nombre]);
        $idSede = (int) $stmt->fetchColumn();

        if ($idSede > 0) {
            $db->prepare("UPDATE sedes SET activo = 1, id_municipio = COALESCE(id_municipio, ?) WHERE id = ?")
                ->execute([$idMunicipio, $idSede]);
            return $idSede;
        }

        $stmt = $db->prepare("INSERT INTO sedes (nombre, direccion, id_municipio, activo)
                              VALUES (?, NULL, ?, 1)");
        $stmt->execute([$nombre, $idMunicipio]);

        return (int) $db->lastInsertId();
    }

    private function crearZona(PDO $db, int $idSede, string $nombre): int
    {
        $stmt = $db->prepare("INSERT INTO sedes_zonas (id_sede, nombre, activo)
                              VALUES (?, ?, 1)
                              ON DUPLICATE KEY UPDATE id_zona = LAST_INSERT_ID(id_zona), activo = 1");
        $stmt->execute([$idSede, $nombre]);

        return (int) $db->lastInsertId();
    }

    private function marcaGenerica(PDO $db): int
    {
        $stmt = $db->query("SELECT mar_id FROM marca WHERE mar_nombre = 'GENERICO' LIMIT 1");
        $idMarca = (int) $stmt->fetchColumn();

        if ($idMarca > 0) {
            return $idMarca;
        }

        $db->prepare("INSERT INTO marca (mar_nombre) VALUES ('GENERICO')")->execute();
        return (int) $db->lastInsertId();
    }

    /**
     * Relaciona cada slug de atributo con el nombre del campo del formulario.
     */
    private function mapaAtributos(): array
    {
        $muebles = [
            'material' => 'material',
            'color' => 'color',
            'dim_alto' => 'dim_alto',
            'dim_ancho' => 'dim_ancho',
            'dim_fondo' => 'dim_fondo',
        ];

        $herramientas = [
            'tipo_alimentacion' => 'tipo_alimentacion',
            'potencia_voltaje' => 'potencia_voltaje',
            'unidad_medida' => 'unidad_medida',
            'accesorios' => 'accesorios',
        ];

        $textos = [
            'titulo_obra' => 'titulo_obra',
            'isbn' => 'isbn',
            'edicion_anio' => 'edicion_anio',
            'cantidad_stock' => 'cantidad_stock',
            'estanteria_pasillo' => 'estanteria_pasillo',
        ];

        $tecnologiaSimple = [
            'especificaciones_adicionales' => 'especificaciones_adicionales',
        ];

        $sstCampos = static function (array $slugs): array {
            return array_combine($slugs, $slugs);
        };

        $enseres = [
            'capacidad' => 'capacidad',
            'voltaje' => 'voltaje',
            'color' => 'color',
            'dimensiones' => 'dimensiones',
            'accesorios' => 'accesorios',
        ];

        return [
            'computador' => [
                'procesador' => 'procesador',
                'sistema_operativo' => 'sistema_operativo',
                'tipo_computadora' => 'tipo_computadora',
            ],
            'monitor' => [
                'tamano_pulgadas' => 'monitor_tamano_pulgadas',
                'entradas_video' => 'monitor_entradas_video',
            ],
            'impresora' => [
                'tipo_impresora' => 'impresora_tipo',
                'tecnologia_impresion' => 'impresora_tecnologia',
                'tamanos_papel' => 'impresora_tamanos_papel',
                'conectividad' => 'impresora_conectividad',
                'velocidad_ppm' => 'impresora_velocidad_ppm',
                'resolucion_dpi' => 'impresora_resolucion_dpi',
            ],
            'escaner' => [
                'tipo_escaner' => 'escaner_tipo',
                'resolucion_dpi' => 'escaner_resolucion_dpi',
                'velocidad_ppm' => 'escaner_velocidad_ppm',
                'tamano_max_papel' => 'escaner_tamano_max_papel',
                'conectividad' => 'escaner_conectividad',
            ],
            'teclado' => $tecnologiaSimple,
            'mouse' => $tecnologiaSimple,
            'video_beam' => $tecnologiaSimple,
            'camara_video' => $tecnologiaSimple,
            'videograbadora_audio' => $tecnologiaSimple,
            'parlante' => $tecnologiaSimple,
            'escritorio' => $muebles,
            'silla' => $muebles,
            'archivador' => $muebles,
            'mobiliario_aula' => $muebles,
            'herramienta_electrica' => $herramientas,
            'herramienta_manual' => $herramientas,
            'equipo_campo' => $herramientas,
            'kit_operativo' => $herramientas,
            'cartilla' => $textos,
            'libro' => $textos,
            'guia' => $textos,
            'material_didactico' => $textos,
            'nevera' => $enseres,
            'ventilador' => $enseres,
            'aire_acondicionado' => $enseres,
            'horno_microondas' => $enseres,
            'licuadora' => $enseres,
            'cafetera' => $enseres,
            'estufa' => $enseres,
            'robot_aspiradora' => $enseres,
            'extintor' => $sstCampos([
                'tipo_extintor',
                'capacidad_extintor',
                'fecha_ultima_recarga',
                'frecuencia_recarga_meses',
                'fecha_proximo_vencimiento',
                'estado_presion',
                'responsable_inspeccion',
            ]),
            'camilla' => $sstCampos([
                'tipo_camilla',
                'capacidad_carga_kg',
                'material_camilla',
                'dimensiones',
                'fecha_ultima_inspeccion',
                'frecuencia_inspeccion_meses',
                'fecha_proxima_inspeccion',
                'accesorios',
            ]),
            'botiquin' => $sstCampos([
                'tipo_botiquin',
                'contenido_botiquin',
                'fecha_vencimiento_insumos',
                'frecuencia_revision_meses',
                'responsable_botiquin',
            ]),
            'epp' => $sstCampos([
                'tipo_epp',
                'talla_epp',
                'fecha_entrega_epp',
                'fecha_vencimiento_epp',
                'frecuencia_reposicion_meses',
                'responsable_entrega_epp',
            ]),
            'senalizacion' => $sstCampos([
                'tipo_senalizacion',
                'material_senal',
                'dimensiones_senal',
                'cantidad_senal',
                'fecha_instalacion_senal',
                'estado_senal',
            ]),
            'equipo_emergencia' => $sstCampos([
                'tipo_equipo_emergencia',
                'fecha_ultima_revision',
                'frecuencia_revision_meses',
                'fecha_proxima_revision',
                'accesorios_equipo',
                'responsable_equipo',
            ]),
        ];
    }
}
