<?php
$nombre_completo = trim(($usuario['primer_nombre'] ?? '') . ' ' . ($usuario['segundo_nombre'] ?? '') . ' ' . ($usuario['primer_apellido'] ?? '') . ' ' . ($usuario['segundo_apellido'] ?? ''));
$nombre_corto = ($usuario['primer_nombre'] ?? '') . ' ' . ($usuario['primer_apellido'] ?? '');
$rol = $usuario['rol_nombre'] ?? 'Sin rol';
$correo = $usuario['correo'] ?? '';
$sede = $usuario['sede_nombre'] ?? 'Sin asignar';
$sede_dir = $usuario['sede_direccion'] ?? '';
$cedula = $usuario['usuario_cedula'] ?? '';
$telefono = $usuario['telefono'] ?? '';
$estado = $usuario['estado'] ?? 0;
$dias_desde_cambio_password = null;
if (!empty($usuario['fecha_cambio_password'])) {
    $ts_cambio = strtotime($usuario['fecha_cambio_password']);
    if ($ts_cambio) {
        $dias_desde_cambio_password = (int) floor((time() - $ts_cambio) / 86400);
        if ($dias_desde_cambio_password < 0) {
            $dias_desde_cambio_password = 0;
        }
    }
}
$texto_cambio_password = 'Sin registro de cambios de contraseña.';
if ($dias_desde_cambio_password !== null) {
    $texto_cambio_password = 'Último cambio hace ' . $dias_desde_cambio_password . ' día' . ($dias_desde_cambio_password === 1 ? '' : 's') . '. Mantenga su clave actualizada para evitar accesos no autorizados.';
}
$fecha_vinculacion = 'Sin registro';
if (!empty($usuario['fecha_vinculacion'])) {
    $timestamp = strtotime($usuario['fecha_vinculacion']);
    if ($timestamp) {
        $meses = [
            1 => 'enero', 2 => 'febrero', 3 => 'marzo', 4 => 'abril',
            5 => 'mayo', 6 => 'junio', 7 => 'julio', 8 => 'agosto',
            9 => 'septiembre', 10 => 'octubre', 11 => 'noviembre', 12 => 'diciembre'
        ];
        $mes = $meses[(int) date('n', $timestamp)] ?? '';
        $fecha_vinculacion = date('d', $timestamp) . ' de ' . $mes . ', ' . date('Y', $timestamp);
    }
}
?>

