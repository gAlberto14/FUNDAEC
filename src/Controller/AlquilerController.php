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

        // Obtener todos los alquileres con información del activo
        $sqlAlquileres = "SELECT a.*, 
                                 i.nombre_activo,
                                 i.codigo,
                                 DATEDIFF(a.fecha_fin, CURDATE()) as dias_restantes
                          FROM alquiler a
                          JOIN inventario_fisico i ON a.activo = i.id
                          WHERE a.estado != 'cancelado'
                          ORDER BY a.fecha_inicio DESC";

        $alquileres = $db->query($sqlAlquileres)->fetchAll(PDO::FETCH_ASSOC);

        // Obtener activos disponibles para el select de la modal
        $sqlActivos = "SELECT id, nombre_activo, codigo, stock 
                       FROM inventario_fisico 
                       WHERE estado = 1 AND stock > 0";
        $activos = $db->query($sqlActivos)->fetchAll(PDO::FETCH_ASSOC);

        // Obtener todos los alquileres con información del activo
        $sqlAlquileres = "SELECT a.*, 
                                 i.nombre_activo,
                                 i.codigo,
                                 DATEDIFF(a.fecha_fin, CURDATE()) as dias_restantes
                          FROM alquiler a
                          JOIN inventario_fisico i ON a.activo = i.id
                          WHERE a.estado != 'cancelado'
                          ORDER BY a.fecha_inicio DESC";

        $alquileres = $db->query($sqlAlquileres)->fetchAll(PDO::FETCH_ASSOC);

        // Obtener activos disponibles para el select de la modal
        $sqlActivos = "SELECT id, nombre_activo, codigo, stock 
                       FROM inventario_fisico 
                       WHERE estado = 1 AND stock > 0";
        $activos = $db->query($sqlActivos)->fetchAll(PDO::FETCH_ASSOC);

        $currentView = 'alquileres';

        include __DIR__ . '/../View/Alquiler.php';
    }

    public function guardar()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $db = (new Database())->getConnection();

            try {
                $db->beginTransaction();

                $activoId = $_POST['activo_id'];
                $cantidad = intval($_POST['cantidad']);

                // Verificar que hay suficiente stock
                $sqlStock = "SELECT stock FROM inventario_fisico WHERE id = ?";
                $stmtStock = $db->prepare($sqlStock);
                $stmtStock->execute([$activoId]);
                $stockActual = $stmtStock->fetchColumn();

                if ($stockActual < $cantidad) {
                    throw new Exception("Stock insuficiente. Solo hay $stockActual unidades disponibles.");
                }

                // Calcular fecha fin
                $fechaInicio = date('Y-m-d');
                $dias = intval($_POST['dias']);
                $fechaFin = date('Y-m-d', strtotime("+$dias days"));

                // Insertar alquiler
                $sqlAlquiler = "INSERT INTO alquiler 
                           (estado, cliente, proyecto, activo, cantidad, fecha_inicio, fecha_fin, total) 
                           VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

                $stmtAlquiler = $db->prepare($sqlAlquiler);
                $stmtAlquiler->execute([
                    'cotizacion',
                    $_POST['cliente'],
                    $_POST['proyecto'] ?? 'Sin proyecto',
                    $activoId,
                    $cantidad,
                    $fechaInicio,
                    $fechaFin,
                    $_POST['total']
                ]);

                $idAlquiler = $db->lastInsertId();

                // Restar del stock
                $sqlUpdateStock = "UPDATE inventario_fisico SET stock = stock - ? WHERE id = ?";
                $stmtUpdateStock = $db->prepare($sqlUpdateStock);
                $stmtUpdateStock->execute([$cantidad, $activoId]);

                $notificacion = new \App\Models\Notificacion($db);
                $notificacion->crear(
                    'exito',
                    'Nueva Cotización Generada',
                    "Cotización #{$idAlquiler} para {cliente}...",
                    'media',
                    $idAlquiler,
                    'alquiler'
                );

                $auditoria = new \App\Models\Auditoria($db);
                $auditoria->crear(
                    'CREAR',
                    "Nueva cotización creada. #{$idAlquiler} para el cliente {$_POST['cliente']}",
                    'ALQUILER'
                );

                $db->commit();

                // Generar PDF (ya no hace exit aquí)
                $pdfFilename = $this->generarPDF($idAlquiler, $_POST);

                // Redirigir con parámetro para cerrar modal y descargar PDF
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
                $sqlAlquiler = "SELECT activo, cantidad, estado FROM alquiler WHERE id_alquiler = ?";
                $stmtAlquiler = $db->prepare($sqlAlquiler);
                $stmtAlquiler->execute([$idAlquiler]);
                $alquiler = $stmtAlquiler->fetch(PDO::FETCH_ASSOC);

                // Si se cancela o finaliza, devolver al stock
                // Solo devolver si el estado anterior no era ya finalizado o cancelado
                if (($nuevoEstado === 'cancelado' || $nuevoEstado === 'finalizado') &&
                    ($alquiler['estado'] !== 'cancelado' && $alquiler['estado'] !== 'finalizado')
                ) {

                    $sqlDevolver = "UPDATE inventario_fisico SET stock = stock + ? WHERE id = ?";
                    $stmtDevolver = $db->prepare($sqlDevolver);
                    $stmtDevolver->execute([$alquiler['cantidad'], $alquiler['activo']]);
                    $bitacora = new \App\Models\Auditoria($db);
                    $bitacora->crear(
                        'EDITAR',
                        "Alquiler #$idAlquiler cancelado/finalizado. Stock actualizado para el activo ID {$alquiler['activo']}",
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

    private function generarPDF($idAlquiler, $datos)
    {
        // Instalar: composer require tecnickcom/tcpdf
        require_once(__DIR__ . '/../../vendor/autoload.php');

        $pdf = new \TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);

        // Configuración del documento
        $pdf->SetCreator('FUNDAEC ERP');
        $pdf->SetAuthor('FUNDAEC');
        $pdf->SetTitle('Cotización de Alquiler #' . $idAlquiler);

        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->AddPage();

        // Contenido HTML
        $html = $this->getHTMLCotizacion($idAlquiler, $datos);
        $pdf->writeHTML($html, true, false, true, false, '');

        // Guardar archivo
        $filename = 'Cotizacion_' . $idAlquiler . '_' . date('Ymd') . '.pdf';
        $filepath = __DIR__ . '/../../public/downloads/' . $filename;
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
