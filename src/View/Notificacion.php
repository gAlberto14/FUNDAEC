<?php
$modulo = "Centro de Notificaciones";

// Función para obtener estilos según tipo
function getTipoStyles($tipo) {
    switch($tipo) {
        case 'alerta':
            return 'bg-red-50 text-red-500 border-red-100';
        case 'prestamo':
            return 'bg-keylime/10 text-denim/70 border-keylime/20';
        case 'sistema':
            return 'bg-cerulean/10 text-cerulean border-cerulean/20';
        case 'exito':
            return 'bg-green-50 text-green-600 border-green-100';
        default:
            return 'bg-gray-50 text-gray-500 border-gray-100';
    }
}

// Función para obtener ícono según tipo
function getTipoIcon($tipo) {
    switch($tipo) {
        case 'alerta':
            return '<i class="fas fa-exclamation-triangle"></i>';
        case 'prestamo':
            return '<i class="fas fa-clock"></i>';
        case 'sistema':
            return '<i class="fas fa-cog"></i>';
        case 'exito':
            return '<i class="fas fa-check-circle"></i>';
        default:
            return '<i class="fas fa-bell"></i>';
    }
}

// Función para formatear tiempo relativo
function tiempoRelativo($fecha) {
    $ahora = new DateTime();
    $fechaNotif = new DateTime($fecha);
    $diff = $ahora->diff($fechaNotif);
    
    if ($diff->days == 0) {
        if ($diff->h == 0) {
            return "Hace " . $diff->i . " min";
        }
        return "Hace " . $diff->h . " hora" . ($diff->h > 1 ? 's' : '');
    } elseif ($diff->days == 1) {
        return "Ayer, " . $fechaNotif->format('h:i A');
    } else {
        return $fechaNotif->format('d M Y, h:i A');
    }
}
?>

