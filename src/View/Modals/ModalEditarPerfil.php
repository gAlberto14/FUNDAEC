<div id="modalEditarPerfil" class="hidden fixed inset-0 z-[999] flex items-start pt-10 justify-center bg-denim/20 backdrop-blur-[2px] p-4">
    <div class="bg-white rounded-[3rem] shadow-2xl w-full max-w-2xl p-8 lg:p-12 relative animate-in zoom-in duration-300 max-h-[90vh] overflow-y-auto">
        
        <button onclick="cerrarModalEditarPerfil()" class="absolute top-8 right-8 text-denim/20 hover:text-denim">
            <i class="fas fa-times text-xl"></i>
        </button>

        <h2 class="text-2xl font-black text-denim mb-1">Editar Datos Personales</h2>
        <p class="text-[10px] font-bold text-denim/40 uppercase tracking-widest mb-8">Actualice su información de contacto</p>

        <form id="form-editar-perfil" class="space-y-8">
            <?= \App\Security\Csrf::field() ?>

            <div class="border-l-4 border-cerulean pl-6 space-y-6">
                <h3 class="text-xs font-black text-denim uppercase tracking-widest">Información Personal</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-1.5">
                        <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Primer Nombre *</label>
                        <input required name="primer_nombre" type="text" value="<?= htmlspecialchars($usuario['primer_nombre'] ?? '') ?>"
                               class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 focus:ring-cerulean/30 outline-none transition-all" />
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Segundo Nombre</label>
                        <input name="segundo_nombre" type="text" value="<?= htmlspecialchars($usuario['segundo_nombre'] ?? '') ?>"
                               class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 focus:ring-cerulean/30 outline-none transition-all" />
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Primer Apellido *</label>
                        <input required name="primer_apellido" type="text" value="<?= htmlspecialchars($usuario['primer_apellido'] ?? '') ?>"
                               class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 focus:ring-cerulean/30 outline-none transition-all" />
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Segundo Apellido</label>
                        <input name="segundo_apellido" type="text" value="<?= htmlspecialchars($usuario['segundo_apellido'] ?? '') ?>"
                               class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 focus:ring-cerulean/30 outline-none transition-all" />
                    </div>
                </div>
            </div>

            <div class="border-l-4 border-keylime pl-6 space-y-6">
                <h3 class="text-xs font-black text-denim uppercase tracking-widest">Contacto</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-1.5 md:col-span-2">
                        <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Email Corporativo *</label>
                        <input required name="correo" type="email" value="<?= htmlspecialchars($usuario['correo'] ?? '') ?>"
                               class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 focus:ring-cerulean/30 outline-none transition-all" />
                    </div>
                    <div class="space-y-1.5 md:col-span-2">
                        <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Teléfono</label>
                        <input name="telefono" type="tel" value="<?= htmlspecialchars($usuario['telefono'] ?? '') ?>" placeholder="Ej: +57 312 445 0092"
                               class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 focus:ring-cerulean/30 outline-none transition-all" />
                    </div>
                </div>
            </div>

            <div id="perfil-msg" class="hidden text-sm font-bold px-4 py-2 rounded-xl"></div>

            <div class="flex justify-end space-x-3 pt-6 border-t border-denim/10">
                <button type="button" onclick="cerrarModalEditarPerfil()" 
                        class="px-6 py-3 bg-eggshell text-denim font-black rounded-lg text-[10px] uppercase tracking-widest hover:bg-denim/5 transition-all">
                    Cancelar
                </button>
                <button type="submit" 
                        class="px-10 py-3 bg-denim text-white rounded-lg text-[10px] font-black uppercase tracking-widest shadow-xl hover:scale-[1.02] active:scale-95 transition-all">
                    Guardar Cambios
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function abrirModalEditarPerfil() {
    document.getElementById('modalEditarPerfil').classList.remove('hidden');
}
function cerrarModalEditarPerfil() {
    document.getElementById('modalEditarPerfil').classList.add('hidden');
}

document.getElementById('form-editar-perfil')?.addEventListener('submit', async function(e) {
    e.preventDefault();
    const form = e.target;
    const msg = document.getElementById('perfil-msg');
    const data = new FormData(form);

    const res = await fetch('/perfil/datos', {
        method: 'POST',
        body: data,
        headers: { 'Accept': 'application/json' }
    });
    const json = await res.json();

    if (json.success) {
        msg.className = 'text-sm font-bold px-4 py-2 rounded-xl bg-green-50 text-green-600 border border-green-200';
        msg.textContent = json.message;
        msg.classList.remove('hidden');
        setTimeout(() => location.reload(), 1000);
    } else {
        msg.className = 'text-sm font-bold px-4 py-2 rounded-xl bg-red-50 text-red-600 border border-red-200';
        msg.textContent = json.message;
        msg.classList.remove('hidden');
    }
});
</script>
