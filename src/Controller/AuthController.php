<?php
namespace App\Controller;

use App\Models\Database;
use App\Models\Usuario;

class AuthController {
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $database = new Database();
            $db = $database->getConnection();
            $usuarioModel = new Usuario($db);

            $identifier = $_POST['email'] ?? ''; 
            $password   = $_POST['password'] ?? '';
            $verified   = $_POST['is_verified'] ?? '0';


            $user = $usuarioModel->login($identifier, $password);

            if ($user) {
   
                $_SESSION['user_id'] = $user['usuario_cedula'];
                $_SESSION['user_name'] = $user['primer_nombre'];
                
                header("Location: /");
                exit;
            } else {

                header("Location: /?error=auth");
                exit;
            }
        }
    }
}