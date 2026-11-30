<div id="modalNuevaCotizacion" class="hidden fixed inset-0 z-[999] flex items-start pt-10 justify-center bg-denim/20 backdrop-blur-[2px] p-4">
    <div class="bg-white rounded-[3rem] shadow-2xl w-full max-w-2xl p-8 lg:p-12 relative animate-in zoom-in duration-300 max-h-[90vh] overflow-y-auto">

        <button onclick="cerrarModalCotizacion()" class="absolute top-8 right-8 text-denim/20 hover:text-denim">
            <i class="fas fa-times text-xl"></i>
        </button>

        <div class="modal-scrollbar overflow-y-auto max-h-[calc(90vh-6rem)] pr-2 mr-2 mt-4">

        <h2 class="text-2xl font-black text-denim mb-1">Calculadora de Alquiler</h2>
        <p class="text-[10px] font-bold text-denim/40 uppercase tracking-widest mb-8">Cotización y estimación de costos</p>

        <form action="/alquileres/guardar" method="POST" class="space-y-8">
            <?= \App\Security\Csrf::field() ?>

            <div class="space-y-2">
                <label class="text-[10px] font-black text-denim/60 uppercase tracking-[0.2em] ml-1">Tipo de Activo *</label>
                <select required id="inventario-select-alquiler" onchange="actualizarStockAlquiler()"
                    class="w-full bg-eggshell/40 border border-denim/10 rounded-2xl px-5 py-4 text-sm font-bold text-denim outline-none focus:ring-2 focus:ring-cerulean/20 transition-all appearance-none">
                    <option value="">Seleccionar...</option>
                    <?php foreach ($inventarios as $inv): ?>
                        <option value="<?= $inv['id_inventario'] ?>" 
                                data-disponibles="<?= $inv['unidades_disponibles'] ?>"
                                data-tarifa="45000">
                            <?= htmlspecialchars($inv['nombre']) ?> (<?= $inv['unidades_disponibles'] ?> disponibles)
                        </option>
                    <?php endforeach; ?>
                </select>
                <input type="hidden" name="id_inventario" id="id-inventario-hidden">
            </div>

            <div class="space-y-2">
                <label class="text-[10px] font-black text-denim/60 uppercase tracking-[0.2em] ml-1">Cantidad de Unidades *</label>
                <input required name="cantidad" type="number" id="cantidad-input-alquiler" value="1" min="1" oninput="calcularTotalAlquiler()"
                    class="w-full bg-eggshell/40 border border-denim/10 rounded-2xl px-5 py-4 text-sm font-bold text-denim outline-none focus:ring-2 focus:ring-cerulean/20 transition-all" />
                <p class="text-[9px] text-denim/50 ml-1">Unidades disponibles: <span id="stock-disponible-alquiler">-</span></p>
            </div>

            <div class="space-y-2">
                <label class="text-[10px] font-black text-denim/60 uppercase tracking-[0.2em] ml-1">Cliente *</label>
                <input required name="cliente" type="text" placeholder="Nombre del cliente o empresa"
                    class="w-full bg-eggshell/40 border border-denim/10 rounded-2xl px-5 py-4 text-sm font-bold text-denim outline-none focus:ring-2 focus:ring-cerulean/20 transition-all" />
            </div>

            <div class="space-y-2">
                <label class="text-[10px] font-black text-denim/60 uppercase tracking-[0.2em] ml-1">Proyecto (Opcional)</label>
                <input name="proyecto" type="text" placeholder="Nombre del proyecto"
                    class="w-full bg-eggshell/40 border border-denim/10 rounded-2xl px-5 py-4 text-sm font-bold text-denim outline-none focus:ring-2 focus:ring-cerulean/20 transition-all" />
            </div>

            <div class="space-y-2">
                <label class="text-[10px] font-black text-denim/60 uppercase tracking-[0.2em] ml-1">Cantidad de Días *</label>
                <input required name="dias" type="number" id="dias-input-alquiler" value="1" min="1" oninput="calcularTotalAlquiler()"
                    class="w-full bg-eggshell/40 border border-denim/10 rounded-2xl px-5 py-4 text-sm font-bold text-denim outline-none focus:ring-2 focus:ring-cerulean/20 transition-all" />
            </div>

            <div class="bg-white p-8 rounded-[2rem] border border-denim/10 shadow-lg space-y-4">
                <h4 class="text-[10px] font-black text-cerulean uppercase tracking-[0.2em] mb-4 border-b border-denim/5 pb-4">Resumen Económico</h4>

                <div class="flex justify-between text-sm font-bold text-denim/70">
                    <span>Subtotal (<span id="dias-texto-alquiler">1</span> días × <span id="cantidad-texto-alquiler">1</span> unid.)</span>
                    <span>$<span id="subtotal-texto-alquiler">0</span></span>
                </div>

                <div class="flex justify-between text-sm font-bold text-denim/70 border-b border-denim/5 pb-4">
                    <span>IVA (19%)</span>
                    <span>$<span id="iva-texto-alquiler">0</span></span>
                </div>

                <div class="flex justify-between text-xl font-black text-denim pt-2 items-center">
                    <span>Total Estimado</span>
                    <span class="text-2xl">$<span id="total-texto-alquiler">0</span></span>
                </div>

                <input type="hidden" name="subtotal" id="subtotal-hidden-alquiler">
                <input type="hidden" name="iva" id="iva-hidden-alquiler">
                <input type="hidden" name="total" id="total-hidden-alquiler">
            </div>

            <div class="flex space-x-4 pt-4">
                <button type="button" onclick="cerrarModalCotizacion()"
                    class="px-8 py-4 bg-eggshell text-denim rounded-2xl text-[10px] font-black uppercase tracking-widest hover:brightness-95 transition-all">
                    Cancelar
                </button>
                <button type="submit"
                    class="flex-1 py-4 bg-denim text-white rounded-2xl text-[10px] font-black uppercase tracking-widest shadow-xl flex items-center justify-center space-x-2 hover:scale-[1.02] active:scale-95 transition-all">
                    <i class="far fa-file-alt"></i>
                    <span>Generar Cotización PDF</span>
                </button>
            </div>
        </form>
        </div>
    </div>
