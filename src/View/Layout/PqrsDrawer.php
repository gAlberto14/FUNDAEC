<?php
$dbPqrsDrawer = (new \App\Models\Database())->getConnection();
$pqrDrawerModel = new \App\Models\Pqrs($dbPqrsDrawer);
$pqrDrawerItems = $pqrDrawerModel->obtenerTodas('all');
$pqrDrawerStats = $pqrDrawerModel->estadisticas();

function pqrDrawerEstadoClass($estado, $prioridad)
{
    if ($prioridad === 'Urgente' && $estado !== 'Resuelto' && $estado !== 'Cerrado') {
        return 'bg-red-500 text-white border-red-600';
    }
    if ($estado === 'Resuelto') {
        return 'bg-keylime text-denim border-keylime/80';
    }
    if ($estado === 'En proceso') {
        return 'bg-cerulean text-white border-cerulean/80';
    }
    if ($estado === 'Cerrado') {
        return 'bg-gray-300 text-gray-700 border-gray-400';
    }
    return 'bg-white text-denim border-denim/20';
}
?>
<style>
/* Scrollbars dedicados para PQRS (más integrados y azul claro) */
#pqrs-drawer .pqrs-scroll,
#pqrs-detail-modal .pqrs-scroll {
    scrollbar-width: thin;
    scrollbar-color: #93c5fd #e2e8f0;
}

#pqrs-drawer .pqrs-scroll.overflow-y-auto,
#pqrs-detail-modal .pqrs-scroll.overflow-y-auto {
    scrollbar-gutter: stable;
    padding-right: 8px;
    margin-right: 6px;
}

#pqrs-drawer .pqrs-scroll::-webkit-scrollbar,
#pqrs-detail-modal .pqrs-scroll::-webkit-scrollbar {
    width: 9px;
    height: 9px;
}

#pqrs-drawer .pqrs-scroll::-webkit-scrollbar-track,
#pqrs-detail-modal .pqrs-scroll::-webkit-scrollbar-track {
    background: #e2e8f0;
    border-radius: 9999px;
}

#pqrs-drawer .pqrs-scroll::-webkit-scrollbar-thumb,
#pqrs-detail-modal .pqrs-scroll::-webkit-scrollbar-thumb {
    background: linear-gradient(180deg, #7dd3fc, #93c5fd);
    border-radius: 9999px;
    border: 2px solid #e2e8f0;
}

#pqrs-drawer .pqrs-scroll::-webkit-scrollbar-thumb:hover,
#pqrs-detail-modal .pqrs-scroll::-webkit-scrollbar-thumb:hover {
    background: linear-gradient(180deg, #38bdf8, #60a5fa);
}
</style>

<div id="pqrs-overlay" class="hidden fixed inset-0 bg-denim/40 backdrop-blur-[2px] z-[90]" onclick="cerrarPqrsDrawer()"></div>

