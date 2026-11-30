<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body class="bg-eggshell min-h-screen flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-[950px] flex flex-col md:flex-row rounded-[2.5rem] shadow-2xl overflow-hidden border border-slate-100">

        <div class="md:w-5/12 bg-denim relative p-12 text-white flex flex-col">
            <div class="absolute inset-0 bg-gradient-to-br from-denim via-cerulean to-denim opacity-90"></div>
            <div class="relative z-10">
                <div class="flex items-center space-x-3 mb-24">
                    <i class="fas fa-layer-group text-keylime text-2xl"></i>
                    <span class="font-black text-xl tracking-tighter">FUNDAEC</span>
                </div>
                <h2 class="text-5xl font-black leading-tight mb-6">Acceso <br> <span class="text-keylime">Corporativo</span></h2>
                <p class="text-white/60 text-sm font-medium max-w-xs">Plataforma centralizada para la gestión de activos institucionales y auditoría de inventarios.</p>
            </div>
            <div class="mt-auto relative z-10 pt-10 border-t border-white/10 flex items-center space-x-3">
                <i class="fas fa-shield-halved text-keylime/50"></i>
                <p class="text-[9px] font-black uppercase tracking-widest text-white/40">Cifrado de extremo a extremo</p>
            </div>
        </div>

        <div class="md:w-7/12 p-12 lg:p-16 flex flex-col justify-center">
            <div class="max-w-sm mx-auto w-full">
                <h1 class="text-3xl font-black text-denim mb-1">Iniciar Sesión</h1>
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-10">Ingreso exclusivo para personal</p>

                <?php
                $errorLogin = (string) ($_GET['error'] ?? '');
                $mensajesLogin = [
                    'credenciales' => 'Usuario o contraseña incorrectos.',
                    'bloqueado' => 'Demasiados intentos fallidos. La cuenta está bloqueada temporalmente.',
                    'sesion' => 'Su sesión expiró por inactividad. Inicie sesión nuevamente.',
                    'csrf' => 'El formulario perdió validez por seguridad. Intente iniciar sesión de nuevo.',
                    'habeas' => 'Debe aceptar el aviso de Hábeas Data para continuar.',
                ];
                if (isset($mensajesLogin[$errorLogin])):
                    $intentosRestantes = isset($_GET['intentos']) ? (int) $_GET['intentos'] : null;
                    $minutosBloqueo = isset($_GET['minutos']) ? (int) $_GET['minutos'] : null;
                ?>
                <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-xs font-semibold text-red-700">
                    <?= htmlspecialchars($mensajesLogin[$errorLogin], ENT_QUOTES, 'UTF-8') ?>
                    <?php if ($errorLogin === 'credenciales' && $intentosRestantes !== null && $intentosRestantes > 0): ?>
                        <span class="block mt-1 font-normal text-red-600">
                            Intentos restantes: <?= $intentosRestantes ?>.
                        </span>
                    <?php endif; ?>
                    <?php if ($errorLogin === 'bloqueado' && $minutosBloqueo !== null && $minutosBloqueo > 0): ?>
                        <span class="block mt-1 font-normal text-red-600">
                            Intente de nuevo en <?= $minutosBloqueo ?> minuto<?= $minutosBloqueo === 1 ? '' : 's' ?>.
                        </span>
                    <?php endif; ?>
                </div>
                <?php endif; ?>

                <form action="/auth/login" method="POST" class="space-y-6">
                    <?= \App\Security\Csrf::field() ?>
                    <div>
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">
                            Usuario o Correo Electrónico
                        </label>
                        <div class="relative mt-2">
                            <i class="far fa-user absolute left-4 top-1/2 -translate-y-1/2 text-slate-300"></i>
                            <input type="text" name="email" required
                                placeholder="admin o usuario@fundaec.org"
                                class="w-full bg-slate-50 border border-slate-100 rounded-2xl pl-12 py-4 text-sm focus:ring-2 focus:ring-cerulean/20 outline-none transition-all">
                        </div>
                    </div>

                    <div>
                        <div class="flex justify-between items-center">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Contraseña</label>
                            <a href="#" class="text-[10px] font-black text-cerulean uppercase hover:underline">¿Olvidaste tu clave?</a>
                        </div>
                        <div class="relative mt-2">
                            <i class="fas fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-slate-300"></i>
                            <input type="password" name="password" required placeholder="••••••••••••" class="w-full bg-slate-50 border border-slate-100 rounded-2xl pl-12 py-4 text-sm focus:ring-2 focus:ring-cerulean/20 outline-none transition-all">
                        </div>
                    </div>

                    <div class="flex items-start space-x-3 ml-1">
                        <input type="checkbox" id="acepto_habeas_data" name="acepto_habeas_data" value="1" required
                            class="mt-0.5 w-4 h-4 rounded text-denim focus:ring-denim shrink-0">
                        <label for="acepto_habeas_data" class="text-[11px] leading-relaxed text-slate-500 font-bold">
                            He leído el
                            <a href="/privacidad" target="_blank" rel="noopener"
                                class="text-cerulean hover:underline">aviso de Hábeas Data</a>
                            y autorizo el tratamiento de mis datos personales conforme a la Ley 1581 de 2012.
                        </label>
                    </div>

                    <div class="space-y-3">
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Verificación de Identidad</p>
                        <div id="slider-track" class="relative h-14 bg-slate-100 rounded-2xl border border-slate-200 flex items-center justify-center overflow-hidden">
                            <span id="slider-text" class="text-[10px] font-black text-slate-400 uppercase tracking-widest pointer-events-none">Desliza para verificar</span>
                            <div id="slider-handle" class="absolute left-1 w-12 h-12 bg-denim text-white rounded-xl flex items-center justify-center cursor-pointer shadow-lg transition-transform">
                                <i class="fas fa-chevron-right"></i>
                            </div>
                            <input type="hidden" name="is_verified" id="is_verified" value="0">
                        </div>
                    </div>

                    <button type="submit" id="btn-submit" disabled class="w-full bg-slate-200 text-slate-400 py-4 rounded-2xl font-black text-xs uppercase tracking-[0.2em] transition-all flex items-center justify-center space-x-2">
                        <span>Acceder al Sistema</span>
                        <i class="fas fa-arrow-right"></i>
                    </button>
                </form>

                <div class="mt-12 text-center space-y-2">
                    <p class="text-[9px] font-black text-slate-300 uppercase tracking-widest"><i class="fas fa-triangle-exclamation text-red-300/50 mr-1"></i> Solo personal autorizado FUNDAEC</p>
                    <p>
                        <a href="/privacidad" target="_blank" rel="noopener"
                            class="text-[9px] font-black text-slate-300 uppercase tracking-widest hover:text-cerulean transition-colors">
                            Aviso de Hábeas Data — Ley 1581 de 2012
                        </a>
                    </p>
                    <p class="text-[9px] font-black text-slate-200 uppercase tracking-[0.4em]">SISTEMA ERP © 2026</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        const handle = document.getElementById('slider-handle');
        const track = document.getElementById('slider-track');
        const isVerifiedInput = document.getElementById('is_verified');
        const btnSubmit = document.getElementById('btn-submit');
        let isDragging = false;
        let isTouch = false;

        const handleMousedown = () => isDragging = true;
        const handleTouchstart = (e) => {
            isTouch = true;
            isDragging = true;
            e.preventDefault();
        };

        handle.addEventListener('mousedown', handleMousedown);
        handle.addEventListener('touchstart', handleTouchstart);
        window.addEventListener('mousemove', (e) => {
            if (!isDragging && !isTouch) return;
            const rect = track.getBoundingClientRect();
            let x;
            if (isTouch) {
                const touch = e.touches[0];
                x = touch.clientX - rect.left - 24;
            } else {
                x = e.clientX - rect.left - 24;
            }
            x = Math.max(4, Math.min(x, rect.width - 52));
            handle.style.transform = `translateX(${x}px)`;

            if (x > rect.width - 60) {
                isDragging = false;
                isTouch = false;
                handle.style.transform = `translateX(${rect.width - 56}px)`;
                handle.classList.replace('bg-denim', 'bg-keylime');
                handle.classList.replace('text-white', 'text-denim');
                handle.innerHTML = '<i class="fas fa-check"></i>';
                document.getElementById('slider-text').innerText = "Verificado";
                isVerifiedInput.value = "1";
                btnSubmit.disabled = false;
                btnSubmit.classList.replace('bg-slate-200', 'bg-denim');
                btnSubmit.classList.replace('text-slate-400', 'text-white');
            }
        });
        window.addEventListener('mouseup', () => {
            if (!isDragging || isVerifiedInput.value === "1") return;
            isDragging = false;
            handle.style.transform = `translateX(0px)`;
        });
        window.addEventListener('touchend', () => {
            if (!isDragging || isVerifiedInput.value === "1") return;
            isDragging = false;
            handle.style.transform = `translateX(0px)`;
        });
    </script>
</body>

</html>