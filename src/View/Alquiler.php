<?php
$modulo = "Alquiler de Activos";
$puedeCrearAlquiler = \App\Security\Permisos::puede('alquileres.crear', (string) ($_SESSION['user_role'] ?? ''));
$puedeGestionarAlquiler = \App\Security\Permisos::puede('alquileres.gestionar', (string) ($_SESSION['user_role'] ?? ''));

// FunciÃ³n para determinar clase de estado
function getEstadoClass($estado, $diasRestantes = null)
{
    switch ($estado) {
        case 'cotizacion':
            return 'bg-yellow-50 text-yellow-700 border-yellow-100';
        case 'en curso':
            if ($diasRestantes !== null && $diasRestantes <= 3) {
                return 'bg-orange-50 text-orange-700 border-orange-100';
            }
            return 'bg-green-50 text-green-700 border-green-100';
        case 'por vencer':
            return 'bg-orange-50 text-orange-700 border-orange-100';
        case 'vencido':
            return 'bg-red-50 text-red-700 border-red-100';
        case 'finalizado':
            return 'bg-blue-50 text-blue-700 border-blue-100';
        default:
            return 'bg-gray-50 text-gray-700 border-gray-100';
    }
}

// FunciÃ³n para formatear estado
function formatearEstado($estado)
{
    return ucwords(str_replace('_', ' ', $estado));
}
?>

<div class="space-y-8 animate-in fade-in duration-700 pb-10">


    <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6">
        <div>
            <h1 class="text-4xl font-black text-denim tracking-tight"><?= $modulo ?></h1>
            <p class="text-[11px] font-black text-denim/40 uppercase tracking-[0.3em] mt-2">Gestión comercial, contratos y cotizaciones</p>
        </div>

        <?php if ($puedeCrearAlquiler): ?>
            <button onclick="abrirModalCotizacion()"
                class="flex items-center space-x-2 px-8 py-4 bg-denim text-white rounded-[2rem] font-black text-[10px] uppercase tracking-widest shadow-xl hover:scale-[1.02] active:scale-95 transition-all">
                <i class="fas fa-plus"></i>
                <span>Nueva Cotización</span>
            </button>
        <?php endif; ?>
    </div>

    <div class="bg-white rounded-[3.5rem] border border-denim/5 shadow-2xl overflow-hidden p-8 lg:p-12">
        <div class="flex items-center justify-between mb-8 border-b border-denim/5 pb-6">
            <div class="flex items-center space-x-4">
                <div class="w-12 h-12 rounded-2xl bg-cerulean/10 flex items-center justify-center text-cerulean border border-cerulean/20">
                    <i class="fas fa-shopping-bag"></i>
                </div>
                <div>
                    <h3 class="font-black text-denim uppercase tracking-widest text-sm">Alquileres Activos</h3>
                    <p class="text-[10px] font-bold text-denim/40 mt-1">Operaciones en curso y cotizaciones pendientes</p>
                </div>
            </div>
            <div class="relative hidden md:block w-64">
                <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-denim/30 text-xs"></i>
                <input
                    type="text"
                    id="search-alquileres"
                    placeholder="Buscar cliente..."
                    class="w-full bg-eggshell/40 border border-denim/5 rounded-2xl pl-12 pr-4 py-3 text-xs font-bold text-denim focus:ring-2 focus:ring-cerulean/20 outline-none transition-all" 
                />
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr>
                        <th scope="col" class="px-6 py-4 text-[9px] uppercase font-black text-denim/40 tracking-[0.2em] border-b border-denim/5">Cliente / Proyecto</th>
                        <th scope="col" class="px-6 py-4 text-[9px] uppercase font-black text-denim/40 tracking-[0.2em] border-b border-denim/5">Activo</th>
                        <th scope="col" class="px-6 py-4 text-[9px] uppercase font-black text-denim/40 tracking-[0.2em] border-b border-denim/5">Periodo</th>
                        <th scope="col" class="px-6 py-4 text-[9px] uppercase font-black text-denim/40 tracking-[0.2em] border-b border-denim/5">Total (Inc. IVA)</th>
                        <th scope="col" class="px-6 py-4 text-[9px] uppercase font-black text-denim/40 tracking-[0.2em] border-b border-denim/5">Estado</th>
                        <th scope="col" class="px-6 py-4 text-center text-[9px] uppercase font-black text-denim/40 tracking-[0.2em] border-b border-denim/5">Acción</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-denim/5">
                    <?php foreach ($alquileres as $alq): ?>
                        <?php
                        $fechaInicio = new DateTime($alq['fecha_inicio']);
                        $fechaFin = new DateTime($alq['fecha_fin']);
                        $dias = $fechaInicio->diff($fechaFin)->days;
                        ?>
                        <tr class="group hover:bg-eggshell/30 transition-all cursor-pointer">
                            <td class="px-6 py-6">
                                <p class="text-sm font-black text-denim"><?= htmlspecialchars($alq['cliente']) ?></p>
                                <p class="text-[10px] font-bold text-denim/40 uppercase tracking-widest mt-1"><?= htmlspecialchars($alq['proyecto']) ?></p>
                            </td>
                            <td class="px-6 py-6">
                                <div class="flex items-center space-x-3">
                                    <div class="w-8 h-8 rounded-lg bg-denim/5 flex items-center justify-center">
                                        <i class="fas fa-shopping-bag text-cerulean text-xs"></i>
                                    </div>
                                    <div>
                                        <span class="text-xs font-bold text-denim block"><?= htmlspecialchars($alq['nombre_activo']) ?></span>
                                        <span class="text-[9px] text-denim/50"><?= htmlspecialchars($alq['codigo']) ?> Cant: <?= $alq['cantidad'] ?></span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-6">
                                <div class="flex items-center space-x-2 text-denim/60">
                                    <i class="far fa-calendar text-xs"></i>
                                    <span class="text-xs font-bold"><?= $dias ?> Días</span>
                                </div>
                            </td>
                            <td class="px-6 py-6">
                                <span class="text-sm font-black text-denim">$<?= number_format($alq['total'], 0, ',', '.') ?></span>
                            </td>
                            <td class="px-6 py-6">
                                <span class="px-4 py-1.5 rounded-xl text-[9px] uppercase font-black tracking-widest border shadow-sm <?= getEstadoClass($alq['estado'], $alq['dias_restantes']) ?>">
                                    <?= formatearEstado($alq['estado']) ?>
                                </span>
                            </td>
                            <td class="px-6 py-6 text-center">
                                <?php if ($puedeGestionarAlquiler): ?>
                                    <button onclick='abrirModalAcciones(<?= json_encode($alq) ?>)'
                                        class="w-8 h-8 rounded-full bg-white border border-denim/10 flex items-center justify-center text-denim/40 hover:text-cerulean hover:scale-110 transition-all shadow-sm mx-auto opacity-0 group-hover:opacity-100">
                                        <i class="fas fa-ellipsis-v text-xs"></i>
                                    </button>
                                <?php else: ?>
                                    <span class="text-[10px] font-bold text-denim/30 uppercase">—</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/Modals/ModalAlquiler.php'; ?>
