<?php
namespace App\Models;

use PDO;
use Throwable;

class Pqrs
{
    private $conn;
    private const TIPOS_VALIDOS = ['Peticion', 'Queja', 'Reclamo', 'Sugerencia'];
    private const PRIORIDADES_VALIDAS = ['Normal', 'Urgente'];

    public function __construct($db)
    {
        $this->conn = $db;
        $this->asegurarTabla();
        $this->asegurarColumnas();
    }

    private function asegurarTabla()
    {
        try {
            $sql = "CREATE TABLE IF NOT EXISTS pqrs (
                        id_pqrs INT NOT NULL AUTO_INCREMENT,
                        codigo VARCHAR(30) NOT NULL,
                        usuario_cedula INT NOT NULL,
                        tipo ENUM('Peticion','Queja','Reclamo','Sugerencia') NOT NULL,
                        categoria VARCHAR(120) DEFAULT NULL,
                        mensaje TEXT NOT NULL,
                        estado ENUM('Pendiente','En proceso','Resuelto','Cerrado') NOT NULL DEFAULT 'Pendiente',
                        prioridad ENUM('Normal','Urgente') NOT NULL DEFAULT 'Normal',
                        respuesta TEXT DEFAULT NULL,
                        respondido_por INT DEFAULT NULL,
                        fecha_creacion DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                        fecha_actualizacion DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                        fecha_respuesta DATETIME DEFAULT NULL,
                        PRIMARY KEY (id_pqrs),
                        UNIQUE KEY uq_pqrs_codigo (codigo),
                        KEY idx_pqrs_usuario (usuario_cedula),
                        KEY idx_pqrs_respondido (respondido_por),
                        CONSTRAINT pqrs_usuario_fk FOREIGN KEY (usuario_cedula) REFERENCES usuarios (usuario_cedula),
                        CONSTRAINT pqrs_respondido_fk FOREIGN KEY (respondido_por) REFERENCES usuarios (usuario_cedula)
                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci";
            $this->conn->exec($sql);
        } catch (Throwable $e) {
        }
    }

    private function asegurarColumnas()
    {
        try {
            if (!$this->columnaExiste('respuesta_imagen')) {
                $this->conn->exec("ALTER TABLE pqrs ADD COLUMN respuesta_imagen TEXT DEFAULT NULL AFTER respuesta");
            }
            $this->conn->exec("ALTER TABLE pqrs MODIFY COLUMN respuesta_imagen TEXT DEFAULT NULL");

            if (!$this->columnaExiste('mensaje_imagen')) {
                $this->conn->exec("ALTER TABLE pqrs ADD COLUMN mensaje_imagen TEXT DEFAULT NULL AFTER mensaje");
            }
            $this->conn->exec("ALTER TABLE pqrs MODIFY COLUMN mensaje_imagen TEXT DEFAULT NULL");
        } catch (Throwable $e) {
        }
    }

