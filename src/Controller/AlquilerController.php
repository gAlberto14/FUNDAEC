<?php
namespace App\Controller;

use App\Models\Database;
use PDO;

class AlquilerController
{
    public function index()
    {
        $db = (new Database())->getConnection();
        

        $currentView = 'alquileres';

        include __DIR__ . '/../View/Alquiler.php';
    }
}

?>