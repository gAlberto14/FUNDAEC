<?php
// Detecta la pestaña activa
$activeTab = $activeTab ?? ($_GET['tab'] ?? 'users');
$modulo = "Administración de Seguridad";
$puedeVerUsuarios = $puedeVerUsuarios ?? false;
$puedeGestionarUsuarios = $puedeGestionarUsuarios ?? false;
$puedeGestionarRoles = $puedeGestionarRoles ?? false;
$modulosPermisos = $modulosPermisos ?? [];
$permisosPorId = $permisosPorId ?? [];

$mensajeError = isset($_GET['error']) && is_string($_GET['error'])
    ? trim($_GET['error'])
    : '';
$mensajeExito = '';
if (isset($_GET['success'])) {
    if ($activeTab === 'roles') {
        $mensajeExito = 'Rol creado correctamente.';
    } elseif ($activeTab === 'permisos') {
        $mensajeExito = 'Permiso creado correctamente.';
    } else {
        $mensajeExito = 'Usuario creado correctamente.';
    }
} elseif (isset($_GET['update'])) {
    if ($activeTab === 'roles') {
        $mensajeExito = 'Rol actualizado correctamente.';
    } elseif ($activeTab === 'permisos') {
        $mensajeExito = 'Permiso actualizado correctamente.';
    } else {
        $mensajeExito = 'Usuario actualizado correctamente.';
    }
} elseif (isset($_GET['estado'])) {
    $mensajeExito = ((string) $_GET['estado'] === '1')
        ? 'Usuario activado correctamente.'
        : 'Usuario desactivado correctamente.';
}
?>

