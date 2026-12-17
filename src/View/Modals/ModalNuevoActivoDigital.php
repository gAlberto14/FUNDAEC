<div id="modalNuevoActivoDigital" class="hidden fixed inset-0 z-[999] flex items-start pt-10 justify-center bg-denim/20 backdrop-blur-[2px] p-4">
    <div class="bg-white rounded-[3rem] shadow-2xl w-full max-w-3xl p-8 lg:p-12 relative animate-in zoom-in duration-300 max-h-[90vh] overflow-hidden">
        
        <button onclick="cerrarModalActivoDigital()" class="absolute top-8 right-8 text-denim/20 hover:text-denim">
            <i class="fas fa-times text-xl"></i>
        </button>

        <div class="modal-scrollbar overflow-y-auto max-h-[calc(90vh-6rem)] pr-2 mr-2 mt-4">

        <h2 class="text-2xl font-black text-denim mb-1">Registrar Nueva Licencia</h2>
        <p class="text-[10px] font-bold text-denim/40 uppercase tracking-widest mb-8">Software y servicios digitales</p>

        <div id="modalNuevoActivoDigitalError"
            class="hidden rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm font-bold text-red-700 mb-6"
            role="alert"></div>

        <form id="formNuevoActivoDigital" action="/inventario/digital/guardar" method="POST" class="space-y-8">
            <?= \App\Security\Csrf::field() ?>
            
            <!-- Sección: Datos Generales del Inventario -->
            <div class="border-l-4 border-cerulean pl-6 space-y-6">
                <h3 class="text-xs font-black text-denim uppercase tracking-widest">Datos Generales</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-1.5 md:col-span-2">
                        <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Nombre del Inventario *</label>
                        <input required name="nombre_inventario" type="text" placeholder="Ej: Adobe Creative Cloud - Corporativo" 
                               class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 focus:ring-cerulean/30 outline-none transition-all" />
                    </div>
                </div>
            </div>

            <!-- Sección: Detalles de la Licencia Digital -->
            <div class="border-l-4 border-keylime pl-6 space-y-6">
                <h3 class="text-xs font-black text-denim uppercase tracking-widest">Detalles de la Licencia</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    
                    <div class="space-y-1.5 md:col-span-2">
                        <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Nombre del Software/Servicio *</label>
                        <input required name="nombre_act_digital" type="text" placeholder="Ej: Microsoft 365 Business" 
                               class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 focus:ring-cerulean/30 outline-none transition-all" />
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Tipo de Servicio *</label>
                        <select required name="tipo_servicio" class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 focus:ring-cerulean/30 outline-none appearance-none transition-all">
                            <option value="">Seleccionar...</option>
                            <?php
                            foreach ($tiposServicio as $tipo) {
                                echo "<option value='{$tipo['tipo_servicio_id']}'>{$tipo['tipo_servicio_nombre']}</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Límite de Equipos</label>
                        <input name="limite_equipos" type="number" value="0" min="0" placeholder="0 = Sin límite"
                               class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 focus:ring-cerulean/30 outline-none transition-all" />
                        <p class="text-[9px] text-denim/50 ml-1 mt-1">Dejar en 0 para licencias sin límite</p>
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Fecha de Vencimiento</label>
                        <input name="fecha_vencimiento" type="date" 
                               class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 focus:ring-cerulean/30 outline-none transition-all" />
                        <p class="text-[9px] text-denim/50 ml-1 mt-1">Dejar vacío para licencias perpetuas</p>
                    </div>
                </div>
            </div>

            <div class="flex justify-end space-x-3 pt-6 border-t border-denim/10">
                <button type="button" onclick="cerrarModalActivoDigital()" 
                        class="px-6 py-3 bg-eggshell text-denim font-black rounded-lg text-[10px] uppercase tracking-widest hover:bg-denim/5 transition-all">
                    Cancelar
                </button>
                <button type="submit" 
                        class="px-10 py-3 bg-denim text-white rounded-lg text-[10px] font-black uppercase tracking-widest shadow-xl hover:scale-[1.02] active:scale-95 transition-all">
                    Guardar Activo Digital
                </button>
            </div>
        </form>
        </div>
    </div>
</div>
