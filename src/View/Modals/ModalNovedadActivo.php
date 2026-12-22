<?php
/**
 * Modal para registrar una novedad de un activo fisico desde el listado.
 * Se incluye desde InventarioFisico.php.
 */
?>
<div id="modalRegistrarNovedad" class="hidden fixed inset-0 z-[999] flex items-center justify-center bg-denim/30 backdrop-blur-sm p-4">
    <div class="ui-modal bg-white rounded-[2rem] shadow-2xl w-full max-w-xl max-h-[92vh] overflow-hidden p-6 lg:p-10 relative">
        <button type="button" onclick="cerrarModalNovedad()" class="absolute top-6 right-6 text-denim/30 hover:text-denim" aria-label="Cerrar ventana">
            <i class="fas fa-times text-xl"></i>
        </button>
        <div class="modal-scrollbar overflow-y-auto max-h-[calc(92vh-4rem)] pr-2">
            <div class="flex items-center gap-3 mb-1 pr-10">
                <div class="w-10 h-10 rounded-xl bg-sky-50 text-sky-700 border border-sky-200 flex items-center justify-center shrink-0">
                    <i class="fas fa-triangle-exclamation"></i>
                </div>
                <h2 class="text-2xl font-black text-denim">Registrar Novedad</h2>
            </div>
            <p id="novedad-activo-subtitulo" class="text-[10px] font-bold text-denim/40 uppercase tracking-widest mb-6"></p>

            <form action="/inventario/fisico/novedad" method="POST" class="space-y-5">
                <?= \App\Security\Csrf::field() ?>
                <input type="hidden" name="id_activo" id="novedad-id-activo">

                <div class="space-y-1.5">
                    <label for="novedad-descripcion" class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Descripción de la novedad *</label>
                    <textarea required name="descripcion" id="novedad-descripcion" rows="4" maxlength="1000"
                              placeholder="Describe la novedad detectada en el activo..."
                              class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30 outline-none"></textarea>
                    <p class="text-[9px] text-denim/50 ml-1">Máximo 1000 caracteres.</p>
                </div>

                <label class="flex items-start gap-3 rounded-xl bg-eggshell/40 border border-denim/10 p-4 cursor-pointer">
                    <input type="checkbox" name="requiere_revision" id="novedad-requiere-revision" value="1"
                           class="mt-0.5 w-4 h-4 rounded border-denim/30 text-denim focus:ring-cerulean/30">
                    <span>
                        <span class="block text-[10px] font-black text-denim uppercase tracking-widest">Requiere revisión</span>
                        <span class="block text-[11px] font-bold text-denim/55 leading-relaxed mt-1">
                            Si se marca, se generará una alerta crítica para los administradores hasta que sea revisada.
                        </span>
                    </span>
                </label>

                <div class="flex justify-end space-x-3 pt-4 border-t border-denim/10 ui-modal-footer">
                    <button type="button" onclick="cerrarModalNovedad()" class="ui-btn ui-btn-secondary">Cancelar</button>
                    <button type="submit" class="ui-btn ui-btn-primary">
                        <i class="fas fa-clipboard-list mr-2"></i>Registrar novedad
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function abrirModalNovedad(id) {
    const activo = (typeof MAPA_ACTIVOS !== 'undefined' && MAPA_ACTIVOS[id]) ? MAPA_ACTIVOS[id] : null;
    const modal = document.getElementById('modalRegistrarNovedad');
    if (!modal) return;

    document.getElementById('novedad-id-activo').value = id;
    document.getElementById('novedad-activo-subtitulo').textContent = activo
        ? (activo.nombre_activo || 'Activo') + ' · ' + (activo.codigo || 'Sin código')
        : 'Activo #' + id;
    document.getElementById('novedad-descripcion').value = '';
    document.getElementById('novedad-requiere-revision').checked = false;
    modal.classList.remove('hidden');
}

function cerrarModalNovedad() {
    const modal = document.getElementById('modalRegistrarNovedad');
    if (modal) modal.classList.add('hidden');
}
</script>
