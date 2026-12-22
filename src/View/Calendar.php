<?php
$modulo = "Epicentro Operativo";
$rolCalendar = (string) ($_SESSION['user_role'] ?? '');
$puedeCrearCalendario = \App\Security\Permisos::puede('calendario.crear', $rolCalendar);
$puedeEditarCalendario = \App\Security\Permisos::puede('calendario.editar', $rolCalendar);
$puedeEliminarCalendario = \App\Security\Permisos::puede('calendario.eliminar', $rolCalendar);

function calendarTipoBadge($type)
{
    switch ((string) $type) {
        case 'loan':
            return 'Prestamo';
        case 'maintenance':
            return 'Mantenimiento';
        case 'overdue':
            return 'Mora';
        case 'audit':
            return 'Auditoria';
        case 'finished':
            return 'Finalizado';
        default:
            return 'Operacion';
    }
}

function calendarTipoDot($type)
{
    switch ((string) $type) {
        case 'loan':
            return 'bg-cerulean';
        case 'maintenance':
            return 'bg-keylime';
        case 'overdue':
            return 'bg-red-500';
        case 'finished':
            return 'bg-gray-300';
        default:
            return 'bg-denim';
    }
}

$eventosJson = $eventosJson ?? '[]';
?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.css">
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/locales-all.global.min.js"></script>

<style>
    #calendar-main .fc {
        font-family: inherit;
    }

    #calendar-main .fc-col-header-cell-cushion,
    #calendar-main .fc-timegrid-axis-cushion {
        text-transform: uppercase;
        letter-spacing: .12em;
        font-size: 10px;
        font-weight: 900;
        color: #0f2b57;
        text-decoration: none;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 2px;
        padding-top: 1px;
        padding-bottom: 1px;
    }

    #calendar-main .fc-col-header-cell {
        height: 56px;
    }

    #calendar-main .fc-timegrid-slot-label-cushion {
        font-size: 13px;
        font-weight: 900;
        color: #0f2b57;
        letter-spacing: .02em;
        line-height: 1;
        text-transform: uppercase;
    }

    #calendar-main .fc-timegrid-slot {
        height: 7.5rem;
    }

    #calendar-main .fc-timegrid-axis-frame {
        min-height: 7.5rem;
    }

    #calendar-main .fc-theme-standard td,
    #calendar-main .fc-theme-standard th,
    #calendar-main .fc-scrollgrid {
        border-color: #d4d8df !important;
    }

    #calendar-main .fc-timegrid-axis {
        width: 98px !important;
        background: #f6f7f9;
    }

    #calendar-main .fc-event {
        border-radius: 16px !important;
        border-width: 1px !important;
        padding: 0 !important;
        overflow: hidden;
        box-shadow: 0 3px 10px rgba(15, 43, 87, 0.14);
    }

    #calendar-main .fc-timegrid-event-harness {
        margin-left: 4px;
        margin-right: 4px;
    }

    #calendar-main .fc-event-main {
        padding: 9px 10px !important;
    }

    #calendar-main .fc-col-header-cell[data-date],
    #calendar-main .fc-timegrid-axis,
    #calendar-main .fc-timegrid-slot-label,
    #calendar-main .fc-timegrid-slot-label-cushion {
        cursor: pointer;
    }

    #calendar-main .fc-col-header-cell.cal-selected-day-header {
        box-shadow: inset 0 0 0 2px #0ea5e9;
        background: #e0f2fe;
        position: relative;
        z-index: 2;
    }

    #calendar-main .fc-timegrid-col.cal-selected-day-column {
        background: rgba(14, 165, 233, 0.05);
        box-shadow: inset 2px 0 0 #0ea5e9, inset -2px 0 0 #0ea5e9;
    }

    #calendar-main .fc-timegrid-slots tr.cal-selected-time-row > td {
        background: rgba(15, 43, 87, 0.05);
    }

    #calendar-main .fc-timegrid-slots tr.cal-selected-time-row > td:first-child {
        box-shadow: inset 2px 0 0 #0f2b57, inset 0 2px 0 #0f2b57, inset 0 -2px 0 #0f2b57;
    }

    #calendar-main .fc-timegrid-slots tr.cal-selected-time-row > td:not(:first-child):not(:last-child) {
        box-shadow: inset 0 2px 0 #0f2b57, inset 0 -2px 0 #0f2b57;
    }

    #calendar-main .fc-timegrid-slots tr.cal-selected-time-row > td:last-child {
        box-shadow: inset -2px 0 0 #0f2b57, inset 0 2px 0 #0f2b57, inset 0 -2px 0 #0f2b57;
    }

    #calendar-now-line-global {
        position: absolute;
        left: 0;
        right: 0;
        height: 2px;
        background: #dc2626;
        z-index: 30;
        pointer-events: none;
    }

    #calendar-now-line-global::before {
        content: '';
        position: absolute;
        left: 0;
        top: -4px;
        width: 10px;
        height: 10px;
        border-radius: 9999px;
        background: #dc2626;
    }

    .cal-card-time {
        font-size: 10px;
        font-weight: 900;
        letter-spacing: .04em;
        text-transform: uppercase;
        opacity: .95;
    }

    .cal-card-title {
        font-size: 12px;
        font-weight: 900;
        line-height: 1.25;
        margin-top: 4px;
        margin-bottom: 6px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .cal-card-foot {
        display: flex;
        align-items: center;
        gap: 6px;
        border-top: 1px solid rgba(15, 43, 87, .15);
        padding-top: 6px;
        font-size: 10px;
        font-weight: 800;
        opacity: .95;
    }

    .calendar-mini-day {
        width: 1.9rem;
        height: 1.9rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: .6rem;
        font-size: 11px;
        font-weight: 800;
        cursor: pointer;
        transition: all .2s ease;
    }

    .calendar-mini-day:hover {
        background: rgba(255, 255, 255, .28);
        color: #d9f99d;
    }

    .calendar-mini-day.week-hover {
        background: rgba(255, 255, 255, .16);
        color: #f8fafc;
    }

    .calendar-mini-day.week-selected {
        background: rgba(217, 249, 157, .92);
        color: #1e293b;
        box-shadow: 0 4px 12px rgba(15, 43, 87, .25);
    }

    #calendar-panel.calendar-panel-expanded {
        position: fixed;
        inset: 0.9rem;
        z-index: 85;
        width: auto;
        height: auto;
        max-height: none;
        border-radius: 1.25rem;
        box-shadow: 0 28px 65px rgba(15, 43, 87, .32);
    }

    #calendar-panel.calendar-panel-expanded #calendar-main {
        height: calc(100vh - 10rem);
    }