<aside id="pqrs-drawer" class="fixed inset-y-0 right-0 w-full sm:w-[560px] bg-white shadow-2xl z-[100] border-l border-denim/10 transform translate-x-full transition-transform duration-500 flex flex-col">
    <div class="p-8 border-b border-denim/5 flex items-center justify-between bg-eggshell/40 shrink-0">
        <div class="flex items-center space-x-4">
            <div class="w-12 h-12 rounded-2xl bg-cerulean/10 text-cerulean flex items-center justify-center border border-cerulean/20">
                <i class="far fa-message text-lg"></i>
            </div>
            <div>
                <div class="flex items-center space-x-2">
                    <h3 class="text-3xl font-black text-denim tracking-tight">Solicitudes</h3>
                    <span class="px-2 py-0.5 bg-cerulean text-white rounded-md text-[9px] font-black shadow-md"><?= (int) ($pqrDrawerStats['abiertas'] ?? 0) ?></span>
                </div>
                <p class="text-[10px] font-bold text-denim/40 uppercase tracking-widest mt-1">Bandeja PQR Institucional</p>
            </div>
        </div>
        <button type="button" onclick="cerrarPqrsDrawer()" class="p-2.5 text-denim/30 hover:text-denim hover:bg-white transition-all rounded-xl shadow-sm">
            <i class="fas fa-times text-lg"></i>
        </button>
    </div>

    <div class="p-4 border-b border-denim/5 overflow-x-auto pqrs-scroll flex space-x-2 shrink-0 bg-white">
        <button type="button" class="pqr-filter-btn px-4 py-2.5 rounded-xl text-[9px] font-black uppercase tracking-widest whitespace-nowrap transition-all border bg-denim text-white border-denim shadow-md" data-filter="all">Todas</button>
        <button type="button" class="pqr-filter-btn px-4 py-2.5 rounded-xl text-[9px] font-black uppercase tracking-widest whitespace-nowrap transition-all border bg-eggshell/60 text-denim/60 border-transparent hover:bg-slate-200 hover:text-denim hover:border-denim/20" data-filter="Pendiente">Pendientes</button>
        <button type="button" class="pqr-filter-btn px-4 py-2.5 rounded-xl text-[9px] font-black uppercase tracking-widest whitespace-nowrap transition-all border bg-eggshell/60 text-denim/60 border-transparent hover:bg-slate-200 hover:text-denim hover:border-denim/20" data-filter="Resuelto">Respondidas</button>
        <button type="button" class="pqr-filter-btn px-4 py-2.5 rounded-xl text-[9px] font-black uppercase tracking-widest whitespace-nowrap transition-all border bg-eggshell/60 text-denim/60 border-transparent hover:bg-slate-200 hover:text-denim hover:border-denim/20" data-filter="Urgente">Urgentes</button>
        <button type="button" class="pqr-filter-btn px-4 py-2.5 rounded-xl text-[9px] font-black uppercase tracking-widest whitespace-nowrap transition-all border bg-eggshell/60 text-denim/60 border-transparent hover:bg-slate-200 hover:text-denim hover:border-denim/20" data-filter="Cerrado">Cerradas</button>
    </div>

    <div class="flex-1 overflow-y-auto p-6 space-y-4 pqrs-scroll bg-eggshell/20">
        <?php foreach ($pqrDrawerItems as $item): ?>
            <?php
                $estado = $item['estado'] ?? '';
                $prioridad = $item['prioridad'] ?? '';
                $nombre = trim(($item['primer_nombre'] ?? '') . ' ' . ($item['primer_apellido'] ?? ''));
                $fecha = !empty($item['fecha_creacion']) ? (new DateTime($item['fecha_creacion']))->format('d M Y') : '-';
                $badge = ($prioridad === 'Urgente' && $estado !== 'Resuelto' && $estado !== 'Cerrado') ? 'Urgente' : $estado;
                $filtroEstado = ($prioridad === 'Urgente' && $estado !== 'Resuelto' && $estado !== 'Cerrado') ? 'Urgente' : $estado;
                $jsonItem = htmlspecialchars(json_encode($item), ENT_QUOTES, 'UTF-8');
            ?>
            <article class="pqr-card bg-white p-6 rounded-[2rem] border border-denim/5 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all cursor-pointer" data-item="<?= $jsonItem ?>" data-filter-state="<?= htmlspecialchars($filtroEstado) ?>" data-filter-priority="<?= htmlspecialchars($prioridad) ?>">
                <div class="flex justify-between items-start mb-4">
                    <div class="flex items-center space-x-2">
                        <div class="w-1.5 h-1.5 rounded-full bg-cerulean"></div>
                        <span class="text-[10px] font-black uppercase tracking-widest text-denim/50"><?= htmlspecialchars($item['tipo'] ?? 'PQR') ?></span>
                    </div>
                    <span class="text-[9px] font-bold uppercase tracking-widest text-denim/40"><?= htmlspecialchars($fecha) ?></span>
                </div>

                <h4 class="text-3xl font-black text-denim mb-1"><?= htmlspecialchars($nombre) ?></h4>
                <p class="text-xs text-denim/60 line-clamp-2 leading-relaxed font-medium mb-5"><?= htmlspecialchars($item['mensaje'] ?? '') ?></p>

                <div class="flex justify-between items-center border-t border-denim/5 pt-4">
                    <span class="px-4 py-1.5 rounded-xl text-[9px] font-black uppercase tracking-[0.2em] border <?= pqrDrawerEstadoClass($estado, $prioridad) ?>">
                        <?= htmlspecialchars($badge) ?>
                    </span>
                    <span class="text-[10px] font-black text-denim/30 uppercase tracking-widest"><?= htmlspecialchars($item['codigo'] ?? '') ?></span>
                </div>
            </article>
        <?php endforeach; ?>

        <div id="pqr-empty" class="hidden text-center py-14 text-denim/40">
            <i class="far fa-message text-4xl mb-3"></i>
            <p class="text-xs font-black uppercase tracking-widest">No hay solicitudes en este filtro</p>
        </div>
    </div>
