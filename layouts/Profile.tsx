
import React from 'react';
import { 
  Mail, Phone, MapPin, Briefcase, 
  ShieldCheck, Camera, Key, Edit3, 
  Fingerprint, ShieldAlert, ChevronRight
} from 'lucide-react';

const Profile: React.FC = () => {
  return (
    <div className="max-w-[1400px] mx-auto space-y-10 pb-16 animate-in fade-in slide-in-from-bottom-8 duration-1000">
      
      <div className="flex flex-col space-y-3">
        <h1 className="text-5xl font-black text-denim dark:text-white tracking-tighter">Mi Perfil Profesional</h1>
        <p className="text-[11px] font-black text-denim/40 dark:text-gray-400 uppercase tracking-[0.3em] ml-1">Configuración de identidad y seguridad de red</p>
      </div>

      <div className="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
        
        {/* COLUMNA IZQUIERDA */}
        <div className="lg:col-span-4 space-y-10">
          
          <div className="bg-white dark:bg-[#13233D] rounded-[3rem] p-12 shadow-2xl dark:shadow-none border border-denim/5 dark:border-white/10 flex flex-col items-center text-center space-y-8 relative overflow-hidden group transition-all">
            <div className="absolute top-0 right-0 w-32 h-32 bg-keylime/10 dark:bg-keylime/5 rounded-full blur-3xl -mr-16 -mt-16 group-hover:scale-150 transition-transform duration-1000" />
            
            <div className="relative">
              <div className="w-48 h-48 rounded-[3.5rem] overflow-hidden border-[6px] border-white dark:border-[#1A2E50] shadow-2xl dark:shadow-[0_20px_50px_rgba(0,0,0,0.5)] relative z-10 transition-transform group-hover:scale-105 duration-700">
                <img src="https://picsum.photos/seed/selena/400/400" alt="Selena Gomez" className="w-full h-full object-cover grayscale-[0.2] group-hover:grayscale-0 transition-all duration-700" />
                <div className="absolute inset-0 bg-denim/40 backdrop-blur-[2px] flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-500 cursor-pointer">
                   <Camera size={32} className="text-white" />
                </div>
              </div>
              <div className="absolute -bottom-2 -right-2 bg-keylime text-denim w-14 h-14 rounded-2xl border-[5px] border-white dark:border-[#1A2E50] flex items-center justify-center z-20 shadow-xl group-hover:rotate-12 transition-transform">
                <ShieldCheck size={28} strokeWidth={2.5} />
              </div>
            </div>
            
            <div className="space-y-3 relative z-10">
              <h2 className="text-4xl font-black text-denim dark:text-white tracking-tighter">Selena Gomez</h2>
              <div className="flex flex-col items-center space-y-3">
                <span className="px-6 py-2 bg-cerulean/10 dark:bg-keylime text-cerulean dark:text-denim rounded-2xl text-[10px] font-black uppercase tracking-[0.25em] border border-cerulean/20 shadow-sm">
                  Administrador
                </span>
                <div className="flex items-center space-x-2">
                  <Fingerprint size={12} className="text-denim/20 dark:text-gray-400" />
                  <span className="text-[10px] font-black text-denim/40 dark:text-gray-400 uppercase tracking-[0.15em]">ID: FD-922-PRO</span>
                </div>
              </div>
            </div>

            <div className="w-full pt-10 border-t border-denim/5 dark:border-white/10 flex justify-between items-center px-4">
               <span className="text-[10px] font-black text-denim/30 dark:text-gray-400 uppercase tracking-widest">Estado</span>
               <div className="flex items-center space-x-2 py-1.5 px-4 bg-green-50 dark:bg-green-500/20 rounded-full border border-green-100 dark:border-green-500/30">
                  <div className="w-2 h-2 rounded-full bg-green-500 animate-pulse" />
                  <span className="text-[10px] font-black text-green-700 dark:text-green-300 uppercase tracking-widest">Cuenta Activa</span>
               </div>
            </div>
          </div>

          <div className="bg-white dark:bg-[#13233D] rounded-[3rem] p-12 shadow-xl dark:shadow-none border border-denim/5 dark:border-white/10 space-y-10">
            <h3 className="text-xs font-black uppercase tracking-[0.25em] text-denim dark:text-gray-300 border-b border-denim/5 dark:border-white/10 pb-6">Información de Enlace</h3>
            
            <div className="space-y-8">
              {[
                { label: 'Email Corporativo', val: 'selena.gomez@fundaec.org', icon: Mail, color: 'text-cerulean dark:text-white', bg: 'bg-cerulean/10 dark:bg-white/10' },
                { label: 'Teléfono Directo', val: '+57 312 445 0092', icon: Phone, color: 'text-olympic dark:text-white', bg: 'bg-olympic/10 dark:bg-white/10' },
                { label: 'Sede Asignada', val: 'Cali - Centro de Operaciones', icon: MapPin, color: 'text-keylime dark:text-keylime', bg: 'bg-keylime/10 dark:bg-keylime/10' }
              ].map((item, idx) => (
                <div key={idx} className="flex items-start space-x-5 group cursor-pointer">
                  <div className={`w-14 h-14 rounded-2xl ${item.bg} flex items-center justify-center ${item.color} border border-black/5 dark:border-white/5 group-hover:scale-110 transition-transform duration-500`}>
                    <item.icon size={22} />
                  </div>
                  <div className="pt-1 overflow-hidden">
                    <p className="text-[9px] font-black text-denim/30 dark:text-gray-400 uppercase tracking-widest mb-1">{item.label}</p>
                    <p className="text-sm font-black text-denim dark:text-white truncate leading-tight group-hover:text-cerulean dark:group-hover:text-keylime transition-colors">{item.val}</p>
                  </div>
                </div>
              ))}
            </div>
          </div>
        </div>

        {/* COLUMNA DERECHA */}
        <div className="lg:col-span-8 space-y-10">
          
          <div className="bg-white dark:bg-[#13233D] rounded-[3.5rem] p-12 shadow-2xl dark:shadow-none border border-denim/5 dark:border-white/10">
            <div className="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-6 mb-16">
              <div className="flex items-center space-x-5">
                <div className="w-16 h-16 rounded-[1.5rem] bg-cerulean/10 dark:bg-white/10 text-cerulean dark:text-white flex items-center justify-center border border-cerulean/20 dark:border-white/5 shadow-inner">
                  <Briefcase size={32} strokeWidth={1.5} />
                </div>
                <div>
                  <h3 className="text-3xl font-black text-denim dark:text-white tracking-tighter">Expediente del Colaborador</h3>
                  <p className="text-[10px] text-denim/40 dark:text-gray-400 font-black uppercase tracking-widest mt-1">Detalles de vinculación institucional FUNDAEC</p>
                </div>
              </div>
              <button className="flex items-center space-x-3 px-10 py-5 bg-eggshell/50 dark:bg-white/5 text-denim dark:text-white font-black text-[10px] uppercase tracking-[0.2em] rounded-2xl border border-denim/5 dark:border-white/10 shadow-sm hover:bg-denim hover:text-white dark:hover:bg-keylime dark:hover:text-denim transition-all duration-500 active:scale-95 group">
                <Edit3 size={16} className="group-hover:rotate-12 transition-transform" />
                <span>Editar Datos</span>
              </button>
            </div>

            <div className="grid grid-cols-1 md:grid-cols-2 gap-x-16 gap-y-12">
              {[
                { label: 'Nombre Legal Completo', val: 'Selena Maria Gomez Herrera' },
                { label: 'Cargo Institucional', val: 'Director Regional de Inventarios' },
                { label: 'Fecha de Vinculación', val: '12 de Marzo, 2024' },
                { label: 'Área de Operación', val: 'Logística & Auditoría Técnica' },
                { label: 'País / Región Base', val: 'Colombia' },
                { label: 'Uso Horario Local', val: 'GMT -5 (Bogotá, CO)' }
              ].map((item, idx) => (
                <div key={idx} className="space-y-3 border-b border-denim/5 dark:border-white/10 pb-8 group">
                  <p className="text-[10px] font-black text-denim/20 dark:text-gray-400 uppercase tracking-[0.3em] group-hover:text-cerulean dark:group-hover:text-keylime transition-colors">{item.label}</p>
                  <p className="text-xl font-black text-denim dark:text-white tracking-tight group-hover:translate-x-1 transition-transform duration-500">{item.val}</p>
                </div>
              ))}
            </div>

            <div className="mt-20 pt-16 border-t border-denim/10 dark:border-white/10 space-y-10">
               <div className="flex items-center space-x-4">
                  <div className="w-14 h-14 rounded-2xl bg-red-100 dark:bg-red-500/20 text-red-700 dark:text-red-400 flex items-center justify-center border border-red-200 dark:border-red-500/30 shadow-sm">
                    <ShieldAlert size={28} />
                  </div>
                  <div>
                    <h4 className="text-2xl font-black text-denim dark:text-white tracking-tight">Privacidad y Seguridad</h4>
                    <p className="text-[10px] text-denim/30 dark:text-gray-400 font-black uppercase tracking-widest">Protocolos de blindaje de cuenta corporativa</p>
                  </div>
               </div>

               <div className="grid grid-cols-1 md:grid-cols-2 gap-10">
                  <div className="bg-eggshell/20 dark:bg-[#1A2E50] p-10 rounded-[2.5rem] border border-denim/5 dark:border-white/5 hover:shadow-xl transition-all duration-700 group">
                    <div className="flex items-center space-x-3 mb-6">
                       <Key size={18} className="text-denim/40 dark:text-gray-300" />
                       <h5 className="text-[10px] font-black text-denim dark:text-white uppercase tracking-widest">Contraseña de Acceso</h5>
                    </div>
                    <p className="text-xs font-bold text-denim/60 dark:text-gray-400 leading-relaxed mb-8">Último cambio hace 45 días. Mantenga su clave actualizada para evitar accesos no autorizados.</p>
                    <button className="w-full py-5 bg-white dark:bg-white/10 text-denim dark:text-white font-black border border-denim/10 dark:border-transparent rounded-2xl text-[10px] uppercase tracking-widest shadow-sm hover:bg-denim hover:text-white dark:hover:bg-white dark:hover:text-denim transition-all duration-500">
                      Actualizar Credenciales
                    </button>
                  </div>

                  <div className="bg-eggshell/20 dark:bg-[#1A2E50] p-10 rounded-[2.5rem] border border-denim/5 dark:border-white/5 hover:shadow-xl transition-all duration-700 group">
                    <div className="flex items-center space-x-3 mb-6">
                       <ShieldCheck size={18} className="text-keylime" />
                       <h5 className="text-[10px] font-black text-denim dark:text-white uppercase tracking-widest">Factor Doble (2FA)</h5>
                    </div>
                    <p className="text-xs font-bold text-denim/60 dark:text-gray-400 leading-relaxed mb-8">Agregue una capa extra de protección vinculando su dispositivo móvil corporativo.</p>
                    <button className="w-full py-5 bg-keylime text-denim font-black rounded-2xl text-[10px] uppercase tracking-widest shadow-2xl shadow-keylime/20 hover:brightness-110 active:scale-95 transition-all duration-500">
                      Gestionar Seguridad
                    </button>
                  </div>
               </div>
            </div>
          </div>

          <div className="bg-denim dark:bg-[#1A2E50] p-12 rounded-[3.5rem] text-white flex flex-col md:flex-row items-center justify-between shadow-2xl border border-transparent dark:border-white/5 relative overflow-hidden group">
            <div className="absolute inset-0 bg-gradient-to-r from-cerulean/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-1000" />
            <div className="relative z-10 space-y-2 text-center md:text-left">
              <p className="text-[10px] font-black text-keylime uppercase tracking-[0.3em]">Auditoría de Acceso</p>
              <h4 className="text-xl font-bold tracking-tight">Último ingreso detectado desde <span className="text-olympic font-black">Cali, CO</span></h4>
              <p className="text-[11px] text-white/40 dark:text-gray-400 font-bold">Hoy • 08:44 AM • Dispositivo MacOS • Versión App 2.5.1</p>
            </div>
            <button className="mt-8 md:mt-0 relative z-10 flex items-center space-x-3 px-8 py-4 bg-white/10 backdrop-blur-md rounded-2xl text-[10px] font-black uppercase tracking-widest border border-white/10 hover:bg-white hover:text-denim transition-all duration-500 group/btn">
              <span>Bitácora Completa</span>
              <ChevronRight size={14} className="group-hover/btn:translate-x-1 transition-transform" />
            </button>
          </div>
        </div>

      </div>
    </div>
  );
};

export default Profile;