</style>

<div class="flex h-full relative overflow-hidden bg-eggshell">
    <div class="flex-1 flex flex-col space-y-6 p-4 lg:p-6 overflow-y-auto custom-scrollbar">
        <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-4">
            <div class="space-y-1">
                <h1 class="text-3xl font-black text-denim tracking-tight"><?= $modulo ?></h1>
                <p class="text-[11px] font-bold text-denim/70 uppercase tracking-widest">Logistica · Mantenimiento · Auditoria</p>
            </div>

            <?php if ($puedeCrearCalendario): ?>
                <button type="button" onclick="abrirModalNuevaOperacion()"
                    class="flex items-center space-x-2 px-6 py-3 bg-denim text-white rounded-lg font-black text-[10px] uppercase tracking-widest shadow-lg hover:brightness-110 active:scale-95 transition-all">
                    <i class="fas fa-plus text-xs"></i>
                    <span>Programar Operacion</span>
                </button>
            <?php endif; ?>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <div class="lg:col-span-3 space-y-6 lg:sticky lg:top-0">
                <div class="bg-denim text-white p-6 rounded-2xl shadow-xl relative overflow-hidden">
                    <div class="relative z-10">
                        <div class="flex justify-between items-center mb-6">
                            <h3 id="mini-month-label" class="text-[10px] font-black uppercase tracking-widest text-keylime">Mes</h3>
                            <div class="flex space-x-2">
                                <button type="button" id="mini-prev" aria-label="Mes anterior" class="p-1 hover:bg-white/10 rounded-lg">
                                    <i class="fas fa-chevron-left text-xs" aria-hidden="true"></i>
                                </button>
                                <button type="button" id="mini-next" aria-label="Mes siguiente" class="p-1 hover:bg-white/10 rounded-lg">
                                    <i class="fas fa-chevron-right text-xs" aria-hidden="true"></i>
                                </button>
                            </div>
                        </div>
                        <div id="mini-calendar-grid" class="grid grid-cols-7 gap-y-2 text-center"></div>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl border border-denim/20 shadow-sm space-y-4">
                    <h3 class="text-[10px] font-black uppercase tracking-widest text-denim">Próximas acciones</h3>
                    <div class="space-y-3">
                        <?php if (!empty($proximasAcciones)): ?>
                            <?php foreach ($proximasAcciones as $acc): ?>
                                <button type="button"
                                    class="js-upcoming-event w-full text-left flex items-center space-x-3 group cursor-pointer border-b border-denim/10 pb-2 last:border-0"
                                    data-event-id="<?= htmlspecialchars((string) ($acc['id'] ?? '')) ?>">
                                    <div class="w-1.5 h-1.5 rounded-full <?= calendarTipoDot($acc['type'] ?? '') ?>"></div>
                                    <div class="min-w-0">
                                        <span class="text-[11px] font-bold text-denim/90 block truncate"><?= htmlspecialchars((string) ($acc['title'] ?? 'Operacion')) ?></span>
                                        <span class="text-[9px] font-black text-denim/40 uppercase tracking-widest"><?= htmlspecialchars(calendarTipoBadge($acc['type'] ?? '')) ?></span>
                                    </div>
                                </button>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-[11px] font-bold text-denim/50">No hay acciones próximas.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div id="calendar-panel" class="lg:col-span-9 bg-white rounded-3xl border border-denim/20 shadow-xl overflow-hidden flex flex-col h-[730px]">
                <div class="p-6 border-b border-denim/20 flex items-center justify-between bg-eggshell/40">
                    <div class="flex items-center space-x-3 text-denim/80">
                        <div class="w-1.5 h-1.5 rounded-full bg-red-600 animate-pulse"></div>
                        <span class="text-[10px] font-black uppercase tracking-widest">Monitoreo Operativo</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <span id="cal-week-label" class="text-xs font-black text-denim uppercase tracking-tight">Semana</span>
                        <button type="button" id="btn-toggle-calendar-size"
                            class="inline-flex items-center gap-2 px-3 py-2 rounded-xl bg-denim text-white text-[10px] font-black uppercase tracking-widest hover:brightness-110 transition-all">
                            <i id="btn-toggle-calendar-size-icon" class="fas fa-expand"></i>
                            <span id="btn-toggle-calendar-size-text">Expandir</span>
                        </button>
                    </div>
                </div>

                <div id="calendar-main" class="flex-1 p-4"></div>
            </div>
        </div>
    </div>
</div>

