<?php

namespace App\Controller;

use App\Models\Database;
use App\Models\Usuario;
use App\Models\Rol;
use Exception;
class UsuarioController
{
    public function index()
    {
        $db = (new Database())->getConnection();
        $userModel = new Usuario($db);
        $rolModel = new Rol($db);

        $usuarios = $userModel->listarUsuarios();
        $roles = $rolModel->listarRoles();

        
        $currentView = 'users';

        $modulo = "Control de Usuarios";

        $roles = $db->query("SELECT * FROM roles")->fetchAll(); 
        $sedes = $db->query("SELECT * FROM sedes")->fetchAll();

        include __DIR__ . '/../View/Usuarios.php';
    }

  public function guardar() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
         $db = (new Database())->getConnection();
        
        try {

            $db->beginTransaction();

            $sqlUser = "INSERT INTO usuarios (
                            usuario_cedula, primer_nombre, segundo_nombre, 
                            primer_apellido, segundo_apellido, correo, rol, estado, sede
                        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
            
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

            $sqlCreds = "INSERT INTO credenciales_ingreso (nombre_usuario, contraseña, usuario_cedula) 
                         VALUES (?, ?, ?)";
            
            // Encriptar la contraseña
            $passwordHash = password_hash($_POST['password'], PASSWORD_BCRYPT);
            
            $stmtCreds = $db->prepare($sqlCreds);
            $stmtCreds->execute([
                $_POST['nombre_usuario'],
                $passwordHash,
                $_POST['usuario_cedula']
            ]);


            $db->commit();
            header("Location: /usuarios?success=1");

        } catch (Exception $e) {
          
            $db->rollBack();
            header("Location: /usuarios?error=" . urlencode($e->getMessage()));
        }
    }
}

public function cambiarEstado() {
   
    $cedula = $_GET['cedula'] ?? null;
    $estadoActual = $_GET['estado'] ?? null;

    if (!$cedula) {
        die("Error: Cédula no recibida"); // Evita la pantalla en blanco y asi para saber qué falla
    }

    $db = (new Database())->getConnection();
    $nuevoEstado = ($estadoActual == 1) ? 0 : 1;

    try {
        $sql = "UPDATE usuarios SET estado = ? WHERE usuario_cedula = ?";
        $stmt = $db->prepare($sql);
        $stmt->execute([$nuevoEstado, $cedula]);

      
        header("Location: /usuarios"); 
        exit(); // Siempre exit después de un header Location
    } catch (Exception $e) {
        echo "Error en la base de datos: " . $e->getMessage();
        exit();
    }
}
}
