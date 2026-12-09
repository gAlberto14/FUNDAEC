<?php
/**
 * Modales de edicion (P2-03) y traslado (P2-04).
 * Se incluye desde InventarioFisico.php, donde ya existen $inventario_fisico,
 * $sedes, $municipios, $zonas, $pisos, $areas y $estados.
 */
$camposMapa = [
    'id', 'nombre_activo', 'codigo', 'serial', 'estado', 'valor_unitario', 'vida_util_anos',
    'observaciones', 'motivo_cambio', 'id_sede', 'id_municipio', 'id_piso', 'id_area', 'id_zona',
    'sede_nombre', 'municipio_nombre', 'piso_nombre', 'area_nombre', 'zona_nombre',
];
$mapaActivos = [];
foreach ($inventario_fisico as $f) {
    $mapaActivos[(int) $f['id']] = array_intersect_key($f, array_flip($camposMapa));
}
$etiquetasEstadoEdicion = [1 => 'Stock', 6 => 'En Uso', 3 => 'En Mantenimiento', 7 => 'Dado de Baja'];
$eh = static fn($v) => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$claseCampo = 'w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30 outline-none';
$claseLabel = 'text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1';
?>

<!-- ============ EDITAR ACTIVO ============ -->
<div id="modalEditarActivo" class="hidden fixed inset-0 z-[999] flex items-center justify-center bg-denim/30 backdrop-blur-sm p-4">
    <div class="bg-white rounded-[2rem] shadow-2xl w-full max-w-2xl max-h-[92vh] overflow-hidden p-6 lg:p-10 relative">
        <button type="button" onclick="cerrarModalEditarActivo()" class="absolute top-6 right-6 text-denim/30 hover:text-denim"><i class="fas fa-times text-xl"></i></button>
        <div class="modal-scrollbar overflow-y-auto max-h-[calc(92vh-4rem)] pr-2">
            <h2 class="text-2xl font-black text-denim mb-1">Editar Activo</h2>
            <p id="editar-activo-subtitulo" class="text-[10px] font-bold text-denim/40 uppercase tracking-widest mb-6"></p>

            <form action="/inventario/fisico/actualizar" method="POST" enctype="multipart/form-data" class="space-y-5">
                <?= \App\Security\Csrf::field() ?>
                <input type="hidden" name="id_activo" id="editar-id">

                <div class="space-y-1.5">
                    <label class="<?= $claseLabel ?>">Nombre del activo *</label>
                    <input required name="nombre_activo" id="editar-nombre" type="text" class="<?= $claseCampo ?>">
                </div>

                <div class="space-y-1.5">
                    <label class="<?= $claseLabel ?>">Serial *</label>
                    <input required name="serial" id="editar-serial" type="text" maxlength="100" class="<?= $claseCampo ?>">
                    <p class="text-[9px] text-denim/50 ml-1">El código del activo no cambia para no invalidar las etiquetas QR ya impresas.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div class="space-y-1.5">
                        <label class="<?= $claseLabel ?>">Valor unitario</label>
                        <input name="valor_unitario" id="editar-valor" type="number" step="0.01" min="0" class="<?= $claseCampo ?>">
                    </div>
                    <div class="space-y-1.5">
                        <label class="<?= $claseLabel ?>">Vida útil (años)</label>
                        <input name="vida_util_anos" id="editar-vida" type="number" min="1" max="50" class="<?= $claseCampo ?>">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div class="space-y-1.5">
                        <label class="<?= $claseLabel ?>">Estado actual</label>
                        <select name="estado" id="editar-estado" class="<?= $claseCampo ?>">
                            <?php foreach (($estadosEdicion ?? $estados) as $est): ?>
                                <option value="<?= (int) $est['id'] ?>"><?= $eh($etiquetasEstadoEdicion[(int) $est['id']] ?? $est['nombre']) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <input type="hidden" name="estado" id="editar-estado-hidden" value="" disabled>
                        <p id="editar-estado-bloqueado" class="hidden text-[9px] text-amber-600 font-bold ml-1">
                            El activo está en préstamo o alquiler: su estado se gestiona desde esos módulos.
                        </p>
                    </div>
                    <div class="space-y-1.5">
                        <label class="<?= $claseLabel ?>">Motivo del cambio <span id="editar-motivo-req" class="hidden">*</span></label>
                        <input name="motivo_cambio" id="editar-motivo" type="text" maxlength="255" placeholder="Obligatorio si cambia el estado" class="<?= $claseCampo ?>">
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label class="<?= $claseLabel ?>">Observaciones</label>
                    <textarea name="observaciones" id="editar-observaciones" rows="3" class="<?= $claseCampo ?>"></textarea>
                </div>

                <div class="space-y-1.5">
                    <label class="<?= $claseLabel ?>">Reemplazar fotografía</label>
                    <input name="foto" type="file" accept="image/jpeg,image/png,image/webp" class="<?= $claseCampo ?>">
                </div>

                <p class="text-[10px] font-bold text-denim/50 bg-eggshell/40 border border-dashed border-denim/20 rounded-xl p-3">
                    La ubicación no se edita aquí: use <strong>Trasladar</strong> para dejar el motivo y el historial.
                </p>

                <div class="flex justify-end space-x-3 pt-4 border-t border-denim/10">
                    <button type="button" onclick="cerrarModalEditarActivo()" class="px-6 py-3 bg-eggshell text-denim font-black rounded-lg text-[10px] uppercase tracking-widest">Cancelar</button>
                    <button type="submit" class="px-10 py-3 bg-denim text-white rounded-lg text-[10px] font-black uppercase tracking-widest shadow-xl">Guardar cambios</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ============ TRASLADAR ACTIVO ============ -->
