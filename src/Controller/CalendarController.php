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

    private function normalizarHora($valor)
    {
        $valor = trim((string) $valor);
        if ($valor === '') {
            return null;
        }

        if (preg_match('/^\d{2}:\d{2}$/', $valor)) {
            return $valor . ':00';
        }

        if (preg_match('/^\d{2}:\d{2}:\d{2}$/', $valor)) {
            return $valor;
        }

        return null;
    }

    private function obtenerUsuarioActualId()
    {
        return (int) ($_SESSION['user_id'] ?? 0);
    }

    private function extraerDatosOperacion($data)
    {
        $titulo = trim((string) ($data['title'] ?? ''));
        $responsable = trim((string) ($data['responsible'] ?? ''));
        $ubicacion = trim((string) ($data['location'] ?? ''));
        $fecha = trim((string) ($data['date'] ?? ''));
        $horaInicio = $this->normalizarHora($data['time_start'] ?? '');
        $horaFin = $this->normalizarHora($data['time_end'] ?? '');
        $tipo = trim((string) ($data['type'] ?? 'maintenance'));
        $categoria = trim((string) ($data['category'] ?? ''));
        $detalle = trim((string) ($data['reason'] ?? ''));

        if ($titulo === '' || $responsable === '' || $fecha === '' || !$horaInicio || !$horaFin) {
            throw new \Exception('Debes completar titulo, responsable, fecha y horario.');
        }

        $fechaObj = DateTime::createFromFormat('Y-m-d', $fecha);
        if (!$fechaObj || $fechaObj->format('Y-m-d') !== $fecha) {
            throw new \Exception('La fecha de la operacion no es valida.');
        }

        if (!in_array($tipo, ['maintenance', 'audit'], true)) {
            $tipo = 'audit';
        }

        if (strtotime($fecha . ' ' . $horaFin) <= strtotime($fecha . ' ' . $horaInicio)) {
            throw new \Exception('La hora fin debe ser mayor a la hora inicio.');
        }

        return [
            'titulo' => $titulo,
            'responsable' => $responsable,
            'ubicacion' => $ubicacion !== '' ? $ubicacion : null,
            'fecha' => $fecha,
            'hora_inicio' => $horaInicio,
            'hora_fin' => $horaFin,
            'tipo' => $tipo,
            'categoria' => $categoria !== '' ? $categoria : 'General',
            'detalle' => $detalle !== '' ? $detalle : null
        ];
    }

    private function obtenerOperacionPorId($db, $idOperacion)
    {
        $sql = "SELECT id_operacion, titulo, responsable, ubicacion, fecha, hora_inicio, hora_fin, tipo, categoria, detalle, creado_por
                FROM operacion_calendario
                WHERE id_operacion = :id
                LIMIT 1";
        $stmt = $db->prepare($sql);
        $stmt->execute([':id' => $idOperacion]);
        $op = $stmt->fetch(PDO::FETCH_ASSOC);
        return $op ?: null;
    }

    public function guardarOperacion()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /calendar');
            exit;
        }

        $db = (new Database())->getConnection();

        try {
            $datos = $this->extraerDatosOperacion($_POST);
            $usuarioId = $this->obtenerUsuarioActualId();

            $sql = "INSERT INTO operacion_calendario
                        (titulo, responsable, ubicacion, fecha, hora_inicio, hora_fin, tipo, categoria, detalle, creado_por)
                    VALUES
                        (:titulo, :responsable, :ubicacion, :fecha, :hora_inicio, :hora_fin, :tipo, :categoria, :detalle, :creado_por)";

            $stmt = $db->prepare($sql);
            $stmt->execute([
                ':titulo' => $datos['titulo'],
                ':responsable' => $datos['responsable'],
                ':ubicacion' => $datos['ubicacion'],
                ':fecha' => $datos['fecha'],
                ':hora_inicio' => $datos['hora_inicio'],
                ':hora_fin' => $datos['hora_fin'],
                ':tipo' => $datos['tipo'],
                ':categoria' => $datos['categoria'],
                ':detalle' => $datos['detalle'],
                ':creado_por' => $usuarioId > 0 ? $usuarioId : null
            ]);

            $bitacora = new \App\Models\Auditoria($db);
            $bitacora->crear(
                'CREAR',
                "Nueva operacion programada: {$datos['titulo']} ({$datos['fecha']} {$datos['hora_inicio']} - {$datos['hora_fin']})",
                'CALENDARIO'
            );

            header('Location: /calendar?created=1');
            exit;
        } catch (\Throwable $e) {
            header('Location: /calendar?error=' . urlencode($e->getMessage()));
            exit;
        }
    }

    public function actualizarOperacion()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /calendar');
            exit;
        }

        $db = (new Database())->getConnection();

        try {
            $usuarioId = $this->obtenerUsuarioActualId();
            if ($usuarioId <= 0) {
                throw new \Exception('No se pudo identificar el usuario actual.');
            }

            $idOperacion = (int) ($_POST['id_operacion'] ?? 0);
            if ($idOperacion <= 0) {
                throw new \Exception('Operacion invalida.');
            }

            $operacion = $this->obtenerOperacionPorId($db, $idOperacion);
            if (!$operacion) {
                throw new \Exception('La operacion no existe.');
            }

            if ((int) ($operacion['creado_por'] ?? 0) !== $usuarioId) {
                throw new \Exception('Solo el creador puede editar esta operacion.');
            }

            $datos = $this->extraerDatosOperacion($_POST);

            $sql = "UPDATE operacion_calendario
                    SET titulo = :titulo,
                        responsable = :responsable,
                        ubicacion = :ubicacion,
                        fecha = :fecha,
                        hora_inicio = :hora_inicio,
                        hora_fin = :hora_fin,
                        tipo = :tipo,
                        categoria = :categoria,
                        detalle = :detalle
                    WHERE id_operacion = :id_operacion
                      AND creado_por = :creado_por";
            $stmt = $db->prepare($sql);
            $stmt->execute([
                ':titulo' => $datos['titulo'],
                ':responsable' => $datos['responsable'],
                ':ubicacion' => $datos['ubicacion'],
                ':fecha' => $datos['fecha'],
                ':hora_inicio' => $datos['hora_inicio'],
                ':hora_fin' => $datos['hora_fin'],
                ':tipo' => $datos['tipo'],
                ':categoria' => $datos['categoria'],
                ':detalle' => $datos['detalle'],
                ':id_operacion' => $idOperacion,
                ':creado_por' => $usuarioId
            ]);

            $bitacora = new \App\Models\Auditoria($db);
            $bitacora->crear(
                'EDITAR',
                "Operacion actualizada: {$datos['titulo']} (#{$idOperacion})",
                'CALENDARIO'
            );

            header('Location: /calendar?updated=1');
            exit;
        } catch (\Throwable $e) {
            header('Location: /calendar?error=' . urlencode($e->getMessage()));
            exit;
        }
    }

    public function eliminarOperacion()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /calendar');
            exit;
        }

        $db = (new Database())->getConnection();

        try {
            $usuarioId = $this->obtenerUsuarioActualId();
            if ($usuarioId <= 0) {
                throw new \Exception('No se pudo identificar el usuario actual.');
            }

            $idOperacion = (int) ($_POST['id_operacion'] ?? 0);
            if ($idOperacion <= 0) {
                throw new \Exception('Operacion invalida.');
            }

            $operacion = $this->obtenerOperacionPorId($db, $idOperacion);
            if (!$operacion) {
                throw new \Exception('La operacion no existe.');
            }

            if ((int) ($operacion['creado_por'] ?? 0) !== $usuarioId) {
                throw new \Exception('Solo el creador puede eliminar esta operacion.');
            }

            $sql = "DELETE FROM operacion_calendario
                    WHERE id_operacion = :id_operacion
                      AND creado_por = :creado_por";
            $stmt = $db->prepare($sql);
            $stmt->execute([
                ':id_operacion' => $idOperacion,
                ':creado_por' => $usuarioId
            ]);

            $bitacora = new \App\Models\Auditoria($db);
            $bitacora->crear(
                'ELIMINAR',
                "Operacion eliminada: {$operacion['titulo']} (#{$idOperacion})",
                'CALENDARIO'
            );

            header('Location: /calendar?deleted=1');
            exit;
        } catch (\Throwable $e) {
            header('Location: /calendar?error=' . urlencode($e->getMessage()));
            exit;
        }
    }

    public function index()
    {
        $db = (new Database())->getConnection();
        $usuarioActualId = $this->obtenerUsuarioActualId();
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
            $estadoPrestamo = mb_strtolower((string) ($p['estado'] ?? ''), 'UTF-8');
            $cantidadPrestamo = (int) ($p['cantidad'] ?? 1);
            $motivoPrestamo = trim((string) ($p['motivo'] ?? ''));
            $detallePrestamo = 'Cantidad: ' . $cantidadPrestamo;
            if ($motivoPrestamo !== '') {
                $detallePrestamo .= ' | ' . $motivoPrestamo;
            }

            $vencido = ($estadoPrestamo === 'activo')
                && (strtotime($fechaFin) < strtotime(date('Y-m-d')));

            $eventos[] = [
                'id' => 'loan_' . $id,
                'title' => 'Prestamo: ' . (($p['nombre_activo'] ?? 'Activo')),
                'start' => $fechaInicio . 'T' . $hInicio,
                'end' => $fechaInicio . 'T' . $hFin,
                'type' => $tipo,
                'responsible' => (string) ($p['responsable'] ?? 'Sin responsable'),
                'itemId' => (string) ($p['codigo'] ?? ''),
                'category' => (string) ($p['estado'] ?? ''),
                'location' => '',
                'reason' => $detallePrestamo,
                'source' => 'prestamo',
                'source_id' => $id
            ];

            if ($vencido) {
                $moraTs = strtotime($fechaFin . ' +1 day');
                $fechaMora = $moraTs !== false ? date('Y-m-d', $moraTs) : $fechaFin;
                $hMoraInicio = $this->horaBase($id + 19);
                $hMoraFin = date('H:i:s', strtotime($hMoraInicio . ' +1 hour'));

                $detalleMora = 'El prestamo entro en MORA (retraso) el ' . $fechaMora . '. Cantidad: ' . $cantidadPrestamo;
                if ($motivoPrestamo !== '') {
                    $detalleMora .= ' | ' . $motivoPrestamo;
                }

                $eventos[] = [
                    'id' => 'loan_overdue_' . $id,
                    'title' => 'ALERTA: EN MORA (retraso) - ' . (($p['nombre_activo'] ?? 'Activo')),
                    'start' => $fechaMora . 'T' . $hMoraInicio,
                    'end' => $fechaMora . 'T' . $hMoraFin,
                    'type' => 'overdue',
                    'responsible' => (string) ($p['responsable'] ?? 'Sin responsable'),
                    'itemId' => (string) ($p['codigo'] ?? ''),
                    'category' => 'Mora',
                    'location' => '',
                    'reason' => $detalleMora,
                    'source' => 'prestamo_mora',
                    'source_id' => $id
                ];
            }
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

        $sqlOperaciones = "SELECT id_operacion, titulo, responsable, ubicacion, fecha, hora_inicio, hora_fin, tipo, categoria, detalle, creado_por
                           FROM operacion_calendario
                           ORDER BY fecha DESC, hora_inicio DESC
                           LIMIT 500";

        $operaciones = [];
        try {
            $operaciones = $db->query($sqlOperaciones)->fetchAll(PDO::FETCH_ASSOC);
        } catch (\Throwable $e) {
            $operaciones = [];
        }

        foreach ($operaciones as $op) {
            $id = (int) ($op['id_operacion'] ?? 0);
            $fecha = (string) ($op['fecha'] ?? date('Y-m-d'));
            $horaInicio = (string) ($op['hora_inicio'] ?? '08:00:00');
            $horaFin = (string) ($op['hora_fin'] ?? '09:00:00');
            $tipo = (string) ($op['tipo'] ?? 'audit');
            if (!in_array($tipo, ['maintenance', 'audit'], true)) {
                $tipo = 'audit';
            }

            $creadoPor = (int) ($op['creado_por'] ?? 0);
            $eventos[] = [
                'id' => 'op_' . $id,
                'title' => 'Operacion: ' . ((string) ($op['titulo'] ?? 'General')),
                'start' => $fecha . 'T' . $horaInicio,
                'end' => $fecha . 'T' . $horaFin,
                'type' => $tipo,
                'responsible' => (string) ($op['responsable'] ?? 'Sin responsable'),
                'itemId' => (string) ($op['titulo'] ?? ''),
                'category' => (string) ($op['categoria'] ?? 'General'),
                'location' => (string) ($op['ubicacion'] ?? ''),
                'reason' => trim((string) ($op['detalle'] ?? '')),
                'created_by' => $creadoPor,
                'can_manage' => ($creadoPor > 0 && $creadoPor === $usuarioActualId),
                'source' => 'operacion',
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
