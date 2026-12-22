<?php
$modulo = "Centro de Notificaciones";

// Función para obtener estilos según tipo
function getTipoStyles($tipo) {
    switch($tipo) {
        case 'alerta':
            return 'bg-red-50 text-red-700 border-red-200';
        case 'prestamo':
            return 'bg-keylime/10 text-denim/80 border-keylime/20';
        case 'sistema':
            return 'bg-cerulean/10 text-cerulean border-cerulean/20';
        case 'exito':
            return 'bg-green-50 text-green-600 border-green-200';
        default:
            return 'bg-eggshell text-denim/60 border-denim/10';
    }
}

// Función para obtener ícono según tipo
function getTipoIcon($tipo) {
    switch($tipo) {
        case 'alerta':
            return '<i class="fas fa-exclamation-triangle"></i>';
        case 'prestamo':
            return '<i class="fas fa-clock"></i>';
        case 'sistema':
            return '<i class="fas fa-cog"></i>';
        case 'exito':
            return '<i class="fas fa-check-circle"></i>';
        default:
            return '<i class="fas fa-bell"></i>';
    }
}

function getTipoLabel($tipo) {
    switch($tipo) {
        case 'alerta':
            return 'Alerta';
        case 'prestamo':
            return 'Préstamo';
        case 'sistema':
            return 'Sistema';
        case 'exito':
            return 'Éxito';
        default:
            return ucfirst((string) $tipo);
    }
}

function notifReferenciaUrl($tabla) {
    $tabla = trim((string) $tabla);
    if ($tabla === '') return '';
    $mapa = [
        'prestamo' => '/prestamos',
        'prestamos' => '/prestamos',
        'alquiler' => '/alquileres',
        'alquileres' => '/alquileres',
        'pqrs' => '/pqrs',
        'inventario_fisico' => '/inventario/fisico',
        'inventario' => '/inventario/fisico',
        'inventario_digital' => '/inventario/digital',
        'garantia' => '/inventario/fisico',
        'garantias' => '/inventario/fisico',
        'extintor' => '/inventario/fisico',
        'extintores' => '/inventario/fisico',
        'novedad' => '/inventario/fisico',
        'novedades' => '/inventario/fisico',
        'usuarios' => '/usuarios',
        'roles' => '/usuarios?tab=roles',
        'catalogos' => '/catalogos',
    ];
    return $mapa[$tabla] ?? ('/' . ltrim($tabla, '/'));
}

function notifTieneDetalle($tabla) {
    $tabla = strtolower(trim((string) $tabla));
    return in_array($tabla, [
        'prestamo', 'prestamos',
        'alquiler', 'alquileres',
        'pqrs',
        'inventario_fisico', 'inventario',
        'inventario_digital',
        'garantia', 'garantias',
        'extintor', 'extintores',
        'novedad', 'novedades',
    ], true);
}

function notifEtiquetaFecha(DateTime $fecha) {
    $hoy = new DateTime('today');
    $ayer = (clone $hoy)->modify('-1 day');
    $clave = $fecha->format('Y-m-d');
    if ($clave === $hoy->format('Y-m-d')) return 'Hoy';
    if ($clave === $ayer->format('Y-m-d')) return 'Ayer';
    $meses = [
        1 => 'enero', 2 => 'febrero', 3 => 'marzo', 4 => 'abril',
        5 => 'mayo', 6 => 'junio', 7 => 'julio', 8 => 'agosto',
        9 => 'septiembre', 10 => 'octubre', 11 => 'noviembre', 12 => 'diciembre'
    ];
    return $fecha->format('j') . ' de ' . $meses[(int) $fecha->format('n')] . ' de ' . $fecha->format('Y');
}

function notifIconoEmail(array $notif): string
{
    $referencia = strtolower(trim((string) ($notif['referencia_tabla'] ?? '')));
    $esCritica = ($notif['prioridad'] ?? '') === 'alta';

    if ($referencia === 'pqrs') {
        return 'fa-message';
    }
    if (in_array($referencia, ['prestamo', 'prestamos'], true)) {
        return 'fa-arrow-right-arrow-left';
    }
    if (in_array($referencia, ['alquiler', 'alquileres'], true)) {
        return 'fa-shopping-bag';
    }
    if ($referencia === 'inventario_digital') {
        return 'fa-key';
    }
    if (in_array($referencia, ['novedad', 'novedades'], true)) {
        return $esCritica ? 'fa-triangle-exclamation' : 'fa-clipboard-list';
    }
    if (in_array($referencia, ['garantia', 'garantias'], true)) {
        return 'fa-shield-halved';
    }
    if (in_array($referencia, ['extintor', 'extintores'], true)) {
        return 'fa-fire-extinguisher';
    }
    if (in_array($referencia, ['inventario_fisico', 'inventario'], true)) {
        return $esCritica ? 'fa-triangle-exclamation' : 'fa-box';
    }

    switch ($notif['nombre_tipo'] ?? '') {
        case 'alerta':
            return 'fa-triangle-exclamation';
        case 'prestamo':
            return 'fa-arrow-right-arrow-left';
        case 'exito':
            return 'fa-check-circle';
        case 'sistema':
            return 'fa-gear';
        default:
            return 'fa-bell';
    }
}

