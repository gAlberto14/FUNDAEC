<?php
$modulo = "Inventario de Activos";

$estadoBadges = [
    1 => ['bg-green-100 text-green-800 border-green-200', 'fa-check-circle', 'Stock'],
    6 => ['bg-blue-100 text-blue-800 border-blue-200', 'fa-user-check', 'En uso'],
    3 => ['bg-amber-100 text-amber-800 border-amber-200', 'fa-tools', 'En mantenimiento'],
    7 => ['bg-red-100 text-red-800 border-red-200', 'fa-ban', 'Dado de baja'],
    4 => ['bg-purple-100 text-purple-800 border-purple-200', 'fa-calendar-check', 'Alquiler'],
    5 => ['bg-indigo-100 text-indigo-800 border-indigo-200', 'fa-hand-holding', 'Préstamo'],
    2 => ['bg-slate-100 text-slate-700 border-slate-200', 'fa-circle', 'No disponible'],
];

$iconosSubcategoria = [
    'computador' => 'fa-laptop',
    'monitor' => 'fa-desktop',
    'impresora' => 'fa-print',
    'escaner' => 'fa-camera',
    'escritorio' => 'fa-chair',
    'silla' => 'fa-chair',
    'archivador' => 'fa-archive',
    'mobiliario_aula' => 'fa-school',
    'herramienta_electrica' => 'fa-tools',
    'herramienta_manual' => 'fa-wrench',
    'equipo_campo' => 'fa-seedling',
    'kit_operativo' => 'fa-toolbox',
    'cartilla' => 'fa-book-open',
    'libro' => 'fa-book',
    'guia' => 'fa-file-alt',
    'material_didactico' => 'fa-shapes',
];
?>

