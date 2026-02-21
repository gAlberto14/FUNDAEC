<?php

namespace App\Controller;

use App\Models\Database;
use App\Models\Helpers;
use Exception;

class HelpersController {
   public function modalRoles(){

    $db = (new Database())->getConnection();

    $listaPermisos = $db->query("SELECT * FROM permisos")->fetchAll();

    include __DIR__ . '/../View/Modals/ModalRol.php';
   }

   public function modalUsuarios(){

    $db = (new Database())->getConnection();

     $roles = $db->query("SELECT * FROM roles")->fetchAll();
     $sedes = $db->query("SELECT * FROM sedes")->fetchAll();


    include __DIR__ . '/../View/Modals/ModalUsuarios.php';
   }
}
?>