<?php
$modulo = "Alquiler de Activos";

// Datos hardcodeados (luego los reemplazas con tu query)
$alquileres = [
    [
        'cliente' => 'Prod. Audiovisual Norte S.A.',
        'tipo_cliente' => 'B2B Corp',
        'activo' => 'Kit Cámaras Sony A7',
        'dias' => 5,
        'total' => '1,250,000',
        'estado' => 'En Curso',
        'estado_class' => 'bg-green-50 text-green-700 border-green-100'
    ],
    [
        'cliente' => 'Evento Institucional UniValle',
        'tipo_cliente' => 'B2B Corp',
        'activo' => 'Proyector 4K + Sonido',
        'dias' => 2,
        'total' => '320,000',
        'estado' => 'Cotización',
        'estado_class' => 'bg-yellow-50 text-yellow-700 border-yellow-100'
    ]
];
?>

<div class="space-y-8 animate-in fade-in duration-700 pb-10">
    
    <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6">
        <div>
            <h1 class="text-4xl font-black text-denim tracking-tight"><?= $modulo ?></h1>
            <p class="text-[11px] font-black text-denim/40 uppercase tracking-[0.3em] mt-2">Gestión comercial, contratos y cotizaciones</p>
        </div>
        
        <button onclick="abrirModalCotizacion()" 
                class="flex items-center space-x-2 px-8 py-4 bg-denim text-white rounded-[2rem] font-black text-[10px] uppercase tracking-widest shadow-xl hover:scale-[1.02] active:scale-95 transition-all">
            <i class="fas fa-plus"></i>
            <span>Nueva Cotización</span>
        </button>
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
                        <th class="px-6 py-4 text-[9px] uppercase font-black text-denim/40 tracking-[0.2em] border-b border-denim/5">Cliente / Proyecto</th>
                        <th class="px-6 py-4 text-[9px] uppercase font-black text-denim/40 tracking-[0.2em] border-b border-denim/5">Activo</th>
                        <th class="px-6 py-4 text-[9px] uppercase font-black text-denim/40 tracking-[0.2em] border-b border-denim/5">Periodo</th>
                        <th class="px-6 py-4 text-[9px] uppercase font-black text-denim/40 tracking-[0.2em] border-b border-denim/5">Total (Inc. IVA)</th>
                        <th class="px-6 py-4 text-[9px] uppercase font-black text-denim/40 tracking-[0.2em] border-b border-denim/5">Estado</th>
                        <th class="px-6 py-4 text-center text-[9px] uppercase font-black text-denim/40 tracking-[0.2em] border-b border-denim/5">Acción</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-denim/5">
                    <?php foreach ($alquileres as $alq): ?>
                    <tr class="group hover:bg-eggshell/30 transition-all cursor-pointer">
                        <td class="px-6 py-6">
                            <p class="text-sm font-black text-denim"><?= $alq['cliente'] ?></p>
                            <p class="text-[10px] font-bold text-denim/40 uppercase tracking-widest mt-1"><?= $alq['tipo_cliente'] ?></p>
                        </td>
                        <td class="px-6 py-6">
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 rounded-lg bg-denim/5 flex items-center justify-center">
                                    <i class="fas fa-shopping-bag text-cerulean text-xs"></i>
                                </div>
                                <span class="text-xs font-bold text-denim"><?= $alq['activo'] ?></span>
                            </div>
                        </td>
                        <td class="px-6 py-6">
                            <div class="flex items-center space-x-2 text-denim/60">
                                <i class="far fa-calendar text-xs"></i>
                                <span class="text-xs font-bold"><?= $alq['dias'] ?> Días</span>
                            </div>
                        </td>
                        <td class="px-6 py-6">
                            <span class="text-sm font-black text-denim">$<?= $alq['total'] ?></span>
                        </td>
                        <td class="px-6 py-6">
                            <span class="px-4 py-1.5 rounded-xl text-[9px] uppercase font-black tracking-widest border shadow-sm <?= $alq['estado_class'] ?>">
                                <?= $alq['estado'] ?>
                            </span>
                        </td>
                        <td class="px-6 py-6 text-center">
                            <button class="w-8 h-8 rounded-full bg-white border border-denim/10 flex items-center justify-center text-denim/40 hover:text-cerulean hover:scale-110 transition-all shadow-sm mx-auto opacity-0 group-hover:opacity-100">
                                <i class="fas fa-chevron-right text-xs"></i>
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/Modals/ModalAlquiler.php'; ?>

<script>
function abrirModalCotizacion() {
    document.getElementById('modalNuevaCotizacion').classList.remove('hidden');
}

function cerrarModalCotizacion() {
    document.getElementById('modalNuevaCotizacion').classList.add('hidden');
}

// Búsqueda en tiempo real
document.getElementById('search-alquileres')?.addEventListener('input', (e) => {
    const term = e.target.value.toLowerCase();
    document.querySelectorAll('tbody tr').forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(term) ? '' : 'none';
    });
});
</script>