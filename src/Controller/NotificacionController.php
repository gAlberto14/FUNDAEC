<?php
namespace App\Controller;

use App\Models\Database;
use App\Models\Notificacion;
use PDO;

class NotificacionController
{
    private function tieneAccesoAlertasCriticas($usuarioCedula)
    {
        $usuarioCedula = (int) $usuarioCedula;
        if ($usuarioCedula <= 0) {
            return false;
        }

        try {
            $db = (new Database())->getConnection();
            $stmt = $db->prepare("SELECT r.rol_nombre
                                  FROM usuarios u
                                  LEFT JOIN roles r ON u.rol = r.rol_id
                                  WHERE u.usuario_cedula = :cedula
                                  LIMIT 1");
            $stmt->execute([':cedula' => $usuarioCedula]);
            $rol = mb_strtoupper(trim((string) ($stmt->fetchColumn() ?: '')), 'UTF-8');
            return in_array($rol, ['ADMINISTRADOR', 'RECURSOS HUMANOS'], true);
        } catch (\Throwable $e) {
            return false;
        }
    }

    public function index()
    {
        $db = (new Database())->getConnection();
        $notificacionModel = new Notificacion($db);
        $usuarioCedula = (int) ($_SESSION['user_id'] ?? 0);
        $puedeVerAlertasCriticas = $this->tieneAccesoAlertasCriticas($usuarioCedula);

        $filtro = $_GET['filtro'] ?? 'all';
        if ($filtro === 'alerts' && !$puedeVerAlertasCriticas) {
            $filtro = 'all';
        }

        $notificaciones = $notificacionModel->obtenerTodas($filtro, 20, $usuarioCedula);
        $noLeidas = $notificacionModel->contarNoLeidas($usuarioCedula);

        $sqlCategorias = "SELECT
                            COUNT(*) as total,
                            SUM(CASE WHEN leida = 0 THEN 1 ELSE 0 END) as no_leidas,
                            SUM(CASE WHEN prioridad = 'alta' THEN 1 ELSE 0 END) as alertas
                          FROM notificacion
                          WHERE (destinatario_cedula IS NULL OR destinatario_cedula = :usuario)";
        $stmtCategorias = $db->prepare($sqlCategorias);
        $stmtCategorias->execute([':usuario' => $usuarioCedula]);
        $categorias = $stmtCategorias->fetch(PDO::FETCH_ASSOC);
        if (!$puedeVerAlertasCriticas) {
            $categorias['alertas'] = 0;
        }

        $currentView = 'notificaciones';

        include __DIR__ . '/../View/Notificacion.php';
    }

    public function marcarLeida()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $db = (new Database())->getConnection();
            $notificacionModel = new Notificacion($db);
            $usuarioCedula = (int) ($_SESSION['user_id'] ?? 0);

            $idNotificacion = $_POST['id_notificacion'];
            $notificacionModel->marcarComoLeida($idNotificacion, $usuarioCedula);

            header("Location: /notificaciones");
            exit;
        }
    }

    public function marcarTodasLeidas()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $db = (new Database())->getConnection();
            $notificacionModel = new Notificacion($db);
            $usuarioCedula = (int) ($_SESSION['user_id'] ?? 0);

            $notificacionModel->marcarTodasComoLeidas($usuarioCedula);

            header("Location: /notificaciones?marked=all");
            exit;
        }
    }

    public function eliminar()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $db = (new Database())->getConnection();
            $notificacionModel = new Notificacion($db);
            $usuarioCedula = (int) ($_SESSION['user_id'] ?? 0);

            $idNotificacion = $_POST['id_notificacion'];
            $notificacionModel->eliminar($idNotificacion, $usuarioCedula);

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
            'alquileres_por_vencer' => $resultado['alquileres_por_vencer']
        ]);
        exit;
    }
}
