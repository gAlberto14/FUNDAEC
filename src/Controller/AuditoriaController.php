<?php
namespace App\Controller;

use App\Models\Database;
use App\Models\Auditoria;
use PDO;

class AuditoriaController
{
    public function index()
    {
        $db = (new Database())->getConnection();
        $auditoriaModel = new Auditoria($db);

        $creadosHoy = $auditoriaModel->creadosHoy();
        $modificadosHoy = $auditoriaModel->modificadosHoy();
        $eliminadosHoy = $auditoriaModel->eliminadosHoy();

        $logs = $db->query("SELECT b.*, u.primer_nombre,u.primer_apellido, CONCAT(u.primer_nombre, ' ', u.primer_apellido) as nombre_usuario, a.nombre as nombre_accion 
                    FROM bitacora b 
                    JOIN usuarios u ON b.autor = u.usuario_cedula 
                    JOIN accion a ON b.accion = a.id 
                    ORDER BY b.fecha_registro DESC LIMIT 100")->fetchAll(PDO::FETCH_ASSOC);

        $currentView = 'auditoria';

        include __DIR__ . '/../View/Auditoria.php';
    }
}
?>