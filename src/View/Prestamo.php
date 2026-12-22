<?php
$modulo = "Préstamos y Movimientos";
$puedeCrearPrestamo = \App\Security\Permisos::puede('prestamos.crear', (string) ($_SESSION['user_role'] ?? ''));
$puedeFinalizarPrestamo = \App\Security\Permisos::puede('prestamos.finalizar', (string) ($_SESSION['user_role'] ?? ''));

// Función para determinar clase de estado
function getEstadoPrestamoClass($estado, $diasRestantes = null) {
    if ($estado === 'vencido' || ($diasRestantes !== null && $diasRestantes < 0)) {
        return 'bg-red-100 text-red-800';
    }
    return 'bg-keylime/20 text-denim';
}

// Función para formatear estado
function getEstadoTexto($estado, $diasRestantes = null) {
    if ($estado === 'vencido' || ($diasRestantes !== null && $diasRestantes < 0)) {
        return 'Vencido';
    }
    return 'En Uso';
}
?>

<div class="space-y-6 animate-in fade-in duration-700">
    
    <!-- Header Section -->
    <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6">
        <div>
            <h1 class="text-3xl font-black text-denim tracking-tight"><?= $modulo ?></h1>
            <p class="text-sm font-bold text-denim/90 uppercase tracking-widest mt-1">Gestión de flujo y asignación de activos</p>
        </div>
        
        <div class="flex items-center space-x-3">
            <?php if ($puedeCrearPrestamo): ?>
                <button onclick="abrirModalPrestamo()"
                    class="flex items-center space-x-2 px-6 py-3.5 bg-denim text-white rounded-xl font-black text-[10px] uppercase tracking-widest hover:brightness-110 transition-all shadow-xl">
                    <i class="fas fa-arrow-right-arrow-left"></i>
                    <span>Registrar Salida</span>
                </button>
            <?php endif; ?>
        </div>
    </div>

    <!-- Tabs -->
    <div class="flex bg-white p-1.5 rounded-xl border border-denim/20 w-fit">
        <button onclick="cambiarTab('activos')" id="tab-activos"
            class="px-8 py-2.5 rounded-lg text-[10px] font-black uppercase tracking-widest transition-all bg-denim text-white">
            Préstamos Activos
        </button>
        <button onclick="cambiarTab('historial')" id="tab-historial"
            class="px-8 py-2.5 rounded-lg text-[10px] font-black uppercase tracking-widest transition-all text-denim/60 hover:text-denim">
            Bitácora Histórica
        </button>
    </div>

    <!-- Tabla Préstamos Activos -->
    <div id="content-activos" class="bg-white rounded-2xl border border-denim/20 shadow-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-eggshell/60 border-b border-denim/10">
                    <tr>
                        <th scope="col" class="px-6 py-4 text-[10px] uppercase font-black text-denim tracking-widest">Activo Asignado</th>
                        <th scope="col" class="px-6 py-4 text-[10px] uppercase font-black text-denim tracking-widest">Responsable</th>
                        <th scope="col" class="px-6 py-4 text-[10px] uppercase font-black text-denim tracking-widest">Temporalidad</th>
                        <th scope="col" class="px-6 py-4 text-[10px] uppercase font-black text-denim tracking-widest">Estado</th>
                        <th scope="col" class="px-6 py-4 text-center text-[10px] uppercase font-black text-denim tracking-widest">Gestión</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-denim/10">
                    <?php foreach ($prestamosActivos as $prestamo): ?>
                        <?php
                        $fechaInicio = new DateTime($prestamo['fecha_inicio']);
                        $fechaFin = new DateTime($prestamo['fecha_fin']);
                        $hoy = new DateTime();
                        $esVencido = $hoy > $fechaFin;
                        ?>
                    <tr class="hover:bg-eggshell/20 transition-colors text-denim">
                        <td class="px-6 py-5">
                            <div class="flex items-center space-x-3">
                                <i class="fas fa-box text-cerulean"></i>
                                <div>
                                    <p class="text-sm font-black"><?= htmlspecialchars($prestamo['nombre_activo']) ?></p>
                                    <p class="text-[9px] font-bold text-denim/60 uppercase"><?= htmlspecialchars($prestamo['codigo']) ?></p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-5">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-user text-denim/40 text-xs"></i>
                                <span class="text-xs font-bold"><?= htmlspecialchars($prestamo['responsable']) ?></span>
                            </div>
                        </td>
                        <td class="px-6 py-5">
                            <div class="space-y-1">
                                <p class="text-[10px] font-bold text-denim/60">Salida: <?= $fechaInicio->format('d M') ?></p>
                                <p class="text-[10px] font-black <?= $esVencido ? 'text-red-600' : 'text-denim/90' ?>">
                                    Retorno: <?= $fechaFin->format('d M') ?>
                                </p>
                            </div>
                        </td>
                        <td class="px-6 py-5">
                            <span class="px-3 py-1 rounded-lg text-[9px] font-black uppercase tracking-widest <?= getEstadoPrestamoClass($prestamo['estado_calculado'], $prestamo['dias_restantes']) ?>">
                                <?= getEstadoTexto($prestamo['estado_calculado'], $prestamo['dias_restantes']) ?>
                            </span>
                        </td>
                        <td class="px-6 py-5 text-center">
                            <?php if ($puedeFinalizarPrestamo): ?>
                                <form action="/prestamos/finalizar" method="POST" style="display: inline;" class="js-form-finalizar-prestamo">
                                    <?= \App\Security\Csrf::field() ?>
                                    <input type="hidden" name="id_prestamo" value="<?= $prestamo['id_prestamo'] ?>">
                                    <button type="submit"
                                        class="px-4 py-2 bg-denim text-white rounded-lg text-[9px] font-black uppercase tracking-widest hover:bg-cerulean transition-all">
                                        Finalizar
                                    </button>
                                </form>
                            <?php else: ?>
                                <span class="text-[10px] font-bold text-denim/35 uppercase">Solo lectura</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Tabla Historial -->
    <div id="content-historial" class="hidden bg-white rounded-2xl border border-denim/20 shadow-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-eggshell/60 border-b border-denim/10">
                    <tr>
                        <th scope="col" class="px-6 py-4 text-[10px] uppercase font-black text-denim tracking-widest">Activo</th>
                        <th scope="col" class="px-6 py-4 text-[10px] uppercase font-black text-denim tracking-widest">Responsable</th>
                        <th scope="col" class="px-6 py-4 text-[10px] uppercase font-black text-denim tracking-widest">Periodo</th>
                        <th scope="col" class="px-6 py-4 text-[10px] uppercase font-black text-denim tracking-widest">Estado</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-denim/10">
                    <?php foreach ($prestamosHistorial as $hist): ?>
                        <?php
                        $fechaInicio = new DateTime($hist['fecha_inicio']);
                        $fechaFin = new DateTime($hist['fecha_fin']);
                        ?>
                    <tr class="hover:bg-eggshell/20 transition-colors text-denim/70">
                        <td class="px-6 py-5">
                            <div class="flex items-center space-x-3">
                                <i class="fas fa-box text-denim/40"></i>
                                <div>
                                    <p class="text-sm font-black"><?= htmlspecialchars($hist['nombre_activo']) ?></p>
                                    <p class="text-[9px] font-bold text-denim/40 uppercase"><?= htmlspecialchars($hist['codigo']) ?></p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-5">
                            <span class="text-xs font-bold"><?= htmlspecialchars($hist['responsable']) ?></span>
                        </td>
                        <td class="px-6 py-5">
                            <p class="text-[10px] font-bold"><?= $fechaInicio->format('d M Y') ?> - <?= $fechaFin->format('d M Y') ?></p>
                        </td>
                        <td class="px-6 py-5">
                            <span class="px-3 py-1 rounded-lg text-[9px] font-black uppercase tracking-widest bg-blue-50 text-blue-700">
                                Finalizado
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/Modals/ModalPrestamo.php'; ?>

