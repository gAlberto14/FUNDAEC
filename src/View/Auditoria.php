<?php
$modulo = "Registro de Auditoría";
$filtros = $filtros ?? [];
$opcionesUsuarios = $opcionesUsuarios ?? [];
$opcionesModulos = $opcionesModulos ?? [];
$puedeExportarAuditoria = \App\Security\Permisos::puede('auditoria.exportar', (string) ($_SESSION['user_role'] ?? ''));

// Función para determinar color de acción
function getActionColor($accion) {
    switch ($accion) {
        case 'CREAR':
        case 'INGRESAR':
            return 'bg-green-100 text-green-700 border-green-200';
        case 'EDITAR':
        case 'TRASLADAR':
            return 'bg-blue-100 text-blue-700 border-blue-200';
        case 'ELIMINAR':
            return 'bg-red-100 text-red-700 border-red-200';
        default:
            return 'bg-gray-100 text-gray-700 border-gray-200';
    }
}
?>

<div class="space-y-8 animate-in fade-in duration-700 pb-10">
    <!-- Header Section -->
    <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6">
        <div>
            <h1 class="text-4xl font-black text-denim tracking-tight"><?= $modulo ?></h1>
            <p class="text-[11px] font-black text-denim/40 uppercase tracking-[0.3em] mt-2">Logs de sistema, trazabilidad inmutable y seguridad</p>
        </div>
        <?php if ($puedeExportarAuditoria): ?>
            <button onclick="exportarLogs()"
                class="flex items-center space-x-2 px-8 py-4 bg-denim text-white rounded-2xl font-black text-[10px] uppercase tracking-widest hover:scale-[1.02] active:scale-95 transition-all shadow-2xl shadow-denim/20">
                <i class="fas fa-download"></i>
                <span>Exportar CSV</span>
            </button>
        <?php endif; ?>
    </div>

    <!-- KPI Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white p-8 rounded-[2.5rem] border border-denim/5 shadow-xl transition-all hover:translate-y-[-4px]">
            <div class="flex items-center justify-between mb-8">
                <div class="p-4 rounded-2xl bg-green-50 text-green-700 border border-green-200">
                    <i class="fas fa-plus text-2xl"></i>
                </div>
                <span class="text-[9px] font-black text-denim/40 uppercase tracking-widest">Hoy</span>
            </div>
            <p class="text-[10px] font-black text-denim/60 uppercase tracking-widest">Registros Creados</p>
            <h3 class="text-4xl font-black text-denim mt-2 tracking-tighter"><?= str_pad($creadosHoy, 3, '0', STR_PAD_LEFT) ?></h3>
        </div>

        <div class="bg-white p-8 rounded-[2.5rem] border border-denim/5 shadow-xl transition-all hover:translate-y-[-4px]">
            <div class="flex items-center justify-between mb-8">
                <div class="p-4 rounded-2xl bg-cerulean/10 text-cerulean border border-black/5">
                    <i class="fas fa-edit text-2xl"></i>
                </div>
                <span class="text-[9px] font-black text-denim/40 uppercase tracking-widest">Hoy</span>
            </div>
            <p class="text-[10px] font-black text-denim/60 uppercase tracking-widest">Modificaciones</p>
            <h3 class="text-4xl font-black text-denim mt-2 tracking-tighter"><?= str_pad($modificadosHoy, 2, '0', STR_PAD_LEFT) ?></h3>
        </div>

        <div class="bg-white p-8 rounded-[2.5rem] border border-denim/5 shadow-xl transition-all hover:translate-y-[-4px]">
            <div class="flex items-center justify-between mb-8">
                <div class="p-4 rounded-2xl bg-red-500/10 text-red-600 border border-black/5">
                    <i class="fas fa-trash text-2xl"></i>
                </div>
                <span class="text-[9px] font-black text-denim/40 uppercase tracking-widest">Hoy</span>
            </div>
            <p class="text-[10px] font-black text-denim/60 uppercase tracking-widest">Alertas / Eliminaciones</p>
            <h3 class="text-4xl font-black text-denim mt-2 tracking-tighter"><?= str_pad($eliminadosHoy, 2, '0', STR_PAD_LEFT) ?></h3>
        </div>
    </div>

    <!-- Filter Bar -->
    <form method="GET" action="/auditoria"
          class="bg-white rounded-[2.5rem] p-4 lg:p-6 flex flex-col md:flex-row items-center gap-4 border border-denim/5 shadow-xl">
        <div class="flex items-center space-x-3 px-4 py-2 border-r border-denim/10 hidden md:flex shrink-0">
            <div class="w-10 h-10 rounded-xl bg-cerulean/10 flex items-center justify-center text-cerulean">
                <i class="fas fa-filter"></i>
            </div>
            <span class="text-[10px] font-black uppercase tracking-[0.2em] text-denim">Filtros</span>
        </div>
        
        <div class="flex-1 grid grid-cols-1 sm:grid-cols-5 gap-4 w-full">
            <div class="relative">
                <i class="fas fa-user absolute left-4 top-1/2 -translate-y-1/2 text-denim/30 text-sm"></i>
                <select name="usuario" id="filtroUsuario" class="w-full bg-eggshell/40 border border-denim/5 rounded-2xl pl-10 pr-4 py-3.5 text-xs font-bold text-denim appearance-none outline-none focus:ring-2 focus:ring-cerulean/20 cursor-pointer">
                    <option value="">Todos los Usuarios</option>
                    <?php foreach ($opcionesUsuarios as $usuario): ?>
                        <option value="<?= htmlspecialchars($usuario) ?>" <?= ($filtros['usuario'] ?? '') === $usuario ? 'selected' : '' ?>><?= htmlspecialchars($usuario) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="relative">
                <i class="fas fa-layer-group absolute left-4 top-1/2 -translate-y-1/2 text-denim/30 text-sm"></i>
                <select name="modulo" id="filtroModulo" class="w-full bg-eggshell/40 border border-denim/5 rounded-2xl pl-10 pr-4 py-3.5 text-xs font-bold text-denim appearance-none outline-none focus:ring-2 focus:ring-cerulean/20 cursor-pointer">
                    <option value="">Todos los Módulos</option>
                    <?php foreach ($opcionesModulos as $mod): ?>
                        <option value="<?= htmlspecialchars($mod) ?>" <?= ($filtros['modulo'] ?? '') === $mod ? 'selected' : '' ?>><?= htmlspecialchars($mod) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="relative">
                <i class="fas fa-calendar absolute left-4 top-1/2 -translate-y-1/2 text-denim/30 text-sm"></i>
                <input type="date" name="fecha_inicio" id="fechaInicio" value="<?= htmlspecialchars($filtros['fecha_inicio'] ?? '') ?>"
                       class="w-full bg-eggshell/40 border border-denim/5 rounded-2xl pl-10 pr-4 py-3.5 text-xs font-bold text-denim appearance-none outline-none focus:ring-2 focus:ring-cerulean/20 cursor-pointer" />
            </div>
            <div class="relative">
                <i class="fas fa-calendar absolute left-4 top-1/2 -translate-y-1/2 text-denim/30 text-sm"></i>
                <input type="date" name="fecha_fin" id="fechaFin" value="<?= htmlspecialchars($filtros['fecha_fin'] ?? '') ?>"
                       class="w-full bg-eggshell/40 border border-denim/5 rounded-2xl pl-10 pr-4 py-3.5 text-xs font-bold text-denim appearance-none outline-none focus:ring-2 focus:ring-cerulean/20 cursor-pointer" />
            </div>

            <div class="flex gap-2">
                <button type="submit" class="flex-1 px-4 py-3.5 bg-denim text-white rounded-2xl text-[10px] font-black uppercase tracking-widest">
                    <i class="fas fa-search mr-1"></i>Filtrar
                </button>
                <a href="/auditoria" class="px-4 py-3.5 bg-eggshell text-denim rounded-2xl text-[10px] font-black uppercase tracking-widest border border-denim/10">
                    Limpiar
                </a>
            </div>
        </div>
    </form>

    <!-- Audit Table -->
    <div class="bg-white rounded-[3.5rem] border border-denim/5 shadow-2xl overflow-hidden p-8 lg:p-12">
        <div class="flex items-center space-x-4 mb-8 border-b border-denim/5 pb-6">
            <div class="w-12 h-12 rounded-2xl bg-denim/5 flex items-center justify-center text-denim border border-denim/10">
                <i class="fas fa-shield-alt text-xl"></i>
            </div>
            <div>
                <h3 class="font-black text-denim uppercase tracking-widest text-sm">Registro de Modificaciones</h3>
                <p class="text-[10px] font-bold text-denim/40 mt-1">Solo lectura. Inmutable bajo normativa ISO/IEC 27001.</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr>
                        <th scope="col" class="px-6 py-4 text-[9px] uppercase font-black text-denim/40 tracking-[0.2em] border-b border-denim/5">Fecha y Hora</th>
                        <th scope="col" class="px-6 py-4 text-[9px] uppercase font-black text-denim/40 tracking-[0.2em] border-b border-denim/5">Usuario / Autor</th>
                        <th scope="col" class="px-6 py-4 text-[9px] uppercase font-black text-denim/40 tracking-[0.2em] border-b border-denim/5">Módulo y Acción</th>
                        <th scope="col" class="px-6 py-4 text-[9px] uppercase font-black text-denim/40 tracking-[0.2em] border-b border-denim/5">Detalle Resumido</th>
                        <th scope="col" class="px-6 py-4 text-center text-[9px] uppercase font-black text-denim/40 tracking-[0.2em] border-b border-denim/5">Inspeccionar</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-denim/5">
                    <?php foreach ($logs as $log): ?>
                        <?php
                        $fecha = new DateTime($log['fecha_registro']);
                        $fechaFormateada = $fecha->format('d M Y, H:i:s');
                        ?>
                    <tr class="hover:bg-eggshell/30 transition-all group cursor-pointer" 
                        onclick="abrirDetalleLog(<?= htmlspecialchars(json_encode($log)) ?>)">
                        <td class="px-6 py-6 font-mono text-xs text-denim/60 font-bold whitespace-nowrap">
                            <?= $fechaFormateada ?>
                        </td>
                        <td class="px-6 py-6">
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 rounded-lg bg-denim/5 flex items-center justify-center border border-denim/10 shrink-0">
                                    <i class="fas fa-user text-sm text-denim/50"></i>
                                </div>
                                <span class="text-xs font-black text-denim"><?= htmlspecialchars($log['nombre_usuario']) ?></span>
                            </div>
                        </td>
                        <td class="px-6 py-6">
                            <div class="flex items-center space-x-2">
                                <span class="px-3 py-1 border rounded-lg text-[9px] font-black uppercase tracking-widest <?= getActionColor($log['nombre_accion']) ?>">
                                    <?= htmlspecialchars($log['nombre_accion']) ?>
                                </span>
                                <?php if ($log['modulo']): ?>
                                    <span class="text-[10px] font-bold text-denim/40 uppercase tracking-widest"><?= htmlspecialchars($log['modulo']) ?></span>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td class="px-6 py-6">
                            <p class="text-xs font-medium text-denim/70 line-clamp-1 max-w-md">
                                <?= htmlspecialchars($log['detalle'] ?? 'Sin detalles') ?>
                            </p>
                        </td>
                        <td class="px-6 py-6 text-center">
                            <button type="button" aria-label="Inspeccionar registro" title="Ver detalle del registro" class="w-8 h-8 rounded-full bg-white border border-denim/10 flex items-center justify-center text-denim/40 hover:text-cerulean hover:scale-110 transition-all shadow-sm mx-auto">
                                <i class="fas fa-arrow-right text-sm" aria-hidden="true"></i>
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php include __DIR__ . '/Modals/ModalAuditoria.php'; ?>
<script>
function abrirDetalleLog(log) {
    const modal = document.getElementById('modalDetalleLog');
    
    // Rellenar datos del modal
    document.getElementById('logId').textContent = 'LOG-' + (log.id_bitacora || log.id || '—');
    document.getElementById('logTimestamp').textContent = log.fecha_registro;
    document.getElementById('logUsuario').textContent = log.nombre_usuario;
    document.getElementById('logModulo').textContent = log.modulo || 'N/A';
    document.getElementById('logAccion').textContent = log.nombre_accion;
    document.getElementById('logAccion').className = 'inline-block px-3 py-1 mt-1 border rounded-lg text-[9px] font-black uppercase tracking-widest ' + getActionColorClass(log.nombre_accion);
    document.getElementById('logDetalle').textContent = log.detalle || 'Sin detalles adicionales';
    
    modal.classList.remove('hidden');
}

function cerrarDetalleLog() {
    document.getElementById('modalDetalleLog').classList.add('hidden');
}

function getActionColorClass(accion) {
    switch(String(accion || '').toUpperCase()) {
        case 'CREAR':
        case 'INGRESAR': return 'bg-green-100 text-green-700 border-green-200';
        case 'EDITAR':
        case 'TRASLADAR': return 'bg-blue-100 text-blue-700 border-blue-200';
        case 'ELIMINAR': return 'bg-red-100 text-red-700 border-red-200';
        default: return 'bg-gray-100 text-gray-700 border-gray-200';
    }
}

function exportarLogs() {
    const parametros = new URLSearchParams();
    ['usuario', 'modulo', 'fecha_inicio', 'fecha_fin'].forEach((campo) => {
        const control = document.querySelector('[name="' + campo + '"]');
        if (control && control.value) {
            parametros.set(campo, control.value);
        }
    });

    const query = parametros.toString();
    window.location.href = '/auditoria/exportar' + (query ? '?' + query : '');
}
</script>