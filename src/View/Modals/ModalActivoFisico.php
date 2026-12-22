<?php
/**
 * Modales de edicion (P2-03) y traslado (P2-04).
 * Se incluye desde InventarioFisico.php, donde ya existen $inventario_fisico,
 * $sedes, $municipios, $zonas, $pisos, $areas y $estados.
 */
$camposMapa = [
    'id', 'nombre_activo', 'codigo', 'serial', 'estado', 'valor_unitario', 'vida_util_anos',
    'fecha_incorporacion', 'tiene_garantia', 'garantia_meses', 'garantia_fin',
    'observaciones', 'motivo_cambio', 'id_sede', 'id_municipio', 'id_piso', 'id_area', 'id_zona',
    'sede_nombre', 'municipio_nombre', 'piso_nombre', 'area_nombre', 'zona_nombre',
    'id_categoria', 'id_subcategoria', 'subcategoria_slug',
    'material', 'color', 'dimensiones', 'tipo_alimentacion', 'potencia_voltaje',
    'unidad_medida', 'accesorios', 'titulo_obra', 'isbn', 'edicion_anio',
    'cantidad_stock', 'estanteria_pasillo',
];
$mapaActivos = [];
foreach ($inventario_fisico as $f) {
    $activo = array_intersect_key($f, array_flip($camposMapa));
    $activo['perifericos'] = $f['perifericos'] ?? [];
    $activo['tecnicos'] = [];
    $activo['tecnicos_valores'] = [];
    foreach (($f['atributos'] ?? []) as $atributo) {
        $slug = (string) ($atributo['slug'] ?? '');
        if ($slug === '') {
            continue;
        }
        $activo['tecnicos'][$slug] = $atributo['valor_editable'] ?? ($atributo['valores'][0] ?? '');
        $activo['tecnicos_valores'][$slug] = array_values($atributo['valores'] ?? []);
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
    <div class="ui-modal bg-white rounded-[2rem] shadow-2xl w-full max-w-2xl max-h-[92vh] overflow-hidden p-6 lg:p-10 relative">
        <button type="button" onclick="cerrarModalEditarActivo()" class="absolute top-6 right-6 text-denim/30 hover:text-denim" aria-label="Cerrar ventana"><i class="fas fa-times text-xl"></i></button>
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
                    <label class="<?= $claseLabel ?>">Serial (opcional)</label>
                    <input name="serial" id="editar-serial" type="text" maxlength="100" class="<?= $claseCampo ?>">
                    <label id="editar-generar-serial-wrap" class="hidden items-center space-x-2 bg-eggshell/40 border border-denim/15 rounded-lg px-3 py-2.5 cursor-pointer">
                        <input type="checkbox" name="generar_serial" value="1" id="editar-generar-serial"
                               class="rounded border-denim/30 text-denim focus:ring-cerulean/30">
                        <span class="text-[10px] font-black text-denim uppercase tracking-widest">El equipo no tiene serial (generar automáticamente)</span>
                    </label>
                    <p id="editar-serial-ayuda" class="text-[9px] text-denim/50 ml-1">Si se deja vacío se conserva el serial actual. El código del activo no cambia una vez creado.</p>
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

                <div class="space-y-2 rounded-xl bg-eggshell/30 border border-denim/10 p-4">
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" name="tiene_garantia" id="editar-tiene-garantia" value="1"
                               class="w-4 h-4 rounded border-denim/30 text-denim focus:ring-cerulean/30">
                        <span class="text-[10px] font-black text-denim uppercase tracking-widest">Tiene garantía</span>
                    </label>
                    <div id="editar-garantia-panel" class="hidden grid grid-cols-1 sm:grid-cols-2 gap-4 pt-1">
                        <div class="space-y-1.5">
                            <label class="<?= $claseLabel ?>">Duración (meses) *</label>
                            <input name="garantia_meses" id="editar-garantia-meses" type="number" min="1" max="240"
                                   placeholder="Ej: 12" class="<?= $claseCampo ?>">
                        </div>
                        <div class="space-y-1.5">
                            <label class="<?= $claseLabel ?>">Vencimiento de garantía</label>
                            <p id="editar-garantia-fin" class="w-full bg-eggshell/40 border border-dashed border-denim/20 rounded-lg px-4 py-3.5 text-sm font-black text-denim">—</p>
                            <p class="text-[9px] text-denim/50 ml-1">Calculado desde la fecha de incorporación.</p>
                        </div>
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
                    <!-- SST -->
                    <div data-edit-categoria="11" class="hidden space-y-4">
                        <!-- Extintor -->
                        <div data-sst-slug="extintor" class="hidden space-y-4">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div class="space-y-1.5">
                                    <label class="<?= $claseLabel ?>">Tipo de extintor</label>
                                    <select name="tipo_extintor" class="<?= $claseCampo ?>">
                                        <option value="">Seleccionar...</option>
                                        <option value="Polvo químico seco ABC">Polvo químico seco ABC</option>
                                        <option value="CO2">CO2</option>
                                        <option value="Agua presurizada">Agua presurizada</option>
                                        <option value="Espuma AFFF">Espuma AFFF</option>
                                        <option value="Clase K">Clase K</option>
                                        <option value="Halón">Halón</option>
                                        <option value="Otro">Otro</option>
                                    </select>
                                </div>
                                <div class="space-y-1.5">
                                    <label class="<?= $claseLabel ?>">Capacidad</label>
                                    <input name="capacidad_extintor" type="text" placeholder="Ej: 10 lb / 5 kg" class="<?= $claseCampo ?>">
                                </div>
                                <div class="space-y-1.5">
                                    <label class="<?= $claseLabel ?>">Fecha de última recarga</label>
                                    <input name="fecha_ultima_recarga" type="date" class="<?= $claseCampo ?>">
                                </div>
                                <div class="space-y-1.5">
                                    <label class="<?= $claseLabel ?>">Frecuencia de recarga (meses)</label>
                                    <input name="frecuencia_recarga_meses" type="number" min="1" step="1" class="<?= $claseCampo ?>">
                                </div>
                                <div class="space-y-1.5">
                                    <label class="<?= $claseLabel ?>">Próximo vencimiento</label>
                                    <input name="fecha_proximo_vencimiento" type="date" class="<?= $claseCampo ?>">
                                </div>
                                <div class="space-y-1.5">
                                    <label class="<?= $claseLabel ?>">Estado de presión</label>
                                    <select name="estado_presion" class="<?= $claseCampo ?>">
                                        <option value="">Seleccionar...</option>
                                        <option value="Óptima">Óptima</option>
                                        <option value="Baja">Baja</option>
                                        <option value="Requiere recarga">Requiere recarga</option>
                                    </select>
                                </div>
                                <div class="space-y-1.5 md:col-span-2">
                                    <label class="<?= $claseLabel ?>">Responsable de inspección</label>
                                    <input name="responsable_inspeccion" type="text" class="<?= $claseCampo ?>">
                                </div>
                            </div>
                        </div>

                        <!-- Camilla -->
                        <div data-sst-slug="camilla" class="hidden space-y-4">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div class="space-y-1.5">
                                    <label class="<?= $claseLabel ?>">Tipo de camilla</label>
                                    <select name="tipo_camilla" class="<?= $claseCampo ?>">
                                        <option value="">Seleccionar...</option>
                                        <option value="Rígida">Rígida</option>
                                        <option value="Plegable">Plegable</option>
                                        <option value="Tabla espinal">Tabla espinal</option>
                                        <option value="Cuchara">Cuchara</option>
                                        <option value="Otro">Otro</option>
                                    </select>
                                </div>
                                <div class="space-y-1.5">
                                    <label class="<?= $claseLabel ?>">Capacidad de carga (kg)</label>
                                    <input name="capacidad_carga_kg" type="number" min="0" step="0.1" class="<?= $claseCampo ?>">
                                </div>
                                <div class="space-y-1.5">
                                    <label class="<?= $claseLabel ?>">Material de la camilla</label>
                                    <input name="material_camilla" type="text" class="<?= $claseCampo ?>">
                                </div>
                                <div class="space-y-1.5">
                                    <label class="<?= $claseLabel ?>">Dimensiones</label>
                                    <input name="dimensiones" type="text" class="<?= $claseCampo ?>">
                                </div>
                                <div class="space-y-1.5">
                                    <label class="<?= $claseLabel ?>">Fecha de última inspección</label>
                                    <input name="fecha_ultima_inspeccion" type="date" class="<?= $claseCampo ?>">
                                </div>
                                <div class="space-y-1.5">
                                    <label class="<?= $claseLabel ?>">Frecuencia de inspección (meses)</label>
                                    <input name="frecuencia_inspeccion_meses" type="number" min="1" step="1" class="<?= $claseCampo ?>">
                                </div>
                                <div class="space-y-1.5">
                                    <label class="<?= $claseLabel ?>">Próxima inspección</label>
                                    <input name="fecha_proxima_inspeccion" type="date" class="<?= $claseCampo ?>">
                                </div>
                                <div class="space-y-1.5 md:col-span-2">
                                    <label class="<?= $claseLabel ?>">Accesorios</label>
                                    <textarea name="accesorios" rows="2" class="<?= $claseCampo ?>"></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Botiquín -->
                        <div data-sst-slug="botiquin" class="hidden space-y-4">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div class="space-y-1.5">
                                    <label class="<?= $claseLabel ?>">Tipo de botiquín</label>
                                    <select name="tipo_botiquin" class="<?= $claseCampo ?>">
                                        <option value="">Seleccionar...</option>
                                        <option value="Portátil">Portátil</option>
                                        <option value="Fijo">Fijo</option>
                                        <option value="Vehículo">Vehículo</option>
                                        <option value="Otro">Otro</option>
                                    </select>
                                </div>
                                <div class="space-y-1.5">
                                    <label class="<?= $claseLabel ?>">Fecha de vencimiento de insumos</label>
                                    <input name="fecha_vencimiento_insumos" type="date" class="<?= $claseCampo ?>">
                                </div>
                                <div class="space-y-1.5">
                                    <label class="<?= $claseLabel ?>">Frecuencia de revisión (meses)</label>
                                    <input name="frecuencia_revision_meses" type="number" min="1" step="1" class="<?= $claseCampo ?>">
                                </div>
                                <div class="space-y-1.5">
                                    <label class="<?= $claseLabel ?>">Responsable del botiquín</label>
                                    <input name="responsable_botiquin" type="text" class="<?= $claseCampo ?>">
                                </div>
                                <div class="space-y-1.5 md:col-span-2">
                                    <label class="<?= $claseLabel ?>">Contenido del botiquín</label>
                                    <textarea name="contenido_botiquin" rows="3" class="<?= $claseCampo ?>"></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- EPP -->
                        <div data-sst-slug="epp" class="hidden space-y-4">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div class="space-y-1.5 md:col-span-2">
                                    <label class="<?= $claseLabel ?>">Tipo de EPP</label>
                                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                                        <?php foreach (['Casco', 'Guantes', 'Gafas de protección', 'Protección auditiva', 'Arnés de seguridad', 'Botas de seguridad', 'Mascarilla', 'Otro'] as $epp): ?>
                                            <label class="flex items-center space-x-2 bg-eggshell/40 border border-denim/15 rounded-lg px-3 py-2.5 cursor-pointer">
                                                <input type="checkbox" name="tipo_epp[]" value="<?= $epp ?>" class="rounded border-denim/30 text-denim focus:ring-cerulean/30">
                                                <span class="text-[10px] font-black text-denim uppercase tracking-widest"><?= $epp ?></span>
                                            </label>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                                <div class="space-y-1.5">
                                    <label class="<?= $claseLabel ?>">Talla</label>
                                    <input name="talla_epp" type="text" class="<?= $claseCampo ?>">
                                </div>
                                <div class="space-y-1.5">
                                    <label class="<?= $claseLabel ?>">Responsable de entrega</label>
                                    <input name="responsable_entrega_epp" type="text" class="<?= $claseCampo ?>">
                                </div>
                                <div class="space-y-1.5">
                                    <label class="<?= $claseLabel ?>">Fecha de entrega</label>
                                    <input name="fecha_entrega_epp" type="date" class="<?= $claseCampo ?>">
                                </div>
                                <div class="space-y-1.5">
                                    <label class="<?= $claseLabel ?>">Fecha de vencimiento</label>
                                    <input name="fecha_vencimiento_epp" type="date" class="<?= $claseCampo ?>">
                                </div>
                                <div class="space-y-1.5">
                                    <label class="<?= $claseLabel ?>">Frecuencia de reposición (meses)</label>
                                    <input name="frecuencia_reposicion_meses" type="number" min="1" step="1" class="<?= $claseCampo ?>">
                                </div>
                            </div>
                        </div>

                        <!-- Señalización -->
                        <div data-sst-slug="senalizacion" class="hidden space-y-4">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div class="space-y-1.5">
                                    <label class="<?= $claseLabel ?>">Tipo de señalización</label>
                                    <select name="tipo_senalizacion" class="<?= $claseCampo ?>">
                                        <option value="">Seleccionar...</option>
                                        <option value="Evacuación">Evacuación</option>
                                        <option value="Prohibición">Prohibición</option>
                                        <option value="Obligación">Obligación</option>
                                        <option value="Advertencia">Advertencia</option>
                                        <option value="Emergencia">Emergencia</option>
                                        <option value="Otro">Otro</option>
                                    </select>
                                </div>
                                <div class="space-y-1.5">
                                    <label class="<?= $claseLabel ?>">Material</label>
                                    <input name="material_senal" type="text" class="<?= $claseCampo ?>">
                                </div>
                                <div class="space-y-1.5">
                                    <label class="<?= $claseLabel ?>">Dimensiones</label>
                                    <input name="dimensiones_senal" type="text" class="<?= $claseCampo ?>">
                                </div>
                                <div class="space-y-1.5">
                                    <label class="<?= $claseLabel ?>">Cantidad</label>
                                    <input name="cantidad_senal" type="number" min="1" step="1" class="<?= $claseCampo ?>">
                                </div>
                                <div class="space-y-1.5">
                                    <label class="<?= $claseLabel ?>">Fecha de instalación</label>
                                    <input name="fecha_instalacion_senal" type="date" class="<?= $claseCampo ?>">
                                </div>
                                <div class="space-y-1.5">
                                    <label class="<?= $claseLabel ?>">Estado de la señal</label>
                                    <select name="estado_senal" class="<?= $claseCampo ?>">
                                        <option value="">Seleccionar...</option>
                                        <option value="Legible">Legible</option>
                                        <option value="Deteriorada">Deteriorada</option>
                                        <option value="No legible">No legible</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Equipo de emergencia -->
                        <div data-sst-slug="equipo_emergencia" class="hidden space-y-4">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div class="space-y-1.5">
                                    <label class="<?= $claseLabel ?>">Tipo de equipo de emergencia</label>
                                    <select name="tipo_equipo_emergencia" class="<?= $claseCampo ?>">
                                        <option value="">Seleccionar...</option>
                                        <option value="DEA">DEA</option>
                                        <option value="Lavaojos">Lavaojos</option>
                                        <option value="Ducha de emergencia">Ducha de emergencia</option>
                                        <option value="Inmovilizador">Inmovilizador</option>
                                        <option value="Collarín">Collarín</option>
                                        <option value="Kit de derrames">Kit de derrames</option>
                                        <option value="Otro">Otro</option>
                                    </select>
                                </div>
                                <div class="space-y-1.5">
                                    <label class="<?= $claseLabel ?>">Fecha de última revisión</label>
                                    <input name="fecha_ultima_revision" type="date" class="<?= $claseCampo ?>">
                                </div>
                                <div class="space-y-1.5">
                                    <label class="<?= $claseLabel ?>">Frecuencia de revisión (meses)</label>
                                    <input name="frecuencia_revision_meses" type="number" min="1" step="1" class="<?= $claseCampo ?>">
                                </div>
                                <div class="space-y-1.5">
                                    <label class="<?= $claseLabel ?>">Próxima revisión</label>
                                    <input name="fecha_proxima_revision" type="date" class="<?= $claseCampo ?>">
                                </div>
                                <div class="space-y-1.5">
                                    <label class="<?= $claseLabel ?>">Responsable</label>
                                    <input name="responsable_equipo" type="text" class="<?= $claseCampo ?>">
                                </div>
                                <div class="space-y-1.5 md:col-span-2">
                                    <label class="<?= $claseLabel ?>">Accesorios</label>
                                    <textarea name="accesorios_equipo" rows="2" class="<?= $claseCampo ?>"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <section id="editar-seccion-perifericos" class="hidden space-y-4 border-t border-denim/10 pt-5">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <h3 class="text-sm font-black text-denim uppercase tracking-widest">Periféricos</h3>
                            <p class="text-[9px] text-denim/50 mt-1">Registra tipo, serial, modelo y marca. Para desvincular un periférico guardado se exige un motivo.</p>
                        </div>
                        <button type="button" onclick="agregarPerifericoEdicion()"
                                class="inline-flex items-center justify-center gap-2 min-h-[40px] px-4 py-2 rounded-xl bg-denim text-white text-[10px] font-black uppercase tracking-widest hover:brightness-110 transition-all shrink-0">
                            <i class="fas fa-plus"></i> Añadir periférico
                        </button>
                    </div>
                    <div id="editar-perifericos-existentes" class="space-y-3"></div>
                    <div id="editar-perifericos-nuevos" class="space-y-3"></div>
                </section>

                <div class="space-y-1.5">
                    <label class="<?= $claseLabel ?>">Reemplazar fotografía</label>
                    <input name="foto" type="file" accept="image/jpeg,image/png,image/webp" class="<?= $claseCampo ?>">
                </div>

                <p class="text-[10px] font-bold text-denim/50 bg-eggshell/40 border border-dashed border-denim/20 rounded-xl p-3">
                    La ubicación no se edita aquí: use <strong>Trasladar</strong> para dejar el motivo y el historial.
                </p>

                <div class="flex justify-end space-x-3 pt-4 border-t border-denim/10 ui-modal-footer">
                    <button type="button" onclick="cerrarModalEditarActivo()" class="ui-btn ui-btn-secondary">Cancelar</button>
                    <button type="submit" class="ui-btn ui-btn-primary">Guardar cambios</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ============ TRASLADAR ACTIVO ============ -->
<div id="modalTrasladarActivo" class="hidden fixed inset-0 z-[999] flex items-center justify-center bg-denim/30 backdrop-blur-sm p-4">
    <div class="ui-modal bg-white rounded-[2rem] shadow-2xl w-full max-w-xl max-h-[92vh] overflow-hidden p-6 lg:p-10 relative">
        <button type="button" onclick="cerrarModalTrasladarActivo()" class="absolute top-6 right-6 text-denim/30 hover:text-denim" aria-label="Cerrar ventana"><i class="fas fa-times text-xl"></i></button>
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

                <div class="flex justify-end space-x-3 pt-4 border-t border-denim/10 ui-modal-footer">
                    <button type="button" onclick="cerrarModalTrasladarActivo()" class="ui-btn ui-btn-secondary">Cancelar</button>
                    <button type="submit" class="ui-btn ui-btn-primary">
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

let solicitudSerialEdicion = 0;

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

    if (bloqueVisible && categoria === '11') {
        const slug = String(activo.subcategoria_slug || '');
        let subbloqueVisible = false;
        bloqueVisible.querySelectorAll('[data-sst-slug]').forEach(function (subbloque) {
            const coincide = subbloque.dataset.sstSlug === slug;
            subbloque.classList.toggle('hidden', !coincide);
            subbloque.querySelectorAll('input, select, textarea').forEach(function (campo) {
                campo.disabled = !coincide;
            });
            if (coincide) subbloqueVisible = true;
        });

        if (!subbloqueVisible) {
            bloqueVisible.classList.add('hidden');
            bloqueVisible = null;
        }
    }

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
    } else if (categoria === '11') {
        const tecnicos = activo.tecnicos || {};
        const valoresMultiples = activo.tecnicos_valores || {};
        bloqueVisible.querySelectorAll('[data-sst-slug]').forEach(function (subbloque) {
            if (subbloque.classList.contains('hidden')) return;

            subbloque.querySelectorAll('[name]').forEach(function (campo) {
                const nombre = campo.getAttribute('name');
                if (nombre === 'tipo_epp[]') {
                    const seleccionados = Array.isArray(valoresMultiples.tipo_epp) ? valoresMultiples.tipo_epp : [];
                    campo.checked = seleccionados.includes(campo.value);
                } else {
                    campo.value = tecnicos[nombre] ?? '';
                }
            });
        });
    }
}