</aside>

<div id="pqrs-detail-overlay" class="hidden fixed inset-0 bg-denim/50 backdrop-blur-[3px] z-[110]" onclick="cerrarModalDetallePqrs()"></div>
<div id="pqrs-detail-modal" class="hidden fixed inset-0 z-[120] flex items-center justify-center p-4">
    <div class="bg-white rounded-[2rem] shadow-2xl w-full max-w-3xl max-h-[86vh] overflow-hidden border border-denim/10">
        <div class="bg-white border-b border-denim/10 px-8 py-6 flex items-center justify-between z-10">
            <h3 class="text-xl font-black text-denim uppercase tracking-wider">Gestion de Solicitud (PQR)</h3>
            <button type="button" onclick="cerrarModalDetallePqrs()" class="text-denim hover:text-cerulean p-2">
                <i class="fas fa-times text-2xl"></i>
            </button>
        </div>

        <div class="pqrs-scroll overflow-y-auto max-h-[calc(86vh-92px)] mr-2 pr-2">
        <div class="p-8 space-y-8">
            <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-5 border-b border-denim/10 pb-8">
                <div>
                    <h4 id="modal-pqrs-nombre" class="text-4xl font-black text-denim tracking-tight"></h4>
                    <p id="modal-pqrs-meta" class="text-[9px] font-black uppercase tracking-[0.2em] text-denim/40 mt-2"></p>
                    <p id="modal-pqrs-respondio" class="text-[10px] font-bold uppercase tracking-[0.16em] text-denim/45 mt-2 hidden"></p>
                </div>
                <div class="flex flex-col items-start md:items-end gap-3">
                    <span id="modal-pqrs-codigo" class="px-4 py-1.5 rounded-xl bg-eggshell text-denim/40 text-[12px] font-black uppercase tracking-[0.15em]"></span>
                    <span id="modal-pqrs-estado" class="px-4 py-1.5 rounded-xl text-[11px] font-black uppercase tracking-[0.2em] border"></span>
                </div>
            </div>

            <div class="bg-white border border-denim/10 rounded-[2rem] p-8 relative">
                <div id="modal-pqrs-tipo" class="absolute -top-4 left-8 px-5 py-2 bg-denim text-white rounded-full text-[9px] font-black uppercase tracking-[0.2em] shadow-lg"></div>
                <p id="modal-pqrs-mensaje" class="text-[17px] text-denim/80 leading-relaxed whitespace-pre-wrap"></p>
                <div id="modal-pqrs-mensaje-imagenes-wrap" class="mt-6 hidden">
                    <p class="text-[10px] font-black uppercase tracking-[0.2em] text-denim/45 mb-3">Adjuntos de la solicitud</p>
                    <div id="modal-pqrs-mensaje-imagenes" class="grid grid-cols-2 md:grid-cols-4 gap-3"></div>
                </div>
            </div>

            <form id="modal-pqrs-form" class="bg-eggshell/40 rounded-[2rem] border border-denim/10 p-8 space-y-6" enctype="multipart/form-data">
                <?= \App\Security\Csrf::field() ?>
                <input type="hidden" name="id_pqrs" id="modal-pqrs-id">
                <input type="hidden" name="accion" id="modal-pqrs-accion">

                <div>
                    <h5 class="text-[9px] font-black uppercase tracking-[0.25em] text-cerulean mb-4">Panel de Respuesta Oficial</h5>
                    <textarea name="respuesta" id="modal-pqrs-respuesta" rows="5" placeholder="Escriba su respuesta institucional aqui. Esta accion notificara al usuario y cambiara el estado del ticket..." class="w-full bg-white border border-denim/10 rounded-[1.5rem] px-5 py-4 text-sm font-medium text-denim outline-none focus:ring-2 focus:ring-cerulean/20 resize-none"></textarea>
                </div>

                <div>
                    <input type="file" id="modal-pqrs-imagen" name="respuesta_imagenes[]" accept="image/png,image/jpeg,image/webp" multiple class="hidden">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                        <div class="space-y-1">
                            <label for="modal-pqrs-imagen" class="inline-flex items-center gap-3 px-6 py-4 bg-white border border-denim/10 text-denim rounded-2xl text-[12px] font-black uppercase tracking-[0.15em] hover:bg-eggshell transition-all cursor-pointer">
                                <i class="fas fa-paperclip"></i>
                                <span>Adjuntar Archivo</span>
                            </label>
                            <p class="text-[11px] font-bold text-denim/50">Maximo 4 imagenes, hasta 5 MB cada una.</p>
                            <p id="modal-pqrs-imagen-nombre" class="text-xs font-bold text-denim/50"></p>
                        </div>
                        <div class="flex flex-col sm:flex-row gap-3 w-full md:w-auto">
                            <button type="button" onclick="enviarGestionPqrs('guardar_proceso')" class="w-full sm:w-auto px-8 py-4 bg-eggshell text-denim rounded-2xl text-[10px] font-black uppercase tracking-[0.15em] border border-denim/10 hover:brightness-95 transition-all">
                                Guardar en Proceso
                            </button>
                            <button type="button" onclick="enviarGestionPqrs('responder_cerrar')" class="w-full sm:w-auto px-10 py-4 bg-denim text-white rounded-2xl text-[10px] font-black uppercase tracking-[0.15em] shadow-xl hover:scale-[1.01] transition-all">
                                Responder y Cerrar
                            </button>
                        </div>
                    </div>
                    <div id="modal-pqrs-imagenes-list" class="mt-4 grid grid-cols-2 md:grid-cols-4 gap-3"></div>
                </div>

                <div id="modal-pqrs-msg" class="hidden text-sm font-bold px-4 py-3 rounded-xl"></div>
            </form>
        </div>
        </div>
    </div>
