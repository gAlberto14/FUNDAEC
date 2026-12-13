<?php

namespace App\Controller;

use App\Models\Database;
use App\Models\Usuario;
use Exception;
use PDO;

class UsuarioController
{
   public function index()
{
    $db = (new Database())->getConnection();
    $userModel = new Usuario($db);

    $usuarios = $userModel->listarUsuarios();

    $currentView = 'users';
    $modulo = "Control de Usuarios";

    // Obtener roles con permisos
    $sqlRoles = "SELECT r.rol_id, r.rol_nombre, 
                 COALESCE(GROUP_CONCAT(DISTINCT rp.permiso_id SEPARATOR ','), '') as permisos_ids,
                 COALESCE(GROUP_CONCAT(DISTINCT rn.tipo_notificacion_id SEPARATOR ','), '') as notificaciones_ids
                 FROM roles r
                 LEFT JOIN rol_permiso rp ON r.rol_id = rp.rol_id
                 LEFT JOIN rol_notificacion rn ON r.rol_id = rn.rol_id
                 GROUP BY r.rol_id, r.rol_nombre";
    
    $roles = $db->query($sqlRoles)->fetchAll(PDO::FETCH_ASSOC);
    
    $sedes = $db->query("SELECT * FROM sedes")->fetchAll();
    $listaPermisos = $db->query("SELECT * FROM permisos")->fetchAll();

    $tiposNotificaciones = $db->query("SELECT * FROM tipo_notificacion ORDER BY id")->fetchAll(PDO::FETCH_ASSOC);

    include __DIR__ . '/../View/Usuarios.php';
}

  public function guardar() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
         $db = (new Database())->getConnection();
        
        try {

            $pass = (string) ($_POST['password'] ?? '');
            if (!\App\Security\Password::esValida($pass)) {
                throw new Exception(\App\Security\Password::mensaje());
            }

            $db->beginTransaction();

            $sqlUser = "INSERT INTO usuarios (
                            usuario_cedula, primer_nombre, segundo_nombre, 
                            primer_apellido, segundo_apellido, correo, rol, estado, sede, fecha_vinculacion
                        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";
            
            $stmtUser = $db->prepare($sqlUser);
            $stmtUser->execute([
                $_POST['usuario_cedula'],
                $_POST['primer_nombre'],
                $_POST['segundo_nombre'] ?? null,
                $_POST['primer_apellido'],
                $_POST['segundo_apellido'] ?? null,
                $_POST['correo'],
                $_POST['rol'],
                1, 
                $_POST['sede']
            ]);

            $sqlCreds = "INSERT INTO credenciales_ingreso (nombre_usuario, contrasenia, usuario_cedula) 
                         VALUES (?, ?, ?)";
            
            // Encriptar la contraseña
            $passwordHash = password_hash($pass, PASSWORD_BCRYPT);
            
            $stmtCreds = $db->prepare($sqlCreds);
            $stmtCreds->execute([
                $_POST['nombre_usuario'],
                $passwordHash,
                $_POST['usuario_cedula']
            ]);

            $bitacora = new \App\Models\Auditoria($db);
            $bitacora->crear(
                'CREAR', 
                "Nuevo usuario creado: {$_POST['primer_nombre']} {$_POST['primer_apellido']} (Cédula: {$_POST['usuario_cedula']})",
                'USUARIOS'
            );
            $db->commit();
            header("Location: /usuarios?success=1");

        } catch (Exception $e) {
          
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            header("Location: /usuarios?error=" . urlencode($e->getMessage()));
        }
    }
}

public function cambiarEstado() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        header('Allow: POST');
        exit('Método no permitido');
    }

    $cedula = $_POST['cedula'] ?? null;
    $estadoActual = $_POST['estado'] ?? null;

    if (!$cedula) {
        die("Error: Cédula no recibida"); // Evita la pantalla en blanco y asi para saber qué falla
    }

    $db = (new Database())->getConnection();
    $nuevoEstado = ($estadoActual == 1) ? 0 : 1;

    try {
        $sql = "UPDATE usuarios SET estado = ? WHERE usuario_cedula = ?";
        $stmt = $db->prepare($sql);
        $stmt->execute([$nuevoEstado, $cedula]);
        $bitacora = new \App\Models\Auditoria($db);
        $bitacora->crear(
            'EDITAR', 
            "Estado del usuario con cédula $cedula cambiado a " . ($nuevoEstado == 1 ? 'activo' : 'inactivo'),
            'USUARIOS'
        );
      
        header("Location: /usuarios"); 
        exit(); // Siempre exit después de un header Location
    } catch (Exception $e) {
        echo "Error en la base de datos: " . $e->getMessage();
        exit();
    }
}
}
