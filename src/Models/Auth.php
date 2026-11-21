<?php
namespace App\Models;
use PDO;

class Auth {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

  public function login($identifier, $password) {
   
    $query = "SELECT c.contrasenia, u.primer_nombre, u.usuario_cedula, u.rol, r.rol_nombre
              FROM credenciales_ingreso c
              JOIN usuarios u ON c.usuario_cedula = u.usuario_cedula
              LEFT JOIN roles r ON u.rol = r.rol_id
              WHERE c.nombre_usuario = :usuario OR u.correo = :correo
              LIMIT 1";
    
    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(":usuario", $identifier);
    $stmt->bindParam(":correo", $identifier);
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
