<?php
namespace App\Models;
use PDO;

class Inventario {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Obtener los contadores para los KPIs. Ahora cada activo fisico es un registro independiente.
    public function obtenerEstadisticas() {
        $stats = [
            'totales' => $this->conn->query(
                "SELECT COUNT(*)
                 FROM inventario_fisico f
                 JOIN inventario i ON f.id_inventario = i.id_inventario
                 WHERE i.activo = 1 AND i.tipo_inventario = 1"
            )->fetchColumn(),
            'disponibles' => $this->conn->query(
                "SELECT COUNT(*)
                 FROM inventario_fisico f
                 JOIN inventario i ON f.id_inventario = i.id_inventario
                 WHERE i.activo = 1 AND i.tipo_inventario = 1 AND f.estado = 1"
            )->fetchColumn(),
            'revision' => $this->conn->query(
                "SELECT COUNT(*)
                 FROM inventario_fisico f
                 JOIN inventario i ON f.id_inventario = i.id_inventario
                 WHERE i.activo = 1 AND i.tipo_inventario = 1 AND f.estado = 3"
            )->fetchColumn(),
            'prestamos' => $this->conn->query(
                "SELECT COUNT(*)
                 FROM inventario_fisico f
                 JOIN inventario i ON f.id_inventario = i.id_inventario
                 WHERE i.activo = 1 AND i.tipo_inventario = 1 AND f.estado = 5"
            )->fetchColumn()
        ];
        return $stats;
    }

    public function listarRecientes() {
        $query = "SELECT
                    f.id,
                    f.nombre_activo AS nombre,
                    f.codigo,
                    f.serial,
                    f.estado,
                    c.nombre_categoria
                  FROM inventario_fisico f
                  JOIN inventario i ON f.id_inventario = i.id_inventario
                  LEFT JOIN categorias_equipos c ON f.id_categoria = c.id_categoria
                  WHERE i.activo = 1 AND i.tipo_inventario = 1
                  ORDER BY f.id DESC
                  LIMIT 5";
        return $this->conn->query($query)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscarEquipos($termino) {
        $query = "SELECT
                    f.id,
                    f.nombre_activo,
                    f.codigo,
                    f.serial,
                    c.nombre_categoria,
                    f.estado,
                    CASE WHEN f.estado = 1 THEN 1 ELSE 0 END AS stock_disponible
                  FROM inventario_fisico f
                  JOIN inventario i ON f.id_inventario = i.id_inventario
                  LEFT JOIN categorias_equipos c ON f.id_categoria = c.id_categoria
                  WHERE i.activo = 1 AND i.tipo_inventario = 1
                    AND (
                        f.nombre_activo LIKE :termino1
                        OR f.codigo LIKE :termino2
                        OR f.serial LIKE :termino3
                    )
                  ORDER BY f.nombre_activo
                  LIMIT 10";

        $stmt = $this->conn->prepare($query);
        $t = "%$termino%";
        $stmt->bindParam(':termino1', $t);
        $stmt->bindParam(':termino2', $t);
        $stmt->bindParam(':termino3', $t);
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