<div class="space-y-6 animate-in fade-in duration-500">

    <!-- Page Header -->
    <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-6">
        <div class="flex flex-col">
            <h1 class="text-3xl font-black text-denim tracking-tight"><?= $modulo ?></h1>
            <p class="text-sm font-bold text-denim/90 uppercase tracking-widest mt-1">Trazabilidad de activos físicos</p>
        </div>

        <div class="flex items-center space-x-3 w-full lg:w-auto">
            <div class="relative flex-1 lg:w-72">
                <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-denim/60"></i>
                <input
                    type="text"
                    id="search-activos"
                    placeholder="Buscar por código, serial o nombre..."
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
            <table class="w-full text-left border-collapse" id="tabla-activos">
                <thead class="bg-eggshell/60 border-b border-denim/10">
                    <tr>
                        <th class="px-6 py-4 text-[10px] uppercase font-black text-denim tracking-widest">Activo / Código</th>
                        <th class="px-6 py-4 text-[10px] uppercase font-black text-denim tracking-widest">Categoría / Tipo</th>
                        <th class="px-6 py-4 text-[10px] uppercase font-black text-denim tracking-widest">Marca / Modelo</th>
                        <th class="px-6 py-4 text-[10px] uppercase font-black text-denim tracking-widest">Ubicación</th>
                        <th class="px-6 py-4 text-[10px] uppercase font-black text-denim tracking-widest">Estado</th>
                        <th class="px-6 py-4 text-[10px] uppercase font-black text-denim tracking-widest">Valor</th>
                        <th class="px-6 py-4 text-center text-[10px] uppercase font-black text-denim tracking-widest">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-denim/10">
                    <?php if (empty($inventario_fisico)): ?>
                        <tr>
                            <td colspan="7" class="px-6 py-16 text-center">
                                <div class="flex flex-col items-center space-y-3">
                                    <div class="w-16 h-16 rounded-full bg-eggshell flex items-center justify-center text-denim/30">
                                        <i class="fas fa-box-open text-2xl"></i>
                                    </div>
                                    <p class="text-sm font-black text-denim">Aún no hay activos registrados</p>
                                    <p class="text-[10px] font-bold text-denim/50 uppercase tracking-widest">Registra el primer activo físico del inventario</p>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>

                    <?php foreach ($inventario_fisico as $fisico): ?>
                        <?php
                        $estadoId = (int)$fisico['estado'];
                        $badge = $estadoBadges[$estadoId] ?? $estadoBadges[2];
                        $slug = $fisico['subcategoria_slug'] ?? '';
                        $icono = $iconosSubcategoria[$slug] ?? 'fa-box';
                        $ubicacionPartes = array_filter([
                            $fisico['piso_nombre'] ?? null,
                            $fisico['area_nombre'] ?? null,
                        ]);
                        ?>
                        <tr class="hover:bg-eggshell/30 transition-all group text-denim">
                            <td class="px-6 py-5">
                                <div class="flex items-center space-x-4">
                                    <div class="w-10 h-10 rounded-lg bg-denim/10 flex items-center justify-center text-denim border border-denim/20">
                                        <i class="fas <?= $icono ?>"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm font-black"><?= htmlspecialchars($fisico['nombre_activo']) ?></p>
                                        <p class="text-[10px] text-denim/70 font-bold uppercase tracking-wider">
                                            <?= htmlspecialchars($fisico['codigo'] ?: 'Sin código') ?> • <?= htmlspecialchars($fisico['serial']) ?>
                                        </p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-5">
                                <p class="text-xs font-black text-denim"><?= htmlspecialchars($fisico['nombre_categoria'] ?? 'Sin categoría') ?></p>
                                <p class="text-[10px] font-bold text-denim/60 uppercase tracking-wider"><?= htmlspecialchars($fisico['nombre_subcategoria'] ?? 'Sin subcategoría') ?></p>
                            </td>
                            <td class="px-6 py-5">
                                <p class="text-xs font-black text-denim"><?= htmlspecialchars($fisico['mar_nombre'] ?? '—') ?></p>
                                <p class="text-[10px] font-bold text-denim/60 uppercase tracking-wider"><?= htmlspecialchars($fisico['modelo'] ?? '—') ?></p>
                            </td>
                            <td class="px-6 py-5 text-xs font-bold">
                                <div class="flex items-start space-x-2">
                                    <i class="fas fa-map-marker-alt text-[10px] text-denim/40 mt-1"></i>
                                    <div>
                                        <p class="text-denim"><?= htmlspecialchars($fisico['sede_nombre'] ?? 'Sin sede') ?></p>
                                        <p class="text-[10px] text-denim/60"><?= htmlspecialchars(implode(' · ', $ubicacionPartes) ?: 'Sin piso/área') ?></p>
                                        <p class="text-[10px] text-denim/50"><?= htmlspecialchars($fisico['municipio_nombre'] ?? '') ?></p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-5">
                                <span class="inline-flex items-center space-x-2 px-3 py-1.5 rounded-lg text-[9px] font-black uppercase tracking-widest border <?= $badge[0] ?>">
                                    <i class="fas <?= $badge[1] ?>"></i>
                                    <span><?= htmlspecialchars($fisico['estado_nombre'] ?? $badge[2]) ?></span>
                                </span>
                            </td>
                            <td class="px-6 py-5">
                                <p class="text-sm font-black text-denim">
                                    $<?= number_format((float)($fisico['valor_unitario'] ?? 0), 0, ',', '.') ?>
                                </p>
                                <p class="text-[9px] font-bold text-denim/50 uppercase tracking-wider">Vida útil: <?= htmlspecialchars((string)($fisico['vida_util_anos'] ?? '—')) ?> años</p>
                            </td>
                            <td class="px-6 py-5 text-center">
                                <button onclick='verDetalleActivo(<?= json_encode($fisico, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE) ?>)'
                                    class="p-2 rounded-lg text-denim/40 hover:text-denim hover:bg-eggshell transition-all" title="Ver detalle">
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

<!-- Modal de detalle del activo -->
<div id="modalDetalleActivo" class="hidden fixed inset-0 z-[999] flex items-center justify-center bg-denim/30 backdrop-blur-sm p-4">
    <div class="bg-white rounded-[2rem] shadow-2xl w-full max-w-4xl max-h-[92vh] overflow-hidden p-6 lg:p-10 relative animate-in zoom-in duration-300">
        <button onclick="cerrarDetalleActivo()" class="absolute top-6 right-6 text-denim/30 hover:text-denim transition-colors">
            <i class="fas fa-times text-xl"></i>
        </button>
        <div id="detalle-activo-contenido" class="overflow-y-auto max-h-[calc(92vh-4rem)] pr-2 mt-4"></div>
    </div>
