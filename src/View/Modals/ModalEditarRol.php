<div id="modalEditarRol" class="hidden fixed inset-0 z-[999] flex items-center justify-center bg-denim/20 backdrop-blur-sm p-4">
    <div class="bg-white rounded-[3rem] shadow-2xl w-full max-w-2xl p-8 lg:p-12 relative animate-in zoom-in duration-300">
        
        <button onclick="cerrarModalEditarRol()" class="absolute top-8 right-8 text-denim/20 hover:text-denim">
            <i class="fas fa-times text-xl"></i>
        </button>

        <h2 class="text-2xl font-black text-denim mb-1">Modificar Rol</h2>
        <p class="text-[10px] font-bold text-denim/40 uppercase tracking-widest mb-8">Edita el nombre y privilegios del sistema</p>

        <div id="modalEditarRolError"
            class="hidden rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm font-bold text-red-700 mb-6"
            role="alert"></div>

        <form id="formEditarRol" action="/roles/actualizar" method="POST" class="space-y-8">
            <?= \App\Security\Csrf::field() ?>
            <input type="hidden" name="rol_id" id="edit_rol_id">
            
            <div>
                <label class="text-[10px] font-black text-denim/60 uppercase ml-1">Nombre del Rol *</label>
                <input type="text" name="rol_nombre" id="edit_rol_nombre" required 
                       class="w-full bg-eggshell/50 border-none rounded-2xl px-6 py-4 text-sm font-bold text-denim focus:ring-2 focus:ring-denim/20 transition-all">
            </div>

            <div>
                <label class="text-[10px] font-black text-denim/60 uppercase ml-1 mb-4 block">Matriz de Permisos (Checklist)</label>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <?php foreach($listaPermisos as $p): ?>
                        <label class="group flex items-center justify-between p-4 bg-eggshell/40 hover:bg-white border border-transparent hover:border-denim/10 rounded-2xl cursor-pointer transition-all shadow-sm">
                            <span class="text-xs font-bold text-denim/70 group-hover:text-denim"><?= $p['nombre_permiso'] ?></span>
                            <div class="relative inline-block w-5 h-5">
                                <input type="checkbox" name="permisos[]" value="<?= $p['id'] ?>" 
                                       data-permiso-id="<?= $p['id'] ?>"
                                       class="check-permiso peer appearance-none w-5 h-5 border-2 border-denim/10 rounded-md checked:bg-denim checked:border-denim transition-all">
                                <i class="fas fa-check absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 text-[10px] text-white opacity-0 peer-checked:opacity-100 pointer-events-none"></i>
                            </div>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>
            <input type="hidden" name="notificaciones_presentes" value="1">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                    <?php foreach ($tiposNotificaciones as $tipo): ?>
                        <label class="flex items-center space-x-2 p-3 bg-eggshell/40 rounded-xl cursor-pointer">
                            <input type="checkbox" name="notificaciones[]" value="<?= (int) $tipo['id'] ?>" class="check-notif">
                            <span class="text-[10px] font-black uppercase tracking-wider"><?= htmlspecialchars($tipo['nombre_tipo']) ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>

            <div class="flex gap-4 pt-4">
                <button type="button" onclick="cerrarModalEditarRol()" class="flex-1 py-4 bg-eggshell text-denim rounded-2xl font-black text-[10px] uppercase tracking-widest hover:bg-denim/5 transition-all">Cancelar</button>
                <button type="submit" class="flex-1 py-4 bg-denim text-white rounded-2xl font-black text-[10px] uppercase tracking-widest shadow-xl shadow-denim/20 hover:scale-[1.02] active:scale-95 transition-all">Actualizar Rol</button>
            </div>
        </form>
    </div>
</div>