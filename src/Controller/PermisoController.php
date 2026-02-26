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
                header("Location: /usuarios?tab=permisos&update=1");
            } catch (Exception $e) {
                header("Location: /usuarios?tab=permisos&error=" . urlencode($e->getMessage()));
            }
        }
    }
}
?>