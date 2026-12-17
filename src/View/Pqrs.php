<?php
$modulo = "PQRS y Solicitudes";

function pqrEstadoClasses($estado, $prioridad)
{
    if ($prioridad === 'Urgente' && $estado !== 'Resuelto' && $estado !== 'Cerrado') {
        return 'bg-red-500 text-white border-red-600 shadow-sm';
    }

    switch ($estado) {
        case 'Resuelto':
            return 'bg-keylime text-denim border-keylime/80 shadow-sm';
        case 'En proceso':
            return 'bg-cerulean text-white border-cerulean/80 shadow-sm';
        case 'Cerrado':
            return 'bg-gray-300 text-gray-700 border-gray-400 shadow-sm';
        default:
            return 'bg-white text-denim border-denim/20 shadow-sm';
    }
}

function pqrFecha($fecha)
{
    if (!$fecha) {
        return '-';
    }
    $dt = new DateTime($fecha);
    return $dt->format('d M Y');
}

function pqrNombreSolicitante($item)
{
    return trim(($item['primer_nombre'] ?? '') . ' ' . ($item['primer_apellido'] ?? ''));
}
?>

<div class="space-y-8 animate-in fade-in slide-in-from-bottom-6 duration-700">
    <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6">
        <div>
            <div class="flex items-center space-x-4 mb-2">
                <div class="w-12 h-12 rounded-2xl bg-denim text-keylime flex items-center justify-center shadow-xl shadow-denim/20">
                    <i class="far fa-message text-2xl"></i>
                </div>
                <h1 class="text-4xl font-black text-denim tracking-tight"><?= $modulo ?></h1>
            </div>
            <p class="text-xs font-bold text-denim/40 uppercase tracking-widest mt-1 ml-1">Bandeja institucional para peticiones, quejas, reclamos y sugerencias</p>
        </div>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-6 gap-3">
        <div class="bg-white rounded-2xl border border-denim/5 p-4">
            <p class="text-[9px] font-black text-denim/40 uppercase tracking-widest">Total</p>
            <p class="text-2xl font-black text-denim mt-1"><?= (int) ($stats['total'] ?? 0) ?></p>
        </div>
        <div class="bg-white rounded-2xl border border-denim/5 p-4">
            <p class="text-[9px] font-black text-denim/40 uppercase tracking-widest">Pendientes</p>
            <p class="text-2xl font-black text-denim mt-1"><?= (int) ($stats['pendientes'] ?? 0) ?></p>
        </div>
        <div class="bg-white rounded-2xl border border-denim/5 p-4">
            <p class="text-[9px] font-black text-denim/40 uppercase tracking-widest">En proceso</p>
            <p class="text-2xl font-black text-denim mt-1"><?= (int) ($stats['en_proceso'] ?? 0) ?></p>
        </div>
        <div class="bg-white rounded-2xl border border-denim/5 p-4">
            <p class="text-[9px] font-black text-denim/40 uppercase tracking-widest">Urgentes</p>
            <p class="text-2xl font-black text-red-500 mt-1"><?= (int) ($stats['urgentes'] ?? 0) ?></p>
        </div>
        <div class="bg-white rounded-2xl border border-denim/5 p-4">
            <p class="text-[9px] font-black text-denim/40 uppercase tracking-widest">Resueltas</p>
            <p class="text-2xl font-black text-denim mt-1"><?= (int) ($stats['resueltas'] ?? 0) ?></p>
        </div>
        <div class="bg-white rounded-2xl border border-denim/5 p-4">
            <p class="text-[9px] font-black text-denim/40 uppercase tracking-widest">Cerradas</p>
            <p class="text-2xl font-black text-denim mt-1"><?= (int) ($stats['cerradas'] ?? 0) ?></p>
        </div>
    </div>

    <div class="bg-white rounded-[2.5rem] border border-denim/5 shadow-sm p-6 lg:p-8 space-y-6">
        <div class="flex flex-wrap gap-2">
            <?php
            $filtros = [
                'all' => ['Todas', (int) ($stats['total'] ?? 0)],
                'pending' => ['Pendientes', (int) ($stats['pendientes'] ?? 0)],
                'in_progress' => ['En proceso', (int) ($stats['en_proceso'] ?? 0)],
                'resolved' => ['Respondidas', (int) ($stats['resueltas'] ?? 0)],
                'urgent' => ['Urgentes', (int) ($stats['urgentes'] ?? 0)],
                'closed' => ['Cerradas', (int) ($stats['cerradas'] ?? 0)],
            ];
            foreach ($filtros as $id => $def):
                $activo = $filtro === $id;
            ?>
                <a href="/pqrs?filtro=<?= urlencode($id) ?>"
                   class="px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest border transition-all <?= $activo ? 'bg-denim text-white border-denim shadow-md' : 'bg-eggshell/60 text-denim/60 border-transparent hover:bg-eggshell' ?>">
                    <?= $def[0] ?> (<?= $def[1] ?>)
                </a>
            <?php endforeach; ?>
        </div>

        <div class="space-y-4">
            <?php foreach ($solicitudes as $item): ?>
                <?php $jsonItem = htmlspecialchars(json_encode($item), ENT_QUOTES, 'UTF-8'); ?>
                <div class="bg-eggshell/20 rounded-[2rem] border border-denim/5 p-6 hover:shadow-xl transition-all">
                    <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">
                        <div class="space-y-2 min-w-0">
                            <div class="flex items-center gap-2">
                                <span class="text-[10px] font-black uppercase tracking-widest text-denim/40"><?= htmlspecialchars($item['tipo']) ?></span>
                                <span class="text-denim/20">|</span>
                                <span class="text-[10px] font-black uppercase tracking-widest text-denim/40"><?= htmlspecialchars($item['codigo']) ?></span>
                                <span class="text-denim/20">|</span>
                                <span class="text-[10px] font-black uppercase tracking-widest text-denim/40"><?= pqrFecha($item['fecha_creacion']) ?></span>
                            </div>
                            <h3 class="text-xl font-black text-denim tracking-tight"><?= htmlspecialchars(pqrNombreSolicitante($item)) ?></h3>
                            <p class="text-[11px] font-bold uppercase tracking-widest text-denim/40"><?= htmlspecialchars($item['rol_nombre'] ?? 'Sin rol') ?> | <?= htmlspecialchars($item['categoria'] ?? 'General') ?></p>
                            <p class="text-sm text-denim/60 leading-relaxed line-clamp-3"><?= htmlspecialchars($item['mensaje']) ?></p>
                        </div>
                        <div class="flex flex-col items-start md:items-end gap-3">
                            <span class="px-4 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-[0.2em] border <?= pqrEstadoClasses($item['estado'], $item['prioridad']) ?>">
                                <?= ($item['prioridad'] === 'Urgente' && $item['estado'] !== 'Resuelto' && $item['estado'] !== 'Cerrado') ? 'Urgente' : htmlspecialchars($item['estado']) ?>
                            </span>
                            <button type="button"
                                    onclick="abrirModalPqrs('<?= $jsonItem ?>')"
                                    class="px-5 py-2.5 bg-denim text-white rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-cerulean transition-all">
                                Gestionar
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>

            <?php if (empty($solicitudes)): ?>
                <div class="text-center py-16">
                    <div class="w-24 h-24 rounded-full bg-eggshell flex items-center justify-center mx-auto mb-4">
                        <i class="far fa-message text-4xl text-denim/20"></i>
                    </div>
                    <h3 class="text-xl font-black text-denim/40">No hay solicitudes en esta vista</h3>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<div id="modalPqrs" class="hidden fixed inset-0 z-[999] flex items-start pt-10 justify-center bg-denim/20 backdrop-blur-[2px] p-4">
    <div class="bg-white rounded-[3rem] shadow-2xl w-full max-w-3xl p-8 lg:p-12 relative animate-in zoom-in duration-300 max-h-[90vh] overflow-y-auto">
        <button onclick="cerrarModalPqrs()" class="absolute top-8 right-8 text-denim/20 hover:text-denim">
            <i class="fas fa-times text-xl"></i>
        </button>

        <div class="space-y-1 mb-6">
            <h2 class="text-2xl font-black text-denim">Gestion de Solicitud (PQR)</h2>
            <p id="pqr-subtitle" class="text-[10px] font-bold text-denim/40 uppercase tracking-widest"></p>
        </div>

        <div class="bg-eggshell/30 rounded-2xl p-6 border border-denim/5 mb-6">
            <p class="text-[10px] font-black uppercase tracking-widest text-denim/30 mb-2">Detalle</p>
            <p id="pqr-mensaje" class="text-sm text-denim/70 leading-relaxed whitespace-pre-wrap"></p>
        </div>

        <form action="/pqrs/gestionar" method="POST" class="space-y-6">
            <?= \App\Security\Csrf::field() ?>
            <input type="hidden" name="id_pqrs" id="pqr-id">

            <div class="space-y-1.5">
                <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Respuesta</label>
                <textarea name="respuesta" id="pqr-respuesta" rows="5"
                          class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-medium text-denim focus:ring-2 focus:ring-cerulean/30 outline-none transition-all"
                          placeholder="Escriba la respuesta institucional..."></textarea>
            </div>

            <div class="flex flex-col sm:flex-row justify-end gap-3 pt-4 border-t border-denim/10">
                <button type="button" onclick="cerrarModalPqrs()"
                        class="px-6 py-3 bg-eggshell text-denim font-black rounded-lg text-[10px] uppercase tracking-widest hover:bg-denim/5 transition-all">
                    Cancelar
                </button>
                <button type="submit" name="accion" value="guardar_proceso"
                        class="px-8 py-3 bg-white border border-denim/10 text-denim rounded-lg text-[10px] font-black uppercase tracking-widest hover:bg-eggshell transition-all">
                    Guardar en Proceso
                </button>
                <button type="submit" name="accion" value="responder_cerrar"
                        class="px-10 py-3 bg-denim text-white rounded-lg text-[10px] font-black uppercase tracking-widest shadow-xl hover:scale-[1.02] active:scale-95 transition-all">
                    Responder y Cerrar
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function abrirModalPqrs(itemJsonEscaped) {
    const item = JSON.parse(itemJsonEscaped);
    document.getElementById('pqr-id').value = item.id_pqrs || '';
    document.getElementById('pqr-subtitle').textContent =
        `${item.codigo || ''} | ${item.tipo || ''} | ${item.estado || ''} | ${item.prioridad || ''}`;
    document.getElementById('pqr-mensaje').textContent = item.mensaje || '';
    document.getElementById('pqr-respuesta').value = item.respuesta || '';
    document.getElementById('modalPqrs').classList.remove('hidden');
}

