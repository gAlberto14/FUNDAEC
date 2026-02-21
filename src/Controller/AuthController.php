<?php
namespace App\Controller;

use App\Models\Auth;
use App\Models\Database;
use App\Models\Usuario;

class AuthController {
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $database = new Database();
            $db = $database->getConnection();
            $authModel = new Auth($db);

            $identifier = $_POST['email'] ?? ''; 
            $password   = $_POST['password'] ?? '';
            $verified   = $_POST['is_verified'] ?? '0';


            $user = $authModel->login($identifier, $password);

            if ($verified === '1' && $user) {
   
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