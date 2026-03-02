<?php
namespace App\Models;

use PDO;

class Notificacion
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
        $this->asegurarColumnas();
    }

    private function asegurarColumnas()
    {
        try {
            $stmt = $this->conn->prepare("SHOW COLUMNS FROM notificacion LIKE 'destinatario_cedula'");
            $stmt->execute();
            $existe = (bool) $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$existe) {
                $this->conn->exec("ALTER TABLE notificacion ADD COLUMN destinatario_cedula INT NULL AFTER referencia_tabla");
                $this->conn->exec("CREATE INDEX idx_notif_destinatario ON notificacion(destinatario_cedula)");
            }
        } catch (\Throwable $e) {
        }
    }

    public function crear($tipo, $titulo, $descripcion, $prioridad = 'media', $referenciaId = null, $referenciaTabla = null, $destinatarioCedula = null)
    {
        try {
            $sqlTipo = "SELECT id FROM tipo_notificacion WHERE nombre_tipo = ?";
            $stmtTipo = $this->conn->prepare($sqlTipo);
            $stmtTipo->execute([$tipo]);
            $tipoId = $stmtTipo->fetchColumn();

            if (!$tipoId) {
                throw new \Exception("Tipo de notificacion no valido: $tipo");
            }

            $sql = "INSERT INTO notificacion
                    (tipo_notificacion, titulo, descripcion, prioridad, referencia_id, referencia_tabla, destinatario_cedula, fecha_creacion)
                    VALUES (?, ?, ?, ?, ?, ?, ?, NOW())";

            $stmt = $this->conn->prepare($sql);
            $stmt->execute([
                $tipoId,
                $titulo,
                $descripcion,
                $prioridad,
                $referenciaId,
                $referenciaTabla,
                $destinatarioCedula ? (int) $destinatarioCedula : null
            ]);

            return $this->conn->lastInsertId();
        } catch (\Exception $e) {
            error_log("Error al crear notificacion: " . $e->getMessage());
            return false;
        }
    }

    public function marcarComoLeida($idNotificacion, $usuarioCedula = null)
    {
        $sql = "UPDATE notificacion SET leida = 1 WHERE id_notificacion = ?";
        $params = [(int) $idNotificacion];
        if ($usuarioCedula) {
            $sql .= " AND (destinatario_cedula IS NULL OR destinatario_cedula = ?)";
            $params[] = (int) $usuarioCedula;
        }
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute($params);
    }

    public function marcarTodasComoLeidas($usuarioCedula = null)
    {
        $sql = "UPDATE notificacion SET leida = 1 WHERE leida = 0";
        if ($usuarioCedula) {
            $sql .= " AND (destinatario_cedula IS NULL OR destinatario_cedula = :usuario)";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([':usuario' => (int) $usuarioCedula]);
            return $stmt->rowCount();
        }
        return $this->conn->exec($sql);
    }

    public function obtenerTodas($filtro = 'all', $limite = 20, $usuarioCedula = null)
    {
        $sql = "SELECT n.*, t.nombre_tipo
                FROM notificacion n
                JOIN tipo_notificacion t ON n.tipo_notificacion = t.id";

        $where = [];
        $params = [];

        if ($usuarioCedula) {
            $where[] = "(n.destinatario_cedula IS NULL OR n.destinatario_cedula = :usuario)";
            $params[':usuario'] = (int) $usuarioCedula;
        }

        switch ($filtro) {
            case 'unread':
                $where[] = "n.leida = 0";
                break;
            case 'alerts':
                $where[] = "n.prioridad = 'alta'";
                break;
        }

        if (!empty($where)) {
            $sql .= " WHERE " . implode(' AND ', $where);
        }

        $sql .= " ORDER BY n.fecha_creacion DESC LIMIT :limite";

        $stmt = $this->conn->prepare($sql);
        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v, PDO::PARAM_INT);
        }
        $stmt->bindValue(':limite', (int) $limite, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function contarNoLeidas($usuarioCedula = null)
    {
        $sql = "SELECT COUNT(*) FROM notificacion WHERE leida = 0";
        if ($usuarioCedula) {
            $sql .= " AND (destinatario_cedula IS NULL OR destinatario_cedula = :usuario)";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([':usuario' => (int) $usuarioCedula]);
            return $stmt->fetchColumn();
        }
        return $this->conn->query($sql)->fetchColumn();
    }

    public function eliminar($idNotificacion, $usuarioCedula = null)
    {
        $sql = "DELETE FROM notificacion WHERE id_notificacion = ?";
        $params = [(int) $idNotificacion];
        if ($usuarioCedula) {
            $sql .= " AND (destinatario_cedula IS NULL OR destinatario_cedula = ?)";
            $params[] = (int) $usuarioCedula;
        }
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute($params);
    }
}
