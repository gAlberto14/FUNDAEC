<?php
/**
 * Matriz reutilizable de permisos agrupados por modulo.
 * Requiere: $modulosPermisos y $claseCheckPermiso (opcional).
 */
$claseCheckPermiso = $claseCheckPermiso ?? '';
$dependenciasVer = \App\Security\Permisos::dependenciasVer();
if (empty($modulosPermisos)) {
    echo '<p class="text-xs font-bold text-denim/50">No hay permisos activos en el catálogo.</p>';
    return;
}
?>
<p class="text-[10px] font-bold text-denim/60 leading-relaxed bg-sky-50 border border-sky-200 rounded-xl px-4 py-3">
    <i class="fas fa-circle-info mr-1.5 text-cerulean"></i>
    Al marcar una acción de un módulo se activa automáticamente su permiso <strong>Ver</strong>.
    Si desmarcas <strong>Ver</strong>, se desmarcan las acciones que dependen de él.
</p>
<div class="space-y-4">
    <?php foreach ($modulosPermisos as $modulo => $permisosModulo): ?>
        <section class="rounded-2xl border border-denim/10 bg-eggshell/20 p-4 space-y-3" data-modulo-permisos>
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h4 class="text-[11px] font-black text-denim uppercase tracking-widest"><?= htmlspecialchars((string) $modulo) ?></h4>
                <div class="flex items-center gap-1.5">
                    <button type="button" onclick="seleccionarPermisosModulo(this, true)"
                            class="px-2.5 py-1 rounded-lg bg-white border border-denim/10 text-[9px] font-black uppercase tracking-wider text-denim/60 hover:text-denim hover:border-cerulean/40 transition-all">
                        Todos
                    </button>
                    <button type="button" onclick="seleccionarPermisosModulo(this, false)"
                            class="px-2.5 py-1 rounded-lg bg-white border border-denim/10 text-[9px] font-black uppercase tracking-wider text-denim/60 hover:text-denim hover:border-cerulean/40 transition-all">
                        Ninguno
                    </button>
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                <?php foreach ($permisosModulo as $permiso): ?>
                    <label class="flex items-start gap-2.5 rounded-xl bg-white border border-denim/10 px-3 py-2.5 cursor-pointer hover:border-cerulean/40 transition-all"
                           title="<?= htmlspecialchars((string) $permiso['clave'], ENT_QUOTES, 'UTF-8') ?>">
                        <?php
                        $clavePermiso = (string) $permiso['clave'];
                        $requiereVer = implode(',', $dependenciasVer[$clavePermiso] ?? []);
                        ?>
                        <input type="checkbox"
                               name="permisos[]"
                               value="<?= (int) $permiso['id'] ?>"
                               data-permiso-clave="<?= htmlspecialchars($clavePermiso, ENT_QUOTES, 'UTF-8') ?>"
                               data-permiso-accion="<?= htmlspecialchars((string) $permiso['accion'], ENT_QUOTES, 'UTF-8') ?>"
                               <?php if ($requiereVer !== ''): ?>data-requiere-ver="<?= htmlspecialchars($requiereVer, ENT_QUOTES, 'UTF-8') ?>"<?php endif; ?>
                               class="<?= htmlspecialchars($claseCheckPermiso, ENT_QUOTES, 'UTF-8') ?> mt-0.5 w-4 h-4 rounded border-denim/30 text-denim focus:ring-cerulean/30 shrink-0">
                        <span class="min-w-0">
                            <span class="block text-[10px] font-black text-denim leading-snug"><?= htmlspecialchars((string) $permiso['nombre_permiso']) ?></span>
                            <span class="block text-[9px] font-mono text-denim/45 truncate"><?= htmlspecialchars((string) $permiso['clave']) ?></span>
                        </span>
                    </label>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endforeach; ?>
</div>
