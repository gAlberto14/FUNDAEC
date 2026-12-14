<?php
/**
 * Tema visual compartido: Tailwind, modo claro/oscuro persistente y estilos base.
 * Debe incluirse dentro de <head> en todas las vistas públicas y privadas.
 */
?>
<script>
(function () {
    try {
        var guardado = localStorage.getItem('fundaec-theme');
        var prefiereOscuro = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
        var oscuro = guardado === 'dark' || (guardado !== 'light' && prefiereOscuro);
        document.documentElement.classList.toggle('dark', oscuro);
        document.documentElement.style.colorScheme = oscuro ? 'dark' : 'light';
    } catch (e) {}
})();
</script>
<script src="https://cdn.tailwindcss.com"></script>
<script>
    tailwind.config = {
        darkMode: 'class',
        theme: {
            extend: {
                colors: {
                    denim: 'rgb(var(--c-denim) / <alpha-value>)',
                    cerulean: 'rgb(var(--c-cerulean) / <alpha-value>)',
                    keylime: 'rgb(var(--c-keylime) / <alpha-value>)',
                    eggshell: 'rgb(var(--c-eggshell) / <alpha-value>)',
                    'app-bg': 'rgb(var(--c-app-bg) / <alpha-value>)',
                }
            }
        }
    }
