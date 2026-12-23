<?php
/** @var array $catalogos @var string $tipo @var array $def @var array $registros @var array $opciones */
$e = static fn($v) => htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
$puedeGestionarCatalogos = \App\Security\Permisos::puede('catalogos.gestionar', (string) ($_SESSION['user_role'] ?? ''));
?>
<div class="space-y-8 animate-in fade-in duration-700 pb-10">

    <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6">
        <div>
            <h1 class="text-4xl font-black text-denim tracking-tight">Catálogos Maestros</h1>
            <p class="text-[11px] font-black text-denim/40 uppercase tracking-[0.3em] mt-2">Sedes, áreas, marcas y modelos institucionales</p>
        </div>
        <?php if ($puedeGestionarCatalogos): ?>
            <button onclick="abrirModalCatalogo(null)" class="ui-btn ui-btn-primary">
                <i class="fas fa-plus"></i><span><?= $e($def['nuevo'] ?? 'Nuevo registro') ?></span>
            </button>
        <?php endif; ?>
    </div>

    <div class="flex flex-wrap gap-2 bg-white p-2 rounded-[2rem] border border-denim/5 shadow-sm w-fit">
        <?php foreach ($catalogos as $clave => $c): ?>
            <a href="/catalogos?tipo=<?= $e($clave) ?>"
               class="px-5 py-2.5 rounded-[1.5rem] text-[10px] font-black uppercase tracking-widest transition-all <?= $clave === $tipo ? 'bg-denim text-white shadow-md' : 'text-denim/40 hover:text-denim' ?>">
                <?= $e($c['titulo']) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <div class="ui-card bg-white overflow-hidden p-6 lg:p-10">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr>
                        <?php foreach ($def['campos'] as $campo): ?>
                            <th scope="col" class="px-6 py-4 text-[9px] uppercase font-black text-denim/40 tracking-[0.2em] border-b border-denim/5"><?= $e($campo['label']) ?></th>
                        <?php endforeach; ?>
                        <th scope="col" class="px-6 py-4 text-center text-[9px] uppercase font-black text-denim/40 tracking-[0.2em] border-b border-denim/5">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-denim/5">
                    <?php foreach ($registros as $fila): ?>
                        <tr class="hover:bg-eggshell/30 transition-all">
                            <?php foreach ($def['campos'] as $col => $campo): ?>
                                <td class="px-6 py-4 text-sm font-bold text-denim">
                                    <?php if ($campo['tipo'] === 'bool'): ?>
                                        <span class="px-3 py-1 rounded-lg text-[9px] font-black uppercase tracking-widest border <?= $fila[$col] ? 'bg-green-50 text-green-700 border-green-100' : 'bg-red-50 text-red-700 border-red-100' ?>">
                                            <?= $fila[$col] ? 'Sí' : 'No' ?>
                                        </span>
                                    <?php elseif ($campo['tipo'] === 'select' || $campo['tipo'] === 'multiselect'): ?>
                                        <?= $e($fila[$col . '__texto'] ?? '—') ?>
                                    <?php else: ?>
                                        <?= $e($fila[$col] ?? '—') ?>
                                    <?php endif; ?>
                                </td>
                            <?php endforeach; ?>
                            <td class="px-6 py-4 text-center whitespace-nowrap">
                                <?php if ($puedeGestionarCatalogos): ?>
                                    <button type="button" data-row="<?= $e(json_encode($fila, JSON_UNESCAPED_UNICODE)) ?>"
                                            onclick="abrirModalCatalogo(JSON.parse(this.dataset.row))"
                                            class="p-2 rounded-lg text-denim/40 hover:text-cerulean hover:bg-eggshell transition-all" title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <form action="/catalogos/eliminar" method="POST" class="inline js-eliminar-catalogo">
                                        <?= \App\Security\Csrf::field() ?>
                                        <input type="hidden" name="tipo" value="<?= $e($tipo) ?>">
                                        <input type="hidden" name="id" value="<?= (int) $fila['_id'] ?>">
                                        <button type="submit" class="p-2 rounded-lg text-denim/30 hover:text-red-500 hover:bg-red-50 transition-all" title="Eliminar" aria-label="Eliminar registro">
                                            <i class="fas fa-trash" aria-hidden="true"></i>
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <span class="text-[10px] font-bold text-denim/40 uppercase">Solo lectura</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($registros)): ?>
                        <tr><td colspan="<?= count($def['campos']) + 1 ?>" class="px-6 py-12 text-center text-sm font-bold text-denim/40">Sin registros en este catálogo.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div id="modalCatalogo" class="hidden fixed inset-0 z-[999] flex items-center justify-center bg-denim/20 backdrop-blur-[2px] p-4">
    <div class="ui-modal bg-white rounded-[2.5rem] shadow-2xl w-full max-w-lg p-8 lg:p-10 relative max-h-[90vh] overflow-y-auto">
        <button type="button" onclick="cerrarModalCatalogo()" class="absolute top-6 right-6 text-denim/20 hover:text-denim" aria-label="Cerrar ventana">
            <i class="fas fa-times text-xl"></i>
        </button>
        <h2 id="modalCatalogoTitulo" class="text-2xl font-black text-denim mb-1">Registro</h2>
        <p class="text-[10px] font-bold text-denim/40 uppercase tracking-widest mb-6"><?= $e($def['titulo']) ?></p>

        <form action="/catalogos/guardar" method="POST" class="space-y-5" id="formCatalogo">
            <?= \App\Security\Csrf::field() ?>
            <input type="hidden" name="tipo" value="<?= $e($tipo) ?>">
            <input type="hidden" name="id" id="catalogo-id" value="">

            <?php foreach ($def['campos'] as $col => $campo): ?>
                <div class="space-y-1.5">
                    <?php if ($campo['tipo'] === 'bool'): ?>
                        <label class="flex items-center space-x-3 p-4 bg-eggshell/30 rounded-2xl border border-denim/5 cursor-pointer">
                            <input type="hidden" name="<?= $e($col) ?>" value="0">
                            <input type="checkbox" name="<?= $e($col) ?>" value="1" checked class="w-4 h-4 rounded text-denim">
                            <span class="text-[10px] font-black text-denim/70 uppercase tracking-widest"><?= $e($campo['label']) ?></span>
                        </label>
                    <?php elseif ($campo['tipo'] === 'multiselect'): ?>
                        <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">
                            <?= $e($campo['label']) ?><?= !empty($campo['req']) ? ' *' : '' ?>
                        </label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 bg-eggshell/30 border border-denim/10 rounded-2xl p-3">
                            <?php foreach ($opciones[$col] ?? [] as $op): ?>
                                <label class="flex items-center gap-2 p-2.5 rounded-xl bg-white border border-denim/10 cursor-pointer">
                                    <input type="checkbox" name="<?= $e($col) ?>[]" value="<?= (int) $op['id'] ?>"
                                           class="w-4 h-4 rounded border-denim/30 text-denim focus:ring-cerulean/30">
                                    <span class="text-[10px] font-black text-denim/70 uppercase tracking-widest"><?= $e($op['texto']) ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">
                            <?= $e($campo['label']) ?><?= !empty($campo['req']) ? ' *' : '' ?>
                        </label>
                        <?php if ($campo['tipo'] === 'select'): ?>
                            <select name="<?= $e($col) ?>" <?= !empty($campo['req']) ? 'required' : '' ?>
                                    class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 focus:ring-cerulean/30 outline-none">
                                <option value="">Seleccionar...</option>
                                <?php foreach ($opciones[$col] ?? [] as $op): ?>
                                    <option value="<?= (int) $op['id'] ?>"><?= $e($op['texto']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        <?php else: ?>
                            <input type="text" name="<?= $e($col) ?>" maxlength="<?= (int) $campo['max'] ?>" <?= !empty($campo['req']) ? 'required' : '' ?>
                                   class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 focus:ring-cerulean/30 outline-none">
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>

            <div class="flex justify-end space-x-3 pt-4 border-t border-denim/10 ui-modal-footer">
                <button type="button" onclick="cerrarModalCatalogo()" class="ui-btn ui-btn-secondary">Cancelar</button>
                <button type="submit" class="ui-btn ui-btn-primary">Guardar</button>
            </div>
        </form>
    </div>
</div>

<script>
const CATALOGO_CAMPOS = <?= json_encode(array_keys($def['campos']), JSON_UNESCAPED_UNICODE) ?>;
const CATALOGO_MULTISELECT = <?= json_encode(array_keys(array_filter($def['campos'], static fn($campo) => $campo['tipo'] === 'multiselect')), JSON_UNESCAPED_UNICODE) ?>;

function abrirModalCatalogo(fila) {
    const form = document.getElementById('formCatalogo');
    form.reset();
    document.getElementById('catalogo-id').value = fila ? fila._id : '';
    document.getElementById('modalCatalogoTitulo').textContent = fila ? 'Editar registro' : 'Nuevo registro';

    if (fila) {
        CATALOGO_CAMPOS.forEach((col) => {
            if (CATALOGO_MULTISELECT.includes(col)) {
                const seleccionados = Array.isArray(fila[col]) ? fila[col].map(String) : [];
                form.querySelectorAll('[name="' + col + '[]"]').forEach((campo) => {
                    campo.checked = seleccionados.includes(String(campo.value));
                });
                return;
            }
            const campos = form.querySelectorAll('[name="' + col + '"]');
            campos.forEach((campo) => {
                if (campo.type === 'checkbox') {
                    campo.checked = String(fila[col]) === '1';
                } else if (campo.type !== 'hidden') {
                    campo.value = fila[col] ?? '';
                }
            });
        });
    }
    document.getElementById('modalCatalogo').classList.remove('hidden');
}

function cerrarModalCatalogo() {
    document.getElementById('modalCatalogo').classList.add('hidden');
}

document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.js-eliminar-catalogo').forEach((form) => {
        form.addEventListener('submit', async function (ev) {
            ev.preventDefault();
            const ok = await appConfirm({
                title: 'Eliminar registro',
                text: 'Esta acción no se puede deshacer.',
                confirmText: 'Eliminar'
            });
            if (ok) form.submit();
        });
    });

    const p = new URLSearchParams(window.location.search);
    const volver = '/catalogos?tipo=<?= $e($tipo) ?>';
    if (p.get('success') === '1') appAlert({ icon: 'success', title: 'Catálogo actualizado', text: 'El registro se guardó correctamente.' });
    if (p.get('deleted') === '1') appAlert({ icon: 'success', title: 'Registro eliminado', text: 'El registro fue eliminado.' });
    if (p.get('error')) appAlert({ icon: 'error', title: 'No se pudo completar', text: p.get('error') });
    if (p.has('success') || p.has('deleted') || p.has('error')) window.history.replaceState({}, document.title, volver);
});
</script>