function calcularFechaGarantiaEdicion(fechaBase, meses) {
    const partes = /^(\d{4})-(\d{2})-(\d{2})$/.exec(String(fechaBase || ''));
    const duracion = parseInt(meses, 10);
    if (!partes || !Number.isFinite(duracion) || duracion < 1) return '';
    const fecha = new Date(Date.UTC(Number(partes[1]), Number(partes[2]) - 1, Number(partes[3])));
    fecha.setUTCMonth(fecha.getUTCMonth() + duracion);
    const anio = fecha.getUTCFullYear();
    const mes = String(fecha.getUTCMonth() + 1).padStart(2, '0');
    const dia = String(fecha.getUTCDate()).padStart(2, '0');
    return anio + '-' + mes + '-' + dia;
}

function actualizarGarantiaEdicion() {
    const check = document.getElementById('editar-tiene-garantia');
    const panel = document.getElementById('editar-garantia-panel');
    const input = document.getElementById('editar-garantia-meses');
    const fin = document.getElementById('editar-garantia-fin');
    if (!check || !panel || !input || !fin) return;

    const activa = check.checked;
    panel.classList.toggle('hidden', !activa);
    input.disabled = !activa;
    input.required = activa;

    if (!activa) {
        fin.textContent = '—';
        return;
    }

    const fechaBase = document.getElementById('modalEditarActivo')?.dataset.fechaIncorporacion || '';
    const fechaCalculada = calcularFechaGarantiaEdicion(fechaBase, input.value);
    fin.textContent = fechaCalculada || 'Ingresa la duración';
}