function notifAccionesHtml(
    array $notif,
    bool $esLeida,
    bool $criticaPendiente,
    string $referenciaTabla,
    int $referenciaId,
    string $referenciaUrl,
    bool $tieneDetalle
): string {
    $puedeMarcarLeida = \App\Security\Permisos::puede('notificaciones.marcar_leida');
    $puedeRevisar = \App\Security\Permisos::puede('notificaciones.revisar');
    $puedeEliminar = \App\Security\Permisos::puede('notificaciones.eliminar');
    ob_start();
    ?>
    <div class="mt-4 flex flex-wrap items-center gap-2">
        <?php if ($tieneDetalle): ?>
            <button type="button"
                    data-detalle-tabla="<?= htmlspecialchars($referenciaTabla, ENT_QUOTES, 'UTF-8') ?>"
                    data-detalle-id="<?= $referenciaId ?>"
                    onclick="abrirDetalleNotificacion(this.dataset.detalleTabla, Number(this.dataset.detalleId))"
                    class="ui-btn ui-btn-secondary ui-btn-sm">
                <i class="fas fa-arrow-up-right-from-square"></i> Ver detalles
            </button>
        <?php elseif ($referenciaUrl !== ''): ?>
            <a href="<?= htmlspecialchars($referenciaUrl, ENT_QUOTES, 'UTF-8') ?>" class="ui-btn ui-btn-secondary ui-btn-sm">
                <i class="fas fa-arrow-up-right-from-square"></i> Ver detalles
            </a>
        <?php endif; ?>
        <?php if (!$esLeida && $puedeMarcarLeida): ?>
            <form action="/notificaciones/marcarLeida" method="POST" class="inline-flex">
                <?= \App\Security\Csrf::field() ?>
                <input type="hidden" name="id_notificacion" value="<?= (int) $notif['id_notificacion'] ?>">
                <button type="submit" class="ui-btn ui-btn-secondary ui-btn-sm">
                    <i class="far fa-envelope-open"></i> Marcar leída
                </button>
            </form>
        <?php endif; ?>
        <?php if ($criticaPendiente): ?>
            <?php if ($puedeRevisar): ?>
                <form action="/notificaciones/marcarRevisada" method="POST" class="inline-flex">
                    <?= \App\Security\Csrf::field() ?>
                    <input type="hidden" name="id_notificacion" value="<?= (int) $notif['id_notificacion'] ?>">
                    <button type="submit" class="ui-btn ui-btn-primary ui-btn-sm">
                        <i class="fas fa-clipboard-check"></i> Marcar revisada
                    </button>
                </form>
            <?php else: ?>
                <span class="text-[10px] font-bold text-amber-700">Requiere permiso para revisar alertas críticas.</span>
            <?php endif; ?>
        <?php elseif ($puedeEliminar): ?>
            <form action="/notificaciones/eliminar" method="POST" class="js-form-eliminar-notificacion inline-flex">
                <?= \App\Security\Csrf::field() ?>
                <input type="hidden" name="id_notificacion" value="<?= (int) $notif['id_notificacion'] ?>">
                <button type="submit" class="ui-btn ui-btn-danger-ghost ui-btn-sm">
                    <i class="fas fa-trash"></i> Eliminar
                </button>
            </form>
        <?php endif; ?>
        <?php if ($criticaPendiente && $puedeRevisar): ?>
            <span class="text-[10px] font-bold text-denim/45">Se habilita para eliminar al revisarla.</span>
        <?php endif; ?>
    </div>
    <?php
    return (string) ob_get_clean();
}

$filtro = in_array(($filtro ?? 'all'), ['all', 'unread', 'read', 'alerts', 'pending_review', 'reviewed'], true) ? $filtro : 'all';
$categorias = $categorias ?? [];
$pendientesRevision = (int) ($categorias['pendientes_revision'] ?? 0);
$filtrosSidebar = [
    'all' => ['label' => 'Todas', 'icon' => 'fa-inbox', 'count' => (int) ($categorias['total'] ?? 0)],
    'unread' => ['label' => 'No leídas', 'icon' => 'fa-envelope', 'count' => (int) ($categorias['no_leidas'] ?? 0)],
    'read' => ['label' => 'Leídas', 'icon' => 'fa-envelope-open', 'count' => (int) ($categorias['leidas'] ?? 0)],
    'alerts' => ['label' => 'Críticas', 'icon' => 'fa-triangle-exclamation', 'count' => (int) ($categorias['alertas'] ?? 0)],
    'pending_review' => ['label' => 'Por revisar', 'icon' => 'fa-clipboard-check', 'count' => $pendientesRevision],
    'reviewed' => ['label' => 'Revisadas', 'icon' => 'fa-check-double', 'count' => (int) ($categorias['revisadas'] ?? 0)],
];

$porPagina = max(1, (int) ($porPagina ?? 10));
$paginaActual = max(1, (int) ($paginaActual ?? 1));
$totalPaginas = max(1, (int) ($totalPaginas ?? 1));
$totalFiltradas = (int) ($totalFiltradas ?? count($notificaciones));
$inicioMostrando = $totalFiltradas > 0 ? (($paginaActual - 1) * $porPagina) + 1 : 0;
$finMostrando = min($totalFiltradas, $paginaActual * $porPagina);
$urlNotificaciones = function (int $pagina = 1) use ($filtro): string {
    $query = [];
    if ($filtro !== 'all') {
        $query['filtro'] = $filtro;
    }
    if ($pagina > 1) {
        $query['pagina'] = $pagina;
    }
    return '/notificaciones' . ($query ? '?' . http_build_query($query) : '');
};

