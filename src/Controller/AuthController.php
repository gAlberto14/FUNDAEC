<?php
namespace App\Controller;

use App\Models\Auth;
use App\Models\Database;
use App\Models\Configuracion;
use Throwable;

class AuthController
{
    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /');
            exit;
        }

        if ((string) ($_POST['acepto_habeas_data'] ?? '0') !== '1') {
            header('Location: /?error=habeas');
            exit;
        }

        $identifier = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $verified = (string) ($_POST['is_verified'] ?? '0');

        if ($identifier === '' || $password === '' || $verified !== '1') {
            header('Location: /?error=credenciales');
            exit;
        }

        try {
            $database = new Database();
            $db = $database->getConnection();
            $authModel = new Auth($db);
            $config = Configuracion::getInstance($db);

            $intentosMaximos = max(1, (int) $config->obtener('login_intentos_maximos', 4));
            $bloqueoMinutos = max(1, (int) $config->obtener('login_bloqueo_minutos', 15));
            $claveIntento = $authModel->claveIntento($identifier);

            $bloqueo = $authModel->estadoBloqueo($claveIntento);
            if ($bloqueo['bloqueado']) {
                header('Location: /?error=bloqueado&minutos=' . (int) $bloqueo['minutos_restantes']);
                exit;
            }

            $user = $authModel->login($identifier, $password);

            if ($user) {
                $authModel->limpiarIntentos($claveIntento);

                $sessionTimeout = max(5, (int) $config->obtener('sesion_expiracion_minutos', 60));

                session_regenerate_id(true);
                $_SESSION = [];
                $_SESSION['user_id'] = $user['usuario_cedula'];
                $_SESSION['user_name'] = $user['primer_nombre'];
                $_SESSION['user_role_id'] = isset($user['rol']) ? (int) $user['rol'] : 0;
                $_SESSION['user_role'] = mb_strtoupper(trim((string) ($user['rol_nombre'] ?? '')), 'UTF-8');
                $rolVista = mb_convert_case(
                    mb_strtolower((string) ($_SESSION['user_role'] ?? ''), 'UTF-8'),
                    MB_CASE_TITLE,
                    'UTF-8'
                );
                $_SESSION['user_role_view'] = str_replace(' Y ', ' y ', $rolVista);
                $_SESSION['last_activity'] = time();
                $_SESSION['session_timeout_minutes'] = $sessionTimeout;

                (new \App\Models\Auditoria($db))->crear(
                    'INGRESAR',
                    'Inicio de sesión en el sistema',
                    'SEGURIDAD'
                );

                \App\Security\Csrf::rotate();

                header('Location: /');
                exit;
            }

            $resultado = $authModel->registrarIntentoFallido(
                $claveIntento,
                $intentosMaximos,
                $bloqueoMinutos,
                $_SERVER['REMOTE_ADDR'] ?? null
            );

            if ($resultado['bloqueado']) {
                header('Location: /?error=bloqueado&minutos=' . (int) $resultado['minutos_restantes']);
            } else {
                header('Location: /?error=credenciales&intentos=' . (int) $resultado['intentos_restantes']);
            }
            exit;
        } catch (Throwable $e) {
            error_log('[LOGIN] ' . $e->getMessage());
            header('Location: /?error=credenciales');
            exit;
        }
    }
}