<div class="flex flex-col space-y-8 animate-in fade-in slide-in-from-bottom-6 duration-700">
    
    <!-- Header Section -->
    <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6">
        <div>
            <div class="flex items-center space-x-4 mb-2">
                <div class="w-12 h-12 rounded-2xl bg-denim text-keylime flex items-center justify-center shadow-xl shadow-denim/20">
                    <i class="fas fa-bell text-2xl"></i>
                </div>
                <h1 class="text-4xl font-black text-denim tracking-tight"><?= $modulo ?></h1>
            </div>
            <p class="text-xs font-bold text-denim/40 uppercase tracking-widest mt-1 ml-1">Mantente al tanto de los movimientos del inventario</p>
        </div>

        <div class="flex items-center space-x-3 w-full lg:w-auto">
            <form action="/notificaciones/marcarTodasLeidas" method="POST">
                <?= \App\Security\Csrf::field() ?>
                <button type="submit" class="flex items-center space-x-2 px-6 py-3 bg-white border border-denim/5 text-denim rounded-2xl text-[10px] font-black uppercase tracking-widest hover:bg-eggshell transition-all shadow-sm">
                    <i class="fas fa-check-double"></i>
                    <span>Marcar todo como leído</span>
                </button>
            </form>
            <button class="p-3 bg-white border border-denim/5 text-denim rounded-2xl hover:bg-eggshell transition-all shadow-sm">
                <i class="fas fa-cog text-xl"></i>
            </button>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <!-- Sidebar Filters -->
        <div class="lg:col-span-3 space-y-6">
            <div class="bg-white rounded-[2.5rem] border border-denim/5 shadow-sm p-8 space-y-8">
                <div>
                    <h3 class="text-xs font-black uppercase tracking-widest text-denim mb-6">Filtrar por</h3>
                    <div class="flex flex-col space-y-2">
                        <a href="/notificaciones?filtro=all" 
                           class="flex items-center justify-between px-4 py-3 rounded-2xl text-[11px] font-black uppercase tracking-widest transition-all <?= ($filtro === 'all') ? 'bg-denim text-white shadow-lg' : 'text-denim/40 hover:bg-eggshell' ?>">
                            <span>Todas</span>
                            <span class="px-2 py-0.5 rounded-lg text-[9px] <?= ($filtro === 'all') ? 'bg-white/20' : 'bg-denim/5' ?>"><?= $categorias['total'] ?></span>
                        </a>
                        
                        <a href="/notificaciones?filtro=unread"
                           class="flex items-center justify-between px-4 py-3 rounded-2xl text-[11px] font-black uppercase tracking-widest transition-all <?= ($filtro === 'unread') ? 'bg-denim text-white shadow-lg' : 'text-denim/40 hover:bg-eggshell' ?>">
                            <span>No leídas</span>
                            <span class="px-2 py-0.5 rounded-lg text-[9px] <?= ($filtro === 'unread') ? 'bg-white/20' : 'bg-denim/5' ?>"><?= $categorias['no_leidas'] ?></span>
                        </a>
                        
                        <a href="/notificaciones?filtro=alerts"
                           class="flex items-center justify-between px-4 py-3 rounded-2xl text-[11px] font-black uppercase tracking-widest transition-all <?= ($filtro === 'alerts') ? 'bg-denim text-white shadow-lg' : 'text-denim/40 hover:bg-eggshell' ?>">
                            <span>Alertas Críticas</span>
                            <span class="px-2 py-0.5 rounded-lg text-[9px] <?= ($filtro === 'alerts') ? 'bg-white/20' : 'bg-denim/5' ?>"><?= $categorias['alertas'] ?></span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Notifications List -->
        <div class="lg:col-span-9 space-y-4">
            <?php foreach ($notificaciones as $notif): ?>
            <div class="group relative bg-white rounded-[2rem] p-6 border transition-all hover:shadow-xl hover:shadow-denim/5 hover:translate-y-[-2px] flex items-start space-x-6 <?= $notif['leida'] ? 'border-denim/5 opacity-80' : 'border-keylime/30 shadow-lg shadow-keylime/5' ?>">
                
                <?php if (!$notif['leida']): ?>
                    <div class="absolute top-6 right-6 w-2 h-2 bg-red-500 rounded-full animate-pulse"></div>
                <?php endif; ?>
                
                <div class="w-14 h-14 rounded-2xl flex items-center justify-center shrink-0 border transition-transform group-hover:scale-110 <?= getTipoStyles($notif['nombre_tipo']) ?>">
                    <?= getTipoIcon($notif['nombre_tipo']) ?>
                </div>

                <div class="flex-1 min-w-0">
                    <div class="flex items-center justify-between mb-1">
                        <h4 class="text-sm font-black tracking-tight <?= $notif['leida'] ? 'text-denim/60' : 'text-denim' ?>">
                            <?= htmlspecialchars($notif['titulo']) ?>
                        </h4>
                        <span class="text-[9px] font-black text-denim/30 uppercase tracking-widest">
                            <?= tiempoRelativo($notif['fecha_creacion']) ?>
                        </span>
                    </div>
                    <p class="text-xs text-denim/40 font-medium leading-relaxed mb-4 max-w-2xl">
                        <?= htmlspecialchars($notif['descripcion']) ?>
                    </p>
                    <div class="flex items-center space-x-3">
                        <?php if ($notif['referencia_tabla']): ?>
                            <a href="/<?= $notif['referencia_tabla'] ?>" class="text-[9px] font-black uppercase tracking-[0.2em] text-cerulean hover:underline">
                                Ver detalles
                            </a>
                            <span class="text-denim/10">•</span>
                        <?php endif; ?>
                        
                        <?php if (!$notif['leida']): ?>
                            <form action="/notificaciones/marcarLeida" method="POST" style="display: inline;">
                                <?= \App\Security\Csrf::field() ?>
                                <input type="hidden" name="id_notificacion" value="<?= $notif['id_notificacion'] ?>">
                                <button type="submit" class="text-[9px] font-black uppercase tracking-[0.2em] text-denim/30 hover:text-denim">
                                    Marcar leído
                                </button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="flex flex-col space-y-2 opacity-0 group-hover:opacity-100 transition-opacity">
                    <form action="/notificaciones/eliminar" method="POST" class="js-form-eliminar-notificacion">
                        <?= \App\Security\Csrf::field() ?>
                        <input type="hidden" name="id_notificacion" value="<?= $notif['id_notificacion'] ?>">
                        <button type="submit" class="p-2 text-denim/20 hover:text-red-500 transition-colors">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
            <?php endforeach; ?>

            <?php if (empty($notificaciones)): ?>
                <div class="text-center py-16">
                    <div class="w-24 h-24 rounded-full bg-eggshell flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-bell-slash text-4xl text-denim/20"></i>
                    </div>
                    <h3 class="text-xl font-black text-denim/40">No hay notificaciones</h3>
                    <p class="text-sm text-denim/30 mt-2">Todas las notificaciones aparecerán aquí</p>
                </div>
            <?php endif; ?>

            <!-- Load More Button -->
            <div class="flex justify-center pt-8">
                <button class="px-8 py-4 bg-denim/5 text-denim text-[10px] font-black rounded-3xl uppercase tracking-widest hover:bg-denim hover:text-white transition-all">
                    Cargar historial completo
                </button>
            </div>
        </div>
    </div>
