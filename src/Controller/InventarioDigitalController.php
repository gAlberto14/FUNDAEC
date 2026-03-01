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
            $db->beginTransaction();

            // 1. Insertar en tabla inventario
            $sqlInventario = "INSERT INTO inventario (nombre, tipo_inventario, activo, fecha_creacion) 
                              VALUES (?, 2, 1, NOW())";
            
            $stmtInventario = $db->prepare($sqlInventario);
            $stmtInventario->execute([
                $_POST['nombre_inventario'],
            ]);

            $id_inventario = $db->lastInsertId();

            // 2. Insertar en tabla inventario_digital
            $sqlDigital = "INSERT INTO inventario_digital 
                          (nombre_act_digital, limite_equipos, id_inventario, fecha_vencimiento, estado, tipo_servicio) 
                          VALUES (?, ?, ?, ?, 1, ?)";
            
            $stmtDigital = $db->prepare($sqlDigital);
            $stmtDigital->execute([
                $_POST['nombre_act_digital'],
                $_POST['limite_equipos'] ?: 0,
                $id_inventario,
                $_POST['fecha_vencimiento'] ?: null,
                $_POST['tipo_servicio']
            ]);
            $bitacora = new \App\Models\Auditoria($db);
            $bitacora->crear(
                'CREAR', 
                "Nuevo activo digital creado: {$_POST['nombre_act_digital']} (ID: $id_inventario)",
                'INVENTARIO_DIGITAL'
            );
            $db->commit();
            header("Location: /inventario/digital?success=1");
            exit;

        } catch (Exception $e) {
            $db->rollBack();
            header("Location: /inventario/digital?error=" . urlencode($e->getMessage()));
            exit;
        }
    }
}
}
?>