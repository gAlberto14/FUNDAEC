<?php
namespace App\Tasks;

use App\Models\Database;
use App\Models\Notificacion;
use App\Models\Configuracion;
use PDO;
use DateTime;

class NotificacionVencida
{
    public static function ejecutar()
    {
        $db = (new Database())->getConnection();
        $notificacion = new Notificacion($db);
        $config = Configuracion::getInstance($db);

        $contadores = [
            'prestamos_vencidos' => 0,
            'prestamos_por_vencer' => 0,
            'alquileres_vencidos' => 0,
            'alquileres_por_vencer' => 0
        ];

        // PRÉSTAMOS VENCIDOS 
        $sql = "SELECT p.*, i.nombre_activo, i.codigo
                FROM prestamo p
                JOIN inventario_fisico i ON p.id_activo_fisico = i.id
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
            $diasVencido = (new DateTime())->diff(new DateTime($prestamo['fecha_fin']))->days;
            
            $notificacion->crear(
                'alerta',
                "Préstamo Vencido: {$prestamo['nombre_activo']} {$prestamo['codigo']}",
                "El equipo asignado a {$prestamo['responsable']} debió retornar hace {$diasVencido} días. Se requiere acción inmediata.",
                'alta',
                $prestamo['id_prestamo'],
                'prestamo'
            );
            
            $contadores['prestamos_vencidos']++;
        }

        // PRÉSTAMOS POR VENCER (según configuración) 
        $horasAlerta = $config->getAlertaVencimientoHoras();
        
        $sql = "SELECT p.*, i.nombre_activo, i.codigo
                FROM prestamo p
                JOIN inventario_fisico i ON p.id_activo_fisico = i.id
                WHERE p.estado = 'activo' 
                AND TIMESTAMPDIFF(HOUR, NOW(), p.fecha_fin) <= ?
                AND TIMESTAMPDIFF(HOUR, NOW(), p.fecha_fin) > 0
                AND NOT EXISTS (
                    SELECT 1 FROM notificacion n 
                    WHERE n.referencia_id = p.id_prestamo 
                    AND n.referencia_tabla = 'prestamo'
                    AND n.titulo LIKE '%Por Vencer%'
                    AND n.fecha_creacion > DATE_SUB(NOW(), INTERVAL 1 DAY)
                )";

        $stmt = $db->prepare($sql);
        $stmt->execute([$horasAlerta]);
        $prestamosPorVencer = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($prestamosPorVencer as $prestamo) {
            $horasRestantes = round(
                (new DateTime($prestamo['fecha_fin']))->getTimestamp() - (new DateTime())->getTimestamp()
            ) / 3600;
            
            $notificacion->crear(
                'alerta',
                "Préstamo Por Vencer: {$prestamo['nombre_activo']} {$prestamo['codigo']}",
                "El equipo asignado a {$prestamo['responsable']} debe retornar en {$horasRestantes} horas. Fecha límite: {$prestamo['fecha_fin']}",
                'media',
                $prestamo['id_prestamo'],
                'prestamo'
            );
            
            $contadores['prestamos_por_vencer']++;
        }

        // ALQUILERES VENCIDOS
        $sql = "SELECT a.*, i.nombre_activo, i.codigo
                FROM alquiler a
                JOIN inventario_fisico i ON a.activo = i.id
                WHERE a.estado = 'en curso'
                AND a.fecha_fin < CURDATE()
                AND NOT EXISTS (
                    SELECT 1 FROM notificacion n 
                    WHERE n.referencia_id = a.id_alquiler 
                    AND n.referencia_tabla = 'alquiler'
                    AND n.titulo LIKE '%Vencido%'
                    AND n.fecha_creacion > DATE_SUB(NOW(), INTERVAL 1 DAY)
                )";

        $alquileresVencidos = $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);

        foreach ($alquileresVencidos as $alquiler) {
            $diasVencido = (new DateTime())->diff(new DateTime($alquiler['fecha_fin']))->days;
            
            $notificacion->crear(
                'alerta',
                "Alquiler Vencido: {$alquiler['cliente']}",
                "El alquiler de {$alquiler['nombre_activo']} venció hace {$diasVencido} días. Cliente: {$alquiler['cliente']}",
                'alta',
                $alquiler['id_alquiler'],
                'alquiler'
            );
            
            $contadores['alquileres_vencidos']++;
        }

        // ALQUILERES POR VENCER (3 días antes)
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
            
            $contadores['alquileres_por_vencer']++;
        }

        return $contadores;
    }
}