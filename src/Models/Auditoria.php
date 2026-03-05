<?php
namespace App\Models;   

use PDO;
use Exception;

class Auditoria
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function crear( $accion, $descripcion = null, $modulo = null)
    {
       try {
            $usuario =  $_SESSION['user_id'];
            $accionSql = "SELECT id FROM accion WHERE nombre = ?";
            $stmtAccion = $this->conn->prepare($accionSql);
            $stmtAccion->execute([$accion]);
            $accionId = $stmtAccion->fetchColumn();

            if (!$accionId) {
                throw new Exception("Acción no encontrada: $accion");
            }
            $sql = "INSERT INTO bitacora (accion, detalle, fecha_registro, autor, modulo) 
                    VALUES (?, ?, NOW(), ?, ?)";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$accionId, $descripcion, $usuario, $modulo]);

            return $this->conn->lastInsertId();
       }catch (Exception $e) {
           error_log("Error al registrar auditoría: " . $e->getMessage());
           return false;
       }
    }

    public function creadosHoy(){
        $sql = "SELECT COUNT(*) FROM bitacora WHERE accion = 1 and DATE(fecha_registro) = CURDATE()";
        $stmt = $this->conn->query($sql);
        return $stmt->fetchColumn();
    }
    public function modificadosHoy(){
        $sql = "SELECT COUNT(*) FROM bitacora WHERE accion = 2 and DATE(fecha_registro) = CURDATE()";
        $stmt = $this->conn->query($sql);
        return $stmt->fetchColumn();
    }

    public function eliminadosHoy(){
        $sql = "SELECT COUNT(*) FROM bitacora WHERE accion = 3 and DATE(fecha_registro) = CURDATE()";
        $stmt = $this->conn->query($sql);
        return $stmt->fetchColumn();
    }
}
