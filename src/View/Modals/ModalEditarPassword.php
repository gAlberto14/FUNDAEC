<div id="modalEditarPassword" class="hidden fixed inset-0 z-[999] flex items-start pt-10 justify-center bg-denim/20 backdrop-blur-[2px] p-4">
    <div class="ui-modal bg-white rounded-[3rem] shadow-2xl w-full max-w-2xl p-8 lg:p-12 relative animate-in zoom-in duration-300 max-h-[90vh] overflow-y-auto">

        <button type="button" onclick="cerrarModalEditarPassword()" class="absolute top-8 right-8 text-denim/20 hover:text-denim" aria-label="Cerrar ventana">
            <i class="fas fa-times text-xl"></i>
        </button>

        <h2 class="text-2xl font-black text-denim mb-1">Actualizar credenciales</h2>
        <p class="text-[10px] font-bold text-denim/40 uppercase tracking-widest mb-8">Cambie su contraseña de acceso</p>

        <form id="form-password" class="space-y-6">
            <?= \App\Security\Csrf::field() ?>
            <div class="border-l-4 border-cerulean pl-6 space-y-6">
                <h3 class="text-xs font-black text-denim uppercase tracking-widest">Contraseña</h3>

                <div class="space-y-1.5">
                    <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Contraseña actual *</label>
                    <input type="password" name="password_actual" required
                           class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 focus:ring-cerulean/30 outline-none transition-all" />
                </div>

                <div class="space-y-1.5">
                    <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Nueva contraseña *</label>
                    <input type="password" name="password_nueva" required minlength="8" pattern="(?=.*[A-Za-z])(?=.*\d).{8,}" data-pattern-message="La contraseña debe tener al menos 8 caracteres, con letras y números."
                           class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 focus:ring-cerulean/30 outline-none transition-all" />
                </div>

                <div class="space-y-1.5">
                    <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Confirmar contraseña *</label>
                    <input type="password" name="password_confirmar" required minlength="8"
                           class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 focus:ring-cerulean/30 outline-none transition-all" />
                </div>
            </div>

            <div id="password-msg" class="hidden text-sm font-bold px-4 py-2 rounded-xl"></div>

            <div class="flex justify-end space-x-3 pt-6 border-t border-denim/10 ui-modal-footer">
                <button type="button" onclick="cerrarModalEditarPassword()"
                        class="ui-btn ui-btn-secondary">
                    Cancelar
                </button>
                <button type="submit"
                        class="ui-btn ui-btn-primary">
                    Actualizar Credenciales
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function abrirModalEditarPassword() {
    document.getElementById('modalEditarPassword').classList.remove('hidden');
}

function cerrarModalEditarPassword() {
    document.getElementById('modalEditarPassword').classList.add('hidden');
}

document.getElementById('form-password')?.addEventListener('submit', async function(e) {
    e.preventDefault();
    const form = e.target;
    const msg = document.getElementById('password-msg');
    const lastChange = document.getElementById('password-last-change');
    const submitButton = form.querySelector('button[type="submit"]');
    const nueva = form.password_nueva.value;
    const confirmar = form.password_confirmar.value;

    if (typeof window.uiLimpiarErroresFormulario === 'function') {
        window.uiLimpiarErroresFormulario(form);
    }

    if (nueva !== confirmar) {
        msg.className = 'text-sm font-bold px-4 py-2 rounded-xl bg-red-50 text-red-600 border border-red-200';
        msg.textContent = 'Las contraseñas no coinciden.';
        msg.classList.remove('hidden');
        if (typeof window.uiMostrarErrorCampo === 'function') {
            window.uiMostrarErrorCampo(form.password_confirmar, 'Las contraseñas no coinciden.');
            form.password_confirmar.focus();
        }
        return;
    }

    window.uiCargandoBoton?.(submitButton, true, 'Actualizando...');
    let json = {};
    try {
        const data = new FormData(form);
        const res = await fetch('/perfil/password', {
            method: 'POST',
            body: data,
            headers: { 'Accept': 'application/json' }
        });
        json = await res.json();
    } catch (error) {
        json = { success: false, message: 'No fue posible conectar con el servidor. Intente de nuevo.' };
    } finally {
        window.uiCargandoBoton?.(submitButton, false);
    }

    if (json.success) {
        msg.className = 'text-sm font-bold px-4 py-2 rounded-xl bg-green-50 text-green-600 border border-green-200';
        msg.textContent = json.message;
        msg.classList.remove('hidden');
        form.reset();
        if (lastChange) {
            lastChange.textContent = 'Último cambio hace 0 días.';
        }
        setTimeout(() => {
            cerrarModalEditarPassword();
            msg.classList.add('hidden');
        }, 900);
        return;
    }

    msg.className = 'text-sm font-bold px-4 py-2 rounded-xl bg-red-50 text-red-600 border border-red-200';
    msg.textContent = json.message || 'No fue posible actualizar la contraseña.';
    msg.classList.remove('hidden');
    if (typeof window.uiMarcarErrorServidor === 'function') {
        window.uiMarcarErrorServidor(form, msg.textContent);
    }
});
</script>