$grupos = [];
foreach ($notificaciones as $notif) {
    $fechaNotif = new DateTime($notif['fecha_creacion'] ?? 'now');
    $clave = $fechaNotif->format('Y-m-d');
    if (!isset($grupos[$clave])) {
        $grupos[$clave] = [
            'etiqueta' => notifEtiquetaFecha($fechaNotif),
            'items' => [],
        ];
    }
    $notif['_hora'] = $fechaNotif->format('H:i');
    $notif['_critica'] = ($notif['prioridad'] ?? '') === 'alta';
    $notif['_revisada'] = (int) ($notif['revisada'] ?? 0) === 1;
    $notif['_leida'] = (int) ($notif['leida'] ?? 0) === 1;
    $grupos[$clave]['items'][] = $notif;
}
?>

<div class="flex flex-col space-y-6 animate-in fade-in slide-in-from-bottom-6 duration-700">

    <!-- Header Section -->
    <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4">
        <div>
            <div class="flex items-center space-x-4 mb-2">
                <div class="w-12 h-12 rounded-2xl bg-denim text-keylime flex items-center justify-center shadow-xl shadow-denim/20">
                    <i class="fas fa-bell text-2xl"></i>
                </div>
                <h1 class="text-4xl font-black text-denim tracking-tight"><?= $modulo ?></h1>
            </div>
            <p class="text-xs font-bold text-denim/50 uppercase tracking-widest mt-1 ml-1">Historial de alertas y movimientos del inventario</p>
        </div>

        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 w-full lg:w-auto">
            <div class="inline-flex items-center rounded-xl border border-denim/10 bg-white p-1 shadow-sm self-start sm:self-auto" role="group" aria-label="Vista de notificaciones">
                <button type="button"
                        data-vista-notif="tarjetas"
                        onclick="cambiarVistaNotificaciones('tarjetas')"
                        aria-pressed="true"
                        class="inline-flex items-center gap-2 px-3 py-2 rounded-lg text-[10px] font-black uppercase tracking-widest transition-all bg-denim text-white shadow-sm">
                    <i class="fas fa-layer-group"></i> Tarjetas
                </button>
                <button type="button"
                        data-vista-notif="correo"
                        onclick="cambiarVistaNotificaciones('correo')"
                        aria-pressed="false"
                        class="inline-flex items-center gap-2 px-3 py-2 rounded-lg text-[10px] font-black uppercase tracking-widest transition-all text-denim/60 hover:text-denim">
                    <i class="fas fa-envelope"></i> Correo
                </button>
            </div>
            <?php if (\App\Security\Permisos::puede('notificaciones.marcar_leida')): ?>
            <form action="/notificaciones/marcarTodasLeidas" method="POST" class="w-full lg:w-auto">
                <?= \App\Security\Csrf::field() ?>
                <button type="submit" class="ui-btn ui-btn-secondary w-full lg:w-auto">
                    <i class="fas fa-check-double"></i>
                    <span>Marcar todo como leído</span>
                </button>
            </form>
            <?php endif; ?>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8">

        <!-- Sidebar Filters -->
        <div class="lg:col-span-3 space-y-4">
            <div class="ui-card bg-white p-6 sm:p-7">
                <h3 class="text-xs font-black uppercase tracking-widest text-denim mb-4">Filtrar por</h3>
                <nav class="flex flex-col space-y-1.5" aria-label="Filtros de notificaciones">
                    <?php foreach ($filtrosSidebar as $claveFiltro => $infoFiltro): ?>
                        <?php $activoFiltro = $filtro === $claveFiltro; ?>
                        <a href="/notificaciones?filtro=<?= htmlspecialchars($claveFiltro, ENT_QUOTES, 'UTF-8') ?>"
                           class="flex items-center justify-between gap-3 px-4 py-3 rounded-xl text-[11px] font-black uppercase tracking-wider transition-all <?= $activoFiltro ? 'bg-denim text-white shadow-lg' : 'text-denim/60 hover:bg-eggshell hover:text-denim' ?>"
                           <?= $activoFiltro ? 'aria-current="page"' : '' ?>>
                            <span class="flex items-center gap-2.5">
                                <i class="fas <?= htmlspecialchars($infoFiltro['icon'], ENT_QUOTES, 'UTF-8') ?> w-4 text-center text-[11px]"></i>
                                <span><?= htmlspecialchars($infoFiltro['label']) ?></span>
                            </span>
                            <span class="px-2 py-0.5 rounded-lg text-[9px] <?= $activoFiltro ? 'bg-white/20 text-white' : 'bg-denim/5 text-denim/60' ?>"><?= (int) $infoFiltro['count'] ?></span>
                        </a>
                    <?php endforeach; ?>
                </nav>
            </div>

            <div class="rounded-2xl border border-denim/10 bg-eggshell/60 p-4 flex items-start gap-3">
                <i class="fas fa-circle-info text-cerulean mt-0.5"></i>
                <p class="text-[11px] font-bold text-denim/60 leading-relaxed">
                    Las alertas críticas permanecen activas hasta marcarse como revisadas. Las leídas se conservan en el historial.
                </p>
            </div>
        </div>

        <!-- Main Notifications List -->
        <div class="lg:col-span-9 space-y-5">

            <?php if ($pendientesRevision > 0 && $filtro !== 'pending_review'): ?>
                <div class="rounded-2xl border border-red-200 bg-red-50 p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="flex items-start gap-3">
                        <div class="w-9 h-9 rounded-xl bg-red-100 text-red-700 flex items-center justify-center shrink-0">
                            <i class="fas fa-triangle-exclamation"></i>
                        </div>
                        <div>
                            <p class="text-sm font-black text-red-700">
                                <?= $pendientesRevision ?> alerta<?= $pendientesRevision === 1 ? '' : 's' ?> crítica<?= $pendientesRevision === 1 ? '' : 's' ?> pendiente<?= $pendientesRevision === 1 ? '' : 's' ?> de revisar
                            </p>
                            <p class="text-xs font-bold text-denim/60">Revísalas para completar su seguimiento.</p>
                        </div>
                    </div>
                    <a href="/notificaciones?filtro=pending_review" class="ui-btn ui-btn-danger shrink-0">
                        Revisar pendientes
                    </a>
                </div>
            <?php endif; ?>

            <?php if (empty($notificaciones)): ?>
                <div class="ui-card bg-white p-10 text-center">
                    <div class="w-20 h-20 rounded-full bg-eggshell flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-bell-slash text-3xl text-denim/30"></i>
                    </div>
                    <h3 class="text-xl font-black text-denim">No hay notificaciones<?= $filtro !== 'all' ? ' para este filtro' : '' ?></h3>
                    <p class="text-sm font-bold text-denim/50 mt-2">
                        <?= $filtro !== 'all' ? 'Prueba con otro filtro para ver el historial completo.' : 'Cuando existan movimientos o alertas aparecerán aquí.' ?>
                    </p>
                    <?php if ($filtro !== 'all'): ?>
                        <a href="/notificaciones" class="ui-btn ui-btn-secondary mt-5">
                            <i class="fas fa-inbox"></i> Ver todas las notificaciones
                        </a>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div id="vista-notificaciones-tarjetas" class="space-y-5">
                <?php foreach ($grupos as $grupo): ?>
                    <section class="space-y-3">
                        <div class="flex items-center gap-3">
                            <h2 class="text-xs font-black uppercase tracking-widest text-denim/70"><?= htmlspecialchars($grupo['etiqueta']) ?></h2>
                            <span class="px-2 py-0.5 rounded-full bg-eggshell border border-denim/10 text-[9px] font-black text-denim/50"><?= count($grupo['items']) ?></span>
                            <span class="flex-1 h-px bg-denim/10"></span>
                        </div>

                        <div class="space-y-4">
                            <?php foreach ($grupo['items'] as $notif): ?>
                                <?php
                                $esCritica = $notif['_critica'];
                                $esRevisada = $notif['_revisada'];
                                $esLeida = $notif['_leida'];
                                $criticaPendiente = $esCritica && !$esRevisada;
                                $clasesCard = 'ui-card ui-card-hover notif-card relative flex flex-col sm:flex-row gap-4 sm:gap-5 p-5 sm:p-6 overflow-hidden ' . ($esLeida ? 'notif-read' : 'notif-unread');
                                if ($esCritica) {
                                    $clasesCard .= ' notif-critical';
                                }
                                if ($esRevisada) {
                                    $clasesCard .= ' notif-reviewed';
                                }
                                $referenciaTabla = (string) ($notif['referencia_tabla'] ?? '');
                                $referenciaId = (int) ($notif['referencia_id'] ?? 0);
                                $referenciaUrl = notifReferenciaUrl($referenciaTabla);
                                $tieneDetalle = notifTieneDetalle($referenciaTabla) && $referenciaId > 0;
                                $iconoEstilos = $criticaPendiente ? 'bg-red-50 text-red-700 border-red-200' : getTipoStyles($notif['nombre_tipo'] ?? '');
                                ?>
                                <article class="<?= $clasesCard ?>">
                                    <?php if ($criticaPendiente): ?>
                                        <span class="absolute inset-y-0 left-0 w-1.5 bg-red-500" aria-hidden="true"></span>
                                    <?php elseif (!$esLeida): ?>
                                        <span class="absolute inset-y-0 left-0 w-1.5 bg-cerulean" aria-hidden="true"></span>
                                    <?php elseif ($esRevisada): ?>
                                        <span class="absolute inset-y-0 left-0 w-1.5 bg-green-500" aria-hidden="true"></span>
                                    <?php endif; ?>

                                    <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-2xl flex items-center justify-center shrink-0 border <?= $iconoEstilos ?>">
                                        <?= getTipoIcon($notif['nombre_tipo'] ?? '') ?>
                                    </div>

                                    <div class="flex-1 min-w-0">
                                        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-1.5 sm:gap-4">
                                            <h3 class="text-[15px] font-black leading-snug tracking-tight <?= $esLeida ? 'text-denim/70' : 'text-denim' ?>">
                                                <?= htmlspecialchars($notif['titulo']) ?>
                                            </h3>
                                            <span class="shrink-0 text-[10px] font-black uppercase tracking-wider text-denim/45"><?= htmlspecialchars($notif['_hora']) ?></span>
                                        </div>

                                        <div class="mt-2 flex flex-wrap items-center gap-1.5">
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-md border border-denim/10 bg-eggshell text-[9px] font-black uppercase tracking-wider text-denim/60">
                                                <?= htmlspecialchars(getTipoLabel($notif['nombre_tipo'] ?? '')) ?>
                                            </span>
                                            <?php if (!$esLeida): ?>
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-md border border-cerulean/20 bg-cerulean/10 text-[9px] font-black uppercase tracking-wider text-cerulean">No leída</span>
                                            <?php endif; ?>
                                            <?php if ($esCritica): ?>
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md border border-red-200 bg-red-50 text-[9px] font-black uppercase tracking-wider text-red-700">
                                                    <i class="fas fa-triangle-exclamation text-[8px]"></i> Crítica
                                                </span>
                                            <?php endif; ?>
                                            <?php if ($esRevisada): ?>
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md border border-green-200 bg-green-50 text-[9px] font-black uppercase tracking-wider text-green-700">
                                                    <i class="fas fa-check text-[8px]"></i> Revisada
                                                </span>
                                            <?php elseif ($criticaPendiente): ?>
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md border border-amber-200 bg-amber-50 text-[9px] font-black uppercase tracking-wider text-amber-700">
                                                    Pendiente de revisar
                                                </span>
                                            <?php endif; ?>
                                        </div>

                                        <p class="mt-3 text-[13px] font-medium text-denim/70 leading-relaxed max-w-3xl">
                                            <?= htmlspecialchars($notif['descripcion']) ?>
                                        </p>

                                        <?= notifAccionesHtml(
                                            $notif,
                                            $esLeida,
                                            $criticaPendiente,
                                            $referenciaTabla,
                                            $referenciaId,
                                            $referenciaUrl,
                                            $tieneDetalle
                                        ) ?>
                                    </div>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    </section>
                <?php endforeach; ?>
                </div>

                <div id="vista-notificaciones-correo" class="hidden space-y-5">
                    <?php foreach ($grupos as $grupo): ?>
                        <section class="space-y-2">
                            <div class="flex items-center gap-3 px-1">
                                <h2 class="text-xs font-black uppercase tracking-widest text-denim/70"><?= htmlspecialchars($grupo['etiqueta']) ?></h2>
                                <span class="px-2 py-0.5 rounded-full bg-eggshell border border-denim/10 text-[9px] font-black text-denim/50"><?= count($grupo['items']) ?></span>
                                <span class="flex-1 h-px bg-denim/10"></span>
                            </div>

                            <div class="ui-card bg-white overflow-hidden divide-y divide-denim/10">
                                <?php foreach ($grupo['items'] as $notif): ?>
                                    <?php
                                    $esCritica = $notif['_critica'];
                                    $esRevisada = $notif['_revisada'];
                                    $esLeida = $notif['_leida'];
                                    $criticaPendiente = $esCritica && !$esRevisada;
                                    $referenciaTabla = (string) ($notif['referencia_tabla'] ?? '');
                                    $referenciaId = (int) ($notif['referencia_id'] ?? 0);
                                    $referenciaUrl = notifReferenciaUrl($referenciaTabla);
                                    $tieneDetalle = notifTieneDetalle($referenciaTabla) && $referenciaId > 0;
                                    $iconoEstilos = $esCritica
                                        ? 'bg-red-50 text-red-700 border-red-200'
                                        : getTipoStyles($notif['nombre_tipo'] ?? '');
                                    ?>
                                    <details class="notif-mail-row group relative <?= !$esLeida ? 'notif-unread' : '' ?>">
                                        <summary class="relative flex items-center gap-3 sm:gap-4 p-4 sm:p-5 cursor-pointer transition-all <?= $esLeida ? 'hover:bg-eggshell/25' : '' ?>">
                                            <?php if ($criticaPendiente): ?>
                                                <span class="absolute inset-y-0 left-0 w-1 bg-red-500" aria-hidden="true"></span>
                                            <?php elseif (!$esLeida): ?>
                                                <span class="absolute inset-y-0 left-0 w-1 bg-cerulean" aria-hidden="true"></span>
                                            <?php elseif ($esRevisada): ?>
                                                <span class="absolute inset-y-0 left-0 w-1 bg-green-500" aria-hidden="true"></span>
                                            <?php endif; ?>

                                            <div class="w-9 h-9 rounded-xl flex items-center justify-center shrink-0 border <?= $iconoEstilos ?>"
                                                 title="<?= $esCritica ? 'Notificación crítica' : 'Notificación' ?>"
                                                 aria-label="<?= $esCritica ? 'Notificación crítica' : 'Notificación' ?>">
                                                <i class="fas <?= notifIconoEmail($notif) ?>"></i>
                                            </div>

                                            <h3 class="flex-1 min-w-0 text-sm font-black leading-snug tracking-tight <?= $esLeida ? 'text-denim/70' : 'text-denim' ?> break-words">
                                                <?= htmlspecialchars($notif['titulo']) ?>
                                            </h3>

                                            <i class="notif-mail-chevron fas fa-chevron-down text-[10px] text-denim/30 shrink-0 transition-transform" aria-hidden="true"></i>
                                        </summary>

                                        <div class="px-4 pb-4 sm:px-5 sm:pb-5">
                                            <div class="sm:ml-[52px] space-y-3 border-t border-denim/5 pt-3">
                                                <div class="flex flex-wrap items-center gap-1.5">
                                                    <?php if ($esCritica): ?>
                                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md border border-red-200 bg-red-50 text-[9px] font-black uppercase tracking-wider text-red-700">
                                                            <i class="fas fa-triangle-exclamation text-[8px]"></i> Crítica
                                                        </span>
                                                    <?php else: ?>
                                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md border border-denim/10 bg-eggshell text-[9px] font-black uppercase tracking-wider text-denim/55">
                                                            No crítica
                                                        </span>
                                                    <?php endif; ?>
                                                    <?php if ($esRevisada): ?>
                                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md border border-green-200 bg-green-50 text-[9px] font-black uppercase tracking-wider text-green-700">
                                                            <i class="fas fa-check text-[8px]"></i> Revisada
                                                        </span>
                                                    <?php else: ?>
                                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md border border-amber-200 bg-amber-50 text-[9px] font-black uppercase tracking-wider text-amber-700">
                                                            No revisada
                                                        </span>
                                                    <?php endif; ?>
                                                    <?php if (!$esLeida): ?>
                                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md border border-cerulean/20 bg-cerulean/10 text-[9px] font-black uppercase tracking-wider text-cerulean">
                                                            <i class="fas fa-circle text-[6px]"></i> No leída
                                                        </span>
                                                    <?php endif; ?>
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md border border-denim/10 bg-white text-[9px] font-black uppercase tracking-wider text-denim/55">
                                                        <?= htmlspecialchars(getTipoLabel($notif['nombre_tipo'] ?? '')) ?>
                                                    </span>
                                                    <span class="text-[10px] font-black uppercase tracking-wider text-denim/45"><?= htmlspecialchars($notif['_hora']) ?></span>
                                                </div>

                                                <p class="text-xs font-medium text-denim/65 leading-relaxed max-w-3xl whitespace-pre-line">
                                                    <?= htmlspecialchars($notif['descripcion']) ?>
                                                </p>

                                                <?= notifAccionesHtml(
                                                    $notif,
                                                    $esLeida,
                                                    $criticaPendiente,
                                                    $referenciaTabla,
                                                    $referenciaId,
                                                    $referenciaUrl,
                                                    $tieneDetalle
                                                ) ?>
                                            </div>
                                        </div>
                                    </details>
                                <?php endforeach; ?>
                            </div>
                        </section>
                    <?php endforeach; ?>
                </div>

                <div class="ui-card bg-white px-4 py-3 flex flex-col sm:flex-row items-center justify-between gap-3">
                    <p class="text-xs font-bold text-denim/60" aria-live="polite">
                        Mostrando <span class="text-denim"><?= $inicioMostrando ?>–<?= $finMostrando ?></span>
                        de <span class="text-denim"><?= $totalFiltradas ?></span>
                        notificaci<?= $totalFiltradas === 1 ? 'ón' : 'ones' ?>
                    </p>
                    <?php if ($totalPaginas > 1): ?>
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
                        ?>
                        <nav class="flex flex-wrap items-center justify-center gap-1.5" aria-label="Paginación de notificaciones">
                            <a href="<?= htmlspecialchars($urlNotificaciones($paginaActual - 1), ENT_QUOTES, 'UTF-8') ?>"
                               class="inline-flex items-center justify-center min-h-[36px] px-3 py-1.5 rounded-lg border border-denim/10 bg-eggshell text-denim text-[10px] font-black uppercase tracking-wider hover:bg-slate-200 transition-all <?= $paginaActual <= 1 ? 'pointer-events-none opacity-40' : '' ?>"
                               aria-label="Página anterior">
                                <i class="fas fa-chevron-left text-[10px]"></i>
                            </a>
                            <?php foreach ($paginasMostrar as $p): ?>
                                <?php if ($p === '...'): ?>
                                    <span class="px-2 text-xs font-black text-denim/40">…</span>
                                <?php else: ?>
                                    <a href="<?= htmlspecialchars($urlNotificaciones((int) $p), ENT_QUOTES, 'UTF-8') ?>"
                                       class="inline-flex items-center justify-center min-w-[36px] min-h-[36px] px-2 py-1.5 rounded-lg border transition-all text-[10px] font-black <?= (int) $p === $paginaActual ? 'border-denim bg-denim text-white shadow-sm' : 'border-denim/10 bg-white text-denim/70 hover:bg-eggshell' ?>"
                                       <?= (int) $p === $paginaActual ? 'aria-current="page"' : '' ?>>
                                        <?= (int) $p ?>
                                    </a>
                                <?php endif; ?>
                            <?php endforeach; ?>
                            <a href="<?= htmlspecialchars($urlNotificaciones($paginaActual + 1), ENT_QUOTES, 'UTF-8') ?>"
                               class="inline-flex items-center justify-center min-h-[36px] px-3 py-1.5 rounded-lg border border-denim/10 bg-eggshell text-denim text-[10px] font-black uppercase tracking-wider hover:bg-slate-200 transition-all <?= $paginaActual >= $totalPaginas ? 'pointer-events-none opacity-40' : '' ?>"
                               aria-label="Página siguiente">
                                <i class="fas fa-chevron-right text-[10px]"></i>
                            </a>
                        </nav>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Modal para ver detalles del registro referenciado -->
