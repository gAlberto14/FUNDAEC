<?php
$modulo = 'Traslados de Activos';
$e = static fn($v) => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$puedeTrasladar = \App\Security\Permisos::puede('traslados.registrar', (string) ($_SESSION['user_role'] ?? ''));
$ubicacion = static function ($sede, $municipio, $zona, $piso, $area) use ($e) {
    $partes = array_filter([$sede, $municipio, $zona, $piso, $area], static fn($p) => $p !== null && $p !== '');
    return $e($partes ? implode(' · ', $partes) : '—');
};
?>
<div class="space-y-8 animate-in fade-in duration-700 pb-10">

    <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6">
        <div>
            <h1 class="text-4xl font-black text-denim tracking-tight">Traslados de Activos</h1>
            <p class="text-[11px] font-black text-denim/40 uppercase tracking-[0.3em] mt-2">Historial de movimientos entre sedes, pisos y áreas</p>
        </div>
        <?php if ($puedeTrasladar): ?>
            <a href="/inventario/fisico"
               class="flex items-center space-x-2 px-8 py-4 bg-denim text-white rounded-[2rem] font-black text-[10px] uppercase tracking-widest shadow-xl hover:scale-[1.02] transition-all">
                <i class="fas fa-truck-moving"></i><span>Registrar traslado desde inventario</span>
            </a>
        <?php endif; ?>
    </div>

    <div class="bg-white rounded-[2.5rem] border border-denim/5 shadow-xl overflow-hidden p-6 lg:p-10">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr>
                        <?php foreach (['Fecha', 'Activo', 'Origen', 'Destino', 'Motivo', 'Responsable'] as $th): ?>
                            <th scope="col" class="px-6 py-4 text-[9px] uppercase font-black text-denim/40 tracking-[0.2em] border-b border-denim/5"><?= $th ?></th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody class="divide-y divide-denim/5">
                    <?php foreach ($traslados as $t): ?>
                        <tr class="hover:bg-eggshell/30 transition-all">
                            <td class="px-6 py-5 font-mono text-xs font-bold text-denim/60 whitespace-nowrap"><?= $e(date('d M Y, H:i', strtotime($t['fecha_traslado']))) ?></td>
                            <td class="px-6 py-5">
                                <p class="text-sm font-black text-denim"><?= $e($t['nombre_activo']) ?></p>
                                <p class="text-[10px] font-bold text-denim/50 uppercase tracking-widest"><?= $e($t['codigo']) ?></p>
                            </td>
                            <td class="px-6 py-5 text-xs font-bold text-denim/70"><?= $ubicacion($t['sede_o'], $t['municipio_o'], $t['zona_o'], $t['piso_o'], $t['area_o']) ?></td>
                            <td class="px-6 py-5 text-xs font-black text-denim"><?= $ubicacion($t['sede_d'], $t['municipio_d'], $t['zona_d'], $t['piso_d'], $t['area_d']) ?></td>
                            <td class="px-6 py-5 text-xs font-medium text-denim/70 max-w-xs"><?= $e($t['motivo']) ?></td>
                            <td class="px-6 py-5 text-xs font-black text-denim"><?= $e($t['usuario']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($traslados)): ?>
                        <tr><td colspan="6" class="px-6 py-12 text-center text-sm font-bold text-denim/40">Aún no se han registrado traslados.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>