function cerrarModalPqrs() {
    document.getElementById('modalPqrs').classList.add('hidden');
}

document.addEventListener('DOMContentLoaded', function() {
    const params = new URLSearchParams(window.location.search);
    const erroresPqrs = {
        '1': 'No fue posible actualizar la solicitud',
        '2': 'Debe escribir una respuesta para cerrar o resolver la solicitud',
        '3': 'No fue posible subir una de las imagenes',
        '4': 'Formato de imagen no permitido',
        '5': 'No fue posible preparar el almacenamiento de la imagen',
        '6': 'Archivo de imagen no valido',
        '7': 'No fue posible guardar una de las imagenes',
        '8': 'Maximo 4 imagenes por solicitud',
        '9': 'Cada imagen debe pesar maximo 5 MB',
    };

    if (params.get('ok') === '1') {
        appAlert({ icon: 'success', title: 'PQRS actualizada', text: 'Solicitud actualizada correctamente' });
        window.history.replaceState({}, document.title, '/pqrs');
    } else if (params.get('error')) {
        const codigo = params.get('error');
        appAlert({
            icon: codigo === '2' ? 'warning' : 'error',
            title: codigo === '2' ? 'Respuesta requerida' : 'Error',
            text: erroresPqrs[codigo] || 'No fue posible actualizar la solicitud'
        });
        window.history.replaceState({}, document.title, '/pqrs');
    }
});
</script>