<?php include __DIR__ . '/Modals/ModalAccionesAlquiler.php'; ?>

<script>
function abrirModalCotizacion() {
    document.getElementById('modalNuevaCotizacion').classList.remove('hidden');
}

function cerrarModalCotizacion() {
    document.getElementById('modalNuevaCotizacion').classList.add('hidden');
}
function abrirModalAcciones(alquiler) {
    const modal = document.getElementById('modalAccionesAlquiler');
    document.getElementById('alquiler-id').value = alquiler.id_alquiler;
    document.getElementById('alquiler-estado-actual').value = alquiler.estado;
    document.getElementById('alquiler-cliente-nombre').textContent = alquiler.cliente;
    document.getElementById('alquiler-activo-nombre').textContent = alquiler.nombre_activo;
    
    // Mostrar/ocultar botones según estado
    const btnIniciar = document.getElementById('btn-iniciar');
    const btnFinalizar = document.getElementById('btn-finalizar');
    const btnCancelar = document.getElementById('btn-cancelar');
    
    btnIniciar.classList.add('hidden');
    btnFinalizar.classList.add('hidden');
    btnCancelar.classList.remove('hidden');
    
    if (alquiler.estado === 'cotizacion') {
        btnIniciar.classList.remove('hidden');
    } else if (alquiler.estado === 'en curso') {
        btnFinalizar.classList.remove('hidden');
    }
    
    modal.classList.remove('hidden');
}

function cerrarModalAcciones() {
    document.getElementById('modalAccionesAlquiler').classList.add('hidden');
}

// BÃºsqueda en tiempo real
document.getElementById('search-alquileres')?.addEventListener('input', (e) => {
    const term = e.target.value.toLowerCase();
    document.querySelectorAll('tbody tr').forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(term) ? '' : 'none';
    });
});

// Cerrar modal y descargar PDF al crear cotizaciÃ³n
document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    
    // Si hay un PDF generado, cerrarlo modal y descargarlo
    if (urlParams.get('success') === '1' && urlParams.get('pdf')) {
        cerrarModalCotizacion();
        
        // Descargar PDF automÃ¡ticamente
        const pdfFilename = urlParams.get('pdf');
        const link = document.createElement('a');
        link.href = '/downloads/' + pdfFilename;
        link.download = pdfFilename;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        
        // Limpiar URL
        window.history.replaceState({}, document.title, '/alquileres');
        
        // Mostrar mensaje de exito
        appAlert({
            icon: 'success',
            title: 'Cotizacion creada',
            text: 'La cotizacion se creo exitosamente. El PDF se esta descargando.'
        });
    }
    
    // Mensaje de actualizacion
    if (urlParams.get('update') === '1') {
        appAlert({
            icon: 'success',
            title: 'Estado actualizado',
            text: 'El estado del alquiler fue actualizado correctamente.'
        });
        window.history.replaceState({}, document.title, '/alquileres');
    }
    
    // Mensaje de error
    if (urlParams.get('error')) {
        appAlert({
            icon: 'error',
            title: 'No se pudo actualizar',
            text: decodeURIComponent(urlParams.get('error'))
        });
        window.history.replaceState({}, document.title, '/alquileres');
    }
});
</script>
