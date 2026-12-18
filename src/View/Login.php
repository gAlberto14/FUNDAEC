<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php include __DIR__ . '/Layout/ThemeHead.php'; ?>
</head>

<body class="bg-app-bg min-h-screen flex items-center justify-center p-4">
    <button type="button" data-theme-toggle onclick="toggleFundaecTheme()" aria-pressed="false"
        title="Cambiar a tema oscuro"
        class="fixed top-4 right-4 z-50 flex items-center gap-2 rounded-full border border-slate-200 bg-white/90 px-4 py-2 text-[10px] font-black uppercase tracking-widest text-denim shadow-lg backdrop-blur transition hover:bg-white">
        <i data-theme-icon class="far fa-moon"></i>
        <span data-theme-label>Tema oscuro</span>
    </button>

    <div class="bg-white w-full max-w-[950px] flex flex-col md:flex-row rounded-[2.5rem] shadow-2xl overflow-hidden border border-slate-100">

        <div class="md:w-5/12 bg-denim relative p-12 text-white flex flex-col">
            <div class="absolute inset-0 login-hero opacity-90"></div>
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
                <p class="text-[9px] font-black uppercase tracking-widest text-white/40">Conexión segura</p>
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
                        <label for="login-email" class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">
                            Usuario o Correo Electrónico
                        </label>
                        <div class="relative mt-2">
                            <i class="far fa-user absolute left-4 top-1/2 -translate-y-1/2 text-slate-300 pointer-events-none"></i>
                            <input type="text" name="email" id="login-email" required autocomplete="username"
                                placeholder="admin o usuario@fundaec.org"
                                class="w-full bg-slate-50 border border-slate-100 rounded-2xl pl-12 py-4 text-sm focus:ring-2 focus:ring-cerulean/20 outline-none transition-all">
                        </div>
                    </div>

                    <div>
                        <div class="flex justify-between items-center">
                            <label for="login-password" class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Contraseña</label>
                            <a href="#" class="text-[10px] font-black text-cerulean uppercase hover:underline">¿Olvidaste tu clave?</a>
                        </div>
                        <div class="relative mt-2">
                            <i class="fas fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-slate-300 pointer-events-none"></i>
                            <input type="password" name="password" id="login-password" required autocomplete="current-password" placeholder="••••••••••••" class="w-full bg-slate-50 border border-slate-100 rounded-2xl pl-12 pr-12 py-4 text-sm focus:ring-2 focus:ring-cerulean/20 outline-none transition-all">
                            <button type="button" id="toggle-login-password" aria-label="Mostrar contraseña" aria-pressed="false" title="Mostrar contraseña"
                                class="absolute right-3 top-1/2 -translate-y-1/2 inline-flex items-center justify-center w-10 h-10 rounded-xl text-slate-400 hover:text-denim hover:bg-slate-100 transition-all">
                                <i class="far fa-eye" id="toggle-login-password-icon" aria-hidden="true"></i>
                            </button>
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
                        <div id="slider-track" class="relative h-14 bg-slate-100 rounded-2xl border border-slate-200 flex items-center justify-center overflow-hidden touch-none select-none">
                            <span id="slider-text" class="text-[10px] font-black text-slate-400 uppercase tracking-widest pointer-events-none select-none">Desliza para verificar</span>
                            <div id="slider-handle" role="slider" tabindex="0" aria-label="Desliza o presiona para verificar tu identidad" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0" class="absolute left-1 w-12 h-12 bg-denim text-white rounded-xl flex items-center justify-center cursor-grab active:cursor-grabbing shadow-lg transition-transform touch-none select-none">
                                <i class="fas fa-chevron-right" aria-hidden="true"></i>
                            </div>
                            <input type="hidden" name="is_verified" id="is_verified" value="0">
                        </div>
                    </div>

                    <button type="submit" id="btn-submit" disabled data-loading-text="Ingresando..." class="w-full bg-slate-200 text-slate-400 py-4 rounded-2xl font-black text-xs uppercase tracking-[0.2em] transition-all flex items-center justify-center space-x-2">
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
        (function () {
            const inputPassword = document.getElementById('login-password');
            const togglePassword = document.getElementById('toggle-login-password');
            const togglePasswordIcon = document.getElementById('toggle-login-password-icon');
            if (!inputPassword || !togglePassword || !togglePasswordIcon) return;

            togglePassword.addEventListener('click', function () {
                const visible = inputPassword.type === 'text';
                inputPassword.type = visible ? 'password' : 'text';
                togglePassword.setAttribute('aria-pressed', String(!visible));
                togglePassword.setAttribute('aria-label', visible ? 'Mostrar contraseña' : 'Ocultar contraseña');
                togglePassword.title = visible ? 'Mostrar contraseña' : 'Ocultar contraseña';
                togglePasswordIcon.classList.toggle('fa-eye', visible);
                togglePasswordIcon.classList.toggle('fa-eye-slash', !visible);
                inputPassword.focus({ preventScroll: true });
            });
        })();

        const handle = document.getElementById('slider-handle');
        const track = document.getElementById('slider-track');
        const isVerifiedInput = document.getElementById('is_verified');
        const btnSubmit = document.getElementById('btn-submit');
        let isDragging = false;
        let activePointerId = null;
        let dragOffsetX = 0;

        function maxRecorridoHandle() {
            const rect = track.getBoundingClientRect();
            return Math.max(0, rect.width - 56);
        }

        function verificarIdentidad() {
            if (isVerifiedInput.value === "1") return;
            isDragging = false;
            activePointerId = null;
            handle.style.transition = '';
            handle.style.transform = `translateX(${maxRecorridoHandle()}px)`;
            handle.classList.replace('bg-denim', 'bg-keylime');
            handle.classList.replace('text-white', 'text-denim');
            handle.innerHTML = '<i class="fas fa-check" aria-hidden="true"></i>';
            handle.setAttribute('aria-valuenow', '100');
            handle.setAttribute('aria-label', 'Identidad verificada');
            document.getElementById('slider-text').innerText = "Verificado";
            isVerifiedInput.value = "1";
            btnSubmit.disabled = false;
            btnSubmit.classList.replace('bg-slate-200', 'bg-denim');
            btnSubmit.classList.replace('text-slate-400', 'text-white');
        }

        function moverHandle(clientX) {
            const rect = track.getBoundingClientRect();
            const maxX = maxRecorridoHandle();
            const x = Math.max(0, Math.min(clientX - rect.left - 4 - dragOffsetX, maxX));
            handle.style.transform = `translateX(${x}px)`;
            handle.setAttribute('aria-valuenow', maxX > 0 ? String(Math.round((x / maxX) * 100)) : '0');
            if (maxX > 0 && x >= maxX - 4) {
                verificarIdentidad();
            }
        }

        function iniciarArrastre(e) {
            if (isVerifiedInput.value === "1") return;
            if (e.pointerType === 'mouse' && e.button !== 0) return;
            e.preventDefault();
            isDragging = true;
            activePointerId = e.pointerId;
            const rectHandle = handle.getBoundingClientRect();
            dragOffsetX = Math.max(0, Math.min(e.clientX - rectHandle.left, rectHandle.width));
            handle.style.transition = 'none';
            try {
                handle.setPointerCapture(e.pointerId);
            } catch (error) {}
            moverHandle(e.clientX);
        }

        function moverArrastre(e) {
            if (!isDragging || activePointerId !== e.pointerId) return;
            if (e.cancelable) e.preventDefault();
            moverHandle(e.clientX);
        }

        function terminarArrastre(e) {
            if (!isDragging || (e && activePointerId !== null && e.pointerId !== activePointerId)) return;
            isDragging = false;
            activePointerId = null;
            handle.style.transition = '';
            try {
                if (e && handle.hasPointerCapture(e.pointerId)) {
                    handle.releasePointerCapture(e.pointerId);
                }
            } catch (error) {}
            if (isVerifiedInput.value !== "1") {
                handle.style.transform = 'translateX(0px)';
                handle.setAttribute('aria-valuenow', '0');
            }
        }

        handle.addEventListener('pointerdown', iniciarArrastre);
        handle.addEventListener('pointermove', moverArrastre);
        handle.addEventListener('pointerup', terminarArrastre);
        handle.addEventListener('pointercancel', terminarArrastre);
        window.addEventListener('pointerup', terminarArrastre);
        window.addEventListener('pointercancel', terminarArrastre);
        handle.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' || e.key === ' ' || e.key === 'ArrowRight' || e.key === 'End') {
                e.preventDefault();
                verificarIdentidad();
            }
        });
    </script>
</body>

</html>