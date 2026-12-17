<?php
namespace App\Controller;

use App\Models\Database;
use Exception;

class PermisoController
{
    public function guardarPermiso()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }

        $db = (new Database())->getConnection();

        try {
            $nombre = trim((string) ($_POST['nombre_permiso'] ?? ''));
            if ($nombre === '') {
                throw new Exception('El nombre del permiso es obligatorio.');
            }

            $sql = "INSERT INTO permisos (nombre_permiso) VALUES (?)";
            $stmt = $db->prepare($sql);
            $stmt->execute([$nombre]);

            $bitacora = new \App\Models\Auditoria($db);
            $bitacora->crear(
                'CREAR',
                "Nuevo permiso creado: {$nombre}",
                'PERMISOS'
            );

            $this->responderExito('Permiso creado correctamente.', '/usuarios?tab=permisos&success=1');
        } catch (Exception $e) {
            $this->responderError($e->getMessage());
        }
    }

    public function actualizarPermiso()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }

        $db = (new Database())->getConnection();
        $permiso_id = (int) ($_POST['permiso_id'] ?? 0);
        $nombre_permiso = trim((string) ($_POST['nombre_permiso'] ?? ''));

        try {
            if ($permiso_id <= 0 || $nombre_permiso === '') {
                throw new Exception('Datos del permiso invalidos.');
            }

            $stmt = $db->prepare("UPDATE permisos SET nombre_permiso = ? WHERE id = ?");
            $stmt->execute([$nombre_permiso, $permiso_id]);

            $bitacora = new \App\Models\Auditoria($db);
            $bitacora->crear(
                'EDITAR',
                "Cambio de nombre del permiso: $nombre_permiso (ID: $permiso_id)",
                'PERMISOS'
            );

            $this->responderExito('Permiso actualizado correctamente.', '/usuarios?tab=permisos&update=1');
        } catch (Exception $e) {
            $this->responderError($e->getMessage());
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

        header('Location: /usuarios?tab=permisos&error=' . urlencode($mensaje));
        exit;
    }
}
