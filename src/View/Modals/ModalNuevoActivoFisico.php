<?php
$formulariosActivo = [
    'tecnologia' => [
        'id_categoria' => 6,
        'titulo' => 'Tecnología',
        'descripcion' => 'Computadores, impresoras, monitores, periféricos y equipos audiovisuales.',
        'icono' => 'fa-laptop',
        'nombre_placeholder' => 'Ej: Laptop Dell Latitude 5420',
        'vida_util' => 5,
        'identificacion' => 'requerida',
    ],
    'muebles' => [
        'id_categoria' => 7,
        'titulo' => 'Muebles',
        'descripcion' => 'Sillas, escritorios, archivadores y mobiliario de aula.',
        'icono' => 'fa-chair',
        'nombre_placeholder' => 'Ej: Silla ergonómica negra',
        'vida_util' => 10,
        'identificacion' => 'ninguna',
    ],
    'herramientas' => [
        'id_categoria' => 8,
        'titulo' => 'Herramientas',
        'descripcion' => 'Herramientas eléctricas, manuales, equipos de campo y kits operativos.',
        'icono' => 'fa-tools',
        'nombre_placeholder' => 'Ej: Taladro percutor Bosch',
        'vida_util' => 5,
        'identificacion' => 'opcional',
    ],
    'textos' => [
        'id_categoria' => 9,
        'titulo' => 'Textos',
        'descripcion' => 'Cartillas pedagógicas, libros institucionales, guías y material didáctico.',
        'icono' => 'fa-book-open',
        'nombre_placeholder' => 'Ej: Cartilla de Matemáticas Nivel 1',
        'vida_util' => 10,
        'identificacion' => 'ninguna',
    ],
    'enseres' => [
        'id_categoria' => 10,
        'titulo' => 'Enseres',
        'descripcion' => 'Neveras, ventiladores, aires acondicionados, microondas y electrodomésticos.',
        'icono' => 'fa-utensils',
        'nombre_placeholder' => 'Ej: Nevera Samsung 300 L',
        'vida_util' => 10,
        'identificacion' => 'opcional',
    ],
    'sst' => [
        'id_categoria' => 11,
        'titulo' => 'Seguridad y Salud en el Trabajo (SST)',
        'descripcion' => 'Extintores, camillas, botiquines, EPP, señalización y equipos de emergencia.',
        'icono' => 'fa-helmet-safety',
        'nombre_placeholder' => 'Ej: Extintor ABC 10 lb',
        'vida_util' => 5,
        'identificacion' => 'opcional',
    ],
];

