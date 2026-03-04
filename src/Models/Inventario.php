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
            'totales' => $this->conn->query("SELECT COUNT(*) FROM inventario WHERE activo = 1")->fetchColumn(),
            'disponibles' => $this->conn->query("SELECT COUNT(*) FROM inventario_fisico WHERE estado = 1")->fetchColumn(),
            'revision' => $this->conn->query("SELECT COUNT(*) FROM inventario_fisico WHERE estado = 2")->fetchColumn(),
            'prestamos' => $this->conn->query("SELECT COUNT(*) FROM inventario_fisico WHERE estado = 5")->fetchColumn()
        ];
        return $stats;
    }

    public function listarRecientes() {
        $query = "SELECT 
                    i.id_inventario,
                    i.nombre,
                    i.stock_total,
                    ANY_VALUE(c.nombre_categoria) as nombre_categoria,
                    ANY_VALUE(f.estado) as estado,
                    COUNT(CASE WHEN f.estado = 1 THEN 1 END) as disponibles
                  FROM inventario i
                  LEFT JOIN inventario_fisico f ON i.id_inventario = f.id_inventario
                  LEFT JOIN categorias_equipos c ON f.id_categoria = c.id_categoria
                  WHERE i.activo = 1
                  GROUP BY i.id_inventario
                  ORDER BY i.id_inventario DESC 
                  LIMIT 5";
        return $this->conn->query($query)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscarEquipos($termino) {
        $query = "SELECT DISTINCT
                    i.id_inventario,
                    i.nombre as nombre_activo,
                    i.stock_total,
                    c.nombre_categoria,
                    COUNT(CASE WHEN f.estado = 1 THEN 1 END) as stock_disponible
                  FROM inventario i
                  LEFT JOIN inventario_fisico f ON i.id_inventario = f.id_inventario
                  LEFT JOIN categorias_equipos c ON f.id_categoria = c.id_categoria
                  WHERE (i.nombre LIKE :termino 
                     OR f.codigo LIKE :termino
                     OR f.serial LIKE :termino)
                  AND i.activo = 1
                  GROUP BY i.id_inventario
                  LIMIT 10";
        
        $stmt = $this->conn->prepare($query);
        $t = "%$termino%";
        $stmt->bindParam(':termino', $t);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerStockDisponible($idInventario) {
        $query = "SELECT COUNT(*) 
                  FROM inventario_fisico 
                  WHERE id_inventario = ? 
                  AND estado = 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$idInventario]);
        return $stmt->fetchColumn();
    }
}