    private function columnaExiste($nombreColumna)
    {
        try {
            $stmt = $this->conn->prepare("SHOW COLUMNS FROM pqrs LIKE :col");
            $stmt->execute([':col' => (string) $nombreColumna]);
            return (bool) $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (Throwable $e) {
            return false;
        }
    }

    private function normalizarImagenes($valor)
    {
        if ($valor === null || $valor === '') {
            return [];
        }

        if (is_array($valor)) {
            return array_values(array_filter(array_map('strval', $valor)));
        }

        $raw = trim((string) $valor);
        $json = json_decode($raw, true);
        if (is_array($json)) {
            return array_values(array_filter(array_map('strval', $json)));
        }

        return [$raw];
    }

    public function obtenerTodas($filtro = 'all')
    {
        try {
            $sql = "SELECT p.*, u.primer_nombre, u.primer_apellido, r.rol_nombre,
                           ru.primer_nombre AS respondido_primer_nombre, ru.primer_apellido AS respondido_primer_apellido
                    FROM pqrs p
                    INNER JOIN usuarios u ON p.usuario_cedula = u.usuario_cedula
                    LEFT JOIN roles r ON u.rol = r.rol_id
                    LEFT JOIN usuarios ru ON p.respondido_por = ru.usuario_cedula";

            $params = [];

            switch ($filtro) {
                case 'pending':
                    $sql .= " WHERE p.estado = :estado_pending";
                    $params[':estado_pending'] = 'Pendiente';
                    break;
                case 'in_progress':
                    $sql .= " WHERE p.estado = :estado_proceso";
                    $params[':estado_proceso'] = 'En proceso';
                    break;
                case 'resolved':
                    $sql .= " WHERE p.estado = :estado_resuelto";
                    $params[':estado_resuelto'] = 'Resuelto';
                    break;
                case 'closed':
                    $sql .= " WHERE p.estado = :estado_cerrado";
                    $params[':estado_cerrado'] = 'Cerrado';
                    break;
                case 'urgent':
                    $sql .= " WHERE p.prioridad = :prioridad_urgente AND p.estado NOT IN ('Resuelto', 'Cerrado')";
                    $params[':prioridad_urgente'] = 'Urgente';
                    break;
            }

            $sql .= " ORDER BY p.fecha_creacion DESC";

            $stmt = $this->conn->prepare($sql);
            $stmt->execute($params);

            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
            foreach ($rows as &$row) {
                $row['respuesta_imagenes'] = $this->normalizarImagenes($row['respuesta_imagen'] ?? null);
                $row['mensaje_imagenes'] = $this->normalizarImagenes($row['mensaje_imagen'] ?? null);
                $row['respondido_por_nombre'] = trim(
                    ($row['respondido_primer_nombre'] ?? '') . ' ' . ($row['respondido_primer_apellido'] ?? '')
                );
            }
            unset($row);
            return $rows;
        } catch (Throwable $e) {
            return [];
        }
    }

    public function obtenerPorId($idPqrs)
    {
        $idPqrs = (int) $idPqrs;
        if ($idPqrs <= 0) {
            return null;
        }

        try {
            $stmt = $this->conn->prepare("SELECT * FROM pqrs WHERE id_pqrs = :id");
            $stmt->execute([':id' => $idPqrs]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$row) {
                return null;
            }
            $row['respuesta_imagenes'] = $this->normalizarImagenes($row['respuesta_imagen'] ?? null);
            $row['mensaje_imagenes'] = $this->normalizarImagenes($row['mensaje_imagen'] ?? null);
            return $row;
        } catch (Throwable $e) {
            return null;
        }
    }

    public function estadisticas()
    {
        try {
            $sql = "SELECT
                        COUNT(*) AS total,
                        SUM(CASE WHEN estado = 'Pendiente' THEN 1 ELSE 0 END) AS pendientes,
                        SUM(CASE WHEN estado = 'En proceso' THEN 1 ELSE 0 END) AS en_proceso,
                        SUM(CASE WHEN estado = 'Resuelto' THEN 1 ELSE 0 END) AS resueltas,
                        SUM(CASE WHEN estado = 'Cerrado' THEN 1 ELSE 0 END) AS cerradas,
                        SUM(CASE WHEN prioridad = 'Urgente' AND estado NOT IN ('Resuelto', 'Cerrado') THEN 1 ELSE 0 END) AS urgentes,
                        SUM(CASE WHEN estado IN ('Pendiente', 'En proceso') THEN 1 ELSE 0 END) AS abiertas
                    FROM pqrs";

            $res = $this->conn->query($sql)->fetch(PDO::FETCH_ASSOC);
            return $res ?: [
                'total' => 0,
                'pendientes' => 0,
                'en_proceso' => 0,
                'resueltas' => 0,
                'cerradas' => 0,
                'urgentes' => 0,
                'abiertas' => 0
            ];
        } catch (Throwable $e) {
            return [
                'total' => 0,
                'pendientes' => 0,
                'en_proceso' => 0,
                'resueltas' => 0,
                'cerradas' => 0,
                'urgentes' => 0,
                'abiertas' => 0
            ];
        }
    }

    public function contarAbiertas()
    {
        try {
            $sql = "SELECT COUNT(*) FROM pqrs WHERE estado IN ('Pendiente', 'En proceso')";
            return (int) $this->conn->query($sql)->fetchColumn();
        } catch (Throwable $e) {
            return 0;
        }
    }

    public function gestionar($idPqrs, $respuesta, $accion, $usuarioCedula, $respuestaImagenes = null)
    {
        $idPqrs = (int) $idPqrs;
        if ($idPqrs <= 0) {
            return false;
        }

        $estado = null;
        if ($accion === 'guardar_proceso') {
            $estado = 'En proceso';
        } elseif ($accion === 'responder_cerrar') {
            $estado = 'Cerrado';
        } elseif ($accion === 'marcar_resuelto') {
            $estado = 'Resuelto';
        } else {
            return false;
        }

        $sets = [
            "estado = :estado",
            "respondido_por = :respondido_por",
            "fecha_respuesta = NOW()",
            "fecha_actualizacion = NOW()"
        ];

        $params = [
            ':estado' => $estado,
            ':respondido_por' => $usuarioCedula,
            ':id_pqrs' => $idPqrs
        ];

        if ($respuesta !== null) {
            $sets[] = "respuesta = :respuesta";
            $params[':respuesta'] = $respuesta;
        }

        if ($respuestaImagenes !== null) {
            $sets[] = "respuesta_imagen = :respuesta_imagen";
            $params[':respuesta_imagen'] = $respuestaImagenes;
        }

        $sql = "UPDATE pqrs SET " . implode(', ', $sets) . " WHERE id_pqrs = :id_pqrs";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute($params);
    }

    private function generarCodigo()
    {
        $intentos = 0;
        do {
            $codigo = 'PQR-' . date('ymdHis') . strtoupper(substr(bin2hex(random_bytes(2)), 0, 4));
            $stmt = $this->conn->prepare("SELECT COUNT(*) FROM pqrs WHERE codigo = :codigo");
            $stmt->execute([':codigo' => $codigo]);
            $existe = (int) $stmt->fetchColumn() > 0;
            $intentos++;
        } while ($existe && $intentos < 5);

        if ($existe) {
            $codigo = 'PQR-' . time() . strtoupper(substr(bin2hex(random_bytes(2)), 0, 4));
        }
        return substr($codigo, 0, 30);
    }

    public function crear($usuarioCedula, $tipo, $categoria, $mensaje, $prioridad = 'Normal')
    {
        $usuarioCedula = (int) $usuarioCedula;
        $tipo = trim((string) $tipo);
        $categoria = trim((string) $categoria);
        $mensaje = trim((string) $mensaje);
        $prioridad = trim((string) $prioridad);

        if ($usuarioCedula <= 0 || $mensaje === '' || !in_array($tipo, self::TIPOS_VALIDOS, true)) {
            return false;
        }

        if (!in_array($prioridad, self::PRIORIDADES_VALIDAS, true)) {
            $prioridad = 'Normal';
        }

        $codigo = $this->generarCodigo();

        $sql = "INSERT INTO pqrs
                (codigo, usuario_cedula, tipo, categoria, mensaje, estado, prioridad, fecha_creacion, fecha_actualizacion)
                VALUES
                (:codigo, :usuario_cedula, :tipo, :categoria, :mensaje, 'Pendiente', :prioridad, NOW(), NOW())";

        $stmt = $this->conn->prepare($sql);
        $ok = $stmt->execute([
            ':codigo' => $codigo,
            ':usuario_cedula' => $usuarioCedula,
            ':tipo' => $tipo,
            ':categoria' => $categoria !== '' ? $categoria : null,
            ':mensaje' => $mensaje,
            ':prioridad' => $prioridad
        ]);

        if (!$ok) {
            return false;
        }

        return [
            'id_pqrs' => (int) $this->conn->lastInsertId(),
            'codigo' => $codigo
        ];
    }

    public function actualizarImagenesMensaje($idPqrs, $mensajeImagenes)
    {
        $idPqrs = (int) $idPqrs;
        if ($idPqrs <= 0) {
            return false;
        }

        $stmt = $this->conn->prepare("UPDATE pqrs SET mensaje_imagen = :mensaje_imagen, fecha_actualizacion = NOW() WHERE id_pqrs = :id_pqrs");
        return $stmt->execute([
            ':mensaje_imagen' => $mensajeImagenes,
            ':id_pqrs' => $idPqrs
        ]);
    }
}
