<?php
$db = (new \App\Models\Database())->getConnection();
$puedeVerNotificaciones = \App\Security\Permisos::puede('notificaciones.ver', (string) ($rolUsuarioActual ?? ''));
$noLeidas = 0;
if ($puedeVerNotificaciones) {
    $notificacionModel = new \App\Models\Notificacion($db);
    $noLeidas = $notificacionModel->contarNoLeidas(
        (int) ($_SESSION['user_id'] ?? 0),
        (string) ($rolUsuarioActual ?? '')
    );
}
$puedeAccederPqrsTopbar = isset($puedeAccederPqrs) ? (bool) $puedeAccederPqrs : false;
$pqrsAbiertas = 0;
if ($puedeAccederPqrsTopbar) {
    $pqrModel = new \App\Models\Pqrs($db);
    $pqrsAbiertas = $pqrModel->contarAbiertas();
}
?>

<header class="h-16 sm:h-20 flex items-center justify-between gap-2 px-3 sm:px-6 lg:px-8 border-b shrink-0 z-30 bg-app-bg border-denim/5 text-denim">
    <div class="flex items-center space-x-2 sm:space-x-5 min-w-0 flex-1">
        <button type="button"
            id="btn-menu-movil"
            onclick="abrirSidebarMovil()"
            aria-label="Abrir menú"
            aria-controls="sidebar"
            aria-expanded="false"
            class="md:hidden p-2.5 rounded-xl text-denim/70 hover:bg-white hover:text-denim border border-denim/5 bg-white/70 shadow-sm transition-all shrink-0">
            <i class="fas fa-bars text-lg"></i>
        </button>

        <div class="flex flex-col min-w-0 flex-1">
            <h2 title="<?= htmlspecialchars((string) ($modulo ?? 'Panel'), ENT_QUOTES, 'UTF-8') ?>" class="text-[15px] sm:text-xl font-black tracking-tight leading-tight line-clamp-2 sm:line-clamp-1"><?= $modulo ?? 'Panel' ?></h2>
            <div class="hidden sm:flex items-center space-x-2">
                <span class="w-1.5 h-1.5 rounded-full bg-keylime"></span>
                <p class="text-[10px] font-bold uppercase tracking-widest text-denim/40">
                    FUNDAEC · Módulo empresarial
                </p>
            </div>
        </div>

        <div class="hidden md:flex items-center rounded-xl px-4 py-2.5 border border-denim/5 bg-white shadow-sm w-80 ml-8 focus-within:ring-2 ring-cerulean/20 transition-all">
            <i class="fas fa-search text-denim/30 text-sm"></i>
            <input type="text" id="global-search" aria-label="Buscar en el sistema" placeholder="Buscar en el sistema..."
                class="bg-transparent border-none focus:outline-none text-sm ml-3 w-full font-medium text-denim placeholder:text-denim/20">
        </div>
    </div>

    <div class="flex items-center space-x-1.5 sm:space-x-4 shrink-0">
        <div class="flex items-center space-x-1.5 sm:space-x-3">
            <?php if ($puedeAccederPqrsTopbar): ?>
            <button type="button" onclick="abrirPqrsDrawer()" aria-label="Abrir bandeja PQRS" title="Bandeja PQRS" class="hidden sm:inline-flex relative p-2 sm:p-2.5 rounded-xl text-denim/60 hover:text-denim hover:bg-white shadow-sm transition-all group">
                <i class="far fa-message text-lg"></i>
                <?php if ($pqrsAbiertas > 0): ?>
                <span class="absolute -top-1 -right-1 w-5 h-5 bg-cerulean text-white text-[10px] font-black rounded-full flex items-center justify-center">
                    <?= $pqrsAbiertas > 9 ? '9+' : $pqrsAbiertas ?>
                </span>
                <?php endif; ?>
                <!-- <div class="absolute top-1.5 right-1.5 w-2.5 h-2.5 bg-cerulean rounded-full border-2 border-white shadow-sm"></div> -->
            </button>
            <?php endif; ?>
            <?php if ($puedeVerNotificaciones): ?>
            <a href="/notificaciones" aria-label="Notificaciones<?= $noLeidas > 0 ? ', ' . (int) $noLeidas . ' sin leer' : '' ?>" title="Notificaciones" class="relative p-2 sm:p-2.5 rounded-xl text-denim/60 hover:text-denim hover:bg-white shadow-sm transition-all group">
                <i class="far fa-bell text-lg"></i>
                 <?php if ($noLeidas > 0): ?>
        <span class="absolute -top-1 -right-1 w-5 h-5 bg-red-600 text-white text-[10px] font-black rounded-full flex items-center justify-center">
            <?= $noLeidas > 9 ? '9+' : $noLeidas ?>
        </span>
    <?php endif; ?>
                <!-- <div class="absolute top-1.5 right-1.5 w-2.5 h-2.5 bg-red-500 rounded-full border-2 border-white shadow-sm"></div> -->
            </a>
            <?php endif; ?>
        </div>

        <div class="w-px h-8 bg-denim/10 hidden lg:block"></div>

        <a href="/perfil" class="hidden lg:flex flex-col items-end text-right hover:opacity-70 transition-opacity">
            <p class="text-[11px] font-black leading-none mb-1 uppercase tracking-wider">
                <?= $_SESSION['user_name'] ?? 'Usuario' ?>
            </p>
            <p class="text-[9px] font-bold uppercase tracking-[0.2em] text-denim/40">
                <?= htmlspecialchars($rolUsuarioActualVista ?? 'Sin rol') ?>
            </p>
        </a>

        <a href="/perfil" aria-label="Mi perfil" class="flex items-center space-x-3 p-1 rounded-2xl border border-denim/5 bg-white shadow-sm hover:shadow-md transition-all cursor-pointer group">
            <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl overflow-hidden border border-denim/5">
                <img src="https://ui-avatars.com/api/?name=<?= urlencode($_SESSION['user_name'] ?? 'U') ?>&background=1e293b&color=d9f99d"
                    alt="User" class="w-full h-full object-cover">
            </div>
        </a>
    </div>
</header>
