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

        /* Tokens de componentes UI */
        --ui-radius-sm: 10px;
        --ui-radius-md: 14px;
        --ui-radius-card: 18px;
        --ui-radius-modal: 24px;
        --ui-border: rgba(30, 41, 59, .10);
        --ui-border-strong: rgba(30, 41, 59, .16);
        --ui-shadow-card: 0 1px 2px rgba(15, 23, 42, .04), 0 10px 28px rgba(15, 23, 42, .06);
        --ui-shadow-card-hover: 0 4px 12px rgba(15, 23, 42, .08), 0 18px 40px rgba(15, 23, 42, .10);
        --ui-shadow-modal: 0 24px 70px rgba(15, 23, 42, .20);
        --ui-primary-bg: #1e293b;
        --ui-primary-bg-hover: #334155;
        --ui-primary-fg: #ffffff;
        --ui-primary-border: transparent;
        --ui-primary-shadow: 0 10px 22px rgba(15, 23, 42, .18);
        --ui-secondary-bg: #f8fafc;
        --ui-secondary-bg-hover: #e2e8f0;
        --ui-secondary-fg: #1e293b;
        --ui-secondary-border: rgba(30, 41, 59, .14);
        --ui-danger-bg: #fef2f2;
        --ui-danger-bg-hover: #fee2e2;
        --ui-danger-fg: #b91c1c;
        --ui-danger-border: rgba(220, 38, 38, .22);
        --ui-modal-surface: #ffffff;
        --ui-field-error: #b91c1c;
        --ui-input-error-border: rgba(220, 38, 38, .55);
        --ui-input-error-bg: #fef2f2;
        --notif-read-bg: #f8fafc;
        --notif-unread-bg: #f0f9ff;
        --notif-unread-border: rgba(3, 105, 161, .28);
        --notif-critical-border: rgba(220, 38, 38, .38);
        --notif-reviewed-border: rgba(22, 163, 74, .32);
    }

    html.dark {
        --c-denim: 226 232 240;
        --c-cerulean: 56 189 248;
        --c-keylime: 190 242 100;
        --c-eggshell: 15 23 42;
        --c-app-bg: 2 6 23;
        color-scheme: dark;

        --ui-border: rgba(255, 255, 255, .08);
        --ui-border-strong: rgba(255, 255, 255, .14);
        --ui-shadow-card: 0 1px 2px rgba(0, 0, 0, .25), 0 10px 28px rgba(0, 0, 0, .25);
        --ui-shadow-card-hover: 0 4px 14px rgba(0, 0, 0, .35), 0 20px 44px rgba(0, 0, 0, .35);
        --ui-shadow-modal: 0 24px 70px rgba(0, 0, 0, .55);
        --ui-primary-bg: #1e293b;
        --ui-primary-bg-hover: #334155;
        --ui-primary-fg: #f8fafc;
        --ui-primary-border: rgba(255, 255, 255, .12);
        --ui-primary-shadow: 0 10px 24px rgba(0, 0, 0, .35);
        --ui-secondary-bg: #0f172a;
        --ui-secondary-bg-hover: #1e293b;
        --ui-secondary-fg: #e2e8f0;
        --ui-secondary-border: rgba(255, 255, 255, .10);
        --ui-danger-bg: rgba(127, 29, 29, .35);
        --ui-danger-bg-hover: rgba(127, 29, 29, .50);
        --ui-danger-fg: #fca5a5;
        --ui-danger-border: rgba(248, 113, 113, .35);
        --ui-modal-surface: #111827;
        --ui-field-error: #fca5a5;
        --ui-input-error-border: rgba(248, 113, 113, .55);
        --ui-input-error-bg: rgba(127, 29, 29, .25);
        --notif-read-bg: #0f172a;
        --notif-unread-bg: rgba(56, 189, 248, .08);
        --notif-unread-border: rgba(56, 189, 248, .36);
        --notif-critical-border: rgba(248, 113, 113, .45);
        --notif-reviewed-border: rgba(74, 222, 128, .34);
    }

    html, body {
        transition: background-color .2s ease, color .2s ease;
    }

    /* Componentes base reutilizables */
    .ui-card {
        border-radius: var(--ui-radius-card) !important;
        border: 1px solid var(--ui-border) !important;
        box-shadow: var(--ui-shadow-card) !important;
    }
    .ui-card-hover {
        transition: box-shadow .2s ease, transform .2s ease;
    }
    .ui-card-hover:hover {
        box-shadow: var(--ui-shadow-card-hover) !important;
    }
    .ui-modal {
        border-radius: var(--ui-radius-modal) !important;
        border: 1px solid var(--ui-border) !important;
        box-shadow: var(--ui-shadow-modal) !important;
    }
    .ui-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: .5rem;
        min-height: 42px;
        padding: .65rem 1.15rem;
        border-radius: var(--ui-radius-md) !important;
        border: 1px solid transparent;
        font-size: 11px;
        font-weight: 900;
        line-height: 1.1;
        letter-spacing: .08em;
        text-transform: uppercase;
        text-decoration: none;
        white-space: nowrap;
        cursor: pointer;
        transition: background-color .18s ease, color .18s ease, border-color .18s ease, box-shadow .18s ease, transform .18s ease;
    }
    .ui-btn:focus-visible {
        outline: 2px solid rgb(var(--c-cerulean));
        outline-offset: 2px;
    }
    .ui-btn:disabled {
        opacity: .55;
        cursor: not-allowed;
        pointer-events: none;
    }
    .ui-btn-primary {
        background-color: var(--ui-primary-bg);
        color: var(--ui-primary-fg);
        border-color: var(--ui-primary-border);
        box-shadow: var(--ui-primary-shadow);
    }
    .ui-btn-primary:hover {
        background-color: var(--ui-primary-bg-hover);
        color: var(--ui-primary-fg);
    }
    .ui-btn-secondary {
        background-color: var(--ui-secondary-bg);
        color: var(--ui-secondary-fg);
        border-color: var(--ui-secondary-border);
    }
    .ui-btn-secondary:hover {
        background-color: var(--ui-secondary-bg-hover);
        color: var(--ui-secondary-fg);
    }
    .ui-btn-ghost {
        background-color: transparent;
        color: var(--ui-secondary-fg);
    }
    .ui-btn-ghost:hover {
        background-color: var(--ui-secondary-bg-hover);
    }
    .ui-btn-danger {
        background-color: var(--ui-danger-bg);
        color: var(--ui-danger-fg);
        border-color: var(--ui-danger-border);
    }
    .ui-btn-danger:hover {
        background-color: var(--ui-danger-bg-hover);
        color: var(--ui-danger-fg);
    }
    .ui-btn-danger-ghost {
        background-color: transparent;
        color: var(--ui-danger-fg);
        border-color: transparent;
    }
    .ui-btn-danger-ghost:hover {
        background-color: var(--ui-danger-bg);
        color: var(--ui-danger-fg);
    }
    .ui-btn-sm {
        min-height: 36px;
        padding: .5rem .85rem;
        font-size: 10px;
        border-radius: var(--ui-radius-sm) !important;
    }
    .ui-btn-icon {
        width: 36px;
        height: 36px;
        min-height: 36px;
        padding: 0;
    }
    .ui-btn.is-loading {
        opacity: .82;
        pointer-events: none;
        cursor: wait;
    }
    .ui-modal-footer {
        position: sticky;
        bottom: 0;
        z-index: 6;
        background-color: var(--ui-modal-surface) !important;
        padding-bottom: .35rem;
        margin-bottom: -.35rem;
        box-shadow: 0 -10px 18px -18px rgba(15, 23, 42, .35);
    }
    .ui-input-invalid {
        border-color: var(--ui-input-error-border) !important;
        background-color: var(--ui-input-error-bg) !important;
        box-shadow: 0 0 0 2px rgba(220, 38, 38, .12) !important;
    }
    .ui-input-invalid:focus {
        outline: none;
        box-shadow: 0 0 0 3px rgba(220, 38, 38, .18) !important;
    }
    .ui-field-error {
        margin: .35rem .25rem 0;
        color: var(--ui-field-error);
        font-size: 11px;
        font-weight: 800;
        line-height: 1.35;
    }
    .ui-field-error::before {
        content: "⚠ ";
        font-weight: 900;
    }
    /* Estados de notificaciones */
    html:not(.dark) .ui-card.notif-read { background-color: var(--notif-read-bg) !important; }
    html.dark .ui-card.notif-read { background-color: var(--notif-read-bg) !important; }
    html:not(.dark) .notif-mail-row.notif-unread { background-color: var(--notif-unread-bg) !important; }
    html.dark .notif-mail-row.notif-unread { background-color: var(--notif-unread-bg) !important; }
    .notif-mail-row > summary { list-style: none; }
    .notif-mail-row > summary::-webkit-details-marker { display: none; }
    .notif-mail-row[open] .notif-mail-chevron { transform: rotate(180deg); }
    html:not(.dark) .ui-card.notif-unread {
        background-color: var(--notif-unread-bg) !important;
        border-color: var(--notif-unread-border) !important;
    }
    html.dark .ui-card.notif-unread {
        background-color: var(--notif-unread-bg) !important;
        border-color: var(--notif-unread-border) !important;
    }
    html:not(.dark) .ui-card.notif-critical:not(.notif-reviewed) { border-color: var(--notif-critical-border) !important; }
    html.dark .ui-card.notif-critical:not(.notif-reviewed) { border-color: var(--notif-critical-border) !important; }
    html:not(.dark) .ui-card.notif-reviewed { border-color: var(--notif-reviewed-border) !important; }
    html.dark .ui-card.notif-reviewed { border-color: var(--notif-reviewed-border) !important; }

    /* Accesibilidad: foco visible, enlace de salto y movimiento reducido */
    a:focus-visible,
    button:focus-visible,
    input:focus-visible,
    select:focus-visible,
    textarea:focus-visible,
    [tabindex]:focus-visible {
        outline: 2px solid rgb(var(--c-cerulean)) !important;
        outline-offset: 2px !important;
    }
    .skip-link {
        position: fixed;
        top: .75rem;
        left: .75rem;
        z-index: 2000;
        transform: translateY(-220%);
        background: rgb(var(--c-denim));
        color: #ffffff;
        padding: .8rem 1rem;
        border-radius: var(--ui-radius-sm);
        font-size: 11px;
        font-weight: 900;
        letter-spacing: .08em;
        text-transform: uppercase;
        text-decoration: none;
        box-shadow: var(--ui-shadow-card);
        transition: transform .15s ease;
    }
    html.dark .skip-link {
        background: #1e293b;
        color: #f8fafc;
        border: 1px solid rgba(255, 255, 255, .15);
    }
    .skip-link:focus {
        transform: translateY(0);
    }
    @media (prefers-reduced-motion: reduce) {
        *, *::before, *::after {
            animation-duration: .01ms !important;
            animation-iteration-count: 1 !important;
            transition-duration: .01ms !important;
            scroll-behavior: auto !important;
        }
    }

    /* Escala minima legible para etiquetas y controles */
    .text-\[9px\] { font-size: 11px !important; line-height: 1.35 !important; }
    .text-\[10px\] { font-size: 12px !important; line-height: 1.4 !important; }
    .text-\[11px\] { font-size: 12px !important; line-height: 1.45 !important; }

    /* Texto secundario con contraste suficiente en tema claro */
    html:not(.dark) .text-denim\/20 { color: rgba(30, 41, 59, .55) !important; }
    html:not(.dark) .text-denim\/30 { color: rgba(30, 41, 59, .68) !important; }
    html:not(.dark) .text-denim\/35 { color: rgba(30, 41, 59, .70) !important; }
    html:not(.dark) .text-denim\/40 { color: rgba(30, 41, 59, .72) !important; }
    html:not(.dark) .text-denim\/45 { color: rgba(30, 41, 59, .75) !important; }
    html:not(.dark) .text-denim\/50 { color: rgba(30, 41, 59, .78) !important; }
    html:not(.dark) .text-denim\/55 { color: rgba(30, 41, 59, .81) !important; }
    html:not(.dark) .text-denim\/60 { color: rgba(30, 41, 59, .84) !important; }
    html:not(.dark) .text-denim\/65 { color: rgba(30, 41, 59, .87) !important; }
    html:not(.dark) .text-denim\/70 { color: rgba(30, 41, 59, .89) !important; }
    html:not(.dark) .text-denim\/80 { color: rgba(30, 41, 59, .93) !important; }
    html:not(.dark) .text-denim\/90 { color: rgba(30, 41, 59, .96) !important; }
    html:not(.dark) .text-slate-400 { color: #64748b !important; }
    html:not(.dark) .text-slate-500 { color: #475569 !important; }
    html:not(.dark) .placeholder\:text-denim\/20::placeholder { color: rgba(30, 41, 59, .45) !important; }
    html:not(.dark) .placeholder\:text-denim\/30::placeholder { color: rgba(30, 41, 59, .55) !important; }
    #sidebar p.text-white\/30 { color: rgba(255, 255, 255, .48) !important; }

    /* Texto secundario con contraste suficiente en tema oscuro */
    html.dark .text-denim\/20 { color: rgba(226, 232, 240, .55) !important; }
    html.dark .text-denim\/30 { color: rgba(226, 232, 240, .58) !important; }
    html.dark .text-denim\/35 { color: rgba(226, 232, 240, .63) !important; }
    html.dark .text-denim\/40 { color: rgba(226, 232, 240, .66) !important; }
    html.dark .text-denim\/45 { color: rgba(226, 232, 240, .70) !important; }
    html.dark .text-denim\/50 { color: rgba(226, 232, 240, .75) !important; }
    html.dark .text-denim\/55 { color: rgba(226, 232, 240, .78) !important; }
    html.dark .text-denim\/60 { color: rgba(226, 232, 240, .82) !important; }
    html.dark .text-denim\/65 { color: rgba(226, 232, 240, .84) !important; }
    html.dark .text-denim\/70 { color: rgba(226, 232, 240, .86) !important; }
    html.dark .text-denim\/80 { color: rgba(226, 232, 240, .90) !important; }
    html.dark .text-denim\/90 { color: rgba(226, 232, 240, .95) !important; }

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
    html.dark .hover\:bg-slate-100:hover { background-color: #334155 !important; }
    html.dark .hover\:bg-slate-200:hover { background-color: #334155 !important; }
    html.dark .hover\:bg-red-50:hover { background-color: rgba(127, 29, 29, .35) !important; }
    html.dark .hover\:bg-red-100:hover { background-color: rgba(127, 29, 29, .45) !important; }
    html.dark .hover\:bg-red-600:hover { background-color: #dc2626 !important; }
    html.dark .hover\:bg-green-700:hover { background-color: #15803d !important; }
    html.dark .hover\:bg-amber-50:hover { background-color: rgba(120, 53, 15, .35) !important; }
    html.dark .hover\:bg-amber-100:hover { background-color: rgba(120, 53, 15, .45) !important; }
    html.dark .hover\:bg-denim:hover { background-color: #334155 !important; }
    html.dark .hover\:bg-cerulean:hover { background-color: #0369a1 !important; }
    html.dark .hover\:bg-keylime:hover { background-color: #bef264 !important; color: #0f172a !important; }
    html.dark .hover\:bg-keylime:hover .text-denim { color: #0f172a !important; }
    html.dark .hover\:text-red-500:hover { color: #f87171 !important; }
    html.dark .hover\:text-red-700:hover { color: #f87171 !important; }

    /* Hover en tema claro: resaltado mas evidente sin cambiar la paleta */
    html:not(.dark) .hover\:bg-eggshell:hover { background-color: #e2e8f0 !important; }
    html:not(.dark) .hover\:bg-eggshell\/50:hover,
    html:not(.dark) .hover\:bg-eggshell\/60:hover { background-color: #e2e8f0 !important; }
    html:not(.dark) .hover\:bg-eggshell\/20:hover,
    html:not(.dark) .hover\:bg-eggshell\/30:hover { background-color: rgba(30, 41, 59, .09) !important; }
    html:not(.dark) .hover\:bg-denim\/5:hover { background-color: rgba(30, 41, 59, .13) !important; }
    html:not(.dark) .hover\:bg-denim\/10:hover { background-color: rgba(30, 41, 59, .18) !important; }
    html:not(.dark) .hover\:bg-slate-50:hover { background-color: rgba(30, 41, 59, .08) !important; }
    html:not(.dark) .hover\:bg-white:not([class*="bg-white/10"]):hover {
        background-color: rgba(30, 41, 59, .08) !important;
    }
    html:not(.dark) .hover\:bg-red-50:hover { background-color: #fee2e2 !important; }
    html:not(.dark) .hover\:bg-amber-50:hover { background-color: #fef3c7 !important; }
    html:not(.dark) .hover\:brightness-110:hover { filter: brightness(1.22) !important; }
    html:not(.dark) .hover\:brightness-95:hover { filter: brightness(0.90) !important; }
    html:not(.dark) button.bg-denim:not([class*="hover:bg-"]):not([class*="hover:brightness"]):hover,
    html:not(.dark) a.bg-denim:not([class*="hover:bg-"]):not([class*="hover:brightness"]):hover {
        background-color: #334155 !important;
    }

    /* Texto */
    html.dark .text-slate-300 { color: #cbd5e1 !important; }
    html.dark .text-slate-400 { color: #94a3b8 !important; }
    html.dark .text-slate-500 { color: #cbd5e1 !important; }
    html.dark .text-slate-600 { color: #cbd5e1 !important; }
    html.dark .text-slate-700 { color: #e2e8f0 !important; }
    html.dark .text-gray-700 { color: #e2e8f0 !important; }
    html.dark .placeholder\:text-denim\/20::placeholder { color: #64748b !important; }
    html.dark .hover\:text-red-600:hover { color: #f87171 !important; }
    html.dark .hover\:text-green-700:hover { color: #86efac !important; }
    html.dark .hover\:text-amber-600:hover { color: #fbbf24 !important; }
    html.dark .hover\:text-white:hover { color: #ffffff !important; }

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
    html.dark .text-red-600\/60 { color: rgba(252, 165, 165, .85) !important; }

    html.dark .bg-green-50 { background-color: rgba(20, 83, 45, .35) !important; }
    html.dark .bg-green-100 { background-color: rgba(20, 83, 45, .45) !important; }
    html.dark .border-green-100,
    html.dark .border-green-200 { border-color: rgba(74, 222, 128, .35) !important; }
    html.dark .text-green-500,
    html.dark .text-green-600,
    html.dark .text-green-700,
    html.dark .text-green-800 { color: #86efac !important; }
    html.dark .text-green-700\/60 { color: rgba(134, 239, 172, .85) !important; }

    html.dark .bg-amber-50 { background-color: rgba(120, 53, 15, .35) !important; }
    html.dark .bg-amber-50\/60 { background-color: rgba(120, 53, 15, .40) !important; }
    html.dark .bg-amber-100 { background-color: rgba(120, 53, 15, .45) !important; }
    html.dark .border-amber-200 { border-color: rgba(251, 191, 36, .35) !important; }
    html.dark .text-amber-600 { color: #fbbf24 !important; }
    html.dark .text-amber-700 { color: #fcd34d !important; }
    html.dark .text-amber-800 { color: #fde68a !important; }

    html.dark .bg-yellow-50 { background-color: rgba(113, 63, 18, .35) !important; }
    html.dark .border-yellow-100 { border-color: rgba(250, 204, 21, .35) !important; }
    html.dark .text-yellow-700 { color: #fde047 !important; }

    html.dark .bg-blue-50 { background-color: rgba(30, 58, 138, .35) !important; }
    html.dark .bg-blue-100 { background-color: rgba(30, 58, 138, .45) !important; }
    html.dark .border-blue-100 { border-color: rgba(96, 165, 250, .25) !important; }
    html.dark .border-blue-200 { border-color: rgba(96, 165, 250, .35) !important; }
    html.dark .text-blue-700,
    html.dark .text-blue-800 { color: #93c5fd !important; }
    html.dark .bg-sky-50 { background-color: rgba(12, 74, 110, .35) !important; }
    html.dark .bg-sky-100 { background-color: rgba(12, 74, 110, .45) !important; }
    html.dark .border-sky-200 { border-color: rgba(56, 189, 248, .35) !important; }
    html.dark .text-sky-600,
    html.dark .text-sky-700 { color: #7dd3fc !important; }
    html.dark .hover\:bg-sky-50:hover { background-color: rgba(12, 74, 110, .35) !important; }
    html.dark .hover\:bg-sky-100:hover { background-color: rgba(12, 74, 110, .45) !important; }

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

    /* Keylime: conservar texto oscuro sobre fondos lima solidos */
    html.dark .bg-keylime { color: #0f172a !important; }
    html.dark .bg-keylime .text-denim,
    html.dark .bg-keylime .text-denim\/90,
    html.dark .bg-keylime .text-denim\/70 { color: #0f172a !important; }
    html.dark .border-keylime\/30 { border-color: rgba(190, 242, 100, .35) !important; }
    html.dark .peer:checked ~ .peer-checked\:bg-keylime { background-color: #bef264 !important; }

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
    html.dark #calendar-main .fc-timegrid-more-link {
        background-color: rgba(30, 41, 59, .95) !important;
        border-color: rgba(148, 163, 184, .25) !important;
        color: #e2e8f0 !important;
    }
    html.dark #calendar-main .fc-timegrid-more-link-inner { color: #e2e8f0 !important; }
    html.dark #calendar-main .fc-popover {
        background-color: #111827 !important;
        border-color: rgba(148, 163, 184, .25) !important;
        color: #e2e8f0 !important;
    }
    html.dark #calendar-main .fc-popover-header {
        background-color: #1e293b !important;
        color: #e2e8f0 !important;
    }
    html.dark #calendar-main .fc-popover-title,
    html.dark #calendar-main .fc-popover-close { color: #e2e8f0 !important; }
    html.dark #calendar-main .fc-popover-body { background-color: #111827 !important; }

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
            boton.setAttribute('aria-label', oscuro ? 'Cambiar a tema claro' : 'Cambiar a tema oscuro');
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
<script>
(function () {
    const erroresCampos = new WeakMap();
    let idErrorCampo = 0;
    let campoInvalidoPendiente = null;
    let focoProgramado = false;

    function esCampoVisible(campo) {
        return !!(campo.offsetWidth || campo.offsetHeight || campo.getClientRects().length);
    }

    function etiquetaCampo(campo) {
        if (campo.labels && campo.labels.length > 0) {
            return campo.labels[0].textContent.replace(/\*/g, '').trim();
        }
        const contenedor = campo.closest('.space-y-1\\.5, .space-y-2, .space-y-3, .form-group');
        const label = contenedor ? contenedor.querySelector('label') : null;
        return label ? label.textContent.replace(/\*/g, '').trim() : '';
    }

    function mensajeValidacion(campo) {
        const v = campo.validity;
        const etiqueta = etiquetaCampo(campo);
        const prefijo = etiqueta ? 'El campo "' + etiqueta + '"' : 'Este campo';
        if (v.valueMissing) {
            if (campo.type === 'checkbox') return 'Debes marcar esta casilla para continuar.';
            if (campo.tagName === 'SELECT') return 'Selecciona una opción.';
            return prefijo + ' es obligatorio.';
        }
        if (v.typeMismatch) {
            if (campo.type === 'email') return 'Ingresa un correo electrónico válido.';
            if (campo.type === 'url') return 'Ingresa una URL válida.';
            return prefijo + ' no tiene un formato válido.';
        }
        if (v.tooShort) return prefijo + ' debe tener al menos ' + campo.minLength + ' caracteres.';
        if (v.tooLong) return prefijo + ' no puede superar ' + campo.maxLength + ' caracteres.';
        if (v.rangeUnderflow) return prefijo + ' debe ser al menos ' + (campo.min || 'el mínimo permitido') + '.';
        if (v.rangeOverflow) return prefijo + ' no puede ser mayor que ' + (campo.max || 'el máximo permitido') + '.';
        if (v.stepMismatch) return prefijo + ' debe avanzar en incrementos de ' + (campo.step || '1') + '.';
        if (v.patternMismatch) return campo.dataset.patternMessage || (prefijo + ' no tiene el formato esperado.');
        if (v.badInput) return prefijo + ' debe ser un número válido.';
        return prefijo + ' no es válido.';
    }

    function insertarError(campo, texto) {
        let error = erroresCampos.get(campo);
        if (!error) {
            error = document.createElement('p');
            error.className = 'ui-field-error hidden';
            error.setAttribute('role', 'alert');
            idErrorCampo++;
            error.id = 'ui-error-' + idErrorCampo;
            erroresCampos.set(campo, error);
        }

        const esCheck = campo.type === 'checkbox' || campo.type === 'radio';
        let ancla = campo;
        if (esCheck) {
            ancla = campo.closest('label') || campo.parentElement || campo;
            if (ancla.parentElement && ancla.parentElement.classList.contains('flex') && ancla.parentElement.classList.contains('items-start')) {
                ancla = ancla.parentElement;
            }
        } else {
            const rel = campo.closest('.relative');
            if (rel && rel.querySelector(':scope > input, :scope > select, :scope > textarea') === campo) {
                ancla = rel;
            }
        }

        if (error.previousElementSibling !== ancla) {
            ancla.insertAdjacentElement('afterend', error);
        }
        error.textContent = texto;
        error.classList.remove('hidden');
        campo.classList.add('ui-input-invalid');
        campo.setAttribute('aria-invalid', 'true');
        const descrito = campo.getAttribute('aria-describedby') || '';
        if (!descrito.split(/\s+/).includes(error.id)) {
            campo.setAttribute('aria-describedby', (descrito + ' ' + error.id).trim());
        }
    }

    function limpiarError(campo) {
        const error = erroresCampos.get(campo);
        if (error) {
            error.textContent = '';
            error.classList.add('hidden');
        }
        campo.classList.remove('ui-input-invalid');
        campo.removeAttribute('aria-invalid');
        if (error) {
            const descrito = campo.getAttribute('aria-describedby') || '';
            const ids = descrito.split(/\s+/).filter(function (id) { return id && id !== error.id; });
            if (ids.length) campo.setAttribute('aria-describedby', ids.join(' '));
            else campo.removeAttribute('aria-describedby');
        }
    }

    document.addEventListener('invalid', function (event) {
        const campo = event.target;
        if (!(campo instanceof HTMLElement) || !campo.closest('form')) return;
        event.preventDefault();
        insertarError(campo, mensajeValidacion(campo));
        if (!campoInvalidoPendiente && esCampoVisible(campo)) {
            campoInvalidoPendiente = campo;
        }
        if (!focoProgramado) {
            focoProgramado = true;
            setTimeout(function () {
                if (campoInvalidoPendiente && document.contains(campoInvalidoPendiente)) {
                    campoInvalidoPendiente.focus({ preventScroll: false });
                    campoInvalidoPendiente.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
                campoInvalidoPendiente = null;
                focoProgramado = false;
            }, 0);
        }
    }, true);

    function revisarCampo(event) {
        const campo = event.target;
        if (!(campo instanceof HTMLElement) || !erroresCampos.has(campo)) return;
        if (campo.validity.valid) {
            limpiarError(campo);
        } else {
            insertarError(campo, mensajeValidacion(campo));
        }
    }
    document.addEventListener('input', revisarCampo);
    document.addEventListener('change', revisarCampo);

    window.uiLimpiarErroresFormulario = function (form) {
        if (!form) return;
        form.querySelectorAll('.ui-input-invalid').forEach(limpiarError);
    };

    window.uiMostrarErrorCampo = function (campo, mensaje) {
        if (campo instanceof HTMLElement) {
            insertarError(campo, String(mensaje || 'Valor no válido.'));
        }
    };

    window.uiMarcarErrorServidor = function (form, mensaje) {
        if (!form) return false;
        const texto = String(mensaje || '');
        const reglas = [
            { re: /correo/i, selectores: ['input[name="correo"]', 'input[type="email"]'] },
            { re: /usuario/i, selectores: ['input[name="nombre_usuario"]'] },
            { re: /actual/i, selectores: ['input[name="password_actual"]'] },
            { re: /contrase|clave/i, selectores: ['input[name="password"]', 'input[name="password_nueva"], input[name="password_actual"]'] },
            { re: /c[eé]dula|cedula/i, selectores: ['input[name="usuario_cedula"]'] },
            { re: /permiso/i, selectores: ['input[name="nombre_permiso"]'] },
            { re: /rol/i, selectores: ['input[name="rol_nombre"]', 'select[name="rol"]'] },
            { re: /sede/i, selectores: ['select[name="sede"]'] },
            { re: /serial/i, selectores: ['input[name="serial"]'] },
            { re: /c[oó]digo/i, selectores: ['input[name="codigo"]'] },
            { re: /nombre/i, selectores: ['input[name="nombre_activo"]', 'input[name="nombre_inventario"]', 'input[name="nombre_act_digital"]'] },
        ];
        for (const regla of reglas) {
            if (!regla.re.test(texto)) continue;
            for (const selector of regla.selectores) {
                const campo = form.querySelector(selector);
                if (campo && esCampoVisible(campo)) {
                    insertarError(campo, texto);
                    return true;
                }
            }
        }
        return false;
    };

    function guardarBotonCargando(boton, texto) {
        if (!boton || boton.dataset.cargando === '1') return;
        boton.dataset.cargando = '1';
        boton.dataset.htmlOriginal = boton.innerHTML;
        boton.dataset.disabledOriginal = boton.disabled ? '1' : '0';
        boton.classList.add('is-loading');
        boton.setAttribute('aria-busy', 'true');
        boton.innerHTML = '<i class="fas fa-spinner fa-spin" aria-hidden="true"></i><span>' + (texto || boton.dataset.loadingText || 'Guardando...') + '</span>';
    }

    function restaurarBotonCargando(boton) {
        if (!boton || boton.dataset.cargando !== '1') return;
        boton.innerHTML = boton.dataset.htmlOriginal || boton.innerHTML;
        if (boton.dataset.disabledOriginal === '0') boton.disabled = false;
        boton.classList.remove('is-loading');
        boton.removeAttribute('aria-busy');
        delete boton.dataset.cargando;
        delete boton.dataset.htmlOriginal;
        delete boton.dataset.disabledOriginal;
    }

    window.uiCargandoBoton = function (boton, cargando, texto) {
        if (!boton) return;
        if (cargando) {
            guardarBotonCargando(boton, texto);
            boton.disabled = true;
        } else {
            restaurarBotonCargando(boton);
            boton.disabled = false;
        }
    };

    document.addEventListener('submit', function (event) {
        const form = event.target;
        if (!(form instanceof HTMLFormElement)) return;
        if ((form.getAttribute('method') || 'get').toLowerCase() !== 'post') return;
        if (event.defaultPrevented) return;
        if (form.matches('.js-eliminar-activo, .js-eliminar-catalogo, .js-form-eliminar-notificacion, [data-sin-loading]')) return;
        if (form.dataset.enviando === '1') {
            event.preventDefault();
            return;
        }
        form.dataset.enviando = '1';
        const submitter = event.submitter || form.querySelector('button[type="submit"]');
        if (submitter) guardarBotonCargando(submitter);
    });

    window.addEventListener('pageshow', function () {
        document.querySelectorAll('form[data-enviando="1"]').forEach(function (form) {
            delete form.dataset.enviando;
        });
        document.querySelectorAll('button[data-cargando="1"]').forEach(restaurarBotonCargando);
    });
})();
</script>
<script>
(function () {
    let contadorTitulosModal = 0;
    let ultimoFocoModal = null;

    function modalVisible(root) {
        if (!root || root.classList.contains('hidden')) return false;
        return !!(root.offsetWidth || root.offsetHeight || root.getClientRects().length);
    }

    function enfocables(panel) {
        const selector = 'a[href], button:not([disabled]), input:not([disabled]):not([type="hidden"]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])';
        return Array.from(panel.querySelectorAll(selector)).filter(function (el) {
            return !el.closest('.hidden') && !!(el.offsetWidth || el.offsetHeight || el.getClientRects().length);
        });
    }

    function obtenerModalVisible() {
        const paneles = Array.from(document.querySelectorAll('.ui-modal'));
        for (let i = paneles.length - 1; i >= 0; i--) {
            const panel = paneles[i];
            const root = panel.parentElement;
            if (root && modalVisible(root)) return { root: root, panel: panel };
        }
        return null;
    }

    function configurarModal(root, panel) {
        if (!root || root.dataset.uiDialogReady === '1') return;
        root.dataset.uiDialogReady = '1';
        root.setAttribute('role', 'dialog');
        root.setAttribute('aria-modal', 'true');

        const heading = panel.querySelector('h1, h2, h3');
        if (heading) {
            if (!heading.id) {
                contadorTitulosModal++;
                heading.id = 'ui-modal-title-' + contadorTitulosModal;
            }
            if (!root.hasAttribute('aria-labelledby') && !root.hasAttribute('aria-label')) {
                root.setAttribute('aria-labelledby', heading.id);
            }
        } else if (!root.hasAttribute('aria-label')) {
            root.setAttribute('aria-label', 'Ventana de diálogo');
        }

        let estabaVisible = modalVisible(root);
        const observer = new MutationObserver(function () {
            const visible = modalVisible(root);
            if (visible && !estabaVisible) {
                estabaVisible = true;
                ultimoFocoModal = document.activeElement;
                setTimeout(function () {
                    const items = enfocables(panel);
                    const primerCampo = items.find(function (el) {
                        return /^(INPUT|SELECT|TEXTAREA)$/.test(el.tagName);
                    });
                    const objetivo = primerCampo || items[1] || items[0] || panel;
                    if (objetivo === panel && !panel.hasAttribute('tabindex')) {
                        panel.setAttribute('tabindex', '-1');
                    }
                    objetivo.focus({ preventScroll: true });
                }, 30);
            } else if (!visible && estabaVisible) {
                estabaVisible = false;
                if (ultimoFocoModal && document.contains(ultimoFocoModal) && typeof ultimoFocoModal.focus === 'function') {
                    setTimeout(function () {
                        ultimoFocoModal.focus({ preventScroll: true });
                    }, 10);
                }
            }
        });
        observer.observe(root, { attributes: true, attributeFilter: ['class', 'style'] });
    }

    function cerrarModal(root) {
        if (!root) return;
        const botonCerrar = Array.from(root.querySelectorAll('button')).find(function (btn) {
            const texto = (btn.getAttribute('onclick') || '') + ' ' + (btn.getAttribute('aria-label') || '');
            return /cerrar|closeModal/i.test(texto) && !btn.closest('.hidden');
        });
        if (botonCerrar) botonCerrar.click();
    }

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.ui-modal').forEach(function (panel) {
            if (panel.parentElement) configurarModal(panel.parentElement, panel);
        });

        // Asocia etiquetas sin "for" con su unico campo cercano.
        let contadorCampos = 0;
        document.querySelectorAll('label:not([for])').forEach(function (label) {
            if (label.querySelector('input, select, textarea')) return;
            const padre = label.parentElement;
            if (!padre) return;
            const controles = Array.from(padre.querySelectorAll('input:not([type="hidden"]):not([type="checkbox"]):not([type="radio"]), select, textarea'));
            if (controles.length !== 1) return;
            const control = controles[0];
            if (!control.id) {
                contadorCampos++;
                control.id = 'ui-field-' + contadorCampos;
            }
            label.htmlFor = control.id;
        });
    });

    document.addEventListener('keydown', function (event) {
        const swal = document.querySelector('.swal2-container');
        if (swal && getComputedStyle(swal).display !== 'none') return;
        const modal = obtenerModalVisible();
        if (!modal) return;

        if (event.key === 'Escape') {
            event.preventDefault();
            cerrarModal(modal.root);
            return;
        }

        if (event.key === 'Tab') {
            const items = enfocables(modal.panel);
            if (!items.length) {
                event.preventDefault();
                return;
            }
            const primero = items[0];
            const ultimo = items[items.length - 1];
            if (event.shiftKey && document.activeElement === primero) {
                event.preventDefault();
                ultimo.focus();
            } else if (!event.shiftKey && document.activeElement === ultimo) {
                event.preventDefault();
                primero.focus();
            } else if (!modal.panel.contains(document.activeElement)) {
                event.preventDefault();
                primero.focus();
            }
        }
    });
})();
</script>
