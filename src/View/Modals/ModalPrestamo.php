<div id="modalNuevoPrestamo" class="hidden fixed inset-0 z-[999] flex items-start pt-10 justify-center bg-denim/20 backdrop-blur-[2px] p-4">
    <div class="bg-white rounded-[3rem] shadow-2xl w-full max-w-2xl p-8 lg:p-12 relative animate-in zoom-in duration-300 max-h-[90vh] overflow-hidden">
        
        <button onclick="cerrarModalPrestamo()" class="absolute top-8 right-8 text-denim/20 hover:text-denim">
            <i class="fas fa-times text-xl"></i>
        </button>

        <div class="modal-scrollbar overflow-y-auto max-h-[calc(90vh-6rem)] pr-2 mr-2 mt-4">

        <h2 class="text-2xl font-black text-denim mb-1">Registrar Nuevo Préstamo</h2>
        <p class="text-[10px] font-bold text-denim/40 uppercase tracking-widest mb-8">Asignación temporal de activos</p>

        <form action="/prestamos/guardar" method="POST" class="space-y-6">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                
                <div class="space-y-1.5 md:col-span-2">
                    <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Seleccionar Activo *</label>
                    <select required name="activo_id" id="activo-select-prestamo" onchange="mostrarStockPrestamo()" 
                            class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 focus:ring-cerulean/30 outline-none appearance-none transition-all">
                        <option value="">Buscar activo disponible...</option>
                        <?php foreach($activos as $activo): ?>
                            <option value="<?= $activo['id'] ?>" data-stock="<?= $activo['stock'] ?>">
                                <?= htmlspecialchars($activo['nombre_activo']) ?> (<?= $activo['codigo'] ?>) - Stock: <?= $activo['stock'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="space-y-1.5 md:col-span-2">
                    <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Cantidad *</label>
                    <input required name="cantidad" type="number" id="cantidad-input-prestamo" value="1" min="1" 
                           class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 focus:ring-cerulean/30 outline-none transition-all" />
                    <p class="text-[9px] text-denim/50 ml-1">Stock disponible: <span id="stock-disponible-prestamo">-</span></p>
                </div>

                <div class="space-y-1.5 md:col-span-2">
                    <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Colaborador Responsable *</label>
                    <input required name="responsable" type="text" placeholder="Nombre completo del responsable" 
                           class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 focus:ring-cerulean/30 outline-none transition-all" />
                </div>

                <div class="space-y-1.5">
                    <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Fecha de Salida *</label>
                    <input required name="fecha_inicio" type="date" value="<?= date('Y-m-d') ?>"
                           class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 focus:ring-cerulean/30 outline-none transition-all" />
                </div>

                <div class="space-y-1.5">
                    <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Fecha Estimada Retorno *</label>
                    <input required name="fecha_fin" type="date" min="<?= date('Y-m-d') ?>"
                           class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 focus:ring-cerulean/30 outline-none transition-all" />
                </div>

                <div class="md:col-span-2 space-y-1.5">
                    <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Motivo del Préstamo / Destino *</label>
                    <textarea required name="motivo" rows="3" 
                              class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3 text-sm font-bold text-denim resize-none focus:ring-2 focus:ring-cerulean/30 outline-none transition-all" 
                              placeholder="Ej: Evento académico en Sede Norte..."></textarea>
                </div>
            </div>

            <div class="flex justify-end space-x-3 pt-6 border-t border-denim/10">
                <button type="button" onclick="cerrarModalPrestamo()" 
                        class="px-6 py-3 bg-eggshell text-denim font-black rounded-lg text-[10px] uppercase tracking-widest hover:bg-denim/5 transition-all">
                    Cancelar
                </button>
                <button type="submit" 
                        class="px-10 py-3 bg-denim text-white rounded-lg text-[10px] font-black uppercase tracking-widest shadow-xl hover:scale-[1.02] active:scale-95 transition-all">
                    Confirmar Registro
                </button>
            </div>
        </form>
        </div>
    </div>
</div>

<script>
function mostrarStockPrestamo() {
    const activoSelect = document.getElementById('activo-select-prestamo');
    const cantidadInput = document.getElementById('cantidad-input-prestamo');
    const stockDisplay = document.getElementById('stock-disponible-prestamo');
    
    const selectedOption = activoSelect.options[activoSelect.selectedIndex];
    const stock = parseInt(selectedOption.getAttribute('data-stock')) || 0;
    
    stockDisplay.textContent = stock;
    
    // Validar cantidad
    if (parseInt(cantidadInput.value) > stock) {
        cantidadInput.value = stock;
        if (stock > 0) {
            appAlert({ icon: 'warning', title: 'Stock insuficiente', text: `Solo hay ${stock} unidades disponibles` });
        }
    }
    
    // Ajustar max del input
    cantidadInput.max = stock;
}

// Validar cantidad en tiempo real
document.getElementById('cantidad-input-prestamo')?.addEventListener('input', function() {
    const activoSelect = document.getElementById('activo-select-prestamo');
    const selectedOption = activoSelect.options[activoSelect.selectedIndex];
    const stock = parseInt(selectedOption.getAttribute('data-stock')) || 0;
    const cantidad = parseInt(this.value) || 1;
    
    if (cantidad > stock) {
        this.value = stock;
        appAlert({ icon: 'warning', title: 'Stock insuficiente', text: `Solo hay ${stock} unidades disponibles` });
    }
});
</script>
