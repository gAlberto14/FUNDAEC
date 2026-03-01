<?php
namespace App\Tasks;

use App\Models\Database;
use App\Models\Notificacion;
use PDO;

class NotificacionVencida
{
    public static function ejecutar()
    {
        $db = (new Database())->getConnection();
        $notificacion = new Notificacion($db);

        // Buscar préstamos vencidos sin notificación reciente
        $sql = "SELECT p.*, i.nombre_activo, i.codigo
                FROM prestamo p
                JOIN inventario_fisico i ON p.activo = i.id
                WHERE p.estado = 'activo' 
                AND p.fecha_fin < CURDATE()
                AND NOT EXISTS (
                    SELECT 1 FROM notificacion n 
                    WHERE n.referencia_id = p.id_prestamo 
                    AND n.referencia_tabla = 'prestamo'
                    AND n.titulo LIKE '%Vencido%'
                    AND n.fecha_creacion > DATE_SUB(NOW(), INTERVAL 1 DAY)
                )";

        $prestamosVencidos = $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);

        foreach ($prestamosVencidos as $prestamo) {
            $diasVencido = (new \DateTime())->diff(new \DateTime($prestamo['fecha_fin']))->days;
            
            $notificacion->crear(
                'alerta',
                "Préstamo Vencido: {$prestamo['nombre_activo']} {$prestamo['codigo']}",
                "El equipo asignado a {$prestamo['responsable']} debió retornar hace {$diasVencido} días. Se requiere acción inmediata.",
                'alta',
                $prestamo['id_prestamo'],
                'prestamo'
            );
        }

        // Buscar alquileres por vencer (3 días antes)
        $sql = "SELECT a.*, i.nombre_activo, i.codigo
                FROM alquiler a
                JOIN inventario_fisico i ON a.activo = i.id
                WHERE a.estado = 'en curso'
                AND DATEDIFF(a.fecha_fin, CURDATE()) = 3
                AND NOT EXISTS (
                    SELECT 1 FROM notificacion n 
                    WHERE n.referencia_id = a.id_alquiler 
                    AND n.referencia_tabla = 'alquiler'
                    AND n.titulo LIKE '%Por Vencer%'
                    AND n.fecha_creacion > DATE_SUB(NOW(), INTERVAL 1 DAY)
                )";

        $alquileresPorVencer = $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);

        foreach ($alquileresPorVencer as $alquiler) {
            $notificacion->crear(
                'alerta',
                "Alquiler Por Vencer: {$alquiler['cliente']}",
                "El alquiler de {$alquiler['nombre_activo']} finaliza en 3 días ({$alquiler['fecha_fin']}). Cliente: {$alquiler['cliente']}",
                'media',
                $alquiler['id_alquiler'],
                'alquiler'
            );
        }

        return [
            'prestamos_vencidos' => count($prestamosVencidos),
            'alquileres_por_vencer' => count($alquileresPorVencer)
        ];
    }
}