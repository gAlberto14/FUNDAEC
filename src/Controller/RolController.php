<?php
namespace App\Controller;

use App\Models\Database;
use Exception;

class RolController {
    public function index() {
        $db = (new Database())->getConnection();
        
        $roles = $db->query("SELECT * FROM roles")->fetchAll();
        $modulo = "Administración de Seguridad";
        $currentView = 'roles';

        include __DIR__ . '/../View/Usuarios.php';
    }

    public function guardarRol() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $db = (new Database())->getConnection();
            try {
                $db->beginTransaction();
                
                $sql = "INSERT INTO roles (nombre_rol, descripcion) VALUES (?, ?)";
                $stmt = $db->prepare($sql);
                $stmt->execute([$_POST['nombre_rol'], $_POST['descripcion']]);
                
                $db->commit();
                header("Location: /usuarios?tab=roles&success=1");
            } catch (Exception $e) {
                $db->rollBack();
                header("Location: /usuarios?tab=roles&error=" . urlencode($e->getMessage()));
            }
        }
    }
}