<script>
function abrirModalPrestamo() {
    document.getElementById('modalNuevoPrestamo').classList.remove('hidden');
}

function cerrarModalPrestamo() {
    document.getElementById('modalNuevoPrestamo').classList.add('hidden');
}

function cambiarTab(tab) {
    const tabActivos = document.getElementById('tab-activos');
    const tabHistorial = document.getElementById('tab-historial');
    const contentActivos = document.getElementById('content-activos');
    const contentHistorial = document.getElementById('content-historial');
    
    if (tab === 'activos') {
        tabActivos.classList.add('bg-denim', 'text-white');
        tabActivos.classList.remove('text-denim/60');
        tabHistorial.classList.remove('bg-denim', 'text-white');
        tabHistorial.classList.add('text-denim/60');
        contentActivos.classList.remove('hidden');
        contentHistorial.classList.add('hidden');
    } else {
        tabHistorial.classList.add('bg-denim', 'text-white');
        tabHistorial.classList.remove('text-denim/60');
        tabActivos.classList.remove('bg-denim', 'text-white');
        tabActivos.classList.add('text-denim/60');
        contentHistorial.classList.remove('hidden');
        contentActivos.classList.add('hidden');
    }
}

// Mensajes de notificación
document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);

    document.querySelectorAll('.js-form-finalizar-prestamo').forEach((form) => {
        form.addEventListener('submit', async function (event) {
            event.preventDefault();
            const confirmed = await appConfirm({
                title: 'Finalizar prestamo',
                text: 'El activo sera devuelto al stock disponible.',
                icon: 'warning',
                confirmText: 'Finalizar',
                cancelText: 'Cancelar'
            });
            if (confirmed) {
                form.submit();
            }
        });
    });

    if (urlParams.get('success') === '1') {
        appAlert({
            icon: 'success',
            title: 'Prestamo registrado',
            text: 'El prestamo se registro exitosamente.'
        });
        window.history.replaceState({}, document.title, '/prestamos');
    }

    if (urlParams.get('finalized') === '1') {
        appAlert({
            icon: 'success',
            title: 'Prestamo finalizado',
            text: 'El activo fue devuelto al stock.'
        });
        window.history.replaceState({}, document.title, '/prestamos');
    }

    if (urlParams.get('error')) {
        appAlert({
            icon: 'error',
            title: 'Error',
            text: decodeURIComponent(urlParams.get('error'))
        });
        window.history.replaceState({}, document.title, '/prestamos');
    }
});
</script>
