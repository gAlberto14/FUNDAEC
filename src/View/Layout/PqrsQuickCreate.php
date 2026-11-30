<button type="button"
        onclick="abrirModalCrearPqrs()"
        title="Nueva PQRS"
        aria-label="Crear nueva PQRS"
        class="fixed bottom-6 right-6 z-[85] w-16 h-16 rounded-full bg-denim text-white shadow-2xl shadow-denim/30 hover:scale-105 transition-all border-2 border-white/60 flex items-center justify-center">
    <i class="far fa-message text-xl"></i>
    <span class="absolute -top-1 -right-1 bg-cerulean text-white text-[9px] font-black uppercase tracking-wider px-2 py-0.5 rounded-full border border-white/70">
        PQRS
    </span>
</button>

<div id="modalCrearPqrsOverlay" class="hidden fixed inset-0 z-[120] bg-denim/40 backdrop-blur-[2px]" onclick="cerrarModalCrearPqrs()"></div>
<div id="modalCrearPqrs" class="hidden fixed inset-0 z-[130] flex items-center justify-center p-4">
    <div class="bg-white rounded-[2rem] shadow-2xl w-full max-w-2xl max-h-[86vh] overflow-hidden border border-denim/10">
        <div class="bg-white border-b border-denim/10 px-8 py-6 flex items-center justify-between">
            <div>
                <h3 class="text-xl font-black text-denim uppercase tracking-wider">Nueva Solicitud PQRS</h3>
                <p class="text-[10px] font-black text-denim/40 uppercase tracking-widest mt-1">Registro rapido de peticiones</p>
            </div>
            <button type="button" onclick="cerrarModalCrearPqrs()" class="text-denim hover:text-cerulean p-2">
                <i class="fas fa-times text-2xl"></i>
            </button>
        </div>

        <div class="modal-scrollbar overflow-y-auto max-h-[calc(86vh-92px)] pr-2 mr-2 mt-4">
            <form id="form-crear-pqrs" class="p-8 space-y-6">
                <?= \App\Security\Csrf::field() ?>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Tipo *</label>
                        <select name="tipo" required class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 focus:ring-cerulean/30 outline-none">
                            <option value="">Seleccionar...</option>
                            <option value="Peticion">Peticion</option>
                            <option value="Queja">Queja</option>
                            <option value="Reclamo">Reclamo</option>
                            <option value="Sugerencia">Sugerencia</option>
                        </select>
                    </div>
                    <div>
                        <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Prioridad *</label>
                        <select name="prioridad" required class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 focus:ring-cerulean/30 outline-none">
                            <option value="Normal">Normal</option>
                            <option value="Urgente">Urgente</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Categoria</label>
                    <select name="categoria" required class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 focus:ring-cerulean/30 outline-none">
                        <option value="">Seleccionar...</option>
                        <option value="Hardware">Hardware</option>
                        <option value="Software">Software</option>
                        <option value="Infraestructura">Infraestructura</option>
                        <option value="Red y conectividad">Red y conectividad</option>
                        <option value="Accesos y cuentas">Accesos y cuentas</option>
                        <option value="Licencias">Licencias</option>
                        <option value="Mantenimiento">Mantenimiento</option>
                        <option value="Otro">Otro</option>
                    </select>
                </div>

                <div>
                    <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Mensaje *</label>
                    <textarea name="mensaje" rows="5" required
                              placeholder="Describa su solicitud con el mayor detalle posible..."
                              class="w-full bg-eggshell/40 border border-denim/20 rounded-lg px-4 py-3.5 text-sm font-bold text-denim focus:ring-2 focus:ring-cerulean/30 outline-none resize-none"></textarea>
                </div>

                <div>
                    <input type="file" id="crear-pqrs-imagenes" name="mensaje_imagenes[]" accept="image/png,image/jpeg,image/webp" multiple class="hidden">
                    <div class="space-y-2">
                        <label for="crear-pqrs-imagenes" class="inline-flex items-center gap-3 px-5 py-3 bg-white border border-denim/15 text-denim rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-eggshell transition-all cursor-pointer">
                            <i class="fas fa-paperclip"></i>
                            <span>Adjuntar Imagenes</span>
                        </label>
                        <p class="text-[11px] font-bold text-denim/50">Maximo 4 imagenes, hasta 5 MB cada una.</p>
                        <p id="crear-pqrs-imagenes-label" class="text-xs font-bold text-denim/55"></p>
                    </div>
                    <div id="crear-pqrs-imagenes-list" class="mt-3 grid grid-cols-2 sm:grid-cols-4 gap-3"></div>
                </div>

                <div id="crear-pqrs-msg" class="hidden text-sm font-bold px-4 py-3 rounded-xl"></div>

                <div class="flex justify-end gap-3 pt-4 border-t border-denim/10">
                    <button type="button" onclick="cerrarModalCrearPqrs()"
                            class="px-6 py-3 bg-eggshell text-denim font-black rounded-lg text-[10px] uppercase tracking-widest hover:bg-denim/5 transition-all">
                        Cancelar
                    </button>
                    <button type="submit"
                            class="px-10 py-3 bg-denim text-white rounded-lg text-[10px] font-black uppercase tracking-widest shadow-xl hover:scale-[1.02] active:scale-95 transition-all">
                        Crear PQRS
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
const CREAR_PQRS_MAX_IMAGENES = 4;
const CREAR_PQRS_MAX_MB = 5;
let crearPqrsSelectedFiles = [];

