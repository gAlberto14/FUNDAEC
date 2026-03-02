<!-- Modal para Nuevo Activo -->
<div id="modalNuevoActivo" class="hidden fixed inset-0 z-[999] flex items-center justify-center bg-denim/20 backdrop-blur-sm p-4">
    <div class="bg-white rounded-[3rem] shadow-2xl w-full max-w-4xl max-h-[90vh] overflow-hidden p-8 lg:p-12 relative animate-in zoom-in duration-300">
        
        <button onclick="cerrarModalNuevoActivo()" class="absolute top-8 right-8 text-denim/20 hover:text-denim">
            <i class="fas fa-times text-xl"></i>
        </button>

        <div class="modal-scrollbar overflow-y-auto max-h-[calc(90vh-6rem)] pr-2 mr-2 mt-4">

        <h2 class="text-2xl font-black text-denim mb-1">Registrar Nuevo Activo</h2>
        <p class="text-[10px] font-bold text-denim/40 uppercase tracking-widest mb-8">Ingreso de hardware al sistema</p>

        <form action="/inventario/fisico/guardar" method="POST" class="space-y-8">
            
            <!-- Sección: Datos Generales del Inventario -->
            <div class="border-l-4 border-cerulean pl-6">
                <h3 class="text-sm font-black text-denim uppercase tracking-widest mb-4">Datos Generales</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-1.5 md:col-span-2">
                        <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Nombre del Inventario *</label>
                        <input required name="nombre_inventario" type="text" placeholder="Ej: Laptop Dell Precision 5550" 
                               class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30" />
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Ubicación *</label>
                        <select required name="id_ubicacion" class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30">
                            <option value="">Seleccionar...</option>
                            <?php
                            foreach ($ubicaciones as $ubi) {
                                echo "<option value='{$ubi['id_ubicacion']}'>{$ubi['nombre_ubicacion']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Sección: Detalles del Activo Físico -->
            <div class="border-l-4 border-keylime pl-6">
                <h3 class="text-sm font-black text-denim uppercase tracking-widest mb-4">Detalles del Activo</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    
                    <div class="space-y-1.5">
                        <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Nombre del Activo *</label>
                        <input required name="nombre_activo" type="text" placeholder="Ej: MacBook Pro 16 M3" 
                               class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30" />
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Categoría *</label>
                        <select required name="id_categoria" class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30">
                            <option value="">Seleccionar...</option>
                            <?php
                            foreach ($categorias as $cat) {
                                echo "<option value='{$cat['id_categoria']}'>{$cat['nombre_categoria']}</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Marca *</label>
                        <select required name="marca" class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30">
                            <option value="">Seleccionar...</option>
                            <?php
                            foreach ($marcas as $mar) {
                                echo "<option value='{$mar['mar_id']}'>{$mar['mar_nombre']}</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Modelo *</label>
                        <select required name="modelo" class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30">
                            <option value="">Seleccionar...</option>
                            <?php
                            foreach ($modelos as $mod) {
                                echo "<option value='{$mod['mod_id']}'>{$mod['mod_nombre']}</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Número de Serie (SN)</label>
                        <input name="serial" type="text" placeholder="SN-8223-XP" 
                               class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30" />
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Código Interno</label>
                        <input name="codigo" type="text" placeholder="FD-EQ-001" 
                               class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30" />
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Stock *</label>
                        <input required name="stock" type="number" value="1" min="0"
                               class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30" />
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Fecha de Incorporación *</label>
                        <input required name="fecha_incorporacion" type="date" 
                               class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30" />
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Valor Unitario</label>
                        <input name="valor_unitario" type="number" step="0.01" placeholder="0.00" 
                               class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30" />
                    </div>
                </div>
            </div>

            <div class="flex justify-end space-x-3 pt-6 border-t border-denim/10">
                <button type="button" onclick="cerrarModalNuevoActivo()" 
                        class="px-6 py-3 bg-eggshell text-denim font-black rounded-lg text-[10px] uppercase tracking-widest hover:bg-denim/5 transition-all">
                    Cancelar
                </button>
                <button type="submit" 
                        class="px-10 py-3 bg-denim text-white rounded-lg text-[10px] font-black uppercase tracking-widest shadow-xl hover:scale-[1.02] active:scale-95 transition-all">
                    Guardar en Sistema
                </button>
            </div>
        </form>
        </div>
    </div>
</div>
