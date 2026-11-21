<?php


namespace App\Controller;

use App\Models\Database;
use PDO;
use Exception;
use App\Models\Configuracion;

class AlquilerController
{
    public function index()
    {
        $db = (new Database())->getConnection();

        // Obtener todos los alquileres
        $sqlAlquileres = "SELECT a.*, 
                             inv.nombre as nombre_activo,
                             f.codigo,
                             DATEDIFF(a.fecha_fin, CURDATE()) as dias_restantes
                      FROM alquiler a
                      JOIN inventario_fisico f ON a.activo = f.id
                      JOIN inventario inv ON f.id_inventario = inv.id_inventario
                      WHERE a.estado != 'cancelado'
                      ORDER BY a.fecha_inicio DESC";

        $alquileres = $db->query($sqlAlquileres)->fetchAll(PDO::FETCH_ASSOC);

        // Obtener inventarios disponibles
        $sqlInventarios = "SELECT 
                        i.id_inventario,
                        i.nombre,
                        COUNT(CASE WHEN f.estado = 1 THEN 1 END) as unidades_disponibles
                       FROM inventario i
                       LEFT JOIN inventario_fisico f ON i.id_inventario = f.id_inventario
                       WHERE i.activo = 1 AND i.tipo_inventario = 1
                       GROUP BY i.id_inventario
                       HAVING unidades_disponibles > 0";

        $inventarios = $db->query($sqlInventarios)->fetchAll(PDO::FETCH_ASSOC);

        $currentView = 'alquileres';

        include __DIR__ . '/../View/Alquiler.php';
    }

    public function guardar()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $db = (new Database())->getConnection();

