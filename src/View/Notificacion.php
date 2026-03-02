<?php
$modulo = "Centro de Notificaciones";

function getTipoStyles($tipo) {
    switch ($tipo) {
        case 'alerta':
            return 'bg-red-50 text-red-500 border-red-100';
        case 'prestamo':
            return 'bg-keylime/10 text-denim/70 border-keylime/20';
        case 'sistema':
            return 'bg-cerulean/10 text-cerulean border-cerulean/20';
        case 'exito':
            return 'bg-green-50 text-green-600 border-green-100';
        default:
            return 'bg-gray-50 text-gray-500 border-gray-100';
    }
}

function getTipoIcon($tipo) {
    switch ($tipo) {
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

function tiempoRelativo($fecha) {
    $ahora = new DateTime();
    $fechaNotif = new DateTime($fecha);
    $diff = $ahora->diff($fechaNotif);

    if ($diff->days == 0) {
        if ($diff->h == 0) {
            return "Hace " . $diff->i . " min";
        }
        return "Hace " . $diff->h . " hora" . ($diff->h > 1 ? 's' : '');
    } elseif ($diff->days == 1) {
        return "Ayer, " . $fechaNotif->format('h:i A');
    }

    return $fechaNotif->format('d M Y, h:i A');
}

function rutaReferenciaNotificacion($tabla) {
    switch ((string) $tabla) {
        case 'prestamo':
            return '/prestamos';
        case 'alquiler':
            return '/alquileres';
        default:
            return null;
    }
}
?>

<div class="flex flex-col space-y-8 animate-in fade-in slide-in-from-bottom-6 duration-700">
    <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6">
        <div>
            <div class="flex items-center space-x-4 mb-2">
                <div class="w-12 h-12 rounded-2xl bg-denim text-keylime flex items-center justify-center shadow-xl shadow-denim/20">
                    <i class="fas fa-bell text-2xl"></i>
                </div>
                <h1 class="text-4xl font-black text-denim tracking-tight"><?= $modulo ?></h1>
            </div>
            <p class="text-xs font-bold text-denim/40 uppercase tracking-widest mt-1 ml-1">Mantente al tanto de los movimientos del inventario</p>
        </div>

        <div class="flex items-center space-x-3 w-full lg:w-auto">
            <form action="/notificaciones/marcarTodasLeidas" method="POST">
                <button type="submit" class="flex items-center space-x-2 px-6 py-3 bg-white border border-denim/5 text-denim rounded-2xl text-[10px] font-black uppercase tracking-widest hover:bg-eggshell transition-all shadow-sm">
                    <i class="fas fa-check-double"></i>
                    <span>Marcar todo como leido</span>
                </button>
            </form>
            <button class="p-3 bg-white border border-denim/5 text-denim rounded-2xl hover:bg-eggshell transition-all shadow-sm">
                <i class="fas fa-cog text-xl"></i>
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <div class="lg:col-span-3 space-y-6">
            <div class="bg-white rounded-[2.5rem] border border-denim/5 shadow-sm p-8 space-y-8">
                <div>
                    <h3 class="text-xs font-black uppercase tracking-widest text-denim mb-6">Filtrar por</h3>
                    <div class="flex flex-col space-y-2">
                        <a href="/notificaciones?filtro=all"
                           class="flex items-center justify-between px-4 py-3 rounded-2xl text-[11px] font-black uppercase tracking-widest transition-all <?= ($filtro === 'all') ? 'bg-denim text-white shadow-lg' : 'text-denim/40 hover:bg-eggshell' ?>">
                            <span>Todas</span>
                            <span class="px-2 py-0.5 rounded-lg text-[9px] <?= ($filtro === 'all') ? 'bg-white/20' : 'bg-denim/5' ?>"><?= (int) ($categorias['total'] ?? 0) ?></span>
                        </a>

                        <a href="/notificaciones?filtro=unread"
                           class="flex items-center justify-between px-4 py-3 rounded-2xl text-[11px] font-black uppercase tracking-widest transition-all <?= ($filtro === 'unread') ? 'bg-denim text-white shadow-lg' : 'text-denim/40 hover:bg-eggshell' ?>">
                            <span>No leidas</span>
                            <span class="px-2 py-0.5 rounded-lg text-[9px] <?= ($filtro === 'unread') ? 'bg-white/20' : 'bg-denim/5' ?>"><?= (int) ($categorias['no_leidas'] ?? 0) ?></span>
                        </a>

                        <?php if (!empty($puedeVerAlertasCriticas)): ?>
                        <a href="/notificaciones?filtro=alerts"
                           class="flex items-center justify-between px-4 py-3 rounded-2xl text-[11px] font-black uppercase tracking-widest transition-all <?= ($filtro === 'alerts') ? 'bg-denim text-white shadow-lg' : 'text-denim/40 hover:bg-eggshell' ?>">
                            <span>Alertas Criticas</span>
                            <span class="px-2 py-0.5 rounded-lg text-[9px] <?= ($filtro === 'alerts') ? 'bg-white/20' : 'bg-denim/5' ?>"><?= (int) ($categorias['alertas'] ?? 0) ?></span>
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="lg:col-span-9 space-y-4">
            <?php foreach ($notificaciones as $notif): ?>
            <div class="group relative bg-white rounded-[2rem] p-6 border transition-all hover:shadow-xl hover:shadow-denim/5 hover:translate-y-[-2px] flex items-start space-x-6 <?= !empty($notif['leida']) ? 'border-denim/5 opacity-80' : 'border-keylime/30 shadow-lg shadow-keylime/5' ?>">
                <?php if (empty($notif['leida'])): ?>
                <div class="absolute top-6 right-6 w-2 h-2 bg-red-500 rounded-full animate-pulse"></div>
                <?php endif; ?>

                <div class="w-14 h-14 rounded-2xl flex items-center justify-center shrink-0 border transition-transform group-hover:scale-110 <?= getTipoStyles($notif['nombre_tipo'] ?? '') ?>">
                    <?= getTipoIcon($notif['nombre_tipo'] ?? '') ?>
                </div>

                <div class="flex-1 min-w-0">
                    <div class="flex items-center justify-between mb-1">
                        <h4 class="text-sm font-black tracking-tight <?= !empty($notif['leida']) ? 'text-denim/60' : 'text-denim' ?>">
                            <?= htmlspecialchars($notif['titulo'] ?? '') ?>
                        </h4>
                        <span class="text-[9px] font-black text-denim/30 uppercase tracking-widest">
                            <?= tiempoRelativo($notif['fecha_creacion']) ?>
                        </span>
                    </div>

                    <p class="text-xs text-denim/40 font-medium leading-relaxed mb-4 max-w-2xl whitespace-pre-line">
                        <?= htmlspecialchars($notif['descripcion'] ?? '') ?>
                    </p>

                    <div class="flex items-center space-x-3">
                        <?php if (($notif['referencia_tabla'] ?? '') === 'pqrs' && !empty($notif['referencia_id'])): ?>
                            <button type="button"
                                    class="js-open-pqrs-detalle text-[9px] font-black uppercase tracking-[0.2em] text-cerulean hover:underline"
                                    data-pqrs-id="<?= (int) $notif['referencia_id'] ?>">
                                Ver detalles
                            </button>
                            <span class="text-denim/10">&bull;</span>
                        <?php else: ?>
                            <?php $rutaReferencia = rutaReferenciaNotificacion($notif['referencia_tabla'] ?? null); ?>
                            <?php if ($rutaReferencia): ?>
                                <a href="<?= $rutaReferencia ?>" class="text-[9px] font-black uppercase tracking-[0.2em] text-cerulean hover:underline">
                                    Ver detalles
                                </a>
                                <span class="text-denim/10">&bull;</span>
                            <?php endif; ?>
                        <?php endif; ?>

                        <?php if (empty($notif['leida'])): ?>
                        <form action="/notificaciones/marcarLeida" method="POST" style="display: inline;">
                            <input type="hidden" name="id_notificacion" value="<?= (int) $notif['id_notificacion'] ?>">
                            <button type="submit" class="text-[9px] font-black uppercase tracking-[0.2em] text-denim/30 hover:text-denim">
                                Marcar leido
                            </button>
                        </form>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="flex flex-col space-y-2 opacity-0 group-hover:opacity-100 transition-opacity">
                    <form action="/notificaciones/eliminar" method="POST" class="js-delete-notif-form">
                        <input type="hidden" name="id_notificacion" value="<?= (int) $notif['id_notificacion'] ?>">
                        <button type="submit" class="p-2 text-denim/20 hover:text-red-500 transition-colors">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
            <?php endforeach; ?>

            <?php if (empty($notificaciones)): ?>
            <div class="text-center py-16">
                <div class="w-24 h-24 rounded-full bg-eggshell flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-bell-slash text-4xl text-denim/20"></i>
                </div>
                <h3 class="text-xl font-black text-denim/40">No hay notificaciones</h3>
                <p class="text-sm text-denim/30 mt-2">Todas las notificaciones apareceran aqui</p>
            </div>
            <?php endif; ?>

            <div class="flex justify-center pt-8">
                <button class="px-8 py-4 bg-denim/5 text-denim text-[10px] font-black rounded-3xl uppercase tracking-widest hover:bg-denim hover:text-white transition-all">
                    Cargar historial completo
                </button>
            </div>
        </div>
    </div>
</div>

<div id="notif-pqrs-overlay" class="hidden fixed inset-0 bg-denim/50 backdrop-blur-[3px] z-[120]"></div>
<div id="notif-pqrs-modal" class="hidden fixed inset-0 z-[130] flex items-center justify-center p-4">
    <div class="bg-white rounded-[2rem] shadow-2xl w-full max-w-3xl max-h-[86vh] overflow-hidden border border-denim/10">
        <div class="bg-white border-b border-denim/10 px-8 py-6 flex items-center justify-between z-10">
            <h3 class="text-xl font-black text-denim uppercase tracking-wider">Detalle de Solicitud PQRS</h3>
            <button type="button" onclick="cerrarModalNotifPqrs()" class="text-denim hover:text-cerulean p-2">
                <i class="fas fa-times text-2xl"></i>
            </button>
        </div>

        <div class="modal-scrollbar overflow-y-auto max-h-[calc(86vh-92px)] mr-2 pr-2">
            <div class="p-8 space-y-8">
                <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-5 border-b border-denim/10 pb-8">
                    <div>
                        <h4 id="notif-pqrs-nombre" class="text-4xl font-black text-denim tracking-tight"></h4>
                        <p id="notif-pqrs-meta" class="text-[9px] font-black uppercase tracking-[0.2em] text-denim/40 mt-2"></p>
                        <p id="notif-pqrs-respondio" class="text-[10px] font-bold uppercase tracking-[0.16em] text-denim/45 mt-2 hidden"></p>
                    </div>
                    <div class="flex flex-col items-start md:items-end gap-3">
                        <span id="notif-pqrs-codigo" class="px-4 py-1.5 rounded-xl bg-eggshell text-denim/40 text-[12px] font-black uppercase tracking-[0.15em]"></span>
                        <span id="notif-pqrs-estado" class="px-4 py-1.5 rounded-xl text-[11px] font-black uppercase tracking-[0.2em] border"></span>
                    </div>
                </div>

                <div class="bg-white border border-denim/10 rounded-[2rem] p-8 relative">
                    <div id="notif-pqrs-tipo" class="absolute -top-4 left-8 px-5 py-2 bg-denim text-white rounded-full text-[9px] font-black uppercase tracking-[0.2em] shadow-lg"></div>
                    <p id="notif-pqrs-mensaje" class="text-[17px] text-denim/80 leading-relaxed whitespace-pre-wrap"></p>
                    <div id="notif-pqrs-mensaje-wrap" class="mt-6 hidden">
                        <p class="text-[10px] font-black uppercase tracking-[0.2em] text-denim/45 mb-3">Adjuntos de la solicitud</p>
                        <div id="notif-pqrs-mensaje-imagenes" class="grid grid-cols-2 md:grid-cols-4 gap-3"></div>
                    </div>
                </div>

                <div class="bg-eggshell/40 rounded-[2rem] border border-denim/10 p-8 space-y-4">
                    <h5 class="text-[9px] font-black uppercase tracking-[0.25em] text-cerulean">Respuesta oficial</h5>
                    <p id="notif-pqrs-respuesta" class="text-sm text-denim/80 leading-relaxed whitespace-pre-wrap">Sin respuesta registrada.</p>
                    <div id="notif-pqrs-resp-wrap" class="hidden">
                        <p class="text-[10px] font-black uppercase tracking-[0.2em] text-denim/45 mb-3">Adjuntos de la respuesta</p>
                        <div id="notif-pqrs-resp-imagenes" class="grid grid-cols-2 md:grid-cols-4 gap-3"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function claseEstadoNotifPqrs(estado, prioridad) {
    if (prioridad === 'Urgente' && estado !== 'Resuelto' && estado !== 'Cerrado') return 'bg-red-500 text-white border-red-600';
    if (estado === 'Resuelto') return 'bg-keylime text-denim border-keylime/80';
    if (estado === 'En proceso') return 'bg-cerulean text-white border-cerulean/80';
    if (estado === 'Cerrado') return 'bg-gray-300 text-gray-700 border-gray-400';
    return 'bg-white text-denim border-denim/20';
}

function formatearFechaNotifPqrs(fechaRaw) {
    if (!fechaRaw) return '-';
    const fecha = new Date(String(fechaRaw).replace(' ', 'T'));
    if (Number.isNaN(fecha.getTime())) return String(fechaRaw);
    const meses = ['ENE', 'FEB', 'MAR', 'ABR', 'MAY', 'JUN', 'JUL', 'AGO', 'SEP', 'OCT', 'NOV', 'DIC'];
    const dd = String(fecha.getDate()).padStart(2, '0');
    return `${dd} ${meses[fecha.getMonth()]} ${fecha.getFullYear()}`;
}

function renderImagenesNotifPqrs(idContenedor, imagenes) {
    const cont = document.getElementById(idContenedor);
    if (!cont) return;
    cont.innerHTML = '';
    (Array.isArray(imagenes) ? imagenes : []).forEach((img) => {
        const card = document.createElement('a');
        card.href = img;
        card.target = '_blank';
        card.rel = 'noopener noreferrer';
        card.className = 'rounded-xl overflow-hidden border border-denim/10 bg-white block';
        card.innerHTML = `<img src="${img}" alt="Adjunto" class="w-full h-24 object-cover">`;
        cont.appendChild(card);
    });
}

function abrirModalNotifPqrs(item) {
    document.getElementById('notif-pqrs-nombre').textContent = `${item.primer_nombre || ''} ${item.primer_apellido || ''}`.trim();
    document.getElementById('notif-pqrs-meta').textContent = `${item.rol_nombre || 'Sin rol'} | ${formatearFechaNotifPqrs(item.fecha_creacion)}`;
    document.getElementById('notif-pqrs-codigo').textContent = item.codigo || '';
    document.getElementById('notif-pqrs-tipo').textContent = `${item.tipo || 'PQR'}${item.categoria ? ' - ' + item.categoria : ''}`;
    document.getElementById('notif-pqrs-mensaje').textContent = item.mensaje || '';
    document.getElementById('notif-pqrs-respuesta').textContent = item.respuesta || 'Sin respuesta registrada.';

    const estadoEl = document.getElementById('notif-pqrs-estado');
    estadoEl.textContent = item.prioridad === 'Urgente' && item.estado !== 'Resuelto' && item.estado !== 'Cerrado' ? 'Urgente' : (item.estado || 'Pendiente');
    estadoEl.className = `px-4 py-1.5 rounded-xl text-[11px] font-black uppercase tracking-[0.2em] border ${claseEstadoNotifPqrs(item.estado, item.prioridad)}`;

    const respondio = document.getElementById('notif-pqrs-respondio');
    const respondioNombre = (item.respondido_por_nombre || '').trim();
    if (respondioNombre) {
        respondio.textContent = `Respondio: ${respondioNombre}`;
        respondio.classList.remove('hidden');
    } else {
        respondio.textContent = '';
        respondio.classList.add('hidden');
    }

    const msgWrap = document.getElementById('notif-pqrs-mensaje-wrap');
    const msgImgs = Array.isArray(item.mensaje_imagenes) ? item.mensaje_imagenes : [];
    renderImagenesNotifPqrs('notif-pqrs-mensaje-imagenes', msgImgs);
    msgWrap.classList.toggle('hidden', msgImgs.length === 0);

    const respWrap = document.getElementById('notif-pqrs-resp-wrap');
    const respImgs = Array.isArray(item.respuesta_imagenes) ? item.respuesta_imagenes : [];
    renderImagenesNotifPqrs('notif-pqrs-resp-imagenes', respImgs);
    respWrap.classList.toggle('hidden', respImgs.length === 0);

    document.getElementById('notif-pqrs-overlay').classList.remove('hidden');
    document.getElementById('notif-pqrs-modal').classList.remove('hidden');
}

function cerrarModalNotifPqrs() {
    document.getElementById('notif-pqrs-overlay').classList.add('hidden');
    document.getElementById('notif-pqrs-modal').classList.add('hidden');
}

document.getElementById('notif-pqrs-overlay')?.addEventListener('click', cerrarModalNotifPqrs);

document.querySelectorAll('.js-open-pqrs-detalle').forEach((btn) => {
    btn.addEventListener('click', async function () {
        const id = this.getAttribute('data-pqrs-id');
        if (!id) return;

        try {
            const res = await fetch(`/pqrs/detalle?id=${encodeURIComponent(id)}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            });
            const text = await res.text();
            let json = null;
            try {
                json = JSON.parse(text);
            } catch (e) {
                json = { success: false, message: 'Respuesta invalida del servidor' };
            }

            if (!json.success || !json.item) {
                appAlert({ icon: 'error', title: 'Error', text: json.message || 'No fue posible cargar el detalle de la PQRS' });
                return;
            }

            abrirModalNotifPqrs(json.item);
        } catch (e) {
            appAlert({ icon: 'error', title: 'Error de conexion', text: 'No fue posible consultar detalle de la PQRS' });
        }
    });
});

// Mensajes de estado
(function () {
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('marked') === 'all') {
        appAlert({ icon: 'success', title: 'Listo', text: 'Todas las notificaciones fueron marcadas como leidas' });
        window.history.replaceState({}, document.title, '/notificaciones');
    }
    if (urlParams.get('deleted') === '1') {
        appAlert({ icon: 'success', title: 'Listo', text: 'Notificacion eliminada' });
        window.history.replaceState({}, document.title, '/notificaciones');
    }
})();

document.querySelectorAll('.js-delete-notif-form').forEach((form) => {
    form.addEventListener('submit', async function (e) {
        e.preventDefault();
        const ok = await appConfirm({
            title: 'Eliminar notificacion',
            text: 'Esta accion no se puede deshacer.',
            confirmText: 'Si, eliminar',
            cancelText: 'Cancelar',
            icon: 'warning'
        });
        if (ok) {
            form.submit();
        }
    });
});

setInterval(function () {
    fetch('/notificaciones/checkVencimientos')
        .then((response) => response.json())
        .then((data) => {
            if (data.prestamos_vencidos > 0 || data.alquileres_por_vencer > 0) {
                location.reload();
            }
        });
}, 60000);
</script>
