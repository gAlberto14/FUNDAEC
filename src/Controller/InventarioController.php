<?php
namespace App\Controllers;

use App\Models\Inventario;
use App\Models\Database;

class InventarioController {
    public function index() {
        $database = new Database();
        $db = $database->getConnection();
        
        $inventario = new Inventario($db);
        $stmt = $inventario->listarTodo();
        $items = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        // Aquí llamaríamos a la Vista
        return $items;
    }
}