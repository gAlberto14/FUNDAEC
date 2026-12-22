<?php
$modulo = "Software & Licencias";
$puedeCrearLicencia = \App\Security\Permisos::puede('inventario_digital.crear', (string) ($_SESSION['user_role'] ?? ''));
?>

<div class="space-y-8 animate-in fade-in duration-700 pb-10">
    
    <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6">
        <div>
            <h1 class="text-4xl font-black text-denim tracking-tight"><?= $modulo ?></h1>
            <p class="text-[11px] font-black text-denim/40 uppercase tracking-[0.3em] mt-2">Suscripciones, asignaciones y vencimientos SaaS</p>
        </div>
        
        <?php if ($puedeCrearLicencia): ?>
            <button onclick="abrirModalActivoDigital()"
                    class="flex items-center space-x-2 px-8 py-4 bg-denim text-white rounded-[2rem] font-black text-[10px] uppercase tracking-widest shadow-xl hover:scale-[1.02] active:scale-95 transition-all">
                <i class="fas fa-plus"></i>
                <span>Nueva Licencia</span>
            </button>
        <?php endif; ?>
    </div>

    <div class="bg-white rounded-[3.5rem] border border-denim/5 shadow-2xl overflow-hidden p-8 lg:p-12">
        <div class="flex items-center space-x-4 mb-8 border-b border-denim/5 pb-6">
            <div class="w-12 h-12 rounded-2xl bg-cerulean/10 flex items-center justify-center text-cerulean border border-cerulean/20">
                <i class="fas fa-key"></i>
            </div>
            <div>
                <h3 class="font-black text-denim uppercase tracking-widest text-sm">Inventario Digital</h3>
                <p class="text-[10px] font-bold text-denim/40 mt-1">Activos intangibles de la institución</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr>
                        <th scope="col" class="px-6 py-4 text-[9px] uppercase font-black text-denim/40 tracking-[0.2em] border-b border-denim/5">Software / Servicio</th>
                        <th scope="col" class="px-6 py-4 text-[9px] uppercase font-black text-denim/40 tracking-[0.2em] border-b border-denim/5">Límite de Equipos</th>
                        <th scope="col" class="px-6 py-4 text-[9px] uppercase font-black text-denim/40 tracking-[0.2em] border-b border-denim/5">Vencimiento</th>
                        <th scope="col" class="px-6 py-4 text-[9px] uppercase font-black text-denim/40 tracking-[0.2em] border-b border-denim/5">Estado</th>
                        <th scope="col" class="px-6 py-4 text-center text-[9px] uppercase font-black text-denim/40 tracking-[0.2em] border-b border-denim/5">Acción</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-denim/5">
                    <?php foreach ($inventarioDigital as $digital): ?>
                        <?php
                        // Validar límite de equipos
                        $limiteTexto = ($digital['limite_equipos'] == 0 || $digital['limite_equipos'] === null) 
                            ? 'Sin Límite' 
                            : $digital['limite_equipos'] . ' Equipos';

                        // Validar y calcular estado por fecha de vencimiento
                        if (empty($digital['fecha_vencimiento']) || $digital['fecha_vencimiento'] === null) {
                            // Sin fecha de vencimiento - usar estado de BD
                            $fechaTexto = 'No Aplica';
                            if ($digital['estado'] == 1) {
                                $estadoTexto = 'Activa';
                                $estadoClass = 'bg-green-50 text-green-700 border-green-100';
                            } else {
                                $estadoTexto = 'Vencido';
                                $estadoClass = 'bg-red-50 text-red-700 border-red-100';
                            }
                        } else {
                            // Con fecha de vencimiento - calcular estado dinámico
                            $fechaTexto = date('d M Y', strtotime($digital['fecha_vencimiento']));
                            
                            $hoy = new DateTime();
                            $fechaVenc = new DateTime($digital['fecha_vencimiento']);
                            $diferenciaDias = $hoy->diff($fechaVenc)->days;
                            $esFuturo = $fechaVenc > $hoy;

                            if (!$esFuturo) {
                                $estadoTexto = 'Vencido';
                                $estadoClass = 'bg-red-50 text-red-700 border-red-100';
                            } elseif ($diferenciaDias <= 30 && $esFuturo) {
                                $estadoTexto = 'Por Vencer';
                                $estadoClass = 'bg-yellow-50 text-yellow-700 border-yellow-100';
                            } else {
                                $estadoTexto = 'Activa';
                                $estadoClass = 'bg-green-50 text-green-700 border-green-100';
                            }
                        }
                        ?>
                    <tr class="hover:bg-eggshell/30 transition-all group">
                        <td class="px-6 py-6">
                            <div class="flex items-center space-x-4">
                                <div class="w-10 h-10 rounded-xl bg-denim/5 flex items-center justify-center text-denim/40">
                                    <i class="fas fa-desktop"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-black text-denim"><?= $digital['nombre_act_digital'] ?></p>
                                    <p class="text-[9px] font-bold text-denim/40 uppercase tracking-widest mt-1"><?= $digital['tipo_servicio_nombre'] ?></p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-6 text-xs font-mono font-bold text-denim/70 bg-eggshell/20 rounded-lg">
                            <?= $limiteTexto ?>
                        </td>
                        <td class="px-6 py-6 text-sm font-black text-denim">
                            <?= $fechaTexto ?>
                        </td>
                        <td class="px-6 py-6">
                            <span class="px-4 py-1.5 rounded-xl text-[9px] uppercase font-black tracking-widest border shadow-sm <?= $estadoClass ?>">
                                <?= $estadoTexto ?>
                            </span>
                        </td>
                        <td class="px-6 py-6 text-center">
                            <button type="button" aria-label="Acciones de la licencia" title="Acciones de la licencia" class="p-2 rounded-xl text-denim/30 hover:bg-white hover:text-cerulean hover:shadow-sm transition-all">
                                <i class="fas fa-ellipsis-h" aria-hidden="true"></i>
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/Modals/ModalNuevoActivoDigital.php'; ?>

<script>
function abrirModalActivoDigital() {
    const errorBox = document.getElementById('modalNuevoActivoDigitalError');
    if (errorBox) {
        errorBox.textContent = '';
        errorBox.classList.add('hidden');
    }
    document.getElementById('modalNuevoActivoDigital').classList.remove('hidden');
}

function cerrarModalActivoDigital() {
    document.getElementById('modalNuevoActivoDigital').classList.add('hidden');
}

document.addEventListener('DOMContentLoaded', function() {
    const params = new URLSearchParams(window.location.search);

    if (params.get('success') === '1') {
        appAlert({
            icon: 'success',
            title: 'Licencia registrada',
            text: 'El activo digital se registró correctamente.'
        });
        window.history.replaceState({}, document.title, '/inventario/digital');
    }

    if (params.get('error')) {
        appAlert({
            icon: 'error',
            title: 'No fue posible guardar',
            text: params.get('error')
        });
        window.history.replaceState({}, document.title, '/inventario/digital');
    }

    const form = document.getElementById('formNuevoActivoDigital');
    if (!form) return;

    const errorBox = document.getElementById('modalNuevoActivoDigitalError');

    form.addEventListener('submit', async function(event) {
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
                window.location.href = data.redirect || '/inventario/digital?success=1';
                return;
            }

            const mensaje = data.message || 'No fue posible guardar la licencia. Intente de nuevo.';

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
});
</script>