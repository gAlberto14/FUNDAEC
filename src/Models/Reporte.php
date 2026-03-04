<?php
namespace App\Models;

use PDO;

class Reporte {
    private $conn;
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    /**
     * Estadísticas generales del inventario físico
     */
    public function getEstadisticasInventario($fechaInicio = null, $fechaFin = null) {
        $sql = "SELECT 
                    COUNT(*) as total_activos,
                    SUM(f.stock) as cantidad_total,
                    COUNT(CASE WHEN f.estado = 1 THEN 1 END) as disponibles,
                    COUNT(CASE WHEN f.estado = 2 THEN 1 END) as mantenimiento,
                    COUNT(CASE WHEN f.estado = 3 THEN 1 END) as baja,
                    SUM(f.valor_unitario * f.stock) as valor_total_inventario
                FROM inventario_fisico f
                JOIN inventario i ON f.id_inventario = i.id_inventario
                WHERE 1=1";
        
        $params = [];
        
        if ($fechaInicio && $fechaFin) {
            $sql .= " AND f.fecha_incorporacion BETWEEN :fecha_inicio AND :fecha_fin";
            $params[':fecha_inicio'] = $fechaInicio;
            $params[':fecha_fin'] = $fechaFin;
        }
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    /**
     * Estadísticas de préstamos
     */
    public function getEstadisticasPrestamos($fechaInicio = null, $fechaFin = null) {
        $sql = "SELECT 
                    COUNT(*) as total_prestamos,
                    COUNT(CASE WHEN estado = 'activo' THEN 1 END) as activos,
                    COUNT(CASE WHEN estado = 'finalizado' THEN 1 END) as finalizados,
                    COUNT(CASE WHEN fecha_fin < CURDATE() AND estado = 'activo' THEN 1 END) as vencidos
                FROM prestamo
                WHERE 1=1";
        
        $params = [];
        
        if ($fechaInicio && $fechaFin) {
            $sql .= " AND fecha_inicio BETWEEN :fecha_inicio AND :fecha_fin";
            $params[':fecha_inicio'] = $fechaInicio;
            $params[':fecha_fin'] = $fechaFin;
        }
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    /**
     * Movimientos por categoría (usando categorias_equipos)
     */
    public function getMovimientosPorCategoria($fechaInicio = null, $fechaFin = null) {
        $sql = "SELECT 
                    c.nombre_categoria,
                    COUNT(f.id) as cantidad_activos,
                    SUM(f.stock) as cantidad_total,
                    SUM(f.valor_unitario * f.stock) as valor_total
                FROM categorias_equipos c
                LEFT JOIN inventario_fisico f ON c.id_categoria = f.id_categoria
                WHERE 1=1";
        
        $params = [];
        
        if ($fechaInicio && $fechaFin) {
            $sql .= " AND f.fecha_incorporacion BETWEEN :fecha_inicio AND :fecha_fin";
            $params[':fecha_inicio'] = $fechaInicio;
            $params[':fecha_fin'] = $fechaFin;
        }
        
        $sql .= " GROUP BY c.id_categoria, c.nombre_categoria
                  ORDER BY valor_total DESC";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Activos más prestados (tabla: prestamo, join: inventario_fisico)
     */
    public function getActivosMasPrestados($limite = 10, $fechaInicio = null, $fechaFin = null) {
        $sql = "SELECT 
                    f.nombre_activo,
                    f.codigo,
                    COUNT(p.id_prestamo) as total_prestamos,
                    SUM(CASE WHEN p.estado = 'activo' THEN 1 ELSE 0 END) as prestamos_activos
                FROM inventario_fisico f
                LEFT JOIN prestamo p ON f.id = p.id_activo_fisico";
        
        $params = [];
        
        if ($fechaInicio && $fechaFin) {
            $sql .= " AND p.fecha_inicio BETWEEN :fecha_inicio AND :fecha_fin";
            $params[':fecha_inicio'] = $fechaInicio;
            $params[':fecha_fin'] = $fechaFin;
        }
        
        $sql .= " GROUP BY f.id, f.nombre_activo, f.codigo
                  ORDER BY total_prestamos DESC
                  LIMIT :limite";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Histórico mensual de préstamos (tabla: prestamo)
     */
    public function getHistoricoMovimientosMensual($anio = null) {
        if (!$anio) $anio = date('Y');
        
        $sql = "SELECT 
                    MONTH(fecha_inicio) as mes,
                    MONTHNAME(fecha_inicio) as nombre_mes,
                    COUNT(*) as total_movimientos,
                    COUNT(CASE WHEN estado = 'finalizado' THEN 1 END) as finalizados
                FROM prestamo
                WHERE YEAR(fecha_inicio) = :anio
                GROUP BY MONTH(fecha_inicio), MONTHNAME(fecha_inicio)
                ORDER BY mes";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':anio' => $anio]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Exportar datos según módulo
     */
    public function getDatosParaExportar($modulo = 'inventario', $fechaInicio = null, $fechaFin = null) {
        switch ($modulo) {
            case 'inventario': return $this->exportarInventario($fechaInicio, $fechaFin);
            case 'prestamos':  return $this->exportarPrestamos($fechaInicio, $fechaFin);
            default:           return [];
        }
    }
    
    private function exportarInventario($fechaInicio, $fechaFin) {
        $sql = "SELECT 
                    f.codigo as 'Código',
                    f.nombre_activo as 'Nombre Activo',
                    c.nombre_categoria as 'Categoría',
                    f.stock as 'Stock',
                    ei.nombre as 'Estado',
                    f.valor_unitario as 'Valor Unitario',
                    (f.stock * f.valor_unitario) as 'Valor Total',
                    f.fecha_incorporacion as 'Fecha Incorporación'
                FROM inventario_fisico f
                LEFT JOIN categorias_equipos c ON f.id_categoria = c.id_categoria
                LEFT JOIN estado_inventario ei ON f.estado = ei.id
                WHERE 1=1";
        
        $params = [];
        
        if ($fechaInicio && $fechaFin) {
            $sql .= " AND f.fecha_incorporacion BETWEEN :fecha_inicio AND :fecha_fin";
            $params[':fecha_inicio'] = $fechaInicio;
            $params[':fecha_fin'] = $fechaFin;
        }
        
        $sql .= " ORDER BY f.fecha_incorporacion DESC";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    private function exportarPrestamos($fechaInicio, $fechaFin) {
        $sql = "SELECT 
                    p.id_prestamo as 'ID',
                    f.codigo as 'Código Activo',
                    f.nombre_activo as 'Activo',
                    p.responsable as 'Responsable',
                    p.cantidad as 'Cantidad',
                    p.fecha_inicio as 'Fecha Inicio',
                    p.fecha_fin as 'Fecha Fin',
                    p.estado as 'Estado',
                    DATEDIFF(p.fecha_fin, CURDATE()) as 'Días Restantes',
                    p.motivo as 'Motivo'
                FROM prestamo p
                LEFT JOIN inventario_fisico f ON p.id_activo_fisico = f.id
                WHERE 1=1";
        
        $params = [];
        
        if ($fechaInicio && $fechaFin) {
            $sql .= " AND p.fecha_inicio BETWEEN :fecha_inicio AND :fecha_fin";
            $params[':fecha_inicio'] = $fechaInicio;
            $params[':fecha_fin'] = $fechaFin;
        }
        
        $sql .= " ORDER BY p.fecha_inicio DESC";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}