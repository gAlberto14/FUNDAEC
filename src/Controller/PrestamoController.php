<?php

namespace App\Controller;

use App\Models\Database;
use PDO;
use Exception;
use DateTime;
use App\Models\Configuracion;

class PrestamoController
{
    public function index()
    {
        $db = (new Database())->getConnection();

        // Obtener préstamos activos con información del activo
        $sqlActivos = "SELECT p.*, 
                              i.nombre_activo,
                              i.codigo,
                              DATEDIFF(p.fecha_fin, CURDATE()) as dias_restantes,
                              CASE 
                                  WHEN CURDATE() > p.fecha_fin THEN 'vencido'
                                  ELSE 'en uso'
                              END as estado_calculado
                       FROM prestamo p
                       JOIN inventario_fisico i ON p.activo = i.id
                       WHERE p.estado = 'activo'
                       ORDER BY p.fecha_inicio DESC";

        $prestamosActivos = $db->query($sqlActivos)->fetchAll(PDO::FETCH_ASSOC);

        // Obtener historial de préstamos finalizados
        $sqlHistorial = "SELECT p.*, 
                                i.nombre_activo,
                                i.codigo
                         FROM prestamo p
                         JOIN inventario_fisico i ON p.activo = i.id
                         WHERE p.estado = 'finalizado'
                         ORDER BY p.fecha_fin DESC
                         LIMIT 50";

        $prestamosHistorial = $db->query($sqlHistorial)->fetchAll(PDO::FETCH_ASSOC);

        // Obtener activos disponibles para el select
        $sqlActivos = "SELECT id, nombre_activo, codigo, stock 
                       FROM inventario_fisico 
                       WHERE estado = 1 AND stock > 0";
        $activos = $db->query($sqlActivos)->fetchAll(PDO::FETCH_ASSOC);

        $currentView = 'prestamos';

        include __DIR__ . '/../View/Prestamo.php';
    }

    public function guardar()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $db = (new Database())->getConnection();
            $config = Configuracion::getInstance($db);
            try {
                $db->beginTransaction();

                $activoId = $_POST['activo_id'];
                $cantidad = intval($_POST['cantidad'] ?? 1);

                $sqlStock = "SELECT stock FROM inventario_fisico WHERE id = ?";
                $stmtStock = $db->prepare($sqlStock);
                $stmtStock->execute([$activoId]);
                $stockActual = $stmtStock->fetchColumn();

                if ($stockActual < $cantidad) {
                    throw new Exception("Stock insuficiente. Solo hay $stockActual unidades disponibles.");
                }
                $diasMaximos = $config->getDuracionMaximaPrestamo();

                $fechaInicio = new DateTime($_POST['fecha_inicio']);
                $fechaFin = new DateTime($_POST['fecha_fin']);
                $diasSolicitados = $fechaInicio->diff($fechaFin)->days;

                // VALIDAR contra configuración
                if ($diasSolicitados > $diasMaximos) {
                    throw new Exception("El préstamo no puede exceder {$diasMaximos} días según la política institucional.");
                }


                // Insertar préstamo
                $sqlPrestamo = "INSERT INTO prestamo 
                               (activo, responsable, fecha_inicio, fecha_fin, estado, cantidad, motivo) 
                               VALUES (?, ?, ?, ?, 'activo', ?, ?)";

                $stmtPrestamo = $db->prepare($sqlPrestamo);
                $stmtPrestamo->execute([
                    $activoId,
                    $_POST['responsable'],
                    $_POST['fecha_inicio'],
                    $_POST['fecha_fin'],
                    $cantidad,
                    $_POST['motivo'] ?? ''
                ]);
                $idPrestamo = $db->lastInsertId();
                // Restar del stock
                $sqlUpdateStock = "UPDATE inventario_fisico SET stock = stock - ? WHERE id = ?";
                $stmtUpdateStock = $db->prepare($sqlUpdateStock);
                $stmtUpdateStock->execute([$cantidad, $activoId]);
                $bitacora = new \App\Models\Auditoria($db);
                $bitacora->crear(
                    'EDITAR',
                    "Stock del activo ID $activoId reducido en $cantidad unidades por nuevo préstamo (ID: $idPrestamo)",
                    'PRESTAMOS'
                );



                // Obtener nombre del activo
                $sqlActivo = "SELECT nombre_activo, codigo FROM inventario_fisico WHERE id = ?";
                $stmtActivo = $db->prepare($sqlActivo);
                $stmtActivo->execute([$activoId]);
                $activo = $stmtActivo->fetch(PDO::FETCH_ASSOC);

                // CREAR NOTIFICACIÓN
                $notificacion = new \App\Models\Notificacion($db);
                $notificacion->crear(
                    'prestamo',
                    'Nuevo Préstamo Registrado',
                    "Activo {$activo['nombre_activo']} ({$activo['codigo']}) asignado a {$_POST['responsable']} hasta el {$_POST['fecha_fin']}",
                    'media',
                    $idPrestamo,
                    'prestamo'
                );
                $bitacora->crear(
                    'CREAR',
                    "Nuevo préstamo creado para el activo {$activo['nombre_activo']} ({$activo['codigo']}) asignado a {$_POST['responsable']} hasta el {$_POST['fecha_fin']}",
                    'PRESTAMOS'
                );
                $db->commit();

                header("Location: /prestamos?success=1");
                exit;
            } catch (Exception $e) {
                $db->rollBack();
                header("Location: /prestamos?error=" . urlencode($e->getMessage()));
                exit;
            }
        }
    }

    public function finalizar()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $db = (new Database())->getConnection();

            try {
                $db->beginTransaction();

                $idPrestamo = $_POST['id_prestamo'];

                // Obtener información del préstamo
                $sqlPrestamo = "SELECT activo, cantidad FROM prestamo WHERE id_prestamo = ?";
                $stmtPrestamo = $db->prepare($sqlPrestamo);
                $stmtPrestamo->execute([$idPrestamo]);
                $prestamo = $stmtPrestamo->fetch(PDO::FETCH_ASSOC);

                if (!$prestamo) {
                    throw new Exception("Préstamo no encontrado");
                }

                // Devolver al stock
                $sqlDevolver = "UPDATE inventario_fisico SET stock = stock + ? WHERE id = ?";
                $stmtDevolver = $db->prepare($sqlDevolver);
                $stmtDevolver->execute([$prestamo['cantidad'], $prestamo['activo']]);
                $bitacora = new \App\Models\Auditoria($db);
                $bitacora->crear(
                    'EDITAR',
                    "Préstamo #$idPrestamo finalizado. Stock actualizado para el activo ID {$prestamo['activo']}",
                    'PRESTAMOS'
                );
                // Actualizar estado del préstamo
                $sql = "UPDATE prestamo SET estado = 'finalizado' WHERE id_prestamo = ?";
                $stmt = $db->prepare($sql);
                $stmt->execute([$idPrestamo]);
                $bitacora->crear(
                    'EDITAR',
                    "Préstamo #$idPrestamo marcado como finalizado",
                    'PRESTAMOS'
                );

                // Obtener nombre del activo
                $db->commit();

                header("Location: /prestamos?finalized=1");
                exit;
            } catch (Exception $e) {
                $db->rollBack();
                header("Location: /prestamos?error=" . urlencode($e->getMessage()));
                exit;
            }
        }
    }
}