<div class="space-y-8 animate-in fade-in duration-700 pb-10">

    <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6">
        <div>
            <h1 class="text-4xl font-black text-denim tracking-tight"><?= $modulo ?></h1>
            <p class="text-[11px] font-black text-denim/40 uppercase tracking-[0.3em] mt-2">Control de acceso dinámico y roles institucionales</p>
        </div>

        <div class="flex flex-col sm:flex-row items-center gap-4 w-full lg:w-auto">
            <div class="flex flex-wrap bg-white p-2 rounded-[2rem] border border-denim/5 shadow-sm">
                <?php if ($puedeVerUsuarios): ?>
                    <a href="/usuarios?tab=users"
                        class="flex items-center space-x-2 px-6 py-2.5 rounded-[1.5rem] text-[10px] font-black uppercase tracking-widest transition-all <?= $activeTab === 'users' ? 'bg-denim text-white shadow-md' : 'text-denim/40 hover:text-denim' ?>">
                        <i class="fas fa-user-shield mr-2"></i>
                        <span>Personal</span>
                    </a>
                <?php endif; ?>
                <?php if ($puedeGestionarRoles): ?>
                    <a href="/usuarios?tab=roles"
                        class="flex items-center space-x-2 px-6 py-2.5 rounded-[1.5rem] text-[10px] font-black uppercase tracking-widest transition-all <?= $activeTab === 'roles' ? 'bg-denim text-white shadow-md' : 'text-denim/40 hover:text-denim' ?>">
                        <i class="fas fa-shield-alt mr-2"></i>
                        <span>Roles</span>
                    </a>
                    <a href="/usuarios?tab=permisos"
                        class="flex items-center space-x-2 px-6 py-2.5 rounded-[1.5rem] text-[10px] font-black uppercase tracking-widest transition-all <?= $activeTab === 'permisos' ? 'bg-denim text-white shadow-md' : 'text-denim/40 hover:text-denim' ?>">
                        <i class="fas fa-key mr-2"></i>
                        <span>Catálogo</span>
                    </a>
                <?php endif; ?>
            </div>

            <?php
            $botonCrear = null;
            if ($activeTab === 'roles' && $puedeGestionarRoles) {
                $botonCrear = ['function' => 'abrirModalRol()', 'text' => 'Crear Rol'];
            } elseif ($activeTab === 'users' && $puedeGestionarUsuarios) {
                $botonCrear = ['function' => 'abrirModalUsuario()', 'text' => 'Crear Usuario'];
            }
            ?>

            <?php if ($botonCrear !== null): ?>
                <button onclick="<?= $botonCrear['function'] ?>"
                    class="ui-btn ui-btn-primary w-full sm:w-auto">
                    <i class="fas fa-plus"></i>
                    <span><?= $botonCrear['text'] ?></span>
                </button>
            <?php endif; ?>
        </div>
    </div>

    <?php if ($mensajeError !== ''): ?>
        <div class="rounded-2xl border border-red-200 bg-red-50 px-6 py-4 text-sm font-bold text-red-700 flex items-start gap-3" role="alert">
            <i class="fas fa-exclamation-circle mt-0.5"></i>
            <span><?= htmlspecialchars($mensajeError, ENT_QUOTES, 'UTF-8') ?></span>
        </div>
    <?php endif; ?>

    <?php if ($mensajeExito !== ''): ?>
        <div class="rounded-2xl border border-green-200 bg-green-50 px-6 py-4 text-sm font-bold text-green-700 flex items-start gap-3" role="status">
            <i class="fas fa-check-circle mt-0.5"></i>
            <span><?= htmlspecialchars($mensajeExito, ENT_QUOTES, 'UTF-8') ?></span>
        </div>
    <?php endif; ?>

    <?php if ($activeTab === 'users'): ?>
        <div class="ui-card bg-white p-3 pl-6 pr-6 flex items-center justify-between">
            <div class="flex items-center space-x-3 w-full lg:w-1/2">
                <i class="fas fa-search text-denim/30"></i>
                <input type="text" id="local-search" placeholder="Filtrar usuarios por nombre o sede..."
                    class="w-full bg-transparent border-none outline-none text-sm font-bold text-denim placeholder:text-denim/30">
            </div>
            <div class="hidden md:flex items-center border-l border-denim/10 pl-6 h-8">
                <span class="text-[10px] font-black text-denim/30 uppercase tracking-[0.2em]">Registros: <?= count($usuarios) ?></span>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php foreach ($usuarios as $user): ?>
                <div class="ui-card ui-card-hover bg-white p-8 lg:p-10 flex flex-col relative group transition-all hover:-translate-y-1">
                    <div class="flex items-start justify-between">
                        <div class="flex items-center space-x-5">
                            <div class="relative">
                                <div class="w-16 h-16 rounded-[1.5rem] overflow-hidden border-2 border-denim/5">
                                    <img src="https://ui-avatars.com/api/?name=<?= urlencode($user['primer_nombre']) ?>&background=random"
                                        class="w-full h-full object-cover <?= $user['estado'] == 0 ? 'grayscale opacity-70' : '' ?>">
                                </div>
                                <div class="absolute -bottom-1 -right-1 w-6 h-6 rounded-full flex items-center justify-center border-2 border-white shadow-sm <?= $user['estado'] == 1 ? 'bg-keylime text-denim' : 'bg-red-500 text-white' ?>">
                                    <i class="fas <?= $user['estado'] == 1 ? 'fa-check' : 'fa-times' ?> text-[10px]"></i>
                                </div>
                            </div>
                            <div class="space-y-1.5">
                                <h3 class="text-lg font-black text-denim leading-none tracking-tight"><?= $user['primer_nombre'] ?></h3>
                                <div class="inline-flex items-center space-x-1.5 px-3 py-1 rounded-lg text-[9px] font-black uppercase tracking-widest border border-cerulean/20 bg-cerulean/10 text-cerulean">
                                    <span><?= $user['rol_nombre'] ?? 'Sin Rol' ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-eggshell/40 rounded-[2rem] p-6 mt-8 space-y-4 border border-denim/5 flex-1">
                        <div class="flex items-center space-x-3 text-denim/60">
                            <i class="far fa-envelope text-sm w-4 text-center"></i>
                            <span class="text-xs font-bold truncate"><?= $user['correo'] ?></span>
                        </div>
                        <div class="flex items-center space-x-3 text-denim/60">
                            <i class="fas fa-map-marker-alt text-sm w-4 text-center"></i>
                            <span class="text-xs font-bold truncate"><?= $user['sede_nombre'] ?? 'Sede Principal' ?></span>
                        </div>
                    </div>
                    <?php if ($puedeGestionarUsuarios): ?>
                    <div class="flex items-center space-x-3 mt-6">
                        <button type="button"
                            onclick='abrirModalEditarUsuario(<?= json_encode([
                                'cedula' => (int) $user['usuario_cedula'],
                                'primer_nombre' => $user['primer_nombre'],
                                'segundo_nombre' => $user['segundo_nombre'],
                                'primer_apellido' => $user['primer_apellido'],
                                'segundo_apellido' => $user['segundo_apellido'],
                                'correo' => $user['correo'],
                                'rol' => (int) $user['rol'],
                                'sede' => (int) $user['sede'],
                                'nombre_usuario' => $user['nombre_usuario'] ?? '',
                            ], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) ?>)'
                            class="w-12 h-12 shrink-0 rounded-2xl bg-cerulean/10 text-cerulean border border-cerulean/20 flex items-center justify-center hover:bg-cerulean hover:text-white transition-all"
                            title="Editar usuario">
                            <i class="fas fa-pen"></i>
                        </button>
                        <form action="/usuarios/cambiarEstado" method="POST" class="flex-1">
                            <?= \App\Security\Csrf::field() ?>
                            <input type="hidden" name="cedula" value="<?= $user['usuario_cedula'] ?>">
                            <input type="hidden" name="estado" value="<?= $user['estado'] ?>">
                            <button type="submit"
                                class="w-full py-3.5 <?= $user['estado'] == 1 ? 'bg-red-50 text-red-700 hover:bg-red-600 hover:text-white' : 'bg-green-50 text-green-800 hover:bg-green-700 hover:text-white' ?> rounded-2xl text-[10px] font-black uppercase tracking-widest transition-all">
                                <?= $user['estado'] == 1 ? 'Desactivar' : 'Reactivar' ?>
                            </button>
                        </form>
                    </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>

    <?php elseif ($activeTab === 'roles'): ?>
        <div class="ui-card bg-white overflow-hidden p-8 lg:p-12 animate-in slide-in-from-bottom-4 duration-500">
            <div class="flex items-center space-x-4 mb-8 border-b border-denim/5 pb-6">
                <div class="w-12 h-12 rounded-2xl bg-cerulean/10 flex items-center justify-center text-cerulean border border-cerulean/20">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <div>
                    <h3 class="font-black text-denim uppercase tracking-widest text-sm">Matriz de Privilegios</h3>
                    <p class="text-[10px] font-bold text-denim/40 mt-1">Configuración de niveles de acceso</p>
                </div>
            </div>
            <table class="w-full text-left">
                <thead>
                    <tr>
                        <th scope="col" class="px-6 py-4 text-[9px] uppercase font-black text-denim/40 tracking-[0.2em] border-b border-denim/5">Rol</th>
                        <th scope="col" class="px-6 py-4 text-[9px] uppercase font-black text-denim/40 tracking-[0.2em] border-b border-denim/5">Permisos</th>
                        <th scope="col" class="px-6 py-4 text-center text-[9px] uppercase font-black text-denim/40 tracking-[0.2em] border-b border-denim/5">Editar</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-denim/5">
                    <?php foreach ($roles as $r): ?>
                        <tr class="hover:bg-eggshell/30 transition-all">
                            <td class="px-6 py-6 text-sm font-black uppercase"><?= $r['rol_nombre'] ?></td>
                            <td class="px-6 py-6 text-xs text-denim/60">
                                <?php
                                $esAdminRol = mb_strtoupper(trim((string) $r['rol_nombre']), 'UTF-8') === 'ADMINISTRADOR';
                                $permisosArray = array_filter(explode(',', (string) ($r['permisos_ids'] ?? '')), static fn ($id) => trim($id) !== '');
                                $nombresPermisos = [];
                                foreach ($permisosArray as $pid) {
                                    $permiso = $permisosPorId[(int) trim($pid)] ?? null;
                                    if ($permiso) {
                                        $nombresPermisos[] = $permiso['nombre_permiso'];
                                    }
                                }

                                if ($esAdminRol) {
                                    echo '<div class="flex flex-wrap gap-1.5 items-center">';
                                    echo '<span class="inline-block px-2.5 py-1 bg-denim text-white text-[9px] font-black uppercase tracking-wide rounded-lg">Todos los permisos</span>';
                                    echo '<span class="text-[9px] font-bold text-denim/50">(' . count($permisosPorId) . ')</span>';
                                    echo '</div>';
                                } elseif (!empty($nombresPermisos)) {
                                    echo '<div class="flex flex-wrap gap-1.5 items-center">';
                                    for ($i = 0; $i < min(2, count($nombresPermisos)); $i++) {
                                        echo '<span class="inline-block px-2.5 py-1 bg-cerulean/10 text-cerulean text-[9px] font-bold uppercase tracking-wide rounded-lg border border-cerulean/20">' . htmlspecialchars($nombresPermisos[$i]) . '</span>';
                                    }
                                    if (count($nombresPermisos) > 2) {
                                        echo '<span class="text-[9px] font-bold text-denim/50">+' . (count($nombresPermisos) - 2) . ' más</span>';
                                    }
                                    echo '</div>';
                                } else {
                                    echo '<span class="text-xs text-denim/40 italic">Sin permisos</span>';
                                }
                                ?>
                            </td>
                            <td class="px-6 py-6 text-center">
                                <button onclick='abrirModalEditarRol(<?= json_encode($r["rol_id"]) ?>, <?= json_encode($r["rol_nombre"]) ?>, <?= json_encode($r["permisos_ids"] ?? "") ?>, <?= json_encode($r["notificaciones_ids"] ?? "") ?>)'
                                    class="w-8 h-8 rounded-full bg-eggshell border border-denim/10 flex items-center justify-center hover:text-cerulean transition-all mx-auto">
                                    <i class="fas fa-edit"></i>
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php elseif ($activeTab === 'permisos'): ?>

        <div class="ui-card bg-white overflow-hidden p-8 lg:p-12 animate-in slide-in-from-bottom-4 duration-500">
            <div class="flex items-center space-x-4 mb-8 border-b border-denim/5 pb-6">
                <div class="w-12 h-12 rounded-2xl bg-cerulean/10 flex items-center justify-center text-cerulean border border-cerulean/20">
                    <i class="fas fa-key"></i>
                </div>
                <div>
                    <h3 class="font-black text-denim uppercase tracking-widest text-sm">Catálogo de Permisos</h3>
                    <p class="text-[10px] font-bold text-denim/40 mt-1">Permisos granulares disponibles para asignar a los roles (<?= count($listaPermisos) ?>)</p>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr>
                            <th scope="col" class="px-4 py-3 text-[9px] uppercase font-black text-denim/40 tracking-[0.2em] border-b border-denim/5">Módulo</th>
                            <th scope="col" class="px-4 py-3 text-[9px] uppercase font-black text-denim/40 tracking-[0.2em] border-b border-denim/5">Acción</th>
                            <th scope="col" class="px-4 py-3 text-[9px] uppercase font-black text-denim/40 tracking-[0.2em] border-b border-denim/5">Clave</th>
                            <th scope="col" class="px-4 py-3 text-[9px] uppercase font-black text-denim/40 tracking-[0.2em] border-b border-denim/5">Nombre</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-denim/5">
                        <?php foreach ($listaPermisos as $lp): ?>
                            <tr class="hover:bg-eggshell/30 transition-all">
                                <td class="px-4 py-3 text-[10px] font-black uppercase tracking-wider text-denim/70"><?= htmlspecialchars((string) $lp['modulo']) ?></td>
                                <td class="px-4 py-3">
                                    <span class="inline-block px-2 py-0.5 rounded-md border border-denim/10 bg-eggshell text-[9px] font-black uppercase tracking-wider text-denim/60">
                                        <?= htmlspecialchars((string) $lp['accion']) ?>
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-[10px] font-mono font-bold text-cerulean"><?= htmlspecialchars((string) $lp['clave']) ?></td>
                                <td class="px-4 py-3 text-xs font-bold text-denim"><?= htmlspecialchars((string) $lp['nombre_permiso']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/Modals/ModalUsuario.php'; ?>
<?php include __DIR__ . '/Modals/ModalEditarUsuario.php'; ?>
<?php include __DIR__ . '/Modals/ModalRol.php'; ?>
<?php include __DIR__ . '/Modals/ModalEditarRol.php'; ?>

<script>
    function abrirModalUsuario() {
        const errorBox = document.getElementById('modalNuevoUsuarioError');
        if (errorBox) {
            errorBox.textContent = '';
            errorBox.classList.add('hidden');
        }
        document.getElementById('modalNuevoUsuario').classList.remove('hidden');
    }

    function cerrarModalUsuario() {
        document.getElementById('modalNuevoUsuario').classList.add('hidden');
    }

    function abrirModalEditarUsuario(data) {
        const modal = document.getElementById('modalEditarUsuario');
        if (!modal || !data) return;

        const errorBox = document.getElementById('modalEditarUsuarioError');
        if (errorBox) {
            errorBox.textContent = '';
            errorBox.classList.add('hidden');
        }

        document.getElementById('edit_usuario_cedula').value = data.cedula ?? '';
        document.getElementById('edit_primer_nombre').value = data.primer_nombre ?? '';
        document.getElementById('edit_segundo_nombre').value = data.segundo_nombre ?? '';
        document.getElementById('edit_primer_apellido').value = data.primer_apellido ?? '';
        document.getElementById('edit_segundo_apellido').value = data.segundo_apellido ?? '';
        document.getElementById('edit_correo').value = data.correo ?? '';
        document.getElementById('edit_nombre_usuario').value = data.nombre_usuario ?? '';
        document.getElementById('edit_rol').value = data.rol ?? '';
        document.getElementById('edit_sede').value = data.sede ?? '';
        document.getElementById('edit_password').value = '';

        modal.classList.remove('hidden');
    }

    function cerrarModalEditarUsuario() {
        document.getElementById('modalEditarUsuario').classList.add('hidden');
    }

    function abrirModalRol() {
        const errorBox = document.getElementById('modalNuevoRolError');
        if (errorBox) {
            errorBox.textContent = '';
            errorBox.classList.add('hidden');
        }
        document.getElementById('modalNuevoRol').classList.remove('hidden');
    }

    function cerrarModalRol() {
        document.getElementById('modalNuevoRol').classList.add('hidden');
    }

    function actualizarDependenciasPermisos(checkbox) {
        if (!checkbox || checkbox.disabled) return;
        const modal = checkbox.closest('.ui-modal');
        if (!modal) return;

        const clave = checkbox.dataset.permisoClave || '';
        const esVer = checkbox.dataset.permisoAccion === 'ver';

        if (checkbox.checked && !esVer) {
            const requeridas = (checkbox.dataset.requiereVer || '').split(',').map(s => s.trim()).filter(Boolean);
            requeridas.forEach((claveRequerida) => {
                const requerido = modal.querySelector(`input[name="permisos[]"][data-permiso-clave="${claveRequerida}"]`);
                if (requerido && !requerido.disabled) {
                    requerido.checked = true;
                }
            });
        } else if (!checkbox.checked && esVer) {
            modal.querySelectorAll('input[name="permisos[]"][data-requiere-ver]').forEach((accion) => {
                if (accion.disabled) return;
                const requeridas = (accion.dataset.requiereVer || '').split(',').map(s => s.trim()).filter(Boolean);
                if (requeridas.includes(clave)) {
                    accion.checked = false;
                }
            });
        }
    }

    function seleccionarPermisosModulo(boton, marcar) {
        const seccion = boton.closest('[data-modulo-permisos]');
        if (!seccion) return;
        const checks = Array.from(seccion.querySelectorAll('input[name="permisos[]"]'));
        if (marcar === true) {
            checks.forEach((check) => {
                if (check.disabled) return;
                check.checked = true;
                actualizarDependenciasPermisos(check);
            });
        } else {
            checks.forEach((check) => {
                if (check.disabled) return;
                check.checked = false;
            });
            // Al quitar "Ver" u otras acciones, limpiar acciones dependientes de otros modulos.
            const modal = seccion.closest('.ui-modal');
            if (modal) {
                const verQuitados = new Set(checks.filter(c => !c.checked).map(c => c.dataset.permisoClave));
                modal.querySelectorAll('input[name="permisos[]"][data-requiere-ver]').forEach((accion) => {
                    if (accion.disabled || !accion.checked) return;
                    const requeridas = (accion.dataset.requiereVer || '').split(',').map(s => s.trim()).filter(Boolean);
                    if (requeridas.some(c => verQuitados.has(c))) {
                        accion.checked = false;
                    }
                });
            }
        }
    }

    document.addEventListener('change', function (event) {
        const checkbox = event.target instanceof HTMLInputElement
            ? event.target.closest('input[name="permisos[]"]')
            : null;
        if (!checkbox) return;
        actualizarDependenciasPermisos(checkbox);
    });

    function abrirModalEditarRol(id, nombre, permisosIdsString, notifIdsString) {
        const modal = document.getElementById('modalEditarRol');
        const inputId = document.getElementById('edit_rol_id');
        const inputNombre = document.getElementById('edit_rol_nombre');

        if (!modal || !inputId || !inputNombre) return;

        const errorBox = document.getElementById('modalEditarRolError');
        if (errorBox) {
            errorBox.textContent = '';
            errorBox.classList.add('hidden');
        }

        inputId.value = id;
        inputNombre.value = nombre;

        const esAdmin = String(nombre || '').trim().toUpperCase() === 'ADMINISTRADOR';

        // Limpiar todos los checks
        const checks = modal.querySelectorAll('.check-permiso');
        checks.forEach(c => {
            c.checked = esAdmin;
            c.disabled = esAdmin;
        });

        // Si el string no está vacío, marcar los que coincidan
        if (!esAdmin && permisosIdsString && permisosIdsString.trim() !== "") {
            const permisosArray = permisosIdsString.split(',');

            permisosArray.forEach(pId => {
                const checkbox = modal.querySelector(`.check-permiso[value="${pId.trim()}"]`);
                if (checkbox) checkbox.checked = true;
            });
        }
        
        modal.querySelectorAll('.check-notif').forEach(c => c.checked = false);
        (notifIdsString || '').split(',').filter(Boolean).forEach(n => {
            const cb = modal.querySelector(`.check-notif[value="${n.trim()}"]`);
            if (cb) cb.checked = true;
        });
        
        modal.classList.remove('hidden');
    }

    function cerrarModalEditarRol() {
        document.getElementById('modalEditarRol').classList.add('hidden');
    }
    function abrirModalPermiso() {
        const errorBox = document.getElementById('modalNuevoPermisoError');
        if (errorBox) {
            errorBox.textContent = '';
            errorBox.classList.add('hidden');
        }
        document.getElementById('modalNuevoPermiso').classList.remove('hidden');
    }

    function cerrarModalPermiso() {
        document.getElementById('modalNuevoPermiso').classList.add('hidden');
    }

    function abrirModalEditarPermiso(id, nombre) {
        const modal = document.getElementById('modalEditarPermiso');
        const inputId = document.getElementById('edit_permiso_id');
        const inputNombre = document.getElementById('edit_permiso_nombre');

        if (!modal || !inputId || !inputNombre) return;

        const errorBox = document.getElementById('modalEditarPermisoError');
        if (errorBox) {
            errorBox.textContent = '';
            errorBox.classList.add('hidden');
        }

        inputId.value = id;
        inputNombre.value = nombre;

        modal.classList.remove('hidden');
    }
    
    function cerrarModalEditarPermiso() {
        document.getElementById('modalEditarPermiso').classList.add('hidden');
    }

    function configurarFormularioAjax(formId, errorId) {
        const form = document.getElementById(formId);
        if (!form) return;

        const errorBox = document.getElementById(errorId);

        form.addEventListener('submit', async function (event) {
            event.preventDefault();

            if (errorBox) {
                errorBox.textContent = '';
                errorBox.classList.add('hidden');
            }
            if (typeof window.uiLimpiarErroresFormulario === 'function') {
                window.uiLimpiarErroresFormulario(form);
            }

            const submitButton = form.querySelector('button[type="submit"]');
            const contenidoOriginal = submitButton ? submitButton.innerHTML : '';

            if (submitButton) {
                submitButton.disabled = true;
                submitButton.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Guardando...';
            }

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    body: new FormData(form),
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                    },
                });

                const data = await response.json().catch(() => ({}));

                if (response.ok && data.success) {
                    window.location.href = data.redirect || '/usuarios?success=1';
                    return;
                }

                const mensaje = data.message || 'No fue posible guardar los cambios. Intente de nuevo.';

                if (typeof window.uiMarcarErrorServidor === 'function') {
                    window.uiMarcarErrorServidor(form, mensaje);
                }
                if (errorBox) {
                    errorBox.textContent = mensaje;
                    errorBox.classList.remove('hidden');
                    errorBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                } else if (typeof window.appAlert === 'function') {
                    window.appAlert({ title: 'No fue posible guardar', text: mensaje, icon: 'error' });
                }
            } catch (error) {
                const mensaje = 'No fue posible conectar con el servidor. Intente de nuevo.';

                if (errorBox) {
                    errorBox.textContent = mensaje;
                    errorBox.classList.remove('hidden');
                } else if (typeof window.appAlert === 'function') {
                    window.appAlert({ title: 'Error de conexión', text: mensaje, icon: 'error' });
                }
            } finally {
                if (submitButton) {
                    submitButton.disabled = false;
                    submitButton.innerHTML = contenidoOriginal;
                }
            }
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        configurarFormularioAjax('formNuevoUsuario', 'modalNuevoUsuarioError');
        configurarFormularioAjax('formEditarUsuario', 'modalEditarUsuarioError');
        configurarFormularioAjax('formNuevoRol', 'modalNuevoRolError');
        configurarFormularioAjax('formEditarRol', 'modalEditarRolError');
        configurarFormularioAjax('formNuevoPermiso', 'modalNuevoPermisoError');
        configurarFormularioAjax('formEditarPermiso', 'modalEditarPermisoError');

        const localSearch = document.getElementById('local-search');
        if (localSearch) {
            localSearch.addEventListener('input', (e) => {
                const term = e.target.value.toLowerCase();
                document.querySelectorAll('.grid > div').forEach(card => {
                    const name = card.querySelector('h3').textContent.toLowerCase();
                    card.style.display = name.includes(term) ? 'flex' : 'none';
                });
            });
        }
    });
</script>