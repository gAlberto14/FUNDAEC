<?php
namespace App\Models;

use App\Security\Permisos;
use Exception;
use PDO;

class Usuario
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function listarUsuarios()
    {
        $query = "SELECT u.*, r.rol_nombre, s.nombre AS sede_nombre,
                         (SELECT c.nombre_usuario
                          FROM credenciales_ingreso c
                          WHERE c.usuario_cedula = u.usuario_cedula
                          ORDER BY c.id LIMIT 1) AS nombre_usuario
                  FROM usuarios u
                  LEFT JOIN roles r ON u.rol = r.rol_id
                  LEFT JOIN sedes s ON u.sede = s.id
                  ORDER BY u.usuario_cedula DESC";

        return $this->conn->query($query)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerPorCedula(int $cedula): array|false
    {
        $stmt = $this->conn->prepare(
            "SELECT u.*, r.rol_nombre, s.nombre AS sede_nombre,
                    (SELECT c.nombre_usuario
                     FROM credenciales_ingreso c
                     WHERE c.usuario_cedula = u.usuario_cedula
                     ORDER BY c.id LIMIT 1) AS nombre_usuario
             FROM usuarios u
             LEFT JOIN roles r ON u.rol = r.rol_id
             LEFT JOIN sedes s ON u.sede = s.id
             WHERE u.usuario_cedula = :cedula
             LIMIT 1"
        );
        $stmt->execute([':cedula' => $cedula]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ?: false;
    }

    public function existeCedula(int $cedula): bool
    {
        $stmt = $this->conn->prepare('SELECT COUNT(*) FROM usuarios WHERE usuario_cedula = ?');
        $stmt->execute([$cedula]);

        return (int) $stmt->fetchColumn() > 0;
    }

    public function existeCorreo(string $correo, ?int $excluirCedula = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM usuarios WHERE UPPER(TRIM(correo)) = UPPER(TRIM(?))';
        $params = [$correo];

        if ($excluirCedula !== null) {
            $sql .= ' AND usuario_cedula <> ?';
            $params[] = $excluirCedula;
        }

        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);

        return (int) $stmt->fetchColumn() > 0;
    }

    public function existeNombreUsuario(string $nombreUsuario, ?int $excluirCedula = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM credenciales_ingreso WHERE UPPER(TRIM(nombre_usuario)) = UPPER(TRIM(?))';
        $params = [$nombreUsuario];

        if ($excluirCedula !== null) {
            $sql .= ' AND usuario_cedula <> ?';
            $params[] = $excluirCedula;
        }

        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);

        return (int) $stmt->fetchColumn() > 0;
    }

    public function contarAdministradoresActivos(?int $excluirCedula = null): int
    {
        $sql = 'SELECT COUNT(*)
                FROM usuarios u
                JOIN roles r ON u.rol = r.rol_id
                WHERE UPPER(TRIM(r.rol_nombre)) = ? AND u.estado = 1';
        $params = [Permisos::ADMIN];

        if ($excluirCedula !== null) {
            $sql .= ' AND u.usuario_cedula <> ?';
            $params[] = $excluirCedula;
        }

        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);

        return (int) $stmt->fetchColumn();
    }

    public function actualizarUsuario(array $datos): void
    {
        $stmt = $this->conn->prepare(
            'UPDATE usuarios
             SET primer_nombre = :primer_nombre,
                 segundo_nombre = :segundo_nombre,
                 primer_apellido = :primer_apellido,
                 segundo_apellido = :segundo_apellido,
                 correo = :correo,
                 rol = :rol,
                 sede = :sede
             WHERE usuario_cedula = :cedula'
        );
        $stmt->execute([
            ':primer_nombre' => $datos['primer_nombre'],
            ':segundo_nombre' => $datos['segundo_nombre'] ?: null,
            ':primer_apellido' => $datos['primer_apellido'],
            ':segundo_apellido' => $datos['segundo_apellido'] ?: null,
            ':correo' => $datos['correo'],
            ':rol' => $datos['rol'],
            ':sede' => $datos['sede'],
            ':cedula' => $datos['cedula'],
        ]);

        $stmtCred = $this->conn->prepare(
            'SELECT COUNT(*) FROM credenciales_ingreso WHERE usuario_cedula = ?'
        );
        $stmtCred->execute([$datos['cedula']]);
        $tieneCredenciales = (int) $stmtCred->fetchColumn() > 0;

        if (!$tieneCredenciales) {
            if (empty($datos['password'])) {
                throw new Exception('El usuario no tiene credenciales; defina una contraseña.');
            }

            $stmt = $this->conn->prepare(
                'INSERT INTO credenciales_ingreso (nombre_usuario, contrasenia, usuario_cedula, fecha_cambio_password)
                 VALUES (?, ?, ?, NOW())'
            );
            $stmt->execute([
                $datos['nombre_usuario'],
                password_hash($datos['password'], PASSWORD_BCRYPT),
                $datos['cedula'],
            ]);

            return;
        }

        $stmt = $this->conn->prepare(
            'UPDATE credenciales_ingreso
             SET nombre_usuario = :nombre_usuario
             WHERE usuario_cedula = :cedula
             ORDER BY id LIMIT 1'
        );
        $stmt->execute([
            ':nombre_usuario' => $datos['nombre_usuario'],
            ':cedula' => $datos['cedula'],
        ]);

        if (!empty($datos['password'])) {
            $stmt = $this->conn->prepare(
                'UPDATE credenciales_ingreso
                 SET contrasenia = :contrasenia, fecha_cambio_password = NOW()
                 WHERE usuario_cedula = :cedula
                 ORDER BY id LIMIT 1'
            );
            $stmt->execute([
                ':contrasenia' => password_hash($datos['password'], PASSWORD_BCRYPT),
                ':cedula' => $datos['cedula'],
            ]);
        }
    }

    public function crearUsuario($datos)
    {
        try {
            $this->conn->beginTransaction();

            $sqlUser = "INSERT INTO usuarios (usuario_cedula, primer_nombre, segundo_nombre, primer_apellido, segundo_apellido, correo, rol, estado, sede, fecha_vinculacion)
                        VALUES (:cedula, :p_nombre, :s_nombre, :p_apellido, :s_apellido, :correo, :rol, :estado, :sede, NOW())";

            $stmtUser = $this->conn->prepare($sqlUser);
            $stmtUser->execute([
                ':cedula' => $datos['cedula'],
                ':p_nombre' => $datos['primer_nombre'],
                ':s_nombre' => $datos['segundo_nombre'] ?? null,
                ':p_apellido' => $datos['primer_apellido'],
                ':s_apellido' => $datos['segundo_apellido'] ?? null,
                ':correo' => $datos['correo'],
                ':rol' => $datos['rol'],
                ':estado' => 1,
                ':sede' => $datos['sede'],
            ]);

            $sqlCreds = "INSERT INTO credenciales_ingreso (nombre_usuario, contrasenia, usuario_cedula)
                         VALUES (:username, :pass, :cedula)";

            $stmtCreds = $this->conn->prepare($sqlCreds);
            $stmtCreds->execute([
                ':username' => $datos['nombre_usuario'] ?? $datos['correo'],
                ':pass' => password_hash($datos['password'], PASSWORD_BCRYPT),
                ':cedula' => $datos['cedula'],
            ]);

            $bitacora = new \App\Models\Auditoria($this->conn);
            $bitacora->crear(
                'CREAR',
                "Nuevo usuario creado: {$datos['primer_nombre']} {$datos['primer_apellido']} (Cédula: {$datos['cedula']})",
                'USUARIOS'
            );

            $this->conn->commit();

            return true;
        } catch (Exception $e) {
            if ($this->conn->inTransaction()) {
                $this->conn->rollBack();
            }

            return false;
        }
    }
}
