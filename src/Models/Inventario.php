<?php
namespace App\Models;
use PDO;

class Inventario {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Obtener los contadores para los KPIs
    public function obtenerEstadisticas() {
        $stats = [
            'totales' => $this->conn->query("SELECT COUNT(*) FROM inventario")->fetchColumn(),
            'disponibles' => $this->conn->query("SELECT COUNT(*) FROM inventario_fisico WHERE estado = 1")->fetchColumn(),
            'revision' => $this->conn->query("SELECT COUNT(*) FROM inventario_fisico WHERE estado = 2")->fetchColumn()
        ];
        return $stats;
    }

    public function listarRecientes() {
        $query = "SELECT i.*, c.nombre_categoria FROM inventario_fisico i 
                  JOIN categorias_equipos c ON i.id_categoria = c.id_categoria 
                  ORDER BY i.id DESC LIMIT 5";
        return $this->conn->query($query)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscarEquipos($termino) {
    $query = "SELECT i.*, c.nombre_categoria 
              FROM inventario_fisico i
              JOIN categorias_equipos c ON i.id_categoria = c.id_categoria 
              WHERE i.nombre_activo LIKE :termino 
              OR i.codigo LIKE :termino 
              LIMIT 10";
    $stmt = $this->conn->prepare($query);
    $t = "%$termino%";
    $stmt->bindParam(':termino', $t);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
}