<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>FUNDAEC - ERP</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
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
    </style>
</head>
<body class="bg-app-bg flex h-screen overflow-hidden">

    <?php include __DIR__ . '/Sidebar.php'; ?>

    <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
        
        <?php include __DIR__ . '/Topbar.php'; ?>

        <main class="flex-1 overflow-y-auto p-8 custom-scrollbar">
            <?= $content ?>
        </main>
    </div>

    <?php include __DIR__ . '/Modal.php'; ?>

    <script>
        // Colapso del Sidebar
        const btnToggle = document.getElementById('toggle-sidebar');
        const sidebar = document.getElementById('sidebar');
        const texts = document.querySelectorAll('.sidebar-text');
        
        btnToggle?.addEventListener('click', () => {
            sidebar.classList.toggle('w-64');
            sidebar.classList.toggle('w-20');
            texts.forEach(t => t.classList.toggle('hidden'));
        });
    </script>
</body>
</html>