
    <?php
    $mesesDashboard = ['enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];
    $fechaDashboard = date('d') . ' de ' . $mesesDashboard[(int) date('n') - 1] . ' de ' . date('Y');
    ?>
    <div class="max-w-7xl mx-auto space-y-8 animate-in fade-in duration-700">
        
        <div class="bg-denim text-white p-10 rounded-[2.5rem] shadow-xl relative overflow-hidden group">
            <div class="absolute top-0 right-0 w-64 h-64 bg-white/5 rounded-full -mr-32 -mt-32 transition-transform duration-1000 group-hover:scale-150"></div>
            <div class="relative z-10 flex flex-col lg:flex-row justify-between items-center gap-6">
                <div class="space-y-2 text-center lg:text-left">
                    <h2 class="text-3xl font-black tracking-tight">Panel Operativo <span class="text-keylime">FUNDAEC</span></h2>
                    <p class="text-sm font-bold text-white/90 max-w-md">Reporte de flujo de activos actualizado al <?= htmlspecialchars($fechaDashboard, ENT_QUOTES, 'UTF-8') ?>.</p>
                </div>
                <div class="bg-white/10 backdrop-blur-md px-6 py-4 rounded-xl border border-white/20 text-center">
                    <p class="text-[10px] font-black uppercase tracking-widest text-keylime">Sedes Activas</p>
                    <p class="text-lg font-black mt-1">12 Nodos</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-white p-8 rounded-2xl border border-denim/10 shadow-sm transition-all hover:-translate-y-1">
                <div class="flex items-center justify-between mb-6">
                    <div class="p-3.5 rounded-xl bg-cerulean/10 text-cerulean border border-black/5">
                        <i class="fas fa-box text-xl"></i>
                    </div>
                    <span class="text-[9px] font-black text-denim/40 uppercase tracking-widest">Total</span>
                </div>
                <p class="text-[10px] font-black text-denim/90 uppercase tracking-widest">Equipos Totales</p>
                <h3 class="text-3xl font-black text-denim mt-1.5"><?= $stats['totales'] ?></h3>
            </div>

            <div class="bg-white p-8 rounded-2xl border border-denim/10 shadow-sm transition-all hover:-translate-y-1">
                <div class="flex items-center justify-between mb-6">
                    <div class="p-3.5 rounded-xl bg-green-100 text-green-800 border border-black/5">
                        <i class="fas fa-check-circle text-xl"></i>
                    </div>
                    <span class="text-[9px] font-black text-denim/40 uppercase tracking-widest">Ok</span>
                </div>
                <p class="text-[10px] font-black text-denim/90 uppercase tracking-widest">Disponibles</p>
                <h3 class="text-3xl font-black text-denim mt-1.5"><?= $stats['disponibles'] ?></h3>
            </div>
            <div class="bg-white p-8 rounded-2xl border border-denim/10 shadow-sm transition-all hover:-translate-y-1">
                <div class="flex items-center justify-between mb-6">
                    <div class="p-3.5 rounded-xl bg-blue-100 text-blue-300 border border-black/5">
                        <i class="fas fa-clock text-xl"></i>
                    </div>
                    <span class="text-[9px] font-black text-denim/40 uppercase tracking-widest">ocupados</span>
                </div>
                <p class="text-[10px] font-black text-denim/90 uppercase tracking-widest">En Préstamo</p>
                <h3 class="text-3xl font-black text-denim mt-1.5"><?= $stats['prestamos'] ?></h3>
            </div>
            <div class="bg-white p-8 rounded-2xl border border-denim/10 shadow-sm transition-all hover:-translate-y-1">
                <div class="flex items-center justify-between mb-6">
                    <div class="p-3.5 rounded-xl bg-red-100 text-red-800 border border-black/5">
                        <i class="fas fa-tools text-xl"></i>
                    </div>
                    <span class="text-[9px] font-black text-denim/40 uppercase tracking-widest">Alerta</span>
                </div>
                <p class="text-[10px] font-black text-denim/90 uppercase tracking-widest">En Revisión</p>
                <h3 class="text-3xl font-black text-denim mt-1.5"><?= $stats['revision'] ?></h3>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 bg-white rounded-3xl border border-denim/10 shadow-xl overflow-hidden flex flex-col h-[550px]">
                <div class="p-8 border-b border-denim/10 flex items-center justify-between bg-slate-50/50">
                    <div>
                        <h4 class="font-black text-denim uppercase tracking-tight text-lg">Monitor Operativo</h4>
                        <p class="text-[10px] text-denim/40 font-bold uppercase tracking-widest mt-1">Tiempo real • Auditoría Permanente</p>
                    </div>
                </div>
                <div class="overflow-auto">
                    <table class="w-full text-left">
                        <thead class="bg-slate-50 sticky top-0 border-b border-denim/10">
                            <tr>
                                <th class="p-6 text-[10px] uppercase font-black text-denim/60 tracking-widest">Activo</th>
                                <th class="p-6 text-[10px] uppercase font-black text-denim/60 tracking-widest">Categoría</th>
                                <th class="p-6 text-[10px] uppercase font-black text-denim/60 tracking-widest">Estado</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <?php foreach ($equipos as $equipo): ?>
                            <tr class="hover:bg-slate-50 transition-all">
                                <td class="p-6 font-black text-xs text-denim"><?= $equipo['nombre'] ?></td>
                                <td class="p-6 text-xs font-black text-slate-500 uppercase"><?= $equipo['nombre_categoria'] ?></td>
                                <td class="p-6">
                                    <span class="px-3 py-1.5 rounded-lg text-[9px] font-black uppercase tracking-widest border <?= $equipo['estado'] == 1 ? 'bg-green-100 text-green-800 border-green-200' : 'bg-red-50 text-red-800 border-red-200' ?>">
                                        <?= $equipo['estado'] == 1 ? 'Disponible' : 'Mantenimiento' ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="bg-white rounded-3xl border border-denim/10 shadow-xl p-8 flex flex-col h-[550px]">
                <div class="flex items-center space-x-3 mb-8 border-b pb-5">
                    <div class="w-10 h-10 rounded-xl bg-cerulean/10 text-cerulean flex items-center justify-center border border-cerulean/20">
                        <i class="fas fa-shield-alt text-lg"></i>
                    </div>
                    <h4 class="font-black text-denim uppercase tracking-tight text-base">Bitácora de Control</h4>
                </div>
                <div class="flex-1 space-y-6">
                    <div class="flex space-x-4">
                        <div class="w-9 h-9 rounded-lg bg-denim/5 flex items-center justify-center border border-denim/10">
                            <i class="fas fa-bolt text-sm text-denim"></i>
                        </div>
                        <div>
                            <p class="text-xs font-black text-denim">Auditoría Ejecutada</p>
                            <p class="text-[10px] text-slate-400 font-bold mt-1">Reporte finalizado Cali.</p>
                            <p class="text-[9px] text-denim/40 mt-1.5 font-black uppercase tracking-widest">
                                <i class="far fa-clock mr-1"></i> Recién ahora
                            </p>
                        </div>
                    </div>
                </div>
                <!-- <a href="/logout" class="mt-8 w-full py-4 bg-red-50 text-red-600 rounded-xl text-[9px] font-black uppercase tracking-[0.2em] text-center hover:bg-red-600 hover:text-white transition-all">
                    Cerrar Sesión
                </a> -->
            </div>
        </div>
    </div>