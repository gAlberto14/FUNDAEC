<?php
namespace App\Models;
use PDO;
use Exception;

class Usuario {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function listarUsuarios() {
        $query = "SELECT u.*, r.rol_nombre, s.nombre as sede_nombre
                  FROM usuarios u 
                  LEFT JOIN roles r ON u.rol = r.rol_id
                   LEFT JOIN sedes s ON u.sede = s.id
                  ORDER BY u.usuario_cedula DESC";
        return $this->conn->query($query)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function crearUsuario($datos) {
    try {
        $this->conn->beginTransaction();

      
        $sqlUser = "INSERT INTO usuarios (usuario_cedula, primer_nombre, segundo_nombre, primer_apellido, segundo_apellido, correo, rol, estado, sede, fecha_vinculacion) 
                    VALUES (:cedula, :p_nombre, :s_nombre, :p_apellido, :s_apellido, :correo, :rol, :estado, :sede, NOW())";
        
        $stmtUser = $this->conn->prepare($sqlUser);
        $stmtUser->execute([
            ':cedula'    => $datos['cedula'],
            ':p_nombre'  => $datos['primer_nombre'],
            ':s_nombre'  => $datos['segundo_nombre'] ?? null,
            ':p_apellido' => $datos['primer_apellido'],
            ':s_apellido' => $datos['segundo_apellido'] ?? null,
            ':correo'    => $datos['correo'],
            ':rol'       => $datos['rol'],
            ':estado'    => 1,
            ':sede'      => $datos['sede']
        ]);

        
        $sqlCreds = "INSERT INTO credenciales_ingreso (nombre_usuario, contrasenia, usuario_cedula) 
                     VALUES (:username, :pass, :cedula)";
        
        $stmtCreds = $this->conn->prepare($sqlCreds);
        $passwordHash = password_hash($datos['password'], PASSWORD_BCRYPT);
        
        $stmtCreds->execute([
            ':username' => $datos['correo'],
            ':pass'     => $passwordHash,
            ':cedula'   => $datos['cedula']
        ]);
        $bitacora = new \App\Models\Auditoria($this->conn);
        $bitacora->crear(
            'EDITAR', 
            "Nuevo usuario creado: {$datos['primer_nombre']} {$datos['primer_apellido']} (Cédula: {$datos['cedula']})",
            'USUARIOS'
        );

        $this->conn->commit();
        return true;
    } catch (Exception $e) {
        $this->conn->rollBack();
        return false;
    }
}
}
