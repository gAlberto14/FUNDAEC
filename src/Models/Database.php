<?php
namespace App\Models;

use PDO;
use PDOException;

class Database {
    // Datos del contenedor 'db' de tu docker-compose.yml
    private $host = "db"; 
    private $db_name = "inventario_db";
    private $username = "root";
    private $password = "root123"; // La que pusiste en tu YAML
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name, 
                $this->username, 
                $this->password,
                [PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"]
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $exception) {
            echo "Error de conexión: " . $exception->getMessage();
        }
        return $this->conn;
    }
}