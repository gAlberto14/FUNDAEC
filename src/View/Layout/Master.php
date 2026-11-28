<?php
$rolUsuarioActual = trim((string) ($_SESSION['user_role'] ?? ''));
$rolUsuarioActualVista = trim((string) ($_SESSION['user_role_view'] ?? ''));
if ($rolUsuarioActual === '') {
    $rolUsuarioActual = 'Sin rol';
}
if ($rolUsuarioActualVista === '') {
    $rolLower = mb_strtolower($rolUsuarioActual, 'UTF-8');
    $rolUsuarioActualVista = mb_convert_case($rolLower, MB_CASE_TITLE, 'UTF-8');
    $rolUsuarioActualVista = str_replace(' Y ', ' y ', $rolUsuarioActualVista);
}
$rolNombre = mb_strtoupper($rolUsuarioActual, 'UTF-8');
$puedeAccederPqrs = in_array($rolNombre, ['ADMINISTRADOR', 'RECURSOS HUMANOS'], true);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ECF - ERP</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        denim: '#1e293b',
                        cerulean: '#0369a1',
                        keylime: '#d9f99d',
                        eggshell: '#f8fafc',
                        'app-bg': '#f5f5f0',
                    }
                }
            }
        }
    </script>
    <style>
        .custom-scrollbar::-webkit-scrollbar { width: 4px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 10px; }

        /* Scrollbar unificado para modales */
        .modal-scrollbar {
            scrollbar-width: thin;
            scrollbar-color: #93c5fd #e2e8f0;
        }
        .modal-scrollbar::-webkit-scrollbar { width: 9px; height: 9px; }
        .modal-scrollbar::-webkit-scrollbar-track {
            background: #e2e8f0;
            border-radius: 9999px;
        }
        .modal-scrollbar::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, #7dd3fc, #93c5fd);
            border-radius: 9999px;
            border: 2px solid #e2e8f0;
        }
        .modal-scrollbar::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(180deg, #38bdf8, #60a5fa);
        }

        /* Aplicacion global a todos los modales del proyecto */
        div[id^="modal"] [class*="overflow-y-auto"],
        #global-modal #modal-body {
            scrollbar-width: thin;
            scrollbar-color: #93c5fd #e2e8f0;
            scrollbar-gutter: stable;
            padding-right: 8px;
            margin-right: 6px;
        }
        div[id^="modal"] [class*="overflow-y-auto"]::-webkit-scrollbar,
        #global-modal #modal-body::-webkit-scrollbar {
            width: 9px;
            height: 9px;
        }
        div[id^="modal"] [class*="overflow-y-auto"]::-webkit-scrollbar-track,
        #global-modal #modal-body::-webkit-scrollbar-track {
            background: #e2e8f0;
            border-radius: 9999px;
        }
        div[id^="modal"] [class*="overflow-y-auto"]::-webkit-scrollbar-thumb,
        #global-modal #modal-body::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, #7dd3fc, #93c5fd);
            border-radius: 9999px;
            border: 2px solid #e2e8f0;
        }
        div[id^="modal"] [class*="overflow-y-auto"]::-webkit-scrollbar-thumb:hover,
        #global-modal #modal-body::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(180deg, #38bdf8, #60a5fa);
        }
    </style>
</head>
<body class="bg-app-bg flex h-screen overflow-hidden">

    <div id="sidebar-overlay" class="fixed inset-0 z-40 hidden bg-denim/60 backdrop-blur-sm lg:hidden" aria-hidden="true"></div>

    <?php include __DIR__ . '/Sidebar.php'; ?>

    <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
        
        <?php include __DIR__ . '/Topbar.php'; ?>

        <main class="flex-1 overflow-y-auto p-4 sm:p-6 lg:p-8 custom-scrollbar">
            <?= $content ?>
        </main>
    </div>

    <?php if ($puedeAccederPqrs): ?>
    <?php include __DIR__ . '/PqrsDrawer.php'; ?>
    <?php endif; ?>
    <?php include __DIR__ . '/PqrsQuickCreate.php'; ?>
    <?php include __DIR__ . '/Modal.php'; ?>

    <script>
        window.appAlert = function (opts = {}) {
            const title = opts.title || 'Notificacion';
            const text = opts.text || '';
            const icon = opts.icon || 'info';
            if (typeof Swal === 'undefined') {
                console.warn('SweetAlert no disponible:', title, text);
                return Promise.resolve();
            }
            return Swal.fire({
                title,
                text,
                icon,
                confirmButtonText: opts.confirmText || 'Aceptar',
                background: '#f8fafc',
                color: '#1e293b',
                customClass: {
                    popup: 'rounded-[1.5rem] border border-slate-200',
                    title: 'font-black tracking-tight text-denim',
                    confirmButton: 'bg-denim text-white font-black uppercase tracking-wider text-[10px] px-6 py-3 rounded-xl'
                },
                buttonsStyling: false
            });
        };

        window.appConfirm = function (opts = {}) {
            const title = opts.title || 'Confirmar accion';
            const text = opts.text || '';
            if (typeof Swal === 'undefined') {
                console.warn('SweetAlert no disponible para confirmacion:', title, text);
                return Promise.resolve(false);
            }
            return Swal.fire({
                title,
                text,
                icon: opts.icon || 'warning',
                showCancelButton: true,
                confirmButtonText: opts.confirmText || 'Confirmar',
                cancelButtonText: opts.cancelText || 'Cancelar',
                reverseButtons: true,
                background: '#f8fafc',
                color: '#1e293b',
                customClass: {
                    popup: 'rounded-[1.5rem] border border-slate-200',
                    title: 'font-black tracking-tight text-denim',
                    confirmButton: 'bg-denim text-white font-black uppercase tracking-wider text-[10px] px-6 py-3 rounded-xl',
                    cancelButton: 'bg-white border border-slate-300 text-denim font-black uppercase tracking-wider text-[10px] px-6 py-3 rounded-xl mr-2'
                },
                buttonsStyling: false
            }).then((r) => r.isConfirmed);
        };

        // Colapso del Sidebar
        const btnToggle = document.getElementById('toggle-sidebar');
        const sidebar = document.getElementById('sidebar');
        const texts = document.querySelectorAll('.sidebar-text');
        
        btnToggle?.addEventListener('click', () => {
            sidebar.classList.toggle('w-64');
            sidebar.classList.toggle('w-20');
            texts.forEach(t => t.classList.toggle('hidden'));
        });

        const overlay = document.getElementById('sidebar-overlay');
        const btnMenu = document.getElementById('mobile-menu-btn');
        const btnClose = document.getElementById('sidebar-close');

        const closeMobileSidebar = () => {
            sidebar.classList.add('-translate-x-full');
            overlay?.classList.add('hidden');
        };

        const openMobileSidebar = () => {
            sidebar.classList.remove('-translate-x-full');
            sidebar.classList.add('w-64');
            sidebar.classList.remove('w-20');
            texts.forEach(t => t.classList.remove('hidden'));
            overlay?.classList.remove('hidden');
        };

        btnMenu?.addEventListener('click', openMobileSidebar);
        btnClose?.addEventListener('click', closeMobileSidebar);
        overlay?.addEventListener('click', closeMobileSidebar);

        window.addEventListener('resize', () => {
            if (window.innerWidth >= 1024) {
                overlay?.classList.add('hidden');
            }
        });

        sidebar.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                if (window.innerWidth < 1024) {
                    closeMobileSidebar();
                }
            });
        });
    </script>
</body>
</html>
