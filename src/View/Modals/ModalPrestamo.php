<div id="modalNuevoPrestamo" class="hidden fixed inset-0 z-[999] flex items-start pt-10 justify-center bg-denim/20 backdrop-blur-[2px] p-4">
    <div class="bg-white rounded-[3rem] shadow-2xl w-full max-w-2xl p-8 lg:p-12 relative animate-in zoom-in duration-300 max-h-[90vh] overflow-y-auto">
        
        <button onclick="cerrarModalPrestamo()" class="absolute top-8 right-8 text-denim/20 hover:text-denim">
            <i class="fas fa-times text-xl"></i>
        </button>

        <h2 class="text-2xl font-black text-denim mb-1">Registrar Nuevo Préstamo</h2>
        <p class="text-[10px] font-bold text-denim/40 uppercase tracking-widest mb-8">Asignación temporal de activos</p>

        <form action="/prestamos/guardar" method="POST" class="space-y-6">
            <?= \App\Security\Csrf::field() ?>
            
            <div class="grid grid-cols-1 gap-6">
                
                <!-- Seleccionar Inventario -->
                <div class="space-y-1.5">
                    <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Seleccionar Tipo de Activo *</label>
                    <select required id="inventario-select-prestamo" onchange="cargarUnidadesDisponibles()" 
                            class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 focus:ring-cerulean/30 outline-none">
                        <option value="">Seleccionar...</option>
                        <?php foreach($inventarios as $inv): ?>
                            <option value="<?= $inv['id_inventario'] ?>" data-disponibles="<?= $inv['unidades_disponibles'] ?>">
                                <?= htmlspecialchars($inv['nombre']) ?> (<?= $inv['unidades_disponibles'] ?> unidades disponibles)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Seleccionar Unidad Específica -->
                <div class="space-y-1.5" id="contenedor-unidades" style="display: none;">
                    <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Seleccionar Unidad Específica *</label>
                    <select required name="id_activo_fisico" id="unidad-select-prestamo"
                            class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 focus:ring-cerulean/30 outline-none">
                        <option value="">Primero selecciona un tipo de activo...</option>
                    </select>
                    <p class="text-[9px] text-denim/50 ml-1">Se asignará una unidad física individual</p>
                </div>

                <!-- Seleccionar Usuario Responsable -->
                <div class="space-y-1.5">
                    <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Usuario Responsable *</label>
                    <select required name="usuario_responsable" id="usuario-select-prestamo"
                            class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 focus:ring-cerulean/30 outline-none">
                        <option value="">Seleccionar usuario...</option>
                        <?php foreach($usuarios as $usr): ?>
                            <option value="<?= $usr['usuario_cedula'] ?>" 
                                    data-nombre="<?= htmlspecialchars($usr['nombre_completo']) ?>"
                                    data-correo="<?= htmlspecialchars($usr['correo']) ?>">
                                <?= htmlspecialchars($usr['nombre_completo']) ?> - <?= $usr['usuario_cedula'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <p class="text-[9px] text-denim/50 ml-1">
                        <i class="fas fa-info-circle mr-1"></i>
                        El usuario recibirá una notificación automática
                    </p>
                </div>

                <div class="grid grid-cols-2 gap-4">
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
                </div>

                <div class="space-y-1.5">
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

<script>
async function cargarUnidadesDisponibles() {
    const inventarioSelect = document.getElementById('inventario-select-prestamo');
    const unidadSelect = document.getElementById('unidad-select-prestamo');
    const contenedor = document.getElementById('contenedor-unidades');
    
    const idInventario = inventarioSelect.value;
    
    if (!idInventario) {
        contenedor.style.display = 'none';
        return;
    }
    
    try {
        const response = await fetch(`/prestamos/unidades-disponibles?id_inventario=${idInventario}`);
        const unidades = await response.json();
        
        unidadSelect.innerHTML = '';
        
        if (unidades.length === 0) {
            unidadSelect.innerHTML = '<option value="">No hay unidades disponibles</option>';
        } else {
            unidadSelect.innerHTML = '<option value="">Seleccionar unidad...</option>';
            unidades.forEach(unidad => {
                const option = document.createElement('option');
                option.value = unidad.id;
                option.textContent = `${unidad.codigo} - SN: ${unidad.serial}`;
                unidadSelect.appendChild(option);
            });
        }
        
        contenedor.style.display = 'block';
    } catch (error) {
        console.error('Error al cargar unidades:', error);
        appAlert({
            icon: 'error',
            title: 'Error al cargar unidades',
            text: 'No fue posible cargar las unidades disponibles.'
        });
    }
}
</script>
