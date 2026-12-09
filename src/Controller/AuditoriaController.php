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

        $filtros = $this->filtrosDesde($_GET);
        $logs = $this->obtenerLogs($db, $filtros, 100);

        $opcionesUsuarios = $db->query(
            "SELECT DISTINCT CONCAT(u.primer_nombre, ' ', u.primer_apellido) AS nombre_usuario
             FROM bitacora b JOIN usuarios u ON b.autor = u.usuario_cedula
             ORDER BY nombre_usuario"
        )->fetchAll(PDO::FETCH_COLUMN);

        $opcionesModulos = $db->query(
            "SELECT DISTINCT modulo FROM bitacora WHERE modulo IS NOT NULL AND modulo <> '' ORDER BY modulo"
        )->fetchAll(PDO::FETCH_COLUMN);

        $creadosHoy = $auditoriaModel->creadosHoy();
        $modificadosHoy = $auditoriaModel->modificadosHoy();
        $eliminadosHoy = $auditoriaModel->eliminadosHoy();

        $currentView = 'auditoria';

        include __DIR__ . '/../View/Auditoria.php';
    }

    public function exportar()
    {
        $db = (new Database())->getConnection();
        $filtros = $this->filtrosDesde($_GET);
        $logs = $this->obtenerLogs($db, $filtros, 5000);

        $nombreArchivo = 'auditoria_' . date('Ymd_His') . '.csv';

        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $nombreArchivo . '"');
        header('Cache-Control: no-store, no-cache, must-revalidate');

        $salida = fopen('php://output', 'w');
        fwrite($salida, "\xEF\xBB\xBF");
        fputcsv($salida, ['Fecha y hora', 'Usuario', 'Acción', 'Módulo', 'Detalle']);

        foreach ($logs as $log) {
            fputcsv($salida, [
                $this->csvSeguro($log['fecha_registro'] ?? ''),
                $this->csvSeguro($log['nombre_usuario'] ?? ''),
                $this->csvSeguro($log['nombre_accion'] ?? ''),
                $this->csvSeguro($log['modulo'] ?? ''),
                $this->csvSeguro($log['detalle'] ?? ''),
            ]);
        }

        fclose($salida);
        exit;
    }

    private function filtrosDesde(array $origen): array
    {
        $texto = static function ($valor): string {
            return is_scalar($valor) ? trim((string) $valor) : '';
        };

        $fechaInicio = $texto($origen['fecha_inicio'] ?? '');
        $fechaFin = $texto($origen['fecha_fin'] ?? '');

        return [
            'usuario' => $texto($origen['usuario'] ?? ''),
            'modulo' => $texto($origen['modulo'] ?? ''),
            'fecha_inicio' => preg_match('/^\d{4}-\d{2}-\d{2}$/', $fechaInicio) ? $fechaInicio : '',
            'fecha_fin' => preg_match('/^\d{4}-\d{2}-\d{2}$/', $fechaFin) ? $fechaFin : '',
        ];
    }

    private function obtenerLogs(PDO $db, array $filtros, int $limite): array
    {
        $condiciones = [];
        $parametros = [];

        if ($filtros['usuario'] !== '') {
            $condiciones[] = "CONCAT(u.primer_nombre, ' ', u.primer_apellido) = :usuario";
            $parametros[':usuario'] = $filtros['usuario'];
        }
        if ($filtros['modulo'] !== '') {
            $condiciones[] = 'b.modulo = :modulo';
            $parametros[':modulo'] = $filtros['modulo'];
        }
        if ($filtros['fecha_inicio'] !== '') {
            $condiciones[] = 'DATE(b.fecha_registro) >= :fecha_inicio';
            $parametros[':fecha_inicio'] = $filtros['fecha_inicio'];
        }
        if ($filtros['fecha_fin'] !== '') {
            $condiciones[] = 'DATE(b.fecha_registro) <= :fecha_fin';
            $parametros[':fecha_fin'] = $filtros['fecha_fin'];
        }

        $sql = "SELECT b.*, CONCAT(u.primer_nombre, ' ', u.primer_apellido) AS nombre_usuario,
                       a.nombre AS nombre_accion
                FROM bitacora b
                JOIN usuarios u ON b.autor = u.usuario_cedula
                JOIN accion a ON b.accion = a.id";

        if ($condiciones) {
            $sql .= ' WHERE ' . implode(' AND ', $condiciones);
        }

        $sql .= ' ORDER BY b.fecha_registro DESC LIMIT ' . max(1, $limite);

        $stmt = $db->prepare($sql);
        $stmt->execute($parametros);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    private function csvSeguro($valor): string
    {
        $valor = (string) $valor;
        if ($valor !== '' && in_array($valor[0], ['=', '+', '-', '@'], true)) {
            return "'" . $valor;
        }

        return $valor;
    }
}
