<?php
namespace App\Controller;

use App\Models\Database;
use Exception;

class PermisoController
{
    public function guardarPermiso()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $db = (new Database())->getConnection();
            try {
                $sql = "INSERT INTO permisos (nombre_permiso) VALUES (?)";
                $stmt = $db->prepare($sql);
                $stmt->execute([$_POST['nombre_permiso']]);
                
                $bitacora = new \App\Models\Auditoria($db);
                $bitacora->crear(
                    'CREAR', 
                    "Nuevo permiso creado: {$_POST['nombre_permiso']}",
                    'PERMISOS'
                );
                header("Location: /usuarios?tab=permisos&success=1");
            } catch (Exception $e) {
                header("Location: /usuarios?tab=permisos&error=" . urlencode($e->getMessage()));
            }
        }
    }

    public function actualizarPermiso()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $db = (new Database())->getConnection();
            $permiso_id = $_POST['permiso_id'];
            $nombre_permiso = $_POST['nombre_permiso'];

            try {
                $stmt = $db->prepare("UPDATE permisos SET nombre_permiso = ? WHERE id = ?");
                $stmt->execute([$nombre_permiso, $permiso_id]);
                $bitacora = new \App\Models\Auditoria($db);
                $bitacora->crear(
                    'EDITAR', 
                    "Cambio de nombre del permiso: $nombre_permiso (ID: $permiso_id)",
                    'PERMISOS'
                );
                header("Location: /usuarios?tab=permisos&update=1");
            } catch (Exception $e) {
                header("Location: /usuarios?tab=permisos&error=" . urlencode($e->getMessage()));
            }
        }
    }
}
?>