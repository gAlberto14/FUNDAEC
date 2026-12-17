<div id="modalEditarPermiso" class="hidden fixed inset-0 z-[999] flex items-center justify-center bg-denim/20 backdrop-blur-sm p-4">
    <div class="bg-white rounded-[3rem] shadow-2xl w-full max-w-2xl p-8 lg:p-12 relative animate-in zoom-in duration-300">
        
        <button onclick="cerrarModalEditarPermiso()" class="absolute top-8 right-8 text-denim/20 hover:text-denim">
            <i class="fas fa-times text-xl"></i>
        </button>

        <h2 class="text-2xl font-black text-denim mb-1">Modificar Permiso</h2>
        <p class="text-[10px] font-bold text-denim/40 uppercase tracking-widest mb-8">Edita el nombre del permiso</p>

        <div id="modalEditarPermisoError"
            class="hidden rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm font-bold text-red-700 mb-6"
            role="alert"></div>

        <form id="formEditarPermiso" action="/permisos/actualizar" method="POST" class="space-y-8">
            <?= \App\Security\Csrf::field() ?>
            <input type="hidden" name="permiso_id" id="edit_permiso_id">
            
            <div>
                <label class="text-[10px] font-black text-denim/60 uppercase ml-1">Nombre del Permiso *</label>
                <input type="text" name="nombre_permiso" id="edit_permiso_nombre" required 
                       class="w-full bg-eggshell/50 border-none rounded-2xl px-6 py-4 text-sm font-bold text-denim focus:ring-2 focus:ring-denim/20 transition-all">
            </div>

            <div class="flex gap-4 pt-4">
                <button type="button" onclick="cerrarModalEditarPermiso()" class="flex-1 py-4 bg-eggshell text-denim rounded-2xl font-black text-[10px] uppercase tracking-widest hover:bg-denim/5 transition-all">Cancelar</button>
                <button type="submit" class="flex-1 py-4 bg-denim text-white rounded-2xl font-black text-[10px] uppercase tracking-widest shadow-xl shadow-denim/20 hover:scale-[1.02] active:scale-95 transition-all">Actualizar Rol</button>
            </div>
        </form>
    </div>
</div>