</script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<style>
    :root {
        --c-denim: 30 41 59;
        --c-cerulean: 3 105 161;
        --c-keylime: 217 249 157;
        --c-eggshell: 248 250 252;
        --c-app-bg: 245 245 240;
        color-scheme: light;
    }

    html.dark {
        --c-denim: 226 232 240;
        --c-cerulean: 56 189 248;
        --c-keylime: 190 242 100;
        --c-eggshell: 15 23 42;
        --c-app-bg: 2 6 23;
        color-scheme: dark;
    }

    html, body {
        transition: background-color .2s ease, color .2s ease;
    }

    html.dark body {
        background-color: #020617 !important;
        color: #e2e8f0;
    }

    /* Superficies */
    html.dark .bg-white { background-color: #111827 !important; }
    html.dark .bg-white\/70 { background-color: rgba(17, 24, 39, .82) !important; }
    html.dark .bg-white\/80 { background-color: rgba(17, 24, 39, .88) !important; }
    html.dark .bg-white\/90 { background-color: rgba(17, 24, 39, .94) !important; }
    html.dark .bg-slate-50 { background-color: #0f172a !important; }
    html.dark .bg-slate-50\/50 { background-color: rgba(15, 23, 42, .5) !important; }
    html.dark .bg-slate-100 { background-color: #1e293b !important; }
    html.dark .bg-slate-200 { background-color: #334155 !important; }
    html.dark .bg-gray-50 { background-color: #0f172a !important; }
    html.dark .bg-gray-100 { background-color: #1e293b !important; }
    html.dark .bg-gray-200 { background-color: #334155 !important; }
    html.dark .bg-gray-300 { background-color: #475569 !important; }
    html.dark .bg-denim { background-color: #0b1120 !important; }
    html.dark .bg-denim\/5 { background-color: rgba(255, 255, 255, .04) !important; }
    html.dark .bg-denim\/10 { background-color: rgba(255, 255, 255, .06) !important; }
    html.dark .bg-denim\/20 { background-color: rgba(0, 0, 0, .55) !important; }
    html.dark .bg-denim\/30 { background-color: rgba(0, 0, 0, .60) !important; }
    html.dark .bg-denim\/40 { background-color: rgba(0, 0, 0, .62) !important; }
    html.dark .bg-denim\/45 { background-color: rgba(0, 0, 0, .64) !important; }
    html.dark .bg-denim\/50 { background-color: rgba(0, 0, 0, .65) !important; }
    html.dark .bg-denim\/60 { background-color: rgba(0, 0, 0, .68) !important; }
    html.dark .bg-denim\/80 { background-color: rgba(0, 0, 0, .78) !important; }
    html.dark .bg-cerulean { background-color: #0369a1 !important; }
    html.dark .shadow-denim\/5 { --tw-shadow-color: rgba(0, 0, 0, .25) !important; }
    html.dark .shadow-denim\/20 { --tw-shadow-color: rgba(0, 0, 0, .45) !important; }
    html.dark .shadow-denim\/30 { --tw-shadow-color: rgba(0, 0, 0, .55) !important; }
    html.dark .hover\:bg-white:hover { background-color: #1e293b !important; }
    html.dark .hover\:bg-eggshell:hover { background-color: #1e293b !important; }
    html.dark .hover\:bg-app-bg:hover { background-color: #0f172a !important; }
    html.dark .hover\:bg-gray-50:hover { background-color: #1e293b !important; }
    html.dark .hover\:bg-slate-50:hover { background-color: #1e293b !important; }
    html.dark .hover\:bg-slate-200:hover { background-color: #334155 !important; }
    html.dark .hover\:bg-red-50:hover { background-color: rgba(127, 29, 29, .35) !important; }
    html.dark .hover\:bg-amber-50:hover { background-color: rgba(120, 53, 15, .35) !important; }
    html.dark .hover\:bg-cerulean:hover { background-color: #0369a1 !important; }
    html.dark .hover\:bg-keylime:hover { background-color: #bef264 !important; color: #0f172a !important; }
    html.dark .hover\:bg-keylime:hover .text-denim { color: #0f172a !important; }
    html.dark .hover\:text-red-500:hover { color: #f87171 !important; }
    html.dark .hover\:text-red-700:hover { color: #f87171 !important; }

    /* Texto */
    html.dark .text-slate-300 { color: #cbd5e1 !important; }
    html.dark .text-slate-400 { color: #94a3b8 !important; }
    html.dark .text-slate-500 { color: #cbd5e1 !important; }
    html.dark .text-slate-700 { color: #e2e8f0 !important; }
    html.dark .text-gray-700 { color: #e2e8f0 !important; }
    html.dark .placeholder\:text-denim\/20::placeholder { color: #64748b !important; }
    html.dark .hover\:text-red-600:hover { color: #f87171 !important; }
    html.dark .hover\:text-green-700:hover { color: #86efac !important; }
    html.dark .hover\:text-amber-600:hover { color: #fbbf24 !important; }

    /* Bordes */
    html.dark .border-slate-100 { border-color: #1e293b !important; }
    html.dark .border-slate-200 { border-color: #334155 !important; }
    html.dark .border-slate-300 { border-color: #475569 !important; }
    html.dark .border-gray-100 { border-color: #1e293b !important; }
    html.dark .border-gray-200 { border-color: #334155 !important; }
    html.dark .border-gray-400 { border-color: #475569 !important; }
    html.dark .border-black\/5 { border-color: rgba(255, 255, 255, .08) !important; }
    html.dark .divide-slate-100 > :not([hidden]) ~ :not([hidden]) { border-color: #1e293b !important; }

    /* Estados */
    html.dark .bg-red-50 { background-color: rgba(127, 29, 29, .35) !important; }
    html.dark .bg-red-100 { background-color: rgba(127, 29, 29, .45) !important; }
    html.dark .border-red-100,
    html.dark .border-red-200 { border-color: rgba(248, 113, 113, .35) !important; }
    html.dark .text-red-400,
    html.dark .text-red-500,
    html.dark .text-red-600,
    html.dark .text-red-700,
    html.dark .text-red-800 { color: #fca5a5 !important; }
    html.dark .text-red-600\/60 { color: rgba(252, 165, 165, .6) !important; }

    html.dark .bg-green-50 { background-color: rgba(20, 83, 45, .35) !important; }
    html.dark .bg-green-100 { background-color: rgba(20, 83, 45, .45) !important; }
    html.dark .border-green-100,
    html.dark .border-green-200 { border-color: rgba(74, 222, 128, .35) !important; }
    html.dark .text-green-500,
    html.dark .text-green-600,
    html.dark .text-green-700,
    html.dark .text-green-800 { color: #86efac !important; }
    html.dark .text-green-700\/60 { color: rgba(134, 239, 172, .6) !important; }

    html.dark .bg-amber-50 { background-color: rgba(120, 53, 15, .35) !important; }
    html.dark .bg-amber-100 { background-color: rgba(120, 53, 15, .45) !important; }
    html.dark .border-amber-200 { border-color: rgba(251, 191, 36, .35) !important; }
    html.dark .text-amber-600 { color: #fbbf24 !important; }

    html.dark .bg-yellow-50 { background-color: rgba(113, 63, 18, .35) !important; }
    html.dark .border-yellow-100 { border-color: rgba(250, 204, 21, .35) !important; }
    html.dark .text-yellow-700 { color: #fde047 !important; }

    html.dark .bg-blue-50 { background-color: rgba(30, 58, 138, .35) !important; }
    html.dark .bg-blue-100 { background-color: rgba(30, 58, 138, .45) !important; }
    html.dark .border-blue-100 { border-color: rgba(96, 165, 250, .25) !important; }
    html.dark .border-blue-200 { border-color: rgba(96, 165, 250, .35) !important; }
    html.dark .text-blue-700,
    html.dark .text-blue-800 { color: #93c5fd !important; }

    html.dark .bg-orange-50 { background-color: rgba(124, 45, 18, .35) !important; }
    html.dark .border-orange-100 { border-color: rgba(251, 146, 60, .35) !important; }
    html.dark .text-orange-700 { color: #fdba74 !important; }

    html.dark .bg-purple-50 { background-color: rgba(88, 28, 135, .35) !important; }
    html.dark .bg-purple-100 { background-color: rgba(88, 28, 135, .45) !important; }
    html.dark .border-purple-200 { border-color: rgba(192, 132, 252, .35) !important; }
    html.dark .text-purple-700,
    html.dark .text-purple-800 { color: #d8b4fe !important; }

    html.dark .bg-indigo-100 { background-color: rgba(49, 46, 129, .45) !important; }
    html.dark .border-indigo-200 { border-color: rgba(129, 140, 248, .35) !important; }
    html.dark .text-indigo-800 { color: #a5b4fc !important; }

    /* Keylime: conservar texto oscuro sobre fondos lima */
    html.dark .bg-keylime { color: #0f172a !important; }
    html.dark .bg-keylime .text-denim,
    html.dark .bg-keylime .text-denim\/90,
    html.dark .bg-keylime .text-denim\/70 { color: #0f172a !important; }
    html.dark .bg-keylime\/20 { color: #0f172a !important; }
    html.dark .bg-keylime\/20 .text-denim { color: #0f172a !important; }
    html.dark .border-keylime\/30 { border-color: rgba(190, 242, 100, .35) !important; }

    /* Formularios */
    html.dark input,
    html.dark select,
    html.dark textarea { color: #e2e8f0; }
    html.dark input::placeholder,
    html.dark textarea::placeholder { color: #64748b; }
    html.dark select option { background-color: #0f172a; color: #e2e8f0; }

    /* Scrollbars */
    html.dark .modal-scrollbar { scrollbar-color: #38bdf8 #1e293b; }
    html.dark .modal-scrollbar::-webkit-scrollbar-track { background: #1e293b; }
    html.dark .modal-scrollbar::-webkit-scrollbar-thumb {
        background: linear-gradient(180deg, #0ea5e9, #38bdf8);
        border-color: #1e293b;
    }
    html.dark div[id^="modal"] [class*="overflow-y-auto"] { scrollbar-color: #38bdf8 #1e293b; }
    html.dark div[id^="modal"] [class*="overflow-y-auto"]::-webkit-scrollbar-track { background: #1e293b; }
    html.dark div[id^="modal"] [class*="overflow-y-auto"]::-webkit-scrollbar-thumb {
        background: linear-gradient(180deg, #0ea5e9, #38bdf8);
        border-color: #1e293b;
    }

    /* Calendario */
    html.dark #calendar-main .fc-col-header-cell-cushion,
    html.dark #calendar-main .fc-timegrid-axis-cushion,
    html.dark #calendar-main .fc-timegrid-slot-label-cushion,
    html.dark #calendar-main .fc-daygrid-day-number { color: #e2e8f0 !important; }
    html.dark #calendar-main .fc-theme-standard td,
    html.dark #calendar-main .fc-theme-standard th,
    html.dark #calendar-main .fc-scrollgrid { border-color: rgba(148, 163, 184, .2) !important; }
    html.dark #calendar-main .fc-timegrid-axis { background: #0f172a !important; }
    html.dark #calendar-main .fc-col-header-cell { background: #0f172a !important; }
    html.dark #calendar-main .fc-timegrid-col,
    html.dark #calendar-main .fc-timegrid-slot,
    html.dark #calendar-main .fc-daygrid-day { background-color: #111827 !important; }
    html.dark #calendar-main .fc-day-today { background-color: rgba(56, 189, 248, .08) !important; }
    html.dark #calendar-main .fc-col-header-cell.cal-selected-day-header { background: #0c4a6e !important; }
    html.dark #calendar-main .fc-timegrid-col.cal-selected-day-column {
        background: rgba(56, 189, 248, .12) !important;
        box-shadow: inset 2px 0 0 #38bdf8, inset -2px 0 0 #38bdf8;
    }
    html.dark #calendar-main .fc-timegrid-slots tr.cal-selected-time-row > td { background: rgba(56, 189, 248, .10) !important; }
    html.dark #calendar-main .fc-timegrid-slots tr.cal-selected-time-row > td:first-child {
        box-shadow: inset 2px 0 0 #38bdf8, inset 0 2px 0 #38bdf8, inset 0 -2px 0 #38bdf8 !important;
    }
    html.dark #calendar-main .fc-timegrid-slots tr.cal-selected-time-row > td:not(:first-child):not(:last-child) {
        box-shadow: inset 0 2px 0 #38bdf8, inset 0 -2px 0 #38bdf8 !important;
    }
    html.dark #calendar-main .fc-timegrid-slots tr.cal-selected-time-row > td:last-child {
        box-shadow: inset -2px 0 0 #38bdf8, inset 0 2px 0 #38bdf8, inset 0 -2px 0 #38bdf8 !important;
    }
    html.dark #calendar-main .fc-timegrid-now-indicator-line { border-color: #f87171 !important; }
    html.dark #calendar-main .fc-timegrid-now-indicator-arrow { border-color: #f87171 !important; }

    /* Login */
    .login-hero {
        background: linear-gradient(135deg, #1e293b 0%, #0369a1 55%, #1e293b 100%);
    }
    html.dark .login-hero {
        background: linear-gradient(135deg, #020617 0%, #0c4a6e 55%, #020617 100%);
    }
    html.dark #slider-handle {
        background-color: #38bdf8 !important;
        color: #0f172a !important;
    }

    /* Impresión: las etiquetas y reportes deben salir en claro */
    @media print {
        html.dark body { background: #fff !important; color: #000 !important; }
        html.dark .bg-white,
        html.dark .bg-eggshell,
        html.dark .bg-app-bg { background: #fff !important; }
        html.dark .text-denim,
        html.dark .text-slate-400,
        html.dark .text-slate-500 { color: #000 !important; }
    }
</style>
<script>
    function actualizarBotonesTema() {
        var oscuro = document.documentElement.classList.contains('dark');

        document.querySelectorAll('[data-theme-toggle]').forEach(function (boton) {
            var icono = boton.querySelector('[data-theme-icon]');
            var etiqueta = boton.querySelector('[data-theme-label]');

            if (icono) {
                icono.classList.toggle('fa-moon', !oscuro);
                icono.classList.toggle('fa-sun', oscuro);
                icono.classList.toggle('far', !oscuro);
                icono.classList.toggle('fas', oscuro);
            }
            if (etiqueta) {
                etiqueta.textContent = oscuro ? 'Tema claro' : 'Tema oscuro';
            }

            boton.setAttribute('aria-pressed', oscuro ? 'true' : 'false');
            boton.setAttribute('title', oscuro ? 'Cambiar a tema claro' : 'Cambiar a tema oscuro');
        });
    }

    window.toggleFundaecTheme = function () {
        var raiz = document.documentElement;
        var oscuro = raiz.classList.toggle('dark');

        raiz.style.colorScheme = oscuro ? 'dark' : 'light';

        try {
            localStorage.setItem('fundaec-theme', oscuro ? 'dark' : 'light');
        } catch (e) {}

        actualizarBotonesTema();
    };

    window.addEventListener('storage', function (evento) {
        if (evento.key !== 'fundaec-theme') return;

        var oscuro = evento.newValue === 'dark';
        document.documentElement.classList.toggle('dark', oscuro);
        document.documentElement.style.colorScheme = oscuro ? 'dark' : 'light';
        actualizarBotonesTema();
    });

    document.addEventListener('DOMContentLoaded', actualizarBotonesTema);
</script>
