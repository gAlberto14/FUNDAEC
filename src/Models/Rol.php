<?php
namespace App\Models;
use PDO;


class Rol {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function listarRoles() {
        $query = "SELECT * FROM roles";
        return $this->conn->query($query)->fetchAll(PDO::FETCH_ASSOC);
    }

    
}


?>