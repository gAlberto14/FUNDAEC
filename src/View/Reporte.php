<?php
$modulo = "Reportes Operativos";
$puedeExportarReportes = \App\Security\Permisos::puede('reportes.exportar', (string) ($_SESSION['user_role'] ?? ''));
?>

<div class="space-y-6 animate-in fade-in duration-700">

    <!-- Header Section -->
    <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6">
        <div>
            <h1 class="text-3xl font-black text-denim tracking-tight"><?= $modulo ?></h1>
            <p class="text-sm font-bold text-denim/90 uppercase tracking-widest mt-1">Consolidado de movimientos y métricas</p>
        </div>
        <?php if ($puedeExportarReportes): ?>
        <form action="/reportes/exportar" method="POST" style="display: inline;">
            <?= \App\Security\Csrf::field() ?>
            <input type="hidden" name="modulo" value="<?= htmlspecialchars($modulo_actual) ?>">
            <input type="hidden" name="periodo" value="<?= htmlspecialchars($periodo_actual) ?>">
            <button type="submit"
                class="flex items-center space-x-2 px-6 py-3.5 bg-denim text-white rounded-xl font-black text-[10px] uppercase tracking-widest hover:brightness-110 transition-all shadow-xl">
                <i class="fas fa-download"></i>
                <span>Exportar a Excel</span>
            </button>
        </form>
        <?php endif; ?>
    </div>

    <!-- Barra de Filtros -->
    <form method="GET" action="/reportes" class="bg-white rounded-2xl p-6 border border-denim/20 shadow-xl">
        <div class="flex flex-col md:flex-row items-center gap-4">
            <div class="flex items-center space-x-3 px-4 py-2 border-r border-denim/10">
                <div class="w-10 h-10 rounded-xl bg-cerulean/10 flex items-center justify-center text-cerulean">
                    <i class="fas fa-filter"></i>
                </div>
                <span class="text-[10px] font-black uppercase tracking-widest text-denim">Filtros</span>
            </div>
            <div class="flex-1 grid grid-cols-1 sm:grid-cols-3 gap-4 w-full">
                <div class="relative">
                    <i class="fas fa-layer-group absolute left-4 top-1/2 -translate-y-1/2 text-denim/30 text-xs"></i>
                    <select name="modulo"
                        class="w-full bg-eggshell/40 border border-denim/5 rounded-2xl pl-10 pr-4 py-3.5 text-xs font-bold text-denim appearance-none outline-none focus:ring-2 focus:ring-cerulean/20 cursor-pointer">
                        <?php foreach ($filtros['modulos'] as $key => $label): ?>
                            <option value="<?= $key ?>" <?= $modulo_actual === $key ? 'selected' : '' ?>><?= $label ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="relative">
                    <i class="fas fa-calendar-alt absolute left-4 top-1/2 -translate-y-1/2 text-denim/30 text-xs"></i>
                    <select name="periodo"
                        class="w-full bg-eggshell/40 border border-denim/5 rounded-2xl pl-10 pr-4 py-3.5 text-xs font-bold text-denim appearance-none outline-none focus:ring-2 focus:ring-cerulean/20 cursor-pointer">
                        <?php foreach ($filtros['periodos'] as $key => $label): ?>
                            <option value="<?= $key ?>" <?= $periodo_actual === $key ? 'selected' : '' ?>><?= $label ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" name="aplicar_filtros" value="1"
                    class="w-full py-3.5 bg-eggshell text-denim rounded-2xl text-[10px] font-black uppercase tracking-widest hover:bg-denim hover:text-white transition-all">
                    Aplicar Filtros
                </button>
            </div>
        </div>
    </form>

    <!-- Área de estadísticas -->
    <?php if (isset($estadisticas)): ?>

        <!-- Fila 1: Tarjetas de métricas -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

            <?php if (isset($estadisticas['inventario'])): ?>
            <div class="bg-white rounded-2xl p-6 border border-denim/20 shadow-xl">
                <div class="flex items-center space-x-3 mb-4">
                    <i class="fas fa-boxes text-cerulean text-2xl"></i>
                    <h3 class="text-xs font-black uppercase tracking-widest text-denim">Total Activos</h3>
                </div>
                <p class="text-4xl font-black text-denim"><?= number_format($estadisticas['inventario']['total_activos']) ?></p>
                <p class="text-[9px] font-bold text-denim/60 uppercase mt-2">
                    Valor registrado: $<?= number_format((float) ($estadisticas['inventario']['valor_total_inventario'] ?? 0)) ?>
                </p>
                <?php if ((int) ($estadisticas['inventario']['sin_valor'] ?? 0) > 0): ?>
                <p class="text-[9px] font-bold text-denim/50 uppercase mt-1">
                    Sin valor: <?= number_format((int) $estadisticas['inventario']['sin_valor']) ?> activos
                </p>
                <?php endif; ?>
            </div>

            <div class="bg-white rounded-2xl p-6 border border-denim/20 shadow-xl">
                <div class="flex items-center space-x-3 mb-4">
                    <i class="fas fa-check-circle text-cerulean text-2xl"></i>
                    <h3 class="text-xs font-black uppercase tracking-widest text-denim">Disponibles</h3>
                </div>
                <p class="text-4xl font-black text-denim"><?= number_format($estadisticas['inventario']['disponibles']) ?></p>
                <p class="text-[9px] font-bold text-denim/60 uppercase mt-2">Unidades disponibles</p>
            </div>

            <div class="bg-white rounded-2xl p-6 border border-denim/20 shadow-xl">
                <div class="flex items-center space-x-3 mb-4">
                    <i class="fas fa-user-check text-cerulean text-2xl"></i>
                    <h3 class="text-xs font-black uppercase tracking-widest text-denim">En Uso</h3>
                </div>
                <p class="text-4xl font-black text-denim"><?= number_format($estadisticas['inventario']['en_uso']) ?></p>
                <p class="text-[9px] font-bold text-denim/60 uppercase mt-2">Asignados en uso</p>
            </div>

            <div class="bg-white rounded-2xl p-6 border border-denim/20 shadow-xl">
                <div class="flex items-center space-x-3 mb-4">
                    <i class="fas fa-tools text-cerulean text-2xl"></i>
                    <h3 class="text-xs font-black uppercase tracking-widest text-denim">Mantenimiento</h3>
                </div>
                <p class="text-4xl font-black text-denim"><?= number_format($estadisticas['inventario']['mantenimiento']) ?></p>
                <p class="text-[9px] font-bold text-denim/60 uppercase mt-2">En mantenimiento</p>
            </div>

            <div class="bg-white rounded-2xl p-6 border border-denim/20 shadow-xl">
                <div class="flex items-center space-x-3 mb-4">
                    <i class="fas fa-archive text-cerulean text-2xl"></i>
                    <h3 class="text-xs font-black uppercase tracking-widest text-denim">Baja</h3>
                </div>
                <p class="text-4xl font-black text-denim"><?= number_format($estadisticas['inventario']['baja']) ?></p>
                <p class="text-[9px] font-bold text-denim/60 uppercase mt-2">Dados de baja</p>
            </div>

            <div class="bg-white rounded-2xl p-6 border border-denim/20 shadow-xl">
                <div class="flex items-center space-x-3 mb-4">
                    <i class="fas fa-ban text-denim/70 text-2xl"></i>
                    <h3 class="text-xs font-black uppercase tracking-widest text-denim">No Disponible</h3>
                </div>
                <p class="text-4xl font-black text-denim"><?= number_format($estadisticas['inventario']['no_disponible']) ?></p>
                <p class="text-[9px] font-bold text-denim/60 uppercase mt-2">Fuera de servicio</p>
            </div>

            <div class="bg-white rounded-2xl p-6 border border-denim/20 shadow-xl">
                <div class="flex items-center space-x-3 mb-4">
                    <i class="fas fa-handshake text-amber-600 text-2xl"></i>
                    <h3 class="text-xs font-black uppercase tracking-widest text-denim">Alquiler</h3>
                </div>
                <p class="text-4xl font-black text-denim"><?= number_format($estadisticas['inventario']['alquiler']) ?></p>
                <p class="text-[9px] font-bold text-denim/60 uppercase mt-2">En alquiler</p>
            </div>

            <div class="bg-white rounded-2xl p-6 border border-denim/20 shadow-xl">
                <div class="flex items-center space-x-3 mb-4">
                    <i class="fas fa-arrow-right-arrow-left text-amber-600 text-2xl"></i>
                    <h3 class="text-xs font-black uppercase tracking-widest text-denim">Préstamo</h3>
                </div>
                <p class="text-4xl font-black text-denim"><?= number_format($estadisticas['inventario']['prestamo']) ?></p>
                <p class="text-[9px] font-bold text-denim/60 uppercase mt-2">En préstamo</p>
            </div>
            <?php endif; ?>

            <?php if (isset($estadisticas['prestamos'])): ?>
            <div class="bg-white rounded-2xl p-6 border border-denim/20 shadow-xl">
                <div class="flex items-center space-x-3 mb-4">
                    <i class="fas fa-arrow-right-arrow-left text-cerulean text-2xl"></i>
                    <h3 class="text-xs font-black uppercase tracking-widest text-denim">Préstamos Activos</h3>
                </div>
                <p class="text-4xl font-black text-denim"><?= number_format($estadisticas['prestamos']['activos']) ?></p>
                <p class="text-[9px] font-bold text-denim/60 uppercase mt-2">
                    De <?= $estadisticas['prestamos']['total_prestamos'] ?> totales
                </p>
            </div>

            <div class="bg-white rounded-2xl p-6 border border-denim/20 shadow-xl">
                <div class="flex items-center space-x-3 mb-4">
                    <i class="fas fa-flag text-red-600 text-2xl"></i>
                    <h3 class="text-xs font-black uppercase tracking-widest text-denim">Vencidos</h3>
                </div>
                <p class="text-4xl font-black text-red-600"><?= number_format($estadisticas['prestamos']['vencidos']) ?></p>
                <p class="text-[9px] font-bold text-denim/60 uppercase mt-2">Préstamos vencidos</p>
            </div>

            <div class="bg-white rounded-2xl p-6 border border-denim/20 shadow-xl">
                <div class="flex items-center space-x-3 mb-4">
                    <i class="fas fa-check-double text-green-600 text-2xl"></i>
                    <h3 class="text-xs font-black uppercase tracking-widest text-denim">Finalizados</h3>
                </div>
                <p class="text-4xl font-black text-green-600"><?= number_format($estadisticas['prestamos']['finalizados']) ?></p>
                <p class="text-[9px] font-bold text-denim/60 uppercase mt-2">Préstamos completados</p>
            </div>
            <?php endif; ?>

        </div>

        <!-- Fila 2: Tablas de detalle -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            <!-- Por Categoría -->
            <?php if (!empty($estadisticas['por_categoria'])): ?>
            <div class="bg-white rounded-2xl p-6 border border-denim/20 shadow-xl">
                <h3 class="text-xs font-black uppercase tracking-widest text-denim mb-4">
                    <i class="fas fa-layer-group mr-2 text-cerulean"></i>Por Categoría
                </h3>
                <table class="w-full text-xs text-denim">
                    <thead>
                        <tr class="border-b border-denim/10">
                            <th scope="col" class="text-left py-2 font-black uppercase tracking-widest">Categoría</th>
                            <th scope="col" class="text-right py-2 font-black uppercase tracking-widest">Activos</th>
                            <th scope="col" class="text-right py-2 font-black uppercase tracking-widest">Disponibles</th>
                            <th scope="col" class="text-right py-2 font-black uppercase tracking-widest">Valor Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($estadisticas['por_categoria'] as $cat): ?>
                        <?php
                            $catActivos = (int) ($cat['cantidad_activos'] ?? 0);
                            $catSinValor = (int) ($cat['sin_valor'] ?? 0);
                            $catTodoSinValor = $catActivos > 0 && $catSinValor >= $catActivos;
                        ?>
                        <tr class="border-b border-denim/5 hover:bg-eggshell/30 transition-colors">
                            <td class="py-2 font-bold"><?= htmlspecialchars($cat['nombre_categoria']) ?></td>
                            <td class="py-2 text-right"><?= number_format($catActivos) ?></td>
                            <td class="py-2 text-right"><?= number_format((int) ($cat['stock_disponible'] ?? 0)) ?></td>
                            <td class="py-2 text-right font-black">
                                <?php if ($catActivos === 0): ?>
                                    —
                                <?php elseif ($catTodoSinValor): ?>
                                    <span class="text-denim/50">Sin valor</span>
                                <?php else: ?>
                                    $<?= number_format((float) ($cat['valor_total'] ?? 0), 2) ?>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>

            <!-- Top Activos más prestados -->
            <?php if (!empty($estadisticas['mas_prestados'])): ?>
            <div class="bg-white rounded-2xl p-6 border border-denim/20 shadow-xl">
                <h3 class="text-xs font-black uppercase tracking-widest text-denim mb-4">
                    <i class="fas fa-trophy mr-2 text-cerulean"></i>Top Activos Más Prestados
                </h3>
                <div class="space-y-2">
                    <?php foreach ($estadisticas['mas_prestados'] as $i => $activo): ?>
                    <div class="flex items-center justify-between p-3 bg-eggshell/30 rounded-xl">
                        <div class="flex items-center space-x-3">
                            <span class="w-6 h-6 bg-denim text-white rounded-full flex items-center justify-center text-[10px] font-black">
                                <?= $i + 1 ?>
                            </span>
                            <div>
                                <p class="text-xs font-black text-denim"><?= htmlspecialchars($activo['nombre_activo']) ?></p>
                                <p class="text-[9px] font-bold text-denim/50 uppercase"><?= $activo['codigo'] ?></p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-xs font-black text-denim"><?= $activo['total_prestamos'] ?> préstamos</p>
                            <p class="text-[9px] font-bold text-cerulean uppercase"><?= $activo['prestamos_activos'] ?> activos</p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

        </div>

    <?php else: ?>
        <!-- Empty State -->
        <div class="bg-white rounded-3xl border border-denim/20 shadow-xl p-12 min-h-[500px] flex items-center justify-center flex-col text-center relative overflow-hidden">
            <div class="absolute top-0 right-0 w-64 h-64 bg-cerulean/5 rounded-full blur-3xl -mr-32 -mt-32"></div>
            <div class="w-32 h-32 bg-eggshell/50 rounded-2xl flex items-center justify-center text-denim/20 mb-8 border border-denim/5">
                <i class="fas fa-chart-line text-6xl"></i>
            </div>
            <h3 class="text-2xl font-black text-denim tracking-tight">Motor de Análisis Listo</h3>
            <p class="text-sm text-denim/50 font-bold max-w-md mt-4 leading-relaxed">
                Los datos se han sincronizado. Ajuste los parámetros de filtrado en la barra superior para generar la visualización gráfica de movimientos.
            </p>
        </div>
    <?php endif; ?>

</div>