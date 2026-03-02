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
                $_SESSION['intentos_login'] = 0;
                $_SESSION['user_id'] = $user['usuario_cedula'];
                $_SESSION['user_name'] = $user['primer_nombre'];
                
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