<div id="calendar-drawer-overlay" class="hidden fixed inset-0 bg-denim/40 backdrop-blur-[2px] z-[90]"></div>
<aside id="calendar-drawer" class="fixed inset-y-0 right-0 w-full sm:w-[410px] bg-white shadow-2xl z-[100] border-l border-denim/10 transform translate-x-full transition-transform duration-500 flex flex-col">
    <div class="p-8 flex items-center justify-between border-b border-denim/10 shrink-0">
        <div class="flex items-center space-x-3">
            <div id="drawer-icon-box" class="w-10 h-10 rounded-xl bg-denim text-white flex items-center justify-center">
                <i class="fas fa-calendar-check text-sm"></i>
            </div>
            <h3 class="text-lg font-black text-denim tracking-tight">Detalle Operativo</h3>
        </div>
        <button type="button" onclick="cerrarDrawerCalendario()" class="p-2 text-denim/50 hover:text-denim" aria-label="Cerrar ventana">
            <i class="fas fa-times text-lg"></i>
        </button>
    </div>

    <div class="flex-1 p-8 space-y-5 overflow-y-auto modal-scrollbar">
        <div class="p-4 bg-eggshell/50 rounded-xl border border-denim/10">
            <p class="text-[9px] font-black text-denim/50 uppercase tracking-widest mb-1">Titulo del Evento</p>
            <p id="drawer-title" class="text-base font-black text-denim">-</p>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div class="p-4 bg-eggshell/50 rounded-xl border border-denim/10">
                <p class="text-[9px] font-black text-denim/50 uppercase tracking-widest mb-1">Responsable</p>
                <p id="drawer-responsible" class="text-xs font-bold text-denim">-</p>
            </div>
            <div class="p-4 bg-eggshell/50 rounded-xl border border-denim/10">
                <p class="text-[9px] font-black text-denim/50 uppercase tracking-widest mb-1">Ubicacion</p>
                <p id="drawer-location" class="text-xs font-bold text-denim">-</p>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div class="p-4 bg-eggshell/50 rounded-xl border border-denim/10">
                <p class="text-[9px] font-black text-denim/50 uppercase tracking-widest mb-1">Activo / Ref</p>
                <p id="drawer-item" class="text-xs font-bold text-denim">-</p>
            </div>
            <div class="p-4 bg-eggshell/50 rounded-xl border border-denim/10">
                <p class="text-[9px] font-black text-denim/50 uppercase tracking-widest mb-1">Categoría</p>
                <p id="drawer-category" class="text-xs font-bold text-denim">-</p>
            </div>
        </div>

        <div class="p-4 bg-eggshell/50 rounded-xl border border-denim/10">
            <p class="text-[9px] font-black text-denim/50 uppercase tracking-widest mb-1">Horario</p>
            <p id="drawer-time" class="text-xs font-bold text-denim">-</p>
        </div>

        <div class="p-4 bg-eggshell/50 rounded-xl border border-denim/10">
            <p class="text-[9px] font-black text-denim/50 uppercase tracking-widest mb-1">Detalle</p>
            <p id="drawer-reason" class="text-xs font-medium text-denim/80 whitespace-pre-wrap">Sin observaciones.</p>
        </div>
    </div>

    <div class="p-8 border-t border-denim/10 shrink-0 space-y-3">
        <button id="drawer-confirm-btn" type="button"
            class="w-full py-4 bg-denim text-white rounded-lg text-[10px] font-black uppercase tracking-widest shadow-md flex items-center justify-center space-x-2 transition-all active:scale-95">
            <i class="fas fa-check-circle text-sm"></i>
            <span>Confirmar Ejecucion</span>
        </button>

        <?php if ($puedeEditarCalendario || $puedeEliminarCalendario): ?>
        <div id="drawer-operacion-actions" class="hidden grid grid-cols-2 gap-3">
            <?php if ($puedeEditarCalendario): ?>
            <button id="drawer-edit-btn" type="button"
                class="py-3 bg-cerulean text-white rounded-lg text-[10px] font-black uppercase tracking-widest shadow-md flex items-center justify-center space-x-2 transition-all active:scale-95">
                <i class="fas fa-pen text-xs"></i>
                <span>Editar</span>
            </button>
            <?php endif; ?>
            <?php if ($puedeEliminarCalendario): ?>
            <button id="drawer-delete-btn" type="button"
                class="py-3 bg-red-600 text-white rounded-lg text-[10px] font-black uppercase tracking-widest shadow-md flex items-center justify-center space-x-2 transition-all active:scale-95">
                <i class="fas fa-trash text-xs"></i>
                <span>Eliminar</span>
            </button>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>
</aside>

