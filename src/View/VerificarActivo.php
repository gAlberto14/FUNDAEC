<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verificación de Activos</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: system-ui, -apple-system, sans-serif;
            background: #f8fafc;
            color: #1e293b;
            padding: 2rem;
            max-width: 800px;
            margin: 0 auto;
        }
        .max-w-3xl mx-auto {
            background: white;
            border-radius: 1rem;
            padding: 2rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }
        .text-3xl font-black text-denim tracking-tight {
            margin-bottom: 1rem;
        }
        .text-sm font-bold text-denim/70 uppercase tracking-widest {
            margin-top: 1rem;
            color: #64748b;
        }
        .bg-white rounded-2xl border border-denim/20 shadow-xl p-6 {
            margin-top: 2rem;
        }
        .text-[10px] font-black text-denim uppercase tracking-widest {
            margin-bottom: .5rem;
            color: #1e293b;
        }
        .p-6 {
            padding: 1.5rem;
        }
        .grid grid-cols-1 sm:grid-cols-2 gap-4 {
            margin: 1rem 0;
        }
        .bg-eggshell/40 rounded-xl p-4 {
            border-radius: 0.75rem;
            padding: 1rem;
        }
        .text-[9px] font-black text-denim/50 uppercase tracking-widest {
            font-size: 0.75rem;
            color: #64748b;
            text-transform: uppercase;
            margin-bottom: 0.25rem;
        }
        .font-black text-denim {
            color: #1e293b;
            font-weight: 900;
        }
        .mt-1 {
            margin-top: 0.25rem;
        }
        .text-[11px] {
            font-size: 0.875rem;
        }
        .text-xs text-denim/60 {
            font-size: 0.6875rem;
            color: #94a3b8;
        }
        .hidden {
            display: none;
        }
        .flex items-center gap-3 {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        .px-5 py-3.5 {
            padding: 0.625rem 1.25rem;
        }
        .bg-denim text-white {
            background-color: #1e293b;
            color: white;
        }
        .rounded-xl {
            border-radius: 0.5rem;
        }
        .font-black text-[10px] uppercase tracking-widest {
            font-size: 0.75rem;
            text-transform: uppercase;
            font-weight: 900;
        }
        .mx-auto {
            margin-left: auto;
            margin-right: auto;
        }
        .space-y-6 {
            gap: 1.5rem;
        }
        .animate-in fade-in duration-500 {
            animation: fadeIn 0.5s ease-forward;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <div class="animate-in fade-in duration-500 pb-10">
        <div>
            <h1 class="text-3xl font-black text-denim tracking-tight">Verificación de Activos</h1>
            <p class="text-sm font-bold text-denim/70 uppercase tracking-widest mt-1">Digi­ta el código en campo</p>
        </div>

        <div class="bg-white rounded-2xl border border-denim/20 shadow-xl p-6 space-y-6">
            <form method="GET" action="/verificar-activo" class="flex flex-col sm:flex-row gap-3">
                <input type="text" name="codigo" required
                       placeholder="Código de activo o serial"
                       class="flex-1 bg-eggshell/40 border border-denim/20 rounded-xl px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30 outline-none">
                <button type="submit" class="px-6 py-3.5 bg-denim text-white rounded-xl font-black text-[10px] uppercase tracking-widest">
                    <i class="fas fa-search mr-2"></i>Verificar
                </button>
            </form>

            <?php if ($codigo !== '' && !$activo): ?>
                <div class="bg-amber-50 border border-amber-200 text-amber-800 rounded-2xl p-6 flex items-start gap-3">
                    <i class="fas fa-triangle-exclamation mt-0.5"></i>
                    <div>
                        <p class="font-black">Activo no encontrado</p>
                        <p class="text-sm font-bold mt-1">No existe un activo con el código o serial <strong><?= $e($codigo) ?></strong>.</p>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ($activo): ?>
                <div class="bg-white rounded-2xl border border-denim/20 shadow-xl overflow-hidden">
                    <div class="bg-denim text-white p-6">
                        <p class="text-[10px] font-black text-keylime uppercase tracking-[0.25em]"><?= $e($activo['nombre_categoria'] ?? 'Activo fijo') ?></p>
                        <h2 class="text-2xl font-black mt-1"><?= $e($activo['nombre_activo']) ?></h2>
                        <p class="text-[11px] font-bold text-white/60 uppercase tracking-widest mt-1">
                            <?= $e($activo['codigo'] ?: 'Sin código') ?> · <?= $e($activo['serial']) ?>
                        </p>
                    </div>

                    <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                        <div class="bg-eggshell/40 rounded-xl p-4">
                            <p class="text-[9px] font-black text-denim/50 uppercase tracking-widest">Estado</p>
                            <p class="font-black text-denim mt-1"><?= $e($activo['estado_nombre'] ?? '—') ?></p>
                        </div>
                        <div class="bg-eggshell/40 rounded-xl p-4">
                            <p class="text-[9px] font-black text-denim/50 uppercase tracking-widest">Marca / Modelo</p>
                            <p class="font-black text-denim mt-1"><?= $e(trim(($activo['mar_nombre'] ?? '') . ' ' . ($activo['modelo'] ?? '')) ?: '—') ?></p>
                        </div>
                        <div class="bg-eggshell/40 rounded-xl p-4 sm:col-span-2">
                            <p class="text-[9px] font-black text-denim/50 uppercase tracking-widest">Ubicación actual</p>
                            <p class="font-black text-denim mt-1"><?= $e($ubicacion ? implode(' · ', $ubicacion) : 'Sin ubicación registrada') ?></p>
                        </div>
                        <?php if ($activo['observaciones']): ?>
                            <div class="bg-eggshell/40 rounded-xl p-4 sm:col-span-2">
                                <p class="text-[9px] font-black text-denim/50 uppercase tracking-widest">Observaciones</p>
                                <p class="font-bold text-denim/70 mt-1"><?= $e($activo['observaciones']) ?></p>
                            </div>
                        <?php endif; ?>
                        <?php if ($activo['foto']): ?>
                            <div sm:col-span-2>
                                <img src="<?= $e($activo['foto']) ?>" alt="Fotografía del activo"
                                     class="w-full max-h-72 object-contain rounded-xl border border-denim/10 bg-eggshell/30">
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-denim/20 shadow-xl p-6">
                    <h3 class="text-[10px] font-black text-denim uppercase tracking-widest border-b border-denim/10 pb-3">Último traslado</h3>
                    <?php if ($ultimoTraslado): ?>
                        <div class="mt-4 space-y-2 text-sm">
                            <p class="font-bold text-denim"><?= $e($ultimoTraslado['motivo']) ?></p>
                            <p class="text-xs font-bold text-denim/60">
                                <?= $e(date('d M Y, H:i', strtotime($ultimoTraslado['fecha_traslado']))) ?>
                                · <?= $e($ultimoTraslado['usuario']) ?>
                            </p>
                            <p class="text-xs text-denim/60">
                                <?= $e(implode(' · ', array_filter([$ultimoTraslado['sede_o'], $ultimoTraslado['zona_o']])) ?: 'Origen no registrado') ?>
                                →
                                <?= $e(implode(' · ', array_filter([$ultimoTraslado['sede_d'], $ultimoTraslado['zona_d']])) ?: 'Destino no registrado') ?>
                            </p>
                        </div>
                    <?php else: ?>
                        <p class="text-sm font-bold text-denim/40 mt-4">Este activo no tiene traslados registrados.</p>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>