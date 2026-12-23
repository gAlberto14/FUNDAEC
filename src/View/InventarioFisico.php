<?php
$modulo = "Inventario de Activos";
$puedeEscribir = $puedeEscribir ?? false;
$puedeCrear = $puedeCrear ?? false;
$puedeEditar = $puedeEditar ?? false;
$puedeEliminar = $puedeEliminar ?? false;
$puedeRegistrarNovedad = $puedeRegistrarNovedad ?? false;
$puedeTrasladar = $puedeTrasladar ?? false;
$filtros = $filtros ?? ['q' => '', 'categoria' => 0, 'estado' => 0, 'sede' => 0, 'orden' => 'recientes'];
$totalActivos = $totalActivos ?? count($inventario_fisico);
$totalPaginas = $totalPaginas ?? 1;
$paginaActual = $paginaActual ?? 1;
$porPagina = $porPagina ?? max(1, count($inventario_fisico));
$categoriasFiltro = $categoriasFiltro ?? [];
$hayFiltros = $filtros['q'] !== '' || $filtros['categoria'] > 0 || $filtros['estado'] > 0 || $filtros['sede'] > 0 || $filtros['orden'] !== 'recientes';
$filtrosAvanzadosActivos = ($filtros['categoria'] > 0 ? 1 : 0) + ($filtros['estado'] > 0 ? 1 : 0) + ($filtros['sede'] > 0 ? 1 : 0) + ($filtros['orden'] !== 'recientes' ? 1 : 0);
$inicioMostrando = $totalActivos > 0 ? (($paginaActual - 1) * $porPagina) + 1 : 0;
$finMostrando = min($totalActivos, $paginaActual * $porPagina);
$urlInventario = function (int $pagina = 1) use ($filtros): string {
    $query = [];
    if ($filtros['q'] !== '') {
        $query['q'] = $filtros['q'];
    }
    if ($filtros['categoria'] > 0) {
        $query['categoria'] = $filtros['categoria'];
    }
    if ($filtros['estado'] > 0) {
        $query['estado'] = $filtros['estado'];
    }
    if ($filtros['sede'] > 0) {
        $query['sede'] = $filtros['sede'];
    }
    if ($filtros['orden'] !== 'recientes') {
        $query['orden'] = $filtros['orden'];
    }
    if ($pagina > 1) {
        $query['pagina'] = $pagina;
    }
    return '/inventario/fisico' . ($query ? '?' . http_build_query($query) : '');
};
$etiquetasEstadoFiltro = [
    1 => 'Stock', 6 => 'En uso', 3 => 'En mantenimiento',
    7 => 'Dado de baja', 4 => 'Alquiler', 5 => 'Préstamo', 2 => 'No disponible',
];

$estadoBadges = [
    1 => ['bg-green-100 text-green-800 border-green-200', 'fa-check-circle', 'Stock'],
    6 => ['bg-blue-100 text-blue-800 border-blue-200', 'fa-user-check', 'En uso'],
    3 => ['bg-amber-100 text-amber-800 border-amber-200', 'fa-tools', 'En mantenimiento'],
    7 => ['bg-red-100 text-red-800 border-red-200', 'fa-ban', 'Dado de baja'],
    4 => ['bg-purple-100 text-purple-800 border-purple-200', 'fa-calendar-check', 'Alquiler'],
    5 => ['bg-indigo-100 text-indigo-800 border-indigo-200', 'fa-hand-holding', 'Préstamo'],
    2 => ['bg-slate-100 text-slate-700 border-slate-200', 'fa-circle', 'No disponible'],
];

$iconosSubcategoria = [
    'computador' => 'fa-laptop',
    'monitor' => 'fa-desktop',
    'impresora' => 'fa-print',
    'escaner' => 'fa-camera',
    'escritorio' => 'fa-chair',
    'silla' => 'fa-chair',
    'archivador' => 'fa-archive',
    'mobiliario_aula' => 'fa-school',
    'herramienta_electrica' => 'fa-tools',
    'herramienta_manual' => 'fa-wrench',
    'equipo_campo' => 'fa-seedling',
    'kit_operativo' => 'fa-toolbox',
    'cartilla' => 'fa-book-open',
    'libro' => 'fa-book',
    'guia' => 'fa-file-alt',
    'material_didactico' => 'fa-shapes',
    'extintor' => 'fa-fire-extinguisher',
    'camilla' => 'fa-bed',
    'botiquin' => 'fa-briefcase-medical',
    'epp' => 'fa-helmet-safety',
    'senalizacion' => 'fa-signs-post',
    'equipo_emergencia' => 'fa-kit-medical',
];
?>