<div id="modalDetalleNotificacion" class="hidden fixed inset-0 z-[999] flex items-center justify-center bg-denim/30 backdrop-blur-sm p-4">
    <div class="ui-modal bg-white rounded-[2rem] shadow-2xl w-full max-w-4xl max-h-[92vh] overflow-hidden p-6 lg:p-10 relative animate-in zoom-in duration-300">
        <button type="button" onclick="cerrarDetalleNotificacion()" class="absolute top-6 right-6 text-denim/30 hover:text-denim transition-colors" aria-label="Cerrar ventana">
            <i class="fas fa-times text-xl"></i>
        </button>
        <div id="detalle-notificacion-contenido" class="modal-scrollbar overflow-y-auto max-h-[calc(92vh-4rem)] pr-2 mt-4"></div>
    </div>
</div>

<script>
function aplicarEstadoBotonesVistaNotificaciones(vista) {
    document.querySelectorAll('[data-vista-notif]').forEach(function (boton) {
        const activo = boton.dataset.vistaNotif === vista;
        boton.classList.toggle('bg-denim', activo);
        boton.classList.toggle('text-white', activo);
        boton.classList.toggle('shadow-sm', activo);
        boton.classList.toggle('text-denim/60', !activo);
        boton.classList.toggle('hover:text-denim', !activo);
        boton.setAttribute('aria-pressed', activo ? 'true' : 'false');
    });
}

