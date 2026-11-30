<div id="modalAccionesAlquiler" class="hidden fixed inset-0 z-[999] flex items-center justify-center bg-denim/20 backdrop-blur-[2px] p-4">
    <div class="bg-white rounded-[3rem] shadow-2xl w-full max-w-md p-8 lg:p-10 relative animate-in zoom-in duration-300">
        
        <button onclick="cerrarModalAcciones()" class="absolute top-8 right-8 text-denim/20 hover:text-denim">
            <i class="fas fa-times text-xl"></i>
        </button>

        <div class="text-center mb-6">
            <div class="w-16 h-16 rounded-full bg-cerulean/10 flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-cog text-cerulean text-2xl"></i>
            </div>
            <h2 class="text-2xl font-black text-denim mb-1">Gestionar Alquiler</h2>
            <p class="text-[10px] font-bold text-denim/40 uppercase tracking-widest">Acciones disponibles</p>
        </div>

        <div class="bg-eggshell/40 rounded-2xl p-4 mb-6 border border-denim/10">
            <p class="text-[9px] font-black text-denim/60 uppercase tracking-widest mb-1">Cliente</p>
            <p class="text-sm font-black text-denim" id="alquiler-cliente-nombre">-</p>
            
            <p class="text-[9px] font-black text-denim/60 uppercase tracking-widest mb-1 mt-3">Activo</p>
            <p class="text-sm font-black text-denim" id="alquiler-activo-nombre">-</p>
        </div>

        <form action="/alquileres/cambiarEstado" method="POST" class="space-y-4">
            <?= \App\Security\Csrf::field() ?>
            <input type="hidden" name="id_alquiler" id="alquiler-id">
            <input type="hidden" name="nuevo_estado" id="nuevo-estado-hidden">
            <input type="hidden" id="alquiler-estado-actual">

            <!-- Botón Iniciar Alquiler -->
            <button type="submit" id="btn-iniciar" onclick="document.getElementById('nuevo-estado-hidden').value='en curso'"
                    class="hidden w-full py-4 bg-green-600 text-white rounded-2xl text-[10px] font-black uppercase tracking-widest shadow-xl flex items-center justify-center space-x-2 hover:bg-green-700 transition-all">
                <i class="fas fa-play"></i>
                <span>Iniciar Alquiler</span>
            </button>

            <!-- Botón Finalizar Alquiler -->
            <button type="submit" id="btn-finalizar" onclick="document.getElementById('nuevo-estado-hidden').value='finalizado'"
                    class="hidden w-full py-4 bg-blue-600 text-white rounded-2xl text-[10px] font-black uppercase tracking-widest shadow-xl flex items-center justify-center space-x-2 hover:bg-blue-700 transition-all">
                <i class="fas fa-check-circle"></i>
                <span>Finalizar Alquiler</span>
            </button>

            <!-- Botón Cancelar Alquiler -->
            <button type="submit" id="btn-cancelar"
                    class="w-full py-4 bg-red-600 text-white rounded-2xl text-[10px] font-black uppercase tracking-widest shadow-xl flex items-center justify-center space-x-2 hover:bg-red-700 transition-all">
                <i class="fas fa-times-circle"></i>
                <span>Cancelar Alquiler</span>
            </button>

            <button type="button" onclick="cerrarModalAcciones()" 
                    class="w-full py-3 bg-eggshell text-denim rounded-2xl text-[10px] font-black uppercase tracking-widest hover:bg-denim/5 transition-all">
                Volver
            </button>
        </form>
    </div>
</div>

<script>
document.getElementById('btn-cancelar')?.addEventListener('click', async function (event) {
    event.preventDefault();
    const confirmed = await appConfirm({
        title: 'Cancelar alquiler',
        text: 'Esta accion cancelara el alquiler seleccionado.',
        icon: 'warning',
        confirmText: 'Cancelar alquiler',
        cancelText: 'Volver'
    });
    if (!confirmed) {
        return;
    }

    document.getElementById('nuevo-estado-hidden').value = 'cancelado';
    this.closest('form')?.submit();
});
</script>
