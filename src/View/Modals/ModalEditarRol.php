<div id="modalEditarRol" class="hidden fixed inset-0 z-[999] flex items-center justify-center bg-denim/20 backdrop-blur-sm p-4">
    <div class="ui-modal bg-white rounded-[3rem] shadow-2xl w-full max-w-2xl p-8 lg:p-12 relative animate-in zoom-in duration-300 max-h-[90vh] overflow-y-auto">
        
        <button type="button" onclick="cerrarModalEditarRol()" class="absolute top-8 right-8 text-denim/20 hover:text-denim" aria-label="Cerrar ventana">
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
                <?php
                $claseCheckPermiso = 'check-permiso';
                include __DIR__ . '/_MatrizPermisosRol.php';
                ?>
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

            <div class="flex gap-4 pt-4 ui-modal-footer">
                <button type="button" onclick="cerrarModalEditarRol()" class="ui-btn ui-btn-secondary flex-1">Cancelar</button>
                <button type="submit" class="ui-btn ui-btn-primary flex-1">Actualizar Rol</button>
            </div>
        </form>
    </div>
</div>