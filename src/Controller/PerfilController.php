<?php
namespace App\Controller;

use App\Models\Database;
use PDO;

class PerfilController
{
    public function index()
    {
        $db = (new Database())->getConnection();
        $cedula = $_SESSION['user_id'] ?? null;

        $stmt = $db->prepare("
            SELECT u.*, r.rol_nombre, s.nombre as sede_nombre, s.direccion as sede_direccion,
                   c.nombre_usuario, c.fecha_cambio_password
            FROM usuarios u
            LEFT JOIN roles r ON u.rol = r.rol_id
            LEFT JOIN sedes s ON u.sede = s.id
            LEFT JOIN credenciales_ingreso c ON u.usuario_cedula = c.usuario_cedula
            WHERE u.usuario_cedula = :cedula
        ");
        $stmt->execute([':cedula' => $cedula]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        include __DIR__ . '/../View/Perfil.php';
    }

    public function actualizarDatos()
    {
        header('Content-Type: application/json; charset=UTF-8');
        $db = (new Database())->getConnection();
        $cedula = $_SESSION['user_id'] ?? null;

        $primer_nombre = trim($_POST['primer_nombre'] ?? '');
        $segundo_nombre = trim($_POST['segundo_nombre'] ?? '');
        $primer_apellido = trim($_POST['primer_apellido'] ?? '');
        $segundo_apellido = trim($_POST['segundo_apellido'] ?? '');
        $correo = trim($_POST['correo'] ?? '');
        $telefono = trim($_POST['telefono'] ?? '');

        if (!$primer_nombre || !$primer_apellido || !$correo) {
            echo json_encode(['success' => false, 'message' => 'Nombre, apellido y correo son obligatorios']);
            return;
        }

        $stmt = $db->prepare("
            UPDATE usuarios
            SET primer_nombre = :p_nombre, segundo_nombre = :s_nombre,
                primer_apellido = :p_apellido, segundo_apellido = :s_apellido,
                correo = :correo, telefono = :telefono
            WHERE usuario_cedula = :cedula
        ");
        $stmt->execute([
            ':p_nombre' => $primer_nombre,
            ':s_nombre' => $segundo_nombre ?: null,
            ':p_apellido' => $primer_apellido,
            ':s_apellido' => $segundo_apellido ?: null,
            ':correo' => $correo,
            ':telefono' => $telefono ?: null,
            ':cedula' => $cedula
        ]);

        $_SESSION['user_name'] = $primer_nombre;

        echo json_encode(['success' => true, 'message' => 'Datos actualizados correctamente']);
    }

    public function actualizarPassword()
    {
        header('Content-Type: application/json; charset=UTF-8');
        $db = (new Database())->getConnection();
        $cedula = $_SESSION['user_id'] ?? null;

        $actual = (string) ($_POST['password_actual'] ?? '');
        $nueva = (string) ($_POST['password_nueva'] ?? '');
        $confirmar = (string) ($_POST['password_confirmar'] ?? '');

        if (mb_strlen($nueva) < 8 || !preg_match('/[A-Za-z]/', $nueva) || !preg_match('/\d/', $nueva)) {
            echo json_encode(['success' => false, 'message' => 'La nueva contrasena debe tener al menos 8 caracteres, con letras y numeros']);
            return;
        }
        if ($nueva !== $confirmar) {
            echo json_encode(['success' => false, 'message' => 'Las contrasenas no coinciden']);
            return;
        }

        $stmt = $db->prepare("SELECT contrasenia FROM credenciales_ingreso WHERE usuario_cedula = :cedula");
        $stmt->execute([':cedula' => $cedula]);
        $cred = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$cred || !password_verify($actual, $cred['contrasenia'])) {
            echo json_encode(['success' => false, 'message' => 'La contrasena actual es incorrecta']);
            return;
        }
        if (hash_equals($actual, $nueva)) {
            echo json_encode(['success' => false, 'message' => 'La nueva contrasena debe ser distinta de la actual']);
            return;
        }

        $hash = password_hash($nueva, PASSWORD_BCRYPT);
        $db->prepare("UPDATE credenciales_ingreso SET contrasenia = :pass, fecha_cambio_password = NOW() WHERE usuario_cedula = :cedula")
        ->execute([':pass' => $hash, ':cedula' => $cedula]);

        (new \App\Models\Auditoria($db))->crear('EDITAR', 'Cambio de contrasena del usuario ' . $cedula, 'PERFIL');

        echo json_encode(['success' => true, 'message' => 'Contrasena actualizada correctamente', 'dias_desde_cambio' => 0]);
    }
}
