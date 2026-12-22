<?php
$modulo = "Configuración General";
$tabActual = $_GET['tab'] ?? 'empresa';
?>

<div class="max-w-6xl mx-auto space-y-8 animate-in slide-in-from-bottom-4 duration-500 pb-12">
    <div class="flex flex-col lg:flex-row gap-8">
        
        <!-- Navigation Sidebar -->
        <div class="lg:w-1/4 space-y-6">
            <div class="bg-white rounded-[2.5rem] border border-denim/5 shadow-sm p-6">
                <h3 class="text-[10px] font-black text-denim/30 uppercase tracking-[0.2em] mb-6 ml-2">Menú de Configuración</h3>
                <nav class="flex flex-col space-y-2">
                    <?php
                    $tabs = [
                        ['id' => 'empresa', 'label' => 'Institución', 'icon' => 'building'],
                        ['id' => 'sistema', 'label' => 'Parámetros', 'icon' => 'sliders-h'],
                        ['id' => 'seguridad', 'label' => 'Seguridad', 'icon' => 'lock'],
                        ['id' => 'integracion', 'label' => 'Escalabilidad', 'icon' => 'share-alt'],
                    ];
                    
                    foreach ($tabs as $tab):
                        $activo = ($tabActual === $tab['id']);
                    ?>
                        <a href="/configuracion?tab=<?= $tab['id'] ?>"
                           class="flex items-center space-x-3 px-5 py-4 rounded-2xl text-[11px] font-black uppercase tracking-widest transition-all <?= $activo ? 'bg-denim text-white shadow-lg shadow-denim/20' : 'text-denim/40 hover:bg-eggshell/50 hover:text-denim' ?>">
                            <i class="fas fa-<?= $tab['icon'] ?>"></i>
                            <span><?= $tab['label'] ?></span>
                        </a>
                    <?php endforeach; ?>
                </nav>
            </div>

            <div class="bg-cerulean rounded-[2.5rem] p-6 text-white shadow-xl shadow-cerulean/10">
                <div class="flex items-center space-x-3 mb-4">
                    <div class="w-8 h-8 rounded-xl bg-white/10 flex items-center justify-center">
                        <i class="fas fa-shield-alt text-keylime"></i>
                    </div>
                    <h4 class="text-[10px] font-black uppercase tracking-widest">Estado de Acceso</h4>
                </div>
                <p class="text-[10px] text-white/90 font-medium leading-relaxed">
                    Usted tiene privilegios de <span class="text-keylime font-black">SUPERADMINISTRADOR</span>. 
                    Cualquier cambio afectará a todos los nodos operativos.
                </p>
            </div>
        </div>

        <!-- Main Configuration Form Area -->
        <div class="lg:w-3/4 bg-white rounded-[3rem] border border-denim/5 shadow-xl shadow-denim/5 overflow-hidden">
            
            <form action="/configuracion/guardar?tab=<?= $tabActual ?>" method="POST">
                <?= \App\Security\Csrf::field() ?>
                <input type="hidden" name="tab" value="<?= $tabActual ?>">
                
                <div class="p-10">
                    <?php if ($tabActual === 'empresa'): ?>
                        <!-- Datos de la Empresa -->
                        <div class="space-y-10 animate-in fade-in duration-500">
                            <div class="flex items-center justify-between border-b border-denim/5 pb-6">
                                <div>
                                    <h3 class="text-xl font-black text-denim tracking-tight">Datos de la Empresa</h3>
                                    <p class="text-xs text-denim/40 font-bold uppercase tracking-widest mt-1">Información legal y presencia de marca</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                <div class="space-y-2">
                                    <label class="text-[10px] font-black text-denim/40 uppercase tracking-widest ml-1">Razón Social *</label>
                                    <input type="text" name="empresa_razon_social" 
                                           value="<?= htmlspecialchars($configArray['empresa_razon_social']['valor'] ?? '') ?>"
                                           class="w-full bg-eggshell/30 border border-denim/5 rounded-2xl px-6 py-4 text-sm font-bold text-denim focus:ring-2 focus:ring-cerulean/30 outline-none" />
                                </div>
                                <div class="space-y-2">
                                    <label class="text-[10px] font-black text-denim/40 uppercase tracking-widest ml-1">NIT / Registro Fiscal *</label>
                                    <input type="text" name="empresa_nit" 
                                           value="<?= htmlspecialchars($configArray['empresa_nit']['valor'] ?? '') ?>"
                                           class="w-full bg-eggshell/30 border border-denim/5 rounded-2xl px-6 py-4 text-sm font-bold text-denim focus:ring-2 focus:ring-cerulean/30 outline-none" />
                                </div>
                                <div class="space-y-2 md:col-span-2">
                                    <label class="text-[10px] font-black text-denim/40 uppercase tracking-widest ml-1">Dirección Principal Operativa</label>
                                    <input type="text" name="empresa_direccion" 
                                           value="<?= htmlspecialchars($configArray['empresa_direccion']['valor'] ?? '') ?>"
                                           class="w-full bg-eggshell/30 border border-denim/5 rounded-2xl px-6 py-4 text-sm font-bold text-denim focus:ring-2 focus:ring-cerulean/30 outline-none" />
                                </div>
                                <div class="space-y-2">
                                    <label class="text-[10px] font-black text-denim/40 uppercase tracking-widest ml-1">Email de Contacto Central</label>
                                    <input type="email" name="empresa_email" 
                                           value="<?= htmlspecialchars($configArray['empresa_email']['valor'] ?? '') ?>"
                                           class="w-full bg-eggshell/30 border border-denim/5 rounded-2xl px-6 py-4 text-sm font-bold text-denim focus:ring-2 focus:ring-cerulean/30 outline-none" />
                                </div>
                                <div class="space-y-2">
                                    <label class="text-[10px] font-black text-denim/40 uppercase tracking-widest ml-1">Sitio Web Corporativo</label>
                                    <input type="text" name="empresa_web" 
                                           value="<?= htmlspecialchars($configArray['empresa_web']['valor'] ?? '') ?>"
                                           class="w-full bg-eggshell/30 border border-denim/5 rounded-2xl px-6 py-4 text-sm font-bold text-denim focus:ring-2 focus:ring-cerulean/30 outline-none" />
                                </div>
                            </div>
                        </div>

                    <?php elseif ($tabActual === 'sistema'): ?>
                        <!-- Parámetros del Sistema -->
                        <div class="space-y-10 animate-in fade-in duration-500">
                            <div class="flex items-center justify-between border-b border-denim/5 pb-6">
                                <div>
                                    <h3 class="text-xl font-black text-denim tracking-tight">Parámetros del Sistema</h3>
                                    <p class="text-xs text-denim/40 font-bold uppercase tracking-widest mt-1">Configuración técnica de flujos de inventario</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                <div class="space-y-4">
                                    <h4 class="text-[10px] font-black text-cerulean uppercase tracking-[0.2em] mb-4">Lógica de Préstamos</h4>
                                    <div class="space-y-2">
                                        <label class="text-[10px] font-black text-denim/40 uppercase tracking-widest ml-1">Duración Máxima de Préstamo (Días)</label>
                                        <input type="number" name="prestamo_dias_maximo" 
                                               value="<?= htmlspecialchars($configArray['prestamo_dias_maximo']['valor'] ?? '15') ?>"
                                               class="w-full bg-eggshell/30 border border-denim/5 rounded-2xl px-6 py-4 text-sm font-bold text-denim focus:ring-2 focus:ring-cerulean/30 outline-none" />
                                    </div>
                                    <div class="space-y-2">
                                        <label class="text-[10px] font-black text-denim/40 uppercase tracking-widest ml-1">Alerta de Proximidad de Vencimiento (Horas antes)</label>
                                        <input type="number" name="prestamo_alerta_horas" 
                                               value="<?= htmlspecialchars($configArray['prestamo_alerta_horas']['valor'] ?? '24') ?>"
                                               class="w-full bg-eggshell/30 border border-denim/5 rounded-2xl px-6 py-4 text-sm font-bold text-denim focus:ring-2 focus:ring-cerulean/30 outline-none" />
                                    </div>
                                </div>

                                <div class="space-y-4">
                                    <h4 class="text-[10px] font-black text-cerulean uppercase tracking-[0.2em] mb-4">Alertas de Stock</h4>
                                    <div class="space-y-2">
                                        <label class="text-[10px] font-black text-denim/40 uppercase tracking-widest ml-1">Umbral Crítico de Cantidad</label>
                                        <input type="number" name="stock_umbral_critico" 
                                               value="<?= htmlspecialchars($configArray['stock_umbral_critico']['valor'] ?? '3') ?>"
                                               class="w-full bg-eggshell/30 border border-denim/5 rounded-2xl px-6 py-4 text-sm font-bold text-denim focus:ring-2 focus:ring-cerulean/30 outline-none" />
                                    </div>
                                    <div class="flex items-center space-x-3 p-4 bg-eggshell/20 rounded-2xl border border-denim/5">
                                        <input type="hidden" name="stock_notificar_director" value="0">
                                        <input type="checkbox" name="stock_notificar_director" value="1" 
                                               <?= ($configArray['stock_notificar_director']['valor'] ?? '0') == '1' ? 'checked' : '' ?>
                                               class="w-4 h-4 rounded text-denim" />
                                        <span class="text-[10px] font-black text-denim/70 uppercase tracking-widest">Notificar al Director en bajas de stock</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                    <?php elseif ($tabActual === 'seguridad'): ?>
                        <!-- Seguridad -->
                        <div class="space-y-10 animate-in fade-in duration-500">
                            <div class="flex items-center justify-between border-b border-denim/5 pb-6">
                                <div>
                                    <h3 class="text-xl font-black text-denim tracking-tight">Seguridad y Acceso</h3>
                                    <p class="text-xs text-denim/40 font-bold uppercase tracking-widest mt-1">Políticas de autenticación y área restringida</p>
                                </div>
                                <i class="fas fa-lock text-red-500 text-2xl"></i>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                                <div class="space-y-2">
                                    <label class="text-[10px] font-black text-denim/40 uppercase tracking-widest ml-1">Expiración de Sesión (Minutos)</label>
                                    <input type="number" name="sesion_expiracion_minutos" 
                                           value="<?= htmlspecialchars($configArray['sesion_expiracion_minutos']['valor'] ?? '60') ?>"
                                           class="w-full bg-eggshell/30 border border-denim/5 rounded-2xl px-6 py-4 text-sm font-bold text-denim focus:ring-2 focus:ring-cerulean/30 outline-none" />
                                </div>
                                <div class="space-y-2">
                                    <label class="text-[10px] font-black text-denim/40 uppercase tracking-widest ml-1">Máximo de Intentos de Login</label>
                                    <input type="number" name="login_intentos_maximos" 
                                           value="<?= htmlspecialchars($configArray['login_intentos_maximos']['valor'] ?? '4') ?>"
                                           class="w-full bg-eggshell/30 border border-denim/5 rounded-2xl px-6 py-4 text-sm font-bold text-denim focus:ring-2 focus:ring-cerulean/30 outline-none" />
                                </div>
                                <div class="space-y-2">
                                    <label class="text-[10px] font-black text-denim/40 uppercase tracking-widest ml-1">Bloqueo por Intentos (Minutos)</label>
                                    <input type="number" name="login_bloqueo_minutos" min="1"
                                           value="<?= htmlspecialchars($configArray['login_bloqueo_minutos']['valor'] ?? '15') ?>"
                                           class="w-full bg-eggshell/30 border border-denim/5 rounded-2xl px-6 py-4 text-sm font-bold text-denim focus:ring-2 focus:ring-cerulean/30 outline-none" />
                                </div>
                            </div>
                        </div>

                    <?php elseif ($tabActual === 'integracion'): ?>
                        <!-- Integraciones -->
                        <div class="space-y-10 animate-in fade-in duration-500">
                            <div class="flex items-center justify-between border-b border-denim/5 pb-6">
                                <div>
                                    <h3 class="text-xl font-black text-denim tracking-tight">Escalabilidad Futura</h3>
                                    <p class="text-xs text-denim/40 font-bold uppercase tracking-widest mt-1">Puentes de integración y APIs externas</p>
                                </div>
                                <i class="fas fa-cloud text-cerulean text-2xl"></i>
                            </div>

                            <div class="space-y-6">
                                <?php
                                $integraciones = [
                                    ['clave' => 'integracion_api_externa', 'titulo' => 'Sincronización ERP Externo', 'desc' => 'Permitir que sistemas contables externos consuman datos de inventario vía API.'],
                                    ['clave' => 'integracion_smtp', 'titulo' => 'Notificaciones por Email (SMTP)', 'desc' => 'Envío automático de alertas a correos institucionales.'],
                                    ['clave' => 'integracion_backup_nube', 'titulo' => 'Respaldo en Nube (Cloud Backup)', 'desc' => 'Copia de seguridad diaria cifrada en repositorio institucional.']
                                ];

                                foreach ($integraciones as $integ):
                                    $activo = ($configArray[$integ['clave']]['valor'] ?? '0') == '1';
                                ?>
                                    <div class="flex items-center justify-between p-6 bg-eggshell/20 rounded-3xl border border-denim/5 group hover:border-cerulean/20 transition-all">
                                        <div class="flex items-center space-x-5">
                                            <div class="w-12 h-12 rounded-2xl bg-white flex items-center justify-center text-denim/40 group-hover:text-cerulean transition-colors border border-denim/5 shadow-sm">
                                                <i class="fas fa-database"></i>
                                            </div>
                                            <div>
                                                <p class="text-sm font-black text-denim leading-none"><?= $integ['titulo'] ?></p>
                                                <p class="text-[10px] text-denim/40 font-bold mt-1.5"><?= $integ['desc'] ?></p>
                                            </div>
                                        </div>
                                        <label class="relative inline-block w-12 h-6 cursor-pointer">
                                            <input type="hidden" name="<?= $integ['clave'] ?>" value="0">
                                            <input type="checkbox" name="<?= $integ['clave'] ?>" value="1" <?= $activo ? 'checked' : '' ?>
                                                   class="peer sr-only">
                                            <div class="w-full h-full bg-denim/10 peer-checked:bg-keylime rounded-full transition-colors"></div>
                                            <div class="absolute top-1 left-1 w-4 h-4 bg-white rounded-full transition-all peer-checked:translate-x-6"></div>
                                        </label>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Persistent Footer Actions -->
                <div class="bg-eggshell/30 border-t border-denim/5 px-10 py-8 flex items-center justify-between">
                    <div class="flex items-center space-x-2">
                        <div class="w-2 h-2 rounded-full bg-keylime"></div>
                        <p class="text-[9px] font-black text-denim/40 uppercase tracking-widest">Los cambios se guardarán en el registro de auditoría global</p>
                    </div>
                    <div class="flex items-center space-x-4">
                        <a href="/configuracion?tab=<?= $tabActual ?>" 
                           class="px-8 py-4 bg-white border border-denim/5 rounded-2xl text-[10px] font-black uppercase tracking-widest text-denim/40 hover:text-denim transition-all">
                            Descartar Cambios
                        </a>
                        <button type="submit" 
                                class="flex items-center space-x-2 px-10 py-4 bg-denim text-white rounded-[1.5rem] text-[10px] font-black uppercase tracking-[0.2em] shadow-2xl shadow-denim/20 hover:bg-cerulean transition-all active:scale-95">
                            <i class="fas fa-save"></i>
                            <span>Aplicar Configuración</span>
                        </button>
                    </div>
                </div>
            </form>

        </div>
    </div>
</div>

<script>
// Mensajes de notificación
document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    
    if (urlParams.get('success') === '1') {
        appAlert({
            icon: 'success',
            title: 'Configuración actualizada',
            text: 'Los cambios se aplicaron a todo el sistema.'
        });
        window.history.replaceState({}, document.title, window.location.pathname + '?tab=<?= $tabActual ?>');
    }
    
    if (urlParams.get('error')) {
        appAlert({
            icon: 'error',
            title: 'Error',
            text: decodeURIComponent(urlParams.get('error'))
        });
        window.history.replaceState({}, document.title, window.location.pathname + '?tab=<?= $tabActual ?>');
    }
});
</script>
