<?php
namespace App\Controller;

use App\Models\Database;
use App\Models\ReporteEconomico;
use App\Models\Configuracion;
use PDO;

class ReporteEconomicoController
{
public function index()
{
    $datos = $this->obtenerDatosReporte();

    $valorAdquisicion = $datos['valorAdquisicion'];
    $valorActual = $datos['valorActual'];
    $depreciacionAcumulada = $datos['depreciacionAcumulada'];
    $retornoAlquileres = $datos['retornoAlquileres'];
    $reporteCategoria = $datos['reporteCategoria'];

    $currentView = 'reporte-economico';

    include __DIR__ . '/../View/ReporteEconomico.php';
}

    /**
     * Datos comunes para la vista, el PDF y la impresion.
     *
     * @return array<string, mixed>
     */
    private function obtenerDatosReporte(): array
    {
        $db = (new Database())->getConnection();
        $reporteModel = new ReporteEconomico($db);

        $valorAdquisicion = $reporteModel->obtenerValorAdquisicion();
        $valorActual = $reporteModel->obtenerValorActualNeto();

        return [
            'valorAdquisicion' => $valorAdquisicion,
            'valorActual' => $valorActual,
            'depreciacionAcumulada' => $valorAdquisicion - $valorActual,
            'retornoAlquileres' => $reporteModel->obtenerRetornoAlquileres(),
            'reporteCategoria' => $reporteModel->obtenerReportePorCategoria(),
        ];
    }

    public function exportarPDF()
    {
        $db = (new Database())->getConnection();
        $config = Configuracion::getInstance($db);
        $datos = $this->obtenerDatosReporte();

        // Generar PDF
        require_once(__DIR__ . '/../../vendor/autoload.php');

        $pdf = new \TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);
        
        $pdf->SetCreator('FEC');
        $pdf->SetAuthor($config->getRazonSocial());
        $pdf->SetTitle('Reporte Económico - ' . date('Y-m-d'));
        
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->AddPage();
        
        // Generar HTML
        $html = $this->getHTMLReporte(
            $config,
            $datos['valorAdquisicion'],
            $datos['valorActual'],
            $datos['depreciacionAcumulada'],
            $datos['retornoAlquileres'],
            $datos['reporteCategoria']
        );
        
        $pdf->writeHTML($html, true, false, true, false, '');
        
