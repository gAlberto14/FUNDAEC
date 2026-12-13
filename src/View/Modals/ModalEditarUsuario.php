<div id="modalEditarUsuario" class="hidden fixed inset-0 z-[999] flex items-start pt-10 justify-center bg-denim/20 backdrop-blur-[2px] p-4">
    <div class="bg-white rounded-[3rem] shadow-2xl w-full max-w-2xl p-8 lg:p-12 relative animate-in zoom-in duration-300 max-h-[90vh] overflow-hidden">

        <button onclick="cerrarModalEditarUsuario()" class="absolute top-8 right-8 text-denim/20 hover:text-denim">
            <i class="fas fa-times text-xl"></i>
        </button>

        <div class="modal-scrollbar overflow-y-auto max-h-[calc(90vh-6rem)] pr-2 mr-2 mt-4">

            <h2 class="text-2xl font-black text-denim mb-1">Editar Colaborador</h2>
            <p class="text-[10px] font-bold text-denim/40 uppercase tracking-widest mb-8">Actualizar datos, rol o credenciales</p>

            <div id="modalEditarUsuarioError"
                class="hidden rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm font-bold text-red-700 mb-6"
                role="alert"></div>

            <form id="formEditarUsuario" action="/usuarios/actualizar" method="POST" class="space-y-6">
                <?= \App\Security\Csrf::field() ?>

                <div>
                    <label class="text-[10px] font-black text-denim/60 uppercase ml-1">Cédula (ID Único)</label>
                    <input type="number" name="usuario_cedula" id="edit_usuario_cedula" readonly
                        class="w-full bg-eggshell/50 border-none rounded-2xl px-5 py-3 text-sm font-bold text-denim/60 cursor-not-allowed">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="text-[10px] font-black text-denim/60 uppercase ml-1">Primer Nombre *</label>
                        <input type="text" name="primer_nombre" id="edit_primer_nombre" required
                            class="w-full bg-eggshell/50 border-none rounded-2xl px-5 py-3 text-sm font-bold text-denim">
                    </div>
                    <div>
                        <label class="text-[10px] font-black text-denim/60 uppercase ml-1">Segundo Nombre</label>
                        <input type="text" name="segundo_nombre" id="edit_segundo_nombre"
                            class="w-full bg-eggshell/50 border-none rounded-2xl px-5 py-3 text-sm font-bold text-denim">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="text-[10px] font-black text-denim/60 uppercase ml-1">Primer Apellido *</label>
                        <input type="text" name="primer_apellido" id="edit_primer_apellido" required
                            class="w-full bg-eggshell/50 border-none rounded-2xl px-5 py-3 text-sm font-bold text-denim">
                    </div>
                    <div>
                        <label class="text-[10px] font-black text-denim/60 uppercase ml-1">Segundo Apellido</label>
                        <input type="text" name="segundo_apellido" id="edit_segundo_apellido"
                            class="w-full bg-eggshell/50 border-none rounded-2xl px-5 py-3 text-sm font-bold text-denim">
                    </div>
                </div>

                <div>
                    <label class="text-[10px] font-black text-denim/60 uppercase ml-1">Correo Electrónico *</label>
                    <input type="email" name="correo" id="edit_correo" required
                        class="w-full bg-eggshell/50 border-none rounded-2xl px-5 py-3 text-sm font-bold text-denim">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 border-t border-denim/5 pt-6">
                    <div>
                        <label class="text-[10px] font-black text-denim/60 uppercase ml-1">Nombre de Usuario *</label>
                        <input type="text" name="nombre_usuario" id="edit_nombre_usuario" required
                            class="w-full bg-eggshell/50 border-none rounded-2xl px-5 py-3 text-sm font-bold text-denim">
                    </div>
                    <div>
                        <label class="text-[10px] font-black text-denim/60 uppercase ml-1">Nueva Contraseña</label>
                        <input type="password" name="password" id="edit_password" minlength="8"
                            placeholder="Dejar en blanco para conservar"
                            class="w-full bg-eggshell/50 border-none rounded-2xl px-5 py-3 text-sm font-bold text-denim">
                        <p class="text-[9px] font-bold text-denim/40 mt-1 ml-1">Opcional. Mínimo 8 caracteres, con letras y números.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="text-[10px] font-black text-denim/60 uppercase ml-1">Rol Asignado *</label>
                        <select name="rol" id="edit_rol" required
                            class="w-full bg-eggshell/50 border-none rounded-2xl px-5 py-3 text-sm font-bold text-denim appearance-none">
                            <option value="">Seleccionar Rol...</option>
                            <?php foreach ($roles as $r): ?>
                                <option value="<?= (int) $r['rol_id'] ?>"><?= htmlspecialchars($r['rol_nombre']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="text-[10px] font-black text-denim/60 uppercase ml-1">Sede Base *</label>
                        <select name="sede" id="edit_sede" required
                            class="w-full bg-eggshell/50 border-none rounded-2xl px-5 py-3 text-sm font-bold text-denim appearance-none">
                            <option value="">Seleccionar Sede...</option>
                            <?php foreach ($sedes as $s): ?>
                                <option value="<?= (int) $s['id'] ?>"><?= htmlspecialchars($s['nombre']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="flex gap-4 pt-6">
                    <button type="button" onclick="cerrarModalEditarUsuario()"
                        class="flex-1 py-4 bg-eggshell text-denim rounded-2xl font-black text-[10px] uppercase tracking-widest hover:bg-denim/5 transition-colors">
                        Cancelar
                    </button>
                    <button type="submit"
                        class="flex-1 py-4 bg-denim text-white rounded-2xl font-black text-[10px] uppercase tracking-widest shadow-lg shadow-denim/20 hover:scale-[1.02] transition-transform">
                        Guardar Cambios
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
