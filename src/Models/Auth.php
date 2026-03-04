<?php
namespace App\Models;
use PDO;

class Auth {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

  public function login($identifier, $password) {
   
    $query = "SELECT c.contrasenia, u.primer_nombre, u.usuario_cedula 
              FROM credenciales_ingreso c
              JOIN usuarios u ON c.usuario_cedula = u.usuario_cedula
              WHERE c.nombre_usuario = :id OR u.correo = :id 
              LIMIT 1";
    
    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(":id", $identifier);
    $stmt->execute();

    if ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        if (password_verify($password, $row['contrasenia'])) {
            return $row;
        }
    }
    return false;
}
}

?>