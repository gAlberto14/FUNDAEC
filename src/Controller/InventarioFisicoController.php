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
                       FROM inventario_fisico f
                       JOIN inventario i ON f.id_inventario = i.id_inventario
                       LEFT JOIN categorias_equipos c ON f.id_categoria = c.id_categoria
                       LEFT JOIN subcategorias_equipos s ON f.id_subcategoria = s.id_subcategoria
                       LEFT JOIN marca m ON f.marca = m.mar_id
                       LEFT JOIN sedes se ON f.id_sede = se.id
                       LEFT JOIN cat_municipios mu ON f.id_municipio = mu.id_municipio
                       LEFT JOIN cat_pisos pi ON f.id_piso = pi.id_piso
                       LEFT JOIN cat_areas ar ON f.id_area = ar.id_area
                       LEFT JOIN sedes_zonas z ON f.id_zona = z.id_zona
                       LEFT JOIN estado_inventario ei ON f.estado = ei.id
                       WHERE i.activo = 1 AND i.tipo_inventario = 1
                       ORDER BY f.id DESC";

        $inventario_fisico = $db->query($sqlFisicos)->fetchAll(PDO::FETCH_ASSOC);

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
        $sqlPerifericos = "SELECT ap.id_activo, ap.id_periferico, f.nombre_activo, f.codigo, f.serial,
                                  c.nombre_categoria
                           FROM activo_perifericos ap
                           JOIN inventario_fisico f ON ap.id_periferico = f.id
                           LEFT JOIN categorias_equipos c ON f.id_categoria = c.id_categoria
                           ORDER BY ap.id_activo, f.nombre_activo";
        foreach ($db->query($sqlPerifericos)->fetchAll(PDO::FETCH_ASSOC) as $periferico) {
            $perifericosPorActivo[$periferico['id_activo']][] = $periferico;
        }

        $atributosPorActivo = [];
        if ($inventario_fisico) {
            $idsActivos = array_map(static function ($fila) {
                return (int) $fila['id'];
            }, $inventario_fisico);
            $marcadores = implode(',', array_fill(0, count($idsActivos), '?'));

            $sqlAtributos = "SELECT ia.id_activo, ia.id_atributo, ia.valor_texto, ia.valor_numero,
                                    a.nombre, a.tipo_dato, a.unidad,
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
                        'nombre' => $filaAtributo['nombre'],
                        'tipo_dato' => $filaAtributo['tipo_dato'],
                        'valores' => [],
                    ];
                }

                if ($filaAtributo['opcion_valor'] !== null) {
                    $valor = (string) $filaAtributo['opcion_valor'];
                } elseif ($filaAtributo['valor_numero'] !== null) {
                    $valor = rtrim(rtrim(number_format((float) $filaAtributo['valor_numero'], 2, '.', ''), '0'), '.');
                    if (!empty($filaAtributo['unidad'])) {
                        $valor .= ' ' . $filaAtributo['unidad'];
                    }
                } else {
                    $valor = trim((string) $filaAtributo['valor_texto']);
                }

                if ($valor !== '' && !in_array($valor, $atributosPorActivo[$idActivo][$idAtributo]['valores'], true)) {
                    $atributosPorActivo[$idActivo][$idAtributo]['valores'][] = $valor;
                }
            }
        }

        foreach ($inventario_fisico as &$fisico) {
            $fisico['discos'] = $discosPorActivo[$fisico['id']] ?? [];
            $fisico['memorias'] = $memoriasPorActivo[$fisico['id']] ?? [];
            $fisico['perifericos'] = $perifericosPorActivo[$fisico['id']] ?? [];
            $fisico['atributos'] = array_values($atributosPorActivo[$fisico['id']] ?? []);
        }
        unset($fisico);

        // Catalogos para el formulario de registro individual.
        $categorias = $db->query("SELECT c.id_categoria, c.nombre_categoria, c.descripcion
                                  FROM categorias_equipos c
                                  WHERE c.id_categoria IN (6, 7, 8, 9, 10)
                                    AND EXISTS (
                                      SELECT 1 FROM subcategorias_equipos s
                                      WHERE s.id_categoria = c.id_categoria
                                  )
                                  ORDER BY FIELD(c.id_categoria, 6, 7, 8, 9, 10)")->fetchAll(PDO::FETCH_ASSOC);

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

        $rolActual = (string) ($_SESSION['user_role'] ?? '');
        $puedeEscribir = \App\Security\Permisos::puedeEscribir($rolActual);
        $puedeEliminar = \App\Security\Permisos::puedeEliminarActivos($rolActual);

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
                'codigo' => 'Activo fijo / codigo',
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
            $codigo = trim((string)$_POST['codigo']);
            $serial = trim((string)($_POST['serial'] ?? ''));

            if ($tipoFormulario === 'tecnologia' && $serial === '') {
                throw new \Exception("El campo Serial es obligatorio para los activos de tecnologia.");
            }

            if ($serial === '') {
                $serial = $this->generarSerial($codigo);
            }

            $stmtDuplicado = $db->prepare("SELECT COUNT(*) FROM inventario_fisico WHERE codigo = ? OR serial = ?");
            $stmtDuplicado->execute([$codigo, $serial]);
            if ((int)$stmtDuplicado->fetchColumn() > 0) {
                throw new \Exception("El codigo de activo fijo o el serial ya se encuentran registrados.");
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
                    $datos['tamano_max_papel'] = trim((string)($_POST['escaner_tamano_max_papel'] ?? '')) ?: null;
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
            if ($serial === '') {
                throw new \InvalidArgumentException('El serial es obligatorio.');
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

            $foto = $this->guardarFoto();
            $sets = [
                'nombre_activo = :nombre',
                'serial = :serial',
                'valor_unitario = :valor',
                'vida_util_anos = :vida',
                'estado = :estado',
                'observaciones = :observaciones',
            ];
            $params = [
                ':nombre' => $nombre,
                ':serial' => $serial,
                ':valor' => $valorRaw === '' ? null : $valorRaw,
                ':vida' => $vidaUtil,
                ':estado' => $estado,
                ':observaciones' => trim((string) ($_POST['observaciones'] ?? '')) ?: null,
                ':id' => $idActivo,
            ];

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

            foreach (['prestamo' => 'id_activo_fisico', 'alquiler' => 'activo', 'traslados' => 'id_activo'] as $tabla => $columna) {
                $stmt = $db->prepare("SELECT COUNT(*) FROM `{$tabla}` WHERE `{$columna}` = ?");
                $stmt->execute([$idActivo]);
                if ((int) $stmt->fetchColumn() > 0) {
                    throw new \InvalidArgumentException(
                        'No se puede eliminar: el activo tiene préstamos, alquileres o traslados registrados. '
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

    /**
     * Etiqueta termica imprimible con el QR unico del activo (P2-04).
     */
    public function etiqueta()
    {
        $idActivo = (int) ($_GET['id'] ?? 0);
        if ($idActivo <= 0) {
            http_response_code(404);
            exit('Activo no encontrado');
        }

        $db = (new Database())->getConnection();
        $sql = "SELECT f.id, f.nombre_activo, f.codigo, f.serial, f.foto,
                       f.modelo, m.mar_nombre, c.nombre_categoria, s.nombre_subcategoria,
                       se.nombre AS sede_nombre, mu.nombre AS municipio_nombre,
                       z.nombre AS zona_nombre, p.nombre AS piso_nombre, a.nombre AS area_nombre,
                       e.nombre AS estado_nombre
                FROM inventario_fisico f
                LEFT JOIN marca m ON f.marca = m.mar_id
                LEFT JOIN categorias_equipos c ON f.id_categoria = c.id_categoria
                LEFT JOIN subcategorias_equipos s ON f.id_subcategoria = s.id_subcategoria
                LEFT JOIN sedes se ON f.id_sede = se.id
                LEFT JOIN cat_municipios mu ON f.id_municipio = mu.id_municipio
                LEFT JOIN sedes_zonas z ON f.id_zona = z.id_zona
                LEFT JOIN cat_pisos p ON f.id_piso = p.id_piso
                LEFT JOIN cat_areas a ON f.id_area = a.id_area
                LEFT JOIN estado_inventario e ON f.estado = e.id
                WHERE f.id = ?";
        $stmt = $db->prepare($sql);
        $stmt->execute([$idActivo]);
        $activo = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$activo) {
            http_response_code(404);
            exit('Activo no encontrado');
        }

        $codigoQr = trim((string) ($activo['codigo'] ?? ''));
        if ($codigoQr === '') {
            $codigoQr = trim((string) $activo['serial']);
        }
        $esHttps = (!empty($_SERVER['HTTPS']) && strtolower((string) $_SERVER['HTTPS']) !== 'off')
            || strtolower((string) ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https';
        $host = (string) ($_SERVER['HTTP_HOST'] ?? 'localhost');
        $urlVerificacion = ($esHttps ? 'https' : 'http') . '://' . $host
            . '/verificar-activo?codigo=' . rawurlencode($codigoQr);

        include __DIR__ . '/../View/EtiquetaActivo.php';
        exit;
    }

    /**
     * Verificacion en campo: busca por codigo o serial y muestra la ficha
     * actual del activo para el movil (P2-04).
     */
    public function verificar()
    {
        $db = (new Database())->getConnection();
        $codigoRaw = $_GET['codigo'] ?? '';
        $codigo = is_scalar($codigoRaw) ? trim((string) $codigoRaw) : '';
        $activo = null;
        $ultimoTraslado = null;

        if ($codigo !== '') {
            $sql = "SELECT f.id, f.nombre_activo, f.codigo, f.serial, f.foto,
                           f.valor_unitario, f.vida_util_anos, f.observaciones, f.motivo_cambio,
                           m.mar_nombre, f.modelo, c.nombre_categoria, s.nombre_subcategoria,
                           se.nombre AS sede_nombre, mu.nombre AS municipio_nombre,
                           z.nombre AS zona_nombre, p.nombre AS piso_nombre, a.nombre AS area_nombre,
                           e.nombre AS estado_nombre
                    FROM inventario_fisico f
                    LEFT JOIN marca m ON f.marca = m.mar_id
                    LEFT JOIN categorias_equipos c ON f.id_categoria = c.id_categoria
                    LEFT JOIN subcategorias_equipos s ON f.id_subcategoria = s.id_subcategoria
                    LEFT JOIN sedes se ON f.id_sede = se.id
                    LEFT JOIN cat_municipios mu ON f.id_municipio = mu.id_municipio
                    LEFT JOIN sedes_zonas z ON f.id_zona = z.id_zona
                    LEFT JOIN cat_pisos p ON f.id_piso = p.id_piso
                    LEFT JOIN cat_areas a ON f.id_area = a.id_area
                    LEFT JOIN estado_inventario e ON f.estado = e.id
                    WHERE f.codigo = :codigo OR f.serial = :serial
                    LIMIT 1";
            $stmt = $db->prepare($sql);
            $stmt->execute([':codigo' => $codigo, ':serial' => $codigo]);
            $activo = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;

            if ($activo) {
                $stmt = $db->prepare(
                    "SELECT t.motivo, t.fecha_traslado,
                            CONCAT(u.primer_nombre, ' ', u.primer_apellido) AS usuario,
                            so.nombre AS sede_o, zo.nombre AS zona_o,
                            sd.nombre AS sede_d, zd.nombre AS zona_d
                     FROM traslados t
                     JOIN usuarios u ON u.usuario_cedula = t.realizado_por
                     LEFT JOIN sedes so ON so.id = t.id_sede_origen
                     LEFT JOIN sedes_zonas zo ON zo.id_zona = t.id_zona_origen
                     LEFT JOIN sedes sd ON sd.id = t.id_sede_destino
                     LEFT JOIN sedes_zonas zd ON zd.id_zona = t.id_zona_destino
                     WHERE t.id_activo = ?
                     ORDER BY t.fecha_traslado DESC
                     LIMIT 1"
                );
                $stmt->execute([(int) $activo['id']]);
                $ultimoTraslado = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
            }
        }

        $currentView = 'verificar';
        include __DIR__ . '/../View/VerificarActivo.php';
    }

    /**
     * Buscador de perifericos existentes para asociarlos a un computador.
     */
    public function buscarPerifericos()
    {
        header('Content-Type: application/json; charset=UTF-8');

        $termino = trim((string)($_GET['q'] ?? ''));
        if (mb_strlen($termino) < 2) {
            echo json_encode([]);
            exit;
        }

        $db = (new Database())->getConnection();
        $sql = "SELECT f.id, f.nombre_activo, f.codigo, f.serial,
                       c.nombre_categoria, m.mar_nombre
                FROM inventario_fisico f
                JOIN inventario i ON f.id_inventario = i.id_inventario
                LEFT JOIN categorias_equipos c ON f.id_categoria = c.id_categoria
                LEFT JOIN marca m ON f.marca = m.mar_id
                WHERE i.activo = 1
                  AND (
                      f.nombre_activo LIKE :t1
                      OR f.codigo LIKE :t2
                      OR f.serial LIKE :t3
                      OR m.mar_nombre LIKE :t4
                  )
                ORDER BY f.nombre_activo
                LIMIT 10";

        $stmt = $db->prepare($sql);
        $like = '%' . $termino . '%';
        $stmt->execute([
            ':t1' => $like,
            ':t2' => $like,
            ':t3' => $like,
            ':t4' => $like,
        ]);

        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC), JSON_UNESCAPED_UNICODE);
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

    private function guardarPerifericos(PDO $db, int $idActivo, array $perifericos): void
    {
        $stmt = $db->prepare("INSERT IGNORE INTO activo_perifericos (id_activo, id_periferico) VALUES (?, ?)");

        foreach (array_unique(array_map('intval', $perifericos)) as $idPeriferico) {
            if ($idPeriferico <= 0 || $idPeriferico === $idActivo) {
                continue;
            }

            $stmt->execute([$idActivo, $idPeriferico]);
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
                        throw new \Exception("La opcion '{$valor}' no es valida para {$atributo['slug']}.");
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

            if ($tipo === 'numero' || $tipo === 'decimal') {
                if (!is_numeric($valor)) {
                    throw new \Exception("El valor de {$atributo['slug']} debe ser numerico.");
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
            default => 'tecnologia',
        };
    }

    private function generarSerial(string $codigo): string
    {
        $base = preg_replace('/[^A-Za-z0-9_-]/', '', $codigo) ?: 'ACTIVO';
        return 'S/N-' . substr($base, 0, 80) . '-' . substr(sha1($codigo), 0, 12);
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
        ];
    }
}
