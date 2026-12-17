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
    'id_categoria', 'id_subcategoria',
    'material', 'color', 'dimensiones', 'tipo_alimentacion', 'potencia_voltaje',
    'unidad_medida', 'accesorios', 'titulo_obra', 'isbn', 'edicion_anio',
    'cantidad_stock', 'estanteria_pasillo',
];
$mapaActivos = [];
foreach ($inventario_fisico as $f) {
    $activo = array_intersect_key($f, array_flip($camposMapa));
    $activo['tecnicos'] = [];
    foreach (($f['atributos'] ?? []) as $atributo) {
        $slug = (string) ($atributo['slug'] ?? '');
        if ($slug === '') {
            continue;
        }
        $activo['tecnicos'][$slug] = $atributo['valor_editable'] ?? ($atributo['valores'][0] ?? '');
    }
    $mapaActivos[(int) $f['id']] = $activo;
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
                    <p class="text-[9px] text-denim/50 ml-1">El código del activo no cambia una vez creado.</p>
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

                <section id="editar-seccion-tecnica" class="hidden space-y-4 border-t border-denim/10 pt-5">
                    <div>
                        <h3 class="text-sm font-black text-denim uppercase tracking-widest">Especificaciones técnicas</h3>
                        <p class="text-[9px] text-denim/50 mt-1">Corrige la información técnica del activo sin cambiar su código.</p>
                    </div>

                    <!-- Muebles -->
                    <div data-edit-categoria="7" class="hidden space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div class="space-y-1.5">
                                <label class="<?= $claseLabel ?>">Material predominante</label>
                                <select name="material" class="<?= $claseCampo ?>">
                                    <option value="">Seleccionar...</option>
                                    <option value="Madera">Madera</option>
                                    <option value="Metal">Metal</option>
                                    <option value="Polipropileno">Polipropileno</option>
                                    <option value="Mixto">Mixto</option>
                                </select>
                            </div>
                            <div class="space-y-1.5">
                                <label class="<?= $claseLabel ?>">Color</label>
                                <input name="color" type="text" maxlength="50" placeholder="Ej: Negro / Nogal" class="<?= $claseCampo ?>">
                            </div>
                            <div class="space-y-1.5 md:col-span-2">
                                <label class="<?= $claseLabel ?>">Dimensiones (cm)</label>
                                <div class="grid grid-cols-3 gap-2">
                                    <input name="dim_alto" type="number" step="0.1" min="0" placeholder="Alto"
                                           class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-3 py-3.5 text-xs font-bold text-denim focus:ring-2 ring-cerulean/30" />
                                    <input name="dim_ancho" type="number" step="0.1" min="0" placeholder="Ancho"
                                           class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-3 py-3.5 text-xs font-bold text-denim focus:ring-2 ring-cerulean/30" />
                                    <input name="dim_fondo" type="number" step="0.1" min="0" placeholder="Fondo"
                                           class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-3 py-3.5 text-xs font-bold text-denim focus:ring-2 ring-cerulean/30" />
                                </div>
                                <p class="text-[9px] text-denim/50 ml-1">Alto × Ancho × Fondo</p>
                            </div>
                        </div>
                    </div>

                    <!-- Herramientas -->
                    <div data-edit-categoria="8" class="hidden space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div class="space-y-1.5">
                                <label class="<?= $claseLabel ?>">Tipo de alimentación</label>
                                <select name="tipo_alimentacion" class="<?= $claseCampo ?>">
                                    <option value="">Seleccionar...</option>
                                    <option value="Manual">Manual</option>
                                    <option value="Eléctrica 110V">Eléctrica 110V</option>
                                    <option value="Eléctrica 220V">Eléctrica 220V</option>
                                    <option value="Batería">Batería</option>
                                    <option value="Combustión">Combustión</option>
                                </select>
                            </div>
                            <div class="space-y-1.5">
                                <label class="<?= $claseLabel ?>">Potencia / Voltaje</label>
                                <input name="potencia_voltaje" type="text" maxlength="50" placeholder="Ej: 800W / 110V" class="<?= $claseCampo ?>">
                            </div>
                            <div class="space-y-1.5 md:col-span-2">
                                <label class="<?= $claseLabel ?>">Unidad de medida</label>
                                <select name="unidad_medida" class="<?= $claseCampo ?>">
                                    <option value="">Seleccionar...</option>
                                    <option value="Unidad">Unidad</option>
                                    <option value="Kit">Kit</option>
                                    <option value="Caja">Caja</option>
                                </select>
                            </div>
                            <div class="space-y-1.5 md:col-span-2">
                                <label class="<?= $claseLabel ?>">Accesorios</label>
                                <textarea name="accesorios" rows="2" placeholder="Describe los accesorios incluidos" class="<?= $claseCampo ?>"></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Textos -->
                    <div data-edit-categoria="9" class="hidden space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div class="space-y-1.5 md:col-span-2">
                                <label class="<?= $claseLabel ?>">Título de la obra</label>
                                <input name="titulo_obra" type="text" maxlength="255" placeholder="Ej: Cartilla de Matemáticas Nivel 1" class="<?= $claseCampo ?>">
                            </div>
                            <div class="space-y-1.5">
                                <label class="<?= $claseLabel ?>">ISBN o referencia editorial</label>
                                <input name="isbn" type="text" maxlength="50" placeholder="Ej: 978-958-0000-00-0" class="<?= $claseCampo ?>">
                            </div>
                            <div class="space-y-1.5">
                                <label class="<?= $claseLabel ?>">Edición / Año</label>
                                <input name="edicion_anio" type="text" maxlength="50" placeholder="Ej: 3ra edición / 2024" class="<?= $claseCampo ?>">
                            </div>
                            <div class="space-y-1.5">
                                <label class="<?= $claseLabel ?>">Cantidad en stock (bodega)</label>
                                <input name="cantidad_stock" type="number" min="0" step="1" class="<?= $claseCampo ?>">
                            </div>
                            <div class="space-y-1.5">
                                <label class="<?= $claseLabel ?>">Estantería / Pasillo</label>
                                <input name="estanteria_pasillo" type="text" maxlength="100" placeholder="Ej: Estante A3 - Pasillo 2" class="<?= $claseCampo ?>">
                            </div>
                        </div>
                    </div>

                    <!-- Enseres -->
                    <div data-edit-categoria="10" class="hidden space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div class="space-y-1.5">
                                <label class="<?= $claseLabel ?>">Capacidad / Tamaño</label>
                                <input name="capacidad" type="text" placeholder="Ej: 300 L / 18 pulgadas" class="<?= $claseCampo ?>">
                            </div>
                            <div class="space-y-1.5">
                                <label class="<?= $claseLabel ?>">Voltaje / Potencia</label>
                                <input name="voltaje" type="text" maxlength="50" placeholder="Ej: 110V / 1200W" class="<?= $claseCampo ?>">
                            </div>
                            <div class="space-y-1.5">
                                <label class="<?= $claseLabel ?>">Color</label>
                                <input name="color" type="text" maxlength="50" placeholder="Ej: Blanco / Acero" class="<?= $claseCampo ?>">
                            </div>
                            <div class="space-y-1.5">
                                <label class="<?= $claseLabel ?>">Dimensiones</label>
                                <input name="dimensiones" type="text" maxlength="100" placeholder="Ej: 70 x 70 x 180 cm" class="<?= $claseCampo ?>">
                            </div>
                            <div class="space-y-1.5 md:col-span-2">
                                <label class="<?= $claseLabel ?>">Accesorios</label>
                                <textarea name="accesorios" rows="2" placeholder="Describe los accesorios incluidos" class="<?= $claseCampo ?>"></textarea>
                            </div>
                        </div>
                    </div>
                </section>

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

function valorTecnicoEdicion(activo, slug, campoDirecto) {
    const tecnicos = activo.tecnicos || {};
    const valorTecnico = tecnicos[slug];
    if (valorTecnico !== undefined && valorTecnico !== null && valorTecnico !== '') {
        return valorTecnico;
    }
    return activo[campoDirecto ?? slug] ?? '';
}

function cargarSeccionTecnicaEdicion(activo) {
    const seccion = document.getElementById('editar-seccion-tecnica');
    if (!seccion) return;

    const categoria = String(activo.id_categoria || '');
    const bloques = seccion.querySelectorAll('[data-edit-categoria]');
    let bloqueVisible = null;

    bloques.forEach(function (bloque) {
        const coincide = bloque.dataset.editCategoria === categoria;
        bloque.classList.toggle('hidden', !coincide);
        bloque.querySelectorAll('input, select, textarea').forEach(function (campo) {
            campo.disabled = !coincide;
        });
        if (coincide) bloqueVisible = bloque;
    });

    seccion.classList.toggle('hidden', !bloqueVisible);
    if (!bloqueVisible) return;

    const asignar = function (campo, valor) {
        const input = bloqueVisible.querySelector('[name="' + campo + '"]');
        if (input) input.value = valor ?? '';
    };

    if (categoria === '7') {
        asignar('material', valorTecnicoEdicion(activo, 'material'));
        asignar('color', valorTecnicoEdicion(activo, 'color'));
        asignar('dim_alto', valorTecnicoEdicion(activo, 'dim_alto'));
        asignar('dim_ancho', valorTecnicoEdicion(activo, 'dim_ancho'));
        asignar('dim_fondo', valorTecnicoEdicion(activo, 'dim_fondo'));
    } else if (categoria === '8') {
        asignar('tipo_alimentacion', valorTecnicoEdicion(activo, 'tipo_alimentacion'));
        asignar('potencia_voltaje', valorTecnicoEdicion(activo, 'potencia_voltaje'));
        asignar('unidad_medida', valorTecnicoEdicion(activo, 'unidad_medida'));
        asignar('accesorios', valorTecnicoEdicion(activo, 'accesorios'));
    } else if (categoria === '9') {
        asignar('titulo_obra', valorTecnicoEdicion(activo, 'titulo_obra'));
        asignar('isbn', valorTecnicoEdicion(activo, 'isbn'));
        asignar('edicion_anio', valorTecnicoEdicion(activo, 'edicion_anio'));
        asignar('cantidad_stock', valorTecnicoEdicion(activo, 'cantidad_stock'));
        asignar('estanteria_pasillo', valorTecnicoEdicion(activo, 'estanteria_pasillo'));
    } else if (categoria === '10') {
        asignar('capacidad', valorTecnicoEdicion(activo, 'capacidad'));
        asignar('voltaje', valorTecnicoEdicion(activo, 'voltaje', 'potencia_voltaje'));
        asignar('color', valorTecnicoEdicion(activo, 'color'));
        asignar('dimensiones', valorTecnicoEdicion(activo, 'dimensiones'));
        asignar('accesorios', valorTecnicoEdicion(activo, 'accesorios'));
    }
}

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
    cargarSeccionTecnicaEdicion(a);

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