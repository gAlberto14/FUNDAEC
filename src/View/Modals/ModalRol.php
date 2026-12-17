<div id="modalNuevoRol" class="hidden fixed inset-0 z-[999] flex items-center justify-center bg-denim/20 backdrop-blur-sm p-4">
    <div class="bg-white rounded-[3rem] shadow-2xl w-full max-w-3xl p-8 lg:p-12 relative animate-in zoom-in duration-300 max-h-[90vh] overflow-y-auto">
        
        <button onclick="cerrarModalRol()" class="absolute top-8 right-8 text-denim/20 hover:text-denim">
            <i class="fas fa-times text-xl"></i>
        </button>

        <h2 class="text-2xl font-black text-denim mb-1">Definir Nuevo Rol Institucional</h2>
        <p class="text-[10px] font-bold text-denim/40 uppercase tracking-widest mb-8">Matriz de permisos y configuración de notificaciones</p>

        <div id="modalNuevoRolError"
            class="hidden rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm font-bold text-red-700 mb-6"
            role="alert"></div>

        <form id="formNuevoRol" action="/roles/guardar" method="POST" class="space-y-8">
            <?= \App\Security\Csrf::field() ?>
            
            <!-- Nombre del Rol -->
            <div>
                <label class="text-[10px] font-black text-denim/60 uppercase ml-1">Nombre del Rol *</label>
                <input type="text" name="rol_nombre" required 
                       placeholder="Ej: Auditor de Campo Norte"
                       class="w-full bg-eggshell/50 border-none rounded-2xl px-6 py-4 text-sm font-bold text-denim focus:ring-2 focus:ring-denim/20 transition-all">
            </div>

            <!-- Matriz de Permisos -->
            <div>
                <label class="text-[10px] font-black text-denim/60 uppercase ml-1 mb-4 block">
                    <i class="fas fa-shield-alt mr-2"></i>Permisos del Sistema
                </label>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <?php foreach($listaPermisos as $p): ?>
                        <label class="group flex items-center justify-between p-4 bg-eggshell/40 hover:bg-white border border-transparent hover:border-denim/10 rounded-2xl cursor-pointer transition-all shadow-sm">
                            <span class="text-xs font-bold text-denim/70 group-hover:text-denim"><?= htmlspecialchars($p['nombre_permiso']) ?></span>
                            <div class="relative inline-block w-5 h-5">
                                <input type="checkbox" name="permisos[]" value="<?= $p['id'] ?>" 
                                       class="peer appearance-none w-5 h-5 border-2 border-denim/10 rounded-md checked:bg-denim checked:border-denim transition-all">
                                <i class="fas fa-check absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 text-[10px] text-white opacity-0 peer-checked:opacity-100 pointer-events-none"></i>
                            </div>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <!--  Tipos de Notificaciones -->
            <div class="border-t border-denim/10 pt-6">
                <label class="text-[10px] font-black text-denim/60 uppercase ml-1 mb-2 block">
                    <i class="fas fa-bell mr-2"></i>Tipos de Notificaciones que Recibe
                </label>
                <p class="text-[9px] text-denim/50 ml-1 mb-4">Selecciona qué categorías de notificaciones puede ver este rol</p>
                
                <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                    <?php 
                    $iconos = [
                        'alerta' => 'fa-exclamation-triangle',
                        'prestamo' => 'fa-handshake',
                        'sistema' => 'fa-cog',
                        'exito' => 'fa-check-circle'
                    ];
                    $colores = [
                        'alerta' => 'bg-red-50 border-red-200 text-red-700',
                        'prestamo' => 'bg-blue-50 border-blue-200 text-blue-700',
                        'sistema' => 'bg-purple-50 border-purple-200 text-purple-700',
                        'exito' => 'bg-green-50 border-green-200 text-green-700'
                    ];
                    
                    foreach($tiposNotificaciones as $tipo): 
                        $icono = $iconos[$tipo['nombre_tipo']] ?? 'fa-bell';
                        $color = $colores[$tipo['nombre_tipo']] ?? 'bg-gray-50 border-gray-200 text-gray-700';
                    ?>
                        <label class="group relative flex flex-col items-center p-4 <?= $color ?> border-2 rounded-2xl cursor-pointer transition-all hover:scale-105 hover:shadow-md">
                            <i class="fas <?= $icono ?> text-2xl mb-2"></i>
                            <span class="text-[10px] font-black uppercase tracking-wider"><?= htmlspecialchars($tipo['nombre_tipo']) ?></span>
                            
                            <input type="checkbox" name="notificaciones[]" value="<?= $tipo['id'] ?>" 
                                   class="peer absolute top-2 right-2 appearance-none w-5 h-5 border-2 border-current rounded-full checked:bg-current transition-all">
                            <i class="fas fa-check absolute top-2.5 right-2.5 text-[10px] text-white opacity-0 peer-checked:opacity-100 pointer-events-none"></i>
                        </label>
                    <?php endforeach; ?>
                </div>

                <div class="mt-4 p-4 bg-blue-50 border border-blue-200 rounded-xl">
                    <p class="text-[10px] font-bold text-blue-800">
                        <i class="fas fa-info-circle mr-2"></i>
                        <strong>Nota:</strong> Los usuarios con este rol solo verán notificaciones de los tipos seleccionados aquí, además de las notificaciones dirigidas específicamente a ellos.
                    </p>
                </div>
            </div>

            <!-- Botones -->
            <div class="flex gap-4 pt-4">
                <button type="button" onclick="cerrarModalRol()" 
                        class="flex-1 py-4 bg-eggshell text-denim rounded-2xl font-black text-[10px] uppercase tracking-widest hover:bg-denim/5 transition-all">
                    Cancelar
                </button>
                <button type="submit" 
                        class="flex-1 py-4 bg-denim text-white rounded-2xl font-black text-[10px] uppercase tracking-widest shadow-xl shadow-denim/20 hover:scale-[1.02] active:scale-95 transition-all">
                    <i class="fas fa-save mr-2"></i>Guardar Configuración
                </button>
            </div>
        </form>
    </div>
</div>