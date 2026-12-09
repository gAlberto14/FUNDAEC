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
            $usuario = (int) ($_SESSION['user_id'] ?? 0);
            if ($usuario <= 0) {
                throw new Exception('No hay usuario autenticado para registrar la auditoría.');
            }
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

    public function creadosHoy()
    {
        return $this->contarHoy(['CREAR', 'INGRESAR']);
    }

    public function modificadosHoy()
    {
        return $this->contarHoy(['EDITAR', 'TRASLADAR']);
    }

    public function eliminadosHoy()
    {
        return $this->contarHoy(['ELIMINAR']);
    }

    private function contarHoy(array $acciones): int
    {
        $marcadores = implode(',', array_fill(0, count($acciones), '?'));
        $stmt = $this->conn->prepare(
            "SELECT COUNT(*) FROM bitacora b
             JOIN accion a ON a.id = b.accion
             WHERE a.nombre IN ({$marcadores}) AND DATE(b.fecha_registro) = CURDATE()"
        );
        $stmt->execute($acciones);

        return (int) $stmt->fetchColumn();
    }
}