<div id="modal-operacion-overlay" class="hidden fixed inset-0 bg-denim/45 backdrop-blur-[2px] z-[110]"></div>
<div id="modal-operacion" class="hidden fixed inset-0 z-[120] flex items-center justify-center p-4">
    <div class="ui-modal bg-white rounded-[2rem] shadow-2xl w-full max-w-2xl max-h-[88vh] overflow-hidden border border-denim/10">
        <div class="px-8 py-6 border-b border-denim/10 flex items-center justify-between">
            <h3 id="modal-operacion-title" class="text-xl font-black text-denim uppercase tracking-wider">Programar Operacion</h3>
            <button type="button" onclick="cerrarModalNuevaOperacion()" class="text-denim hover:text-cerulean p-2" aria-label="Cerrar ventana">
                <i class="fas fa-times text-2xl"></i>
            </button>
        </div>
        <div class="modal-scrollbar overflow-y-auto max-h-[calc(88vh-92px)] p-8">
            <form id="form-nueva-operacion" action="/calendar/operaciones/guardar" method="POST" class="space-y-6">
                <?= \App\Security\Csrf::field() ?>
                <input type="hidden" name="id_operacion" id="operacion-id-input" value="">
                <div class="space-y-1.5">
                    <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Referencia de Activo *</label>
                    <input type="text" name="title" required placeholder="Nombre o código del equipo"
                        class="w-full bg-eggshell/50 border border-denim/20 rounded-lg px-4 py-4 text-sm font-bold text-denim outline-none focus:ring-2 focus:ring-cerulean/25">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Responsable *</label>
                        <input type="text" name="responsible" required
                            class="w-full bg-eggshell/50 border border-denim/20 rounded-lg px-4 py-4 text-sm font-bold text-denim outline-none focus:ring-2 focus:ring-cerulean/25">
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Ubicacion</label>
                        <input type="text" name="location" placeholder="Sede / Salon"
                            class="w-full bg-eggshell/50 border border-denim/20 rounded-lg px-4 py-4 text-sm font-bold text-denim outline-none focus:ring-2 focus:ring-cerulean/25">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="space-y-1.5">
                        <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Fecha *</label>
                        <input type="date" name="date" required
                            class="w-full bg-eggshell/50 border border-denim/20 rounded-lg px-4 py-4 text-sm font-bold text-denim outline-none focus:ring-2 focus:ring-cerulean/25">
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Hora Inicio *</label>
                        <input type="time" name="time_start" required
                            class="w-full bg-eggshell/50 border border-denim/20 rounded-lg px-4 py-4 text-sm font-bold text-denim outline-none focus:ring-2 focus:ring-cerulean/25">
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Hora Fin *</label>
                        <input type="time" name="time_end" required
                            class="w-full bg-eggshell/50 border border-denim/20 rounded-lg px-4 py-4 text-sm font-bold text-denim outline-none focus:ring-2 focus:ring-cerulean/25">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Tipo de Acción *</label>
                        <select name="type" required
                            class="w-full bg-eggshell/50 border border-denim/20 rounded-lg px-4 py-4 text-sm font-bold text-denim outline-none focus:ring-2 focus:ring-cerulean/25">
                            <option value="maintenance">Mantenimiento</option>
                            <option value="audit">Otro</option>
                        </select>
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Categoría</label>
                        <input type="text" name="category" placeholder="General"
                            class="w-full bg-eggshell/50 border border-denim/20 rounded-lg px-4 py-4 text-sm font-bold text-denim outline-none focus:ring-2 focus:ring-cerulean/25">
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label class="text-[10px] font-black text-denim/90 uppercase tracking-widest ml-1">Detalle / Motivo</label>
                    <textarea name="reason" rows="3"
                        class="w-full bg-eggshell/50 border border-denim/20 rounded-lg px-4 py-3 text-sm font-medium text-denim resize-none outline-none focus:ring-2 focus:ring-cerulean/25"
                        placeholder="Descripcion corta de la operacion"></textarea>
                </div>

                <div class="flex justify-end space-x-3 pt-6 border-t border-denim/10 ui-modal-footer">
                    <button type="button" onclick="cerrarModalNuevaOperacion()"
                        class="px-8 py-3.5 bg-eggshell text-denim font-black rounded-lg text-[10px] uppercase tracking-widest">
                        Cancelar
                    </button>
                    <button type="submit"
                        id="modal-operacion-submit"
                        class="px-10 py-3.5 bg-denim text-white rounded-lg text-[10px] font-black uppercase tracking-widest shadow-lg">
                        Programar Operacion
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<form id="form-eliminar-operacion" action="/calendar/operaciones/eliminar" method="POST" class="hidden">
    <?= \App\Security\Csrf::field() ?>
    <input type="hidden" name="id_operacion" id="delete-operacion-id-input" value="">
</form>

<script>
const calendarSeedEvents = <?= $eventosJson ?: '[]' ?>;
let calendarInstance = null;
let selectedCalendarEvent = null;
let miniCursor = new Date();
let calendarExpanded = false;
let selectedMiniWeekKey = null;
let modoEdicionOperacion = false;
let selectedCalendarDate = '';
let selectedCalendarTime = '';
let selectedCalendarDayOfWeek = null;

function paletteByType(type) {
    const oscuro = document.documentElement.classList.contains('dark');
    switch (type) {
        case 'loan':
            return { bg: '#0369a1', border: '#0369a1', text: '#ffffff' };
        case 'maintenance':
            return { bg: '#d9f99d', border: '#d9f99d', text: '#1e293b' };
        case 'audit':
            return oscuro
                ? { bg: '#1e293b', border: '#475569', text: '#f8fafc' }
                : { bg: '#1e293b', border: '#1e293b', text: '#ffffff' };
        case 'overdue':
            return { bg: '#dc2626', border: '#b91c1c', text: '#ffffff' };
        case 'finished':
            return oscuro
                ? { bg: '#334155', border: '#475569', text: '#e2e8f0' }
                : { bg: '#f1f5f9', border: '#cbd5e1', text: '#475569' };
        default:
            return oscuro
                ? { bg: '#1e293b', border: '#475569', text: '#ffffff' }
                : { bg: '#1e293b', border: '#1e293b', text: '#ffffff' };
    }
}

function buildCalendarEvents(events) {
    return (Array.isArray(events) ? events : []).map((ev) => {
        const pal = paletteByType(ev.type);
        return {
            id: ev.id,
            title: ev.title,
            start: ev.start,
            end: ev.end,
            backgroundColor: pal.bg,
            borderColor: pal.border,
            textColor: pal.text,
            extendedProps: ev
        };
    });
}

function clearCalendarRowColSelection() {
    document.querySelectorAll('#calendar-main .cal-selected-day-header').forEach((el) => {
        el.classList.remove('cal-selected-day-header');
    });
    document.querySelectorAll('#calendar-main .cal-selected-day-column').forEach((el) => {
        el.classList.remove('cal-selected-day-column');
    });
    document.querySelectorAll('#calendar-main .cal-selected-time-row').forEach((el) => {
        el.classList.remove('cal-selected-time-row');
    });
}

function dayOfWeekFromIsoDate(isoDate) {
    const raw = String(isoDate || '').trim();
    if (!/^\d{4}-\d{2}-\d{2}$/.test(raw)) return null;
    const parts = raw.split('-').map((v) => parseInt(v, 10));
    if (parts.length !== 3 || parts.some((n) => Number.isNaN(n))) return null;
    const dateObj = new Date(parts[0], parts[1] - 1, parts[2]);
    return Number.isNaN(dateObj.getTime()) ? null : dateObj.getDay();
}