</div>

<div id="pqrs-image-zoom-overlay" class="hidden fixed inset-0 bg-denim/80 backdrop-blur-[2px] z-[130] flex items-center justify-center p-4" onclick="cerrarZoomImagenPqrs()">
    <div class="relative max-w-5xl max-h-[90vh] w-full flex items-center justify-center">
        <button type="button" onclick="cerrarZoomImagenPqrs()" class="absolute top-2 right-2 w-10 h-10 rounded-full bg-white/90 text-denim shadow-lg">
            <i class="fas fa-times"></i>
        </button>
        <img id="pqrs-image-zoom-img" src="" alt="Imagen ampliada" class="max-w-full max-h-[86vh] object-contain rounded-xl shadow-2xl border border-white/20">
    </div>
</div>

<script>
const PQRS_MAX_IMAGENES = 4;
const PQRS_MAX_MB = 5;
let pqrExistingImages = [];
let pqrRemovedImages = [];
let pqrSelectedFiles = [];

function normalizarImagenesDesdeItem(item) {
    if (Array.isArray(item.respuesta_imagenes)) {
        return item.respuesta_imagenes.filter(Boolean);
    }
    if (typeof item.respuesta_imagen === 'string' && item.respuesta_imagen.trim() !== '') {
        const raw = item.respuesta_imagen.trim();
        try {
            const parsed = JSON.parse(raw);
            if (Array.isArray(parsed)) {
                return parsed.filter(Boolean);
            }
        } catch (e) {}
        return [raw];
    }
    return [];
}

