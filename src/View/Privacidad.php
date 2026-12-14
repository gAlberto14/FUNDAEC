<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Aviso de Hábeas Data — SGI FUNDAEC</title>
    <?php include __DIR__ . '/Layout/ThemeHead.php'; ?>
</head>

<body class="bg-app-bg min-h-screen text-denim">
    <button type="button" data-theme-toggle onclick="toggleFundaecTheme()" aria-pressed="false"
        title="Cambiar a tema oscuro"
        class="fixed bottom-4 right-4 z-50 flex items-center gap-2 rounded-full border border-slate-200 bg-white/90 px-4 py-2 text-[10px] font-black uppercase tracking-widest text-denim shadow-lg backdrop-blur transition hover:bg-white">
        <i data-theme-icon class="far fa-moon"></i>
        <span data-theme-label>Tema oscuro</span>
    </button>

    <main class="max-w-3xl mx-auto px-4 sm:px-6 py-10 sm:py-16">
        <a href="/" class="inline-flex items-center text-[10px] font-black uppercase tracking-[0.2em] text-cerulean hover:underline mb-8">
            <span class="mr-2">&larr;</span> Volver al inicio
        </a>

        <div class="bg-white rounded-[2rem] shadow-xl border border-denim/5 p-6 sm:p-10">
            <div class="flex items-center space-x-3 mb-6">
                <div class="w-11 h-11 rounded-2xl bg-denim flex items-center justify-center text-keylime text-xs font-black">
                    SGI
                </div>
                <div>
                    <p class="text-[10px] font-black uppercase tracking-[0.2em] text-denim/40">SGI FUNDAEC</p>
                    <h1 class="text-2xl sm:text-3xl font-black tracking-tight">Aviso de Hábeas Data</h1>
                </div>
            </div>

            <p class="text-sm text-denim/70 leading-relaxed mb-8">
                En cumplimiento de la Ley 1581 de 2012 y del Decreto 1377 de 2013, FUNDAEC informa
                cómo trata los datos personales de las personas que acceden al Sistema de Gestión
                Integrado (SGI).
            </p>

            <section class="space-y-3 mb-8">
                <h2 class="text-sm font-black uppercase tracking-widest text-denim">1. Responsable del tratamiento</h2>
                <p class="text-sm text-denim/70 leading-relaxed">
                    FUNDAEC — Fundación para la Aplicación y Enseñanza de las Ciencias<br>
                    NIT: 900.231.554-1<br>
                    Dirección: Diagonal 45 # 22-10, Sede Administrativa, Cali, Colombia<br>
                    Correo de contacto: <a href="mailto:administracion@fundaec.org" class="text-cerulean hover:underline">administracion@fundaec.org</a>
                </p>
            </section>

            <section class="space-y-3 mb-8">
                <h2 class="text-sm font-black uppercase tracking-widest text-denim">2. Datos que se tratan</h2>
                <p class="text-sm text-denim/70 leading-relaxed">
                    Nombres y apellidos, número de identificación, correo electrónico, rol, sede,
                    credenciales de acceso cifradas, dirección IP, fecha y hora de acceso, y registros
                    de auditoría de las operaciones realizadas en el sistema.
                </p>
            </section>

            <section class="space-y-3 mb-8">
                <h2 class="text-sm font-black uppercase tracking-widest text-denim">3. Finalidades</h2>
                <ul class="list-disc pl-5 space-y-1 text-sm text-denim/70 leading-relaxed">
                    <li>Autenticar la identidad y controlar el acceso al sistema.</li>
                    <li>Gestionar usuarios, roles, permisos y sedes.</li>
                    <li>Registrar y auditar movimientos de inventario y operaciones asociadas.</li>
                    <li>Garantizar la seguridad de la información y prevenir accesos no autorizados.</li>
                    <li>Atender requerimientos, soporte y comunicaciones relacionadas con el SGI.</li>
                </ul>
            </section>

            <section class="space-y-3 mb-8">
                <h2 class="text-sm font-black uppercase tracking-widest text-denim">4. Derechos del titular</h2>
                <p class="text-sm text-denim/70 leading-relaxed">
                    Como titular de los datos, usted puede conocer, actualizar, rectificar y suprimir
                    su información, solicitar prueba de la autorización, revocarla cuando sea procedente
                    y presentar quejas ante la Superintendencia de Industria y Comercio (SIC).
                </p>
            </section>

            <section class="space-y-3 mb-8">
                <h2 class="text-sm font-black uppercase tracking-widest text-denim">5. Cómo ejercer sus derechos</h2>
                <p class="text-sm text-denim/70 leading-relaxed">
                    Envíe una solicitud al correo
                    <a href="mailto:administracion@fundaec.org" class="text-cerulean hover:underline">administracion@fundaec.org</a>
                    indicando su nombre, documento de identidad y la petición concreta. La solicitud
                    será atendida en los términos establecidos por la ley.
                </p>
            </section>

            <section class="space-y-3 mb-8">
                <h2 class="text-sm font-black uppercase tracking-widest text-denim">6. Seguridad y conservación</h2>
                <p class="text-sm text-denim/70 leading-relaxed">
                    Las contraseñas se almacenan cifradas. El acceso a la información está restringido
                    por roles y se registra en bitácoras de auditoría. Los datos se conservan durante el
                    tiempo necesario para cumplir las finalidades descritas y las obligaciones legales.
                </p>
            </section>

            <p class="text-[10px] font-bold uppercase tracking-widest text-denim/30 border-t border-denim/5 pt-6">
                Última actualización: noviembre de 2026
            </p>
        </div>
    </main>
</body>

</html>