function syncSelectedDateForCurrentView() {
    if (selectedCalendarDate === '' && selectedCalendarDayOfWeek === null) return;

    const headers = Array.from(document.querySelectorAll('#calendar-main .fc-col-header-cell[data-date]'));
    if (headers.length === 0) return;

    const existsInView = headers.some((el) => (el.getAttribute('data-date') || '') === selectedCalendarDate);
    if (existsInView) return;

    if (selectedCalendarDayOfWeek === null) {
        selectedCalendarDate = '';
        return;
    }

    const sameWeekdayHeader = headers.find((el) => {
        const dateIso = el.getAttribute('data-date') || '';
        return dayOfWeekFromIsoDate(dateIso) === selectedCalendarDayOfWeek;
    });

    selectedCalendarDate = sameWeekdayHeader ? (sameWeekdayHeader.getAttribute('data-date') || '') : '';
}

function applyCalendarRowColSelection() {
    syncSelectedDateForCurrentView();
    clearCalendarRowColSelection();

    if (selectedCalendarDate) {
        document.querySelectorAll(`#calendar-main .fc-col-header-cell[data-date="${selectedCalendarDate}"]`).forEach((el) => {
            el.classList.add('cal-selected-day-header');
        });
        document.querySelectorAll(`#calendar-main .fc-timegrid-col[data-date="${selectedCalendarDate}"]`).forEach((el) => {
            el.classList.add('cal-selected-day-column');
        });
    }

    if (selectedCalendarTime) {
        document.querySelectorAll(`#calendar-main .fc-timegrid-slot-lane[data-time="${selectedCalendarTime}"]`).forEach((lane) => {
            lane.closest('tr')?.classList.add('cal-selected-time-row');
        });
    }
}

function weekRangeLabel(startDate) {
    if (!(startDate instanceof Date)) return '';
    const start = new Date(startDate);
    const meses = ['ENE', 'FEB', 'MAR', 'ABR', 'MAY', 'JUN', 'JUL', 'AGO', 'SEP', 'OCT', 'NOV', 'DIC'];
    return `SEMANA ${String(start.getDate()).padStart(2, '0')} · ${meses[start.getMonth()]} ${start.getFullYear()}`;
}

function updateGlobalNowLine() {
    const body = document.querySelector('#calendar-main .fc-timegrid-body');
    const slots = document.querySelector('#calendar-main .fc-timegrid-slots');
    if (!body || !slots) return;

    let line = document.getElementById('calendar-now-line-global');
    if (!line) {
        line = document.createElement('div');
        line.id = 'calendar-now-line-global';
        body.appendChild(line);
    }

    const now = new Date();
    const minutesNow = now.getHours() * 60 + now.getMinutes();
    const minMinutes = 7 * 60;
    const maxMinutes = 24 * 60;
    const total = maxMinutes - minMinutes;

    if (minutesNow < minMinutes || minutesNow > maxMinutes) {
        line.style.display = 'none';
        return;
    }

    line.style.display = 'block';
    const slotsRect = slots.getBoundingClientRect();
    const ratio = (minutesNow - minMinutes) / total;
    const top = Math.max(0, Math.min(slotsRect.height, ratio * slotsRect.height));
    line.style.top = `${top}px`;
}

function toInputDate(dateObj) {
    if (!(dateObj instanceof Date) || Number.isNaN(dateObj.getTime())) return '';
    const y = dateObj.getFullYear();
    const m = String(dateObj.getMonth() + 1).padStart(2, '0');
    const d = String(dateObj.getDate()).padStart(2, '0');
    return `${y}-${m}-${d}`;
}

function toInputTime(dateObj) {
    if (!(dateObj instanceof Date) || Number.isNaN(dateObj.getTime())) return '';
    const h = String(dateObj.getHours()).padStart(2, '0');
    const m = String(dateObj.getMinutes()).padStart(2, '0');
    return `${h}:${m}`;
}

function setModalOperacionModoEdicion(esEdicion) {
    const form = document.getElementById('form-nueva-operacion');
    const title = document.getElementById('modal-operacion-title');
    const submit = document.getElementById('modal-operacion-submit');
    const idInput = document.getElementById('operacion-id-input');
    if (!form || !title || !submit || !idInput) return;

    modoEdicionOperacion = esEdicion === true;
    form.action = modoEdicionOperacion ? '/calendar/operaciones/actualizar' : '/calendar/operaciones/guardar';
    title.textContent = modoEdicionOperacion ? 'Editar Operacion' : 'Programar Operacion';
    submit.textContent = modoEdicionOperacion ? 'Guardar Cambios' : 'Programar Operacion';
    if (!modoEdicionOperacion) {
        idInput.value = '';
    }
}

function resetFormularioOperacion() {
    const form = document.getElementById('form-nueva-operacion');
    if (!form) return;
    form.reset();
    setModalOperacionModoEdicion(false);
}

