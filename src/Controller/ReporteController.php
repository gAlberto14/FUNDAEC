<?php
namespace App\Controller;

use App\Models\Reporte;

class ReporteController {
    private $reporteModel;
    
    public function __construct() {
    $db = (new \App\Models\Database())->getConnection();
    $this->reporteModel = new Reporte($db);
}
    public function index() {
        // Obtener parámetros de filtro
        $modulo = $_GET['modulo'] ?? 'todos';
        $periodo = $_GET['periodo'] ?? 'todo';
        
        // Calcular fechas según el período
        $fechas = $this->calcularRangoFechas($periodo);
        
        // Datos para la vista
        $data = [
            'modulo_actual' => $modulo,
            'periodo_actual' => $periodo,
            'filtros' => [
                'modulos' => [
                    'todos' => 'Todos los módulos',
                    'inventario' => 'Inventario Físico',
                    'prestamos' => 'Préstamos y Retornos'
                ],
                'periodos' => [
                    'todo' => 'Todo el historial',
                    'mes_actual' => 'Este Mes (' . date('m/Y') . ')',
                    'mes_anterior' => 'Mes Anterior',
                    'trimestre_actual' => 'Trimestre Actual (Q' . ceil(date('n') / 3) . ')',
                    'año_actual' => 'Año Actual (' . date('Y') . ')'
                ]
            ]
        ];
        
        // Si hay filtros aplicados, cargar estadísticas
        if (isset($_GET['aplicar_filtros'])) {
            $data['estadisticas'] = $this->obtenerEstadisticas($modulo, $fechas['inicio'], $fechas['fin']);
        }
        extract($data);
        require_once __DIR__ . '/../View/Reporte.php';
    }
    
    /**
     * Obtiene estadísticas según el módulo seleccionado
     */
    private function obtenerEstadisticas($modulo, $fechaInicio, $fechaFin) {
        $estadisticas = [];
        
        if ($modulo === 'todos' || $modulo === 'inventario') {
            $estadisticas['inventario'] = $this->reporteModel->getEstadisticasInventario($fechaInicio, $fechaFin);
            $estadisticas['por_categoria'] = $this->reporteModel->getMovimientosPorCategoria($fechaInicio, $fechaFin);
        }
        
        if ($modulo === 'todos' || $modulo === 'prestamos') {
            $estadisticas['prestamos'] = $this->reporteModel->getEstadisticasPrestamos($fechaInicio, $fechaFin);
            $estadisticas['mas_prestados'] = $this->reporteModel->getActivosMasPrestados(10, $fechaInicio, $fechaFin);
        }
        
        $estadisticas['historico'] = $this->reporteModel->getHistoricoMovimientosMensual();
        
        return $estadisticas;
    }
    
    /**
     * Calcula el rango de fechas según el período
     */
    private function calcularRangoFechas($periodo) {
        $hoy = new \DateTime();
        $fechas = ['inicio' => null, 'fin' => null];
        
        switch ($periodo) {
            case 'todo':
                break;

            case 'mes_actual':
                $fechas['inicio'] = $hoy->format('Y-m-01');
                $fechas['fin'] = $hoy->format('Y-m-t');
                break;
                
            case 'mes_anterior':
                $mesAnterior = (clone $hoy)->modify('-1 month');
                $fechas['inicio'] = $mesAnterior->format('Y-m-01');
                $fechas['fin'] = $mesAnterior->format('Y-m-t');
                break;
                
            case 'trimestre_actual':
                $trimestreActual = ceil($hoy->format('n') / 3);
                $mesInicio = (($trimestreActual - 1) * 3) + 1;
                $fechas['inicio'] = $hoy->format('Y') . '-' . str_pad($mesInicio, 2, '0', STR_PAD_LEFT) . '-01';
                $fechaFinObj = (new \DateTime($fechas['inicio']))->modify('+2 months');
                $fechas['fin'] = $fechaFinObj->format('Y-m-t');
                break;
                
            case 'año_actual':
                $fechas['inicio'] = $hoy->format('Y-01-01');
                $fechas['fin'] = $hoy->format('Y-12-31');
                break;
        }
        
        return $fechas;
    }
    
    /**
     * Exporta a Excel
     */
public function exportarExcel() {
    $modulo = $_POST['modulo'] ?? 'inventario';
    $periodo = $_POST['periodo'] ?? 'todo';
    $fechas = $this->calcularRangoFechas($periodo);
    $datos = $this->reporteModel->getDatosParaExportar($modulo, $fechas['inicio'], $fechas['fin']);

    $filename = 'reporte_' . $modulo . '_' . date('Y-m-d') . '.csv';

    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Cache-Control: max-age=0');

    $output = fopen('php://output', 'w');
    fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF)); // BOM para que Excel lo lea bien

    if (!empty($datos)) {
        fputcsv($output, array_keys($datos[0]), ';'); // Encabezados
        foreach ($datos as $fila) {
            fputcsv($output, $fila, ';');
        }
    }

    fclose($output);
    exit;
}
    
    /**
     * API para obtener datos de gráficos (AJAX)
     */
    public function obtenerDatosGrafico() {
        header('Content-Type: application/json');
        
        $modulo = $_GET['modulo'] ?? 'inventario';
        $periodo = $_GET['periodo'] ?? 'todo';
        
        $fechas = $this->calcularRangoFechas($periodo);
        $estadisticas = $this->obtenerEstadisticas($modulo, $fechas['inicio'], $fechas['fin']);
        
        echo json_encode($estadisticas);
        exit;
    }
}