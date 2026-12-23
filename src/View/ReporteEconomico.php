<?php
$modulo = "Reporte Económico";
$puedeExportarEconomico = \App\Security\Permisos::puede('economico.exportar', (string) ($_SESSION['user_role'] ?? ''));

// Función para formatear números como moneda
function formatearMoneda($valor) {
    return '$' . number_format((float) ($valor ?? 0), 0, ',', '.');
}
?>

<div class="space-y-8 animate-in fade-in duration-700 pb-10">
    
    <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6">
        <div>
            <h1 class="text-4xl font-black text-denim tracking-tight"><?= $modulo ?></h1>
            <p class="text-[11px] font-black text-denim/40 uppercase tracking-[0.3em] mt-2">Depreciación, valor de activos y ROI</p>
        </div>
        
    <div class="flex items-center space-x-3">
        <a href="/economico/imprimir" target="_blank" rel="noopener"
           class="flex items-center space-x-2 px-6 py-4 bg-white border border-denim/20 text-denim rounded-[2rem] font-black text-[10px] uppercase tracking-widest shadow-lg hover:bg-eggshell transition-all">
            <i class="fas fa-print"></i>
            <span>Imprimir</span>
        </a>
        <?php if ($puedeExportarEconomico): ?>
        <a href="/economico/pdf" 
           class="flex items-center space-x-2 px-8 py-4 bg-denim text-white rounded-[2rem] font-black text-[10px] uppercase tracking-widest shadow-xl hover:scale-[1.02] active:scale-95 transition-all">
            <i class="fas fa-file-pdf"></i>
            <span>Exportar PDF</span>
        </a>
        <?php endif; ?>
    </div>

    </div>

    <!-- KPI Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Valor Adquisición -->
        <div class="bg-white p-8 rounded-[2.5rem] border border-denim/5 shadow-xl transition-all hover:translate-y-[-4px]">
            <div class="flex items-center justify-between mb-8">
                <div class="p-4 rounded-2xl bg-cerulean/10 text-cerulean border border-black/5">
                    <i class="fas fa-dollar-sign text-2xl"></i>
                </div>
                <span class="text-[9px] font-black text-denim/40 uppercase tracking-widest">Inventario total</span>
            </div>
            <p class="text-[10px] font-black text-denim/60 uppercase tracking-widest">Valor Adquisición</p>
            <h3 class="text-4xl font-black text-denim mt-2 tracking-tighter">
                <?= formatearMoneda($valorAdquisicion) ?>
            </h3>
        </div>

        <!-- Valor Actual (Neto) -->
        <div class="bg-white p-8 rounded-[2.5rem] border border-denim/5 shadow-xl transition-all hover:translate-y-[-4px]">
            <div class="flex items-center justify-between mb-8">
                <div class="p-4 rounded-2xl bg-red-100 text-red-600 border border-black/5">
                    <i class="fas fa-chart-line text-2xl"></i>
                </div>
                <span class="text-[9px] font-black text-denim/40 uppercase tracking-widest">Inventario total</span>
            </div>
            <p class="text-[10px] font-black text-denim/60 uppercase tracking-widest">Valor Actual (Neto)</p>
            <h3 class="text-4xl font-black text-denim mt-2 tracking-tighter">
                <?= formatearMoneda($valorActual) ?>
            </h3>
            <p class="text-[9px] font-bold text-red-600 mt-2">
                Depreciación: <?= formatearMoneda($depreciacionAcumulada) ?>
            </p>
        </div>

        <!-- Retorno Alquileres -->
        <div class="bg-white p-8 rounded-[2.5rem] border border-denim/5 shadow-xl transition-all hover:translate-y-[-4px]">
            <div class="flex items-center justify-between mb-8">
                <div class="p-4 rounded-2xl bg-green-100 text-green-800 border border-black/5">
                    <i class="fas fa-arrow-trend-up text-2xl"></i>
                </div>
                <span class="text-[9px] font-black text-denim/40 uppercase tracking-widest">Inventario total</span>
            </div>
            <p class="text-[10px] font-black text-denim/60 uppercase tracking-widest">Retorno Alquileres</p>
            <h3 class="text-4xl font-black text-denim mt-2 tracking-tighter">
                <?= formatearMoneda($retornoAlquileres) ?>
            </h3>
            <?php 
            $roi = $valorAdquisicion > 0 ? ($retornoAlquileres / $valorAdquisicion) * 100 : 0;
            ?>
            <p class="text-[9px] font-bold text-green-700 mt-2">
                ROI: <?= number_format($roi, 2) ?>%
            </p>
        </div>
    </div>

    <!-- Tabla de Auditoría Contable -->
    <div class="bg-white rounded-[3.5rem] border border-denim/5 shadow-2xl overflow-hidden p-8 lg:p-10">
        <div class="flex items-center space-x-4 mb-8 border-b border-denim/5 pb-6">
            <div class="w-12 h-12 rounded-2xl bg-denim/5 flex items-center justify-center text-denim border border-denim/10">
                <i class="fas fa-shield-check text-xl"></i>
            </div>
            <div>
                <h3 class="font-black text-denim uppercase tracking-widest text-sm">Auditoría Contable</h3>
                <p class="text-[10px] font-bold text-denim/40 mt-1">Desglose por categoría de activo físico</p>
            </div>
        </div>

        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr>
                        <th scope="col" class="px-6 py-4 text-[9px] uppercase font-black text-denim/40 tracking-[0.2em] border-b border-denim/5">Categoría de Activo</th>
                        <th scope="col" class="px-6 py-4 text-[9px] uppercase font-black text-denim/40 tracking-[0.2em] border-b border-denim/5">Inversión Inicial</th>
                        <th scope="col" class="px-6 py-4 text-[9px] uppercase font-black text-denim/40 tracking-[0.2em] border-b border-denim/5">Depreciación Acum.</th>
                        <th scope="col" class="px-6 py-4 text-[9px] uppercase font-black text-denim/40 tracking-[0.2em] border-b border-denim/5">Valor Neto Actual</th>
                        <th scope="col" class="px-6 py-4 text-[9px] uppercase font-black text-denim/40 tracking-[0.2em] border-b border-denim/5 text-center">% Depreciado</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-denim/5">
                    <?php foreach ($reporteCategoria as $cat): ?>
                        <?php
                        $sinValorCategoria = ($cat['inversion_inicial'] ?? null) === null;
                        $activosSinValor = (int) ($cat['activos_sin_valor'] ?? 0);
                        $porcentajeDepreciado = (!$sinValorCategoria && $cat['inversion_inicial'] > 0)
                            ? ($cat['depreciacion_acumulada'] / $cat['inversion_inicial']) * 100
                            : 0;
                        ?>
                    <tr class="hover:bg-eggshell/30 transition-all group">
                        <td class="px-6 py-6">
                            <p class="text-sm font-black text-denim"><?= htmlspecialchars($cat['nombre_categoria']) ?></p>
                            <p class="text-[9px] font-bold text-denim/40 uppercase tracking-widest mt-1">
                                <?= $cat['cantidad_activos'] ?> Activos<?= $activosSinValor > 0 ? ' · ' . $activosSinValor . ' sin valor' : '' ?>
                            </p>
                        </td>
                        <td class="px-6 py-6 text-sm font-black text-denim/70">
                            <?= $sinValorCategoria ? '<span class="text-denim/40">Sin valor</span>' : formatearMoneda($cat['inversion_inicial']) ?>
                        </td>
                        <td class="px-6 py-6 text-sm font-black text-red-600">
                            <?= $sinValorCategoria ? '<span class="text-denim/40">—</span>' : '-' . formatearMoneda($cat['depreciacion_acumulada']) ?>
                        </td>
                        <td class="px-6 py-6 text-base font-black text-cerulean">
                            <?= $sinValorCategoria ? '<span class="text-denim/40">—</span>' : formatearMoneda($cat['valor_neto_actual']) ?>
                        </td>
                        <td class="px-6 py-6 text-center">
                            <div class="flex items-center justify-center space-x-2">
                                <div class="w-24 h-2 bg-gray-200 rounded-full overflow-hidden">
                                    <div class="h-full bg-red-500 transition-all" 
                                         style="width: <?= $sinValorCategoria ? 0 : min($porcentajeDepreciado, 100) ?>%">
                                    </div>
                                </div>
                                <span class="text-xs font-black text-denim/60">
                                    <?= $sinValorCategoria ? '—' : number_format($porcentajeDepreciado, 1) . '%' ?>
                                </span>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>

                    <?php if (empty($reporteCategoria)): ?>
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center">
                            <div class="text-denim/30">
                                <i class="fas fa-inbox text-4xl mb-4"></i>
                                <p class="text-sm font-bold">No hay datos disponibles</p>
                            </div>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Resumen Final -->
        <div class="mt-8 pt-6 border-t border-denim/10 grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-eggshell/30 rounded-2xl p-6">
                <p class="text-[9px] font-black text-denim/40 uppercase tracking-widest mb-2">Total Invertido</p>
                <p class="text-2xl font-black text-denim"><?= formatearMoneda($valorAdquisicion) ?></p>
            </div>
            <div class="bg-red-50 rounded-2xl p-6">
                <p class="text-[9px] font-black text-red-700 uppercase tracking-widest mb-2">Depreciación Total</p>
                <p class="text-2xl font-black text-red-600">-<?= formatearMoneda($depreciacionAcumulada) ?></p>
            </div>
            <div class="bg-green-50 rounded-2xl p-6">
                <p class="text-[9px] font-black text-green-800 uppercase tracking-widest mb-2">Valor Patrimonial</p>
                <p class="text-2xl font-black text-green-700"><?= formatearMoneda($valorActual) ?></p>
            </div>
        </div>
    </div>
</div>