        // Descargar
        $filename = 'Reporte_Economico_' . date('Ymd_His') . '.pdf';
        $pdf->Output($filename, 'D'); // 'D' = forzar descarga
        exit;
    }

    /**
     * Vista imprimible del reporte: documento A4 limpio, con la misma
     * informacion del PDF exportado (encabezado de empresa, indicadores,
     * tabla por categoria, resumen y pie de pagina).
     */
    public function imprimir()
    {
        $db = (new Database())->getConnection();
        $config = Configuracion::getInstance($db);
        $datos = $this->obtenerDatosReporte();

        $htmlReporte = $this->getHTMLReporte(
            $config,
            $datos['valorAdquisicion'],
            $datos['valorActual'],
            $datos['depreciacionAcumulada'],
            $datos['retornoAlquileres'],
            $datos['reporteCategoria']
        );

        $titulo = htmlspecialchars(
            'Reporte Económico - ' . $config->getRazonSocial(),
            ENT_QUOTES,
            'UTF-8'
        );

        header('Content-Type: text/html; charset=UTF-8');

        echo <<<HTML
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{$titulo}</title>
    <style>
        @page { size: A4 portrait; margin: 14mm 12mm; }
        * { box-sizing: border-box; }
        html, body { background: #e5e7eb; }
        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            color: #1e293b;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .print-toolbar {
            position: sticky;
            top: 0;
            z-index: 10;
            display: flex;
            justify-content: center;
            gap: 12px;
            padding: 12px;
            background: #1e293b;
            box-shadow: 0 4px 14px rgba(15, 23, 42, .25);
        }
        .print-toolbar button {
            padding: 10px 18px;
            border: 0;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }
        .print-toolbar .btn-primary { background: #0891b2; color: #fff; }
        .print-toolbar .btn-secondary { background: #f8fafc; color: #1e293b; }
        .report-sheet {
            width: 210mm;
            min-height: 297mm;
            margin: 24px auto;
            padding: 16mm 14mm;
            background: #fff;
            box-shadow: 0 10px 35px rgba(15, 23, 42, .18);
        }
        .report-sheet table { page-break-inside: auto; }
        .report-sheet tr { page-break-inside: avoid; page-break-after: auto; }
        .report-sheet thead { display: table-header-group; }
        .report-sheet img { max-width: 100%; }
        @media print {
            html, body { background: #fff !important; }
            .print-toolbar { display: none !important; }
            .report-sheet {
                width: auto;
                min-height: 0;
                margin: 0;
                padding: 0;
                box-shadow: none;
            }
        }
    </style>
</head>
<body>
    <div class="print-toolbar">
        <button type="button" class="btn-primary" onclick="window.print()">Imprimir / Guardar como PDF</button>
        <button type="button" class="btn-secondary" onclick="window.close()">Cerrar</button>
    </div>
    <main class="report-sheet">
        {$htmlReporte}
    </main>
    <script>
        window.addEventListener('load', function () {
            setTimeout(function () {
                if (window.matchMedia && window.matchMedia('print').matches) return;
                window.print();
            }, 300);
        });
    </script>
</body>
</html>
HTML;
        exit;
    }

    private function getHTMLReporte($config, $valorAdquisicion, $valorActual, $depreciacionAcumulada, $retornoAlquileres, $reporteCategoria)
    {
        // Datos de la empresa
        $razonSocial = $config->getRazonSocial();
        $nit = $config->obtener('empresa_nit');
        $direccion = $config->obtener('empresa_direccion');
        $email = $config->obtener('empresa_email');
        $web = $config->obtener('empresa_web');
        
        $fecha = date('d/m/Y H:i:s');
        
        // Formatear números
        $valorAdquisicion = (float) ($valorAdquisicion ?? 0);
        $valorActual = (float) ($valorActual ?? 0);
        $depreciacionAcumulada = (float) ($depreciacionAcumulada ?? 0);
        $retornoAlquileres = (float) ($retornoAlquileres ?? 0);
        $valorAdqFormat = '$' . number_format($valorAdquisicion, 0, ',', '.');
        $valorActFormat = '$' . number_format($valorActual, 0, ',', '.');
        $depreciacionFormat = '$' . number_format($depreciacionAcumulada, 0, ',', '.');
        $retornoFormat = '$' . number_format($retornoAlquileres, 0, ',', '.');
        $roi = $valorAdquisicion > 0 ? number_format(($retornoAlquileres / $valorAdquisicion) * 100, 2) : 0;

        // Generar filas de tabla
        $filasTabla = '';
        foreach ($reporteCategoria as $cat) {
            $inversionRaw = $cat['inversion_inicial'] ?? null;
            $sinValor = $inversionRaw === null;
            $inversionInicial = (float) ($inversionRaw ?? 0);
            $depreciacionCategoria = (float) ($cat['depreciacion_acumulada'] ?? 0);
            $valorNetoCategoria = (float) ($cat['valor_neto_actual'] ?? 0);
            $activosSinValor = (int) ($cat['activos_sin_valor'] ?? 0);
            $invFormat = $sinValor ? 'Sin valor' : '$' . number_format($inversionInicial, 0, ',', '.');
            $depFormat = $sinValor ? '—' : '-$' . number_format($depreciacionCategoria, 0, ',', '.');
            $netoFormat = $sinValor ? '—' : '$' . number_format($valorNetoCategoria, 0, ',', '.');
            $porcDepreciado = (!$sinValor && $inversionInicial > 0)
                ? number_format(($depreciacionCategoria / $inversionInicial) * 100, 1) . '%'
                : '—';
            
            $filasTabla .= "<tr>
                <td style='border: 1px solid #ddd; padding: 8px;'>
                    <strong>{$cat['nombre_categoria']}</strong><br>
                    <small style='color: #666;'>{$cat['cantidad_activos']} Activos" . ($activosSinValor > 0 ? " · {$activosSinValor} sin valor" : '') . "</small>
                </td>
                <td style='border: 1px solid #ddd; padding: 8px;'>{$invFormat}</td>
                <td style='border: 1px solid #ddd; padding: 8px; color: #dc2626;'>{$depFormat}</td>
                <td style='border: 1px solid #ddd; padding: 8px; color: #0891b2;'>{$netoFormat}</td>
                <td style='border: 1px solid #ddd; padding: 8px; text-align: center;'>{$porcDepreciado}</td>
            </tr>";
        }

        return <<<HTML
        <style>
            body { font-family: Arial, sans-serif; font-size: 11px; }
            .header { text-align: center; margin-bottom: 20px; padding-bottom: 15px; border-bottom: 3px solid #1e293b; }
            .header h1 { color: #1e293b; font-size: 22px; margin: 0; }
            .header p { color: #666; margin: 3px 0; font-size: 10px; }
            .kpi-section { margin: 20px 0; }
            .kpi-box { 
                display: inline-block; 
                width: 30%; 
                padding: 15px; 
                margin: 1%; 
                border: 2px solid #ddd; 
                border-radius: 8px;
                text-align: center;
                vertical-align: top;
            }
            .kpi-box.blue { border-color: #0891b2; background-color: #f0f9ff; }
            .kpi-box.red { border-color: #dc2626; background-color: #fef2f2; }
            .kpi-box.green { border-color: #16a34a; background-color: #f0fdf4; }
            .kpi-label { font-size: 9px; color: #666; text-transform: uppercase; font-weight: bold; }
            .kpi-value { font-size: 24px; color: #1e293b; font-weight: bold; margin: 5px 0; }
            .table { width: 100%; border-collapse: collapse; margin-top: 20px; }
            .table th { 
                background-color: #1e293b; 
                color: white; 
                padding: 10px; 
                text-align: left; 
                font-size: 9px;
                text-transform: uppercase;
                font-weight: bold;
            }
            .table td { border: 1px solid #ddd; padding: 8px; font-size: 11px; }
            .summary { margin-top: 25px; padding: 15px; background-color: #f8fafc; border: 1px solid #ddd; }
            .summary-item { display: inline-block; width: 32%; margin: 0 0.5%; text-align: center; }
            .footer { margin-top: 30px; padding-top: 15px; border-top: 1px solid #ddd; text-align: center; font-size: 9px; color: #666; }
        </style>
        
        <div class="header">
            <h1>{$razonSocial}</h1>
            <p>NIT: {$nit} | {$direccion}</p>
            <p>Email: {$email} | Web: {$web}</p>
            <h2 style="color: #1e293b; font-size: 18px; margin-top: 10px;">REPORTE ECONÓMICO DE ACTIVOS</h2>
            <p>Generado el: {$fecha}</p>
        </div>

        <div class="kpi-section">
            <div class="kpi-box blue">
                <div class="kpi-label">Valor Adquisición</div>
                <div class="kpi-value">{$valorAdqFormat}</div>
                <small>Inversión Total</small>
            </div>
            <div class="kpi-box red">
                <div class="kpi-label">Valor Actual (Neto)</div>
                <div class="kpi-value">{$valorActFormat}</div>
                <small>Depreciación: {$depreciacionFormat}</small>
            </div>
            <div class="kpi-box green">
                <div class="kpi-label">Retorno Alquileres</div>
                <div class="kpi-value">{$retornoFormat}</div>
                <small>ROI: {$roi}%</small>
            </div>
        </div>

        <h3 style="color: #1e293b; border-bottom: 2px solid #1e293b; padding-bottom: 5px; margin-top: 30px;">
            Auditoría Contable por Categoría
        </h3>

        <table class="table">
            <thead>
                <tr>
                    <th>Categoría de Activo</th>
                    <th>Inversión Inicial</th>
                    <th>Depreciación Acum.</th>
                    <th>Valor Neto Actual</th>
                    <th style="text-align: center;">% Depreciado</th>
                </tr>
            </thead>
            <tbody>
                {$filasTabla}
            </tbody>
        </table>

        <div class="summary">
            <div class="summary-item">
                <strong>Total Invertido</strong><br>
                <span style="font-size: 16px; color: #1e293b;">{$valorAdqFormat}</span>
            </div>
            <div class="summary-item">
                <strong style="color: #dc2626;">Depreciación Total</strong><br>
                <span style="font-size: 16px; color: #dc2626;">{$depreciacionFormat}</span>
            </div>
            <div class="summary-item">
                <strong style="color: #16a34a;">Valor Patrimonial</strong><br>
                <span style="font-size: 16px; color: #16a34a;">{$valorActFormat}</span>
            </div>
        </div>

        <div class="footer">
            <p><strong>Fórmula de Depreciación:</strong> Método Lineal - Valor Original × (Días Transcurridos / (Vida Útil × 365,25))</p>
            <p>Este reporte fue generado automáticamente por el Sistema ERP de {$razonSocial}</p>
            <p>Documento confidencial - Solo para uso interno</p>
        </div>
HTML;
    }
}