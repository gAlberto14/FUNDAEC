<aside id="sidebar" class="fixed inset-y-0 left-0 z-50 flex flex-col h-screen bg-denim text-white w-64 overflow-hidden transition-all duration-300 shrink-0 border-r border-white/5 -translate-x-full lg:relative lg:translate-x-0 lg:z-auto">

    <div class="h-20 flex items-center justify-center border-b border-white/5 shrink-0 px-4 relative">
        <a href="/">
        <div class="flex items-center justify-center text-keylime cursor-pointer group w-full">
            <i class="fas fa-layer-group text-2xl group-hover:scale-110 transition-transform shrink-0"></i>
            <span class="sidebar-text ml-3 font-black text-lg tracking-widest uppercase animate-in fade-in duration-500 whitespace-nowrap">ECF</span>
        </div>
        </a>
        <button id="sidebar-close" type="button" class="lg:hidden absolute right-2 p-2 rounded-xl text-white/60 hover:bg-white/10 hover:text-white transition-colors" aria-label="Cerrar menu">
            <i class="fas fa-times"></i>
        </button>
    </div>

    <div class="flex-1 overflow-y-auto custom-scrollbar py-6 space-y-6">
        <?php
        $rolSidebar = mb_strtoupper(trim((string) ($rolUsuarioActual ?? '')), 'UTF-8');
        $seccionesOcultas = [];
        if ($rolSidebar === 'RECURSOS HUMANOS') {
            $seccionesOcultas = ['configuracion'];
        } elseif ($rolSidebar !== 'ADMINISTRADOR') {
            $seccionesOcultas = ['configuracion', 'usuarios'];
        }

        $menuGroups = [
            'Principal' => [
                ['id' => '', 'label' => 'Inicio', 'icon' => 'fa-th-large']
            ],
            'Activos' => [
                ['id' => 'inventario/fisico', 'label' => 'Inventario Fisico', 'icon' => 'fa-box'],
                ['id' => 'alquileres', 'label' => 'Alquileres', 'icon' => 'fa-shopping-bag']
            ],
            'Operaciones' => [
                ['id' => 'prestamos', 'label' => 'Prestamos', 'icon' => 'fa-exchange-alt'],
                ['id' => 'calendar', 'label' => 'Calendario', 'icon' => 'fa-calendar-alt'],
                ['id' => 'auditoria', 'label' => 'Auditorias', 'icon' => 'fa-clipboard-check']
            ],
            'Analisis' => [
                ['id' => 'reportes', 'label' => 'Reportes', 'icon' => 'fa-chart-bar'],
                ['id' => 'economico', 'label' => 'Economico', 'icon' => 'fa-dollar-sign'],
            ],
            'Administracion' => [
                ['id' => 'inventario/digital', 'label' => 'Licencias', 'icon' => 'fa-key'],
                ['id' => 'usuarios', 'label' => 'Usuarios', 'icon' => 'fa-users'],
                ['id' => 'configuracion', 'label' => 'Configuracion', 'icon' => 'fa-cogs']
            ]
        ];

        foreach ($menuGroups as $title => $items):
            $itemsFiltrados = [];
            foreach ($items as $item) {
                $itemId = (string) ($item['id'] ?? '');
                if (in_array($itemId, $seccionesOcultas, true)) {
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
    $isActive = (str_replace('/', '', $route) === $item['id']);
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
        <button type="button" class="flex items-center w-full rounded-xl px-4 py-3 text-white/70 hover:bg-white/10 hover:text-white border border-transparent transition-all group">
            <i class="far fa-moon w-4 text-center shrink-0"></i>
            <span class="sidebar-text ml-4 text-xs font-black uppercase tracking-widest whitespace-nowrap">Tema oscuro</span>
        </button>
        <button id="toggle-sidebar" class="hidden lg:flex items-center w-full rounded-xl px-4 py-3 bg-white/5 text-keylime hover:bg-keylime hover:text-denim border border-white/5 transition-all group">
            <i class="fas fa-chevron-right transition-transform duration-500" id="chevron-icon"></i>
            <span class="sidebar-text ml-4 text-xs font-black uppercase tracking-widest whitespace-nowrap">Minimizar Panel</span>
        </button>
    </div>
</aside>