<div class="max-w-7xl mx-auto space-y-8 pb-12">

    <div class="flex flex-col space-y-2">
        <h1 class="text-4xl font-black text-denim tracking-tight">Mi Perfil</h1>
        <p class="text-[10px] font-black text-denim/40 uppercase tracking-[0.3em]">Configuración de identidad y seguridad</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

        <!-- COLUMNA IZQUIERDA -->
        <div class="lg:col-span-4 space-y-8">

            <div class="bg-white rounded-3xl p-10 shadow-xl border border-denim/5 flex flex-col items-center text-center space-y-6 relative overflow-hidden group transition-all">
                <div class="absolute top-0 right-0 w-32 h-32 bg-keylime/10 rounded-full blur-3xl -mr-16 -mt-16 group-hover:scale-150 transition-transform duration-1000"></div>

                <div class="relative">
                    <div class="w-40 h-40 rounded-3xl overflow-hidden border-4 border-white shadow-2xl relative z-10 transition-transform group-hover:scale-105 duration-700">
                        <img src="https://ui-avatars.com/api/?name=<?= urlencode($nombre_corto) ?>&background=1e293b&color=d9f99d&size=400&font-size=0.35&bold=true"
                             alt="<?= htmlspecialchars($nombre_corto) ?>"
                             class="w-full h-full object-cover">
                    </div>
                    <div class="absolute -bottom-2 -right-2 bg-keylime text-denim w-12 h-12 rounded-2xl border-4 border-white flex items-center justify-center z-20 shadow-xl group-hover:rotate-12 transition-transform">
                        <i class="fas fa-shield-alt text-lg"></i>
                    </div>
                </div>

                <div class="space-y-3 relative z-10">
                    <h2 class="text-3xl font-black text-denim tracking-tight"><?= htmlspecialchars($nombre_corto) ?></h2>
                    <div class="flex flex-col items-center space-y-2">
                        <span class="px-5 py-1.5 bg-cerulean/10 text-cerulean rounded-2xl text-[10px] font-black uppercase tracking-[0.2em] border border-cerulean/20 shadow-sm">
                            <?= htmlspecialchars($rol) ?>
                        </span>
                        <div class="flex items-center space-x-2">
                            <i class="fas fa-fingerprint text-denim/20 text-xs"></i>
                            <span class="text-[10px] font-black text-denim/40 uppercase tracking-[0.15em]">CC: <?= htmlspecialchars($cedula) ?></span>
                        </div>
                    </div>
                </div>

                <div class="w-full pt-6 border-t border-denim/5 flex justify-between items-center px-2">
                    <span class="text-[10px] font-black text-denim/30 uppercase tracking-widest">Estado</span>
                    <?php if ($estado == 1): ?>
                        <div class="flex items-center space-x-2 py-1.5 px-4 bg-green-50 rounded-full border border-green-100">
                            <div class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></div>
                            <span class="text-[10px] font-black text-green-700 uppercase tracking-widest">Cuenta Activa</span>
                        </div>
                    <?php else: ?>
                        <div class="flex items-center space-x-2 py-1.5 px-4 bg-red-50 rounded-full border border-red-100">
                            <div class="w-2 h-2 rounded-full bg-red-500"></div>
                            <span class="text-[10px] font-black text-red-700 uppercase tracking-widest">Inactiva</span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="bg-white rounded-3xl p-10 shadow-lg border border-denim/5 space-y-8">
                <h3 class="text-xs font-black uppercase tracking-[0.25em] text-denim border-b border-denim/5 pb-5">Información de contacto</h3>

                <div class="space-y-6">
                    <div class="flex items-start space-x-4 group cursor-pointer">
                        <div class="w-12 h-12 rounded-xl bg-cerulean/10 flex items-center justify-center text-cerulean border border-cerulean/10 group-hover:scale-110 transition-transform duration-500">
                            <i class="fas fa-envelope text-lg"></i>
                        </div>
                        <div class="pt-0.5 overflow-hidden">
                            <p class="text-[9px] font-black text-denim/30 uppercase tracking-widest mb-1">Correo electrónico</p>
                            <p class="text-sm font-black text-denim truncate leading-tight group-hover:text-cerulean transition-colors"><?= htmlspecialchars($correo) ?></p>
                        </div>
                    </div>

                    <?php if ($telefono): ?>
                    <div class="flex items-start space-x-4 group cursor-pointer">
                        <div class="w-12 h-12 rounded-xl bg-denim/5 flex items-center justify-center text-denim border border-denim/10 group-hover:scale-110 transition-transform duration-500">
                            <i class="fas fa-phone text-lg"></i>
                        </div>
                        <div class="pt-0.5 overflow-hidden">
                            <p class="text-[9px] font-black text-denim/30 uppercase tracking-widest mb-1">Teléfono</p>
                            <p class="text-sm font-black text-denim truncate leading-tight group-hover:text-cerulean transition-colors"><?= htmlspecialchars($telefono) ?></p>
                        </div>
                    </div>
                    <?php endif; ?>

                    <div class="flex items-start space-x-4 group cursor-pointer">
                        <div class="w-12 h-12 rounded-xl bg-keylime/20 flex items-center justify-center text-denim border border-keylime/30 group-hover:scale-110 transition-transform duration-500">
                            <i class="fas fa-map-marker-alt text-lg"></i>
                        </div>
                        <div class="pt-0.5 overflow-hidden">
                            <p class="text-[9px] font-black text-denim/30 uppercase tracking-widest mb-1">Sede Asignada</p>
                            <p class="text-sm font-black text-denim truncate leading-tight group-hover:text-cerulean transition-colors"><?= htmlspecialchars($sede) ?></p>
                            <?php if ($sede_dir): ?>
                                <p class="text-[10px] text-denim/40 mt-0.5"><?= htmlspecialchars($sede_dir) ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- COLUMNA DERECHA -->
        <div class="lg:col-span-8 space-y-8">

            <div class="bg-white rounded-3xl p-10 shadow-xl border border-denim/5">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-5 mb-12">
                    <div class="flex items-center space-x-4">
                        <div class="w-14 h-14 rounded-2xl bg-cerulean/10 text-cerulean flex items-center justify-center border border-cerulean/20 shadow-inner">
                            <i class="fas fa-briefcase text-2xl"></i>
                        </div>
                        <div>
                            <h3 class="text-2xl font-black text-denim tracking-tight">Expediente del Colaborador</h3>
                            <p class="text-[10px] text-denim/40 font-black uppercase tracking-widest mt-0.5">Detalles de vinculación institucional FUNDAEC</p>
                        </div>
                    </div>
                    <button onclick="abrirModalEditarPerfil()"
                            class="flex items-center space-x-3 px-8 py-4 bg-eggshell/50 text-denim font-black text-[10px] uppercase tracking-[0.2em] rounded-2xl border border-denim/5 shadow-sm hover:bg-denim hover:text-white transition-all duration-500 active:scale-95 group">
                        <i class="fas fa-pen text-xs group-hover:rotate-12 transition-transform"></i>
                        <span>Editar Datos</span>
                    </button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-8">
                    <?php
                    $campos = [
                        ['label' => 'Nombre Legal Completo', 'valor' => $nombre_completo],
                        ['label' => 'Cargo Institucional', 'valor' => $rol],
                        ['label' => 'Fecha de Vinculacion', 'valor' => $fecha_vinculacion],
                        ['label' => 'Area de Operacion', 'valor' => 'Logistica & Auditoria Tecnica'],
                        ['label' => 'País / Región Base', 'valor' => 'Colombia'],
                        // ['label' => 'Cedula', 'valor' => $cedula],
                        // ['label' => 'Correo ElectrÃ³nico', 'valor' => $correo],
                        // ['label' => 'Sede', 'valor' => $sede],
                        ['label' => 'Zona Horaria', 'valor' => 'GMT -5 (Bogotá, CO)'],
                    ];
                    foreach ($campos as $campo): ?>
                        <div class="space-y-2 border-b border-denim/5 pb-6 group">
                            <p class="text-[10px] font-black text-denim/50 uppercase tracking-[0.3em] group-hover:text-cerulean transition-colors"><?= $campo['label'] ?></p>
                            <p class="text-lg font-black text-denim tracking-tight group-hover:translate-x-1 transition-transform duration-500"><?= htmlspecialchars($campo['valor']) ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="mt-14 pt-12 border-t border-denim/10 space-y-8">
                    <div class="flex items-center space-x-4">
                        <div class="w-12 h-12 rounded-2xl bg-red-100 text-red-700 flex items-center justify-center border border-red-200 shadow-sm">
                            <i class="fas fa-shield-alt text-xl"></i>
                        </div>
                        <div>
                            <h4 class="text-xl font-black text-denim tracking-tight">Privacidad y Seguridad</h4>
                            <p class="text-[10px] text-denim/30 font-black uppercase tracking-widest">Gestión de cuenta corporativa</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="bg-eggshell/30 p-8 rounded-3xl border border-denim/5 hover:shadow-lg transition-all duration-700">
                            <div class="flex items-center space-x-3 mb-5">
                                <i class="fas fa-key text-denim/40"></i>
                                <h5 class="text-[10px] font-black text-denim uppercase tracking-widest">Contraseña de acceso</h5>
                            </div>
                            <p id="password-last-change" class="text-xs font-bold text-denim/50 leading-relaxed mb-6"><?= htmlspecialchars($texto_cambio_password) ?></p>
                            <button type="button" onclick="abrirModalEditarPassword()"
                                    class="w-full py-4 bg-denim text-white font-black rounded-2xl text-[10px] uppercase tracking-widest shadow-lg hover:bg-cerulean active:scale-[0.98] transition-all duration-500">
                                Actualizar Credenciales
                            </button>
                        </div>
                        <div class="bg-eggshell/30 p-8 rounded-3xl border border-denim/5 hover:shadow-lg transition-all duration-700">
                            <div class="flex items-center space-x-3 mb-5">
                                <i class="fas fa-shield-alt text-green-600"></i>
                                <h5 class="text-[10px] font-black text-denim uppercase tracking-widest">Factor Doble (2FA)</h5>
                            </div>
                            <p class="text-xs font-bold text-denim/50 leading-relaxed mb-6">Agregue una capa extra de proteccion vinculando su dispositivo movil corporativo.</p>
                            <button type="button"
                                    class="w-full py-4 bg-keylime text-denim font-black rounded-2xl text-[10px] uppercase tracking-widest shadow-lg hover:brightness-110 active:scale-[0.98] transition-all duration-500">
                                Gestionar Seguridad
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-denim p-10 rounded-3xl text-white flex flex-col md:flex-row items-center justify-between shadow-xl relative overflow-hidden group">
                <div class="absolute inset-0 bg-gradient-to-r from-cerulean/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-1000"></div>
                <div class="relative z-10 space-y-1.5 text-center md:text-left">
                    <p class="text-[10px] font-black text-keylime uppercase tracking-[0.3em]">Sesión activa</p>
                    <h4 class="text-lg font-bold tracking-tight">Conectado como <span class="text-keylime font-black"><?= htmlspecialchars($nombre_corto) ?></span></h4>
                    <p class="text-[11px] text-white/60 font-bold"><?= date('d/m/Y') ?> | <?= date('h:i A') ?> | Zona horaria: America/Bogota</p>
                </div>
                <form action="/logout" method="POST" class="mt-6 md:mt-0 relative z-10">
                    <?= \App\Security\Csrf::field() ?>
                    <button type="submit"
                       class="flex items-center space-x-3 px-7 py-3.5 bg-white/10 backdrop-blur-md rounded-2xl text-[10px] font-black uppercase tracking-widest border border-white/10 hover:bg-white hover:text-denim transition-all duration-500 group/btn">
                        <span>Cerrar sesión</span>
                        <i class="fas fa-sign-out-alt group-hover/btn:translate-x-1 transition-transform"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/Modals/ModalEditarPerfil.php'; ?>
<?php include __DIR__ . '/Modals/ModalEditarPassword.php'; ?>


