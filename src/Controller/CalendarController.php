<?php
namespace App\Controller;

use App\Models\Database;
use DateTime;
use PDO;

class CalendarController
{
    private function colorTipo($estadoPrestamo, $estadoAlquiler)
    {
        $estadoPrestamo = mb_strtolower((string) $estadoPrestamo, 'UTF-8');
        $estadoAlquiler = mb_strtolower((string) $estadoAlquiler, 'UTF-8');

        if ($estadoPrestamo === 'finalizado') {
            return 'finished';
        }

        if ($estadoPrestamo === 'activo') {
            return 'loan';
        }

        if ($estadoAlquiler === 'en curso') {
            return 'maintenance';
        }

        if ($estadoAlquiler === 'cotizacion') {
            return 'audit';
        }

        return 'audit';
    }

    private function horaBase($seed)
    {
        $seed = (int) $seed;
        $hour = 8 + ($seed % 7); // 08:00 - 14:00
        return str_pad((string) $hour, 2, '0', STR_PAD_LEFT) . ':00:00';
    }

    public function index()
    {
        $db = (new Database())->getConnection();
        $eventos = [];

        $sqlPrestamos = "SELECT p.id_prestamo, p.estado, p.responsable, p.fecha_inicio, p.fecha_fin, p.motivo, p.cantidad,
                                i.nombre_activo, i.codigo
                         FROM prestamo p
                         INNER JOIN inventario_fisico i ON p.id_activo_fisico = i.id
                         ORDER BY p.fecha_inicio DESC";
        $prestamos = $db->query($sqlPrestamos)->fetchAll(PDO::FETCH_ASSOC);

        foreach ($prestamos as $p) {
            $id = (int) ($p['id_prestamo'] ?? 0);
            $fechaInicio = (string) ($p['fecha_inicio'] ?? date('Y-m-d'));
            $fechaFin = (string) ($p['fecha_fin'] ?? $fechaInicio);
            $hInicio = $this->horaBase($id);
            $hFin = date('H:i:s', strtotime($hInicio . ' +1 hour'));
            $tipo = $this->colorTipo($p['estado'] ?? '', '');

            $vencido = (mb_strtolower((string) ($p['estado'] ?? ''), 'UTF-8') === 'activo')
                && (strtotime($fechaFin) < strtotime(date('Y-m-d')));

            $eventos[] = [
                'id' => 'loan_' . $id,
                'title' => ($vencido ? 'Mora: ' : 'Prestamo: ') . (($p['nombre_activo'] ?? 'Activo')),
                'start' => $fechaInicio . 'T' . $hInicio,
                'end' => $fechaInicio . 'T' . $hFin,
                'type' => $vencido ? 'overdue' : $tipo,
                'responsible' => (string) ($p['responsable'] ?? 'Sin responsable'),
                'itemId' => (string) ($p['codigo'] ?? ''),
                'category' => (string) ($p['estado'] ?? ''),
                'location' => '',
                'reason' => trim((string) ($p['motivo'] ?? '')),
                'source' => 'prestamo',
                'source_id' => $id
            ];
        }

        $sqlAlquileres = "SELECT a.id_alquiler, a.estado, a.cliente, a.proyecto, a.fecha_inicio, a.fecha_fin, a.cantidad,
                                 i.nombre_activo, i.codigo
                          FROM alquiler a
                          INNER JOIN inventario_fisico i ON a.activo = i.id
                          ORDER BY a.fecha_inicio DESC";
        $alquileres = $db->query($sqlAlquileres)->fetchAll(PDO::FETCH_ASSOC);

        foreach ($alquileres as $a) {
            $id = (int) ($a['id_alquiler'] ?? 0);
            $estado = mb_strtolower((string) ($a['estado'] ?? ''), 'UTF-8');
            if ($estado === 'cancelado') {
                continue;
            }

            $fechaInicio = (string) ($a['fecha_inicio'] ?? date('Y-m-d'));
            $hInicio = $this->horaBase($id + 1);
            $hFin = date('H:i:s', strtotime($hInicio . ' +90 minutes'));
            $tipo = $this->colorTipo('', $a['estado'] ?? '');

            $tituloBase = $estado === 'en curso' ? 'Mantenimiento' : 'Operacion';
            if ($estado === 'cotizacion') {
                $tituloBase = 'Auditoria';
            }

            $eventos[] = [
                'id' => 'rent_' . $id,
                'title' => $tituloBase . ': ' . (($a['nombre_activo'] ?? 'Activo')),
                'start' => $fechaInicio . 'T' . $hInicio,
                'end' => $fechaInicio . 'T' . $hFin,
                'type' => $tipo,
                'responsible' => (string) ($a['cliente'] ?? 'Sin cliente'),
                'itemId' => (string) ($a['codigo'] ?? ''),
                'category' => (string) ($a['estado'] ?? ''),
                'location' => (string) ($a['proyecto'] ?? 'Proyecto'),
                'reason' => (string) ((int) ($a['cantidad'] ?? 1)),
                'source' => 'alquiler',
                'source_id' => $id
            ];
        }

        $sqlAuditoria = "SELECT b.id_bitacora, b.fecha_registro, b.detalle, b.modulo, a.nombre AS accion,
                                CONCAT(u.primer_nombre, ' ', u.primer_apellido) AS autor_nombre
                         FROM bitacora b
                         INNER JOIN accion a ON b.accion = a.id
                         INNER JOIN usuarios u ON b.autor = u.usuario_cedula
                         ORDER BY b.fecha_registro DESC
                         LIMIT 12";
        $logs = $db->query($sqlAuditoria)->fetchAll(PDO::FETCH_ASSOC);

        foreach ($logs as $idx => $log) {
            $fechaRaw = (string) ($log['fecha_registro'] ?? date('Y-m-d H:i:s'));
            $fecha = new DateTime($fechaRaw);
            $start = $fecha->format('Y-m-d\TH:i:s');
            $end = $fecha->modify('+45 minutes')->format('Y-m-d\TH:i:s');

            $eventos[] = [
                'id' => 'audit_' . (int) ($log['id_bitacora'] ?? $idx),
                'title' => 'Auditoria: ' . (string) ($log['accion'] ?? 'Registro'),
                'start' => $start,
                'end' => $end,
                'type' => 'audit',
                'responsible' => (string) ($log['autor_nombre'] ?? 'Sistema'),
                'itemId' => (string) ($log['modulo'] ?? 'GENERAL'),
                'category' => 'Auditoria',
                'location' => (string) ($log['modulo'] ?? ''),
                'reason' => trim((string) ($log['detalle'] ?? '')),
                'source' => 'bitacora',
                'source_id' => (int) ($log['id_bitacora'] ?? 0)
            ];
        }

        usort($eventos, function ($a, $b) {
            return strcmp((string) ($a['start'] ?? ''), (string) ($b['start'] ?? ''));
        });

        $ahoraIso = date('Y-m-d\TH:i:s');
        $proximasAcciones = array_values(array_filter($eventos, function ($e) use ($ahoraIso) {
            return (string) ($e['start'] ?? '') >= $ahoraIso;
        }));
        $proximasAcciones = array_slice($proximasAcciones, 0, 6);

        $eventosJson = json_encode($eventos, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $currentView = 'calendar';

        include __DIR__ . '/../View/Calendar.php';
    }
}
