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
        $sql = "SELECT COALESCE(SUM(f.valor_unitario), 0) as total
                FROM inventario_fisico f
                JOIN inventario i ON f.id_inventario = i.id_inventario
                WHERE i.activo = 1 AND f.estado <> 7";

        $result = $this->conn->query($sql)->fetch(PDO::FETCH_ASSOC);
        return $result['total'] ?? 0;
    }

    public function obtenerValorActualNeto()
    {
        $sql = "SELECT
                    COALESCE(SUM(
                        CASE
                            WHEN f.valor_unitario IS NULL THEN 0
                            WHEN f.fecha_incorporacion IS NULL THEN f.valor_unitario
                            WHEN f.vida_util_anos IS NULL OR f.vida_util_anos <= 0 THEN f.valor_unitario
                            WHEN DATEDIFF(CURDATE(), f.fecha_incorporacion) >= f.vida_util_anos * 365.25 THEN 0
                            ELSE f.valor_unitario * (
                                1 - LEAST(
                                    1,
                                    GREATEST(0, DATEDIFF(CURDATE(), f.fecha_incorporacion))
                                    / (f.vida_util_anos * 365.25)
                                )
                            )
                        END
                    ), 0) as valor_neto
                FROM inventario_fisico f
                JOIN inventario i ON f.id_inventario = i.id_inventario
                WHERE i.activo = 1 AND f.estado <> 7";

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
                    COUNT(DISTINCT f.id) as cantidad_activos,
                    COALESCE(SUM(CASE WHEN f.valor_unitario IS NULL THEN 1 ELSE 0 END), 0) as activos_sin_valor,
                    SUM(f.valor_unitario) as inversion_inicial,
                    SUM(
                        CASE
                            WHEN f.valor_unitario IS NULL THEN 0
                            WHEN f.fecha_incorporacion IS NULL THEN 0
                            WHEN f.vida_util_anos IS NULL OR f.vida_util_anos <= 0 THEN 0
                            WHEN DATEDIFF(CURDATE(), f.fecha_incorporacion) >= f.vida_util_anos * 365.25 THEN f.valor_unitario
                            ELSE f.valor_unitario * LEAST(
                                1,
                                GREATEST(0, DATEDIFF(CURDATE(), f.fecha_incorporacion))
                                / (f.vida_util_anos * 365.25)
                            )
                        END
                    ) as depreciacion_acumulada,
                    SUM(
                        CASE
                            WHEN f.valor_unitario IS NULL THEN 0
                            WHEN f.fecha_incorporacion IS NULL THEN f.valor_unitario
                            WHEN f.vida_util_anos IS NULL OR f.vida_util_anos <= 0 THEN f.valor_unitario
                            WHEN DATEDIFF(CURDATE(), f.fecha_incorporacion) >= f.vida_util_anos * 365.25 THEN 0
                            ELSE f.valor_unitario * (
                                1 - LEAST(
                                    1,
                                    GREATEST(0, DATEDIFF(CURDATE(), f.fecha_incorporacion))
                                    / (f.vida_util_anos * 365.25)
                                )
                            )
                        END
                    ) as valor_neto_actual
                FROM inventario_fisico f
                JOIN categorias_equipos c ON f.id_categoria = c.id_categoria
                JOIN inventario i ON f.id_inventario = i.id_inventario
                WHERE i.activo = 1 AND f.estado <> 7
                GROUP BY c.id_categoria, c.nombre_categoria
                ORDER BY (SUM(f.valor_unitario) IS NULL), inversion_inicial DESC, c.nombre_categoria";

        return $this->conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerActivosPorCategoria($idCategoria)
    {
        $sql = "SELECT
                    i.nombre_activo,
                    i.codigo,
                    i.valor_unitario,
                    1 as stock,
                    i.fecha_incorporacion,
                    i.vida_util_anos,
                    i.valor_unitario as inversion_total,
                    CASE
                        WHEN i.valor_unitario IS NULL THEN 0
                        WHEN i.fecha_incorporacion IS NULL THEN 0
                        WHEN i.vida_util_anos IS NULL OR i.vida_util_anos <= 0 THEN 0
                        WHEN DATEDIFF(CURDATE(), i.fecha_incorporacion) >= i.vida_util_anos * 365.25 THEN i.valor_unitario
                        ELSE i.valor_unitario * LEAST(
                            1,
                            GREATEST(0, DATEDIFF(CURDATE(), i.fecha_incorporacion))
                            / (i.vida_util_anos * 365.25)
                        )
                    END as depreciacion_acumulada,
                    CASE
                        WHEN i.valor_unitario IS NULL THEN 0
                        WHEN i.fecha_incorporacion IS NULL THEN i.valor_unitario
                        WHEN i.vida_util_anos IS NULL OR i.vida_util_anos <= 0 THEN i.valor_unitario
                        WHEN DATEDIFF(CURDATE(), i.fecha_incorporacion) >= i.vida_util_anos * 365.25 THEN 0
                        ELSE i.valor_unitario * (
                            1 - LEAST(
                                1,
                                GREATEST(0, DATEDIFF(CURDATE(), i.fecha_incorporacion))
                                / (i.vida_util_anos * 365.25)
                            )
                        )
                    END as valor_neto_actual
                FROM inventario_fisico i
                WHERE i.id_categoria = ? AND i.estado = 1
                ORDER BY i.nombre_activo";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$idCategoria]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
