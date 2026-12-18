<div id="global-modal" class="hidden fixed inset-0 z-[100] flex items-center justify-center p-4">
    <div class="absolute inset-0 bg-denim/60 backdrop-blur-[2px]" onclick="closeModal()"></div>
    
    <div class="ui-modal relative bg-white w-full max-w-2xl rounded-2xl shadow-2xl border border-denim/20 overflow-hidden animate-in zoom-in-95 duration-300">
        <div class="flex items-center justify-between p-5 border-b border-denim/10 bg-eggshell/40">
            <h3 id="modal-title" class="text-sm font-black text-denim uppercase tracking-widest">Título</h3>
            <button type="button" onclick="closeModal()" class="p-1.5 rounded-lg hover:bg-denim/10 text-denim transition-colors" aria-label="Cerrar ventana">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div id="modal-body" class="p-6 max-h-[75vh] overflow-y-auto custom-scrollbar">
            </div>
    </div>
</div>

<script>
    function openModal(title, content) {
        document.getElementById('modal-title').innerText = title;
        document.getElementById('modal-body').innerHTML = content;
        document.getElementById('global-modal').classList.remove('hidden');
    }
    function closeModal() {
        document.getElementById('global-modal').classList.add('hidden');
    }
</script>