function abrirDrawerCalendario(eventObj) {
    if (!eventObj) return;
    selectedCalendarEvent = eventObj;
    const props = eventObj.extendedProps || {};
    const start = eventObj.start ? eventObj.start.toLocaleString('es-CO') : '-';
    const end = eventObj.end ? eventObj.end.toLocaleString('es-CO') : '-';
    const puedeEditarCalendario = <?= $puedeEditarCalendario ? 'true' : 'false' ?>;
    const puedeEliminarCalendario = <?= $puedeEliminarCalendario ? 'true' : 'false' ?>;

    const badge = document.getElementById('drawer-icon-box');
    const pal = paletteByType(props.type || '');
    badge.style.background = pal.bg;
    badge.style.color = pal.text;

    document.getElementById('drawer-title').textContent = eventObj.title || '-';
    document.getElementById('drawer-responsible').textContent = props.responsible || 'Sin responsable';
    document.getElementById('drawer-location').textContent = props.location || 'Sin ubicacion';
    document.getElementById('drawer-item').textContent = props.itemId || '-';
    document.getElementById('drawer-category').textContent = props.category || 'General';
    document.getElementById('drawer-time').textContent = `${start} - ${end}`;
    document.getElementById('drawer-reason').textContent = props.reason || 'Sin observaciones.';

    const btn = document.getElementById('drawer-confirm-btn');
    const actionBox = document.getElementById('drawer-operacion-actions');
    const esOperacionPropia = props.source === 'operacion' && props.can_manage === true;

    if (esOperacionPropia) {
        btn.classList.add('hidden');
        if (puedeEditarCalendario || puedeEliminarCalendario) {
            actionBox?.classList.remove('hidden');
        } else {
            actionBox?.classList.add('hidden');
        }
    } else {
        btn.classList.remove('hidden');
        actionBox?.classList.add('hidden');
        const disabled = (props.type || '') === 'finished';
        btn.disabled = disabled;
        btn.classList.toggle('opacity-50', disabled);
        btn.classList.toggle('cursor-not-allowed', disabled);
    }

    document.getElementById('calendar-drawer-overlay').classList.remove('hidden');
    document.getElementById('calendar-drawer').classList.remove('translate-x-full');
}

function cerrarDrawerCalendario() {
    document.getElementById('calendar-drawer-overlay').classList.add('hidden');
    document.getElementById('calendar-drawer').classList.add('translate-x-full');
    selectedCalendarEvent = null;
}

function abrirModalNuevaOperacion(eventObj = null) {
    const form = document.getElementById('form-nueva-operacion');
    const idInput = document.getElementById('operacion-id-input');
    if (!form || !idInput) return;

    const creando = <?= $puedeCrearCalendario ? 'true' : 'false' ?>;
    const editando = <?= $puedeEditarCalendario ? 'true' : 'false' ?>;
    if (eventObj && eventObj.extendedProps && eventObj.extendedProps.source === 'operacion') {
        if (!editando) return;
    } else if (!creando) {
        return;
    }

    if (eventObj && eventObj.extendedProps && eventObj.extendedProps.source === 'operacion') {
        const props = eventObj.extendedProps;
        setModalOperacionModoEdicion(true);
        idInput.value = String(props.source_id || '');
        form.elements['title'].value = String(props.itemId || '').trim();
        form.elements['responsible'].value = String(props.responsible || '').trim();
        form.elements['location'].value = String(props.location || '').trim();
        form.elements['date'].value = toInputDate(eventObj.start);
        form.elements['time_start'].value = toInputTime(eventObj.start);
        form.elements['time_end'].value = toInputTime(eventObj.end);
        form.elements['type'].value = (props.type === 'maintenance' || props.type === 'audit') ? props.type : 'audit';
        form.elements['category'].value = String(props.category || '').trim();
        form.elements['reason'].value = String(props.reason || '').trim();
    } else {
        resetFormularioOperacion();
    }

    document.getElementById('modal-operacion-overlay').classList.remove('hidden');
    document.getElementById('modal-operacion').classList.remove('hidden');
}

function cerrarModalNuevaOperacion() {
    document.getElementById('modal-operacion-overlay').classList.add('hidden');
    document.getElementById('modal-operacion').classList.add('hidden');
    resetFormularioOperacion();
}

function toggleCalendarSize(forceClose = false) {
    const panel = document.getElementById('calendar-panel');
    const btnText = document.getElementById('btn-toggle-calendar-size-text');
    const btnIcon = document.getElementById('btn-toggle-calendar-size-icon');
    if (!panel || !btnText || !btnIcon) return;

    if (forceClose) {
        calendarExpanded = false;
    } else {
        calendarExpanded = !calendarExpanded;
    }

    panel.classList.toggle('calendar-panel-expanded', calendarExpanded);
    btnText.textContent = calendarExpanded ? 'Contraer' : 'Expandir';
    btnIcon.className = calendarExpanded ? 'fas fa-compress' : 'fas fa-expand';
    document.body.classList.toggle('overflow-hidden', calendarExpanded);

    if (calendarInstance) {
        setTimeout(() => calendarInstance.updateSize(), 180);
    }
}

