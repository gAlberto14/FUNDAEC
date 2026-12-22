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
            'alquileres_por_vencer' => 0,
            'licencias_vencidas' => 0,
            'licencias_por_vencer' => 0,
            'garantias_vencidas' => 0,
            'garantias_por_vencer' => 0,
            'extintores_vencidos' => 0,
            'extintores_por_vencer' => 0,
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

        // LICENCIAS VENCIDAS
        $sql = "SELECT d.id, d.nombre_act_digital, d.fecha_vencimiento,
                       i.nombre AS nombre_inventario
                FROM inventario_digital d
                JOIN inventario i ON i.id_inventario = d.id_inventario
                WHERE i.activo = 1
                  AND i.tipo_inventario = 2
                  AND d.fecha_vencimiento IS NOT NULL
                  AND d.fecha_vencimiento < CURDATE()
                  AND NOT EXISTS (
                      SELECT 1 FROM notificacion n
                      WHERE n.referencia_id = d.id
                        AND n.referencia_tabla = 'inventario_digital'
                        AND n.titulo LIKE 'Licencia Vencida:%'
                  )";

        $licenciasVencidas = $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);

        foreach ($licenciasVencidas as $licencia) {
            $fechaVencimiento = new DateTime($licencia['fecha_vencimiento']);
            $hoy = new DateTime('today');
            $diasVencida = max(1, (int) $hoy->diff($fechaVencimiento)->days);

            $notificacion->crear(
                'alerta',
                "Licencia Vencida: {$licencia['nombre_act_digital']}",
                "La licencia {$licencia['nombre_act_digital']} del inventario {$licencia['nombre_inventario']} venció el {$licencia['fecha_vencimiento']} hace {$diasVencida} día" . ($diasVencida === 1 ? '' : 's') . ". Se requiere revisión.",
                'alta',
                (int) $licencia['id'],
                'inventario_digital'
            );

            $contadores['licencias_vencidas']++;
        }

        // LICENCIAS POR VENCER (1 mes de anticipación)
        $sql = "SELECT d.id, d.nombre_act_digital, d.fecha_vencimiento,
                       i.nombre AS nombre_inventario
                FROM inventario_digital d
                JOIN inventario i ON i.id_inventario = d.id_inventario
                WHERE i.activo = 1
                  AND i.tipo_inventario = 2
                  AND d.fecha_vencimiento IS NOT NULL
                  AND d.fecha_vencimiento >= CURDATE()
                  AND d.fecha_vencimiento <= DATE_ADD(CURDATE(), INTERVAL 30 DAY)
                  AND NOT EXISTS (
                      SELECT 1 FROM notificacion n
                      WHERE n.referencia_id = d.id
                        AND n.referencia_tabla = 'inventario_digital'
                        AND n.titulo LIKE 'Licencia Por Vencer:%'
                  )";

        $licenciasPorVencer = $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);

        foreach ($licenciasPorVencer as $licencia) {
            $fechaVencimiento = new DateTime($licencia['fecha_vencimiento']);
            $hoy = new DateTime('today');
            $diasRestantes = max(0, (int) $hoy->diff($fechaVencimiento)->days);
            $textoDias = $diasRestantes === 0 ? 'vence hoy' : 'vence en ' . $diasRestantes . ' día' . ($diasRestantes === 1 ? '' : 's');

            $notificacion->crear(
                'alerta',
                "Licencia Por Vencer: {$licencia['nombre_act_digital']}",
                "La licencia {$licencia['nombre_act_digital']} del inventario {$licencia['nombre_inventario']} {$textoDias} ({$licencia['fecha_vencimiento']}). Gestiona su renovación.",
                'alta',
                (int) $licencia['id'],
                'inventario_digital'
            );

            $contadores['licencias_por_vencer']++;
        }

        // GARANTÍAS VENCIDAS
        $sql = "SELECT f.id, f.nombre_activo, f.codigo, f.garantia_fin
                FROM inventario_fisico f
                JOIN inventario i ON i.id_inventario = f.id_inventario
                WHERE i.activo = 1
                  AND i.tipo_inventario = 1
                  AND f.tiene_garantia = 1
                  AND f.garantia_fin IS NOT NULL
                  AND f.estado <> 7
                  AND f.garantia_fin < CURDATE()
                  AND NOT EXISTS (
                      SELECT 1 FROM notificacion n
                      WHERE n.referencia_id = f.id
                        AND n.referencia_tabla = 'garantia'
                        AND n.titulo LIKE 'Garantía Vencida:%'
                  )";

        $garantiasVencidas = $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);

        foreach ($garantiasVencidas as $garantia) {
            $fechaFin = new DateTime($garantia['garantia_fin']);
            $hoy = new DateTime('today');
            $diasVencida = max(1, (int) $hoy->diff($fechaFin)->days);

            $notificacion->crear(
                'alerta',
                "Garantía Vencida: {$garantia['nombre_activo']} ({$garantia['codigo']})",
                "La garantía del activo {$garantia['nombre_activo']} ({$garantia['codigo']}) venció el {$garantia['garantia_fin']} hace {$diasVencida} día" . ($diasVencida === 1 ? '' : 's') . ". Se requiere revisión.",
                'alta',
                (int) $garantia['id'],
                'garantia'
            );

            $contadores['garantias_vencidas']++;
        }

        // GARANTÍAS POR VENCER (1 mes de anticipación)
        $sql = "SELECT f.id, f.nombre_activo, f.codigo, f.garantia_fin
                FROM inventario_fisico f
                JOIN inventario i ON i.id_inventario = f.id_inventario
                WHERE i.activo = 1
                  AND i.tipo_inventario = 1
                  AND f.tiene_garantia = 1
                  AND f.garantia_fin IS NOT NULL
                  AND f.estado <> 7
                  AND f.garantia_fin >= CURDATE()
                  AND f.garantia_fin <= DATE_ADD(CURDATE(), INTERVAL 30 DAY)
                  AND NOT EXISTS (
                      SELECT 1 FROM notificacion n
                      WHERE n.referencia_id = f.id
                        AND n.referencia_tabla = 'garantia'
                        AND n.titulo LIKE 'Garantía Por Vencer:%'
                  )";

        $garantiasPorVencer = $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);

        foreach ($garantiasPorVencer as $garantia) {
            $fechaFin = new DateTime($garantia['garantia_fin']);
            $hoy = new DateTime('today');
            $diasRestantes = max(0, (int) $hoy->diff($fechaFin)->days);
            $textoDias = $diasRestantes === 0 ? 'vence hoy' : 'vence en ' . $diasRestantes . ' día' . ($diasRestantes === 1 ? '' : 's');

            $notificacion->crear(
                'alerta',
                "Garantía Por Vencer: {$garantia['nombre_activo']} ({$garantia['codigo']})",
                "La garantía del activo {$garantia['nombre_activo']} ({$garantia['codigo']}) {$textoDias} ({$garantia['garantia_fin']}). Gestiona su revisión o renovación.",
                'alta',
                (int) $garantia['id'],
                'garantia'
            );

            $contadores['garantias_por_vencer']++;
        }

        // EXTINTORES VENCIDOS (categoria SST, atributo Próximo vencimiento)
        $sqlExtintoresBase = "FROM inventario_fisico f
                JOIN inventario i ON i.id_inventario = f.id_inventario
                JOIN subcategorias_equipos s ON s.id_subcategoria = f.id_subcategoria AND s.slug = 'extintor'
                JOIN (
                    SELECT ia.id_activo, MIN(ia.valor_texto) AS fecha_vencimiento
                    FROM inventario_atributos ia
                    JOIN atributos a ON a.id_atributo = ia.id_atributo
                    WHERE a.slug = 'fecha_proximo_vencimiento'
                    GROUP BY ia.id_activo
                ) av ON av.id_activo = f.id
                WHERE i.activo = 1
                  AND i.tipo_inventario = 1
                  AND f.id_categoria = 11
                  AND f.estado <> 7
                  AND av.fecha_vencimiento IS NOT NULL
                  AND TRIM(av.fecha_vencimiento) <> ''
                  AND av.fecha_vencimiento REGEXP '^[0-9]{4}-[0-9]{2}-[0-9]{2}$'";

        $sql = "SELECT f.id, f.nombre_activo, f.codigo, av.fecha_vencimiento
                {$sqlExtintoresBase}
                  AND DATE(av.fecha_vencimiento) < CURDATE()
                  AND NOT EXISTS (
                      SELECT 1 FROM notificacion n
                      WHERE n.referencia_id = f.id
                        AND n.referencia_tabla = 'extintor'
                        AND n.titulo LIKE 'Extintor Vencido:%'
                  )";

        $extintoresVencidos = $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);

        foreach ($extintoresVencidos as $extintor) {
            $fechaVencimiento = new DateTime($extintor['fecha_vencimiento']);
            $hoy = new DateTime('today');
            $diasVencido = max(1, (int) $hoy->diff($fechaVencimiento)->days);

            $notificacion->crear(
                'alerta',
                "Extintor Vencido: {$extintor['nombre_activo']} ({$extintor['codigo']})",
                "El extintor {$extintor['nombre_activo']} ({$extintor['codigo']}) venció el {$extintor['fecha_vencimiento']} hace {$diasVencido} día" . ($diasVencido === 1 ? '' : 's') . ". Se requiere revisión.",
                'alta',
                (int) $extintor['id'],
                'extintor'
            );

            $contadores['extintores_vencidos']++;
        }

        // EXTINTORES POR VENCER (1 mes de anticipación)
        $sql = "SELECT f.id, f.nombre_activo, f.codigo, av.fecha_vencimiento
                {$sqlExtintoresBase}
                  AND DATE(av.fecha_vencimiento) >= CURDATE()
                  AND DATE(av.fecha_vencimiento) <= DATE_ADD(CURDATE(), INTERVAL 30 DAY)
                  AND NOT EXISTS (
                      SELECT 1 FROM notificacion n
                      WHERE n.referencia_id = f.id
                        AND n.referencia_tabla = 'extintor'
                        AND n.titulo LIKE 'Extintor Por Vencer:%'
                  )";

        $extintoresPorVencer = $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);

        foreach ($extintoresPorVencer as $extintor) {
            $fechaVencimiento = new DateTime($extintor['fecha_vencimiento']);
            $hoy = new DateTime('today');
            $diasRestantes = max(0, (int) $hoy->diff($fechaVencimiento)->days);
            $textoDias = $diasRestantes === 0 ? 'vence hoy' : 'vence en ' . $diasRestantes . ' día' . ($diasRestantes === 1 ? '' : 's');

            $notificacion->crear(
                'alerta',
                "Extintor Por Vencer: {$extintor['nombre_activo']} ({$extintor['codigo']})",
                "El extintor {$extintor['nombre_activo']} ({$extintor['codigo']}) {$textoDias} ({$extintor['fecha_vencimiento']}). Gestiona su recarga o revisión.",
                'alta',
                (int) $extintor['id'],
                'extintor'
            );

            $contadores['extintores_por_vencer']++;
        }

        return $contadores;
    }
}
