<?php
namespace App\Controller;

use App\Models\Auth;
use App\Models\Database;
use App\Models\Usuario;
use App\Models\Configuracion;

class AuthController {
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $database = new Database();
            $db = $database->getConnection();
            $authModel = new Auth($db);

        $config = Configuracion::getInstance($db);

            $identifier = $_POST['email'] ?? ''; 
            $password   = $_POST['password'] ?? '';
            $verified   = $_POST['is_verified'] ?? '0';
             $intentosMaximos = $config->obtener('login_intentos_maximos', 3);
        
        // Verificar intentos fallidos
        if (!isset($_SESSION['intentos_login'])) {
            $_SESSION['intentos_login'] = 0;
        }
        
        if ($_SESSION['intentos_login'] >= $intentosMaximos) {
            header("Location: /?error=bloqueado");
            exit;
        }

            $user = $authModel->login($identifier, $password);

            if ($verified === '1' && $user) {
                session_regenerate_id(true);
                $_SESSION['intentos_login'] = 0;
                $_SESSION['user_id'] = $user['usuario_cedula'];
                $_SESSION['user_name'] = $user['primer_nombre'];
                $_SESSION['user_role_id'] = isset($user['rol']) ? (int) $user['rol'] : 0;
                $_SESSION['user_role'] = mb_strtoupper(trim((string) ($user['rol_nombre'] ?? '')), 'UTF-8');
                $rolVista = mb_convert_case(mb_strtolower((string) ($_SESSION['user_role'] ?? ''), 'UTF-8'), MB_CASE_TITLE, 'UTF-8');
                $_SESSION['user_role_view'] = str_replace(' Y ', ' y ', $rolVista);
                
                header("Location: /");
                exit;
            } else {
                 $_SESSION['intentos_login']++;
            $intentosRestantes = $intentosMaximos - $_SESSION['intentos_login'];
            
            if ($intentosRestantes > 0) {
                header("Location: /?error=credenciales&intentos={$intentosRestantes}");
            } else {
                header("Location: /?error=bloqueado");
            }
                exit;
            }
        }
    }
}
