<?php

namespace App\Controller;

use App\Models\Database;
use App\Models\Notificacion;
use PDO;

class NotificacionController
{
    private function obtenerRolUsuario()
    {
        $db = (new Database())->getConnection();
        $usuarioCedula = $_SESSION['user_id'] ?? null;
        
        if (!$usuarioCedula) {
            return null;
        }

        $sql = "SELECT r.rol_nombre 
                FROM usuarios u
                JOIN roles r ON u.rol = r.rol_id
                WHERE u.usuario_cedula = ?";
        
        $stmt = $db->prepare($sql);
        $stmt->execute([$usuarioCedula]);
        
        return $stmt->fetchColumn();
    }

    public function index()
    {
        $db = (new Database())->getConnection();
        $notificacionModel = new Notificacion($db);

        $filtro = (string) ($_GET['filtro'] ?? 'all');
        if (!in_array($filtro, ['all', 'unread', 'alerts', 'pending_review', 'reviewed'], true)) {
            $filtro = 'all';
        }
        $usuarioCedula = $_SESSION['user_id'] ?? null;
        $rol = $this->obtenerRolUsuario();

        // Obtener notificaciones según rol
        $notificaciones = $notificacionModel->obtenerTodas($filtro, 50, $usuarioCedula, $rol);
        $noLeidas = $notificacionModel->contarNoLeidas($usuarioCedula, $rol);

        // Contar por categoría
        $sqlCategorias = "SELECT 
                            COUNT(*) as total,
                            SUM(CASE WHEN leida = 0 THEN 1 ELSE 0 END) as no_leidas,
                            SUM(CASE WHEN prioridad = 'alta' THEN 1 ELSE 0 END) as alertas,
                            SUM(CASE WHEN prioridad = 'alta' AND COALESCE(revisada, 0) = 0 THEN 1 ELSE 0 END) as pendientes_revision,
                            SUM(CASE WHEN COALESCE(revisada, 0) = 1 THEN 1 ELSE 0 END) as revisadas
                          FROM notificacion
                          WHERE eliminada = 0";

        // Aplicar filtros de rol
        $params = [];
        if ($usuarioCedula && $rol) {
            $rol = \App\Security\Permisos::normalizarRol((string) $rol);
            
            if ($rol === \App\Security\Permisos::ADMIN) {
                $sqlCategorias .= " AND (usuario_destino IS NULL OR usuario_destino = ?)";
                $params[] = $usuarioCedula;
            } else {
                if ($rol === \App\Security\Permisos::RRHH) {
                    $sqlCategorias .= " AND (
                                        usuario_destino = ?
                                        OR (usuario_destino IS NULL AND referencia_tabla IN ('pqrs', 'usuarios'))
                                      )";
                    $params[] = $usuarioCedula;
                } elseif ($rol === \App\Security\Permisos::OPERARIO) {
                    $sqlCategorias .= " AND (
                                        usuario_destino = ?
                                        OR (usuario_destino IS NULL AND referencia_tabla IN ('prestamo', 'prestamos', 'alquiler', 'alquileres', 'inventario_fisico', 'inventario'))
                                      )";
                    $params[] = $usuarioCedula;
                } else {
                    $sqlCategorias .= " AND usuario_destino = ?";
                    $params[] = $usuarioCedula;
                }
            }
        }

        if (!empty($params)) {
            $stmt = $db->prepare($sqlCategorias);
            $stmt->execute($params);
            $categorias = $stmt->fetch(PDO::FETCH_ASSOC);
        } else {
            $categorias = $db->query($sqlCategorias)->fetch(PDO::FETCH_ASSOC);
        }

        $currentView = 'notificaciones';

        include __DIR__ . '/../View/Notificacion.php';
    }

    public function marcarLeida()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }

        try {
            $idNotificacion = (int) ($_POST['id_notificacion'] ?? 0);
            if ($idNotificacion <= 0) {
                throw new \Exception('Notificacion invalida.');
            }

            $db = (new Database())->getConnection();
            $notificacionModel = new Notificacion($db);
            $notificacionModel->marcarComoLeida($idNotificacion);

            header("Location: /notificaciones?marked=one");
            exit;
        } catch (\Throwable $e) {
            header("Location: /notificaciones?error=" . urlencode('No fue posible marcar la notificación como leída.'));
            exit;
        }
    }

    public function marcarRevisada()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }

        try {
            $idNotificacion = (int) ($_POST['id_notificacion'] ?? 0);
            if ($idNotificacion <= 0) {
                throw new \Exception('Notificación inválida.');
            }

            $db = (new Database())->getConnection();
            $notificacionModel = new Notificacion($db);
            $notificacion = $notificacionModel->obtenerPorId($idNotificacion);
            if (!$notificacion) {
                throw new \Exception('La notificación no existe.');
            }

            $notificacionModel->marcarComoRevisada($idNotificacion);

            header("Location: /notificaciones?reviewed=one");
            exit;
        } catch (\Throwable $e) {
            header("Location: /notificaciones?error=" . urlencode('No fue posible marcar la notificación como revisada.'));
            exit;
        }
    }

    public function marcarTodasLeidas()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }

        try {
            $db = (new Database())->getConnection();
            $notificacionModel = new Notificacion($db);

            $usuarioCedula = $_SESSION['user_id'] ?? null;
            $notificacionModel->marcarTodasComoLeidas($usuarioCedula);

            header("Location: /notificaciones?marked=all");
            exit;
        } catch (\Throwable $e) {
            header("Location: /notificaciones?error=" . urlencode('No fue posible actualizar las notificaciones.'));
            exit;
        }
    }

    public function eliminar()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }

        try {
            $idNotificacion = (int) ($_POST['id_notificacion'] ?? 0);
            if ($idNotificacion <= 0) {
                throw new \Exception('Notificacion invalida.');
            }

            $db = (new Database())->getConnection();
            $notificacionModel = new Notificacion($db);
            $notificacion = $notificacionModel->obtenerPorId($idNotificacion);
            if (!$notificacion) {
                throw new \Exception('La notificación no existe.');
            }
            if (($notificacion['prioridad'] ?? '') === 'alta' && (int) ($notificacion['revisada'] ?? 0) === 0) {
                throw new \Exception('Las alertas críticas deben marcarse como revisadas antes de eliminarse.');
            }

            $notificacionModel->eliminar($idNotificacion);

            header("Location: /notificaciones?deleted=1");
            exit;
        } catch (\Throwable $e) {
            $mensaje = $e instanceof \Exception ? $e->getMessage() : 'No fue posible eliminar la notificación.';
            header("Location: /notificaciones?error=" . urlencode($mensaje));
            exit;
        }
    }

    public function checkVencimientos()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            header('Allow: POST');
            header('Content-Type: application/json; charset=UTF-8');
            echo json_encode(['success' => false, 'message' => 'Método no permitido']);
            exit;
        }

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
