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
            $rol_nombre = trim((string) ($_POST['rol_nombre'] ?? ''));
            $permisos_ids = $_POST['permisos'] ?? [];
            $notificaciones_ids = $_POST['notificaciones'] ?? []; // ✅ NUEVO
            
            try {
                if ($rol_nombre === '') {
                    throw new Exception('El nombre del rol es obligatorio.');
                }
                if (mb_strlen($rol_nombre) > 255) {
                    throw new Exception('El nombre del rol no puede superar 255 caracteres.');
                }

                // OPERADOR LOGISTICO es el nombre legado de OPERARIO/DIGITADOR.
                // No debe poder crearse de nuevo porque Permisos lo trata como
                // el perfil operativo y otorgaria escritura sin ser evidente.
                $protegidos = [
                    'ADMINISTRADOR', 'OPERARIO/DIGITADOR', 'AUDITOR INSTITUCIONAL',
                    'RECURSOS HUMANOS', 'OPERADOR LOGISTICO',
                ];
                if (in_array(mb_strtoupper(trim($rol_nombre), 'UTF-8'), $protegidos, true)) {
                    throw new Exception('Ya existe un rol institucional con ese nombre.');
                }

                $stmtDuplicado = $db->prepare('SELECT COUNT(*) FROM roles WHERE UPPER(TRIM(rol_nombre)) = UPPER(?)');
                $stmtDuplicado->execute([$rol_nombre]);
                if ((int) $stmtDuplicado->fetchColumn() > 0) {
                    throw new Exception('Ya existe un rol con ese nombre.');
                }

                $db->beginTransaction();

                // Insertar rol
                $sql = "INSERT INTO roles (rol_nombre) VALUES (?)";
                $stmt = $db->prepare($sql);
                $stmt->execute([$rol_nombre]);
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
                    "Nuevo rol creado: {$rol_nombre} (ID: $idRol) con " . count($permisos_ids) . " permisos y " . count($notificaciones_ids) . " tipos de notificaciones",
                    'ROLES'
                );
                
                $db->commit();
                $this->responderExito('Rol creado correctamente.', '/usuarios?tab=roles&success=1');
                
            } catch (Exception $e) {
                if ($db->inTransaction()) {
                    $db->rollBack();
                }
                $this->responderError($e->getMessage());
            }
        }
    }

    public function actualizarRol()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $db = (new Database())->getConnection();
            $rol_id = (int) ($_POST['rol_id'] ?? 0);
            $rol_nombre = trim((string) ($_POST['rol_nombre'] ?? ''));
            $permisos_ids = $_POST['permisos'] ?? [];
            $notificaciones_ids = $_POST['notificaciones'] ?? []; // ✅ NUEVO

            try {
                $db->beginTransaction();

                $stmtRolActual = $db->prepare('SELECT rol_nombre FROM roles WHERE rol_id = ?');
                $stmtRolActual->execute([$rol_id]);
                $rolActual = (string) $stmtRolActual->fetchColumn();

                if ($rolActual === '' || $rol_nombre === '') {
                    throw new Exception('El rol no existe o el nombre está vacío.');
                }

                // Los tres perfiles institucionales (y RRHH) dependen de su nombre
                // para el control de acceso central: solo se editan sus permisos.
                $protegidos = ['ADMINISTRADOR', 'OPERARIO/DIGITADOR', 'AUDITOR INSTITUCIONAL', 'RECURSOS HUMANOS'];
                $reservados = array_merge($protegidos, ['OPERADOR LOGISTICO']);
                $nombreActualNormalizado = mb_strtoupper(trim($rolActual), 'UTF-8');
                $nombreNuevoNormalizado = mb_strtoupper(trim($rol_nombre), 'UTF-8');

                if (in_array($nombreActualNormalizado, $protegidos, true)
                    && $nombreNuevoNormalizado !== $nombreActualNormalizado
                ) {
                    throw new Exception('El nombre de los roles institucionales no se puede cambiar.');
                }

                if (in_array($nombreNuevoNormalizado, $reservados, true)
                    && $nombreNuevoNormalizado !== $nombreActualNormalizado
                ) {
                    throw new Exception('Ese nombre está reservado para un perfil institucional.');
                }

                if (mb_strlen($rol_nombre) > 255) {
                    throw new Exception('El nombre del rol no puede superar 255 caracteres.');
                }

                $stmtDuplicado = $db->prepare(
                    'SELECT COUNT(*) FROM roles WHERE UPPER(TRIM(rol_nombre)) = UPPER(?) AND rol_id <> ?'
                );
                $stmtDuplicado->execute([$rol_nombre, $rol_id]);
                if ((int) $stmtDuplicado->fetchColumn() > 0) {
                    throw new Exception('Ya existe otro rol con ese nombre.');
                }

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
                $this->responderExito('Rol actualizado correctamente.', '/usuarios?tab=roles&update=1');
            } catch (Exception $e) {
                if ($db->inTransaction()) {
                    $db->rollBack();
                }
                $this->responderError($e->getMessage());
            }
        }
    }

    private function esAjax(): bool
    {
        return strtolower((string) ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '')) === 'xmlhttprequest'
            || stripos((string) ($_SERVER['HTTP_ACCEPT'] ?? ''), 'application/json') !== false;
    }

    private function responderJson(bool $success, string $message, array $extra = []): void
    {
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode(array_merge([
            'success' => $success,
            'message' => $message,
        ], $extra), JSON_UNESCAPED_UNICODE);
        exit;
    }

    private function responderExito(string $mensaje, string $redirigir): void
    {
        if ($this->esAjax()) {
            $this->responderJson(true, $mensaje, ['redirect' => $redirigir]);
        }

        header('Location: ' . $redirigir);
        exit;
    }

    private function responderError(string $mensaje): void
    {
        if ($this->esAjax()) {
            http_response_code(422);
            $this->responderJson(false, $mensaje);
        }

        header('Location: /usuarios?tab=roles&error=' . urlencode($mensaje));
        exit;
    }
}