function normalizarImagenesMensajeDesdeItem(item) {
    if (Array.isArray(item.mensaje_imagenes)) {
        return item.mensaje_imagenes.filter(Boolean);
    }
    if (typeof item.mensaje_imagen === 'string' && item.mensaje_imagen.trim() !== '') {
        const raw = item.mensaje_imagen.trim();
        try {
            const parsed = JSON.parse(raw);
            if (Array.isArray(parsed)) {
                return parsed.filter(Boolean);
            }
        } catch (e) {}
        return [raw];
    }
    return [];
}

function renderImagenesPqrs() {
    const cont = document.getElementById('modal-pqrs-imagenes-list');
    if (!cont) return;
    cont.innerHTML = '';

    const existentes = pqrExistingImages.filter(img => !pqrRemovedImages.includes(img));
    existentes.forEach((img) => {
        const card = document.createElement('div');
        card.className = 'relative group rounded-xl overflow-hidden border border-denim/10 bg-white';
        card.innerHTML = `
            <img src="${img}" alt="Imagen respuesta" class="w-full h-24 object-cover cursor-zoom-in">
            <button type="button" class="absolute top-1 right-1 w-6 h-6 rounded-full bg-red-500 text-white text-xs hidden group-hover:flex items-center justify-center" title="Eliminar imagen">✕</button>
        `;
        card.querySelector('img')?.addEventListener('click', () => abrirZoomImagenPqrs(img));
        card.querySelector('button')?.addEventListener('click', () => {
            if (!pqrRemovedImages.includes(img)) {
                pqrRemovedImages.push(img);
            }
            renderImagenesPqrs();
        });
        cont.appendChild(card);
    });

    pqrSelectedFiles.forEach((file, idx) => {
        const url = URL.createObjectURL(file);
        const card = document.createElement('div');
        card.className = 'relative group rounded-xl overflow-hidden border border-denim/10 bg-white';
        card.innerHTML = `
            <img src="${url}" alt="Nueva imagen" class="w-full h-24 object-cover cursor-zoom-in">
            <button type="button" class="absolute top-1 right-1 w-6 h-6 rounded-full bg-red-500 text-white text-xs hidden group-hover:flex items-center justify-center" title="Quitar imagen">✕</button>
        `;
        card.querySelector('img')?.addEventListener('click', () => abrirZoomImagenPqrs(url));
        card.querySelector('button')?.addEventListener('click', () => {
            pqrSelectedFiles.splice(idx, 1);
            renderImagenesPqrs();
        });
        cont.appendChild(card);
    });

    const label = document.getElementById('modal-pqrs-imagen-nombre');
    if (label) {
        const total = existentes.length + pqrSelectedFiles.length;
        label.textContent = total > 0 ? `Imagenes seleccionadas: ${total}/${PQRS_MAX_IMAGENES}` : '';
    }
}

function abrirPqrsDrawer() {
    document.getElementById('pqrs-overlay')?.classList.remove('hidden');
    document.getElementById('pqrs-drawer')?.classList.remove('translate-x-full');
    document.body.classList.add('overflow-hidden');
}