            try {
                $db->beginTransaction();

                $idInventario = $_POST['id_inventario'];
                $cantidad = intval($_POST['cantidad']);

                // Verificar unidades disponibles
                $sqlDisponibles = "SELECT id FROM inventario_fisico 
                               WHERE id_inventario = ? AND estado = 1 
                               LIMIT ?";

                $stmtDisponibles = $db->prepare($sqlDisponibles);
                $stmtDisponibles->bindValue(1, $idInventario, PDO::PARAM_INT);
                $stmtDisponibles->bindValue(2, $cantidad, PDO::PARAM_INT);
                $stmtDisponibles->execute();
                $unidadesDisponibles = $stmtDisponibles->fetchAll(PDO::FETCH_COLUMN);

                if (count($unidadesDisponibles) < $cantidad) {
                    throw new Exception("Solo hay " . count($unidadesDisponibles) . " unidades disponibles.");
                }

                // Calcular fecha fin
                $fechaInicio = date('Y-m-d');
                $dias = intval($_POST['dias']);
                $fechaFin = date('Y-m-d', strtotime("+$dias days"));

                // Insertar alquiler por cada unidad
                $sqlAlquiler = "INSERT INTO alquiler 
                           (estado, cliente, proyecto, activo, fecha_inicio, fecha_fin, total,cantidad) 
                           VALUES (?, ?, ?, ?, ?, ?, ?,?)";

                $stmtAlquiler = $db->prepare($sqlAlquiler);
                $totalPorUnidad = floatval($_POST['total']) / $cantidad;

                $idsAlquileres = [];

                foreach ($unidadesDisponibles as $unidadId) {
                    $stmtAlquiler->execute([
                        'cotizacion',
                        $_POST['cliente'],
                        $_POST['proyecto'] ?? 'Sin proyecto',
                        $unidadId,
                        $fechaInicio,
                        $fechaFin,
                        $totalPorUnidad,
                        $cantidad
                    ]);

                    $idsAlquileres[] = $db->lastInsertId();

                    // Cambiar estado de la unidad
                    $sqlUpdate = "UPDATE inventario_fisico SET estado = 5 WHERE id = ?"; // 5 = En alquiler
                    $stmtUpdate = $db->prepare($sqlUpdate);
                    $stmtUpdate->execute([$unidadId]);
                }

                $notificacion = new \App\Models\Notificacion($db);
                $notificacion->crear(
                    'exito',
                    'Nueva Cotización Generada',
                    "Cotización para {$cantidad} unidades - Cliente: {$_POST['cliente']}",
                    'media',
                    $idsAlquileres[0],
                    'alquileres'
                );

                $auditoria = new \App\Models\Auditoria($db);
                $auditoria->crear(
                    'CREAR',
                    "Nueva cotización de {$cantidad} unidades para {$_POST['cliente']}",
                    'ALQUILER'
                );

                $db->commit();

                // Generar PDF con el primer ID
                $pdfFilename = $this->generarPDF($idsAlquileres[0], $_POST);

                header("Location: /alquileres?success=1&pdf=" . urlencode($pdfFilename));
                exit;
            } catch (Exception $e) {
                $db->rollBack();
                header("Location: /alquileres?error=" . urlencode($e->getMessage()));
                exit;
            }
        }
    }

    public function cambiarEstado()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $db = (new Database())->getConnection();

            try {
                $db->beginTransaction();

                $idAlquiler = $_POST['id_alquiler'];
                $nuevoEstado = $_POST['nuevo_estado'];

                // Obtener información del alquiler
                $sqlAlquiler = "SELECT activo, estado FROM alquiler WHERE id_alquiler = ?";
                $stmtAlquiler = $db->prepare($sqlAlquiler);
                $stmtAlquiler->execute([$idAlquiler]);
                $alquiler = $stmtAlquiler->fetch(PDO::FETCH_ASSOC);

                // Si se cancela o finaliza, devolver unidad a disponible
                if (($nuevoEstado === 'cancelado' || $nuevoEstado === 'finalizado') &&
                    ($alquiler['estado'] !== 'cancelado' && $alquiler['estado'] !== 'finalizado')
                ) {

                    $sqlDevolver = "UPDATE inventario_fisico SET estado = 1 WHERE id = ?";
                    $stmtDevolver = $db->prepare($sqlDevolver);
                    $stmtDevolver->execute([$alquiler['activo']]);

                    $bitacora = new \App\Models\Auditoria($db);
                    $bitacora->crear(
                        'EDITAR',
                        "Alquiler #$idAlquiler {$nuevoEstado}. Unidad ID {$alquiler['activo']} devuelta",
                        'ALQUILER'
                    );
                }

                // Actualizar estado
                $sql = "UPDATE alquiler SET estado = ? WHERE id_alquiler = ?";
                $stmt = $db->prepare($sql);
                $stmt->execute([$nuevoEstado, $idAlquiler]);

                $db->commit();

                header("Location: /alquileres?update=1");
                exit;
            } catch (Exception $e) {
                $db->rollBack();
                header("Location: /alquileres?error=" . urlencode($e->getMessage()));
                exit;
            }
        }
    }
    public function obtenerUnidadesDisponibles()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id_inventario'])) {
            $db = (new Database())->getConnection();
            $idInventario = $_GET['id_inventario'];

            $sql = "SELECT id, codigo, serial 
                FROM inventario_fisico 
                WHERE id_inventario = ? AND estado = 1
                ORDER BY codigo";

            $stmt = $db->prepare($sql);
            $stmt->execute([$idInventario]);
            $unidades = $stmt->fetchAll(PDO::FETCH_ASSOC);

            header('Content-Type: application/json');
            echo json_encode($unidades);
            exit;
        }
    }
    private function generarPDF($idAlquiler, $datos)
    {
        // Instalar: composer require tecnickcom/tcpdf
        require_once(__DIR__ . '/../../vendor/autoload.php');

        $pdf = new \TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);

        // Configuración del documento
        $pdf->SetCreator('FEC');
        $pdf->SetAuthor('FEC');
        $pdf->SetTitle('Cotización de Alquiler #' . $idAlquiler);

        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->AddPage();

        // Contenido HTML
        $html = $this->getHTMLCotizacion($idAlquiler, $datos);
        $pdf->writeHTML($html, true, false, true, false, '');

        // Guardar archivo
        $filename = 'Cotizacion_' . $idAlquiler . '_' . date('Ymd') . '.pdf';
        $downloadsDir = __DIR__ . '/../../public/downloads';
        if (!is_dir($downloadsDir) && !@mkdir($downloadsDir, 0775, true) && !is_dir($downloadsDir)) {
            throw new \RuntimeException('No fue posible preparar el directorio de descargas.');
        }
        $filepath = $downloadsDir . '/' . $filename;
        $pdf->Output($filepath, 'F');

        // Retornar nombre del archivo (NO hacer exit aquí)
        return $filename;
    }

    private function getHTMLCotizacion($idAlquiler, $datos)
    {

        $db = (new Database())->getConnection();
        $config = Configuracion::getInstance($db);

        // Obtener datos de la empresa desde configuración
        $razonSocial = $config->getRazonSocial();
        $nit = $config->obtener('empresa_nit');
        $direccion = $config->obtener('empresa_direccion');
        $email = $config->obtener('empresa_email');
        $web = $config->obtener('empresa_web');
        $subtotal = number_format($datos['subtotal'], 0, ',', '.');
        $iva = number_format($datos['iva'], 0, ',', '.');
        $total = number_format($datos['total'], 0, ',', '.');
        $fecha = date('d/m/Y');
        $cantidad = $datos['cantidad'];

        return <<<HTML
        <style>
            body { font-family: Arial, sans-serif; }
            .header { text-align: center; margin-bottom: 30px; }
            .info-box { border: 1px solid #ddd; padding: 15px; margin-bottom: 20px; }
            .table { width: 100%; border-collapse: collapse; margin-top: 20px; }
            .table th, .table td { border: 1px solid #ddd; padding: 10px; text-align: left; }
            .table th { background-color: #1e293b; color: white; }
            .totals { text-align: right; margin-top: 20px; }
        </style>
        
    <div class="header">
        <h1>{$razonSocial}</h1>
        <p>NIT: {$nit}</p>
        <p>{$direccion}</p>
        <p>Email: {$email} | Web: {$web}</p>
        <h2>COTIZACIÓN DE ALQUILER</h2>
        <p>Cotización #{$idAlquiler} | Fecha: {$fecha}</p>
    </div>
        
        <div class="info-box">
            <strong>Cliente:</strong> {$datos['cliente']}<br>
            <strong>Proyecto:</strong> {$datos['proyecto']}<br>
            <strong>Cantidad:</strong> {$cantidad} unidad(es)<br>
            <strong>Días de alquiler:</strong> {$datos['dias']}<br>
        </div>
        
        <table class="table">
            <thead>
                <tr>
                    <th>Descripción</th>
                    <th>Cantidad</th>
                    <th>Días</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Alquiler de equipo</td>
                    <td>{$cantidad}</td>
                    <td>{$datos['dias']}</td>
                    <td>\${$subtotal}</td>
                </tr>
            </tbody>
        </table>
        
        <div class="totals">
            <p><strong>Subtotal:</strong> \${$subtotal}</p>
            <p><strong>IVA (19%):</strong> \${$iva}</p>
            <h3><strong>TOTAL:</strong> \${$total}</h3>
        </div>
        
        <p style="margin-top: 40px; font-size: 10px; color: #666;">
            Esta cotización tiene validez de 30 días desde la fecha de emisión.
        </p>
HTML;
    }
}
