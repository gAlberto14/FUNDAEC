<?php

namespace App\Controller;

use App\Models\Database;
use App\Models\Notificacion;
use PDO;

class NotificacionController
{
    private function obtenerRolUsuario()
    {
        $db = (new Database())->getConnection();
        $usuarioCedula = $_SESSION['user_id'] ?? null;
        
        if (!$usuarioCedula) {
            return null;
        }

        $sql = "SELECT r.rol_nombre 
                FROM usuarios u
                JOIN roles r ON u.rol = r.rol_id
                WHERE u.usuario_cedula = ?";
        
        $stmt = $db->prepare($sql);
        $stmt->execute([$usuarioCedula]);
        
        return $stmt->fetchColumn();
    }

    public function index()
    {
        $db = (new Database())->getConnection();
        $notificacionModel = new Notificacion($db);

        $filtro = (string) ($_GET['filtro'] ?? 'all');
        if (!in_array($filtro, ['all', 'unread', 'read', 'alerts', 'pending_review', 'reviewed'], true)) {
            $filtro = 'all';
        }
        $usuarioCedula = $_SESSION['user_id'] ?? null;
        $rol = $this->obtenerRolUsuario();

        $porPagina = 10;
        $paginaSolicitada = max(1, (int) ($_GET['pagina'] ?? 1));
        $totalFiltradas = (int) $notificacionModel->contarTodas($filtro, $usuarioCedula, $rol);
        $totalPaginas = max(1, (int) ceil($totalFiltradas / $porPagina));
        $paginaActual = min($paginaSolicitada, $totalPaginas);
        $offset = ($paginaActual - 1) * $porPagina;

        // Obtener notificaciones según rol
        $notificaciones = $notificacionModel->obtenerTodas($filtro, $porPagina, $usuarioCedula, $rol, $offset);
        $noLeidas = $notificacionModel->contarNoLeidas($usuarioCedula, $rol);

        // Contar por categoría
        $sqlCategorias = "SELECT 
                            COUNT(*) as total,
                            SUM(CASE WHEN leida = 0 THEN 1 ELSE 0 END) as no_leidas,
                            SUM(CASE WHEN leida = 1 THEN 1 ELSE 0 END) as leidas,
                            SUM(CASE WHEN prioridad = 'alta' THEN 1 ELSE 0 END) as alertas,
                            SUM(CASE WHEN prioridad = 'alta' AND COALESCE(revisada, 0) = 0 THEN 1 ELSE 0 END) as pendientes_revision,
                            SUM(CASE WHEN COALESCE(revisada, 0) = 1 THEN 1 ELSE 0 END) as revisadas
                          FROM notificacion
                          WHERE eliminada = 0";

        // Aplicar filtros de rol
        $params = [];
        if ($usuarioCedula && $rol) {
            $rol = \App\Security\Permisos::normalizarRol((string) $rol);
            
            if ($rol === \App\Security\Permisos::ADMIN) {
                $sqlCategorias .= " AND (usuario_destino IS NULL OR usuario_destino = ?)";
                $params[] = $usuarioCedula;
            } else {
                $stmtTipos = $db->prepare(
                    "SELECT rn.tipo_notificacion_id
                     FROM rol_notificacion rn
                     JOIN roles r ON rn.rol_id = r.rol_id
                     WHERE UPPER(r.rol_nombre) = ?"
                );
                $stmtTipos->execute([$rol]);
                $tiposPermitidos = $stmtTipos->fetchAll(PDO::FETCH_COLUMN);
                if (!empty($tiposPermitidos)) {
                    $placeholders = implode(',', array_fill(0, count($tiposPermitidos), '?'));
                    $sqlCategorias .= " AND (
                                            usuario_destino = ?
                                            OR (usuario_destino IS NULL AND tipo_notificacion IN ($placeholders))
                                          )";
                    $params[] = $usuarioCedula;
                    $params = array_merge($params, $tiposPermitidos);
                } else {
                    $sqlCategorias .= " AND usuario_destino = ?";
                    $params[] = $usuarioCedula;
                }
            }
        } elseif ($usuarioCedula) {
            $sqlCategorias .= " AND usuario_destino = ?";
            $params[] = $usuarioCedula;
        } else {
            $sqlCategorias .= " AND 1 = 0";
        }

        if (!empty($params)) {
            $stmt = $db->prepare($sqlCategorias);
            $stmt->execute($params);
            $categorias = $stmt->fetch(PDO::FETCH_ASSOC);
        } else {
            $categorias = $db->query($sqlCategorias)->fetch(PDO::FETCH_ASSOC);
        }

        $currentView = 'notificaciones';