let perifericoEdicionIndex = 0;

function escapeHtmlPeriferico(valor) {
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

function valorPerifericoEdicion(valor) {
    const texto = String(valor ?? '').trim();
    return texto !== '' ? escapeHtmlPeriferico(texto) : '—';
}

function crearFilaPerifericoNuevaEdicion() {
    const index = perifericoEdicionIndex++;
    const fila = document.createElement('div');
    fila.className = 'fila-periferico-nuevo grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end bg-white border border-denim/10 rounded-xl p-3';
    fila.innerHTML = `
        <div class="space-y-1 lg:col-span-3">
            <label class="text-[9px] font-black text-denim/70 uppercase tracking-widest ml-1">Tipo *</label>
            <input name="perifericos[${index}][tipo]" type="text" maxlength="100" required placeholder="Ej: Teclado, Mouse, Monitor"
                   class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-3 py-2.5 text-xs font-bold text-denim focus:ring-1 ring-cerulean/30" />
        </div>
        <div class="space-y-1 lg:col-span-2">
            <label class="text-[9px] font-black text-denim/70 uppercase tracking-widest ml-1">Serial</label>
            <input name="perifericos[${index}][serial]" type="text" maxlength="100" placeholder="Serial del periférico"
                   class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-3 py-2.5 text-xs font-bold text-denim focus:ring-1 ring-cerulean/30" />
        </div>
        <div class="space-y-1 lg:col-span-3">
            <label class="text-[9px] font-black text-denim/70 uppercase tracking-widest ml-1">Modelo</label>
            <input name="perifericos[${index}][modelo]" type="text" maxlength="150" placeholder="Ej: K120"
                   class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-3 py-2.5 text-xs font-bold text-denim focus:ring-1 ring-cerulean/30" />
        </div>
        <div class="space-y-1 lg:col-span-3">
            <label class="text-[9px] font-black text-denim/70 uppercase tracking-widest ml-1">Marca</label>
            <input name="perifericos[${index}][marca]" type="text" maxlength="100" placeholder="Ej: Logitech"
                   class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-3 py-2.5 text-xs font-bold text-denim focus:ring-1 ring-cerulean/30" />
        </div>
        <div class="flex justify-end lg:col-span-1">
            <button type="button" class="p-2.5 rounded-lg text-red-500 hover:bg-red-50 transition-all" title="Quitar periférico" aria-label="Quitar periférico">
                <i class="fas fa-trash-alt text-xs"></i>
            </button>
        </div>
    `;
    fila.querySelector('button').addEventListener('click', function () {
        fila.remove();
    });
    return fila;
}

window.agregarPerifericoEdicion = function () {
    const contenedor = document.getElementById('editar-perifericos-nuevos');
    if (!contenedor) return;
    const fila = crearFilaPerifericoNuevaEdicion();
    contenedor.appendChild(fila);
    const primerCampo = fila.querySelector('input');
    if (primerCampo) primerCampo.focus();
};

function crearFilaPerifericoExistente(periferico) {
    const idEnlace = Number(periferico.id_enlace || 0);
    const fila = document.createElement('div');
    fila.className = 'fila-periferico-existente bg-eggshell/30 border border-denim/10 rounded-xl p-3 space-y-3';
    fila.dataset.enlace = String(idEnlace);
    fila.innerHTML = `
        <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
            <div class="sm:col-span-3">
                <p class="text-[9px] font-black text-denim/50 uppercase tracking-widest">Tipo</p>
                <p class="text-xs font-black text-denim mt-0.5 break-words">${valorPerifericoEdicion(periferico.tipo)}</p>
            </div>
            <div class="sm:col-span-3">
                <p class="text-[9px] font-black text-denim/50 uppercase tracking-widest">Serial</p>
                <p class="text-xs font-bold text-denim mt-0.5 break-words">${valorPerifericoEdicion(periferico.serial)}</p>
            </div>
            <div class="sm:col-span-2">
                <p class="text-[9px] font-black text-denim/50 uppercase tracking-widest">Modelo</p>
                <p class="text-xs font-bold text-denim mt-0.5 break-words">${valorPerifericoEdicion(periferico.modelo)}</p>
            </div>
            <div class="sm:col-span-2">
                <p class="text-[9px] font-black text-denim/50 uppercase tracking-widest">Marca</p>
                <p class="text-xs font-bold text-denim mt-0.5 break-words">${valorPerifericoEdicion(periferico.marca)}</p>
            </div>
            <div class="sm:col-span-2 flex justify-end">
                ${idEnlace > 0 ? `
                    <button type="button" class="js-perif-desvincular inline-flex items-center justify-center gap-1.5 min-h-[36px] px-3 py-2 rounded-lg bg-red-50 text-red-700 border border-red-200 text-[9px] font-black uppercase tracking-widest hover:bg-red-100 transition-all">
                        <i class="fas fa-unlink"></i> Desvincular
                    </button>
                ` : ''}
            </div>
        </div>
        <div class="js-perif-motivo-panel hidden bg-amber-50 border border-amber-200 rounded-xl p-3 space-y-2">
            <label class="text-[9px] font-black text-amber-800 uppercase tracking-widest ml-1">Motivo de desvinculación *</label>
            <input type="text" maxlength="255" aria-label="Motivo de desvinculación"
                   class="js-perif-motivo-input w-full bg-white border border-amber-200 rounded-lg px-3 py-2.5 text-xs font-bold text-denim focus:ring-2 ring-amber-300 outline-none"
                   placeholder="Explica por qué se desvincula este periférico" />
            <p class="js-perif-motivo-error hidden text-[10px] font-bold text-red-600 ml-1">Debes indicar el motivo para desvincular el periférico.</p>
            <div class="flex flex-wrap justify-end gap-2">
                <button type="button" class="js-perif-cancelar min-h-[36px] px-3 py-2 rounded-lg bg-white border border-denim/15 text-denim text-[9px] font-black uppercase tracking-widest hover:bg-eggshell transition-all">Cancelar</button>
                <button type="button" class="js-perif-confirmar min-h-[36px] px-3 py-2 rounded-lg bg-red-600 text-white text-[9px] font-black uppercase tracking-widest hover:bg-red-700 transition-all">Confirmar desvinculación</button>
            </div>
        </div>
        <div class="js-perif-pendiente hidden bg-red-50 border border-red-200 rounded-xl px-3 py-2.5"></div>
    `;

    if (idEnlace <= 0) {
        return fila;
    }

    const botonDesvincular = fila.querySelector('.js-perif-desvincular');
    const panel = fila.querySelector('.js-perif-motivo-panel');
    const input = fila.querySelector('.js-perif-motivo-input');
    const error = fila.querySelector('.js-perif-motivo-error');
    const botonCancelar = fila.querySelector('.js-perif-cancelar');
    const botonConfirmar = fila.querySelector('.js-perif-confirmar');
    const pendiente = fila.querySelector('.js-perif-pendiente');

    botonDesvincular.addEventListener('click', function () {
        panel.classList.remove('hidden');
        botonDesvincular.disabled = true;
        botonDesvincular.classList.add('opacity-50');
        input.value = '';
        error.classList.add('hidden');
        input.focus();
    });

    botonCancelar.addEventListener('click', function () {
        panel.classList.add('hidden');
        error.classList.add('hidden');
        botonDesvincular.disabled = false;
        botonDesvincular.classList.remove('opacity-50');
    });

    botonConfirmar.addEventListener('click', function () {
        const motivo = input.value.trim();
        if (motivo === '') {
            error.classList.remove('hidden');
            input.focus();
            return;
        }

        const inputId = document.createElement('input');
        inputId.type = 'hidden';
        inputId.name = 'perifericos_eliminar[]';
        inputId.value = String(idEnlace);

        const inputMotivo = document.createElement('input');
        inputMotivo.type = 'hidden';
        inputMotivo.name = 'perifericos_motivo[' + idEnlace + ']';
        inputMotivo.value = motivo;

        fila.appendChild(inputId);
        fila.appendChild(inputMotivo);
        panel.classList.add('hidden');
        botonDesvincular.classList.add('hidden');
        pendiente.innerHTML = `
            <p class="text-[10px] font-black text-red-700 uppercase tracking-wider">Se desvinculará al guardar los cambios</p>
            <p class="text-[10px] font-bold text-denim/70 mt-1 break-words">Motivo: ${escapeHtmlPeriferico(motivo)}</p>
        `;
        pendiente.classList.remove('hidden');
    });

    return fila;
}

function cargarPerifericosEdicion(activo) {
    const seccion = document.getElementById('editar-seccion-perifericos');
    const existentes = document.getElementById('editar-perifericos-existentes');
    const nuevos = document.getElementById('editar-perifericos-nuevos');
    if (!seccion || !existentes || !nuevos) return;

    existentes.innerHTML = '';
    nuevos.innerHTML = '';

    const perifericos = Array.isArray(activo.perifericos) ? activo.perifericos : [];
    const categoria = String(activo.id_categoria || '');
    const mostrar = categoria === '6'
        || categoria === '1'
        || String(activo.subcategoria_slug || '') === 'computador'
        || perifericos.length > 0;
    seccion.classList.toggle('hidden', !mostrar);
    if (!mostrar) return;

    perifericos.forEach(function (periferico) {
        existentes.appendChild(crearFilaPerifericoExistente(periferico));
    });
}

function editarActivo(id) {
    const a = MAPA_ACTIVOS[id];
    if (!a) return;

    document.getElementById('editar-id').value = a.id;
    document.getElementById('editar-activo-subtitulo').textContent = (a.codigo || 'Sin código') + ' · ID ' + a.id;
    document.getElementById('editar-nombre').value = a.nombre_activo || '';
    solicitudSerialEdicion++;
    const serialInput = document.getElementById('editar-serial');
    const generarSerialCheckbox = document.getElementById('editar-generar-serial');
    const generarSerialWrap = document.getElementById('editar-generar-serial-wrap');
    const serialAyuda = document.getElementById('editar-serial-ayuda');
    const serialActual = String(a.serial || '').trim();
    const puedeGenerarSerial = serialActual === '';
    serialInput.disabled = false;
    serialInput.value = serialActual;
    generarSerialCheckbox.checked = false;
    generarSerialCheckbox.disabled = !puedeGenerarSerial;
    if (generarSerialWrap) {
        generarSerialWrap.classList.toggle('hidden', !puedeGenerarSerial);
        generarSerialWrap.classList.toggle('flex', puedeGenerarSerial);
    }
    if (serialAyuda) {
        serialAyuda.textContent = puedeGenerarSerial
            ? 'El activo no tiene serial registrado. Puedes generarlo automáticamente.'
            : 'El serial se conserva si se deja vacío. El código del activo no cambia una vez creado.';
    }
    document.getElementById('editar-valor').value = a.valor_unitario ?? '';
    document.getElementById('editar-vida').value = a.vida_util_anos ?? '';
    document.getElementById('editar-observaciones').value = a.observaciones || '';
    document.getElementById('editar-motivo').value = '';
    document.getElementById('modalEditarActivo').dataset.fechaIncorporacion = a.fecha_incorporacion || '';
    const checkGarantia = document.getElementById('editar-tiene-garantia');
    if (checkGarantia) checkGarantia.checked = String(a.tiene_garantia) === '1';
    const mesesGarantia = document.getElementById('editar-garantia-meses');
    if (mesesGarantia) mesesGarantia.value = a.garantia_meses ?? '';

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
    actualizarGarantiaEdicion();
    cargarPerifericosEdicion(a);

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

document.getElementById('editar-generar-serial')?.addEventListener('change', function () {
    const checkbox = this;
    const input = document.getElementById('editar-serial');
    if (!input) return;

    if (!checkbox.checked) {
        solicitudSerialEdicion++;
        input.disabled = false;
        input.value = '';
        input.focus();
        return;
    }

    const solicitudActual = ++solicitudSerialEdicion;
    input.value = 'Generando...';
    input.disabled = true;

    fetch('/inventario/fisico/siguiente-serial', {
        headers: { 'Accept': 'application/json' }
    })
        .then(function (respuesta) {
            if (!respuesta.ok) throw new Error('HTTP ' + respuesta.status);
            return respuesta.json();
        })
        .then(function (datos) {
            if (solicitudActual !== solicitudSerialEdicion || !checkbox.checked) return;
            input.value = datos.serial || '';
            if (datos.serial && window.appAlert) {
                appAlert({
                    icon: 'success',
                    title: 'Serial automático generado',
                    text: 'Se asignará el serial ' + datos.serial + ' al guardar los cambios.'
                });
            }
        })
        .catch(function () {
            if (solicitudActual !== solicitudSerialEdicion) return;
            checkbox.checked = false;
            input.disabled = false;
            input.value = '';
            if (window.appAlert) {
                appAlert({
                    icon: 'error',
                    title: 'No se pudo generar el serial',
                    text: 'Intenta nuevamente o escribe el serial manualmente.'
                });
            }
        });
});

document.querySelector('#modalEditarActivo form')?.addEventListener('submit', function (event) {
    const form = event.currentTarget;
    const input = document.getElementById('editar-serial');
    const checkbox = document.getElementById('editar-generar-serial');
    const wrap = document.getElementById('editar-generar-serial-wrap');
    if (!input || !checkbox || !wrap || wrap.classList.contains('hidden')) return;
    if (form.dataset.serialConfirmado === '1') {
        delete form.dataset.serialConfirmado;
        return;
    }
    if (checkbox.checked || input.value.trim() !== '') return;

    event.preventDefault();
    event.stopPropagation();

    const continuar = function () {
        checkbox.checked = true;
        form.dataset.serialConfirmado = '1';
        if (typeof form.requestSubmit === 'function') {
            form.requestSubmit();
        } else {
            form.submit();
        }
    };

    if (typeof window.appConfirm === 'function') {
        window.appConfirm({
            icon: 'question',
            title: 'Serial vacío',
            text: 'El activo no tiene serial. Se generará automáticamente un serial SN al guardar los cambios. ¿Deseas continuar?',
            confirmText: 'Generar y guardar',
            cancelText: 'Cancelar'
        }).then(function (confirmado) {
            if (confirmado) continuar();
        });
    } else if (window.confirm('El activo no tiene serial. Se generará automáticamente al guardar. ¿Continuar?')) {
        continuar();
    }
}, true);

document.getElementById('editar-estado')?.addEventListener('change', actualizarMotivoEdicion);
document.getElementById('editar-tiene-garantia')?.addEventListener('change', actualizarGarantiaEdicion);
document.getElementById('editar-garantia-meses')?.addEventListener('input', actualizarGarantiaEdicion);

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
        novedad: ['Novedad registrada', 'La novedad quedó guardada en el historial del activo.'],
        novedad_revision: ['Novedad registrada', 'La novedad quedó guardada y se notificó a los administradores para revisión.'],
    };
    if (mensajes[p.get('msg')]) {
        appAlert({ icon: 'success', title: mensajes[p.get('msg')][0], text: mensajes[p.get('msg')][1] });
        window.history.replaceState({}, document.title, '/inventario/fisico');
    }
});
</script>