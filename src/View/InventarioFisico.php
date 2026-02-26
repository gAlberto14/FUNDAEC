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
                    placeholder="Buscar por serie o código..." 
                    class="w-full bg-white border border-denim/20 rounded-xl pl-12 pr-4 py-3 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30 shadow-sm"
                />
            </div>
            <button 
                onclick="abrirModalNuevoActivo()"
                class="flex items-center space-x-2 px-6 py-3 bg-denim text-white rounded-xl font-black text-[10px] uppercase tracking-widest hover:brightness-110 transition-all shadow-lg"
            >
                <i class="fas fa-plus"></i>
                <span>Nuevo Activo</span>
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
                        <th class="px-6 py-4 text-[10px] uppercase font-black text-denim tracking-widest">Identificación</th>
                        <th class="px-6 py-4 text-[10px] uppercase font-black text-denim tracking-widest">Stock</th>
                        <th class="px-6 py-4 text-[10px] uppercase font-black text-denim tracking-widest">Estado</th>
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
                                    <p class="text-sm font-black"><?= $fisico['nombre_activo'] ?></p>
                                    <p class="text-[10px] text-denim/70 font-bold uppercase tracking-wider"><?= $fisico['mar_nombre'] ?> • <?= $fisico['nombre_categoria'] ?></p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-5">
                            <div class="space-y-1">
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-hashtag text-[10px] text-cerulean"></i>
                                    <span class="text-[10px] font-mono font-black">SN: <?= $fisico['serial'] ?></span>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-tag text-[10px] text-denim/40"></i>
                                    <span class="text-[9px] font-black text-denim/60 uppercase">COD: <?= $fisico['codigo'] ?></span>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-5 text-sm font-black">
                            <?= $fisico['stock'] ?> Unid.
                        </td>
                        <td class="px-6 py-5">
                            <span class="px-3 py-1 rounded-lg text-[9px] font-black uppercase tracking-widest <?= $fisico['estado'] == 1 ? 'bg-green-100 text-green-800 border border-green-200' : 'bg-red-50 text-red-800 border border-red-200' ?>">
                                <?= $fisico['nombre_estado'] ?>
                            </span>
                        </td>
                        <td class="px-6 py-5 text-xs font-bold">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-map-marker-alt text-[10px] text-denim/40"></i>
                                <span><?= $fisico['nombre_ubicacion'] ?></span>
                            </div>
                        </td>
                        <td class="px-6 py-5 text-center">
                            <button class="p-2 rounded-lg text-denim/40 hover:text-denim hover:bg-eggshell transition-all">
                                <i class="fas fa-ellipsis-h"></i>
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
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

// Búsqueda en tiempo real
document.getElementById('search-activos')?.addEventListener('input', (e) => {
    const term = e.target.value.toLowerCase();
    document.querySelectorAll('tbody tr').forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(term) ? '' : 'none';
    });
});
</script>