<div class="space-y-6 animate-in fade-in duration-500">

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div class="flex flex-col">
            <h1 class="text-3xl font-black text-denim tracking-tight"><?= $modulo ?></h1>
            <p class="text-sm font-bold text-denim/90 uppercase tracking-widest mt-1">Trazabilidad de activos físicos</p>
        </div>

        <?php if ($puedeCrear): ?>
                <button
                onclick="abrirModalNuevoActivo()"
                class="ui-btn ui-btn-primary w-full sm:w-auto"
            >
                <i class="fas fa-plus"></i>
                <span>Nuevo Activo</span>
            </button>
        <?php endif; ?>
    </div>

    <!-- Filtros y búsqueda -->
    <form id="filtros-inventario" method="GET" action="/inventario/fisico" class="ui-card bg-white p-4 sm:p-5 space-y-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-12 gap-3 items-end">
            <div class="space-y-1.5 sm:col-span-2 xl:col-span-4">
                <label for="search-activos" class="text-[9px] font-black uppercase tracking-wider text-denim/60 ml-1">Buscar</label>
                <div class="flex gap-2">
                    <div class="relative flex-1 min-w-0">
                        <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-denim/45 text-sm"></i>
                        <input
                            type="search"
                            name="q"
                            id="search-activos"
                            value="<?= htmlspecialchars($filtros['q'], ENT_QUOTES, 'UTF-8') ?>"
                            placeholder="Buscar activo..."
                            class="w-full bg-eggshell/40 border border-denim/15 rounded-xl pl-11 pr-4 py-3 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30 outline-none"
                        />
                    </div>
                    <button type="button" id="toggle-filtros-movil"
                        aria-controls="filtros-avanzados" aria-expanded="false"
                        class="sm:hidden inline-flex items-center justify-center gap-2 shrink-0 min-h-[44px] px-4 py-2 rounded-xl bg-eggshell border border-denim/15 text-denim text-[10px] font-black uppercase tracking-wider hover:bg-slate-200 transition-all">
                        <i class="fas fa-sliders"></i>
                        <span>Filtros</span>
                        <?php if ($filtrosAvanzadosActivos > 0): ?>
                            <span class="inline-flex items-center justify-center min-w-[18px] h-[18px] px-1 rounded-full bg-cerulean text-white text-[9px] font-black"><?= $filtrosAvanzadosActivos ?></span>
                        <?php endif; ?>
                    </button>
                </div>
            </div>
            <div id="filtros-avanzados" class="hidden sm:grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:col-span-2 xl:col-span-8">
                <div class="space-y-1.5">
                    <label for="filtro-categoria" class="text-[9px] font-black uppercase tracking-wider text-denim/60 ml-1">Categoría</label>
                    <select name="categoria" id="filtro-categoria" class="w-full bg-eggshell/40 border border-denim/15 rounded-xl px-3 py-3 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30 outline-none">
                        <option value="">Todas</option>
                        <?php foreach ($categoriasFiltro as $cat): ?>
                            <option value="<?= (int) $cat['id_categoria'] ?>" <?= (int) $filtros['categoria'] === (int) $cat['id_categoria'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat['nombre_categoria']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="space-y-1.5">
                    <label for="filtro-estado" class="text-[9px] font-black uppercase tracking-wider text-denim/60 ml-1">Estado</label>
                    <select name="estado" id="filtro-estado" class="w-full bg-eggshell/40 border border-denim/15 rounded-xl px-3 py-3 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30 outline-none">
                        <option value="">Todos</option>
                        <?php foreach (($estadosEdicion ?? []) as $est): ?>
                            <option value="<?= (int) $est['id'] ?>" <?= (int) $filtros['estado'] === (int) $est['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($etiquetasEstadoFiltro[(int) $est['id']] ?? $est['nombre']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="space-y-1.5">
                    <label for="filtro-sede" class="text-[9px] font-black uppercase tracking-wider text-denim/60 ml-1">Sede</label>
                    <select name="sede" id="filtro-sede" class="w-full bg-eggshell/40 border border-denim/15 rounded-xl px-3 py-3 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30 outline-none">
                        <option value="">Todas</option>
                        <?php foreach (($sedes ?? []) as $sede): ?>
                            <option value="<?= (int) $sede['id'] ?>" <?= (int) $filtros['sede'] === (int) $sede['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($sede['nombre']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="space-y-1.5">
                    <label for="filtro-orden" class="text-[9px] font-black uppercase tracking-wider text-denim/60 ml-1">Ordenar por</label>
                    <select name="orden" id="filtro-orden" class="w-full bg-eggshell/40 border border-denim/15 rounded-xl px-3 py-3 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30 outline-none">
                        <option value="recientes" <?= $filtros['orden'] === 'recientes' ? 'selected' : '' ?>>Más recientes</option>
                        <option value="nombre_asc" <?= $filtros['orden'] === 'nombre_asc' ? 'selected' : '' ?>>Nombre A–Z</option>
                        <option value="nombre_desc" <?= $filtros['orden'] === 'nombre_desc' ? 'selected' : '' ?>>Nombre Z–A</option>
                        <option value="codigo_asc" <?= $filtros['orden'] === 'codigo_asc' ? 'selected' : '' ?>>Código A–Z</option>
                    </select>
                </div>
            </div>
        </div>
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
            <p class="text-xs font-bold text-denim/65" aria-live="polite">
                <?php if ($totalActivos > 0): ?>
                    Mostrando <span class="text-denim"><?= $inicioMostrando ?>–<?= $finMostrando ?></span> de <span class="text-denim"><?= $totalActivos ?></span> activos
                <?php else: ?>
                    Sin resultados para los filtros aplicados
                <?php endif; ?>
            </p>
            <div class="flex flex-wrap items-center gap-2">
                <?php if ($hayFiltros): ?>
                    <a href="/inventario/fisico" class="ui-btn ui-btn-secondary">
                        <i class="fas fa-xmark"></i> Limpiar filtros
                    </a>
                <?php endif; ?>
                <button type="submit" class="ui-btn ui-btn-primary">
                    <i class="fas fa-filter"></i> Aplicar filtros
                </button>
            </div>
        </div>
    </form>

    <!-- Vista de tabla (escritorio amplio) -->
    <div class="ui-card hidden min-[1400px]:block bg-white overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full table-fixed text-left border-collapse" id="tabla-activos">
                <colgroup>
                    <col style="width: 23%">
                    <col style="width: 13%">
                    <col style="width: 9%">
                    <col style="width: 13%">
                    <col style="width: 13%">
                    <col style="width: 10%">
                    <col style="width: 19%">
                </colgroup>
                <thead class="bg-eggshell/60 border-b border-denim/10">
                    <tr>
                        <th scope="col" class="px-3 py-4 text-[10px] uppercase font-black text-denim tracking-widest">Activo / Código</th>
                        <th scope="col" class="px-3 py-4 text-[10px] uppercase font-black text-denim tracking-widest">Categoría / Tipo</th>
                        <th scope="col" class="px-3 py-4 text-[10px] uppercase font-black text-denim tracking-widest">Marca / Modelo</th>
                        <th scope="col" class="px-3 py-4 text-[10px] uppercase font-black text-denim tracking-widest">Ubicación</th>
                        <th scope="col" class="px-3 py-4 text-[10px] uppercase font-black text-denim tracking-widest">Estado</th>
                        <th scope="col" class="px-3 py-4 text-[10px] uppercase font-black text-denim tracking-widest">Valor</th>
                        <th scope="col" class="px-3 py-4 text-center text-[10px] uppercase font-black text-denim tracking-widest">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-denim/10">
                    <?php if (empty($inventario_fisico)): ?>
                        <tr>
                            <td colspan="7" class="px-6 py-16 text-center">
                                <div class="flex flex-col items-center space-y-3">
                                    <div class="w-16 h-16 rounded-full bg-eggshell flex items-center justify-center text-denim/30">
                                        <i class="fas <?= $hayFiltros ? 'fa-filter-circle-xmark' : 'fa-box-open' ?> text-2xl"></i>
                                    </div>
                                    <p class="text-sm font-black text-denim"><?= $hayFiltros ? 'No hay activos con esos filtros' : 'Aún no hay activos registrados' ?></p>
                                    <p class="text-[10px] font-bold text-denim/50 uppercase tracking-widest"><?= $hayFiltros ? 'Prueba con otros criterios o limpia los filtros' : 'Registra el primer activo físico del inventario' ?></p>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>

                    <?php foreach ($inventario_fisico as $fisico): ?>
                        <?php
                        $estadoId = (int)$fisico['estado'];
                        $badge = $estadoBadges[$estadoId] ?? $estadoBadges[2];
                        $slug = $fisico['subcategoria_slug'] ?? '';
                        $icono = $iconosSubcategoria[$slug] ?? 'fa-box';
                        $ubicacionPartes = array_filter([
                            $fisico['zona_nombre'] ?? null,
                            $fisico['piso_nombre'] ?? null,
                            $fisico['area_nombre'] ?? null,
                        ]);
                        $ubicacionResumen = implode(' · ', array_filter([
                            $fisico['sede_nombre'] ?? null,
                            implode(' · ', $ubicacionPartes) ?: null,
                            $fisico['municipio_nombre'] ?? null,
                        ]));
                        ?>
                        <tr class="hover:bg-eggshell/30 transition-all group text-denim" data-activo-item>
                            <td class="px-3 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 shrink-0 rounded-xl bg-denim/10 flex items-center justify-center text-denim border border-denim/20">
                                        <i class="fas <?= $icono ?>"></i>
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <p class="text-sm font-black text-denim leading-tight truncate" title="<?= htmlspecialchars($fisico['nombre_activo']) ?>">
                                            <?= htmlspecialchars($fisico['nombre_activo']) ?>
                                        </p>
                                        <div class="mt-1">
                                            <code class="inline-block text-[10px] font-bold text-denim/80 bg-eggshell border border-denim/10 rounded-md px-1.5 py-0.5 whitespace-nowrap"><?= htmlspecialchars($fisico['codigo'] ?: 'Sin código') ?></code>
                                        </div>
                                        <?php if (!empty($fisico['serial'])): ?>
                                            <div class="mt-0.5 flex items-center gap-1 min-w-0">
                                                <span class="truncate text-[9px] font-mono font-bold text-denim/60" title="Serial: <?= htmlspecialchars($fisico['serial']) ?>"><?= htmlspecialchars($fisico['serial']) ?></span>
                                                <button type="button" class="js-copiar shrink-0 inline-flex items-center justify-center w-6 h-6 rounded-md text-denim/50 hover:text-denim hover:bg-eggshell transition-colors" data-copy="<?= htmlspecialchars($fisico['serial']) ?>" title="Copiar serial" aria-label="Copiar serial">
                                                    <i class="far fa-copy text-[10px]"></i>
                                                </button>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </td>
                            <td class="px-3 py-4">
                                <p class="text-xs font-black text-denim truncate" title="<?= htmlspecialchars($fisico['nombre_categoria'] ?? 'Sin categoría') ?>"><?= htmlspecialchars($fisico['nombre_categoria'] ?? 'Sin categoría') ?></p>
                                <p class="text-[10px] font-bold text-denim/60 uppercase tracking-wider truncate" title="<?= htmlspecialchars($fisico['nombre_subcategoria'] ?? 'Sin subcategoría') ?>"><?= htmlspecialchars($fisico['nombre_subcategoria'] ?? 'Sin subcategoría') ?></p>
                            </td>
                            <td class="px-3 py-4">
                                <p class="text-xs font-black text-denim truncate" title="<?= htmlspecialchars($fisico['mar_nombre'] ?? '—') ?>"><?= htmlspecialchars($fisico['mar_nombre'] ?? '—') ?></p>
                                <p class="text-[10px] font-bold text-denim/60 uppercase tracking-wider truncate" title="<?= htmlspecialchars($fisico['modelo'] ?? '—') ?>"><?= htmlspecialchars($fisico['modelo'] ?? '—') ?></p>
                            </td>
                            <td class="px-3 py-4 text-xs font-bold">
                                <div class="flex items-start gap-2 min-w-0" title="<?= htmlspecialchars($ubicacionResumen) ?>">
                                    <i class="fas fa-map-marker-alt text-[10px] text-denim/40 mt-1 shrink-0"></i>
                                    <div class="min-w-0">
                                        <p class="text-denim truncate"><?= htmlspecialchars(implode(' · ', array_filter([$fisico['sede_nombre'] ?? null, $fisico['municipio_nombre'] ?? null])) ?: 'Sin sede') ?></p>
                                        <p class="text-[10px] text-denim/60 truncate"><?= htmlspecialchars(implode(' · ', $ubicacionPartes) ?: 'Sin piso/área') ?></p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-3 py-4">
                                <span class="inline-flex max-w-full items-center gap-1.5 px-2 py-1 rounded-lg text-[9px] font-black uppercase tracking-wide border <?= $badge[0] ?>">
                                    <i class="fas <?= $badge[1] ?>"></i>
                                    <span class="truncate"><?= htmlspecialchars($fisico['estado_nombre'] ?? $badge[2]) ?></span>
                                </span>
                            </td>
                            <td class="px-3 py-4">
                                <?php if ($fisico['valor_unitario'] !== null && $fisico['valor_unitario'] !== ''): ?>
                                    <p class="text-sm font-black text-denim whitespace-nowrap">$<?= number_format((float) $fisico['valor_unitario'], 0, ',', '.') ?></p>
                                <?php else: ?>
                                    <p class="text-[10px] font-black text-denim/40 uppercase tracking-wide whitespace-nowrap">Sin valor</p>
                                <?php endif; ?>
                                <p class="text-[9px] font-bold text-denim/50 uppercase tracking-wide">Vida útil: <?= htmlspecialchars((string)($fisico['vida_util_anos'] ?? '—')) ?> años</p>
                            </td>
                            <td class="px-3 py-4 text-center">
                                <div class="inline-flex items-center justify-center gap-1">
                                    <button type="button" onclick='verDetalleActivo(<?= json_encode($fisico, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE) ?>)'
                                        class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-denim/10 bg-eggshell text-denim/70 hover:bg-slate-200 hover:text-denim transition-all" title="Ver detalle" aria-label="Ver detalle del activo">
                                        <i class="fas fa-eye text-xs"></i>
                                    </button>
                                    <?php if ($puedeEditar): ?>
                                        <button type="button" onclick="editarActivo(<?= (int) $fisico['id'] ?>)"
                                            class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-denim/10 bg-eggshell text-cerulean hover:bg-cerulean hover:text-white transition-all" title="Editar activo" aria-label="Editar activo">
                                            <i class="fas fa-edit text-xs"></i>
                                        </button>
                                    <?php endif; ?>
                                    <?php if ($puedeTrasladar): ?>
                                        <button type="button" onclick="trasladarActivo(<?= (int) $fisico['id'] ?>)"
                                            class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-denim/10 bg-eggshell text-amber-600 hover:bg-amber-50 transition-all" title="Trasladar activo" aria-label="Trasladar activo">
                                            <i class="fas fa-truck-moving text-xs"></i>
                                        </button>
                                    <?php endif; ?>
                                    <?php if ($puedeRegistrarNovedad): ?>
                                        <button type="button" onclick="abrirModalNovedad(<?= (int) $fisico['id'] ?>)"
                                            class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-denim/10 bg-eggshell text-sky-700 hover:bg-sky-50 transition-all" title="Registrar novedad" aria-label="Registrar novedad">
                                            <i class="fas fa-triangle-exclamation text-xs"></i>
                                        </button>
                                    <?php endif; ?>
                                    <?php if ($puedeEliminar): ?>
                                        <form action="/inventario/fisico/eliminar" method="POST" class="inline-flex js-eliminar-activo">
                                            <?= \App\Security\Csrf::field() ?>
                                            <input type="hidden" name="id_activo" value="<?= (int) $fisico['id'] ?>">
                                            <button type="submit" class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-denim/10 bg-eggshell text-red-600 hover:bg-red-50 transition-all" title="Eliminar activo" aria-label="Eliminar activo">
                                                <i class="fas fa-trash text-xs"></i>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Vista de tarjetas (móvil, tablet y escritorio compacto) -->
    <div class="min-[1400px]:hidden space-y-4" id="lista-activos-movil">
        <?php if (empty($inventario_fisico)): ?>
            <div class="bg-white rounded-2xl border border-dashed border-denim/20 p-8 text-center">
                <div class="w-14 h-14 mx-auto rounded-full bg-eggshell flex items-center justify-center text-denim/40 mb-3">
                    <i class="fas <?= $hayFiltros ? 'fa-filter-circle-xmark' : 'fa-box-open' ?> text-xl"></i>
                </div>
                <p class="text-sm font-black text-denim"><?= $hayFiltros ? 'No hay activos con esos filtros' : 'Aún no hay activos registrados' ?></p>
                <p class="text-xs font-bold text-denim/50 mt-1"><?= $hayFiltros ? 'Prueba con otros criterios o limpia los filtros.' : 'Registra el primer activo físico del inventario.' ?></p>
                <?php if ($hayFiltros): ?>
                    <a href="/inventario/fisico" class="ui-btn ui-btn-secondary mt-4">
                        <i class="fas fa-xmark"></i> Limpiar filtros
                    </a>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <?php foreach ($inventario_fisico as $fisico): ?>
            <?php
            $estadoId = (int) $fisico['estado'];
            $badge = $estadoBadges[$estadoId] ?? $estadoBadges[2];
            $slug = $fisico['subcategoria_slug'] ?? '';
            $icono = $iconosSubcategoria[$slug] ?? 'fa-box';
            $ubicacionPartes = array_filter([
                $fisico['zona_nombre'] ?? null,
                $fisico['piso_nombre'] ?? null,
                $fisico['area_nombre'] ?? null,
            ]);
            $partesUbicacion = array_filter([
                $fisico['sede_nombre'] ?? null,
                implode(' · ', $ubicacionPartes) ?: null,
                $fisico['municipio_nombre'] ?? null,
            ]);
            ?>
            <article class="ui-card ui-card-hover activo-card bg-white p-4 space-y-4" data-activo-item>
                <div class="flex items-start justify-between gap-3">
                    <div class="flex items-start gap-3 min-w-0 flex-1">
                        <div class="w-10 h-10 shrink-0 rounded-xl bg-denim/10 flex items-center justify-center text-denim border border-denim/20">
                            <i class="fas <?= $icono ?>"></i>
                        </div>
                        <h3 class="text-sm font-black text-denim leading-tight truncate pt-1" title="<?= htmlspecialchars($fisico['nombre_activo']) ?>"><?= htmlspecialchars($fisico['nombre_activo']) ?></h3>
                    </div>
                    <span class="inline-flex shrink-0 items-center gap-1.5 px-2.5 py-1 rounded-lg text-[9px] font-black uppercase tracking-wide border <?= $badge[0] ?>">
                        <i class="fas <?= $badge[1] ?>"></i>
                        <?= htmlspecialchars($fisico['estado_nombre'] ?? $badge[2]) ?>
                    </span>
                </div>
                <div class="flex items-center gap-1.5 min-w-0">
                    <code class="shrink-0 text-[10px] font-bold text-denim/80 bg-eggshell border border-denim/10 rounded-md px-1.5 py-0.5 whitespace-nowrap"><?= htmlspecialchars($fisico['codigo'] ?: 'Sin código') ?></code>
                    <?php if (!empty($fisico['serial'])): ?>
                        <span class="truncate text-[10px] font-mono font-bold text-denim/60" title="Serial: <?= htmlspecialchars($fisico['serial']) ?>"><?= htmlspecialchars($fisico['serial']) ?></span>
                        <button type="button" class="js-copiar shrink-0 inline-flex items-center justify-center w-7 h-7 rounded-md text-denim/50 hover:text-denim hover:bg-eggshell transition-colors" data-copy="<?= htmlspecialchars($fisico['serial']) ?>" title="Copiar serial" aria-label="Copiar serial">
                            <i class="far fa-copy text-[10px]"></i>
                        </button>
                    <?php endif; ?>
                </div>

                <dl class="grid grid-cols-2 gap-x-4 gap-y-3 text-xs">
                    <div>
                        <dt class="text-[9px] font-black uppercase tracking-wider text-denim/50">Categoría</dt>
                        <dd class="font-bold text-denim mt-0.5"><?= htmlspecialchars($fisico['nombre_categoria'] ?? 'Sin categoría') ?></dd>
                        <dd class="text-[10px] font-bold text-denim/60 uppercase"><?= htmlspecialchars($fisico['nombre_subcategoria'] ?? 'Sin subcategoría') ?></dd>
                    </div>
                    <div>
                        <dt class="text-[9px] font-black uppercase tracking-wider text-denim/50">Marca / Modelo</dt>
                        <dd class="font-bold text-denim mt-0.5"><?= htmlspecialchars($fisico['mar_nombre'] ?? '—') ?></dd>
                        <dd class="text-[10px] font-bold text-denim/60 uppercase"><?= htmlspecialchars($fisico['modelo'] ?? '—') ?></dd>
                    </div>
                    <div class="col-span-2">
                        <dt class="text-[9px] font-black uppercase tracking-wider text-denim/50">Ubicación</dt>
                        <dd class="font-bold text-denim mt-0.5 flex items-start gap-2">
                            <i class="fas fa-map-marker-alt text-[10px] text-denim/40 mt-1"></i>
                            <span><?= htmlspecialchars(implode(' · ', $partesUbicacion) ?: 'Sin ubicación') ?></span>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-[9px] font-black uppercase tracking-wider text-denim/50">Valor</dt>
                        <dd class="font-black text-denim mt-0.5">
                            <?php if ($fisico['valor_unitario'] !== null && $fisico['valor_unitario'] !== ''): ?>
                                $<?= number_format((float) $fisico['valor_unitario'], 0, ',', '.') ?>
                            <?php else: ?>
                                <span class="text-denim/40 text-xs font-bold uppercase tracking-wide">Sin valor</span>
                            <?php endif; ?>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-[9px] font-black uppercase tracking-wider text-denim/50">Vida útil</dt>
                        <dd class="font-bold text-denim mt-0.5"><?= htmlspecialchars((string) ($fisico['vida_util_anos'] ?? '—')) ?> años</dd>
                    </div>
                    <?php if ((int) ($fisico['tiene_garantia'] ?? 0) === 1): ?>
                        <div class="col-span-2">
                            <dt class="text-[9px] font-black uppercase tracking-wider text-denim/50">Garantía</dt>
                            <dd class="font-bold text-denim mt-0.5">
                                <?= (int) ($fisico['garantia_meses'] ?? 0) ?> meses · vence <?= htmlspecialchars((string) ($fisico['garantia_fin'] ?? '—')) ?>
                            </dd>
                        </div>
                    <?php endif; ?>
                </dl>

                <div class="flex flex-wrap gap-2 pt-3 border-t border-denim/10">
                    <button type="button"
                        onclick='verDetalleActivo(<?= json_encode($fisico, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE) ?>)'
                        class="inline-flex items-center justify-center gap-2 min-h-[44px] px-3 py-2 rounded-xl bg-eggshell text-denim text-[10px] font-black uppercase tracking-wider hover:bg-slate-200 transition-all">
                        <i class="fas fa-eye"></i> Detalle
                    </button>
                    <?php if ($puedeEditar): ?>
                        <button type="button" onclick="editarActivo(<?= (int) $fisico['id'] ?>)"
                            class="inline-flex items-center justify-center gap-2 min-h-[44px] px-3 py-2 rounded-xl bg-eggshell text-denim text-[10px] font-black uppercase tracking-wider hover:bg-slate-200 transition-all">
                            <i class="fas fa-edit"></i> Editar
                        </button>
                    <?php endif; ?>
                    <?php if ($puedeTrasladar): ?>
                        <button type="button" onclick="trasladarActivo(<?= (int) $fisico['id'] ?>)"
                            class="inline-flex items-center justify-center gap-2 min-h-[44px] px-3 py-2 rounded-xl bg-amber-50 text-amber-700 text-[10px] font-black uppercase tracking-wider hover:bg-amber-100 transition-all">
                            <i class="fas fa-truck-moving"></i> Trasladar
                        </button>
                    <?php endif; ?>
                    <?php if ($puedeRegistrarNovedad): ?>
                        <button type="button" onclick="abrirModalNovedad(<?= (int) $fisico['id'] ?>)"
                            class="inline-flex items-center justify-center gap-2 min-h-[44px] px-3 py-2 rounded-xl bg-sky-50 text-sky-700 text-[10px] font-black uppercase tracking-wider hover:bg-sky-100 transition-all">
                            <i class="fas fa-triangle-exclamation"></i> Novedad
                        </button>
                    <?php endif; ?>
                    <?php if ($puedeEliminar): ?>
                        <form action="/inventario/fisico/eliminar" method="POST" class="inline js-eliminar-activo">
                            <?= \App\Security\Csrf::field() ?>
                            <input type="hidden" name="id_activo" value="<?= (int) $fisico['id'] ?>">
                            <button type="submit"
                                class="inline-flex items-center justify-center gap-2 min-h-[44px] px-3 py-2 rounded-xl bg-red-50 text-red-600 text-[10px] font-black uppercase tracking-wider hover:bg-red-100 transition-all">
                                <i class="fas fa-trash"></i> Eliminar
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            </article>
        <?php endforeach; ?>
    </div>

    <?php if ($totalPaginas > 1): ?>
        <nav class="ui-card flex flex-col sm:flex-row items-center justify-between gap-3 bg-white px-4 py-3" aria-label="Paginación de activos">
            <p class="text-xs font-bold text-denim/60">Página <span class="text-denim"><?= $paginaActual ?></span> de <span class="text-denim"><?= $totalPaginas ?></span></p>
            <div class="flex flex-wrap items-center justify-center gap-1.5">
                <a href="<?= htmlspecialchars($urlInventario($paginaActual - 1)) ?>" class="inline-flex items-center justify-center min-h-[36px] px-3 py-1.5 rounded-lg border border-denim/10 bg-eggshell text-denim text-[10px] font-black uppercase tracking-wider hover:bg-slate-200 transition-all <?= $paginaActual <= 1 ? 'pointer-events-none opacity-40' : '' ?>" aria-label="Página anterior">
                    <i class="fas fa-chevron-left text-[10px]"></i>
                </a>
                <?php
                $paginasMostrar = [];
                if ($totalPaginas <= 7) {
                    $paginasMostrar = range(1, $totalPaginas);
                } else {
                    $paginasMostrar[] = 1;
                    if ($paginaActual > 4) {
                        $paginasMostrar[] = '...';
                    }
                    for ($p = max(2, $paginaActual - 1); $p <= min($totalPaginas - 1, $paginaActual + 1); $p++) {
                        $paginasMostrar[] = $p;
                    }
                    if ($paginaActual < $totalPaginas - 3) {
                        $paginasMostrar[] = '...';
                    }
                    $paginasMostrar[] = $totalPaginas;
                }
                foreach ($paginasMostrar as $p):
                    if ($p === '...'):
                ?>
                    <span class="px-2 text-xs font-black text-denim/40">…</span>
                <?php else: ?>
                    <a href="<?= htmlspecialchars($urlInventario((int) $p)) ?>"
                       class="inline-flex items-center justify-center min-w-[36px] min-h-[36px] px-2 py-1.5 rounded-lg border transition-all text-[10px] font-black <?= (int) $p === $paginaActual ? 'border-denim bg-denim text-white shadow-sm' : 'border-denim/10 bg-white text-denim/70 hover:bg-eggshell' ?>"
                       <?= (int) $p === $paginaActual ? 'aria-current="page"' : '' ?>>
                        <?= (int) $p ?>
                    </a>
                <?php endif; endforeach; ?>
                <a href="<?= htmlspecialchars($urlInventario($paginaActual + 1)) ?>" class="inline-flex items-center justify-center min-h-[36px] px-3 py-1.5 rounded-lg border border-denim/10 bg-eggshell text-denim text-[10px] font-black uppercase tracking-wider hover:bg-slate-200 transition-all <?= $paginaActual >= $totalPaginas ? 'pointer-events-none opacity-40' : '' ?>" aria-label="Página siguiente">
                    <i class="fas fa-chevron-right text-[10px]"></i>
                </a>
            </div>
        </nav>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/Modals/ModalNuevoActivoFisico.php'; ?>
<?php include __DIR__ . '/Modals/ModalActivoFisico.php'; ?>
<?php include __DIR__ . '/Modals/ModalNovedadActivo.php'; ?>

<!-- Modal de detalle del activo -->
<div id="modalDetalleActivo" class="hidden fixed inset-0 z-[999] flex items-center justify-center bg-denim/30 backdrop-blur-sm p-4">
    <div class="ui-modal bg-white rounded-[2rem] shadow-2xl w-full max-w-4xl max-h-[92vh] overflow-hidden p-6 lg:p-10 relative animate-in zoom-in duration-300">
        <button type="button" onclick="cerrarDetalleActivo()" class="absolute top-6 right-6 text-denim/30 hover:text-denim transition-colors" aria-label="Cerrar ventana">
            <i class="fas fa-times text-xl"></i>
        </button>
        <div id="detalle-activo-contenido" class="overflow-y-auto max-h-[calc(92vh-4rem)] pr-2 mt-4"></div>
    </div>
</div>

<script>
function cerrarDetalleActivo() {
    document.getElementById('modalDetalleActivo').classList.add('hidden');
}

function escapeHtmlDetalle(valor) {
    return String(valor ?? '').replace(/[&<>"']/g, function (caracter) {
        return {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        }[caracter];
    });
}

function listarOpcionesActivo(valor) {
    if (!valor) return '';
    try {
        const opciones = JSON.parse(valor);
        return Array.isArray(opciones) ? opciones.join(', ') : valor;
    } catch (error) {
        return valor;
    }
}

function filaDetalle(etiqueta, valor) {
    if (valor === null || valor === undefined || valor === '') return '';
    return `
        <div class="bg-eggshell/30 border border-denim/10 rounded-xl px-4 py-3">
            <p class="text-[9px] font-black text-denim/50 uppercase tracking-widest">${escapeHtmlDetalle(etiqueta)}</p>
            <p class="text-xs font-black text-denim mt-1">${escapeHtmlDetalle(valor)}</p>
        </div>
    `;
}

function seccionDetalle(titulo, contenido) {
    if (!contenido.trim()) return '';
    return `
        <section class="space-y-3">
            <h4 class="text-[10px] font-black text-denim uppercase tracking-widest border-b border-denim/10 pb-2">${escapeHtmlDetalle(titulo)}</h4>
            ${contenido}
        </section>
    `;
}

function verDetalleActivo(fisico) {
    const contenido = document.getElementById('detalle-activo-contenido');

    const garantiaTexto = String(fisico.tiene_garantia) === '1'
        ? (fisico.garantia_meses ? fisico.garantia_meses + ' meses · vence ' + (fisico.garantia_fin || '—') : 'Con garantía')
        : 'Sin garantía';

    const datosGenerales = [
        filaDetalle('Código / Activo fijo', fisico.codigo),
        filaDetalle('Serial', fisico.serial),
        filaDetalle('Categoría', fisico.nombre_categoria),
        filaDetalle('Subcategoría', fisico.nombre_subcategoria),
        filaDetalle('Marca', fisico.mar_nombre),
        filaDetalle('Modelo', fisico.modelo),
        filaDetalle('Fecha de incorporación', fisico.fecha_incorporacion),
        filaDetalle('Valor unitario', (fisico.valor_unitario !== null && fisico.valor_unitario !== undefined && fisico.valor_unitario !== '') ? '$' + Number(fisico.valor_unitario).toLocaleString('es-CO') : 'Sin valor'),
        filaDetalle('Vida útil (años)', fisico.vida_util_anos),
        filaDetalle('Garantía', garantiaTexto),
        filaDetalle('Estado actual', fisico.estado_nombre),
    ].join('');

    const ubicacion = [
        filaDetalle('Sede / Centro', fisico.sede_nombre),
        filaDetalle('Municipio o ciudad', fisico.municipio_nombre),
        filaDetalle('Zona / Ubicación', fisico.zona_nombre),
        filaDetalle('Piso', fisico.piso_nombre),
        filaDetalle('Área', fisico.area_nombre),
    ].join('');

    const estadoObservaciones = [
        filaDetalle('Motivo del cambio', fisico.motivo_cambio),
        filaDetalle('Observaciones', fisico.observaciones),
    ].join('');

    const especificaciones = (Array.isArray(fisico.atributos) ? fisico.atributos : [])
        .map(function (atributo) {
            const valores = Array.isArray(atributo.valores) ? atributo.valores.join(', ') : '';
            return filaDetalle(atributo.nombre, valores);
        })
        .join('');

    let discos = '';
    if (Array.isArray(fisico.discos) && fisico.discos.length > 0) {
        discos = `
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-eggshell/50">
                        <tr>
                            <th scope="col" class="px-3 py-2 font-black text-denim/70 uppercase tracking-widest text-[9px]">Capacidad</th>
                            <th scope="col" class="px-3 py-2 font-black text-denim/70 uppercase tracking-widest text-[9px]">Unidad</th>
                            <th scope="col" class="px-3 py-2 font-black text-denim/70 uppercase tracking-widest text-[9px]">Tipo</th>
                            <th scope="col" class="px-3 py-2 font-black text-denim/70 uppercase tracking-widest text-[9px]">Serial</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-denim/10">
                        ${fisico.discos.map(function (disco) {
                            return `<tr>
                                <td class="px-3 py-2 font-bold text-denim">${escapeHtmlDetalle(disco.capacidad || '—')}</td>
                                <td class="px-3 py-2 font-bold text-denim">${escapeHtmlDetalle(disco.unidad || '—')}</td>
                                <td class="px-3 py-2 font-bold text-denim">${escapeHtmlDetalle(disco.tipo || '—')}</td>
                                <td class="px-3 py-2 font-bold text-denim">${escapeHtmlDetalle(disco.serial || '—')}</td>
                            </tr>`;
                        }).join('')}
                    </tbody>
                </table>
            </div>
        `;
    }

    let memorias = '';
    if (Array.isArray(fisico.memorias) && fisico.memorias.length > 0) {
        memorias = `
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-eggshell/50">
                        <tr>
                            <th scope="col" class="px-3 py-2 font-black text-denim/70 uppercase tracking-widest text-[9px]">Capacidad</th>
                            <th scope="col" class="px-3 py-2 font-black text-denim/70 uppercase tracking-widest text-[9px]">Tipo</th>
                            <th scope="col" class="px-3 py-2 font-black text-denim/70 uppercase tracking-widest text-[9px]">Slot</th>
                            <th scope="col" class="px-3 py-2 font-black text-denim/70 uppercase tracking-widest text-[9px]">Serial</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-denim/10">
                        ${fisico.memorias.map(function (memoria) {
                            return `<tr>
                                <td class="px-3 py-2 font-bold text-denim">${escapeHtmlDetalle(memoria.capacidad || '—')}</td>
                                <td class="px-3 py-2 font-bold text-denim">${escapeHtmlDetalle(memoria.tipo || '—')}</td>
                                <td class="px-3 py-2 font-bold text-denim">${escapeHtmlDetalle(memoria.slot || '—')}</td>
                                <td class="px-3 py-2 font-bold text-denim">${escapeHtmlDetalle(memoria.serial || '—')}</td>
                            </tr>`;
                        }).join('')}
                    </tbody>
                </table>
            </div>
        `;
    }

    let perifericos = '';
    if (Array.isArray(fisico.perifericos) && fisico.perifericos.length > 0) {
        perifericos = `
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-eggshell/50">
                        <tr>
                            <th scope="col" class="px-3 py-2 font-black text-denim/70 uppercase tracking-widest text-[9px]">Tipo</th>
                            <th scope="col" class="px-3 py-2 font-black text-denim/70 uppercase tracking-widest text-[9px]">Serial</th>
                            <th scope="col" class="px-3 py-2 font-black text-denim/70 uppercase tracking-widest text-[9px]">Modelo</th>
                            <th scope="col" class="px-3 py-2 font-black text-denim/70 uppercase tracking-widest text-[9px]">Marca</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-denim/10">
                        ${fisico.perifericos.map(function (periferico) {
                            return `<tr>
                                <td class="px-3 py-2 font-bold text-denim">${escapeHtmlDetalle(periferico.tipo || '—')}</td>
                                <td class="px-3 py-2 font-bold text-denim">${escapeHtmlDetalle(periferico.serial || '—')}</td>
                                <td class="px-3 py-2 font-bold text-denim">${escapeHtmlDetalle(periferico.modelo || '—')}</td>
                                <td class="px-3 py-2 font-bold text-denim">${escapeHtmlDetalle(periferico.marca || '—')}</td>
                            </tr>`;
                        }).join('')}
                    </tbody>
                </table>
            </div>
        `;
    }

    let novedades = '';
    if (Array.isArray(fisico.novedades) && fisico.novedades.length > 0) {
        novedades = `
            <div class="space-y-2">
                ${fisico.novedades.map(function (novedad) {
                    const requiere = String(novedad.requiere_revision) === '1';
                    const revisada = String(novedad.revisada) === '1';
                    let estado = '<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md border border-slate-200 bg-slate-50 text-[9px] font-black uppercase tracking-wider text-slate-600">No requiere revisión</span>';
                    if (requiere && revisada) {
                        estado = '<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md border border-green-200 bg-green-50 text-[9px] font-black uppercase tracking-wider text-green-700"><i class="fas fa-check text-[8px]"></i> Revisada</span>';
                    } else if (requiere) {
                        estado = '<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md border border-amber-200 bg-amber-50 text-[9px] font-black uppercase tracking-wider text-amber-700"><i class="fas fa-clock text-[8px]"></i> Pendiente de revisión</span>';
                    }
                    const fecha = String(novedad.fecha_registro || '').slice(0, 16);
                    const revisor = novedad.revisada_por
                        ? ' · Revisó: ' + escapeHtmlDetalle(novedad.revisada_por)
                        : '';
                    return `<article class="bg-eggshell/30 border border-denim/10 rounded-xl p-4 space-y-2">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            ${estado}
                            <span class="text-[9px] font-bold text-denim/45 uppercase tracking-wider">${escapeHtmlDetalle(fecha)}</span>
                        </div>
                        <p class="text-xs font-bold text-denim whitespace-pre-line">${escapeHtmlDetalle(novedad.descripcion)}</p>
                        <p class="text-[9px] font-bold text-denim/50 uppercase tracking-wider">Registró: ${escapeHtmlDetalle(novedad.registrado_por || 'Usuario')}${revisor}</p>
                    </article>`;
                }).join('')}
            </div>
        `;
    }

    const foto = fisico.foto
        ? `<section class="space-y-3">
                <h4 class="text-[10px] font-black text-denim uppercase tracking-widest border-b border-denim/10 pb-2">Evidencia fotográfica</h4>
                <img src="${escapeHtmlDetalle(fisico.foto)}" alt="Evidencia del activo" class="w-full max-h-72 object-contain rounded-xl border border-denim/10 bg-eggshell/30" />
           </section>`
        : '';

    contenido.innerHTML = `
        <div class="space-y-6">
            <header class="pr-10">
                <p class="text-[10px] font-black text-cerulean uppercase tracking-widest">${escapeHtmlDetalle(fisico.nombre_categoria || 'Activo físico')}</p>
                <h3 class="text-2xl font-black text-denim mt-1">${escapeHtmlDetalle(fisico.nombre_activo)}</h3>
                <p class="text-[10px] font-bold text-denim/50 uppercase tracking-widest mt-1">${escapeHtmlDetalle(fisico.codigo || 'Sin código')} • ${escapeHtmlDetalle(fisico.serial)}</p>
            </header>

            ${seccionDetalle('Datos generales', `<div class="grid grid-cols-1 sm:grid-cols-2 gap-3">${datosGenerales}</div>`)}
            ${seccionDetalle('Ubicación y área', `<div class="grid grid-cols-1 sm:grid-cols-2 gap-3">${ubicacion}</div>`)}
            ${seccionDetalle('Estado y observaciones', `<div class="grid grid-cols-1 sm:grid-cols-2 gap-3">${estadoObservaciones}</div>`)}
            ${seccionDetalle('Especificaciones técnicas', `<div class="grid grid-cols-1 sm:grid-cols-2 gap-3">${especificaciones}</div>`)}
            ${seccionDetalle('Discos', discos)}
            ${seccionDetalle('Memorias', memorias)}
            ${seccionDetalle('Periféricos asociados', perifericos)}
            ${seccionDetalle('Novedades', novedades)}
            ${foto}
        </div>
    `;

    document.getElementById('modalDetalleActivo').classList.remove('hidden');
}

// Confirmacion de eliminacion definitiva
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.js-eliminar-activo').forEach((form) => {
        form.addEventListener('submit', async function (evento) {
            evento.preventDefault();
            const ok = await appConfirm({
                title: 'Eliminar activo',
                text: 'Solo se elimina si no tiene préstamos, alquileres o traslados. Esta acción no se puede deshacer.',
                confirmText: 'Eliminar'
            });
            if (ok) form.submit();
        });
    });
});