        include __DIR__ . '/../View/Notificacion.php';
    }

    /**
     * Devuelve el detalle del registro referenciado por una notificacion para
     * abrirlo en un modal sin salir del centro de notificaciones.
     */
    public function detalleReferencia()
    {
        header('Content-Type: application/json; charset=UTF-8');

        try {
            $tabla = strtolower(trim((string) ($_GET['tabla'] ?? '')));
            $id = (int) ($_GET['id'] ?? 0);

            if ($id <= 0) {
                throw new \InvalidArgumentException('Referencia inválida.');
            }

            $db = (new Database())->getConnection();

            $detalle = match ($tabla) {
                'inventario_fisico', 'inventario', 'garantia', 'garantias' => $this->detalleActivoFisico($db, $id),
                'extintor', 'extintores' => $this->detalleExtintor($db, $id),
                'novedad', 'novedades' => $this->detalleNovedad($db, $id),
                'inventario_digital' => $this->detalleLicencia($db, $id),
                'prestamo', 'prestamos' => $this->detallePrestamo($db, $id),
                'alquiler', 'alquileres' => $this->detalleAlquiler($db, $id),
                'pqrs' => $this->detallePqrs($db, $id),
                default => throw new \InvalidArgumentException('Tipo de detalle no disponible.'),
            };

            if (!$detalle) {
                http_response_code(404);
                echo json_encode([
                    'success' => false,
                    'message' => 'El registro relacionado ya no está disponible.',
                ], JSON_UNESCAPED_UNICODE);
                exit;
            }

            echo json_encode([
                'success' => true,
                'detalle' => $detalle,
            ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        } catch (\InvalidArgumentException $e) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => $e->getMessage(),
            ], JSON_UNESCAPED_UNICODE);
        } catch (\Throwable $e) {
            error_log('[NOTIFICACIONES] Error al cargar detalle: ' . $e->getMessage());
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'No fue posible cargar los detalles.',
            ], JSON_UNESCAPED_UNICODE);
        }
        exit;
    }

    private function campoDetalle(string $etiqueta, $valor): ?array
    {
        if ($valor === null) {
            return null;
        }
        $texto = trim((string) $valor);
        if ($texto === '') {
            return null;
        }
        return ['etiqueta' => $etiqueta, 'valor' => $texto];
    }

    private function seccionDetalle(string $titulo, array $campos = [], ?array $tabla = null, bool $destacada = false): ?array
    {
        $campos = array_values(array_filter($campos, static fn ($campo) => $campo !== null));
        $tieneTabla = $tabla !== null && !empty($tabla['filas']);
        if ($campos === [] && !$tieneTabla) {
            return null;
        }

        $seccion = [
            'titulo' => $titulo,
            'campos' => $campos,
        ];
        if ($tieneTabla) {
            $seccion['tabla'] = $tabla;
        }
        if ($destacada) {
            $seccion['destacada'] = true;
        }
        return $seccion;
    }

    private function estadoNovedadDetalle(int $requiereRevision, int $revisada): string
    {
        if ($requiereRevision !== 1) {
            return 'No requiere revisión';
        }
        return $revisada === 1 ? 'Revisada' : 'Pendiente de revisión';
    }

    private function detalleActivoFisico(PDO $db, int $id, ?int $novedadDestacadaId = null): ?array
    {
        $stmt = $db->prepare(
            "SELECT f.*,
                    c.nombre_categoria,
                    s.nombre_subcategoria,
                    m.mar_nombre,
                    se.nombre AS sede_nombre,
                    mu.nombre AS municipio_nombre,
                    pi.nombre AS piso_nombre,
                    ar.nombre AS area_nombre,
                    z.nombre AS zona_nombre,
                    ei.nombre AS estado_nombre
             FROM inventario_fisico f
             JOIN inventario i ON i.id_inventario = f.id_inventario
             LEFT JOIN categorias_equipos c ON f.id_categoria = c.id_categoria
             LEFT JOIN subcategorias_equipos s ON f.id_subcategoria = s.id_subcategoria
             LEFT JOIN marca m ON f.marca = m.mar_id
             LEFT JOIN sedes se ON f.id_sede = se.id
             LEFT JOIN cat_municipios mu ON f.id_municipio = mu.id_municipio
             LEFT JOIN cat_pisos pi ON f.id_piso = pi.id_piso
             LEFT JOIN cat_areas ar ON f.id_area = ar.id_area
             LEFT JOIN sedes_zonas z ON f.id_zona = z.id_zona
             LEFT JOIN estado_inventario ei ON f.estado = ei.id
             WHERE f.id = ? AND i.activo = 1 AND i.tipo_inventario = 1
             LIMIT 1"
        );
        $stmt->execute([$id]);
        $fisico = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$fisico) {
            return null;
        }

        $garantia = 'Sin garantía';
        if ((int) ($fisico['tiene_garantia'] ?? 0) === 1) {
            $partesGarantia = [];
            if (!empty($fisico['garantia_meses'])) {
                $partesGarantia[] = (int) $fisico['garantia_meses'] . ' meses';
            }
            if (!empty($fisico['garantia_fin'])) {
                $partesGarantia[] = 'vence ' . $fisico['garantia_fin'];
            }
            $garantia = $partesGarantia ? implode(' · ', $partesGarantia) : 'Con garantía';
        }

        $valorUnitario = '';
        if ($fisico['valor_unitario'] !== null && $fisico['valor_unitario'] !== '') {
            $valorUnitario = '$' . number_format((float) $fisico['valor_unitario'], 0, ',', '.');
        }

        $secciones = [];
        $secciones[] = $this->seccionDetalle('Datos generales', [
            $this->campoDetalle('Código / Activo fijo', $fisico['codigo']),
            $this->campoDetalle('Serial', $fisico['serial']),
            $this->campoDetalle('Categoría', $fisico['nombre_categoria'] ?? ''),
            $this->campoDetalle('Subcategoría', $fisico['nombre_subcategoria'] ?? ''),
            $this->campoDetalle('Marca', $fisico['mar_nombre'] ?? ''),
            $this->campoDetalle('Modelo', $fisico['modelo'] ?? ''),
            $this->campoDetalle('Fecha de incorporación', $fisico['fecha_incorporacion'] ?? ''),
            $this->campoDetalle('Valor unitario', $valorUnitario),
            $this->campoDetalle(
                'Vida útil',
                !empty($fisico['vida_util_anos']) ? (int) $fisico['vida_util_anos'] . ' años' : ''
            ),
            $this->campoDetalle('Garantía', $garantia),
            $this->campoDetalle('Estado actual', $fisico['estado_nombre'] ?? ''),
        ]);

        $secciones[] = $this->seccionDetalle('Ubicación y área', [
            $this->campoDetalle('Sede / Centro', $fisico['sede_nombre'] ?? ''),
            $this->campoDetalle('Municipio o ciudad', $fisico['municipio_nombre'] ?? ''),
            $this->campoDetalle('Zona / Ubicación', $fisico['zona_nombre'] ?? ''),
            $this->campoDetalle('Piso', $fisico['piso_nombre'] ?? ''),
            $this->campoDetalle('Área', $fisico['area_nombre'] ?? ''),
        ]);

        $secciones[] = $this->seccionDetalle('Estado y observaciones', [
            $this->campoDetalle('Motivo del cambio', $fisico['motivo_cambio'] ?? ''),
            $this->campoDetalle('Observaciones', $fisico['observaciones'] ?? ''),
        ]);

        $stmtAtributos = $db->prepare(
            "SELECT a.nombre, a.unidad, ia.valor_texto, ia.valor_numero, o.valor AS opcion_valor
             FROM inventario_atributos ia
             JOIN atributos a ON a.id_atributo = ia.id_atributo
             LEFT JOIN atributo_opciones o ON o.id_opcion = ia.id_opcion
             WHERE ia.id_activo = ?
             ORDER BY a.orden, a.id_atributo, o.orden"
        );
        $stmtAtributos->execute([$id]);
        $valoresAtributos = [];
        foreach ($stmtAtributos->fetchAll(PDO::FETCH_ASSOC) as $atributo) {
            $nombre = trim((string) ($atributo['nombre'] ?? ''));
            if ($nombre === '') {
                continue;
            }
            if ($atributo['opcion_valor'] !== null) {
                $valor = trim((string) $atributo['opcion_valor']);
            } elseif ($atributo['valor_numero'] !== null) {
                $valor = rtrim(rtrim(number_format((float) $atributo['valor_numero'], 2, '.', ''), '0'), '.');
                if (!empty($atributo['unidad'])) {
                    $valor .= ' ' . $atributo['unidad'];
                }
            } else {
                $valor = trim((string) ($atributo['valor_texto'] ?? ''));
            }
            if ($valor !== '' && !in_array($valor, $valoresAtributos[$nombre] ?? [], true)) {
                $valoresAtributos[$nombre][] = $valor;
            }
        }
        $camposAtributos = [];
        foreach ($valoresAtributos as $nombre => $valores) {
            $camposAtributos[] = $this->campoDetalle($nombre, implode(', ', $valores));
        }
        $secciones[] = $this->seccionDetalle('Especificaciones técnicas', $camposAtributos);

        $stmtDiscos = $db->prepare(
            "SELECT capacidad, unidad, tipo, serial
             FROM activo_discos WHERE id_activo = ? ORDER BY id_disco"
        );
        $stmtDiscos->execute([$id]);
        $filasDiscos = [];
        foreach ($stmtDiscos->fetchAll(PDO::FETCH_ASSOC) as $disco) {
            $filasDiscos[] = [
                $disco['capacidad'] ?: '—',
                $disco['unidad'] ?: '—',
                $disco['tipo'] ?: '—',
                $disco['serial'] ?: '—',
            ];
        }
        $secciones[] = $this->seccionDetalle('Discos', [], [
            'columnas' => ['Capacidad', 'Unidad', 'Tipo', 'Serial'],
            'filas' => $filasDiscos,
        ]);

        $stmtMemorias = $db->prepare(
            "SELECT capacidad, tipo, slot, serial
             FROM activo_memorias WHERE id_activo = ? ORDER BY id_memoria"
        );
        $stmtMemorias->execute([$id]);
        $filasMemorias = [];
        foreach ($stmtMemorias->fetchAll(PDO::FETCH_ASSOC) as $memoria) {
            $filasMemorias[] = [
                $memoria['capacidad'] ?: '—',
                $memoria['tipo'] ?: '—',
                $memoria['slot'] ?: '—',
                $memoria['serial'] ?: '—',
            ];
        }
        $secciones[] = $this->seccionDetalle('Memorias', [], [
            'columnas' => ['Capacidad', 'Tipo', 'Slot', 'Serial'],
            'filas' => $filasMemorias,
        ]);

        $stmtPerifericos = $db->prepare(
            "SELECT COALESCE(ap.tipo, f.nombre_activo, 'Periférico') AS tipo,
                    COALESCE(ap.serial, f.serial) AS serial,
                    COALESCE(ap.modelo, f.modelo) AS modelo,
                    COALESCE(ap.marca, m.mar_nombre) AS marca
             FROM activo_perifericos ap
             LEFT JOIN inventario_fisico f ON ap.id_periferico = f.id
             LEFT JOIN marca m ON f.marca = m.mar_id
             WHERE ap.id_activo = ? AND ap.desvinculado_en IS NULL
             ORDER BY ap.id"
        );
        $stmtPerifericos->execute([$id]);
        $filasPerifericos = [];
        foreach ($stmtPerifericos->fetchAll(PDO::FETCH_ASSOC) as $periferico) {
            $filasPerifericos[] = [
                $periferico['tipo'] ?: '—',
                $periferico['serial'] ?: '—',
                $periferico['modelo'] ?: '—',
                $periferico['marca'] ?: '—',
            ];
        }
        $secciones[] = $this->seccionDetalle('Periféricos asociados', [], [
            'columnas' => ['Tipo', 'Serial', 'Modelo', 'Marca'],
            'filas' => $filasPerifericos,
        ]);

        $stmtNovedades = $db->prepare(
            "SELECT n.id_novedad, n.descripcion, n.requiere_revision, n.revisada,
                    n.fecha_registro, n.fecha_revision,
                    TRIM(CONCAT(COALESCE(u.primer_nombre, ''), ' ', COALESCE(u.primer_apellido, ''))) AS registrado_por,
                    CASE
                        WHEN ur.usuario_cedula IS NOT NULL
                        THEN TRIM(CONCAT(COALESCE(ur.primer_nombre, ''), ' ', COALESCE(ur.primer_apellido, '')))
                        ELSE NULL
                    END AS revisada_por
             FROM novedades_inventario n
             LEFT JOIN usuarios u ON u.usuario_cedula = n.registrado_por
             LEFT JOIN usuarios ur ON ur.usuario_cedula = n.revisada_por
             WHERE n.id_activo = ?
             ORDER BY n.fecha_registro DESC, n.id_novedad DESC"
        );
        $stmtNovedades->execute([$id]);
        $novedades = $stmtNovedades->fetchAll(PDO::FETCH_ASSOC);
        $novedadDestacada = null;
        $filasNovedades = [];
        foreach ($novedades as $novedad) {
            $estadoNovedad = $this->estadoNovedadDetalle(
                (int) $novedad['requiere_revision'],
                (int) $novedad['revisada']
            );
            if ($novedadDestacadaId !== null && (int) $novedad['id_novedad'] === $novedadDestacadaId) {
                $novedadDestacada = $novedad;
                $novedadDestacada['estado_texto'] = $estadoNovedad;
            }
            $filasNovedades[] = [
                $estadoNovedad,
                $novedad['descripcion'] ?: '—',
                $novedad['registrado_por'] ?: '—',
                $novedad['fecha_registro'] ?: '—',
                $novedad['revisada_por'] ?: '—',
            ];
        }
        $secciones[] = $this->seccionDetalle('Novedades', [], [
            'columnas' => ['Estado', 'Descripción', 'Registrada por', 'Fecha', 'Revisada por'],
            'filas' => $filasNovedades,
        ]);

        $secciones = array_values(array_filter($secciones, static fn ($seccion) => $seccion !== null));

        if ($novedadDestacada !== null) {
            $seccionNovedad = $this->seccionDetalle('Novedad de la alerta', [
                $this->campoDetalle('Descripción', $novedadDestacada['descripcion'] ?? ''),
                $this->campoDetalle('Estado', $novedadDestacada['estado_texto']),
                $this->campoDetalle(
                    'Requiere revisión',
                    (int) $novedadDestacada['requiere_revision'] === 1 ? 'Sí' : 'No'
                ),
                $this->campoDetalle('Fecha de registro', $novedadDestacada['fecha_registro'] ?? ''),
                $this->campoDetalle('Registrada por', $novedadDestacada['registrado_por'] ?? ''),
                $this->campoDetalle('Revisada por', $novedadDestacada['revisada_por'] ?? ''),
                $this->campoDetalle('Fecha de revisión', $novedadDestacada['fecha_revision'] ?? ''),
            ], null, true);
            if ($seccionNovedad) {
                array_unshift($secciones, $seccionNovedad);
            }
        }

        $subtitulo = trim((string) ($fisico['codigo'] ?: 'Sin código'));
        if (!empty($fisico['serial'])) {
            $subtitulo .= ' · SN: ' . $fisico['serial'];
        }

        return [
            'tipo' => 'inventario_fisico',
            'etiqueta' => $novedadDestacadaId !== null ? 'Novedad de activo físico' : 'Activo físico',
            'icono' => $novedadDestacadaId !== null ? 'fa-triangle-exclamation' : 'fa-box',
            'titulo' => (string) ($fisico['nombre_activo'] ?? 'Activo físico'),
            'subtitulo' => $subtitulo,
            'secciones' => $secciones,
            'foto' => !empty($fisico['foto']) ? (string) $fisico['foto'] : null,
        ];
    }

    private function detalleExtintor(PDO $db, int $id): ?array
    {
        $detalle = $this->detalleActivoFisico($db, $id);
        if ($detalle) {
            $detalle['etiqueta'] = 'Extintor SST';
            $detalle['icono'] = 'fa-fire-extinguisher';
        }
        return $detalle;
    }

    private function detalleNovedad(PDO $db, int $id): ?array
    {
        $stmt = $db->prepare('SELECT id_novedad, id_activo FROM novedades_inventario WHERE id_novedad = ? LIMIT 1');
        $stmt->execute([$id]);
        $novedad = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$novedad) {
            return null;
        }

        return $this->detalleActivoFisico($db, (int) $novedad['id_activo'], (int) $novedad['id_novedad']);
    }

    private function detalleLicencia(PDO $db, int $id): ?array
    {
        $stmt = $db->prepare(
            "SELECT d.*, i.nombre AS nombre_inventario, i.fecha_creacion AS fecha_creacion_inventario,
                    ts.tipo_servicio_nombre
             FROM inventario_digital d
             JOIN inventario i ON i.id_inventario = d.id_inventario
             LEFT JOIN tipo_servicio ts ON ts.tipo_servicio_id = d.tipo_servicio
             WHERE d.id = ? AND i.activo = 1 AND i.tipo_inventario = 2
             LIMIT 1"
        );
        $stmt->execute([$id]);
        $licencia = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$licencia) {
            return null;
        }

        $limite = ((int) ($licencia['limite_equipos'] ?? 0) === 0)
            ? 'Sin límite'
            : (int) $licencia['limite_equipos'] . ' equipos';

        $estado = ((int) ($licencia['estado'] ?? 0) === 1) ? 'Activa' : 'Vencida';
        $detalleVigencia = '';
        if (!empty($licencia['fecha_vencimiento'])) {
            try {
                $hoy = new \DateTimeImmutable('today');
                $fin = new \DateTimeImmutable((string) $licencia['fecha_vencimiento']);
                $dias = (int) $hoy->diff($fin)->days;
                if ($fin < $hoy) {
                    $estado = 'Vencida';
                    $detalleVigencia = 'Venció hace ' . $dias . ' día' . ($dias === 1 ? '' : 's') . '.';
                } elseif ($dias <= 30) {
                    $estado = 'Por Vencer';
                    $detalleVigencia = $dias === 0
                        ? 'Vence hoy.'
                        : 'Faltan ' . $dias . ' día' . ($dias === 1 ? '' : 's') . ' para su vencimiento.';
                } else {
                    $estado = 'Activa';
                    $detalleVigencia = 'Faltan ' . $dias . ' días para su vencimiento.';
                }
            } catch (\Throwable $e) {
                $detalleVigencia = '';
            }
        }

        $secciones = array_values(array_filter([
            $this->seccionDetalle('Datos de la licencia', [
                $this->campoDetalle('Software / Servicio', $licencia['nombre_act_digital'] ?? ''),
                $this->campoDetalle('Inventario', $licencia['nombre_inventario'] ?? ''),
                $this->campoDetalle('Tipo de servicio', $licencia['tipo_servicio_nombre'] ?? ''),
                $this->campoDetalle('Límite de equipos', $limite),
                $this->campoDetalle(
                    'Fecha de vencimiento',
                    !empty($licencia['fecha_vencimiento']) ? $licencia['fecha_vencimiento'] : 'No aplica'
                ),
                $this->campoDetalle('Estado', $estado),
                $this->campoDetalle('Vigencia', $detalleVigencia),
                $this->campoDetalle('Fecha de registro', $licencia['fecha_creacion_inventario'] ?? ''),
            ]),
        ]));

        return [
            'tipo' => 'inventario_digital',
            'etiqueta' => 'Licencia digital',
            'icono' => 'fa-key',
            'titulo' => (string) ($licencia['nombre_act_digital'] ?? 'Licencia digital'),
            'subtitulo' => trim(
                (string) ($licencia['nombre_inventario'] ?? '')
                    . (!empty($licencia['tipo_servicio_nombre']) ? ' · ' . trim((string) $licencia['tipo_servicio_nombre']) : '')
            ),
            'secciones' => $secciones,
            'foto' => null,
        ];
    }

    private function detallePrestamo(PDO $db, int $id): ?array
    {
        $stmt = $db->prepare(
            "SELECT p.*, f.nombre_activo, f.codigo, f.serial, i.nombre AS inventario_nombre,
                    TRIM(CONCAT(COALESCE(u.primer_nombre, ''), ' ', COALESCE(u.primer_apellido, ''))) AS usuario_nombre,
                    u.correo AS usuario_correo
             FROM prestamo p
             JOIN inventario_fisico f ON f.id = p.id_activo_fisico
             LEFT JOIN inventario i ON i.id_inventario = f.id_inventario
             LEFT JOIN usuarios u ON u.usuario_cedula = p.usuario_responsable
             WHERE p.id_prestamo = ?
             LIMIT 1"
        );
        $stmt->execute([$id]);
        $prestamo = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$prestamo) {
            return null;
        }

        $estado = ucfirst((string) ($prestamo['estado'] ?? ''));
        if (strtolower((string) ($prestamo['estado'] ?? '')) === 'activo' && !empty($prestamo['fecha_fin'])) {
            try {
                if (new \DateTimeImmutable((string) $prestamo['fecha_fin']) < new \DateTimeImmutable('today')) {
                    $estado = 'Vencido';
                }
            } catch (\Throwable $e) {
                // Conserva el estado original.
            }
        }

        $secciones = array_values(array_filter([
            $this->seccionDetalle('Datos del préstamo', [
                $this->campoDetalle('Activo', $prestamo['nombre_activo'] ?? ''),
                $this->campoDetalle('Código', $prestamo['codigo'] ?? ''),
                $this->campoDetalle('Serial', $prestamo['serial'] ?? ''),
                $this->campoDetalle('Inventario', $prestamo['inventario_nombre'] ?? ''),
                $this->campoDetalle('Responsable', $prestamo['usuario_nombre'] ?: ($prestamo['responsable'] ?? '')),
                $this->campoDetalle('Cédula', $prestamo['usuario_responsable'] ?? ''),
                $this->campoDetalle('Correo', $prestamo['usuario_correo'] ?? ''),
                $this->campoDetalle('Fecha de salida', $prestamo['fecha_inicio'] ?? ''),
                $this->campoDetalle('Fecha de retorno', $prestamo['fecha_fin'] ?? ''),
                $this->campoDetalle('Estado', $estado),
                $this->campoDetalle('Cantidad', $prestamo['cantidad'] ?? ''),
                $this->campoDetalle('Motivo', $prestamo['motivo'] ?? ''),
            ]),
        ]));

        $subtitulo = trim((string) ($prestamo['codigo'] ?: 'Sin código'));
        if (!empty($prestamo['serial'])) {
            $subtitulo .= ' · SN: ' . $prestamo['serial'];
        }

        return [
            'tipo' => 'prestamo',
            'etiqueta' => 'Préstamo',
            'icono' => 'fa-arrow-right-arrow-left',
            'titulo' => (string) ($prestamo['nombre_activo'] ?? 'Préstamo'),
            'subtitulo' => $subtitulo,
            'secciones' => $secciones,
            'foto' => null,
        ];
    }

    private function detalleAlquiler(PDO $db, int $id): ?array
    {
        $stmt = $db->prepare(
            "SELECT a.*, f.nombre_activo, f.codigo, f.serial, i.nombre AS inventario_nombre
             FROM alquiler a
             JOIN inventario_fisico f ON f.id = a.activo
             LEFT JOIN inventario i ON i.id_inventario = f.id_inventario
             WHERE a.id_alquiler = ?
             LIMIT 1"
        );
        $stmt->execute([$id]);
        $alquiler = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$alquiler) {
            return null;
        }

        $duracion = '';
        if (!empty($alquiler['fecha_inicio']) && !empty($alquiler['fecha_fin'])) {
            try {
                $inicio = new \DateTimeImmutable((string) $alquiler['fecha_inicio']);
                $fin = new \DateTimeImmutable((string) $alquiler['fecha_fin']);
                $dias = (int) $inicio->diff($fin)->days;
                $duracion = $dias . ' día' . ($dias === 1 ? '' : 's');
            } catch (\Throwable $e) {
                $duracion = '';
            }
        }

        $secciones = array_values(array_filter([
            $this->seccionDetalle('Datos del alquiler', [
                $this->campoDetalle('Cliente', $alquiler['cliente'] ?? ''),
                $this->campoDetalle('Proyecto', $alquiler['proyecto'] ?? ''),
                $this->campoDetalle('Activo', $alquiler['nombre_activo'] ?? ''),
                $this->campoDetalle('Código', $alquiler['codigo'] ?? ''),
                $this->campoDetalle('Serial', $alquiler['serial'] ?? ''),
                $this->campoDetalle('Inventario', $alquiler['inventario_nombre'] ?? ''),
                $this->campoDetalle('Cantidad', $alquiler['cantidad'] ?? ''),
                $this->campoDetalle('Fecha de inicio', $alquiler['fecha_inicio'] ?? ''),
                $this->campoDetalle('Fecha de finalización', $alquiler['fecha_fin'] ?? ''),
                $this->campoDetalle('Duración', $duracion),
                $this->campoDetalle('Total', '$' . number_format((float) ($alquiler['total'] ?? 0), 0, ',', '.')),
                $this->campoDetalle('Estado', ucfirst(str_replace('_', ' ', (string) ($alquiler['estado'] ?? '')))),
            ]),
        ]));

        return [
            'tipo' => 'alquiler',
            'etiqueta' => 'Alquiler',
            'icono' => 'fa-shopping-bag',
            'titulo' => (string) ($alquiler['cliente'] ?? 'Alquiler'),
            'subtitulo' => trim(
                (string) ($alquiler['proyecto'] ?? '')
                    . (!empty($alquiler['nombre_activo']) ? ' · ' . $alquiler['nombre_activo'] : '')
            ),
            'secciones' => $secciones,
            'foto' => null,
        ];
    }

    private function detallePqrs(PDO $db, int $id): ?array
    {
        $stmt = $db->prepare(
            "SELECT p.*,
                    TRIM(CONCAT(COALESCE(u.primer_nombre, ''), ' ', COALESCE(u.primer_apellido, ''))) AS solicitante,
                    r.rol_nombre,
                    TRIM(CONCAT(COALESCE(ru.primer_nombre, ''), ' ', COALESCE(ru.primer_apellido, ''))) AS respondido_por_nombre
             FROM pqrs p
             LEFT JOIN usuarios u ON u.usuario_cedula = p.usuario_cedula
             LEFT JOIN roles r ON r.rol_id = u.rol
             LEFT JOIN usuarios ru ON ru.usuario_cedula = p.respondido_por
             WHERE p.id_pqrs = ?
             LIMIT 1"
        );
        $stmt->execute([$id]);
        $pqrs = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$pqrs) {
            return null;
        }

        $secciones = array_values(array_filter([
            $this->seccionDetalle('Detalle de la solicitud', [
                $this->campoDetalle('Código', $pqrs['codigo'] ?? ''),
                $this->campoDetalle('Tipo', $pqrs['tipo'] ?? ''),
                $this->campoDetalle('Categoría', $pqrs['categoria'] ?? ''),
                $this->campoDetalle('Prioridad', $pqrs['prioridad'] ?? ''),
                $this->campoDetalle('Estado', $pqrs['estado'] ?? ''),
                $this->campoDetalle('Solicitante', $pqrs['solicitante'] ?? ''),
                $this->campoDetalle('Rol', $pqrs['rol_nombre'] ?? ''),
                $this->campoDetalle('Fecha de creación', $pqrs['fecha_creacion'] ?? ''),
                $this->campoDetalle('Mensaje', $pqrs['mensaje'] ?? ''),
                $this->campoDetalle('Respuesta', $pqrs['respuesta'] ?? ''),
                $this->campoDetalle('Respondido por', $pqrs['respondido_por_nombre'] ?? ''),
                $this->campoDetalle('Fecha de respuesta', $pqrs['fecha_respuesta'] ?? ''),
            ]),
        ]));

        return [
            'tipo' => 'pqrs',
            'etiqueta' => 'PQRS',
            'icono' => 'fa-message',
            'titulo' => 'PQRS ' . (string) ($pqrs['codigo'] ?? ''),
            'subtitulo' => trim(
                (string) ($pqrs['tipo'] ?? '') . (!empty($pqrs['estado']) ? ' · ' . $pqrs['estado'] : '')
            ),
            'secciones' => $secciones,
            'foto' => null,
        ];
    }

    public function marcarLeida()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }

        try {
            $idNotificacion = (int) ($_POST['id_notificacion'] ?? 0);
            if ($idNotificacion <= 0) {
                throw new \Exception('Notificacion invalida.');
            }

            $db = (new Database())->getConnection();
            $notificacionModel = new Notificacion($db);
            $notificacionModel->marcarComoLeida($idNotificacion);

            header("Location: /notificaciones?marked=one");
            exit;
        } catch (\Throwable $e) {
            header("Location: /notificaciones?error=" . urlencode('No fue posible marcar la notificación como leída.'));
            exit;
        }
    }

    public function marcarRevisada()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }

        $db = null;
        try {
            $idNotificacion = (int) ($_POST['id_notificacion'] ?? 0);
            if ($idNotificacion <= 0) {
                throw new \Exception('Notificación inválida.');
            }

            $db = (new Database())->getConnection();
            $notificacionModel = new Notificacion($db);
            $notificacion = $notificacionModel->obtenerPorId($idNotificacion);
            if (!$notificacion) {
                throw new \Exception('La notificación no existe.');
            }

            $db->beginTransaction();
            if (($notificacion['referencia_tabla'] ?? '') === 'novedad'
                && (int) ($notificacion['referencia_id'] ?? 0) > 0
            ) {
                $idNovedad = (int) $notificacion['referencia_id'];
                $usuarioId = (int) ($_SESSION['user_id'] ?? 0);
                $db->prepare(
                    "UPDATE notificacion
                     SET revisada = 1, leida = 1
                     WHERE referencia_tabla = 'novedad'
                       AND referencia_id = ?
                       AND eliminada = 0"
                )->execute([$idNovedad]);
                $db->prepare(
                    "UPDATE novedades_inventario
                     SET revisada = 1,
                         revisada_por = ?,
                         fecha_revision = NOW()
                     WHERE id_novedad = ?
                       AND revisada = 0"
                )->execute([$usuarioId > 0 ? $usuarioId : null, $idNovedad]);
            } else {
                $notificacionModel->marcarComoRevisada($idNotificacion);
            }
            $db->commit();

            header("Location: /notificaciones?reviewed=one");
            exit;
        } catch (\Throwable $e) {
            if ($db instanceof PDO && $db->inTransaction()) {
                $db->rollBack();
            }
            header("Location: /notificaciones?error=" . urlencode('No fue posible marcar la notificación como revisada.'));
            exit;
        }
    }

    public function marcarTodasLeidas()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }

        try {
            $db = (new Database())->getConnection();
            $notificacionModel = new Notificacion($db);

            $usuarioCedula = $_SESSION['user_id'] ?? null;
            $notificacionModel->marcarTodasComoLeidas($usuarioCedula);

            header("Location: /notificaciones?marked=all");
            exit;
        } catch (\Throwable $e) {
            header("Location: /notificaciones?error=" . urlencode('No fue posible actualizar las notificaciones.'));
            exit;
        }
    }

    public function eliminar()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }

        try {
            $idNotificacion = (int) ($_POST['id_notificacion'] ?? 0);
            if ($idNotificacion <= 0) {
                throw new \Exception('Notificacion invalida.');
            }

            $db = (new Database())->getConnection();
            $notificacionModel = new Notificacion($db);
            $notificacion = $notificacionModel->obtenerPorId($idNotificacion);
            if (!$notificacion) {
                throw new \Exception('La notificación no existe.');
            }
            if (($notificacion['prioridad'] ?? '') === 'alta' && (int) ($notificacion['revisada'] ?? 0) === 0) {
                throw new \Exception('Las alertas críticas deben marcarse como revisadas antes de eliminarse.');
            }

            $notificacionModel->eliminar($idNotificacion);

            header("Location: /notificaciones?deleted=1");
            exit;
        } catch (\Throwable $e) {
            $mensaje = $e instanceof \Exception ? $e->getMessage() : 'No fue posible eliminar la notificación.';
            header("Location: /notificaciones?error=" . urlencode($mensaje));
            exit;
        }
    }

    public function checkVencimientos()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            header('Allow: POST');
            header('Content-Type: application/json; charset=UTF-8');
            echo json_encode(['success' => false, 'message' => 'Método no permitido']);
            exit;
        }

        $resultado = \App\Tasks\NotificacionVencida::ejecutar();

        echo json_encode([
            'success' => true,
            'prestamos_vencidos' => $resultado['prestamos_vencidos'],
            'prestamos_por_vencer' => $resultado['prestamos_por_vencer'],
            'alquileres_vencidos' => $resultado['alquileres_vencidos'],
            'alquileres_por_vencer' => $resultado['alquileres_por_vencer'],
            'licencias_vencidas' => $resultado['licencias_vencidas'] ?? 0,
            'licencias_por_vencer' => $resultado['licencias_por_vencer'] ?? 0,
            'garantias_vencidas' => $resultado['garantias_vencidas'] ?? 0,
            'garantias_por_vencer' => $resultado['garantias_por_vencer'] ?? 0,
            'extintores_vencidos' => $resultado['extintores_vencidos'] ?? 0,
            'extintores_por_vencer' => $resultado['extintores_por_vencer'] ?? 0,
            'total' => array_sum($resultado)
        ]);
        exit;
    }
}