function renderMiniCalendar(refDate) {
    const grid = document.getElementById('mini-calendar-grid');
    const label = document.getElementById('mini-month-label');
    if (!grid || !label) return;
    const getWeekKey = (dateObj) => {
        const d = new Date(dateObj.getFullYear(), dateObj.getMonth(), dateObj.getDate());
        const dayIndex = (d.getDay() + 6) % 7; // Monday first
        d.setDate(d.getDate() - dayIndex);
        return `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`;
    };

    const months = ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
    label.textContent = `${months[refDate.getMonth()]} ${refDate.getFullYear()}`;

    const first = new Date(refDate.getFullYear(), refDate.getMonth(), 1);
    const totalDays = new Date(refDate.getFullYear(), refDate.getMonth() + 1, 0).getDate();
    const startOffset = (first.getDay() + 6) % 7; // Monday first
    const today = new Date();

    const heads = ['L', 'M', 'M', 'J', 'V', 'S', 'D'];
    let html = '';
    heads.forEach((h) => {
        html += `<span class="text-[9px] font-black opacity-40">${h}</span>`;
    });

    for (let i = 0; i < startOffset; i++) {
        html += '<span></span>';
    }

    for (let day = 1; day <= totalDays; day++) {
        const currentDate = new Date(refDate.getFullYear(), refDate.getMonth(), day);
        const isToday = today.getFullYear() === refDate.getFullYear()
            && today.getMonth() === refDate.getMonth()
            && today.getDate() === day;
        const cls = isToday ? 'bg-keylime text-denim shadow-md' : 'hover:bg-white/10 text-white';
        const iso = `${refDate.getFullYear()}-${String(refDate.getMonth() + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
        const weekKey = getWeekKey(currentDate);
        const selectedCls = selectedMiniWeekKey === weekKey ? 'week-selected' : '';
        html += `<button type="button" class="calendar-mini-day ${cls} ${selectedCls}" data-mini-date="${iso}" data-mini-week="${weekKey}">${day}</button>`;
    }

    grid.innerHTML = html;

    const clearWeekClass = (className) => {
        grid.querySelectorAll(`.calendar-mini-day.${className}`).forEach((node) => {
            node.classList.remove(className);
        });
    };
    const paintWeek = (weekKey, className) => {
        if (!weekKey) return;
        grid.querySelectorAll(`.calendar-mini-day[data-mini-week="${weekKey}"]`).forEach((node) => {
            node.classList.add(className);
        });
    };

    grid.querySelectorAll('[data-mini-date]').forEach((btn) => {
        btn.addEventListener('mouseenter', function() {
            clearWeekClass('week-hover');
            paintWeek(this.getAttribute('data-mini-week'), 'week-hover');
        });

        btn.addEventListener('click', function() {
            const dateStr = this.getAttribute('data-mini-date');
            const weekKey = this.getAttribute('data-mini-week');
            selectedMiniWeekKey = weekKey;
            clearWeekClass('week-selected');
            paintWeek(selectedMiniWeekKey, 'week-selected');
            if (calendarInstance && dateStr) {
                calendarInstance.gotoDate(dateStr);
            }
        });
    });

    grid.onmouseleave = function() {
        clearWeekClass('week-hover');
    };
}

document.addEventListener('DOMContentLoaded', function() {
    const calEl = document.getElementById('calendar-main');
    if (!calEl || typeof FullCalendar === 'undefined') {
        return;
    }

    calendarInstance = new FullCalendar.Calendar(calEl, {
        locale: 'es',
        initialView: 'timeGridWeek',
        firstDay: 1,
        nowIndicator: false,
        slotEventOverlap: false,
        eventMaxStack: 4,
        eventMinHeight: 72,
        allDaySlot: false,
        slotMinTime: '07:00:00',
        slotMaxTime: '24:00:00',
        slotDuration: '01:00:00',
        height: '100%',
        headerToolbar: false,
        dayHeaderContent: function(args) {
            const fecha = args.date;
            const dias = ['DOM', 'LUN', 'MAR', 'MIE', 'JUE', 'VIE', 'SAB'];
            const dd = String(fecha.getDate()).padStart(2, '0');
            return { html: `<span>${dias[fecha.getDay()]}</span><span class="text-[28px] leading-none">${dd}</span>` };
        },
        slotLabelFormat: {
            hour: '2-digit',
            minute: '2-digit',
            hour12: true
        },
        eventContent: function(info) {
            const props = info.event.extendedProps || {};
            const timeText = info.timeText || '';
            const icon = (() => {
                switch (props.type) {
                    case 'maintenance': return 'fa-wrench';
                    case 'audit': return 'fa-shield-alt';
                    case 'overdue': return 'fa-exclamation-triangle';
                    case 'finished': return 'fa-check-circle';
                    default: return 'fa-arrow-right-arrow-left';
                }
            })();
            const responsible = String(props.responsible || '').trim();
            return {
                html: `
                    <div class="w-full">
                        <div class="flex items-center justify-between">
                            <span class="cal-card-time">${timeText}</span>
                            <i class="fas ${icon} text-[10px] opacity-90"></i>
                        </div>
                        <div class="cal-card-title">${info.event.title || ''}</div>
                        <div class="cal-card-foot">
                            <i class="far fa-user text-[9px]"></i>
                            <span class="truncate">${responsible || 'Sin responsable'}</span>
                        </div>
                    </div>
                `
            };
        },
        events: buildCalendarEvents(calendarSeedEvents),
        eventClick: function(info) {
            abrirDrawerCalendario(info.event);
        },
        datesSet: function(info) {
            miniCursor = new Date(info.startStr);
            renderMiniCalendar(miniCursor);
    setTimeout(updateGlobalNowLine, 40);
            setTimeout(applyCalendarRowColSelection, 50);
            const weekLabel = document.getElementById('cal-week-label');
            if (weekLabel) {
                weekLabel.textContent = weekRangeLabel(miniCursor);
            }
        }
    });

    calendarInstance.render();
    renderMiniCalendar(miniCursor);
    setTimeout(updateGlobalNowLine, 40);
    const weekLabel = document.getElementById('cal-week-label');
    if (weekLabel) {
        weekLabel.textContent = weekRangeLabel(calendarInstance.view.currentStart);
    }

    if (window.MutationObserver) {
        const observerTemaCalendario = new MutationObserver(function() {
            if (!calendarInstance) return;
            calendarInstance.getEvents().forEach(function(ev) {
                const props = ev.extendedProps || {};
                const pal = paletteByType(props.type || '');
                ev.setProp('backgroundColor', pal.bg);
                ev.setProp('borderColor', pal.border);
                ev.setProp('textColor', pal.text);
            });
        });
        observerTemaCalendario.observe(document.documentElement, { attributes: true, attributeFilter: ['class'] });
    }

    document.getElementById('mini-prev')?.addEventListener('click', function() {
        miniCursor = new Date(miniCursor.getFullYear(), miniCursor.getMonth() - 1, 1);
        renderMiniCalendar(miniCursor);
    setTimeout(updateGlobalNowLine, 40);
    });

    document.getElementById('mini-next')?.addEventListener('click', function() {
        miniCursor = new Date(miniCursor.getFullYear(), miniCursor.getMonth() + 1, 1);
        renderMiniCalendar(miniCursor);
    setTimeout(updateGlobalNowLine, 40);
    });

    document.getElementById('calendar-drawer-overlay')?.addEventListener('click', cerrarDrawerCalendario);
    document.getElementById('modal-operacion-overlay')?.addEventListener('click', cerrarModalNuevaOperacion);
    document.getElementById('btn-toggle-calendar-size')?.addEventListener('click', function() {
        toggleCalendarSize(false);
        setTimeout(updateGlobalNowLine, 220);
    });

    calEl.addEventListener('click', function(e) {
        const target = e.target instanceof Element ? e.target : null;
        if (!target) return;

        const headerCell = target.closest('.fc-col-header-cell[data-date]');
        if (headerCell) {
            const clickedDate = headerCell.getAttribute('data-date') || '';
            if (selectedCalendarDate === clickedDate) {
                selectedCalendarDate = '';
                selectedCalendarDayOfWeek = null;
            } else {
                selectedCalendarDate = clickedDate;
                selectedCalendarDayOfWeek = dayOfWeekFromIsoDate(clickedDate);
            }
            applyCalendarRowColSelection();
            return;
        }

        const hourCell = target.closest('.fc-timegrid-axis, .fc-timegrid-slot-label, .fc-timegrid-slot-label-cushion');
        if (!hourCell) return;
        const row = hourCell.closest('tr');
        if (!row) return;

        const laneCell = row.querySelector('.fc-timegrid-slot-lane[data-time]');
        const clickedTime = (laneCell && laneCell.getAttribute('data-time')) || '';
        if (!clickedTime) return;

        selectedCalendarTime = (selectedCalendarTime === clickedTime) ? '' : clickedTime;
        applyCalendarRowColSelection();
    });

    document.querySelectorAll('.js-upcoming-event').forEach((btn) => {
        btn.addEventListener('click', function() {
            const id = this.getAttribute('data-event-id');
            if (!id || !calendarInstance) return;
            const ev = calendarInstance.getEventById(id);
            if (!ev) return;
            calendarInstance.gotoDate(ev.start || new Date());
            abrirDrawerCalendario(ev);
        });
    });

    document.getElementById('drawer-confirm-btn')?.addEventListener('click', function() {
        if (!selectedCalendarEvent) return;
        const props = selectedCalendarEvent.extendedProps || {};
        if ((props.type || '') === 'finished') return;

        const p = paletteByType('finished');
        selectedCalendarEvent.setProp('backgroundColor', p.bg);
        selectedCalendarEvent.setProp('borderColor', p.border);
        selectedCalendarEvent.setProp('textColor', p.text);
        selectedCalendarEvent.setExtendedProp('type', 'finished');
        selectedCalendarEvent.setProp('title', selectedCalendarEvent.title.replace(/^Finalizado:\s*/i, ''));
        selectedCalendarEvent.setProp('title', 'Finalizado: ' + selectedCalendarEvent.title);
        cerrarDrawerCalendario();
        if (typeof appAlert === 'function') {
            appAlert({ icon: 'success', title: 'Operacion confirmada', text: 'La operacion se marco como finalizada en esta vista.' });
        }
    });

    document.getElementById('drawer-edit-btn')?.addEventListener('click', function() {
        if (!selectedCalendarEvent) return;
        const props = selectedCalendarEvent.extendedProps || {};
        if (props.source !== 'operacion' || props.can_manage !== true) return;
        const eventoEditar = selectedCalendarEvent;
        cerrarDrawerCalendario();
        abrirModalNuevaOperacion(eventoEditar);
    });

    document.getElementById('drawer-delete-btn')?.addEventListener('click', async function() {
        if (!selectedCalendarEvent) return;
        const props = selectedCalendarEvent.extendedProps || {};
        if (props.source !== 'operacion' || props.can_manage !== true) return;

        const confirmado = await appConfirm({
            title: 'Eliminar operacion',
            text: 'Esta acción no se puede deshacer.',
            icon: 'warning',
            confirmText: 'Eliminar',
            cancelText: 'Cancelar'
        });
        if (!confirmado) return;

        const deleteIdInput = document.getElementById('delete-operacion-id-input');
        const deleteForm = document.getElementById('form-eliminar-operacion');
        if (!deleteIdInput || !deleteForm) return;

        deleteIdInput.value = String(props.source_id || '');
        deleteForm.submit();
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && calendarExpanded) {
            toggleCalendarSize(true);
            setTimeout(updateGlobalNowLine, 220);
        }
    });

    const calendarParams = new URLSearchParams(window.location.search);
    if (calendarParams.get('created') === '1') {
        if (typeof appAlert === 'function') {
            appAlert({ icon: 'success', title: 'Operacion programada', text: 'La operacion fue guardada en base de datos.' });
        }
        window.history.replaceState({}, document.title, '/calendar');
    }

    if (calendarParams.get('updated') === '1') {
        if (typeof appAlert === 'function') {
            appAlert({ icon: 'success', title: 'Operacion actualizada', text: 'Los cambios fueron guardados correctamente.' });
        }
        window.history.replaceState({}, document.title, '/calendar');
    }

    if (calendarParams.get('deleted') === '1') {
        if (typeof appAlert === 'function') {
            appAlert({ icon: 'success', title: 'Operacion eliminada', text: 'La operacion fue eliminada correctamente.' });
        }
        window.history.replaceState({}, document.title, '/calendar');
    }

    if (calendarParams.get('error')) {
        const msg = calendarParams.get('error');
        appAlert({ icon: 'error', title: 'No se pudo guardar', text: msg });
        window.history.replaceState({}, document.title, '/calendar');
    }

    window.addEventListener('resize', () => setTimeout(updateGlobalNowLine, 40));
    setInterval(updateGlobalNowLine, 30000);
});
</script>
