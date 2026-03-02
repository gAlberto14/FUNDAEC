<?php
namespace App\Models;

use PDO;

class ReporteEconomico
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function obtenerValorAdquisicion()
    {
        $sql = "SELECT SUM(valor_unitario * stock) as total 
                FROM inventario_fisico 
                WHERE estado = 1";
        
        $result = $this->conn->query($sql)->fetch(PDO::FETCH_ASSOC);
        return $result['total'] ?? 0;
    }

    public function obtenerValorActualNeto()
    {
        $sql = "SELECT 
                    SUM(
                        CASE 
                            WHEN fecha_incorporacion IS NULL THEN valor_unitario * stock
                            WHEN TIMESTAMPDIFF(YEAR, fecha_incorporacion, NOW()) >= vida_util_anos 
                                THEN 0
                            ELSE 
                                (valor_unitario * stock) * 
                                (1 - (TIMESTAMPDIFF(YEAR, fecha_incorporacion, NOW()) / vida_util_anos))
                        END
                    ) as valor_neto
                FROM inventario_fisico 
                WHERE estado = 1";
        
        $result = $this->conn->query($sql)->fetch(PDO::FETCH_ASSOC);
        return $result['valor_neto'] ?? 0;
    }

    public function obtenerRetornoAlquileres()
    {
        $sql = "SELECT SUM(total) as total_alquileres 
                FROM alquiler 
                WHERE estado IN ('en curso', 'finalizado')";
        
        $result = $this->conn->query($sql)->fetch(PDO::FETCH_ASSOC);
        return $result['total_alquileres'] ?? 0;
    }

    public function obtenerReportePorCategoria()
    {
        $sql = "SELECT 
                    c.nombre_categoria,
                    c.id_categoria,
                    COUNT(i.id) as cantidad_activos,
                    SUM(i.valor_unitario * i.stock) as inversion_inicial,
                    SUM(
                        CASE 
                            WHEN i.fecha_incorporacion IS NULL THEN 0
                            WHEN TIMESTAMPDIFF(YEAR, i.fecha_incorporacion, NOW()) >= i.vida_util_anos 
                                THEN i.valor_unitario * i.stock
                            ELSE 
                                (i.valor_unitario * i.stock) * 
                                (TIMESTAMPDIFF(YEAR, i.fecha_incorporacion, NOW()) / i.vida_util_anos)
                        END
                    ) as depreciacion_acumulada,
                    SUM(
                        CASE 
                            WHEN i.fecha_incorporacion IS NULL THEN i.valor_unitario * i.stock
                            WHEN TIMESTAMPDIFF(YEAR, i.fecha_incorporacion, NOW()) >= i.vida_util_anos 
                                THEN 0
                            ELSE 
                                (i.valor_unitario * i.stock) * 
                                (1 - (TIMESTAMPDIFF(YEAR, i.fecha_incorporacion, NOW()) / i.vida_util_anos))
                        END
                    ) as valor_neto_actual
                FROM inventario_fisico i
                JOIN categorias_equipos c ON i.id_categoria = c.id_categoria
                WHERE i.estado = 1
                GROUP BY c.id_categoria, c.nombre_categoria
                ORDER BY inversion_inicial DESC";
        
        return $this->conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerActivosPorCategoria($idCategoria)
    {
        $sql = "SELECT 
                    i.nombre_activo,
                    i.codigo,
                    i.valor_unitario,
                    i.stock,
                    i.fecha_incorporacion,
                    i.vida_util_anos,
                    (i.valor_unitario * i.stock) as inversion_total,
                    CASE 
                        WHEN i.fecha_incorporacion IS NULL THEN 0
                        WHEN TIMESTAMPDIFF(YEAR, i.fecha_incorporacion, NOW()) >= i.vida_util_anos 
                            THEN i.valor_unitario * i.stock
                        ELSE 
                            (i.valor_unitario * i.stock) * 
                            (TIMESTAMPDIFF(YEAR, i.fecha_incorporacion, NOW()) / i.vida_util_anos)
                    END as depreciacion_acumulada,
                    CASE 
                        WHEN i.fecha_incorporacion IS NULL THEN i.valor_unitario * i.stock
                        WHEN TIMESTAMPDIFF(YEAR, i.fecha_incorporacion, NOW()) >= i.vida_util_anos 
                            THEN 0
                        ELSE 
                            (i.valor_unitario * i.stock) * 
                            (1 - (TIMESTAMPDIFF(YEAR, i.fecha_incorporacion, NOW()) / i.vida_util_anos))
                    END as valor_neto_actual
                FROM inventario_fisico i
                WHERE i.id_categoria = ? AND i.estado = 1
                ORDER BY i.nombre_activo";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$idCategoria]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}