// Filtros del inventario (formulario GET con paginacion en servidor)
(function () {
    const form = document.getElementById('filtros-inventario');
    if (!form) return;
    const toggleFiltros = document.getElementById('toggle-filtros-movil');
    const panelFiltros = document.getElementById('filtros-avanzados');
    if (toggleFiltros && panelFiltros) {
        toggleFiltros.addEventListener('click', function () {
            const abierto = !panelFiltros.classList.contains('hidden');
            if (abierto) {
                panelFiltros.classList.add('hidden');
                panelFiltros.classList.remove('grid');
            } else {
                panelFiltros.classList.remove('hidden');
                panelFiltros.classList.add('grid');
            }
            toggleFiltros.setAttribute('aria-expanded', String(!abierto));
        });
    }
    form.querySelectorAll('select').forEach((select) => {
        select.addEventListener('change', function () {
            form.submit();
        });
    });
    const inputBuscar = form.querySelector('input[name="q"]');
    let temporizadorFiltro;
    inputBuscar?.addEventListener('input', function () {
        clearTimeout(temporizadorFiltro);
        temporizadorFiltro = setTimeout(function () {
            form.submit();
        }, 500);
    });
    form.addEventListener('submit', function () {
        clearTimeout(temporizadorFiltro);
    });
})();

