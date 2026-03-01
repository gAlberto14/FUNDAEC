<?php
namespace App\Models;

use PDO;

class Notificacion
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function crear($tipo, $titulo, $descripcion, $prioridad = 'media', $referenciaId = null, $referenciaTabla = null)
    {
        try {
            // Obtener ID del tipo de notificación
            $sqlTipo = "SELECT id FROM tipo_notificacion WHERE nombre_tipo = ?";
            $stmtTipo = $this->conn->prepare($sqlTipo);
            $stmtTipo->execute([$tipo]);
            $tipoId = $stmtTipo->fetchColumn();

            if (!$tipoId) {
                throw new \Exception("Tipo de notificación no válido: $tipo");
            }

            // Insertar notificación
            $sql = "INSERT INTO notificacion 
                    (tipo_notificacion, titulo, descripcion, prioridad, referencia_id, referencia_tabla, fecha_creacion) 
                    VALUES (?, ?, ?, ?, ?, ?, NOW())";
            
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([
                $tipoId,
                $titulo,
                $descripcion,
                $prioridad,
                $referenciaId,
                $referenciaTabla
            ]);

            return $this->conn->lastInsertId();

        } catch (\Exception $e) {
            error_log("Error al crear notificación: " . $e->getMessage());
            return false;
        }
    }

    public function marcarComoLeida($idNotificacion)
    {
        $sql = "UPDATE notificacion SET leida = 1 WHERE id_notificacion = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$idNotificacion]);
    }

    public function marcarTodasComoLeidas()
    {
        $sql = "UPDATE notificacion SET leida = 1 WHERE leida = 0";
        return $this->conn->exec($sql);
    }

    public function obtenerTodas($filtro = 'all', $limite = 20)
    {
        $sql = "SELECT n.*, t.nombre_tipo 
                FROM notificacion n
                JOIN tipo_notificacion t ON n.tipo_notificacion = t.id";

        switch ($filtro) {
            case 'unread':
                $sql .= " WHERE n.leida = 0";
                break;
            case 'alerts':
                $sql .= " WHERE n.prioridad = 'alta'";
                break;
        }

        $sql .= " ORDER BY n.fecha_creacion DESC LIMIT ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(1, $limite, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function contarNoLeidas()
    {
        $sql = "SELECT COUNT(*) FROM notificacion WHERE leida = 0";
        return $this->conn->query($sql)->fetchColumn();
    }

    public function eliminar($idNotificacion)
    {
        $sql = "DELETE FROM notificacion WHERE id_notificacion = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$idNotificacion]);
    }
}