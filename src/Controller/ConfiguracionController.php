<?php
namespace App\Controller;

use App\Models\Database;
use App\Models\Configuracion;
use PDO;

class ConfiguracionController
{
    public function index()
    {
        $db = (new Database())->getConnection();
        $config = Configuracion::getInstance($db);

        $tab = $_GET['tab'] ?? 'empresa';

        // Obtener configuraciones por categoría
        $configuraciones = [];
        switch ($tab) {
            case 'empresa':
                $configuraciones = $config->obtenerPorCategoria('empresa');
                break;
            case 'sistema':
                $configuraciones = $config->obtenerPorCategoria('sistema');
                break;
            case 'seguridad':
                $configuraciones = $config->obtenerPorCategoria('seguridad');
                break;
            case 'integracion':
                $configuraciones = $config->obtenerPorCategoria('integracion');
                break;
        }

        // Convertir array a formato key => value para fácil acceso en la vista
        $configArray = [];
        foreach ($configuraciones as $conf) {
            $configArray[$conf['clave']] = [
                'valor' => $conf['valor'],
                'tipo' => $conf['tipo'],
                'descripcion' => $conf['descripcion']
            ];
        }

        $currentView = 'configuracion';

        include __DIR__ . '/../View/Configuracion.php';
    }

    public function guardar()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }
            $db = (new Database())->getConnection();
            $config = Configuracion::getInstance($db);

            try {
                $usuarioId = $_SESSION['user_id'] ?? null;
                
                // Remover campos que no son configuraciones
                unset($_POST['tab']);
                
                // Actualizar todas las configuraciones enviadas
                $config->actualizarMultiples($_POST, $usuarioId);

                $tab = $_GET['tab'] ?? 'empresa';
                header("Location: /configuracion?tab={$tab}&success=1");
                exit;

            } catch (\Exception $e) {
                $tab = $_GET['tab'] ?? 'empresa';
                header("Location: /configuracion?tab={$tab}&error=" . urlencode($e->getMessage()));
                exit;
            }
        }
    }
}