function renderImagenesCrearPqrs() {
    const cont = document.getElementById('crear-pqrs-imagenes-list');
    const label = document.getElementById('crear-pqrs-imagenes-label');
    if (!cont || !label) return;

    cont.innerHTML = '';
    crearPqrsSelectedFiles.forEach((file, idx) => {
        const url = URL.createObjectURL(file);
        const card = document.createElement('div');
        card.className = 'relative group rounded-xl overflow-hidden border border-denim/10 bg-white';
        card.innerHTML = `
            <img src="${url}" alt="Adjunto PQRS" class="w-full h-20 object-cover">
            <button type="button" class="absolute top-1 right-1 w-6 h-6 rounded-full bg-red-500 text-white text-xs hidden group-hover:flex items-center justify-center" title="Quitar imagen">✕</button>
        `;
        card.querySelector('button')?.addEventListener('click', () => {
            crearPqrsSelectedFiles.splice(idx, 1);
            renderImagenesCrearPqrs();
        });
        cont.appendChild(card);
    });

    label.textContent = crearPqrsSelectedFiles.length > 0
        ? `Imagenes seleccionadas: ${crearPqrsSelectedFiles.length}/${CREAR_PQRS_MAX_IMAGENES}`
        : '';
}

function abrirModalCrearPqrs() {
    document.getElementById('modalCrearPqrsOverlay')?.classList.remove('hidden');
    document.getElementById('modalCrearPqrs')?.classList.remove('hidden');
}

function cerrarModalCrearPqrs() {
    document.getElementById('modalCrearPqrsOverlay')?.classList.add('hidden');
    document.getElementById('modalCrearPqrs')?.classList.add('hidden');
}

document.getElementById('form-crear-pqrs')?.addEventListener('submit', async function(e) {
    e.preventDefault();
    const form = e.target;
    const msg = document.getElementById('crear-pqrs-msg');
    const data = new FormData(form);
    data.delete('mensaje_imagenes[]');
    crearPqrsSelectedFiles.forEach((file) => data.append('mensaje_imagenes[]', file));
    data.append('_ajax', '1');

    try {
        const res = await fetch('/pqrs/crear', {
            method: 'POST',
            body: data,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        });
        const text = await res.text();
        let json = null;
        try {
            json = JSON.parse(text);
        } catch (err) {
            json = { success: false, message: 'Respuesta invalida del servidor' };
        }

        if (!json.success) {
            msg.className = 'text-sm font-bold px-4 py-3 rounded-xl bg-red-50 text-red-600 border border-red-200';
            msg.textContent = json.message || 'No fue posible crear la PQRS';
            msg.classList.remove('hidden');
            return;
        }

        msg.className = 'text-sm font-bold px-4 py-3 rounded-xl bg-green-50 text-green-600 border border-green-200';
        msg.textContent = (json.message || 'PQRS creada correctamente') + (json.codigo ? ` (${json.codigo})` : '');
        msg.classList.remove('hidden');
        form.reset();
        crearPqrsSelectedFiles = [];
        renderImagenesCrearPqrs();

        setTimeout(() => {
            cerrarModalCrearPqrs();
            location.reload();
        }, 700);
    } catch (error) {
        msg.className = 'text-sm font-bold px-4 py-3 rounded-xl bg-red-50 text-red-600 border border-red-200';
        msg.textContent = 'Error de conexion al crear la PQRS';
        msg.classList.remove('hidden');
    }
});

document.getElementById('crear-pqrs-imagenes')?.addEventListener('change', function() {
    const msg = document.getElementById('crear-pqrs-msg');
    if (!this.files || this.files.length === 0) return;

    let agregadas = 0;
    const disponibles = CREAR_PQRS_MAX_IMAGENES - crearPqrsSelectedFiles.length;
    if (disponibles <= 0) {
        msg.className = 'text-sm font-bold px-4 py-3 rounded-xl bg-red-50 text-red-600 border border-red-200';
        msg.textContent = `Maximo ${CREAR_PQRS_MAX_IMAGENES} imagenes por solicitud`;
        msg.classList.remove('hidden');
        this.value = '';
        return;
    }

    for (const file of this.files) {
        if (agregadas >= disponibles) break;
        const ext = (file.name.split('.').pop() || '').toLowerCase();
        if (!['jpg', 'jpeg', 'png', 'webp'].includes(ext)) {
            msg.className = 'text-sm font-bold px-4 py-3 rounded-xl bg-red-50 text-red-600 border border-red-200';
            msg.textContent = 'Formato no permitido. Use JPG, JPEG, PNG o WEBP';
            msg.classList.remove('hidden');
            continue;
        }
        const maxBytes = CREAR_PQRS_MAX_MB * 1024 * 1024;
        if (file.size > maxBytes) {
            msg.className = 'text-sm font-bold px-4 py-3 rounded-xl bg-red-50 text-red-600 border border-red-200';
            msg.textContent = `Cada imagen debe pesar maximo ${CREAR_PQRS_MAX_MB} MB`;
            msg.classList.remove('hidden');
            continue;
        }
        crearPqrsSelectedFiles.push(file);
        agregadas++;
    }

    if ((this.files.length > disponibles) && msg) {
        msg.className = 'text-sm font-bold px-4 py-3 rounded-xl bg-amber-50 text-amber-700 border border-amber-200';
        msg.textContent = `Solo se agregaron ${disponibles} imagen(es). Limite: ${CREAR_PQRS_MAX_IMAGENES}`;
        msg.classList.remove('hidden');
    }

    this.value = '';
    renderImagenesCrearPqrs();
});
</script>
