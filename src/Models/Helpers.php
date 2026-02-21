<?php
namespace App\Models;
use PDO;
use Exception;

class Helpers {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }


}

?>