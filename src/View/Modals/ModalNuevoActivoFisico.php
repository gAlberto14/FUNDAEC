<div id="modalNuevoActivo" class="hidden fixed inset-0 z-[999] flex items-center justify-center bg-denim/20 backdrop-blur-sm p-4">
    <div class="bg-white rounded-[3rem] shadow-2xl w-full max-w-5xl max-h-[90vh] overflow-hidden p-8 lg:p-12 relative animate-in zoom-in duration-300">
        
        <button onclick="cerrarModalNuevoActivo()" class="absolute top-8 right-8 text-denim/20 hover:text-denim">
            <i class="fas fa-times text-xl"></i>
        </button>

        <div class="modal-scrollbar overflow-y-auto max-h-[calc(90vh-6rem)] pr-2 mr-2 mt-4">

        <h2 class="text-2xl font-black text-denim mb-1">Registrar Lote de Activos</h2>
        <p class="text-[10px] font-bold text-denim/40 uppercase tracking-widest mb-8">Ingreso múltiple de hardware al sistema</p>

        <form action="/inventario/fisico/guardar" method="POST" class="space-y-8" id="formNuevoActivo">
            
            <!-- Sección: Datos Generales -->
            <div class="border-l-4 border-cerulean pl-6">
                <h3 class="text-sm font-black text-denim uppercase tracking-widest mb-4">Datos Generales del Lote</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-1.5 md:col-span-2">
                        <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Nombre del Inventario *</label>
                        <input required name="nombre_inventario" type="text" placeholder="Ej: Laptop Dell Precision 5550" 
                               class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30" />
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Ubicación (Municipio / Sede / Piso / Área) *</label>
                        <select required name="id_area" class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30">
                            <option value="">Seleccionar...</option>
                            <?php foreach ($ubicaciones as $ubi): ?>
                                <option value="<?= $ubi['id_area'] ?>">
                                    <?= htmlspecialchars(($ubi['nombre_municipio'] ?? '') . ' / ' . ($ubi['nombre_sede'] ?? '') . ' / ' . ($ubi['nombre_piso'] ?? '') . ' / ' . ($ubi['nombre_area'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Cantidad de Unidades *</label>
                        <input required name="cantidad" id="cantidad-input" type="number" value="1" min="1" max="100" onchange="generarCamposUnidades()"
                               class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30" />
                        <p class="text-[9px] text-denim/50 ml-1">Se crearán <span id="cantidad-texto">1</span> registro(s) individual(es)</p>
                    </div>
                </div>
            </div>

            <!-- Sección: Detalles del Activo -->
            <div class="border-l-4 border-keylime pl-6">
                <h3 class="text-sm font-black text-denim uppercase tracking-widest mb-4">Detalles Comunes del Activo</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    
                    <div class="space-y-1.5">
                        <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Nombre del Activo *</label>
                        <input required name="nombre_activo" type="text" placeholder="Ej: MacBook Pro 16 M3" 
                               class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30" />
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Subcategoría *</label>
                        <select required name="id_categoria" class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30">
                            <option value="">Seleccionar...</option>
                            <?php foreach ($categorias as $cat): ?>
                                <option value="<?= $cat['id_categoria'] ?>">
                                    <?= htmlspecialchars(($cat['nombre_padre'] ?? '') . ' / ' . $cat['nombre_categoria'], ENT_QUOTES, 'UTF-8') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Marca *</label>
                        <select required name="marca" class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30">
                            <option value="">Seleccionar...</option>
                            <?php foreach ($marcas as $mar): ?>
                                <option value="<?= $mar['mar_id'] ?>"><?= $mar['mar_nombre'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Modelo *</label>
                        <select required name="modelo" class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30">
                            <option value="">Seleccionar...</option>
                            <?php foreach ($modelos as $mod): ?>
                                <option value="<?= $mod['mod_id'] ?>"><?= $mod['mod_nombre'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Prefijo de Código</label>
                        <input name="codigo_prefijo" type="text" value="FD" placeholder="FD" maxlength="10"
                               class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30" />
                        <p class="text-[9px] text-denim/50 ml-1">Los códigos se generarán automáticamente</p>
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Fecha de Incorporación *</label>
                        <input required name="fecha_incorporacion" type="date" value="<?= date('Y-m-d') ?>"
                               class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30" />
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Valor Unitario</label>
                        <input name="valor_unitario" type="number" step="0.01" placeholder="0.00" 
                               class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30" />
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Vida Útil (Años)</label>
                        <input name="vida_util_anos" type="number" value="5" min="1" max="20"
                               class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30" />
                    </div>
                </div>
            </div>

            <!-- Sección: Números de Serie Individuales (dinámico) -->
            <div id="seccion-seriales" class="border-l-4 border-olympic pl-6 hidden">
                <h3 class="text-sm font-black text-denim uppercase tracking-widest mb-4">
                    <i class="fas fa-barcode mr-2 text-olympic"></i>
                    Números de Serie por Unidad (Opcional)
                </h3>
                <p class="text-[10px] text-denim/60 mb-4">Si no ingresas seriales, se generarán automáticamente</p>
                <div id="campos-seriales" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <!-- Se generarán dinámicamente -->
                </div>
            </div>

            <div class="flex justify-end space-x-3 pt-6 border-t border-denim/10">
                <button type="button" onclick="cerrarModalNuevoActivo()" 
                        class="px-6 py-3 bg-eggshell text-denim font-black rounded-lg text-[10px] uppercase tracking-widest hover:bg-denim/5 transition-all">
                    Cancelar
                </button>
                <button type="submit" 
                        class="px-10 py-3 bg-denim text-white rounded-lg text-[10px] font-black uppercase tracking-widest shadow-xl hover:scale-[1.02] active:scale-95 transition-all">
                    <i class="fas fa-save mr-2"></i>
                    Guardar Lote en Sistema
                </button>
            </div>
        </form>
        </div>
    </div>
</div>

<script>
function generarCamposUnidades() {
    const cantidad = parseInt(document.getElementById('cantidad-input').value) || 1;
    document.getElementById('cantidad-texto').textContent = cantidad;
    
    const seccionSeriales = document.getElementById('seccion-seriales');
    const camposSeriales = document.getElementById('campos-seriales');
    
    if (cantidad > 1) {
        seccionSeriales.classList.remove('hidden');
        camposSeriales.innerHTML = '';
        
        for (let i = 1; i <= cantidad; i++) {
            const div = document.createElement('div');
            div.className = 'space-y-1.5';
            div.innerHTML = `
                <label class="text-[9px] font-black text-denim/70 uppercase tracking-widest ml-1">Unidad #${i}</label>
                <input name="serial_${i}" type="text" placeholder="SN-OPCIONAL-${i}" 
                       class="w-full bg-eggshell/30 border border-denim/10 rounded-lg px-3 py-2.5 text-xs font-bold text-denim focus:ring-1 ring-olympic/30" />
            `;
            camposSeriales.appendChild(div);
        }
    } else {
        seccionSeriales.classList.add('hidden');
    }
}
</script>