</div>

<script>
// Mensajes de notificación
document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);

    document.querySelectorAll('.js-form-eliminar-notificacion').forEach((form) => {
        form.addEventListener('submit', async function (event) {
            event.preventDefault();
            const confirmed = await appConfirm({
                title: 'Eliminar notificacion',
                text: 'Esta accion no se puede deshacer.',
                icon: 'warning',
                confirmText: 'Eliminar',
                cancelText: 'Cancelar'
            });
            if (confirmed) {
                form.submit();
            }
        });
    });

    if (urlParams.get('marked') === 'all') {
        appAlert({
            icon: 'success',
            title: 'Notificaciones actualizadas',
            text: 'Todas las notificaciones fueron marcadas como leidas.'
        });
        window.history.replaceState({}, document.title, '/notificaciones');
    }

    if (urlParams.get('marked') === 'one') {
        appAlert({
            icon: 'success',
            title: 'Notificacion marcada como leida',
            text: 'La notificacion se marco como leida correctamente.'
        });
        window.history.replaceState({}, document.title, '/notificaciones');
    }

    if (urlParams.get('deleted') === '1') {
        appAlert({
            icon: 'success',
            title: 'Notificacion eliminada',
            text: 'La notificacion fue eliminada correctamente.'
        });
        window.history.replaceState({}, document.title, '/notificaciones');
    }

    if (urlParams.get('error')) {
        appAlert({
            icon: 'error',
            title: 'No fue posible completar la accion',
            text: urlParams.get('error')
        });
        window.history.replaceState({}, document.title, '/notificaciones');
    }
});

// Auto-recargar cada 60 segundos para obtener nuevas notificaciones
setInterval(function() {
    const csrfMeta = document.querySelector('meta[name="csrf-token"]');

    fetch('/notificaciones/checkVencimientos', {
        method: 'POST',
        headers: {
            'X-CSRF-Token': csrfMeta ? csrfMeta.content : '',
            'Accept': 'application/json'
        }
    })
        .then(response => {
            if (response.status === 419) {
                location.reload();
                return null;
            }
            return response.json();
        })
        .then(data => {
            if (!data) return;

            if (data.prestamos_vencidos > 0 || data.alquileres_por_vencer > 0) {
                // Recargar página si hay nuevas notificaciones
                location.reload();
            }
        });
}, 60000); // Cada 60 segundos
</script>