// Copiar serial al portapapeles
document.querySelectorAll('.js-copiar').forEach((boton) => {
    boton.addEventListener('click', async function () {
        const texto = this.dataset.copy || '';
        if (!texto) return;
        try {
            await navigator.clipboard.writeText(texto);
            const icono = this.querySelector('i');
            const claseOriginal = icono ? icono.className : '';
            if (icono) icono.className = 'fas fa-check';
            this.title = 'Copiado';
            setTimeout(() => {
                if (icono) icono.className = claseOriginal;
                this.title = 'Copiar serial';
            }, 1500);
        } catch (error) {
            appAlert({
                icon: 'error',
                title: 'No se pudo copiar',
                text: 'Selecciona el serial y cópialo manualmente.'
            });
        }
    });
});

// Mensajes de notificación
document.addEventListener('DOMContentLoaded', function () {
    const urlParams = new URLSearchParams(window.location.search);

    if (urlParams.get('success') === '1') {
        appAlert({
            icon: 'success',
            title: 'Activo registrado',
            text: 'El activo físico se registró correctamente en el inventario.'
        });
        window.history.replaceState({}, document.title, '/inventario/fisico');
    }

    if (urlParams.get('error')) {
        appAlert({
            icon: 'error',
            title: 'Error',
            text: decodeURIComponent(urlParams.get('error'))
        });
        window.history.replaceState({}, document.title, '/inventario/fisico');
    }
});
</script>
