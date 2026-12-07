<?php

namespace App\Controller;

use App\Models\Database;
use Exception;
use PDO;

class RolController
{
    public function guardarRol()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $db = (new Database())->getConnection();
            $permisos_ids = $_POST['permisos'] ?? [];
            $notificaciones_ids = $_POST['notificaciones'] ?? []; // ✅ NUEVO
            
            try {
                $db->beginTransaction();

                // Insertar rol
                $sql = "INSERT INTO roles (rol_nombre) VALUES (?)";
                $stmt = $db->prepare($sql);
                $stmt->execute([$_POST['rol_nombre']]);
                $idRol = $db->lastInsertId();

                // Insertar permisos
                if (!empty($permisos_ids)) {
                    $sqlPermiso = "INSERT INTO rol_permiso (rol_id, permiso_id) VALUES (?, ?)";
                    $stmtPermiso = $db->prepare($sqlPermiso);
                    foreach ($permisos_ids as $permiso_id) {
                        $stmtPermiso->execute([$idRol, $permiso_id]);
                    }
                }

                // ✅ NUEVO: Insertar tipos de notificaciones
                if (!empty($notificaciones_ids)) {
                    $sqlNotif = "INSERT INTO rol_notificacion (rol_id, tipo_notificacion_id) VALUES (?, ?)";
                    $stmtNotif = $db->prepare($sqlNotif);
                    foreach ($notificaciones_ids as $tipo_id) {
                        $stmtNotif->execute([$idRol, $tipo_id]);
                    }
                }

                $bitacora = new \App\Models\Auditoria($db);
                $bitacora->crear(
                    'CREAR', 
                    "Nuevo rol creado: {$_POST['rol_nombre']} (ID: $idRol) con " . count($permisos_ids) . " permisos y " . count($notificaciones_ids) . " tipos de notificaciones",
                    'ROLES'
                );
                
                $db->commit();
                header("Location: /usuarios?tab=roles&success=1");
                exit;
                
            } catch (Exception $e) {
                $db->rollBack();
                header("Location: /usuarios?tab=roles&error=" . urlencode($e->getMessage()));
                exit;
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
            $notificaciones_ids = $_POST['notificaciones'] ?? []; // ✅ NUEVO

            try {
                $db->beginTransaction();

                // Actualizar nombre del rol
                $stmt = $db->prepare("UPDATE roles SET rol_nombre = ? WHERE rol_id = ?");
                $stmt->execute([$rol_nombre, $rol_id]);

                // Eliminar permisos antiguos
                $db->prepare("DELETE FROM rol_permiso WHERE rol_id = ?")->execute([$rol_id]);

                // Insertar nuevos permisos
                if (!empty($permisos_ids)) {
                    $stmtPermiso = $db->prepare("INSERT INTO rol_permiso (rol_id, permiso_id) VALUES (?, ?)");
                    foreach ($permisos_ids as $p_id) {
                        $stmtPermiso->execute([$rol_id, $p_id]);
                    }
                }

                
                if (isset($_POST['notificaciones_presentes'])) {
                    $db->prepare("DELETE FROM rol_notificacion WHERE rol_id = ?")->execute([$rol_id]);
                    if (!empty($notificaciones_ids)) {
                        $stmtNotif = $db->prepare("INSERT INTO rol_notificacion (rol_id, tipo_notificacion_id) VALUES (?, ?)");
                        foreach ($notificaciones_ids as $tipo_id) {
                            $stmtNotif->execute([$rol_id, $tipo_id]);
                        }
                    }
                }

                $bitacora = new \App\Models\Auditoria($db);
                $bitacora->crear(
                    'EDITAR', 
                    "Rol actualizado: $rol_nombre (ID: $rol_id) con " . count($permisos_ids) . " permisos y " . count($notificaciones_ids) . " tipos de notificaciones",
                    'ROLES'
                );
                
                $db->commit();
                header("Location: /usuarios?tab=roles&update=1");
                exit;
                
            } catch (Exception $e) {
                $db->rollBack();
                header("Location: /usuarios?tab=roles&error=" . urlencode($e->getMessage()));
                exit;
            }
        }
    }
}