function cerrarPqrsDrawer() {
    document.getElementById('pqrs-overlay')?.classList.add('hidden');
    document.getElementById('pqrs-drawer')?.classList.add('translate-x-full');
    document.body.classList.remove('overflow-hidden');
}

function abrirModalDetallePqrs(item) {
    const prioridadUrgenteActiva = item.prioridad === 'Urgente' && item.estado !== 'Resuelto' && item.estado !== 'Cerrado';
    const estadoVisible = prioridadUrgenteActiva ? 'Urgente' : (item.estado || 'Pendiente');

    document.getElementById('modal-pqrs-id').value = item.id_pqrs || '';
    document.getElementById('modal-pqrs-nombre').textContent = `${item.primer_nombre || ''} ${item.primer_apellido || ''}`.trim();
    document.getElementById('modal-pqrs-meta').textContent = `${item.rol_nombre || 'Sin rol'} | ${formatearFechaPqrs(item.fecha_creacion)}`;
    document.getElementById('modal-pqrs-codigo').textContent = item.codigo || '';
    document.getElementById('modal-pqrs-tipo').textContent = `${item.tipo || 'PQR'}${item.categoria ? ' - ' + item.categoria : ''}`;
    document.getElementById('modal-pqrs-mensaje').textContent = item.mensaje || '';
    document.getElementById('modal-pqrs-respuesta').value = item.respuesta || '';
    document.getElementById('modal-pqrs-accion').value = '';
    document.getElementById('modal-pqrs-imagen').value = '';
    document.getElementById('modal-pqrs-imagen-nombre').textContent = '';
    pqrExistingImages = normalizarImagenesDesdeItem(item);
    pqrRemovedImages = [];
    pqrSelectedFiles = [];

    const estadoEl = document.getElementById('modal-pqrs-estado');
    estadoEl.textContent = estadoVisible;
    estadoEl.className = 'px-4 py-1.5 rounded-xl text-[13px] font-black uppercase tracking-[0.2em] border ' + claseEstadoModal(item.estado, item.prioridad);
    const respondio = document.getElementById('modal-pqrs-respondio');
    const respondioNombre = (item.respondido_por_nombre || '').trim();
    if (respondio) {
        if (respondioNombre) {
            respondio.textContent = `Respondio: ${respondioNombre}`;
            respondio.classList.remove('hidden');
        } else {
            respondio.textContent = '';
            respondio.classList.add('hidden');
        }
    }
    renderImagenesPqrs();
    renderImagenesMensajePqrs(normalizarImagenesMensajeDesdeItem(item));

    const msg = document.getElementById('modal-pqrs-msg');
    msg.classList.add('hidden');

    document.getElementById('pqrs-detail-overlay').classList.remove('hidden');
    document.getElementById('pqrs-detail-modal').classList.remove('hidden');
}

function renderImagenesMensajePqrs(imagenes) {
    const wrap = document.getElementById('modal-pqrs-mensaje-imagenes-wrap');
    const cont = document.getElementById('modal-pqrs-mensaje-imagenes');
    if (!wrap || !cont) return;
    cont.innerHTML = '';

    if (!Array.isArray(imagenes) || imagenes.length === 0) {
        wrap.classList.add('hidden');
        return;
    }

    imagenes.forEach((img) => {
        const card = document.createElement('div');
        card.className = 'rounded-xl overflow-hidden border border-denim/10 bg-white';
        card.innerHTML = `<img src="${img}" alt="Adjunto solicitud" class="w-full h-24 object-cover cursor-zoom-in">`;
        card.querySelector('img')?.addEventListener('click', () => abrirZoomImagenPqrs(img));
        cont.appendChild(card);
    });
    wrap.classList.remove('hidden');
}

function cerrarModalDetallePqrs() {
    document.getElementById('pqrs-detail-overlay').classList.add('hidden');
    document.getElementById('pqrs-detail-modal').classList.add('hidden');
    cerrarZoomImagenPqrs();
}

