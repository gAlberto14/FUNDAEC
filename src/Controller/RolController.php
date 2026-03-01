<?php

namespace App\Controller;

use App\Models\Database;
use Exception;

class RolController
{
//   public function index()
// {
//     $db = (new Database())->getConnection();

//     $listaPermisos = $db->query("SELECT * FROM permisos")->fetchAll(PDO::FETCH_ASSOC);

//     $sqlRoles = "SELECT r.rol_id, r.rol_nombre, 
//                  COALESCE(GROUP_CONCAT(rp.permiso_id SEPARATOR ','), '') as permisos_ids
//                  FROM roles r
//                  LEFT JOIN rol_permiso rp ON r.rol_id = rp.rol_id
//                  GROUP BY r.rol_id, r.rol_nombre";
    
//     $roles = $db->query($sqlRoles)->fetchAll(PDO::FETCH_ASSOC);

//     // DEBUG - borra esto después
//     echo '<pre>';
//     var_dump($roles);
//     die();
    
//     $modulo = "Administración de Seguridad";
//     $currentView = 'roles';

//     include __DIR__ . '/../View/Usuarios.php';
// }
    public function guardarRol()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $db = (new Database())->getConnection();
            $permisos_ids = $_POST['permisos'] ?? [];
            try {
                $db->beginTransaction();

                $sql = "INSERT INTO roles (rol_nombre) VALUES (?)";
                $stmt = $db->prepare($sql);
                $stmt->execute([$_POST['rol_nombre']]);
                $idRol = $db->lastInsertId();

                foreach ($permisos_ids as $permiso_id) {
                    $sqlPermiso = "INSERT INTO rol_permiso (rol_id, permiso_id) VALUES (?, ?)";
                    $stmtPermiso = $db->prepare($sqlPermiso);
                    $stmtPermiso->execute([$idRol, $permiso_id]);
                }
                $bitacora = new \App\Models\Auditoria($db);
                $bitacora->crear(
                    'CREAR', 
                    "Nuevo rol creado: {$_POST['rol_nombre']} (ID: $idRol)",
                    'ROLES'
                );
                $db->commit();
                header("Location: /usuarios?tab=roles&success=1");
            } catch (Exception $e) {
                $db->rollBack();
                header("Location: /usuarios?tab=roles&error=" . urlencode($e->getMessage()));
            }
        }
    }

    public function actualizarRol()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $db = (new Database())->getConnection();
            $rol_id = $_POST['rol_id'];
            $rol_nombre = $_POST['rol_nombre'];
            $permisos_ids = $_POST['permisos'] ?? [];

            try {
                $db->beginTransaction();

                $stmt = $db->prepare("UPDATE roles SET rol_nombre = ? WHERE rol_id = ?");
                $stmt->execute([$rol_nombre, $rol_id]);

                $db->prepare("DELETE FROM rol_permiso WHERE rol_id = ?")->execute([$rol_id]);

                $stmtPermiso = $db->prepare("INSERT INTO rol_permiso (rol_id, permiso_id) VALUES (?, ?)");
                foreach ($permisos_ids as $p_id) {
                    $stmtPermiso->execute([$rol_id, $p_id]);
                }
                $bitacora = new \App\Models\Auditoria($db);
                $bitacora->crear(
                    'EDITAR', 
                    "Rol actualizado: $rol_nombre (ID: $rol_id)",
                    'ROLES'
                );
                $db->commit();
                header("Location: /usuarios?tab=roles&update=1");
            } catch (Exception $e) {
                $db->rollBack();
                header("Location: /usuarios?tab=roles&error=" . urlencode($e->getMessage()));
            }
        }
    }
}
