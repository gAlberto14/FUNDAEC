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
     * Crear notificacion.
     *
     * @param string   $tipo            Tipo: alerta, prestamo, sistema, exito
     * @param string   $titulo          Titulo de la notificacion
     * @param string   $descripcion     Descripcion detallada
     * @param string   $prioridad       alta, media, baja
     * @param int|null $referenciaId    ID del registro relacionado
     * @param string|null $referenciaTabla Tabla relacionada
     * @param int|null $usuarioDestino  Cedula del usuario destino (NULL = global)
     */
    public function crear($tipo, $titulo, $descripcion, $prioridad = 'media', $referenciaId = null, $referenciaTabla = null, $usuarioDestino = null)
    {
        try {
            $sqlTipo = "SELECT id FROM tipo_notificacion WHERE nombre_tipo = ?";
            $stmtTipo = $this->conn->prepare($sqlTipo);
            $stmtTipo->execute([$tipo]);
            $tipoId = $stmtTipo->fetchColumn();

            if (!$tipoId) {
                throw new \Exception("Tipo de notificacion no valido: $tipo");
            }

            if ($usuarioDestino === null) {
                $usuarioDestino = $this->determinarDestinatarios($referenciaTabla);
            }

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
            error_log("Error al crear notificacion: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Notifica a todos los administradores activos. Si no existe ninguno,
     * conserva el comportamiento global para no perder la alerta.
     *
     * @return array<int,int>|int|false
     */
    public function crearParaAdministradores(
        $tipo,
        $titulo,
        $descripcion,
        $prioridad = 'media',
        $referenciaId = null,
        $referenciaTabla = null
    ) {
        try {
            $stmt = $this->conn->prepare(
                "SELECT u.usuario_cedula
                 FROM usuarios u
                 JOIN roles r ON r.rol_id = u.rol
                 WHERE u.estado = 1
                   AND UPPER(TRIM(r.rol_nombre)) = ?"
            );
            $stmt->execute([\App\Security\Permisos::ADMIN]);
            $administradores = $stmt->fetchAll(PDO::FETCH_COLUMN);
        } catch (\Exception $e) {
            error_log('Error al consultar administradores: ' . $e->getMessage());
            $administradores = [];
        }

        if (empty($administradores)) {
            return $this->crear(
                $tipo,
                $titulo,
                $descripcion,
                $prioridad,
                $referenciaId,
                $referenciaTabla,
                null
            );
        }

        $ids = [];
        foreach ($administradores as $usuarioCedula) {
            $id = $this->crear(
                $tipo,
                $titulo,
                $descripcion,
                $prioridad,
                $referenciaId,
                $referenciaTabla,
                (int) $usuarioCedula
            );
            if ($id === false) {
                return false;
            }
            $ids[] = (int) $id;
        }

        return $ids;
    }

    /**
     * Destinatarios por modulo. NULL = notificacion global.
     */
    private function determinarDestinatarios($modulo)
    {
        return null;
    }

    public function marcarComoLeida($idNotificacion)
    {
        $sql = "UPDATE notificacion
                SET leida = 1
                WHERE id_notificacion = ?
                  AND eliminada = 0";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$idNotificacion]);
    }

    public function marcarComoRevisada($idNotificacion)
    {
        $sql = "UPDATE notificacion
                SET revisada = 1,
                    leida = 1
                WHERE id_notificacion = ?
                  AND eliminada = 0";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$idNotificacion]);
    }

    public function obtenerPorId($idNotificacion)
    {
        $sql = "SELECT *
                FROM notificacion
                WHERE id_notificacion = ?
                  AND eliminada = 0
                LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$idNotificacion]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function marcarTodasComoLeidas($usuarioCedula = null)
    {
        if ($usuarioCedula) {
            $sql = "UPDATE notificacion
                    SET leida = 1
                    WHERE leida = 0
                      AND eliminada = 0
                      AND (usuario_destino = ? OR usuario_destino IS NULL)";
            $stmt = $this->conn->prepare($sql);
            return $stmt->execute([$usuarioCedula]);
        }

        $sql = "UPDATE notificacion
                SET leida = 1
                WHERE leida = 0
                  AND eliminada = 0";
        return $this->conn->exec($sql);
    }

    /**
     * Condiciones comunes de visibilidad por rol/usuario y filtro de bandeja.
     */
    private function condicionesListado($filtro, $usuarioCedula, $rol, array &$params): string
    {
        $sql = '';

        if ($usuarioCedula && $rol) {
            $rol = \App\Security\Permisos::normalizarRol((string) $rol);

            if ($rol === \App\Security\Permisos::ADMIN) {
                // Globales + dirigidas al admin actual.
                $sql .= " AND (n.usuario_destino IS NULL OR n.usuario_destino = ?)";
                $params[] = $usuarioCedula;
            } else {
                $sqlTiposPermitidos = "SELECT tipo_notificacion_id
                                       FROM rol_notificacion rn
                                       JOIN roles r ON rn.rol_id = r.rol_id
                                       WHERE UPPER(r.rol_nombre) = ?";
                $stmtTipos = $this->conn->prepare($sqlTiposPermitidos);
                $stmtTipos->execute([$rol]);
                $tiposPermitidos = $stmtTipos->fetchAll(PDO::FETCH_COLUMN);

                if (!empty($tiposPermitidos)) {
                    $placeholders = implode(',', array_fill(0, count($tiposPermitidos), '?'));
                    $sql .= " AND (
                                n.usuario_destino = ?
                                OR (n.usuario_destino IS NULL AND n.tipo_notificacion IN ($placeholders))
                              )";
                    $params[] = $usuarioCedula;
                    $params = array_merge($params, $tiposPermitidos);
                } else {
                    $sql .= " AND n.usuario_destino = ?";
                    $params[] = $usuarioCedula;
                }
            }
        } elseif ($usuarioCedula) {
            // Sin rol explicito: solo las dirigidas al usuario.
            $sql .= " AND n.usuario_destino = ?";
            $params[] = $usuarioCedula;
        } else {
            // Sin sesion valida, no exponer notificaciones.
            $sql .= " AND 1 = 0";
        }

        switch ($filtro) {
            case 'unread':
                $sql .= " AND n.leida = 0";
                break;
            case 'read':
                $sql .= " AND n.leida = 1";
                break;
            case 'alerts':
                $sql .= " AND n.prioridad = 'alta'";
                break;
            case 'pending_review':
                $sql .= " AND n.prioridad = 'alta' AND COALESCE(n.revisada, 0) = 0";
                break;
            case 'reviewed':
                $sql .= " AND COALESCE(n.revisada, 0) = 1";
                break;
        }

        return $sql;
    }

    /**
     * Obtener notificaciones segun rol y usuario.
     */
    public function obtenerTodas($filtro = 'all', $limite = 50, $usuarioCedula = null, $rol = null, $offset = 0)
    {
        $sql = "SELECT n.*, t.nombre_tipo
                FROM notificacion n
                JOIN tipo_notificacion t ON n.tipo_notificacion = t.id
                WHERE n.eliminada = 0";

        $params = [];
        $sql .= $this->condicionesListado($filtro, $usuarioCedula, $rol, $params);
        $sql .= " ORDER BY n.fecha_creacion DESC, n.id_notificacion DESC LIMIT ? OFFSET ?";
        $params[] = max(1, (int) $limite);
        $params[] = max(0, (int) $offset);

        $stmt = $this->conn->prepare($sql);
        foreach ($params as $i => $param) {
            $type = is_int($param) ? PDO::PARAM_INT : PDO::PARAM_STR;
            $stmt->bindValue($i + 1, $param, $type);
        }
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Total de notificaciones visibles con el rol y filtro indicados.
     */
    public function contarTodas($filtro = 'all', $usuarioCedula = null, $rol = null)
    {
        $sql = "SELECT COUNT(*)
                FROM notificacion n
                JOIN tipo_notificacion t ON n.tipo_notificacion = t.id
                WHERE n.eliminada = 0";
        $params = [];
        $sql .= $this->condicionesListado($filtro, $usuarioCedula, $rol, $params);

        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    public function contarNoLeidas($usuarioCedula = null, $rol = null)
    {
        $sql = "SELECT COUNT(*)
                FROM notificacion n
                WHERE n.leida = 0
                  AND n.eliminada = 0";
        $params = [];

        if ($usuarioCedula && $rol) {
            $rol = \App\Security\Permisos::normalizarRol((string) $rol);

            if ($rol === \App\Security\Permisos::ADMIN) {
                // Globales + dirigidas al admin actual.
                $sql .= " AND (n.usuario_destino IS NULL OR n.usuario_destino = ?)";
                $params[] = $usuarioCedula;
            } else {
                $sqlTiposPermitidos = "SELECT tipo_notificacion_id
                                       FROM rol_notificacion rn
                                       JOIN roles r ON rn.rol_id = r.rol_id
                                       WHERE UPPER(r.rol_nombre) = ?";
                $stmtTipos = $this->conn->prepare($sqlTiposPermitidos);
                $stmtTipos->execute([$rol]);
                $tiposPermitidos = $stmtTipos->fetchAll(PDO::FETCH_COLUMN);

                if (!empty($tiposPermitidos)) {
                    $placeholders = implode(',', array_fill(0, count($tiposPermitidos), '?'));
                    $sql .= " AND (
                                n.usuario_destino = ?
                                OR (n.usuario_destino IS NULL AND n.tipo_notificacion IN ($placeholders))
                              )";
                    $params[] = $usuarioCedula;
                    $params = array_merge($params, $tiposPermitidos);
                } else {
                    $sql .= " AND n.usuario_destino = ?";
                    $params[] = $usuarioCedula;
                }
            }
        } elseif ($usuarioCedula) {
            $sql .= " AND n.usuario_destino = ?";
            $params[] = $usuarioCedula;
        } else {
            $sql .= " AND 1 = 0";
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
        $sql = "UPDATE notificacion
                SET eliminada = 1,
                    leida = 1
                WHERE id_notificacion = ?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$idNotificacion]);
    }
}