function abrirZoomImagenPqrs(src) {
    const img = document.getElementById('pqrs-image-zoom-img');
    const overlay = document.getElementById('pqrs-image-zoom-overlay');
    if (!img || !overlay) return;
    img.src = src || '';
    overlay.classList.remove('hidden');
}

function cerrarZoomImagenPqrs() {
    const img = document.getElementById('pqrs-image-zoom-img');
    const overlay = document.getElementById('pqrs-image-zoom-overlay');
    if (img) img.src = '';
    overlay?.classList.add('hidden');
}

function claseEstadoModal(estado, prioridad) {
    if (prioridad === 'Urgente' && estado !== 'Resuelto' && estado !== 'Cerrado') {
        return 'bg-red-500 text-white border-red-600';
    }
    if (estado === 'Resuelto') {
        return 'bg-keylime text-denim border-keylime/80';
    }
    if (estado === 'En proceso') {
        return 'bg-cerulean text-white border-cerulean/80';
    }
    if (estado === 'Cerrado') {
        return 'bg-gray-300 text-gray-700 border-gray-400';
    }
    return 'bg-white text-denim border-denim/20';
}

function formatearFechaPqrs(fechaRaw) {
    if (!fechaRaw) return '-';
    const fecha = new Date(fechaRaw.replace(' ', 'T'));
    if (isNaN(fecha.getTime())) return fechaRaw;
    const meses = ['ENE','FEB','MAR','ABR','MAY','JUN','JUL','AGO','SEP','OCT','NOV','DIC'];
    const dd = String(fecha.getDate()).padStart(2, '0');
    return `${dd} ${meses[fecha.getMonth()]} ${fecha.getFullYear()}`;
}

async function enviarGestionPqrs(accion) {
    const form = document.getElementById('modal-pqrs-form');
    const msg = document.getElementById('modal-pqrs-msg');
    const respuesta = document.getElementById('modal-pqrs-respuesta').value.trim();

    if ((accion === 'responder_cerrar' || accion === 'marcar_resuelto') && !respuesta) {
        msg.className = 'text-sm font-bold px-4 py-3 rounded-xl bg-red-50 text-red-600 border border-red-200';
        msg.textContent = 'Debe escribir una respuesta para cerrar o resolver la solicitud';
        msg.classList.remove('hidden');
        return;
    }

    document.getElementById('modal-pqrs-accion').value = accion;
    const data = new FormData(form);
    data.delete('respuesta_imagenes[]');
    pqrSelectedFiles.forEach((file) => data.append('respuesta_imagenes[]', file));
    data.append('eliminar_imagenes', JSON.stringify(pqrRemovedImages));
    data.append('_ajax', '1');

    try {
        const res = await fetch('/pqrs/gestionar', {
            method: 'POST',
            body: data,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        });
        const responseText = await res.text();
        let json = null;
        try {
            json = JSON.parse(responseText);
        } catch (e) {
            json = { success: false, message: 'Respuesta invalida del servidor' };
        }
        if (!json.success) {
            msg.className = 'text-sm font-bold px-4 py-3 rounded-xl bg-red-50 text-red-600 border border-red-200';
            msg.textContent = json.message || 'No fue posible actualizar la solicitud';
            msg.classList.remove('hidden');
            return;
        }

        msg.className = 'text-sm font-bold px-4 py-3 rounded-xl bg-green-50 text-green-600 border border-green-200';
        msg.textContent = json.message || 'Solicitud actualizada correctamente';
        msg.classList.remove('hidden');

        if (Array.isArray(json.imagenes)) {
            pqrExistingImages = json.imagenes;
            pqrRemovedImages = [];
            pqrSelectedFiles = [];
            renderImagenesPqrs();
        }

        setTimeout(() => {
            location.reload();
        }, 700);
    } catch (e) {
        msg.className = 'text-sm font-bold px-4 py-3 rounded-xl bg-red-50 text-red-600 border border-red-200';
        msg.textContent = 'Error de conexion al procesar la solicitud';
        msg.classList.remove('hidden');
    }
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        cerrarModalDetallePqrs();
        cerrarPqrsDrawer();
    }
});

