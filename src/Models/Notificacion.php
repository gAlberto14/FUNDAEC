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

    /**
     * Crear notificación
     * 
     * @param string $tipo Tipo: 'alerta', 'prestamo', 'sistema', 'exito'
     * @param string $titulo Título de la notificación
     * @param string $descripcion Descripción detallada
     * @param string $prioridad 'alta', 'media', 'baja'
     * @param int|null $referenciaId ID del registro relacionado
     * @param string|null $referenciaTabla Nombre de la tabla relacionada
     * @param int|null $usuarioDestino Cédula del usuario destinatario (NULL = todos los admins)
     */
    public function crear($tipo, $titulo, $descripcion, $prioridad = 'media', $referenciaId = null, $referenciaTabla = null, $usuarioDestino = null)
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

            // Si no se especifica usuario destino, notificar según el tipo
            if ($usuarioDestino === null) {
                $usuarioDestino = $this->determinarDestinatarios($referenciaTabla);
            }

            // Insertar notificación
            $sql = "INSERT INTO notificacion 
                    (tipo_notificacion, titulo, descripcion, prioridad, referencia_id, referencia_tabla, usuario_destino, fecha_creacion) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, NOW())";
            
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([
                $tipoId,
                $titulo,
                $descripcion,
                $prioridad,
                $referenciaId,
                $referenciaTabla,
                $usuarioDestino
            ]);

            return $this->conn->lastInsertId();

        } catch (\Exception $e) {
            error_log("Error al crear notificación: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Determinar destinatarios según el módulo
     * Retorna NULL para notificar a todos los administradores
     */
    private function determinarDestinatarios($modulo)
    {
        // NULL = Notificación para administradores (se filtra en obtenerTodas)
        return null;
    }

    public function marcarComoLeida($idNotificacion)
    {
        $sql = "UPDATE notificacion SET leida = 1 WHERE id_notificacion = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$idNotificacion]);
    }

    public function marcarTodasComoLeidas($usuarioCedula = null)
    {
        if ($usuarioCedula) {
            // Marcar como leídas solo las del usuario actual
            $sql = "UPDATE notificacion SET leida = 1 
                    WHERE leida = 0 
                    AND (usuario_destino = ? OR usuario_destino IS NULL)";
            $stmt = $this->conn->prepare($sql);
            return $stmt->execute([$usuarioCedula]);
        } else {
            // Marcar todas como leídas (solo admin)
            $sql = "UPDATE notificacion SET leida = 1 WHERE leida = 0";
            return $this->conn->exec($sql);
        }
    }

    /**
     * Obtener notificaciones según rol del usuario
     */
   public function obtenerTodas($filtro = 'all', $limite = 50, $usuarioCedula = null, $rol = null)
{
    $sql = "SELECT n.*, t.nombre_tipo 
            FROM notificacion n
            JOIN tipo_notificacion t ON n.tipo_notificacion = t.id
            WHERE 1=1";

    $params = [];

    // Filtrar por rol y usuario
    if ($usuarioCedula && $rol) {
        $rol = strtoupper(trim($rol));
        
        if ($rol === 'ADMINISTRADOR') {
            // Administradores ven TODAS las notificaciones
            // No agregar filtro adicional
        } else {
            // Obtener tipos de notificaciones permitidos para este rol
            $sqlTiposPermitidos = "SELECT tipo_notificacion_id 
                                   FROM rol_notificacion rn
                                   JOIN roles r ON rn.rol_id = r.rol_id
                                   WHERE UPPER(r.rol_nombre) = ?";
            $stmtTipos = $this->conn->prepare($sqlTiposPermitidos);
            $stmtTipos->execute([$rol]);
            $tiposPermitidos = $stmtTipos->fetchAll(PDO::FETCH_COLUMN);
            
            if (!empty($tiposPermitidos)) {
                $placeholders = implode(',', array_fill(0, count($tiposPermitidos), '?'));
                $sql .= " AND (n.tipo_notificacion IN ($placeholders) 
                              OR n.usuario_destino = ?)";
                $params = array_merge($params, $tiposPermitidos);
                $params[] = $usuarioCedula;
            } else {
                // Si no tiene tipos permitidos, solo ve notificaciones dirigidas a él
                $sql .= " AND n.usuario_destino = ?";
                $params[] = $usuarioCedula;
            }
        }
    }

    // Aplicar filtros adicionales
    switch ($filtro) {
        case 'unread':
            $sql .= " AND n.leida = 0";
            break;
        case 'alerts':
            $sql .= " AND n.prioridad = 'alta'";
            break;
    }

    $sql .= " ORDER BY n.fecha_creacion DESC LIMIT ?";
    $params[] = $limite;

    $stmt = $this->conn->prepare($sql);
    
    // Bind parameters
    foreach ($params as $i => $param) {
        $type = is_int($param) ? PDO::PARAM_INT : PDO::PARAM_STR;
        $stmt->bindValue($i + 1, $param, $type);
    }
    
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

    public function contarNoLeidas($usuarioCedula = null, $rol = null)
    {
        $sql = "SELECT COUNT(*) FROM notificacion WHERE leida = 0";
        $params = [];

        if ($usuarioCedula && $rol) {
            $rol = strtoupper(trim($rol));
            
            if ($rol === 'ADMINISTRADOR') {
                // Contar todas
            } elseif ($rol === 'RECURSOS HUMANOS') {
                $sql .= " AND (referencia_tabla IN ('pqrs', 'usuarios') 
                              OR usuario_destino = ? 
                              OR usuario_destino IS NULL)";
                $params[] = $usuarioCedula;
            } elseif ($rol === 'OPERADOR LOGISTICO') {
                $sql .= " AND (referencia_tabla IN ('prestamo', 'prestamos', 'alquiler', 'alquileres', 'inventario_fisico', 'inventario') 
                              OR usuario_destino = ? 
                              OR usuario_destino IS NULL)";
                $params[] = $usuarioCedula;
            } else {
                $sql .= " AND usuario_destino = ?";
                $params[] = $usuarioCedula;
            }
        }

        if (!empty($params)) {
            $stmt = $this->conn->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchColumn();
        }

        return $this->conn->query($sql)->fetchColumn();
    }

    public function eliminar($idNotificacion)
    {
        $sql = "DELETE FROM notificacion WHERE id_notificacion = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$idNotificacion]);
    }
}