<div id="modalDetalleLog" class="hidden fixed inset-0 bg-black/60 backdrop-blur-sm z-50 flex items-center justify-center p-4 animate-in fade-in duration-300">
    <div class="ui-modal bg-white rounded-[3rem] max-w-3xl w-full max-h-[90vh] overflow-y-auto shadow-2xl animate-in zoom-in duration-300">
        <div class="p-8 lg:p-12">
            <!-- Header -->
            <div class="flex items-center justify-between mb-8 pb-6 border-b border-denim/10">
                <div class="flex items-center space-x-4">
                    <div class="w-14 h-14 rounded-2xl bg-denim/5 flex items-center justify-center text-denim border border-denim/10">
                        <i class="fas fa-database text-2xl"></i>
                    </div>
                    <div>
                        <h2 class="text-2xl font-black text-denim tracking-tight">Inspector de Registro</h2>
                        <p class="text-[10px] font-bold text-denim/40 uppercase tracking-widest mt-1">Detalle Inmutable de Auditoría</p>
                    </div>
                </div>
                <button type="button" onclick="cerrarDetalleLog()" class="w-10 h-10 rounded-xl bg-denim/5 hover:bg-denim/10 flex items-center justify-center text-denim/60 hover:text-denim transition-all" aria-label="Cerrar ventana">
                    <i class="fas fa-times"></i>
                </button>
            </div>

            <!-- Content -->
            <div class="space-y-6">
                <!-- ID y Timestamp -->
                <div class="flex items-center space-x-4 pb-6 border-b border-denim/5">
                    <div class="w-16 h-16 rounded-2xl bg-denim/5 flex items-center justify-center text-denim border border-denim/10 shrink-0">
                        <i class="fas fa-database text-2xl"></i>
                    </div>
                    <div>
                        <h3 id="logId" class="font-mono text-xl font-black text-denim tracking-tight">LOG-0000</h3>
                        <div class="flex items-center space-x-2 mt-1 text-[10px] font-bold text-denim/40 uppercase tracking-widest">
                            <i class="fas fa-clock text-xs"></i>
                            <span id="logTimestamp">--</span>
                        </div>
                    </div>
                </div>

                <!-- Grid de Información -->
                <div class="grid grid-cols-2 gap-4">
                    <!-- Autor -->
                    <div class="bg-eggshell/40 p-4 rounded-2xl border border-denim/5 space-y-1">
                        <p class="text-[9px] font-black text-denim/40 uppercase tracking-widest">Autor de Modificación</p>
                        <p id="logUsuario" class="text-sm font-black text-denim flex items-center">
                            <i class="fas fa-user mr-2 opacity-50 text-sm"></i>
                            --
                        </p>
                    </div>

                    <!-- Módulo -->
                    <div class="bg-eggshell/40 p-4 rounded-2xl border border-denim/5 space-y-1">
                        <p class="text-[9px] font-black text-denim/40 uppercase tracking-widest">Módulo Afectado</p>
                        <p id="logModulo" class="text-sm font-black text-denim flex items-center">
                            <i class="fas fa-layer-group mr-2 opacity-50 text-sm"></i>
                            --
                        </p>
                    </div>

                    <!-- Tipo de Acción -->
                    <div class="bg-eggshell/40 p-4 rounded-2xl border border-denim/5 space-y-1">
                        <p class="text-[9px] font-black text-denim/40 uppercase tracking-widest">Tipo de Acción</p>
                        <span id="logAccion" class="inline-block px-3 py-1 mt-1 border rounded-lg text-[9px] font-black uppercase tracking-widest bg-gray-100 text-gray-700 border-gray-200">
                            --
                        </span>
                    </div>

                    <!-- Estado -->
                    <div class="bg-eggshell/40 p-4 rounded-2xl border border-denim/5 space-y-1">
                        <p class="text-[9px] font-black text-denim/40 uppercase tracking-widest">Estado de Ejecución</p>
                        <div class="flex items-center space-x-2 mt-1.5">
                            <div class="w-2 h-2 rounded-full bg-green-500 shadow-[0_0_10px_#22c55e]"></div>
                            <span class="text-[11px] font-black text-denim uppercase tracking-widest">Completado</span>
                        </div>
                    </div>
                </div>

                <!-- Detalle Técnico -->
                <div class="bg-eggshell/40 p-6 rounded-3xl border border-denim/5 space-y-2">
                    <p class="text-[9px] font-black text-denim/40 uppercase tracking-widest mb-3">Detalle Técnico (Carga útil)</p>
                    <p id="logDetalle" class="text-sm font-medium text-denim/80 leading-relaxed font-mono bg-white p-4 rounded-2xl border border-denim/5">
                        Sin detalles adicionales
                    </p>
                </div>

                <!-- Footer -->
                <div class="flex justify-between items-center pt-4 border-t border-denim/5 ui-modal-footer">
                    <div class="flex items-center space-x-2 text-[9px] font-bold text-denim/30 uppercase tracking-widest">
                        <i class="fas fa-shield-alt text-xs"></i>
                        <span>Registro Verificado ISO/IEC 27001</span>
                    </div>
                    <button onclick="cerrarDetalleLog()" class="px-8 py-3.5 bg-denim text-white rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-cerulean transition-all">
                        Cerrar Inspector
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>