</div>

<script>
function abrirModalNuevoActivo() {
    document.getElementById('modalNuevoActivo').classList.remove('hidden');
}

function cerrarModalNuevoActivo() {
    document.getElementById('modalNuevoActivo').classList.add('hidden');
}

function cerrarDetalleActivo() {
    document.getElementById('modalDetalleActivo').classList.add('hidden');
}

function escapeHtmlDetalle(valor) {
    return String(valor ?? '').replace(/[&<>"']/g, function (caracter) {
        return {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        }[caracter];
    });
}

function listarOpcionesActivo(valor) {
    if (!valor) return '';
    try {
        const opciones = JSON.parse(valor);
        return Array.isArray(opciones) ? opciones.join(', ') : valor;
    } catch (error) {
        return valor;
    }
}

function filaDetalle(etiqueta, valor) {
    if (valor === null || valor === undefined || valor === '') return '';
    return `
        <div class="bg-eggshell/30 border border-denim/10 rounded-xl px-4 py-3">
            <p class="text-[9px] font-black text-denim/50 uppercase tracking-widest">${escapeHtmlDetalle(etiqueta)}</p>
            <p class="text-xs font-black text-denim mt-1">${escapeHtmlDetalle(valor)}</p>
        </div>
    `;
}

function seccionDetalle(titulo, contenido) {
    if (!contenido.trim()) return '';
    return `
        <section class="space-y-3">
            <h4 class="text-[10px] font-black text-denim uppercase tracking-widest border-b border-denim/10 pb-2">${escapeHtmlDetalle(titulo)}</h4>
            ${contenido}
        </section>
    `;
}

