<?php

namespace App\Controller;

use App\Models\Database;
use App\Models\Notificacion;
use PDO;

class NotificacionController
{
    public function index()
    {
        $db = (new Database())->getConnection();
        $notificacionModel = new Notificacion($db);

        $filtro = $_GET['filtro'] ?? 'all';

        $notificaciones = $notificacionModel->obtenerTodas($filtro);
        $noLeidas = $notificacionModel->contarNoLeidas();

        // Contar por categoría
        $sqlCategorias = "SELECT 
                            COUNT(*) as total,
                            SUM(CASE WHEN leida = 0 THEN 1 ELSE 0 END) as no_leidas,
                            SUM(CASE WHEN prioridad = 'alta' THEN 1 ELSE 0 END) as alertas
                          FROM notificacion";
        $categorias = $db->query($sqlCategorias)->fetch(PDO::FETCH_ASSOC);

        $currentView = 'notificaciones';

        include __DIR__ . '/../View/Notificacion.php';
    }

    public function marcarLeida()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $db = (new Database())->getConnection();
            $notificacionModel = new Notificacion($db);

            $idNotificacion = $_POST['id_notificacion'];
            $notificacionModel->marcarComoLeida($idNotificacion);

            header("Location: /notificaciones");
            exit;
        }
    }

    public function marcarTodasLeidas()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $db = (new Database())->getConnection();
            $notificacionModel = new Notificacion($db);

            $notificacionModel->marcarTodasComoLeidas();

            header("Location: /notificaciones?marked=all");
            exit;
        }
    }

    public function eliminar()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $db = (new Database())->getConnection();
            $notificacionModel = new Notificacion($db);

            $idNotificacion = $_POST['id_notificacion'];
            $notificacionModel->eliminar($idNotificacion);

            header("Location: /notificaciones?deleted=1");
            exit;
        }
    }

    public function checkVencimientos()
    {
        $resultado = \App\Tasks\NotificacionVencida::ejecutar();

        echo json_encode([
            'success' => true,
            'prestamos_vencidos' => $resultado['prestamos_vencidos'],
            'prestamos_por_vencer' => $resultado['prestamos_por_vencer'],
            'alquileres_vencidos' => $resultado['alquileres_vencidos'],
            'alquileres_por_vencer' => $resultado['alquileres_por_vencer'],
            'total' => array_sum($resultado)
        ]);
        exit;
    }
}
