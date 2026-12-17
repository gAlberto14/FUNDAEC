<?php
namespace App\Controller;
use App\Models\Database;
use Exception;
use PDO;

class InventarioDigitalController {
    public function index() {
        $db = (new Database())->getConnection();

        $slqInventarioDigital = "SELECT id.*,ts.tipo_servicio_nombre FROM inventario_digital id
        JOIN inventario i ON id.id_inventario = i.id_inventario
        JOIN tipo_servicio ts ON id.tipo_servicio = ts.tipo_servicio_id
        JOIN tipo_inventario ti ON i.tipo_inventario = ti.id_tipo_inv
         WHERE i.activo = 1 AND i.tipo_inventario = 2"; 

        $inventarioDigital = $db->query($slqInventarioDigital)->fetchAll();
        $tiposServicio = $db->query("SELECT * FROM tipo_servicio")->fetchAll(PDO::FETCH_ASSOC);

        $currentView = 'inventarios';

        include __DIR__ . '/../View/InventarioDigital.php';
    }

    public function guardarActivoDigital()
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $db = (new Database())->getConnection();

        try {
            $nombreInventario = trim((string) ($_POST['nombre_inventario'] ?? ''));
            $nombreDigital = trim((string) ($_POST['nombre_act_digital'] ?? ''));
            $tipoServicio = (int) ($_POST['tipo_servicio'] ?? 0);

            if ($nombreInventario === '') {
                throw new Exception('El nombre del inventario es obligatorio.');
            }
            if ($nombreDigital === '') {
                throw new Exception('El nombre del software o servicio es obligatorio.');
            }
            if ($tipoServicio <= 0) {
                throw new Exception('Debe seleccionar un tipo de servicio.');
            }

            $db->beginTransaction();

            // 1. Insertar en tabla inventario
            $sqlInventario = "INSERT INTO inventario (nombre, tipo_inventario, activo, fecha_creacion) 
                              VALUES (?, 2, 1, NOW())";
            
            $stmtInventario = $db->prepare($sqlInventario);
            $stmtInventario->execute([
                $nombreInventario,
            ]);

            $id_inventario = $db->lastInsertId();

            // 2. Insertar en tabla inventario_digital
            $sqlDigital = "INSERT INTO inventario_digital 
                          (nombre_act_digital, limite_equipos, id_inventario, fecha_vencimiento, estado, tipo_servicio) 
                          VALUES (?, ?, ?, ?, 1, ?)";
            
            $stmtDigital = $db->prepare($sqlDigital);
            $stmtDigital->execute([
                $nombreDigital,
                $_POST['limite_equipos'] ?: 0,
                $id_inventario,
                $_POST['fecha_vencimiento'] ?: null,
                $tipoServicio
            ]);
            $bitacora = new \App\Models\Auditoria($db);
            $bitacora->crear(
                'CREAR', 
                "Nuevo activo digital creado: {$nombreDigital} (ID: $id_inventario)",
                'INVENTARIO_DIGITAL'
            );
            $db->commit();
            $this->responderExito('Licencia registrada correctamente.', '/inventario/digital?success=1');

        } catch (Exception $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            $this->responderError($e->getMessage());
        }
    }
    }

    private function esAjax(): bool
    {
        return strtolower((string) ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '')) === 'xmlhttprequest'
            || stripos((string) ($_SERVER['HTTP_ACCEPT'] ?? ''), 'application/json') !== false;
    }

    private function responderJson(bool $success, string $message, array $extra = []): void
    {
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode(array_merge([
            'success' => $success,
            'message' => $message,
        ], $extra), JSON_UNESCAPED_UNICODE);
        exit;
    }

    private function responderExito(string $mensaje, string $redirigir): void
    {
        if ($this->esAjax()) {
            $this->responderJson(true, $mensaje, ['redirect' => $redirigir]);
        }

        header('Location: ' . $redirigir);
        exit;
    }

    private function responderError(string $mensaje): void
    {
        if ($this->esAjax()) {
            http_response_code(422);
            $this->responderJson(false, $mensaje);
        }

        header('Location: /inventario/digital?error=' . urlencode($mensaje));
        exit;
    }
}
?>