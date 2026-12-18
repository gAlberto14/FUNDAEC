<?php
$modulo = "Centro de Notificaciones";

// Función para obtener estilos según tipo
function getTipoStyles($tipo) {
    switch($tipo) {
        case 'alerta':
            return 'bg-red-50 text-red-600 border-red-200';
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
        'usuarios' => '/usuarios',
        'roles' => '/usuarios?tab=roles',
        'catalogos' => '/catalogos',
    ];
    return $mapa[$tabla] ?? ('/' . ltrim($tabla, '/'));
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

$filtro = in_array(($filtro ?? 'all'), ['all', 'unread', 'alerts', 'pending_review', 'reviewed'], true) ? $filtro : 'all';
$categorias = $categorias ?? [];
$pendientesRevision = (int) ($categorias['pendientes_revision'] ?? 0);
$filtrosSidebar = [
    'all' => ['label' => 'Todas', 'icon' => 'fa-inbox', 'count' => (int) ($categorias['total'] ?? 0)],
    'unread' => ['label' => 'No leídas', 'icon' => 'fa-envelope', 'count' => (int) ($categorias['no_leidas'] ?? 0)],
    'alerts' => ['label' => 'Críticas', 'icon' => 'fa-triangle-exclamation', 'count' => (int) ($categorias['alertas'] ?? 0)],
    'pending_review' => ['label' => 'Por revisar', 'icon' => 'fa-clipboard-check', 'count' => $pendientesRevision],
    'reviewed' => ['label' => 'Revisadas', 'icon' => 'fa-check-double', 'count' => (int) ($categorias['revisadas'] ?? 0)],
];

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

        <div class="flex items-center space-x-3 w-full lg:w-auto">
            <form action="/notificaciones/marcarTodasLeidas" method="POST" class="w-full lg:w-auto">
                <?= \App\Security\Csrf::field() ?>
                <button type="submit" class="ui-btn ui-btn-secondary w-full lg:w-auto">
                    <i class="fas fa-check-double"></i>
                    <span>Marcar todo como leído</span>
                </button>
            </form>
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
                        <div class="w-9 h-9 rounded-xl bg-red-100 text-red-600 flex items-center justify-center shrink-0">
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
                                $referenciaUrl = notifReferenciaUrl($notif['referencia_tabla'] ?? '');
                                $iconoEstilos = $criticaPendiente ? 'bg-red-50 text-red-600 border-red-200' : getTipoStyles($notif['nombre_tipo'] ?? '');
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
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md border border-red-200 bg-red-50 text-[9px] font-black uppercase tracking-wider text-red-600">
                                                    <i class="fas fa-triangle-exclamation text-[8px]"></i> Crítica
                                                </span>
                                            <?php endif; ?>
                                            <?php if ($esRevisada): ?>
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md border border-green-200 bg-green-50 text-[9px] font-black uppercase tracking-wider text-green-700">
                                                    <i class="fas fa-check text-[8px]"></i> Revisada
                                                </span>
                                            <?php elseif ($criticaPendiente): ?>
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md border border-amber-200 bg-amber-50 text-[9px] font-black uppercase tracking-wider text-amber-600">
                                                    Pendiente de revisar
                                                </span>
                                            <?php endif; ?>
                                        </div>

                                        <p class="mt-3 text-[13px] font-medium text-denim/70 leading-relaxed max-w-3xl">
                                            <?= htmlspecialchars($notif['descripcion']) ?>
                                        </p>

                                        <div class="mt-4 flex flex-wrap items-center gap-2">
                                            <?php if ($referenciaUrl !== ''): ?>
                                                <a href="<?= htmlspecialchars($referenciaUrl, ENT_QUOTES, 'UTF-8') ?>" class="ui-btn ui-btn-secondary ui-btn-sm">
                                                    <i class="fas fa-arrow-up-right-from-square"></i> Ver detalles
                                                </a>
                                            <?php endif; ?>
                                            <?php if (!$esLeida): ?>
                                                <form action="/notificaciones/marcarLeida" method="POST" class="inline-flex">
                                                    <?= \App\Security\Csrf::field() ?>
                                                    <input type="hidden" name="id_notificacion" value="<?= (int) $notif['id_notificacion'] ?>">
                                                    <button type="submit" class="ui-btn ui-btn-secondary ui-btn-sm">
                                                        <i class="far fa-envelope-open"></i> Marcar leída
                                                    </button>
                                                </form>
                                            <?php endif; ?>
                                            <?php if ($criticaPendiente): ?>
                                                <form action="/notificaciones/marcarRevisada" method="POST" class="inline-flex">
                                                    <?= \App\Security\Csrf::field() ?>
                                                    <input type="hidden" name="id_notificacion" value="<?= (int) $notif['id_notificacion'] ?>">
                                                    <button type="submit" class="ui-btn ui-btn-primary ui-btn-sm">
                                                        <i class="fas fa-clipboard-check"></i> Marcar revisada
                                                    </button>
                                                </form>
                                            <?php else: ?>
                                                <form action="/notificaciones/eliminar" method="POST" class="js-form-eliminar-notificacion inline-flex">
                                                    <?= \App\Security\Csrf::field() ?>
                                                    <input type="hidden" name="id_notificacion" value="<?= (int) $notif['id_notificacion'] ?>">
                                                    <button type="submit" class="ui-btn ui-btn-danger-ghost ui-btn-sm">
                                                        <i class="fas fa-trash"></i> Eliminar
                                                    </button>
                                                </form>
                                            <?php endif; ?>
                                            <?php if ($criticaPendiente): ?>
                                                <span class="text-[10px] font-bold text-denim/45">Se habilita para eliminar al revisarla.</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    </section>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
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
