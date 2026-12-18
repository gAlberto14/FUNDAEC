<aside id="sidebar" aria-label="Navegación principal" class="fixed inset-y-0 left-0 z-50 flex flex-col h-screen bg-denim text-white w-64 overflow-hidden transition-all duration-300 -translate-x-full shrink-0 border-r border-white/5 md:relative md:translate-x-0 md:z-auto md:transition-all md:duration-500">

    <div class="h-20 flex items-center justify-center border-b border-white/5 shrink-0 px-4 relative">
        <a href="/">
        <div class="flex items-center justify-center text-keylime cursor-pointer group w-full">
            <i class="fas fa-layer-group text-2xl group-hover:scale-110 transition-transform shrink-0"></i>
            <span class="sidebar-text ml-3 font-black text-lg tracking-widest uppercase animate-in fade-in duration-500 whitespace-nowrap">FUNDAEC</span>
        </div>
        </a>
    </div>

    <div class="flex-1 overflow-y-auto custom-scrollbar py-6 space-y-6">
        <?php
        $rolSidebar = mb_strtoupper(trim((string) ($rolUsuarioActual ?? '')), 'UTF-8');
        $rutaSidebar = trim((string) parse_url((string) ($route ?? '/'), PHP_URL_PATH), '/');
        if ($rutaSidebar === 'index.php') {
            $rutaSidebar = '';
        }

        $menuGroups = [
            'Principal' => [
                ['id' => '', 'label' => 'Inicio', 'icon' => 'fa-th-large']
            ],
            'Activos' => [
                ['id' => 'inventario/fisico', 'label' => 'Inventario Físico', 'icon' => 'fa-box'],
                ['id' => 'alquileres', 'label' => 'Alquileres', 'icon' => 'fa-shopping-bag']
            ],
            'Operaciones' => [
                ['id' => 'prestamos', 'label' => 'Préstamos', 'icon' => 'fa-exchange-alt'],
                ['id' => 'calendar', 'label' => 'Calendario', 'icon' => 'fa-calendar-alt'],
                ['id' => 'traslados', 'label' => 'Traslados', 'icon' => 'fa-truck-moving']
            ],
            'Análisis' => [
                ['id' => 'auditoria', 'label' => 'Auditorías', 'icon' => 'fa-clipboard-check'],
                ['id' => 'reportes', 'label' => 'Reportes', 'icon' => 'fa-chart-bar'],
                ['id' => 'economico', 'label' => 'Económico', 'icon' => 'fa-dollar-sign'],
            ],
            'Administración' => [
                ['id' => 'catalogos', 'label' => 'Catálogos', 'icon' => 'fa-list'],
                ['id' => 'inventario/digital', 'label' => 'Licencias', 'icon' => 'fa-key'],
                ['id' => 'pqrs', 'label' => 'PQRS', 'icon' => 'fa-inbox'],
                ['id' => 'usuarios', 'label' => 'Usuarios', 'icon' => 'fa-users'],
                ['id' => 'configuracion', 'label' => 'Configuración', 'icon' => 'fa-cogs']
            ]
        ];

        foreach ($menuGroups as $title => $items):
            $itemsFiltrados = [];
            foreach ($items as $item) {
                $itemId = (string) ($item['id'] ?? '');
                if (!\App\Security\Permisos::permite($rolSidebar, '/' . $itemId, 'GET')) {
                    continue;
                }
                $itemsFiltrados[] = $item;
            }

            if (empty($itemsFiltrados)) {
                continue;
            }
        ?>
            <div class="px-4">
                <p class="sidebar-text text-[10px] font-black uppercase tracking-[0.2em] text-white/30 mb-3 ml-2 animate-in fade-in duration-300">
                    <?= $title ?>
                </p>
                <div class="flex flex-col space-y-1.5">
<?php foreach ($itemsFiltrados as $item):
    $itemId = (string) ($item['id'] ?? '');
    $isActive = $itemId === ''
        ? $rutaSidebar === ''
        : ($rutaSidebar === $itemId || str_starts_with($rutaSidebar, $itemId . '/'));
?>
    <div class="relative group/tooltip flex justify-center lg:justify-start w-full">
        <a href="/<?= $item['id'] ?>"
           class="flex items-center w-full rounded-xl transition-all duration-300 px-4 py-3 <?= $isActive ? 'bg-keylime text-denim shadow-lg shadow-keylime/20 font-black' : 'text-white/50 hover:bg-white/10 hover:text-white font-bold' ?>">
            <i class="fas <?= $item['icon'] ?> w-5 text-center shrink-0"></i>
            <span class="sidebar-text ml-4 text-xs uppercase tracking-widest whitespace-nowrap animate-in fade-in duration-300">
                <?= $item['label'] ?>
            </span>
        </a>
    </div>
<?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="p-4 border-t border-white/5 flex flex-col space-y-2 shrink-0">
        <button type="button" data-theme-toggle onclick="toggleFundaecTheme()" aria-pressed="false"
            title="Cambiar a tema oscuro"
            class="flex items-center w-full rounded-xl px-4 py-3 text-white/70 hover:bg-white/10 hover:text-white border border-transparent transition-all group">
            <i data-theme-icon class="far fa-moon w-4 text-center shrink-0"></i>
            <span data-theme-label class="sidebar-text ml-4 text-xs font-black uppercase tracking-widest whitespace-nowrap">Tema oscuro</span>
        </button>
        <button id="toggle-sidebar" type="button" aria-controls="sidebar" aria-expanded="true" aria-label="Minimizar panel lateral" class="hidden md:flex items-center w-full rounded-xl px-4 py-3 bg-white/5 text-keylime hover:bg-keylime hover:text-denim border border-white/5 transition-all group">
            <i class="fas fa-chevron-right transition-transform duration-500" id="chevron-icon"></i>
            <span class="sidebar-text ml-4 text-xs font-black uppercase tracking-widest whitespace-nowrap">Minimizar Panel</span>
        </button>
    </div>
</aside>
