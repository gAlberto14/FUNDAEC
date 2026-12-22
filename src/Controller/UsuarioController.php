<?php

namespace App\Controller;

use App\Models\Auditoria;
use App\Models\Database;
use App\Models\Usuario;
use App\Security\Password;
use App\Security\Permisos;
use Exception;
use PDO;
use PDOException;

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

        $roles = $db->query($sqlRoles)->fetchAll();
        $sedes = $db->query("SELECT * FROM sedes")->fetchAll();
        $listaPermisos = $db->query(
            "SELECT * FROM permisos
             WHERE activo = 1 AND clave IS NOT NULL AND clave <> ''
             ORDER BY orden, id"
        )->fetchAll(PDO::FETCH_ASSOC);
        $modulosPermisos = [];
        $permisosPorId = [];
        foreach ($listaPermisos as $permiso) {
            $modulo = trim((string) ($permiso['modulo'] ?? '')) ?: 'General';
            $modulosPermisos[$modulo][] = $permiso;
            $permisosPorId[(int) $permiso['id']] = $permiso;
        }
        $tiposNotificaciones = $db->query("SELECT * FROM tipo_notificacion ORDER BY id")->fetchAll();

        $puedeVerUsuarios = Permisos::puede('usuarios.ver');
        $puedeGestionarUsuarios = Permisos::puede('usuarios.gestionar');
        $puedeGestionarRoles = Permisos::puede('roles.gestionar');

        if (!$puedeVerUsuarios && !$puedeGestionarRoles) {
            http_response_code(403);
            header('Location: /');
            exit;
        }

        $tabSolicitada = (string) ($_GET['tab'] ?? '');
        if (!in_array($tabSolicitada, ['users', 'roles', 'permisos'], true)) {
            $tabSolicitada = $puedeVerUsuarios ? 'users' : 'roles';
        }
        if ($tabSolicitada === 'users' && !$puedeVerUsuarios) {
            $tabSolicitada = 'roles';
        }
        if (in_array($tabSolicitada, ['roles', 'permisos'], true) && !$puedeGestionarRoles) {
            $tabSolicitada = 'users';
        }
        $activeTab = $tabSolicitada;

        include __DIR__ . '/../View/Usuarios.php';
    }

    public function guardar()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            header('Allow: POST');
            exit('Método no permitido');
        }

        $db = (new Database())->getConnection();
        $userModel = new Usuario($db);

        try {
            $datos = $this->datosDesdePost();
            $this->validarDatos($datos, $userModel, true, $db);

            $db->beginTransaction();

            $sqlUser = "INSERT INTO usuarios (
                            usuario_cedula, primer_nombre, segundo_nombre,
                            primer_apellido, segundo_apellido, correo, rol, estado, sede, fecha_vinculacion
                        ) VALUES (?, ?, ?, ?, ?, ?, ?, 1, ?, NOW())";

            $stmtUser = $db->prepare($sqlUser);
            $stmtUser->execute([
                $datos['cedula'],
                $datos['primer_nombre'],
                $datos['segundo_nombre'] ?: null,
                $datos['primer_apellido'],
                $datos['segundo_apellido'] ?: null,
                $datos['correo'],
                $datos['rol'],
                $datos['sede'],
            ]);

            $sqlCreds = "INSERT INTO credenciales_ingreso (nombre_usuario, contrasenia, usuario_cedula)
                         VALUES (?, ?, ?)";

            $stmtCreds = $db->prepare($sqlCreds);
            $stmtCreds->execute([
                $datos['nombre_usuario'],
                password_hash($datos['password'], PASSWORD_BCRYPT),
                $datos['cedula'],
            ]);

            (new Auditoria($db))->crear(
                'CREAR',
                mb_substr(
                    "Nuevo usuario creado: {$datos['primer_nombre']} {$datos['primer_apellido']} (Cédula: {$datos['cedula']})",
                    0,
                    255
                ),
                'USUARIOS'
            );

            $db->commit();
            $this->respuestaExito('Usuario creado correctamente.', '/usuarios?success=1');
        } catch (PDOException $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }

            $mensaje = ((int) ($e->errorInfo[1] ?? 0) === 1062)
                ? 'Ya existe un usuario con la misma cédula, correo o nombre de usuario.'
                : 'No fue posible guardar el usuario.';

            $this->respuestaError($mensaje);
        } catch (Exception $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }

            $this->respuestaError($e->getMessage());
        }
    }

    public function actualizar()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            header('Allow: POST');
            exit('Método no permitido');
        }

        $db = (new Database())->getConnection();
        $userModel = new Usuario($db);

        try {
            $datos = $this->datosDesdePost();
            $usuarioActual = $userModel->obtenerPorCedula($datos['cedula']);

            if (!$usuarioActual) {
                throw new Exception('El usuario que intenta actualizar no existe.');
            }

            $this->validarDatos($datos, $userModel, false, $db);

            $stmtRol = $db->prepare('SELECT rol_nombre FROM roles WHERE rol_id = ?');
            $stmtRol->execute([$datos['rol']]);
            $rolNuevoNombre = (string) $stmtRol->fetchColumn();

            $rolActual = Permisos::normalizarRol((string) ($usuarioActual['rol_nombre'] ?? ''));
            $rolNuevo = Permisos::normalizarRol($rolNuevoNombre);

            if ($rolActual === Permisos::ADMIN
                && (int) $usuarioActual['estado'] === 1
                && $rolNuevo !== Permisos::ADMIN
                && $userModel->contarAdministradoresActivos($datos['cedula']) === 0
            ) {
                throw new Exception('No se puede quitar el rol de administrador al último administrador activo.');
            }

            $db->beginTransaction();

            $userModel->actualizarUsuario($datos);

            (new Auditoria($db))->crear(
                'EDITAR',
                mb_substr(
                    "Usuario actualizado: {$datos['primer_nombre']} {$datos['primer_apellido']} (Cédula: {$datos['cedula']})",
                    0,
                    255
                ),
                'USUARIOS'
            );

            $db->commit();
            $this->respuestaExito('Usuario actualizado correctamente.', '/usuarios?update=1');
        } catch (PDOException $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }

            $mensaje = ((int) ($e->errorInfo[1] ?? 0) === 1062)
                ? 'Ya existe un usuario con el mismo correo o nombre de usuario.'
                : 'No fue posible actualizar el usuario.';

            $this->respuestaError($mensaje);
        } catch (Exception $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }

            $this->respuestaError($e->getMessage());
        }
    }

    public function cambiarEstado()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            header('Allow: POST');
            exit('Método no permitido');
        }

        $cedula = (int) ($_POST['cedula'] ?? 0);
        $estadoActual = (int) ($_POST['estado'] ?? -1);

        if ($cedula <= 0 || !in_array($estadoActual, [0, 1], true)) {
            header('Location: /usuarios?error=' . urlencode('Datos de usuario inválidos.'));
            exit;
        }

        $db = (new Database())->getConnection();
        $userModel = new Usuario($db);

        try {
            $usuario = $userModel->obtenerPorCedula($cedula);

            if (!$usuario) {
                throw new Exception('El usuario no existe.');
            }

            if ($estadoActual === 1
                && Permisos::normalizarRol((string) ($usuario['rol_nombre'] ?? '')) === Permisos::ADMIN
                && $userModel->contarAdministradoresActivos($cedula) === 0
            ) {
                throw new Exception('No se puede desactivar al último administrador activo.');
            }

            $nuevoEstado = $estadoActual === 1 ? 0 : 1;

            $db->prepare('UPDATE usuarios SET estado = ? WHERE usuario_cedula = ?')
                ->execute([$nuevoEstado, $cedula]);

            (new Auditoria($db))->crear(
                'EDITAR',
                mb_substr(
                    "Estado del usuario con cédula {$cedula} cambiado a " . ($nuevoEstado === 1 ? 'activo' : 'inactivo'),
                    0,
                    255
                ),
                'USUARIOS'
            );

            header('Location: /usuarios?estado=' . $nuevoEstado);
            exit;
        } catch (PDOException $e) {
            error_log('[USUARIOS] ' . $e->getMessage());
            header('Location: /usuarios?error=' . urlencode('No fue posible cambiar el estado del usuario.'));
            exit;
        } catch (Exception $e) {
            header('Location: /usuarios?error=' . urlencode($e->getMessage()));
            exit;
        }
    }

    private function esAjax(): bool
    {
        return strtolower((string) ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '')) === 'xmlhttprequest'
            || stripos((string) ($_SERVER['HTTP_ACCEPT'] ?? ''), 'application/json') !== false;
    }

    private function respuestaExito(string $mensaje, string $redirigir): void
    {
        if ($this->esAjax()) {
            $this->responderJson(true, $mensaje, ['redirect' => $redirigir]);
        }

        header('Location: ' . $redirigir);
        exit;
    }

    private function respuestaError(string $mensaje): void
    {
        if ($this->esAjax()) {
            http_response_code(422);
            $this->responderJson(false, $mensaje);
        }

        header('Location: /usuarios?error=' . urlencode($mensaje));
        exit;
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

    /**
     * @return array{
     *   cedula:int, primer_nombre:string, segundo_nombre:string,
     *   primer_apellido:string, segundo_apellido:string, correo:string,
     *   rol:int, sede:int, nombre_usuario:string, password:string
     * }
     */
    private function datosDesdePost(): array
    {
        return [
            'cedula' => (int) ($_POST['usuario_cedula'] ?? 0),
            'primer_nombre' => trim((string) ($_POST['primer_nombre'] ?? '')),
            'segundo_nombre' => trim((string) ($_POST['segundo_nombre'] ?? '')),
            'primer_apellido' => trim((string) ($_POST['primer_apellido'] ?? '')),
            'segundo_apellido' => trim((string) ($_POST['segundo_apellido'] ?? '')),
            'correo' => trim((string) ($_POST['correo'] ?? '')),
            'rol' => (int) ($_POST['rol'] ?? 0),
            'sede' => (int) ($_POST['sede'] ?? 0),
            'nombre_usuario' => trim((string) ($_POST['nombre_usuario'] ?? '')),
            'password' => (string) ($_POST['password'] ?? ''),
        ];
    }

    private function validarDatos(array $datos, Usuario $userModel, bool $crear, PDO $db): void
    {
        if ($datos['cedula'] <= 0) {
            throw new Exception('La cédula es obligatoria.');
        }
        if ($datos['primer_nombre'] === '' || $datos['primer_apellido'] === '') {
            throw new Exception('El primer nombre y el primer apellido son obligatorios.');
        }
        if (mb_strlen($datos['primer_nombre']) > 100
            || mb_strlen($datos['segundo_nombre']) > 100
            || mb_strlen($datos['primer_apellido']) > 100
            || mb_strlen($datos['segundo_apellido']) > 100
        ) {
            throw new Exception('Los nombres y apellidos no pueden superar 100 caracteres.');
        }
        if ($datos['correo'] === '' || !filter_var($datos['correo'], FILTER_VALIDATE_EMAIL)) {
            throw new Exception('El correo electrónico no es válido.');
        }
        if (mb_strlen($datos['correo']) > 250) {
            throw new Exception('El correo electrónico no puede superar 250 caracteres.');
        }
        if ($datos['nombre_usuario'] === '') {
            throw new Exception('El nombre de usuario es obligatorio.');
        }
        if (mb_strlen($datos['nombre_usuario']) > 100) {
            throw new Exception('El nombre de usuario no puede superar 100 caracteres.');
        }
        if ($datos['rol'] <= 0) {
            throw new Exception('Debe seleccionar un rol.');
        }
        if ($datos['sede'] <= 0) {
            throw new Exception('Debe seleccionar una sede.');
        }

        if ($crear) {
            if (!Password::esValida($datos['password'])) {
                throw new Exception(Password::mensaje());
            }
            if ($userModel->existeCedula($datos['cedula'])) {
                throw new Exception('Ya existe un usuario con esa cédula.');
            }
        } elseif ($datos['password'] !== '' && !Password::esValida($datos['password'])) {
            throw new Exception(Password::mensaje());
        }

        $stmtRol = $db->prepare('SELECT COUNT(*) FROM roles WHERE rol_id = ?');
        $stmtRol->execute([$datos['rol']]);
        if ((int) $stmtRol->fetchColumn() === 0) {
            throw new Exception('El rol seleccionado no existe.');
        }

        $stmtSede = $db->prepare('SELECT COUNT(*) FROM sedes WHERE id = ?');
        $stmtSede->execute([$datos['sede']]);
        if ((int) $stmtSede->fetchColumn() === 0) {
            throw new Exception('La sede seleccionada no existe.');
        }

        if ($userModel->existeCorreo($datos['correo'], $crear ? null : $datos['cedula'])) {
            throw new Exception('Ya existe un usuario con ese correo electrónico.');
        }
        if ($userModel->existeNombreUsuario($datos['nombre_usuario'], $crear ? null : $datos['cedula'])) {
            throw new Exception('Ya existe un usuario con ese nombre de usuario.');
        }
    }
}
