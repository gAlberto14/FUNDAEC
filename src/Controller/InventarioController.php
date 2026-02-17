<?php
namespace App\Controller;

use App\Models\Inventario;
use App\Models\Database;

class InventarioController {
    public function index() {
        $database = new Database();
        $db = $database->getConnection();
        
        $inventario = new Inventario($db);
        $stmt = $inventario->listarRecientes();
        $items = $stmt->fetchAll(\PDO::FETCH_ASSOC);


        return $items;
    }
}