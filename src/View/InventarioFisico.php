<?php
$modulo = "Inventario de Activos";
?>

<div class="space-y-6 animate-in fade-in duration-500">
    
    <!-- Page Header -->
    <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6">
        <div class="flex flex-col">
            <h1 class="text-3xl font-black text-denim tracking-tight"><?= $modulo ?></h1>
            <p class="text-sm font-bold text-denim/90 uppercase tracking-widest mt-1">Control técnico y trazabilidad de hardware</p>
        </div>
        
        <div class="flex items-center space-x-3 w-full lg:w-auto">
            <div class="relative flex-1 lg:w-64">
                <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-denim/60"></i>
                <input 
                    type="text" 
                    id="search-activos"
                    placeholder="Buscar por código o nombre..." 
                    class="w-full bg-white border border-denim/20 rounded-xl pl-12 pr-4 py-3 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30 shadow-sm"
                />
            </div>
            <button 
                onclick="abrirModalNuevoActivo()"
                class="flex items-center space-x-2 px-6 py-3 bg-denim text-white rounded-xl font-black text-[10px] uppercase tracking-widest hover:brightness-110 transition-all shadow-lg"
            >
                <i class="fas fa-plus"></i>
                <span>Nuevo Lote</span>
            </button>
        </div>
    </div>

    <!-- Table Section -->
    <div class="bg-white rounded-2xl border border-denim/20 shadow-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-eggshell/60 border-b border-denim/10">
                    <tr>
                        <th class="px-6 py-4 text-[10px] uppercase font-black text-denim tracking-widest">Activo / Marca</th>
                        <th class="px-6 py-4 text-[10px] uppercase font-black text-denim tracking-widest">Stock Total</th>
                        <th class="px-6 py-4 text-[10px] uppercase font-black text-denim tracking-widest">Disponibles</th>
                        <th class="px-6 py-4 text-[10px] uppercase font-black text-denim tracking-widest">Ubicación</th>
                        <th class="px-6 py-4 text-center text-[10px] uppercase font-black text-denim tracking-widest">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-denim/10">
                    <?php foreach ($inventario_fisico as $fisico): ?>
                    <tr class="hover:bg-eggshell/30 transition-all group text-denim">
                        <td class="px-6 py-5">
                            <div class="flex items-center space-x-4">
                                <div class="w-10 h-10 rounded-lg bg-denim/10 flex items-center justify-center text-denim border border-denim/20">
                                    <i class="fas fa-box"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-black"><?= htmlspecialchars($fisico['nombre_inventario']) ?></p>
                                    <p class="text-[10px] text-denim/70 font-bold uppercase tracking-wider"><?= $fisico['mar_nombre'] ?> • <?= $fisico['nombre_categoria'] ?></p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-5">
                            <div class="text-sm font-black text-denim">
                                <?= $fisico['stock_total'] ?> unidades
                            </div>
                        </td>
                        <td class="px-6 py-5">
                            <div class="flex items-center space-x-2">
                                <div class="w-16 h-2 bg-gray-200 rounded-full overflow-hidden">
                                    <?php 
                                    $porcentajeDisponible = $fisico['stock_total'] > 0 
                                        ? ($fisico['unidades_disponibles'] / $fisico['stock_total']) * 100 
                                        : 0;
                                    ?>
                                    <div class="h-full bg-green-500" style="width: <?= $porcentajeDisponible ?>%"></div>
                                </div>
                                <span class="text-sm font-black text-denim">
                                    <?= $fisico['unidades_disponibles'] ?>
                                </span>
                            </div>
                            <p class="text-[9px] text-denim/50 mt-1">
                                En uso: <?= $fisico['unidades_totales'] - $fisico['unidades_disponibles'] ?>
                            </p>
                        </td>
                        <td class="px-6 py-5 text-xs font-bold">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-map-marker-alt text-[10px] text-denim/40"></i>
                                <span><?= htmlspecialchars($fisico['nombre_ubicacion']) ?></span>
                            </div>
                        </td>
                        <td class="px-6 py-5 text-center">
                            <button onclick='verDetalleUnidades(<?= json_encode($fisico) ?>)'
                                class="p-2 rounded-lg text-denim/40 hover:text-denim hover:bg-eggshell transition-all">
                                <i class="fas fa-eye"></i>
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/Modals/ModalNuevoActivoFisico.php'; ?>

<script>
function abrirModalNuevoActivo() {
    document.getElementById('modalNuevoActivo').classList.remove('hidden');
}

function cerrarModalNuevoActivo() {
    document.getElementById('modalNuevoActivo').classList.add('hidden');
}

function verDetalleUnidades(fisico) {
    // Implementar modal de detalle si es necesario
    appAlert({
        icon: 'info',
        title: `Detalle de ${fisico.nombre_inventario}`,
        text: `Total: ${fisico.stock_total} unidades`
    });
}

// Búsqueda en tiempo real
document.getElementById('search-activos')?.addEventListener('input', (e) => {
    const term = e.target.value.toLowerCase();
    document.querySelectorAll('tbody tr').forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(term) ? '' : 'none';
    });
});

// Mensajes de notificación
document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    
    if (urlParams.get('success') === '1') {
        const cantidad = urlParams.get('cantidad') || '1';
        appAlert({
            icon: 'success',
            title: 'Lote creado',
            text: `Se crearon ${cantidad} unidades exitosamente.`
        });
        window.history.replaceState({}, document.title, '/inventario/fisico');
    }
    
    if (urlParams.get('error')) {
        appAlert({
            icon: 'error',
            title: 'Error',
            text: decodeURIComponent(urlParams.get('error'))
        });
        window.history.replaceState({}, document.title, '/inventario/fisico');
    }
});
</script>