</div>

<script>
function actualizarStockAlquiler() {
    const inventarioSelect = document.getElementById('inventario-select-alquiler');
    const cantidadInput = document.getElementById('cantidad-input-alquiler');
    const stockDisplay = document.getElementById('stock-disponible-alquiler');
    const idHidden = document.getElementById('id-inventario-hidden');
    
    const selectedOption = inventarioSelect.options[inventarioSelect.selectedIndex];
    const disponibles = parseInt(selectedOption.getAttribute('data-disponibles')) || 0;
    const idInventario = selectedOption.value;
    
    stockDisplay.textContent = disponibles;
    idHidden.value = idInventario;
    
    // Validar cantidad
    if (parseInt(cantidadInput.value) > disponibles) {
        cantidadInput.value = disponibles;
        if (disponibles > 0) {
            appAlert({
                icon: 'warning',
                title: 'Stock insuficiente',
                text: `Solo hay ${disponibles} unidades disponibles.`
            });
        }
    }
    
    cantidadInput.max = disponibles;
    calcularTotalAlquiler();
}

function calcularTotalAlquiler() {
    const inventarioSelect = document.getElementById('inventario-select-alquiler');
    const diasInput = document.getElementById('dias-input-alquiler');
    const cantidadInput = document.getElementById('cantidad-input-alquiler');
    
    const selectedOption = inventarioSelect.options[inventarioSelect.selectedIndex];
    const tarifa = parseFloat(selectedOption.getAttribute('data-tarifa')) || 0;
    const disponibles = parseInt(selectedOption.getAttribute('data-disponibles')) || 0;
    const dias = parseInt(diasInput.value) || 1;
    const cantidad = parseInt(cantidadInput.value) || 1;
    
    // Validar cantidad
    if (cantidad > disponibles) {
        cantidadInput.value = disponibles;
        return;
    }
    
    const subtotal = tarifa * dias * cantidad;
    const iva = subtotal * 0.19;
    const total = subtotal + iva;
    
    // Actualizar textos
    document.getElementById('dias-texto-alquiler').textContent = dias;
    document.getElementById('cantidad-texto-alquiler').textContent = cantidad;
    document.getElementById('subtotal-texto-alquiler').textContent = subtotal.toLocaleString('es-CO');
    document.getElementById('iva-texto-alquiler').textContent = Math.round(iva).toLocaleString('es-CO');
    document.getElementById('total-texto-alquiler').textContent = Math.round(total).toLocaleString('es-CO');
    
    // Actualizar campos ocultos
    document.getElementById('subtotal-hidden-alquiler').value = subtotal;
    document.getElementById('iva-hidden-alquiler').value = Math.round(iva);
    document.getElementById('total-hidden-alquiler').value = Math.round(total);
}

// Validar cantidad en tiempo real
document.getElementById('cantidad-input-alquiler')?.addEventListener('input', function() {
    const inventarioSelect = document.getElementById('inventario-select-alquiler');
    const selectedOption = inventarioSelect.options[inventarioSelect.selectedIndex];
    const disponibles = parseInt(selectedOption.getAttribute('data-disponibles')) || 0;
    const cantidad = parseInt(this.value) || 1;
    
    if (cantidad > disponibles) {
        this.value = disponibles;
        appAlert({
            icon: 'warning',
            title: 'Stock insuficiente',
            text: `Solo hay ${disponibles} unidades disponibles.`
        });
    }
    calcularTotalAlquiler();
});
</script>