function verDetalleActivo(fisico) {
    const contenido = document.getElementById('detalle-activo-contenido');

    const datosGenerales = [
        filaDetalle('Código / Activo fijo', fisico.codigo),
        filaDetalle('Serial', fisico.serial),
        filaDetalle('Categoría', fisico.nombre_categoria),
        filaDetalle('Subcategoría', fisico.nombre_subcategoria),
        filaDetalle('Marca', fisico.mar_nombre),
        filaDetalle('Modelo', fisico.modelo),
        filaDetalle('Fecha de incorporación', fisico.fecha_incorporacion),
        filaDetalle('Valor unitario', fisico.valor_unitario ? '$' + Number(fisico.valor_unitario).toLocaleString('es-CO') : ''),
        filaDetalle('Vida útil (años)', fisico.vida_util_anos),
        filaDetalle('Estado actual', fisico.estado_nombre),
    ].join('');

    const ubicacion = [
        filaDetalle('Sede / Centro', fisico.sede_nombre),
        filaDetalle('Municipio o ciudad', fisico.municipio_nombre),
        filaDetalle('Piso', fisico.piso_nombre),
        filaDetalle('Área', fisico.area_nombre),
    ].join('');

    const estadoObservaciones = [
        filaDetalle('Motivo del cambio', fisico.motivo_cambio),
        filaDetalle('Observaciones', fisico.observaciones),
    ].join('');

    let especificaciones = '';

    switch (fisico.subcategoria_slug) {
        case 'computador':
            especificaciones = [
                filaDetalle('Procesador', fisico.procesador),
                filaDetalle('Sistema operativo', fisico.sistema_operativo),
                filaDetalle('Tipo de computadora', fisico.tipo_computadora),
            ].join('');
            break;

        case 'monitor':
            especificaciones = [
                filaDetalle('Tamaño (pulgadas)', fisico.tamano_pulgadas),
                filaDetalle('Entradas de video', listarOpcionesActivo(fisico.entradas_video)),
            ].join('');
            break;

        case 'impresora':
            especificaciones = [
                filaDetalle('Tipo de impresora', fisico.tipo_impresora),
                filaDetalle('Tecnología de impresión', fisico.tecnologia_impresion),
                filaDetalle('Tamaño de papel', listarOpcionesActivo(fisico.tamanos_papel)),
                filaDetalle('Conectividad', listarOpcionesActivo(fisico.conectividad)),
                filaDetalle('Velocidad (ppm)', fisico.velocidad_ppm),
                filaDetalle('Resolución (dpi)', fisico.resolucion_dpi),
            ].join('');
            break;

        case 'escaner':
            especificaciones = [
                filaDetalle('Tipo de escáner', fisico.tipo_escaner),
                filaDetalle('Resolución (dpi)', fisico.resolucion_dpi),
                filaDetalle('Velocidad (ppm)', fisico.velocidad_ppm),
                filaDetalle('Tamaño máximo de papel', fisico.tamano_max_papel),
                filaDetalle('Conectividad', listarOpcionesActivo(fisico.conectividad)),
            ].join('');
            break;

        case 'escritorio':
        case 'silla':
        case 'archivador':
        case 'mobiliario_aula':
            especificaciones = [
                filaDetalle('Material predominante', fisico.material),
                filaDetalle('Color', fisico.color),
                filaDetalle('Dimensiones', fisico.dimensiones),
            ].join('');
            break;

        case 'herramienta_electrica':
        case 'herramienta_manual':
        case 'equipo_campo':
        case 'kit_operativo':
            especificaciones = [
                filaDetalle('Tipo de alimentación', fisico.tipo_alimentacion),
                filaDetalle('Potencia / Voltaje', fisico.potencia_voltaje),
                filaDetalle('Unidad de medida', fisico.unidad_medida),
                filaDetalle('Accesorios', fisico.accesorios),
            ].join('');
            break;

        case 'cartilla':
        case 'libro':
        case 'guia':
        case 'material_didactico':
            especificaciones = [
                filaDetalle('Título de la obra', fisico.titulo_obra),
                filaDetalle('ISBN / Referencia editorial', fisico.isbn),
                filaDetalle('Edición / Año', fisico.edicion_anio),
                filaDetalle('Cantidad en stock (bodega)', fisico.cantidad_stock),
                filaDetalle('Estantería / Pasillo', fisico.estanteria_pasillo),
            ].join('');
            break;
    }

    let discos = '';
    if (Array.isArray(fisico.discos) && fisico.discos.length > 0) {
        discos = `
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-eggshell/50">
                        <tr>
                            <th class="px-3 py-2 font-black text-denim/70 uppercase tracking-widest text-[9px]">Capacidad</th>
                            <th class="px-3 py-2 font-black text-denim/70 uppercase tracking-widest text-[9px]">Unidad</th>
                            <th class="px-3 py-2 font-black text-denim/70 uppercase tracking-widest text-[9px]">Tipo</th>
                            <th class="px-3 py-2 font-black text-denim/70 uppercase tracking-widest text-[9px]">Serial</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-denim/10">
                        ${fisico.discos.map(function (disco) {
                            return `<tr>
                                <td class="px-3 py-2 font-bold text-denim">${escapeHtmlDetalle(disco.capacidad || '—')}</td>
                                <td class="px-3 py-2 font-bold text-denim">${escapeHtmlDetalle(disco.unidad || '—')}</td>
                                <td class="px-3 py-2 font-bold text-denim">${escapeHtmlDetalle(disco.tipo || '—')}</td>
                                <td class="px-3 py-2 font-bold text-denim">${escapeHtmlDetalle(disco.serial || '—')}</td>
                            </tr>`;
                        }).join('')}
                    </tbody>
                </table>
            </div>
        `;
    }

    let memorias = '';
    if (Array.isArray(fisico.memorias) && fisico.memorias.length > 0) {
        memorias = `
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-eggshell/50">
                        <tr>
                            <th class="px-3 py-2 font-black text-denim/70 uppercase tracking-widest text-[9px]">Capacidad</th>
                            <th class="px-3 py-2 font-black text-denim/70 uppercase tracking-widest text-[9px]">Tipo</th>
                            <th class="px-3 py-2 font-black text-denim/70 uppercase tracking-widest text-[9px]">Slot</th>
                            <th class="px-3 py-2 font-black text-denim/70 uppercase tracking-widest text-[9px]">Serial</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-denim/10">
                        ${fisico.memorias.map(function (memoria) {
                            return `<tr>
                                <td class="px-3 py-2 font-bold text-denim">${escapeHtmlDetalle(memoria.capacidad || '—')}</td>
                                <td class="px-3 py-2 font-bold text-denim">${escapeHtmlDetalle(memoria.tipo || '—')}</td>
                                <td class="px-3 py-2 font-bold text-denim">${escapeHtmlDetalle(memoria.slot || '—')}</td>
                                <td class="px-3 py-2 font-bold text-denim">${escapeHtmlDetalle(memoria.serial || '—')}</td>
                            </tr>`;
                        }).join('')}
                    </tbody>
                </table>
            </div>
        `;
    }

    let perifericos = '';
    if (Array.isArray(fisico.perifericos) && fisico.perifericos.length > 0) {
        perifericos = `
            <div class="flex flex-wrap gap-2">
                ${fisico.perifericos.map(function (periferico) {
                    return `<span class="inline-flex items-center space-x-2 bg-cerulean/10 border border-cerulean/30 rounded-lg px-3 py-2">
                        <span class="text-[10px] font-black text-denim">${escapeHtmlDetalle(periferico.nombre_activo)}</span>
                        <span class="text-[9px] font-bold text-denim/50">${escapeHtmlDetalle(periferico.codigo || periferico.serial || '')}</span>
                    </span>`;
                }).join('')}
            </div>
        `;
    }

    const foto = fisico.foto
        ? `<section class="space-y-3">
                <h4 class="text-[10px] font-black text-denim uppercase tracking-widest border-b border-denim/10 pb-2">Evidencia fotográfica</h4>
                <img src="${escapeHtmlDetalle(fisico.foto)}" alt="Evidencia del activo" class="w-full max-h-72 object-contain rounded-xl border border-denim/10 bg-eggshell/30" />
           </section>`
        : '';

    contenido.innerHTML = `
        <div class="space-y-6">
            <header class="pr-10">
                <p class="text-[10px] font-black text-cerulean uppercase tracking-widest">${escapeHtmlDetalle(fisico.nombre_categoria || 'Activo físico')}</p>
                <h3 class="text-2xl font-black text-denim mt-1">${escapeHtmlDetalle(fisico.nombre_activo)}</h3>
                <p class="text-[10px] font-bold text-denim/50 uppercase tracking-widest mt-1">${escapeHtmlDetalle(fisico.codigo || 'Sin código')} • ${escapeHtmlDetalle(fisico.serial)}</p>
            </header>

            ${seccionDetalle('Datos generales', `<div class="grid grid-cols-1 sm:grid-cols-2 gap-3">${datosGenerales}</div>`)}
            ${seccionDetalle('Ubicación y área', `<div class="grid grid-cols-1 sm:grid-cols-2 gap-3">${ubicacion}</div>`)}
            ${seccionDetalle('Estado y observaciones', `<div class="grid grid-cols-1 sm:grid-cols-2 gap-3">${estadoObservaciones}</div>`)}
            ${seccionDetalle('Especificaciones técnicas', `<div class="grid grid-cols-1 sm:grid-cols-2 gap-3">${especificaciones}</div>`)}
            ${seccionDetalle('Discos', discos)}
            ${seccionDetalle('Memorias', memorias)}
            ${seccionDetalle('Periféricos asociados', perifericos)}
            ${foto}
        </div>
    `;

    document.getElementById('modalDetalleActivo').classList.remove('hidden');
}

// Búsqueda en tiempo real
document.getElementById('search-activos')?.addEventListener('input', (e) => {
    const term = e.target.value.toLowerCase();
    document.querySelectorAll('#tabla-activos tbody tr').forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(term) ? '' : 'none';
    });
});

// Mensajes de notificación
document.addEventListener('DOMContentLoaded', function () {
    const urlParams = new URLSearchParams(window.location.search);

    if (urlParams.get('success') === '1') {
        appAlert({
            icon: 'success',
            title: 'Activo registrado',
            text: 'El activo físico se registró correctamente en el inventario.'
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
