<?php
namespace App\Models;

use PDO;

class Inventario {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function listarTodo() {
        $query = "SELECT i.*, c.nombre_categoria, u.nombre_ubicacion 
                  FROM inventario i
                  INNER JOIN categorias_equipos c ON i.id_categoria = c.id_categoria
                  INNER JOIN ubicacion u ON i.id_ubicacion = u.id_ubicacion";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}