document.querySelectorAll('.pqr-card').forEach(function(card) {
    card.addEventListener('click', function() {
        const itemRaw = this.getAttribute('data-item');
        if (!itemRaw) return;
        try {
            abrirModalDetallePqrs(JSON.parse(itemRaw));
        } catch (e) {
        }
    });
});

document.querySelectorAll('.pqr-filter-btn').forEach(function(btn) {
    btn.addEventListener('click', function() {
        const filter = this.getAttribute('data-filter');
        document.querySelectorAll('.pqr-filter-btn').forEach(function(item) {
            item.className = 'pqr-filter-btn px-4 py-2.5 rounded-xl text-[9px] font-black uppercase tracking-widest whitespace-nowrap transition-all border bg-eggshell/60 text-denim/60 border-transparent hover:bg-slate-200 hover:text-denim hover:border-denim/20';
        });
        this.className = 'pqr-filter-btn px-4 py-2.5 rounded-xl text-[9px] font-black uppercase tracking-widest whitespace-nowrap transition-all border bg-denim text-white border-denim shadow-md';

        let visibles = 0;
        document.querySelectorAll('.pqr-card').forEach(function(card) {
            const state = card.getAttribute('data-filter-state');
            const priority = card.getAttribute('data-filter-priority');
            const show = filter === 'all'
                || state === filter
                || (filter === 'Urgente' && priority === 'Urgente' && state !== 'Resuelto' && state !== 'Cerrado');

            card.style.display = show ? '' : 'none';
            if (show) visibles++;
        });

        const empty = document.getElementById('pqr-empty');
        if (empty) {
            empty.classList.toggle('hidden', visibles > 0);
        }
    });
});

document.getElementById('modal-pqrs-imagen')?.addEventListener('change', function() {
    const label = document.getElementById('modal-pqrs-imagen-nombre');
    const msg = document.getElementById('modal-pqrs-msg');
    if (!label) return;
    if (this.files && this.files.length > 0) {
        const existentes = pqrExistingImages.filter(img => !pqrRemovedImages.includes(img)).length;
        const disponibles = PQRS_MAX_IMAGENES - existentes - pqrSelectedFiles.length;
        if (disponibles <= 0) {
            msg.className = 'text-sm font-bold px-4 py-3 rounded-xl bg-red-50 text-red-600 border border-red-200';
            msg.textContent = `Maximo ${PQRS_MAX_IMAGENES} imagenes por respuesta`;
            msg.classList.remove('hidden');
            this.value = '';
            return;
        }

        let agregadas = 0;
        for (const file of this.files) {
            if (agregadas >= disponibles) break;
            const ext = (file.name.split('.').pop() || '').toLowerCase();
            if (!['jpg', 'jpeg', 'png', 'webp'].includes(ext)) {
                msg.className = 'text-sm font-bold px-4 py-3 rounded-xl bg-red-50 text-red-600 border border-red-200';
                msg.textContent = 'Formato no permitido. Use JPG, JPEG, PNG o WEBP';
                msg.classList.remove('hidden');
                continue;
            }
            const maxBytes = PQRS_MAX_MB * 1024 * 1024;
            if (file.size > maxBytes) {
                msg.className = 'text-sm font-bold px-4 py-3 rounded-xl bg-red-50 text-red-600 border border-red-200';
                msg.textContent = `Cada imagen debe pesar maximo ${PQRS_MAX_MB} MB`;
                msg.classList.remove('hidden');
                continue;
            }
            pqrSelectedFiles.push(file);
            agregadas++;
        }
        this.value = '';
        renderImagenesPqrs();
    }
});
</script>


