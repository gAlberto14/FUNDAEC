<?php
namespace App\Controller;

use App\Models\Database;
use App\Models\Inventario;

class DashboardController {
    public function index() {
        $db = (new Database())->getConnection();
        $model = new Inventario($db);
        
        $stats = $model->obtenerEstadisticas();
        $equipos = $model->listarRecientes();

        $modulo = "Panel de Control";

        include __DIR__ . '/../View/dashboard.php';
    }

    public function buscar() {
    $termino = $_GET['q'] ?? '';
    $db = (new Database())->getConnection();
    $model = new Inventario($db);
    $resultados = $model->buscarEquipos($termino);
    
    header('Content-Type: application/json');
    echo json_encode($resultados);
    }

    public function actualizarEstado() {
    $id = $_POST['id'] ?? null;
    $nuevoEstado = $_POST['estado'] ?? null;

    if ($id && $nuevoEstado) {
        $db = (new Database())->getConnection();
        $stmt = $db->prepare("UPDATE inventario SET estado = :est WHERE id_inventario = :id");
        $stmt->execute([':est' => $nuevoEstado, ':id' => $id]);
            $bitacora = new \App\Models\Auditoria($db);
            $bitacora->crear(
                'EDITAR', 
                "Estado del equipo ID $id actualizado a '$nuevoEstado'",
                'INVENTARIO'
            );
        echo json_encode(['status' => 'success']);
    }
}
}