<div id="modalTrasladarActivo" class="hidden fixed inset-0 z-[999] flex items-center justify-center bg-denim/30 backdrop-blur-sm p-4">
    <div class="bg-white rounded-[2rem] shadow-2xl w-full max-w-xl max-h-[92vh] overflow-hidden p-6 lg:p-10 relative">
        <button type="button" onclick="cerrarModalTrasladarActivo()" class="absolute top-6 right-6 text-denim/30 hover:text-denim"><i class="fas fa-times text-xl"></i></button>
        <div class="modal-scrollbar overflow-y-auto max-h-[calc(92vh-4rem)] pr-2">
            <h2 class="text-2xl font-black text-denim mb-1">Trasladar Activo</h2>
            <p id="trasladar-subtitulo" class="text-[10px] font-bold text-denim/40 uppercase tracking-widest mb-2"></p>
            <p id="trasladar-actual" class="text-xs font-bold text-denim/60 mb-6"></p>

            <form action="/traslados/guardar" method="POST" class="space-y-5">
                <?= \App\Security\Csrf::field() ?>
                <input type="hidden" name="id_activo" id="trasladar-id">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div class="space-y-1.5">
                        <label class="<?= $claseLabel ?>">Sede destino *</label>
                        <select required name="id_sede" id="trasladar-sede" class="<?= $claseCampo ?>">
                            <option value="">Seleccionar...</option>
                            <?php foreach ($sedes as $s): ?>
                                <option value="<?= (int) $s['id'] ?>" data-municipio="<?= $eh($s['id_municipio'] ?? '') ?>"><?= $eh($s['nombre']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="space-y-1.5">
                        <label class="<?= $claseLabel ?>">Municipio destino *</label>
                        <select required name="id_municipio" id="trasladar-municipio" class="<?= $claseCampo ?>">
                            <option value="">Seleccionar...</option>
                            <?php foreach ($municipios as $m): ?>
                                <option value="<?= (int) $m['id_municipio'] ?>"><?= $eh($m['nombre']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="space-y-1.5">
                        <label class="<?= $claseLabel ?>">Zona / Ubicación destino *</label>
                        <select required name="id_zona" id="trasladar-zona" class="<?= $claseCampo ?>">
                            <option value="">Seleccionar...</option>
                            <?php foreach (($zonas ?? []) as $z): ?>
                                <option value="<?= (int) $z['id_zona'] ?>" data-sede="<?= (int) $z['id_sede'] ?>"><?= $eh($z['nombre']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="space-y-1.5">
                        <label class="<?= $claseLabel ?>">Piso destino *</label>
                        <select required name="id_piso" id="trasladar-piso" class="<?= $claseCampo ?>">
                            <option value="">Seleccionar...</option>
                            <?php foreach ($pisos as $p): ?>
                                <option value="<?= (int) $p['id_piso'] ?>"><?= $eh($p['nombre']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="space-y-1.5">
                        <label class="<?= $claseLabel ?>">Área destino *</label>
                        <select required name="id_area" id="trasladar-area" class="<?= $claseCampo ?>">
                            <option value="">Seleccionar...</option>
                            <?php foreach ($areas as $a): ?>
                                <option value="<?= (int) $a['id_area'] ?>"><?= $eh($a['nombre']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label class="<?= $claseLabel ?>">Motivo del traslado *</label>
                    <textarea required name="motivo" rows="3" maxlength="255" placeholder="Justifique el movimiento del bien" class="<?= $claseCampo ?>"></textarea>
                </div>

                <div class="flex justify-end space-x-3 pt-4 border-t border-denim/10">
                    <button type="button" onclick="cerrarModalTrasladarActivo()" class="px-6 py-3 bg-eggshell text-denim font-black rounded-lg text-[10px] uppercase tracking-widest">Cancelar</button>
                    <button type="submit" class="px-10 py-3 bg-denim text-white rounded-lg text-[10px] font-black uppercase tracking-widest shadow-xl">
                        <i class="fas fa-truck-moving mr-2"></i>Registrar traslado
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
const MAPA_ACTIVOS = <?= json_encode($mapaActivos, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE) ?>;

function editarActivo(id) {
    const a = MAPA_ACTIVOS[id];
    if (!a) return;

    document.getElementById('editar-id').value = a.id;
    document.getElementById('editar-activo-subtitulo').textContent = (a.codigo || 'Sin código') + ' · ID ' + a.id;
    document.getElementById('editar-nombre').value = a.nombre_activo || '';
    document.getElementById('editar-serial').value = a.serial || '';
    document.getElementById('editar-valor').value = a.valor_unitario ?? '';
    document.getElementById('editar-vida').value = a.vida_util_anos ?? '';
    document.getElementById('editar-observaciones').value = a.observaciones || '';
    document.getElementById('editar-motivo').value = '';

    const estado = document.getElementById('editar-estado');
    const estadoHidden = document.getElementById('editar-estado-hidden');
    const bloqueado = ['4', '5'].includes(String(a.estado));
    estado.dataset.original = String(a.estado);
    Array.from(estado.options).forEach((opcion) => {
        opcion.disabled = !bloqueado && ['4', '5'].includes(opcion.value);
    });
    estado.value = bloqueado ? '' : String(a.estado);
    estado.disabled = bloqueado;
    estadoHidden.value = String(a.estado);
    estadoHidden.disabled = !bloqueado;
    document.getElementById('editar-estado-bloqueado').classList.toggle('hidden', !bloqueado);
    actualizarMotivoEdicion();

    document.getElementById('modalEditarActivo').classList.remove('hidden');
}

function actualizarMotivoEdicion() {
    const estado = document.getElementById('editar-estado');
    const cambia = !estado.disabled && estado.value !== estado.dataset.original;
    document.getElementById('editar-motivo').required = cambia;
    document.getElementById('editar-motivo-req').classList.toggle('hidden', !cambia);
}

function cerrarModalEditarActivo() {
    document.getElementById('modalEditarActivo').classList.add('hidden');
}

function trasladarActivo(id) {
    const a = MAPA_ACTIVOS[id];
    if (!a) return;

    if (['4', '5', '7'].includes(String(a.estado))) {
        appAlert({ icon: 'warning', title: 'No se puede trasladar', text: 'El activo está en préstamo, en alquiler o dado de baja.' });
        return;
    }

    document.getElementById('trasladar-id').value = a.id;
    document.getElementById('trasladar-subtitulo').textContent = (a.nombre_activo || '') + ' · ' + (a.codigo || '');
    document.getElementById('trasladar-actual').textContent = 'Ubicación actual: ' +
        [a.sede_nombre, a.municipio_nombre, a.zona_nombre, a.piso_nombre, a.area_nombre].filter(Boolean).join(' · ');

    ['sede', 'municipio', 'zona', 'piso', 'area'].forEach((campo) => {
        document.getElementById('trasladar-' + campo).value = '';
    });
    filtrarZonasTraslado();
    document.querySelector('#modalTrasladarActivo textarea[name="motivo"]').value = '';
    document.getElementById('modalTrasladarActivo').classList.remove('hidden');
}

function filtrarZonasTraslado() {
    const sede = document.getElementById('trasladar-sede').value;
    const zona = document.getElementById('trasladar-zona');
    if (!zona) return;

    Array.from(zona.options).forEach((opcion) => {
        if (!opcion.value) return;
        const visible = sede === '' || opcion.dataset.sede === sede;
        opcion.hidden = !visible;
        opcion.disabled = !visible;
    });

    if (zona.selectedOptions[0]?.disabled) {
        zona.value = '';
    }
}

function cerrarModalTrasladarActivo() {
    document.getElementById('modalTrasladarActivo').classList.add('hidden');
}

document.getElementById('editar-estado')?.addEventListener('change', actualizarMotivoEdicion);

document.getElementById('trasladar-sede')?.addEventListener('change', function () {
    const opcion = this.selectedOptions[0];
    if (opcion && opcion.dataset.municipio) {
        document.getElementById('trasladar-municipio').value = opcion.dataset.municipio;
    }
    filtrarZonasTraslado();
});

document.addEventListener('DOMContentLoaded', function () {
    const p = new URLSearchParams(window.location.search);

    const mensajes = {
        trasladado: ['Traslado registrado', 'La nueva ubicación y el motivo quedaron en el historial.'],
        actualizado: ['Activo actualizado', 'Los cambios se guardaron correctamente.'],
        eliminado: ['Activo eliminado', 'El registro se retiró del inventario.'],
    };
    if (mensajes[p.get('msg')]) {
        appAlert({ icon: 'success', title: mensajes[p.get('msg')][0], text: mensajes[p.get('msg')][1] });
        window.history.replaceState({}, document.title, '/inventario/fisico');
    }
});
</script>