function cambiarVistaNotificaciones(vista, guardar) {
    if (vista !== 'correo' && vista !== 'tarjetas') {
        vista = 'tarjetas';
    }

    const tarjetas = document.getElementById('vista-notificaciones-tarjetas');
    const correo = document.getElementById('vista-notificaciones-correo');
    if (tarjetas) tarjetas.classList.toggle('hidden', vista !== 'tarjetas');
    if (correo) correo.classList.toggle('hidden', vista !== 'correo');
    aplicarEstadoBotonesVistaNotificaciones(vista);

    if (guardar !== false) {
        try {
            localStorage.setItem('fundaec-notificaciones-vista', vista);
        } catch (error) {
            // Sin almacenamiento local: la vista se conserva solo en esta página.
        }
    }
}

document.addEventListener('DOMContentLoaded', function () {
    let vistaGuardada = 'tarjetas';
    try {
        const guardada = localStorage.getItem('fundaec-notificaciones-vista');
        if (guardada === 'correo' || guardada === 'tarjetas') {
            vistaGuardada = guardada;
        }
    } catch (error) {
        // Usa la vista por defecto.
    }
    cambiarVistaNotificaciones(vistaGuardada, false);
});

let detalleNotificacionSolicitud = 0;

function escapeHtmlNotif(valor) {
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

function cerrarDetalleNotificacion() {
    detalleNotificacionSolicitud++;
    const modal = document.getElementById('modalDetalleNotificacion');
    if (modal) modal.classList.add('hidden');
}

function renderDetalleNotificacion(detalle) {
    const etiqueta = escapeHtmlNotif(detalle.etiqueta || 'Detalle');
    const titulo = escapeHtmlNotif(detalle.titulo || 'Detalle');
    const subtitulo = escapeHtmlNotif(detalle.subtitulo || '');
    const icono = String(detalle.icono || 'fa-bell').replace(/[^a-z0-9-]/gi, '') || 'fa-bell';
    const secciones = Array.isArray(detalle.secciones) ? detalle.secciones : [];

    const seccionesHtml = secciones.map(function (seccion) {
        const campos = Array.isArray(seccion.campos) ? seccion.campos : [];
        const camposHtml = campos.length
            ? `<div class="grid grid-cols-1 sm:grid-cols-2 gap-3">${campos.map(function (campo) {
                const etiquetaCampo = String(campo.etiqueta || '');
                const valorCampo = campo.valor === null || campo.valor === undefined ? '' : String(campo.valor);
                const completo = valorCampo.length > 120
                    || valorCampo.indexOf('\n') !== -1
                    || ['Descripción', 'Mensaje', 'Respuesta', 'Observaciones', 'Motivo'].includes(etiquetaCampo);
                return `<div class="${completo ? 'sm:col-span-2' : ''} bg-eggshell/30 border border-denim/10 rounded-xl px-4 py-3">
                    <p class="text-[9px] font-black text-denim/50 uppercase tracking-widest">${escapeHtmlNotif(etiquetaCampo)}</p>
                    <p class="text-xs font-black text-denim mt-1 whitespace-pre-line break-words">${escapeHtmlNotif(valorCampo)}</p>
                </div>`;
            }).join('')}</div>`
            : '';

        let tablaHtml = '';
        if (seccion.tabla && Array.isArray(seccion.tabla.columnas) && Array.isArray(seccion.tabla.filas) && seccion.tabla.filas.length) {
            const columnas = seccion.tabla.columnas.map(function (columna) {
                return `<th scope="col" class="px-3 py-2 font-black text-denim/70 uppercase tracking-widest text-[9px]">${escapeHtmlNotif(columna)}</th>`;
            }).join('');
            const filas = seccion.tabla.filas.map(function (fila) {
                const celdas = (Array.isArray(fila) ? fila : []).map(function (celda) {
                    return `<td class="px-3 py-2 font-bold text-denim align-top whitespace-pre-line break-words">${escapeHtmlNotif(celda)}</td>`;
                }).join('');
                return `<tr>${celdas}</tr>`;
            }).join('');
            tablaHtml = `<div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-eggshell/60"><tr>${columnas}</tr></thead>
                    <tbody class="divide-y divide-denim/10">${filas}</tbody>
                </table>
            </div>`;
        }

        const claseSeccion = seccion.destacada
            ? 'rounded-2xl border border-amber-200 bg-amber-50/60 p-4 space-y-3'
            : 'space-y-3';
        return `<section class="${claseSeccion}">
            <h4 class="text-[10px] font-black text-denim uppercase tracking-widest border-b border-denim/10 pb-2">${escapeHtmlNotif(seccion.titulo || 'Detalle')}</h4>
            ${camposHtml}${tablaHtml}
        </section>`;
    }).join('');

    const fotoHtml = detalle.foto
        ? `<section class="space-y-3">
                <h4 class="text-[10px] font-black text-denim uppercase tracking-widest border-b border-denim/10 pb-2">Evidencia fotográfica</h4>
                <img src="${escapeHtmlNotif(detalle.foto)}" alt="Evidencia del activo" class="w-full max-h-72 object-contain rounded-xl border border-denim/10 bg-eggshell/30" />
           </section>`
        : '';

    return `<div class="space-y-6">
        <header class="pr-10">
            <div class="flex items-start gap-3">
                <div class="w-11 h-11 rounded-xl bg-cerulean/10 text-cerulean border border-cerulean/20 flex items-center justify-center shrink-0">
                    <i class="fas ${icono}"></i>
                </div>
                <div class="min-w-0">
                    <p class="text-[10px] font-black text-cerulean uppercase tracking-widest">${etiqueta}</p>
                    <h3 class="text-2xl font-black text-denim mt-1 break-words">${titulo}</h3>
                    ${subtitulo ? `<p class="text-[10px] font-bold text-denim/50 uppercase tracking-widest mt-1 break-words">${subtitulo}</p>` : ''}
                </div>
            </div>
        </header>
        ${seccionesHtml}
        ${fotoHtml}
    </div>`;
}

function abrirDetalleNotificacion(tabla, id) {
    const modal = document.getElementById('modalDetalleNotificacion');
    const contenido = document.getElementById('detalle-notificacion-contenido');
    if (!modal || !contenido) return;

    const solicitud = ++detalleNotificacionSolicitud;
    contenido.innerHTML = `<div class="py-16 text-center text-denim/50">
        <i class="fas fa-spinner fa-spin text-2xl mb-3"></i>
        <p class="text-xs font-black uppercase tracking-widest">Cargando detalles...</p>
    </div>`;
    modal.classList.remove('hidden');

    fetch('/notificaciones/detalle?tabla=' + encodeURIComponent(tabla) + '&id=' + encodeURIComponent(id), {
        headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
        .then(function (respuesta) {
            return respuesta.json().catch(function () { return {}; }).then(function (data) {
                if (!respuesta.ok || !data.success) {
                    throw new Error(data.message || 'No fue posible cargar los detalles.');
                }
                return data.detalle;
            });
        })
        .then(function (detalle) {
            if (solicitud !== detalleNotificacionSolicitud) return;
            contenido.innerHTML = renderDetalleNotificacion(detalle);
        })
        .catch(function (error) {
            if (solicitud !== detalleNotificacionSolicitud) return;
            contenido.innerHTML = `<div class="py-12 text-center space-y-3">
                <div class="w-14 h-14 mx-auto rounded-full bg-red-50 text-red-700 flex items-center justify-center">
                    <i class="fas fa-triangle-exclamation text-xl"></i>
                </div>
                <p class="text-sm font-black text-denim">No fue posible cargar los detalles</p>
                <p class="text-xs font-bold text-denim/50 max-w-md mx-auto">${escapeHtmlNotif(error.message || 'Intenta de nuevo más tarde.')}</p>
            </div>`;
        });
}

// Mensajes de notificación
document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);

    document.querySelectorAll('.js-form-eliminar-notificacion').forEach((form) => {
        form.addEventListener('submit', async function (event) {
            event.preventDefault();
            const confirmed = await appConfirm({
                title: 'Eliminar notificación',
                text: 'Esta acción no se puede deshacer.',
                icon: 'warning',
                confirmText: 'Eliminar',
                cancelText: 'Cancelar'
            });
            if (confirmed) {
                form.submit();
            }
        });
    });

    if (urlParams.get('marked') === 'all') {
        appAlert({
            icon: 'success',
            title: 'Notificaciones actualizadas',
            text: 'Todas las notificaciones fueron marcadas como leídas.'
        });
        window.history.replaceState({}, document.title, '/notificaciones');
    }

    if (urlParams.get('marked') === 'one') {
        appAlert({
            icon: 'success',
            title: 'Notificación marcada como leída',
            text: 'La notificación se marcó como leída correctamente.'
        });
        window.history.replaceState({}, document.title, '/notificaciones');
    }

    if (urlParams.get('reviewed') === 'one') {
        appAlert({
            icon: 'success',
            title: 'Alerta marcada como revisada',
            text: 'La notificación quedó revisada y se conserva en el historial.'
        });
        window.history.replaceState({}, document.title, '/notificaciones');
    }

    if (urlParams.get('deleted') === '1') {
        appAlert({
            icon: 'success',
            title: 'Notificación eliminada',
            text: 'La notificación fue eliminada correctamente.'
        });
        window.history.replaceState({}, document.title, '/notificaciones');
    }

    if (urlParams.get('error')) {
        appAlert({
            icon: 'error',
            title: 'No fue posible completar la acción',
            text: urlParams.get('error')
        });
        window.history.replaceState({}, document.title, '/notificaciones');
    }
});

// Auto-recargar cada 60 segundos para obtener nuevas notificaciones
setInterval(function() {
    const csrfMeta = document.querySelector('meta[name="csrf-token"]');

    fetch('/notificaciones/checkVencimientos', {
        method: 'POST',
        headers: {
            'X-CSRF-Token': csrfMeta ? csrfMeta.content : '',
            'Accept': 'application/json'
        }
    })
        .then(response => {
            if (response.status === 419) {
                location.reload();
                return null;
            }
            return response.json();
        })
        .then(data => {
            if (!data) return;
            if (Number(data.total) > 0) {
                location.reload();
            }
        });
}, 60000); // Cada 60 segundos
</script>
