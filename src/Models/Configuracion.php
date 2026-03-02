<?php
namespace App\Models;

use PDO;

class Configuracion
{
    private static $instance = null;
    private $conn;
    private $cache = [];

    private function __construct($db)
    {
        $this->conn = $db;
        $this->cargarTodasLasConfiguraciones();
    }

    public static function getInstance($db)
    {
        if (self::$instance === null) {
            self::$instance = new self($db);
        }
        return self::$instance;
    }

    private function cargarTodasLasConfiguraciones()
    {
        $sql = "SELECT clave, valor, tipo FROM configuracion";
        $stmt = $this->conn->query($sql);
        $configs = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($configs as $config) {
            $this->cache[$config['clave']] = $this->convertirTipo($config['valor'], $config['tipo']);
        }
    }

    private function convertirTipo($valor, $tipo)
    {
        switch ($tipo) {
            case 'numero':
                return (int)$valor;
            case 'booleano':
                return (bool)$valor;
            case 'texto':
            case 'email':
            default:
                return $valor;
        }
    }

    public function obtener($clave, $valorPorDefecto = null)
    {
        return $this->cache[$clave] ?? $valorPorDefecto;
    }

    public function obtenerPorCategoria($categoria)
    {
        $sql = "SELECT clave, valor, tipo, descripcion FROM configuracion WHERE categoria = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$categoria]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function actualizar($clave, $valor, $usuarioId = null)
    {
        try {
            $sql = "UPDATE configuracion 
                    SET valor = ?, modificado_por = ?, ultima_modificacion = NOW() 
                    WHERE clave = ?";
            
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$valor, $usuarioId, $clave]);

            // Actualizar cache
            $this->recargarCache();

            return true;
        } catch (\Exception $e) {
            error_log("Error al actualizar configuración: " . $e->getMessage());
            return false;
        }
    }

    public function actualizarMultiples($configs, $usuarioId = null)
    {
        try {
            $this->conn->beginTransaction();

            foreach ($configs as $clave => $valor) {
                $this->actualizar($clave, $valor, $usuarioId);
            }

            $this->conn->commit();
            return true;
        } catch (\Exception $e) {
            $this->conn->rollBack();
            error_log("Error al actualizar múltiples configuraciones: " . $e->getMessage());
            return false;
        }
    }

    private function recargarCache()
    {
        $this->cache = [];
        $this->cargarTodasLasConfiguraciones();
    }

    // Métodos de conveniencia
    public function getDuracionMaximaPrestamo()
    {
        return $this->obtener('prestamo_dias_maximo', 15);
    }

    public function getAlertaVencimientoHoras()
    {
        return $this->obtener('prestamo_alerta_horas', 24);
    }

    public function getUmbralStockCritico()
    {
        return $this->obtener('stock_umbral_critico', 3);
    }

    public function getExpiracionSesionMinutos()
    {
        return $this->obtener('sesion_expiracion_minutos', 60);
    }

    public function getRazonSocial()
    {
        return $this->obtener('empresa_razon_social', 'Sin configurar');
    }
}