$renderDatosGenerales = function (string $clave, array $config) use ($subcategorias, $marcas, $modelos) {
    $idCategoria = (int) $config['id_categoria'];
    $subcategoriasCategoria = array_values(array_filter($subcategorias, static function ($sub) use ($idCategoria) {
        return (int) $sub['id_categoria'] === $idCategoria;
    }));

    $requerida = $config['identificacion'] === 'requerida';
    $opcional = $config['identificacion'] === 'opcional';
    ?>
    <section class="border-l-4 border-cerulean pl-6">
        <h3 class="text-sm font-black text-denim uppercase tracking-widest mb-4">1. Datos Generales e Identificación</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-1.5">
                <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Tipo / Subcategoría *</label>
                <select required name="id_subcategoria" data-role="subcategoria"
                        class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30">
                    <option value="">Seleccionar...</option>
                    <?php foreach ($subcategoriasCategoria as $sub): ?>
                        <option value="<?= $sub['id_subcategoria'] ?>"
                                data-slug="<?= htmlspecialchars($sub['slug']) ?>">
                            <?= htmlspecialchars($sub['nombre_subcategoria']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="space-y-1.5">
                <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Nombre del Activo *</label>
                <input required name="nombre_activo" type="text" placeholder="<?= htmlspecialchars($config['nombre_placeholder']) ?>"
                       class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30" />
            </div>

            <div class="space-y-1.5">
                <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Serial (opcional)</label>
                <input name="serial" data-role="serial" type="text" maxlength="100" placeholder="Ej: SN-541398JI"
                       class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30" />
                <label class="flex items-center space-x-2 bg-eggshell/40 border border-denim/15 rounded-lg px-3 py-2.5 cursor-pointer">
                    <input type="checkbox" name="generar_serial" value="1" data-role="generar-serial"
                           class="rounded border-denim/30 text-denim focus:ring-cerulean/30" />
                    <span class="text-[10px] font-black text-denim uppercase tracking-widest">El equipo no tiene serial (generar automáticamente)</span>
                </label>
                <p class="text-[9px] text-denim/50 ml-1">Si el equipo no trae serial, marca la casilla para generarlo como SN001, SN002... de forma global.</p>
            </div>

            <?php if ($requerida || $opcional): ?>
                <div class="space-y-1.5">
                    <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Marca <?= $requerida ? '*' : '(opcional)' ?></label>
                    <select name="marca" data-role="marca" <?= $requerida ? 'required' : '' ?>
                            class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30">
                        <option value=""><?= $requerida ? 'Seleccionar...' : 'Sin marca / genérica' ?></option>
                        <?php foreach ($marcas as $mar): ?>
                            <option value="<?= $mar['mar_id'] ?>"><?= htmlspecialchars($mar['mar_nombre']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="space-y-1.5">
                    <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Modelo <?= $requerida ? '*' : '(opcional)' ?></label>
                    <select name="id_modelo" data-role="modelo" <?= $requerida ? 'required' : '' ?>
                            class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30">
                        <option value=""><?= $requerida ? 'Seleccionar...' : 'Sin modelo' ?></option>
                        <?php foreach ($modelos as $modelo): ?>
                            <option value="<?= $modelo['id_modelo'] ?>" data-marca="<?= $modelo['id_marca'] ?>">
                                <?= htmlspecialchars($modelo['nombre']) ?>
                            </option>
                        <?php endforeach; ?>
                        <option value="nuevo">+ Nuevo modelo...</option>
                    </select>
                    <input name="modelo_nuevo" data-role="modelo-nuevo" type="text"
                           placeholder="Nombre del nuevo modelo"
                           class="hidden w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30" />
                    <p class="text-[9px] text-denim/50 ml-1">Los modelos dependen de la marca seleccionada.</p>
                </div>
            <?php endif; ?>

            <div class="space-y-1.5">
                <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Fecha de Incorporación *</label>
                <input required name="fecha_incorporacion" type="date" value="<?= date('Y-m-d') ?>"
                       class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30" />
            </div>

            <div class="space-y-1.5">
                <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Valor Unitario</label>
                <input name="valor_unitario" type="number" step="0.01" min="0" placeholder="0.00"
                       class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30" />
            </div>

            <div class="space-y-1.5">
                <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Vida Útil (Años)</label>
                <input name="vida_util_anos" type="number" value="<?= (int) $config['vida_util'] ?>" min="1" max="50"
                       class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30" />
            </div>

            <div class="space-y-2 md:col-span-2 rounded-xl bg-eggshell/30 border border-denim/10 p-4">
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="checkbox" name="tiene_garantia" value="1" data-role="tiene-garantia"
                           class="w-4 h-4 rounded border-denim/30 text-denim focus:ring-cerulean/30" />
                    <span class="text-[10px] font-black text-denim uppercase tracking-widest">Tiene garantía</span>
                </label>
                <div data-role="panel-garantia" class="hidden space-y-1.5">
                    <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Duración de la garantía (meses) *</label>
                    <input name="garantia_meses" data-role="garantia-meses" type="number" min="1" max="240" placeholder="Ej: 12"
                           class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30" />
                    <p class="text-[9px] text-denim/50 ml-1">El vencimiento se calculará desde la fecha de incorporación.</p>
                </div>
            </div>

            <div class="space-y-1.5 md:col-span-2">
                <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Fotografía de Evidencia</label>
                <input name="foto" type="file" accept="image/jpeg,image/png,image/webp"
                       class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3 text-sm font-bold text-denim file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-denim file:text-white file:text-[10px] file:font-black file:uppercase file:tracking-widest" />
                <p class="text-[9px] text-denim/50 ml-1">JPG, PNG o WEBP. Máximo 5 MB.</p>
            </div>
        </div>
    </section>
    <?php
};

$renderUbicacion = function () use ($sedes, $municipios, $zonas, $pisos, $areas) {
    ?>
    <section class="border-l-4 border-keylime pl-6">
        <h3 class="text-sm font-black text-denim uppercase tracking-widest mb-4">2. Ubicación y Zona</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-1.5">
                <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Sede / Centro *</label>
                <select required name="id_sede" data-role="sede"
                        class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30">
                    <option value="">Seleccionar...</option>
                    <?php foreach ($sedes as $sede): ?>
                        <option value="<?= $sede['id'] ?>" data-municipio="<?= $sede['id_municipio'] ?? '' ?>">
                            <?= htmlspecialchars($sede['nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                    <option value="nueva">+ Crear nueva sede...</option>
                </select>
            </div>

            <div class="space-y-1.5">
                <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Municipio o Ciudad *</label>
                <select required name="id_municipio" data-role="municipio"
                        class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30">
                    <option value="">Seleccionar...</option>
                    <?php foreach ($municipios as $municipio): ?>
                        <option value="<?= $municipio['id_municipio'] ?>">
                            <?= htmlspecialchars($municipio['nombre']) ?><?= !empty($municipio['departamento']) ? ' - ' . htmlspecialchars($municipio['departamento']) : '' ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="hidden space-y-1.5 md:col-span-2" data-role="panel-nueva-sede">
                <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Nombre de la Nueva Sede *</label>
                <input name="nueva_sede" data-role="nueva-sede" type="text" placeholder="Ej: FUNDAEC / CUBR"
                       class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30" />
                <p class="text-[9px] text-denim/50 ml-1">La sede se creará automáticamente al guardar el activo.</p>
            </div>

            <div class="space-y-1.5">
                <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Zona / Ubicación *</label>
                <select required name="id_zona" data-role="zona" disabled
                        class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30 disabled:opacity-60">
                    <option value="">Selecciona primero la sede...</option>
                    <?php foreach ($zonas as $zona): ?>
                        <option value="<?= $zona['id_zona'] ?>" data-sede="<?= $zona['id_sede'] ?>">
                            <?= htmlspecialchars($zona['nombre']) ?>
                        </option>
                    <?php endforeach; ?>
                    <option value="nueva">+ Crear nueva zona...</option>
                </select>
            </div>

            <div class="hidden space-y-1.5" data-role="panel-nueva-zona">
                <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Nombre de la Nueva Zona *</label>
                <input name="nueva_zona" data-role="nueva-zona" type="text" placeholder="Ej: Oficina Taraneh"
                       class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30" />
            </div>

            <div class="space-y-1.5">
                <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Piso *</label>
                <select required name="id_piso"
                        class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30">
                    <option value="">Seleccionar...</option>
                    <?php foreach ($pisos as $piso): ?>
                        <option value="<?= (int) $piso['id_piso'] ?>"><?= htmlspecialchars($piso['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="space-y-1.5">
                <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Área / Dependencia *</label>
                <select required name="id_area"
                        class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30">
                    <option value="">Seleccionar...</option>
                    <?php foreach ($areas as $area): ?>
                        <option value="<?= (int) $area['id_area'] ?>"><?= htmlspecialchars($area['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <p class="text-[9px] text-denim/50 ml-1 mt-3">
            <i class="fas fa-info-circle mr-1"></i>
            Si la sede o la zona no existe, créala en este momento sin salir del formulario.
        </p>
    </section>
    <?php
};

$renderEstado = function () use ($estados) {
    ?>
    <section class="border-l-4 border-olympic pl-6">
        <h3 class="text-sm font-black text-denim uppercase tracking-widest mb-4">3. Estado y Observaciones</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-1.5">
                <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Estado Actual *</label>
                <select required name="estado" data-role="estado"
                        class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30">
                    <?php
                    $etiquetasEstado = [1 => 'Stock', 6 => 'En Uso', 3 => 'En Mantenimiento', 7 => 'Dado de Baja'];
                    foreach ($estados as $estado):
                    ?>
                        <option value="<?= $estado['id'] ?>"><?= $etiquetasEstado[(int) $estado['id']] ?? htmlspecialchars($estado['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="space-y-1.5">
                <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Motivo del Cambio</label>
                <input name="motivo_cambio" data-role="motivo" type="text" placeholder="Justificación del estado asignado"
                       class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30" />
                <p data-role="ayuda-motivo" class="hidden text-[9px] text-amber-600 font-bold ml-1">Obligatorio cuando el estado no es Stock.</p>
            </div>

            <div class="space-y-1.5 md:col-span-2">
                <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Observaciones</label>
                <textarea name="observaciones" rows="3" placeholder="Notas técnicas, novedades o detalles del bien"
                          class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30"></textarea>
            </div>
        </div>
    </section>
    <?php
};
?>
<div id="modalNuevoActivo" class="hidden fixed inset-0 z-[999] flex items-center justify-center bg-denim/30 backdrop-blur-sm p-4">
    <div class="ui-modal bg-white rounded-[2rem] shadow-2xl w-full max-w-6xl max-h-[94vh] overflow-hidden p-6 lg:p-10 relative animate-in zoom-in duration-300">

        <button type="button" onclick="cerrarModalNuevoActivo()" class="absolute top-6 right-6 text-denim/30 hover:text-denim transition-colors" aria-label="Cerrar ventana">
            <i class="fas fa-times text-xl"></i>
        </button>

        <div class="modal-scrollbar overflow-y-auto max-h-[calc(94vh-4rem)] pr-2 mr-2 mt-4">

            <!-- Paso 1: elegir la categoría para abrir su formulario propio -->
            <div id="selector-categoria-activo">
                <h2 class="text-2xl font-black text-denim mb-1">Registrar Activo Físico</h2>
                <p class="text-[10px] font-bold text-denim/40 uppercase tracking-widest mb-8">Selecciona la categoría. Cada categoría tiene su propio formulario de registro.</p>

                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
                    <?php foreach ($formulariosActivo as $clave => $config): ?>
                        <button type="button"
                                onclick="seleccionarFormularioActivo('<?= $clave ?>', '<?= htmlspecialchars($config['titulo'], ENT_QUOTES) ?>')"
                                class="group text-left bg-eggshell/30 hover:bg-white border border-denim/10 hover:border-cerulean/40 rounded-2xl p-5 transition-all hover:shadow-xl">
                            <div class="flex items-start justify-between gap-4">
                                <div class="w-12 h-12 rounded-xl bg-denim text-white flex items-center justify-center shadow-lg group-hover:scale-105 transition-transform">
                                    <i class="fas <?= $config['icono'] ?> text-lg"></i>
                                </div>
                                <i class="fas fa-arrow-right text-denim/30 group-hover:text-cerulean group-hover:translate-x-1 transition-all mt-3"></i>
                            </div>
                            <h3 class="text-sm font-black text-denim uppercase tracking-widest mt-5"><?= htmlspecialchars($config['titulo']) ?></h3>
                            <p class="text-[10px] font-bold text-denim/50 mt-2 leading-relaxed"><?= htmlspecialchars($config['descripcion']) ?></p>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Paso 2: formulario propio de la categoría elegida -->
            <div id="formularios-activo" class="hidden">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
                    <button type="button" onclick="volverSelectorCategoriaActivo()"
                            class="inline-flex items-center space-x-2 text-[10px] font-black text-denim/60 hover:text-denim uppercase tracking-widest">
                        <i class="fas fa-arrow-left"></i>
                        <span>Cambiar categoría</span>
                    </button>
                    <span id="categoria-formulario-titulo" class="text-[10px] font-black text-cerulean uppercase tracking-widest"></span>
                </div>

                <?php foreach ($formulariosActivo as $clave => $config): ?>
                    <form action="/inventario/fisico/guardar" method="POST" enctype="multipart/form-data"
                          class="hidden space-y-8" data-form-categoria="<?= $clave ?>">
                        <?= \App\Security\Csrf::field() ?>
                        <input type="hidden" name="id_categoria" value="<?= (int) $config['id_categoria'] ?>" />

                        <?php $renderDatosGenerales($clave, $config); ?>
                        <?php $renderUbicacion(); ?>
                        <?php $renderEstado(); ?>

                        <section class="border-l-4 border-denim pl-6">
                            <h3 class="text-sm font-black text-denim uppercase tracking-widest mb-4">4. Especificaciones</h3>

                            <?php if ($clave === 'tecnologia'): ?>
                                <p data-role="sin-especificaciones" class="text-xs font-bold text-denim/50 bg-eggshell/40 border border-dashed border-denim/20 rounded-xl p-4">
                                    Selecciona una subcategoría para desplegar los campos técnicos correspondientes.
                                </p>

                                <!-- COMPUTADOR -->
                                <div class="spec-section hidden space-y-6" data-slugs="computador">
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                        <div class="space-y-1.5">
                                            <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Procesador</label>
                                            <input name="procesador" type="text" placeholder="Ej: Intel Core i7 / Ryzen 5"
                                                   class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30" />
                                        </div>
                                        <div class="space-y-1.5">
                                            <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Sistema Operativo</label>
                                            <input name="sistema_operativo" type="text" placeholder="Ej: Windows 11 Pro"
                                                   class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30" />
                                        </div>
                                        <div class="space-y-1.5">
                                            <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Tipo de Computadora</label>
                                            <select name="tipo_computadora"
                                                    class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30">
                                                <option value="">Seleccionar...</option>
                                                <option value="Portátil">Portátil</option>
                                                <option value="Desktop">Desktop</option>
                                                <option value="Todo en Uno">Todo en Uno</option>
                                                <option value="Servidor">Servidor</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="bg-eggshell/20 border border-denim/10 rounded-2xl p-4 space-y-3">
                                        <div class="flex items-center justify-between">
                                            <div>
                                                <h4 class="text-xs font-black text-denim uppercase tracking-widest">Discos</h4>
                                                <p class="text-[9px] text-denim/50">Capacidad, unidad, tipo y serial de cada unidad.</p>
                                            </div>
                                            <button type="button" onclick="agregarDisco()"
                                                    class="px-4 py-2 bg-denim text-white rounded-lg text-[9px] font-black uppercase tracking-widest hover:brightness-110 transition-all">
                                                <i class="fas fa-plus mr-1"></i> Disco
                                            </button>
                                        </div>
                                        <div id="discos-container" class="space-y-3"></div>
                                    </div>

                                    <div class="bg-eggshell/20 border border-denim/10 rounded-2xl p-4 space-y-3">
                                        <div class="flex items-center justify-between">
                                            <div>
                                                <h4 class="text-xs font-black text-denim uppercase tracking-widest">Memorias</h4>
                                                <p class="text-[9px] text-denim/50">Capacidad, tipo, slot y serial de cada módulo.</p>
                                            </div>
                                            <button type="button" onclick="agregarMemoria()"
                                                    class="px-4 py-2 bg-denim text-white rounded-lg text-[9px] font-black uppercase tracking-widest hover:brightness-110 transition-all">
                                                <i class="fas fa-plus mr-1"></i> Memoria
                                            </button>
                                        </div>
                                        <div id="memorias-container" class="space-y-3"></div>
                                    </div>

                                    <div class="bg-eggshell/20 border border-denim/10 rounded-2xl p-4 space-y-3">
                                        <div class="flex items-center justify-between gap-3">
                                            <div>
                                                <h4 class="text-xs font-black text-denim uppercase tracking-widest">Periféricos</h4>
                                                <p class="text-[9px] text-denim/50">Registra tipo, serial, modelo y marca de cada periférico.</p>
                                            </div>
                                            <button type="button" onclick="agregarPerifericoNuevo()"
                                                    class="px-4 py-2 bg-denim text-white rounded-lg text-[9px] font-black uppercase tracking-widest hover:brightness-110 transition-all shrink-0">
                                                <i class="fas fa-plus mr-1"></i> Añadir periférico
                                            </button>
                                        </div>
                                        <div id="perifericos-container" class="space-y-3"></div>
                                    </div>
                                </div>

                                <!-- MONITOR -->
                                <div class="spec-section hidden space-y-6" data-slugs="monitor">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <div class="space-y-1.5">
                                            <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Tamaño (pulgadas)</label>
                                            <input name="monitor_tamano_pulgadas" type="number" step="0.1" min="0" placeholder="Ej: 21.5"
                                                   class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30" />
                                        </div>
                                        <div class="space-y-1.5">
                                            <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Entradas de Video Disponibles</label>
                                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                                                <?php foreach (['VGA', 'HDMI', 'DisplayPort', 'DVI', 'USB-C'] as $entrada): ?>
                                                    <label class="flex items-center space-x-2 bg-eggshell/40 border border-denim/15 rounded-lg px-3 py-2.5 cursor-pointer">
                                                        <input type="checkbox" name="monitor_entradas_video[]" value="<?= $entrada ?>" class="rounded border-denim/30 text-denim focus:ring-cerulean/30" />
                                                        <span class="text-[10px] font-black text-denim uppercase tracking-widest"><?= $entrada ?></span>
                                                    </label>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- IMPRESORA -->
                                <div class="spec-section hidden space-y-6" data-slugs="impresora">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <div class="space-y-1.5">
                                            <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Tipo de Impresora</label>
                                            <select name="impresora_tipo" class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30">
                                                <option value="">Seleccionar...</option>
                                                <option value="Láser">Láser</option>
                                                <option value="Inyección de tinta">Inyección de tinta</option>
                                                <option value="Matricial">Matricial</option>
                                                <option value="Térmica">Térmica</option>
                                                <option value="Multifuncional">Multifuncional</option>
                                            </select>
                                        </div>
                                        <div class="space-y-1.5">
                                            <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Tecnología de Impresión</label>
                                            <select name="impresora_tecnologia" class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30">
                                                <option value="">Seleccionar...</option>
                                                <option value="Láser">Láser</option>
                                                <option value="Inyección">Inyección</option>
                                                <option value="Impacto">Impacto</option>
                                                <option value="Térmica directa">Térmica directa</option>
                                                <option value="Sublimación">Sublimación</option>
                                            </select>
                                        </div>
                                        <div class="space-y-1.5">
                                            <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Velocidad (ppm)</label>
                                            <input name="impresora_velocidad_ppm" type="number" step="0.1" min="0" placeholder="Ej: 30"
                                                   class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30" />
                                        </div>
                                        <div class="space-y-1.5">
                                            <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Resolución (dpi)</label>
                                            <input name="impresora_resolucion_dpi" type="text" placeholder="Ej: 600 x 600"
                                                   class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30" />
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <div class="space-y-1.5">
                                            <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Tamaño de Papel Soportado</label>
                                            <div class="grid grid-cols-2 gap-2">
                                                <?php foreach (['A4', 'Carta', 'Oficio', 'Etiqueta', 'Personalizado'] as $papel): ?>
                                                    <label class="flex items-center space-x-2 bg-eggshell/40 border border-denim/15 rounded-lg px-3 py-2.5 cursor-pointer">
                                                        <input type="checkbox" name="impresora_tamanos_papel[]" value="<?= $papel ?>" class="rounded border-denim/30 text-denim focus:ring-cerulean/30" />
                                                        <span class="text-[10px] font-black text-denim uppercase tracking-widest"><?= $papel ?></span>
                                                    </label>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                        <div class="space-y-1.5">
                                            <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Conectividad</label>
                                            <div class="grid grid-cols-2 gap-2">
                                                <?php foreach (['USB', 'Ethernet', 'Wi-Fi', 'Bluetooth', 'Serial/Paralelo'] as $conexion): ?>
                                                    <label class="flex items-center space-x-2 bg-eggshell/40 border border-denim/15 rounded-lg px-3 py-2.5 cursor-pointer">
                                                        <input type="checkbox" name="impresora_conectividad[]" value="<?= $conexion ?>" class="rounded border-denim/30 text-denim focus:ring-cerulean/30" />
                                                        <span class="text-[10px] font-black text-denim uppercase tracking-widest"><?= $conexion ?></span>
                                                    </label>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- ESCANER -->
                                <div class="spec-section hidden space-y-6" data-slugs="escaner">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <div class="space-y-1.5">
                                            <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Tipo de Escáner</label>
                                            <select name="escaner_tipo" class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30">
                                                <option value="">Seleccionar...</option>
                                                <option value="Plano">Plano</option>
                                                <option value="Cama plana">Cama plana</option>
                                                <option value="Alimentador automático">Alimentador automático</option>
                                                <option value="Portátil">Portátil</option>
                                                <option value="Código de barras">Código de barras</option>
                                            </select>
                                        </div>
                                        <div class="space-y-1.5">
                                            <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Resolución (dpi)</label>
                                            <input name="escaner_resolucion_dpi" type="text" placeholder="Ej: 600 x 1200"
                                                   class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30" />
                                        </div>
                                        <div class="space-y-1.5">
                                            <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Velocidad (ppm)</label>
                                            <input name="escaner_velocidad_ppm" type="number" step="0.1" min="0" placeholder="Ej: 20"
                                                   class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30" />
                                        </div>
                                        <div class="space-y-1.5 md:col-span-2">
                                            <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Tamaños Máximos de Papel</label>
                                            <div class="grid grid-cols-2 sm:grid-cols-5 gap-2">
                                                <?php foreach (['A4', 'Carta', 'Oficio', 'Legal', 'Personalizado'] as $papel): ?>
                                                    <label class="flex items-center space-x-2 bg-eggshell/40 border border-denim/15 rounded-lg px-3 py-2.5 cursor-pointer">
                                                        <input type="checkbox" name="escaner_tamano_max_papel[]" value="<?= $papel ?>" class="rounded border-denim/30 text-denim focus:ring-cerulean/30" />
                                                        <span class="text-[10px] font-black text-denim uppercase tracking-widest"><?= $papel ?></span>
                                                    </label>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                        <div class="space-y-1.5 md:col-span-2">
                                            <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Conectividad</label>
                                            <div class="grid grid-cols-2 sm:grid-cols-5 gap-2">
                                                <?php foreach (['USB', 'Ethernet', 'WiFi', 'Bluetooth', 'Otro'] as $conexion): ?>
                                                    <label class="flex items-center space-x-2 bg-eggshell/40 border border-denim/15 rounded-lg px-3 py-2.5 cursor-pointer">
                                                        <input type="checkbox" name="escaner_conectividad[]" value="<?= $conexion ?>" class="rounded border-denim/30 text-denim focus:ring-cerulean/30" />
                                                        <span class="text-[10px] font-black text-denim uppercase tracking-widest"><?= $conexion ?></span>
                                                    </label>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- TECLADO, MOUSE, VIDEO BEAM, CAMARA, AUDIO Y PARLANTE -->
                                <div class="spec-section hidden space-y-6" data-slugs="teclado,mouse,video_beam,camara_video,videograbadora_audio,parlante">
                                    <div class="space-y-1.5">
                                        <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Especificaciones adicionales</label>
                                        <textarea name="especificaciones_adicionales" rows="3" placeholder="Conectividad, tipo de cable, resolución, potencia o cualquier detalle relevante"
                                                  class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30"></textarea>
                                    </div>
                                </div>

                            <?php elseif ($clave === 'muebles'): ?>
                                <div class="space-y-6">
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                        <div class="space-y-1.5">
                                            <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Material Predominante</label>
                                            <select name="material" class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30">
                                                <option value="">Seleccionar...</option>
                                                <option value="Madera">Madera</option>
                                                <option value="Metal">Metal</option>
                                                <option value="Polipropileno">Polipropileno</option>
                                                <option value="Mixto">Mixto</option>
                                            </select>
                                        </div>
                                        <div class="space-y-1.5">
                                            <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Color</label>
                                            <input name="color" type="text" placeholder="Ej: Negro / Nogal"
                                                   class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30" />
                                        </div>
                                        <div class="space-y-1.5">
                                            <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Dimensiones (cm)</label>
                                            <div class="grid grid-cols-3 gap-2">
                                                <input name="dim_alto" type="number" step="0.1" min="0" placeholder="Alto"
                                                       class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-3 py-3.5 text-xs font-bold text-denim focus:ring-2 ring-cerulean/30" />
                                                <input name="dim_ancho" type="number" step="0.1" min="0" placeholder="Ancho"
                                                       class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-3 py-3.5 text-xs font-bold text-denim focus:ring-2 ring-cerulean/30" />
                                                <input name="dim_fondo" type="number" step="0.1" min="0" placeholder="Fondo"
                                                       class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-3 py-3.5 text-xs font-bold text-denim focus:ring-2 ring-cerulean/30" />
                                            </div>
                                            <p class="text-[9px] text-denim/50 ml-1">Alto × Ancho × Fondo</p>
                                        </div>
                                    </div>
                                </div>

                            <?php elseif ($clave === 'herramientas'): ?>
                                <div class="space-y-6">
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                        <div class="space-y-1.5">
                                            <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Tipo de Alimentación</label>
                                            <select name="tipo_alimentacion" class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30">
                                                <option value="">Seleccionar...</option>
                                                <option value="Manual">Manual</option>
                                                <option value="Eléctrica 110V">Eléctrica 110V</option>
                                                <option value="Eléctrica 220V">Eléctrica 220V</option>
                                                <option value="Batería">Batería</option>
                                                <option value="Combustión">Combustión</option>
                                            </select>
                                        </div>
                                        <div class="space-y-1.5">
                                            <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Potencia / Voltaje</label>
                                            <input name="potencia_voltaje" type="text" placeholder="Ej: 800W / 110V"
                                                   class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30" />
                                        </div>
                                        <div class="space-y-1.5">
                                            <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Unidad de Medida</label>
                                            <select name="unidad_medida" class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30">
                                                <option value="">Seleccionar...</option>
                                                <option value="Unidad">Unidad</option>
                                                <option value="Kit">Kit</option>
                                                <option value="Caja">Caja</option>
                                            </select>
                                        </div>
                                        <div class="space-y-1.5 md:col-span-3">
                                            <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Accesorios</label>
                                            <textarea name="accesorios" rows="2" placeholder="Describe los accesorios incluidos"
                                                      class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30"></textarea>
                                        </div>
                                    </div>
                                </div>

                            <?php elseif ($clave === 'textos'): ?>
                                <div class="space-y-6">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <div class="space-y-1.5 md:col-span-2">
                                            <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Título de la Obra</label>
                                            <input name="titulo_obra" type="text" placeholder="Ej: Cartilla de Matemáticas Nivel 1"
                                                   class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30" />
                                        </div>
                                        <div class="space-y-1.5">
                                            <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">ISBN o Referencia Editorial</label>
                                            <input name="isbn" type="text" placeholder="Ej: 978-958-0000-00-0"
                                                   class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30" />
                                        </div>
                                        <div class="space-y-1.5">
                                            <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Edición / Año</label>
                                            <input name="edicion_anio" type="text" placeholder="Ej: 3ra edición / 2024"
                                                   class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30" />
                                        </div>
                                        <div class="space-y-1.5">
                                            <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Cantidad en Stock (Bodega)</label>
                                            <input name="cantidad_stock" type="number" min="0" value="1"
                                                   class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30" />
                                        </div>
                                        <div class="space-y-1.5">
                                            <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Estantería / Pasillo</label>
                                            <input name="estanteria_pasillo" type="text" placeholder="Ej: Estante A3 - Pasillo 2"
                                                   class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30" />
                                        </div>
                                    </div>
                                </div>

                            <?php elseif ($clave === 'sst'): ?>
                                <p data-role="sin-especificaciones" class="text-xs font-bold text-denim/50 bg-eggshell/40 border border-dashed border-denim/20 rounded-xl p-4">
                                    Selecciona una subcategoría de SST para desplegar sus campos de control y seguimiento.
                                </p>

                                <!-- EXTINTOR -->
                                <div class="spec-section hidden space-y-6" data-slugs="extintor">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <div class="space-y-1.5">
                                            <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Tipo de Extintor</label>
                                            <select name="tipo_extintor" class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30">
                                                <option value="">Seleccionar...</option>
                                                <option value="Polvo químico seco ABC">Polvo químico seco ABC</option>
                                                <option value="CO2">CO2</option>
                                                <option value="Agua presurizada">Agua presurizada</option>
                                                <option value="Espuma AFFF">Espuma AFFF</option>
                                                <option value="Clase K">Clase K</option>
                                                <option value="Halón">Halón</option>
                                                <option value="Otro">Otro</option>
                                            </select>
                                        </div>
                                        <div class="space-y-1.5">
                                            <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Capacidad</label>
                                            <input name="capacidad_extintor" type="text" placeholder="Ej: 10 lb / 5 kg"
                                                   class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30" />
                                        </div>
                                        <div class="space-y-1.5">
                                            <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Fecha de Última Recarga</label>
                                            <input name="fecha_ultima_recarga" type="date"
                                                   class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30" />
                                        </div>
                                        <div class="space-y-1.5">
                                            <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Frecuencia de Recarga (meses)</label>
                                            <input name="frecuencia_recarga_meses" type="number" min="1" step="1" placeholder="Ej: 12"
                                                   class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30" />
                                        </div>
                                        <div class="space-y-1.5">
                                            <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Próximo Vencimiento</label>
                                            <input name="fecha_proximo_vencimiento" type="date"
                                                   class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30" />
                                            <p class="text-[9px] text-denim/50 ml-1">Si lo dejas vacío se calcula con la última recarga y la frecuencia.</p>
                                        </div>
                                        <div class="space-y-1.5">
                                            <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Estado de Presión</label>
                                            <select name="estado_presion" class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30">
                                                <option value="">Seleccionar...</option>
                                                <option value="Óptima">Óptima</option>
                                                <option value="Baja">Baja</option>
                                                <option value="Requiere recarga">Requiere recarga</option>
                                            </select>
                                        </div>
                                        <div class="space-y-1.5 md:col-span-2">
                                            <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Responsable de Inspección</label>
                                            <input name="responsable_inspeccion" type="text" placeholder="Nombre de quien inspecciona"
                                                   class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30" />
                                        </div>
                                    </div>
                                </div>

                                <!-- CAMILLA -->
                                <div class="spec-section hidden space-y-6" data-slugs="camilla">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <div class="space-y-1.5">
                                            <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Tipo de Camilla</label>
                                            <select name="tipo_camilla" class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30">
                                                <option value="">Seleccionar...</option>
                                                <option value="Rígida">Rígida</option>
                                                <option value="Plegable">Plegable</option>
                                                <option value="Tabla espinal">Tabla espinal</option>
                                                <option value="Cuchara">Cuchara</option>
                                                <option value="Otro">Otro</option>
                                            </select>
                                        </div>
                                        <div class="space-y-1.5">
                                            <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Capacidad de Carga (kg)</label>
                                            <input name="capacidad_carga_kg" type="number" min="0" step="0.1" placeholder="Ej: 159"
                                                   class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30" />
                                        </div>
                                        <div class="space-y-1.5">
                                            <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Material de la Camilla</label>
                                            <input name="material_camilla" type="text" placeholder="Ej: Aluminio / Plástico rígido"
                                                   class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30" />
                                        </div>
                                        <div class="space-y-1.5">
                                            <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Dimensiones</label>
                                            <input name="dimensiones" type="text" placeholder="Ej: 180 x 50 x 15 cm"
                                                   class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30" />
                                        </div>
                                        <div class="space-y-1.5">
                                            <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Fecha de Última Inspección</label>
                                            <input name="fecha_ultima_inspeccion" type="date"
                                                   class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30" />
                                        </div>
                                        <div class="space-y-1.5">
                                            <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Frecuencia de Inspección (meses)</label>
                                            <input name="frecuencia_inspeccion_meses" type="number" min="1" step="1" placeholder="Ej: 6"
                                                   class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30" />
                                        </div>
                                        <div class="space-y-1.5 md:col-span-2">
                                            <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Próxima Inspección</label>
                                            <input name="fecha_proxima_inspeccion" type="date"
                                                   class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30" />
                                            <p class="text-[9px] text-denim/50 ml-1">Si lo dejas vacío se calcula con la última inspección y la frecuencia.</p>
                                        </div>
                                        <div class="space-y-1.5 md:col-span-2">
                                            <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Accesorios</label>
                                            <textarea name="accesorios" rows="2" placeholder="Correas, inmovilizadores, funda, etc."
                                                      class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30"></textarea>
                                        </div>
                                    </div>
                                </div>

                                <!-- BOTIQUIN -->
                                <div class="spec-section hidden space-y-6" data-slugs="botiquin">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <div class="space-y-1.5">
                                            <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Tipo de Botiquín</label>
                                            <select name="tipo_botiquin" class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30">
                                                <option value="">Seleccionar...</option>
                                                <option value="Portátil">Portátil</option>
                                                <option value="Fijo">Fijo</option>
                                                <option value="Vehículo">Vehículo</option>
                                                <option value="Otro">Otro</option>
                                            </select>
                                        </div>
                                        <div class="space-y-1.5">
                                            <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Fecha de Vencimiento de Insumos</label>
                                            <input name="fecha_vencimiento_insumos" type="date"
                                                   class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30" />
                                        </div>
                                        <div class="space-y-1.5">
                                            <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Frecuencia de Revisión (meses)</label>
                                            <input name="frecuencia_revision_meses" type="number" min="1" step="1" placeholder="Ej: 6"
                                                   class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30" />
                                        </div>
                                        <div class="space-y-1.5">
                                            <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Responsable del Botiquín</label>
                                            <input name="responsable_botiquin" type="text" placeholder="Nombre del responsable"
                                                   class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30" />
                                        </div>
                                        <div class="space-y-1.5 md:col-span-2">
                                            <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Contenido del Botiquín</label>
                                            <textarea name="contenido_botiquin" rows="3" placeholder="Gasa, alcohol, curas, medicamentos autorizados, etc."
                                                      class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30"></textarea>
                                        </div>
                                    </div>
                                </div>

                                <!-- EPP -->
                                <div class="spec-section hidden space-y-6" data-slugs="epp">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <div class="space-y-1.5 md:col-span-2">
                                            <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Tipo de EPP</label>
                                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                                                <?php foreach (['Casco', 'Guantes', 'Gafas de protección', 'Protección auditiva', 'Arnés de seguridad', 'Botas de seguridad', 'Mascarilla', 'Otro'] as $epp): ?>
                                                    <label class="flex items-center space-x-2 bg-eggshell/40 border border-denim/15 rounded-lg px-3 py-2.5 cursor-pointer">
                                                        <input type="checkbox" name="tipo_epp[]" value="<?= $epp ?>" class="rounded border-denim/30 text-denim focus:ring-cerulean/30" />
                                                        <span class="text-[10px] font-black text-denim uppercase tracking-widest"><?= $epp ?></span>
                                                    </label>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                        <div class="space-y-1.5">
                                            <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Talla</label>
                                            <input name="talla_epp" type="text" placeholder="Ej: M / L / 42"
                                                   class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30" />
                                        </div>
                                        <div class="space-y-1.5">
                                            <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Responsable de Entrega</label>
                                            <input name="responsable_entrega_epp" type="text" placeholder="Nombre de quien entrega"
                                                   class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30" />
                                        </div>
                                        <div class="space-y-1.5">
                                            <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Fecha de Entrega</label>
                                            <input name="fecha_entrega_epp" type="date"
                                                   class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30" />
                                        </div>
                                        <div class="space-y-1.5">
                                            <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Fecha de Vencimiento</label>
                                            <input name="fecha_vencimiento_epp" type="date"
                                                   class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30" />
                                        </div>
                                        <div class="space-y-1.5">
                                            <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Frecuencia de Reposición (meses)</label>
                                            <input name="frecuencia_reposicion_meses" type="number" min="1" step="1" placeholder="Ej: 6"
                                                   class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30" />
                                        </div>
                                    </div>
                                </div>

                                <!-- SEÑALIZACION -->
                                <div class="spec-section hidden space-y-6" data-slugs="senalizacion">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <div class="space-y-1.5">
                                            <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Tipo de Señalización</label>
                                            <select name="tipo_senalizacion" class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30">
                                                <option value="">Seleccionar...</option>
                                                <option value="Evacuación">Evacuación</option>
                                                <option value="Prohibición">Prohibición</option>
                                                <option value="Obligación">Obligación</option>
                                                <option value="Advertencia">Advertencia</option>
                                                <option value="Emergencia">Emergencia</option>
                                                <option value="Otro">Otro</option>
                                            </select>
                                        </div>
                                        <div class="space-y-1.5">
                                            <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Material</label>
                                            <input name="material_senal" type="text" placeholder="Ej: Acrílico / Vinilo reflectivo"
                                                   class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30" />
                                        </div>
                                        <div class="space-y-1.5">
                                            <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Dimensiones</label>
                                            <input name="dimensiones_senal" type="text" placeholder="Ej: 30 x 20 cm"
                                                   class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30" />
                                        </div>
                                        <div class="space-y-1.5">
                                            <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Cantidad</label>
                                            <input name="cantidad_senal" type="number" min="1" step="1" placeholder="Ej: 4"
                                                   class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30" />
                                        </div>
                                        <div class="space-y-1.5">
                                            <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Fecha de Instalación</label>
                                            <input name="fecha_instalacion_senal" type="date"
                                                   class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30" />
                                        </div>
                                        <div class="space-y-1.5">
                                            <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Estado de la Señal</label>
                                            <select name="estado_senal" class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30">
                                                <option value="">Seleccionar...</option>
                                                <option value="Legible">Legible</option>
                                                <option value="Deteriorada">Deteriorada</option>
                                                <option value="No legible">No legible</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <!-- EQUIPO DE EMERGENCIA -->
                                <div class="spec-section hidden space-y-6" data-slugs="equipo_emergencia">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <div class="space-y-1.5">
                                            <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Tipo de Equipo de Emergencia</label>
                                            <select name="tipo_equipo_emergencia" class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30">
                                                <option value="">Seleccionar...</option>
                                                <option value="DEA">DEA</option>
                                                <option value="Lavaojos">Lavaojos</option>
                                                <option value="Ducha de emergencia">Ducha de emergencia</option>
                                                <option value="Inmovilizador">Inmovilizador</option>
                                                <option value="Collarín">Collarín</option>
                                                <option value="Kit de derrames">Kit de derrames</option>
                                                <option value="Otro">Otro</option>
                                            </select>
                                        </div>
                                        <div class="space-y-1.5">
                                            <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Fecha de Última Revisión</label>
                                            <input name="fecha_ultima_revision" type="date"
                                                   class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30" />
                                        </div>
                                        <div class="space-y-1.5">
                                            <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Frecuencia de Revisión (meses)</label>
                                            <input name="frecuencia_revision_meses" type="number" min="1" step="1" placeholder="Ej: 6"
                                                   class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30" />
                                        </div>
                                        <div class="space-y-1.5">
                                            <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Próxima Revisión</label>
                                            <input name="fecha_proxima_revision" type="date"
                                                   class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30" />
                                            <p class="text-[9px] text-denim/50 ml-1">Si lo dejas vacío se calcula con la última revisión y la frecuencia.</p>
                                        </div>
                                        <div class="space-y-1.5">
                                            <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Responsable</label>
                                            <input name="responsable_equipo" type="text" placeholder="Nombre del responsable"
                                                   class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30" />
                                        </div>
                                        <div class="space-y-1.5 md:col-span-2">
                                            <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Accesorios</label>
                                            <textarea name="accesorios_equipo" rows="2" placeholder="Describe accesorios o elementos complementarios"
                                                      class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30"></textarea>
                                        </div>
                                    </div>
                                </div>

                            <?php else: ?>
                                <div class="space-y-6">
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <div class="space-y-1.5">
                                            <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Capacidad / Tamaño</label>
                                            <input name="capacidad" type="text" placeholder="Ej: 300 L / 18 pulgadas"
                                                   class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30" />
                                        </div>
                                        <div class="space-y-1.5">
                                            <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Voltaje / Potencia</label>
                                            <input name="voltaje" type="text" placeholder="Ej: 110V / 1200W"
                                                   class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30" />
                                        </div>
                                        <div class="space-y-1.5">
                                            <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Color</label>
                                            <input name="color" type="text" placeholder="Ej: Blanco / Acero"
                                                   class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30" />
                                        </div>
                                        <div class="space-y-1.5">
                                            <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Dimensiones</label>
                                            <input name="dimensiones" type="text" placeholder="Ej: 70 x 70 x 180 cm"
                                                   class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30" />
                                        </div>
                                        <div class="space-y-1.5 md:col-span-2">
                                            <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Accesorios</label>
                                            <textarea name="accesorios" rows="2" placeholder="Describe los accesorios incluidos"
                                                      class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 ring-cerulean/30"></textarea>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </section>

                        <div class="flex justify-end space-x-3 pt-6 border-t border-denim/10 ui-modal-footer">
                            <button type="button" onclick="cerrarModalNuevoActivo()"
                                    class="ui-btn ui-btn-secondary">
                                Cancelar
                            </button>
                            <button type="submit"
                                    class="ui-btn ui-btn-primary">
                                <i class="fas fa-save mr-2"></i>
                                Guardar <?= htmlspecialchars($config['titulo']) ?>
                            </button>
                        </div>
                    </form>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    let discoIndex = 0;
    let memoriaIndex = 0;
    let perifericoIndex = 0;

    const modal = document.getElementById('modalNuevoActivo');
    const selectorCategoria = document.getElementById('selector-categoria-activo');
    const contenedorFormularios = document.getElementById('formularios-activo');
    const tituloFormulario = document.getElementById('categoria-formulario-titulo');

    function obtenerFormularios() {
        return Array.from(document.querySelectorAll('form[data-form-categoria]'));
    }

    function escapeHtmlActivo(valor) {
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

    function actualizarSeccionEspecifica(form, slug) {
        let haySeccion = false;

        form.querySelectorAll('.spec-section').forEach(function (seccion) {
            const slugsAttr = seccion.dataset.slugs;

            if (slugsAttr === undefined) {
                return;
            }

            const slugs = slugsAttr.split(',').map(function (item) {
                return item.trim();
            });
            const visible = slug !== '' && slugs.includes(slug);
            seccion.classList.toggle('hidden', !visible);

            seccion.querySelectorAll('input, select, textarea').forEach(function (campo) {
                campo.disabled = !visible;
            });

            if (visible) haySeccion = true;
        });

        const sinEspecificaciones = form.querySelector('[data-role="sin-especificaciones"]');
        if (sinEspecificaciones) {
            sinEspecificaciones.classList.toggle('hidden', haySeccion);
        }
    }

    function configurarSerial(form) {
        const input = form.querySelector('[data-role="serial"]');
        const checkbox = form.querySelector('[data-role="generar-serial"]');

        if (!input || !checkbox) return;

        let solicitud = 0;

        checkbox.addEventListener('change', function () {
            if (!checkbox.checked) {
                solicitud++;
                input.disabled = false;
                input.value = '';
                input.focus();
                return;
            }

            const solicitudActual = ++solicitud;
            input.value = 'Generando...';
            input.disabled = true;

            fetch('/inventario/fisico/siguiente-serial', {
                headers: { 'Accept': 'application/json' }
            })
                .then(function (respuesta) {
                    if (!respuesta.ok) throw new Error('HTTP ' + respuesta.status);
                    return respuesta.json();
                })
                .then(function (datos) {
                    if (solicitudActual !== solicitud || !checkbox.checked) return;
                    input.value = datos.serial || '';
                    if (datos.serial && window.appAlert) {
                        appAlert({
                            icon: 'success',
                            title: 'Serial automático generado',
                            text: 'Se asignará el serial ' + datos.serial + ' al guardar el activo.'
                        });
                    }
                })
                .catch(function () {
                    if (solicitudActual !== solicitud) return;
                    checkbox.checked = false;
                    input.disabled = false;
                    input.value = '';
                    if (window.appAlert) {
                        appAlert({
                            icon: 'error',
                            title: 'No se pudo generar el serial',
                            text: 'Intenta nuevamente o escribe el serial manualmente.'
                        });
                    }
                });
        });

        form.addEventListener('submit', function (event) {
            if (form.dataset.serialConfirmado === '1') {
                delete form.dataset.serialConfirmado;
                return;
            }
            if (checkbox.checked || input.value.trim() !== '') return;

            event.preventDefault();
            event.stopPropagation();

            const continuar = function () {
                checkbox.checked = true;
                form.dataset.serialConfirmado = '1';
                if (typeof form.requestSubmit === 'function') {
                    form.requestSubmit();
                } else {
                    form.submit();
                }
            };

            if (typeof window.appConfirm === 'function') {
                window.appConfirm({
                    icon: 'question',
                    title: 'Serial vacío',
                    text: 'El serial está vacío. Se generará automáticamente un serial SN al guardar el activo. ¿Deseas continuar?',
                    confirmText: 'Generar y guardar',
                    cancelText: 'Cancelar'
                }).then(function (confirmado) {
                    if (confirmado) continuar();
                });
            } else if (window.confirm('El serial está vacío. Se generará automáticamente al guardar. ¿Continuar?')) {
                continuar();
            }
        }, true);
    }

    function actualizarMotivo(form) {
        const selectEstado = form.querySelector('[data-role="estado"]');
        const inputMotivo = form.querySelector('[data-role="motivo"]');
        const ayudaMotivo = form.querySelector('[data-role="ayuda-motivo"]');

        if (!selectEstado || !inputMotivo || !ayudaMotivo) return;

        const requiere = selectEstado.value !== '1';
        inputMotivo.required = requiere;
        ayudaMotivo.classList.toggle('hidden', !requiere);
    }

    function actualizarGarantia(form) {
        const checkGarantia = form.querySelector('[data-role="tiene-garantia"]');
        const panelGarantia = form.querySelector('[data-role="panel-garantia"]');
        const inputGarantiaMeses = form.querySelector('[data-role="garantia-meses"]');
        if (!checkGarantia || !panelGarantia || !inputGarantiaMeses) return;

        const activa = checkGarantia.checked;
        panelGarantia.classList.toggle('hidden', !activa);
        inputGarantiaMeses.disabled = !activa;
        inputGarantiaMeses.required = activa;
        if (!activa) {
            inputGarantiaMeses.value = '';
        }
    }

    function actualizarModeloNuevo(form) {
        const selectModelo = form.querySelector('[data-role="modelo"]');
        const inputModeloNuevo = form.querySelector('[data-role="modelo-nuevo"]');

        if (!selectModelo || !inputModeloNuevo) return;

        const esNuevo = selectModelo.value === 'nuevo';
        inputModeloNuevo.classList.toggle('hidden', !esNuevo);
        inputModeloNuevo.required = esNuevo;

        if (!esNuevo) {
            inputModeloNuevo.value = '';
        }
    }

    function filtrarModelos(form) {
        const selectMarca = form.querySelector('[data-role="marca"]');
        const selectModelo = form.querySelector('[data-role="modelo"]');

        if (!selectModelo || !selectMarca) return;

        const marca = selectMarca.value;
        Array.from(selectModelo.options).forEach(function (opcion) {
            if (!opcion.value || opcion.value === 'nuevo') return;

            const coincide = opcion.dataset.marca === marca;
            opcion.hidden = !coincide;
            opcion.disabled = !coincide;
        });

        const seleccion = selectModelo.selectedOptions[0];
        if (seleccion && seleccion.disabled) {
            selectModelo.value = '';
        }

        actualizarModeloNuevo(form);
    }

    function actualizarZonas(form) {
        const selectSede = form.querySelector('[data-role="sede"]');
        const selectMunicipio = form.querySelector('[data-role="municipio"]');
        const selectZona = form.querySelector('[data-role="zona"]');
        const panelNuevaSede = form.querySelector('[data-role="panel-nueva-sede"]');
        const panelNuevaZona = form.querySelector('[data-role="panel-nueva-zona"]');
        const inputNuevaSede = form.querySelector('[data-role="nueva-sede"]');
        const inputNuevaZona = form.querySelector('[data-role="nueva-zona"]');

        if (!selectSede || !selectZona) return;

        const esNuevaSede = selectSede.value === 'nueva';
        const sedeId = esNuevaSede ? '' : selectSede.value;

        if (selectZona.options[0] && selectZona.options[0].value === '') {
            selectZona.options[0].textContent = (sedeId !== '' || esNuevaSede)
                ? 'Seleccionar...'
                : 'Selecciona primero la sede...';
        }

        if (panelNuevaSede && inputNuevaSede) {
            panelNuevaSede.classList.toggle('hidden', !esNuevaSede);
            inputNuevaSede.required = esNuevaSede;
        }

        if (!esNuevaSede && selectMunicipio) {
            const opcionSede = selectSede.selectedOptions[0];
            if (opcionSede && opcionSede.dataset.municipio) {
                selectMunicipio.value = opcionSede.dataset.municipio;
            }
        }

        Array.from(selectZona.options).forEach(function (opcion) {
            if (!opcion.value || opcion.value === 'nueva') return;
            const coincide = sedeId !== '' && opcion.dataset.sede === sedeId;
            opcion.hidden = !coincide;
            opcion.disabled = !coincide;
        });

        const opcionNuevaZona = Array.from(selectZona.options).find(function (opcion) {
            return opcion.value === 'nueva';
        });

        if (opcionNuevaZona) {
            opcionNuevaZona.hidden = sedeId === '' && !esNuevaSede;
            opcionNuevaZona.disabled = sedeId === '' && !esNuevaSede;
        }

        if (esNuevaSede) {
            selectZona.value = 'nueva';
            selectZona.disabled = true;
        } else {
            selectZona.disabled = sedeId === '';
            if (selectZona.selectedOptions[0] && selectZona.selectedOptions[0].disabled) {
                selectZona.value = '';
            }
        }

        const crearZona = esNuevaSede || (!selectZona.disabled && selectZona.value === 'nueva');

        if (panelNuevaZona && inputNuevaZona) {
            panelNuevaZona.classList.toggle('hidden', !crearZona);
            inputNuevaZona.required = crearZona;
            if (!crearZona) {
                inputNuevaZona.value = '';
            }
        }
    }

    function crearFilaPeriferico() {
        const index = perifericoIndex++;
        const fila = document.createElement('div');
        fila.className = 'fila-periferico grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end bg-white border border-denim/10 rounded-xl p-3';
        fila.innerHTML = `
            <div class="space-y-1 lg:col-span-3">
                <label class="text-[9px] font-black text-denim/70 uppercase tracking-widest ml-1">Tipo *</label>
                <input name="perifericos[${index}][tipo]" type="text" maxlength="100" required placeholder="Ej: Teclado, Mouse, Monitor"
                       class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-3 py-2.5 text-xs font-bold text-denim focus:ring-1 ring-cerulean/30" />
            </div>
            <div class="space-y-1 lg:col-span-2">
                <label class="text-[9px] font-black text-denim/70 uppercase tracking-widest ml-1">Serial</label>
                <input name="perifericos[${index}][serial]" type="text" maxlength="100" placeholder="Serial del periférico"
                       class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-3 py-2.5 text-xs font-bold text-denim focus:ring-1 ring-cerulean/30" />
            </div>
            <div class="space-y-1 lg:col-span-3">
                <label class="text-[9px] font-black text-denim/70 uppercase tracking-widest ml-1">Modelo</label>
                <input name="perifericos[${index}][modelo]" type="text" maxlength="150" placeholder="Ej: K120"
                       class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-3 py-2.5 text-xs font-bold text-denim focus:ring-1 ring-cerulean/30" />
            </div>
            <div class="space-y-1 lg:col-span-3">
                <label class="text-[9px] font-black text-denim/70 uppercase tracking-widest ml-1">Marca</label>
                <input name="perifericos[${index}][marca]" type="text" maxlength="100" placeholder="Ej: Logitech"
                       class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-3 py-2.5 text-xs font-bold text-denim focus:ring-1 ring-cerulean/30" />
            </div>
            <div class="flex justify-end lg:col-span-1">
                <button type="button" class="p-2.5 rounded-lg text-red-500 hover:bg-red-50 transition-all" title="Quitar periférico" aria-label="Quitar periférico">
                    <i class="fas fa-trash-alt text-xs"></i>
                </button>
            </div>
        `;
        fila.querySelector('button').addEventListener('click', function () {
            fila.remove();
        });
        return fila;
    }

    window.agregarPerifericoNuevo = function () {
        const contenedor = document.getElementById('perifericos-container');
        if (!contenedor) return;
        const fila = crearFilaPeriferico();
        contenedor.appendChild(fila);
        const primerCampo = fila.querySelector('input');
        if (primerCampo) primerCampo.focus();
    };

    function crearFilaDisco() {
        const index = discoIndex++;
        const fila = document.createElement('div');
        fila.className = 'fila-disco grid grid-cols-1 md:grid-cols-6 gap-3 items-end bg-white border border-denim/10 rounded-xl p-3';
        fila.innerHTML = `
            <div class="space-y-1">
                <label class="text-[9px] font-black text-denim/70 uppercase tracking-widest ml-1">Capacidad</label>
                <input name="discos[${index}][capacidad]" type="text" placeholder="Ej: 512"
                       class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-3 py-2.5 text-xs font-bold text-denim focus:ring-1 ring-cerulean/30" />
            </div>
            <div class="space-y-1">
                <label class="text-[9px] font-black text-denim/70 uppercase tracking-widest ml-1">Unidad</label>
                <select name="discos[${index}][unidad]" class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-3 py-2.5 text-xs font-bold text-denim focus:ring-1 ring-cerulean/30">
                    <option value="GB">GB</option>
                    <option value="TB">TB</option>
                </select>
            </div>
            <div class="space-y-1">
                <label class="text-[9px] font-black text-denim/70 uppercase tracking-widest ml-1">Tipo</label>
                <select name="discos[${index}][tipo]" class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-3 py-2.5 text-xs font-bold text-denim focus:ring-1 ring-cerulean/30">
                    <option value="HDD">HDD</option>
                    <option value="SSD">SSD</option>
                    <option value="NVMe">NVMe</option>
                </select>
            </div>
            <div class="space-y-1 md:col-span-2">
                <label class="text-[9px] font-black text-denim/70 uppercase tracking-widest ml-1">Serial</label>
                <input name="discos[${index}][serial]" type="text" placeholder="Serial del disco"
                       class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-3 py-2.5 text-xs font-bold text-denim focus:ring-1 ring-cerulean/30" />
            </div>
            <div class="flex justify-end">
                <button type="button" class="p-2.5 rounded-lg text-red-500 hover:bg-red-50 transition-all" title="Quitar disco" aria-label="Quitar disco">
                    <i class="fas fa-trash-alt text-xs"></i>
                </button>
            </div>
        `;
        fila.querySelector('button').addEventListener('click', function () {
            fila.remove();
        });
        return fila;
    }

    function crearFilaMemoria() {
        const index = memoriaIndex++;
        const fila = document.createElement('div');
        fila.className = 'fila-memoria grid grid-cols-1 md:grid-cols-6 gap-3 items-end bg-white border border-denim/10 rounded-xl p-3';
        fila.innerHTML = `
            <div class="space-y-1">
                <label class="text-[9px] font-black text-denim/70 uppercase tracking-widest ml-1">Capacidad</label>
                <input name="memorias[${index}][capacidad]" type="text" placeholder="Ej: 16"
                       class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-3 py-2.5 text-xs font-bold text-denim focus:ring-1 ring-cerulean/30" />
            </div>
            <div class="space-y-1">
                <label class="text-[9px] font-black text-denim/70 uppercase tracking-widest ml-1">Tipo</label>
                <select name="memorias[${index}][tipo]" class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-3 py-2.5 text-xs font-bold text-denim focus:ring-1 ring-cerulean/30">
                    <option value="DDR3">DDR3</option>
                    <option value="DDR4">DDR4</option>
                    <option value="DDR5">DDR5</option>
                </select>
            </div>
            <div class="space-y-1">
                <label class="text-[9px] font-black text-denim/70 uppercase tracking-widest ml-1">Slot</label>
                <input name="memorias[${index}][slot]" type="text" placeholder="Ej: 1/2"
                       class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-3 py-2.5 text-xs font-bold text-denim focus:ring-1 ring-cerulean/30" />
            </div>
            <div class="space-y-1 md:col-span-2">
                <label class="text-[9px] font-black text-denim/70 uppercase tracking-widest ml-1">Serial</label>
                <input name="memorias[${index}][serial]" type="text" placeholder="Serial de la memoria"
                       class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-3 py-2.5 text-xs font-bold text-denim focus:ring-1 ring-cerulean/30" />
            </div>
            <div class="flex justify-end">
                <button type="button" class="p-2.5 rounded-lg text-red-500 hover:bg-red-50 transition-all" title="Quitar memoria" aria-label="Quitar memoria">
                    <i class="fas fa-trash-alt text-xs"></i>
                </button>
            </div>
        `;
        fila.querySelector('button').addEventListener('click', function () {
            fila.remove();
        });
        return fila;
    }

    window.agregarDisco = function () {
        const contenedor = document.getElementById('discos-container');
        if (contenedor) contenedor.appendChild(crearFilaDisco());
    };

    window.agregarMemoria = function () {
        const contenedor = document.getElementById('memorias-container');
        if (contenedor) contenedor.appendChild(crearFilaMemoria());
    };

    window.seleccionarFormularioActivo = function (clave, titulo) {
        if (!selectorCategoria || !contenedorFormularios) return;

        selectorCategoria.classList.add('hidden');
        contenedorFormularios.classList.remove('hidden');

        obtenerFormularios().forEach(function (form) {
            form.classList.toggle('hidden', form.dataset.formCategoria !== clave);
        });

        if (tituloFormulario) {
            tituloFormulario.textContent = titulo;
        }

        const scroll = modal ? modal.querySelector('.modal-scrollbar') : null;
        if (scroll) scroll.scrollTop = 0;
    };

    window.volverSelectorCategoriaActivo = function () {
        if (!selectorCategoria || !contenedorFormularios) return;

        selectorCategoria.classList.remove('hidden');
        contenedorFormularios.classList.add('hidden');

        obtenerFormularios().forEach(function (form) {
            form.classList.add('hidden');
        });

        if (tituloFormulario) {
            tituloFormulario.textContent = '';
        }
    };

    window.abrirModalNuevoActivo = function () {
        if (!modal) return;
        modal.classList.remove('hidden');
        window.volverSelectorCategoriaActivo();
    };

    window.cerrarModalNuevoActivo = function () {
        if (!modal) return;
        modal.classList.add('hidden');
        window.volverSelectorCategoriaActivo();
    };

    obtenerFormularios().forEach(function (form) {
        const selectSubcategoria = form.querySelector('[data-role="subcategoria"]');
        const selectMarca = form.querySelector('[data-role="marca"]');
        const selectModelo = form.querySelector('[data-role="modelo"]');
        const selectSede = form.querySelector('[data-role="sede"]');
        const selectZona = form.querySelector('[data-role="zona"]');
        const selectEstado = form.querySelector('[data-role="estado"]');
        const checkGarantia = form.querySelector('[data-role="tiene-garantia"]');

        if (checkGarantia) {
            checkGarantia.addEventListener('change', function () {
                actualizarGarantia(form);
            });
        }

        if (selectSubcategoria) {
            selectSubcategoria.addEventListener('change', function () {
                const opcion = selectSubcategoria.selectedOptions[0];
                actualizarSeccionEspecifica(form, opcion ? (opcion.dataset.slug || '') : '');
            });
        }

        if (selectMarca) {
            selectMarca.addEventListener('change', function () {
                filtrarModelos(form);
            });
        }

        if (selectModelo) {
            selectModelo.addEventListener('change', function () {
                actualizarModeloNuevo(form);
            });
        }

        if (selectSede) {
            selectSede.addEventListener('change', function () {
                actualizarZonas(form);
            });
        }

        if (selectZona) {
            selectZona.addEventListener('change', function () {
                actualizarZonas(form);
            });
        }

        if (selectEstado) {
            selectEstado.addEventListener('change', function () {
                actualizarMotivo(form);
            });
        }

        configurarSerial(form);
        actualizarZonas(form);
        actualizarMotivo(form);
        actualizarGarantia(form);
        filtrarModelos(form);
        actualizarSeccionEspecifica(form, '');
    });

    window.agregarDisco();
    window.agregarMemoria();
})();
</script>
