<?php
namespace App\Models;

use PDO;
use Throwable;

class Auth
{
    private PDO $conn;

    public function __construct(PDO $db)
    {
        $this->conn = $db;
    }

    public function login(string $identifier, string $password): array|false
    {
        $query = "SELECT c.contrasenia, u.primer_nombre, u.usuario_cedula, u.rol, r.rol_nombre
                  FROM credenciales_ingreso c
                  JOIN usuarios u ON c.usuario_cedula = u.usuario_cedula
                  LEFT JOIN roles r ON u.rol = r.rol_id
                  WHERE (c.nombre_usuario = :usuario OR u.correo = :correo)
                    AND u.estado = 1
                  ORDER BY c.id
                  LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':usuario', $identifier);
        $stmt->bindParam(':correo', $identifier);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row || !password_verify($password, (string) $row['contrasenia'])) {
            return false;
        }

        if (password_needs_rehash((string) $row['contrasenia'], PASSWORD_BCRYPT)) {
            $nuevoHash = password_hash($password, PASSWORD_BCRYPT);
            $update = $this->conn->prepare(
                'UPDATE credenciales_ingreso SET contrasenia = :hash WHERE usuario_cedula = :cedula'
            );
            $update->execute([
                ':hash' => $nuevoHash,
                ':cedula' => $row['usuario_cedula'],
            ]);
        }

        return $row;
    }

    /**
     * Estado actual de la cuenta y nombre del rol.
     *
     * P1-04: la sesion guarda el rol al iniciar sesion. Consultar este estado
     * en cada peticion permite revocar privilegios o desactivar una cuenta
     * sin esperar a que la sesion expire por inactividad.
     *
     * @return array{estado:int, rol_nombre:?string}|false
     */
    public function estadoCuenta(int $cedula): array|false
    {
        $stmt = $this->conn->prepare(
            'SELECT u.estado, r.rol_nombre
             FROM usuarios u
             LEFT JOIN roles r ON u.rol = r.rol_id
             WHERE u.usuario_cedula = :cedula
             LIMIT 1'
        );
        $stmt->bindValue(':cedula', $cedula, PDO::PARAM_INT);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ?: false;
    }

    public function claveIntento(string $identifier): string
    {
        $normalizado = $this->normalizar($identifier);

        $stmt = $this->conn->prepare(
            "SELECT u.usuario_cedula
             FROM credenciales_ingreso c
             JOIN usuarios u ON c.usuario_cedula = u.usuario_cedula
             WHERE c.nombre_usuario = :usuario OR u.correo = :correo
             ORDER BY c.id
             LIMIT 1"
        );
        $stmt->execute([
            ':usuario' => $normalizado,
            ':correo' => $normalizado,
        ]);

        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            return 'u:' . (int) $row['usuario_cedula'];
        }

        return 'i:' . mb_substr($normalizado, 0, 240, 'UTF-8');
    }

    public function estadoBloqueo(string $clave): array
    {
        $stmt = $this->conn->prepare(
            'SELECT intentos_fallidos, bloqueado_hasta FROM intentos_login WHERE clave_intento = :clave LIMIT 1'
        );
        $stmt->execute([':clave' => $clave]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            return ['bloqueado' => false, 'minutos_restantes' => 0, 'intentos' => 0];
        }

        $expira = $row['bloqueado_hasta'] !== null ? strtotime((string) $row['bloqueado_hasta']) : null;
        if ($expira !== null && $expira > time()) {
            return [
                'bloqueado' => true,
                'minutos_restantes' => max(1, (int) ceil(($expira - time()) / 60)),
                'intentos' => (int) $row['intentos_fallidos'],
            ];
        }

        if ($expira !== null) {
            $this->limpiarIntentos($clave);
        }

        return ['bloqueado' => false, 'minutos_restantes' => 0, 'intentos' => 0];
    }

    public function registrarIntentoFallido(
        string $clave,
        int $intentosMaximos,
        int $minutosBloqueo,
        ?string $ip = null
    ): array {
        $intentosMaximos = max(1, $intentosMaximos);
        $minutosBloqueo = max(1, $minutosBloqueo);

        $this->conn->beginTransaction();
        try {
            $this->conn->exec(
                'DELETE FROM intentos_login WHERE ultimo_intento < DATE_SUB(NOW(), INTERVAL 30 DAY)'
            );

            $stmt = $this->conn->prepare(
                'SELECT intentos_fallidos, bloqueado_hasta FROM intentos_login WHERE clave_intento = :clave FOR UPDATE'
            );
            $stmt->execute([':clave' => $clave]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            $ahora = time();
            $intentos = 0;
            if ($row) {
                $intentos = (int) $row['intentos_fallidos'];
                $expira = $row['bloqueado_hasta'] !== null ? strtotime((string) $row['bloqueado_hasta']) : null;
                if ($expira !== null && $expira <= $ahora) {
                    $intentos = 0;
                }
            }

            $intentos++;
            $bloqueadoHasta = $intentos >= $intentosMaximos
                ? date('Y-m-d H:i:s', $ahora + ($minutosBloqueo * 60))
                : null;

            if ($row) {
                $update = $this->conn->prepare(
                    'UPDATE intentos_login
                     SET intentos_fallidos = :intentos,
                         bloqueado_hasta = :bloqueado,
                         ultimo_intento = NOW(),
                         ultima_ip = :ip
                     WHERE clave_intento = :clave'
                );
                $update->execute([
                    ':intentos' => $intentos,
                    ':bloqueado' => $bloqueadoHasta,
                    ':ip' => $ip,
                    ':clave' => $clave,
                ]);
            } else {
                $insert = $this->conn->prepare(
                    'INSERT INTO intentos_login
                        (clave_intento, intentos_fallidos, bloqueado_hasta, ultimo_intento, ultima_ip)
                     VALUES (:clave, :intentos, :bloqueado, NOW(), :ip)'
                );
                $insert->execute([
                    ':clave' => $clave,
                    ':intentos' => $intentos,
                    ':bloqueado' => $bloqueadoHasta,
                    ':ip' => $ip,
                ]);
            }

            $this->conn->commit();

            return [
                'bloqueado' => $bloqueadoHasta !== null,
                'minutos_restantes' => $bloqueadoHasta !== null ? $minutosBloqueo : 0,
                'intentos' => $intentos,
                'intentos_restantes' => max(0, $intentosMaximos - $intentos),
            ];
        } catch (Throwable $e) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }
            throw $e;
        }
    }

    public function limpiarIntentos(string $clave): void
    {
        $stmt = $this->conn->prepare('DELETE FROM intentos_login WHERE clave_intento = :clave');
        $stmt->execute([':clave' => $clave]);
    }

    public function limpiarIntentosUsuario(int $cedula): void
    {
        $this->limpiarIntentos('u:' . $cedula);
    }

    private function normalizar(string $identifier): string
    {
        return mb_strtolower(trim($identifier), 'UTF-8');
    }
}
