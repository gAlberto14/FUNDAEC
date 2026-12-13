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
                              inv.nombre as nombre_activo,
                              f.codigo,
                              f.serial,
                              u.primer_nombre,
                              u.primer_apellido,
                              u.usuario_cedula as cedula_responsable,
                              DATEDIFF(p.fecha_fin, CURDATE()) as dias_restantes,
                              CASE 
                                  WHEN CURDATE() > p.fecha_fin THEN 'vencido'
                                  ELSE 'en uso'
                              END as estado_calculado
                       FROM prestamo p
                       JOIN inventario_fisico f ON p.id_activo_fisico = f.id
                       JOIN inventario inv ON f.id_inventario = inv.id_inventario
                       LEFT JOIN usuarios u ON p.usuario_responsable = u.usuario_cedula
                       WHERE p.estado = 'activo'
                       ORDER BY p.fecha_inicio DESC";

        $prestamosActivos = $db->query($sqlActivos)->fetchAll(PDO::FETCH_ASSOC);

        // Obtener historial de préstamos finalizados
        $sqlHistorial = "SELECT p.*, 
                                inv.nombre as nombre_activo,
                                f.codigo,
                                f.serial,
                                u.primer_nombre,
                                u.primer_apellido
                         FROM prestamo p
                         JOIN inventario_fisico f ON p.id_activo_fisico = f.id
                         JOIN inventario inv ON f.id_inventario = inv.id_inventario
                         LEFT JOIN usuarios u ON p.usuario_responsable = u.usuario_cedula
                         WHERE p.estado = 'finalizado'
                         ORDER BY p.fecha_fin DESC
                         LIMIT 50";

        $prestamosHistorial = $db->query($sqlHistorial)->fetchAll(PDO::FETCH_ASSOC);

        // Obtener inventarios con unidades disponibles
        $sqlInventarios = "SELECT 
                            i.id_inventario,
                            i.nombre,
                            i.stock_total,
                            COUNT(CASE WHEN f.estado = 1 THEN 1 END) as unidades_disponibles
                           FROM inventario i
                           LEFT JOIN inventario_fisico f ON i.id_inventario = f.id_inventario
                           WHERE i.activo = 1 AND i.tipo_inventario = 1
                           GROUP BY i.id_inventario, i.nombre, i.stock_total
                           HAVING unidades_disponibles > 0";
        
        $inventarios = $db->query($sqlInventarios)->fetchAll(PDO::FETCH_ASSOC);

        // Obtener lista de usuarios activos para el select
        $sqlUsuarios = "SELECT 
                            usuario_cedula,
                            CONCAT(primer_nombre, ' ', primer_apellido) as nombre_completo,
                            primer_nombre,
                            primer_apellido,
                            correo
                        FROM usuarios
                        WHERE estado = 1
                        ORDER BY primer_nombre, primer_apellido";
        
        $usuarios = $db->query($sqlUsuarios)->fetchAll(PDO::FETCH_ASSOC);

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

                $unidadFisicaId = $_POST['id_activo_fisico'];
                $usuarioResponsableCedula = $_POST['usuario_responsable']; // Ahora es cédula
                $diasMaximos = $config->getDuracionMaximaPrestamo();

                $fechaInicio = new DateTime($_POST['fecha_inicio']);
                $fechaFin = new DateTime($_POST['fecha_fin']);
                $diasSolicitados = $fechaInicio->diff($fechaFin)->days;

                // Validar contra configuración
                if ($diasSolicitados > $diasMaximos) {
                    throw new Exception("El préstamo no puede exceder {$diasMaximos} días según la política institucional.");
                }

                // Verificar que la unidad esté disponible
                $sqlVerificar = "SELECT estado FROM inventario_fisico WHERE id = ?";
                $stmtVerificar = $db->prepare($sqlVerificar);
                $stmtVerificar->execute([$unidadFisicaId]);
                $estado = $stmtVerificar->fetchColumn();

                if ($estado != 1) {
                    throw new Exception("Esta unidad no está disponible para préstamo.");
                }

                // Obtener datos del usuario responsable
                $sqlUsuario = "SELECT primer_nombre, primer_apellido, correo 
                               FROM usuarios 
                               WHERE usuario_cedula = ?";
                $stmtUsuario = $db->prepare($sqlUsuario);
                $stmtUsuario->execute([$usuarioResponsableCedula]);
                $usuario = $stmtUsuario->fetch(PDO::FETCH_ASSOC);

                if (!$usuario) {
                    throw new Exception("Usuario no encontrado.");
                }

                $nombreResponsable = $usuario['primer_nombre'] . ' ' . $usuario['primer_apellido'];

                // Insertar préstamo
                $sqlPrestamo = "INSERT INTO prestamo
                               (id_activo_fisico, usuario_responsable, responsable, fecha_inicio, fecha_fin, cantidad, estado, motivo)
                               VALUES (?, ?, ?, ?, ?, 1, 'activo', ?)";

                $stmtPrestamo = $db->prepare($sqlPrestamo);
                $stmtPrestamo->execute([
                    $unidadFisicaId,
                    $usuarioResponsableCedula,
                    $nombreResponsable, // Guardar nombre legible también
                    $_POST['fecha_inicio'],
                    $_POST['fecha_fin'],
                    $_POST['motivo'] ?? ''
                ]);

                $idPrestamo = $db->lastInsertId();

                // Cambiar estado de la unidad física a "En préstamo" (estado 5)
                $sqlActualizarEstado = "UPDATE inventario_fisico SET estado = 5 WHERE id = ?";
                $stmtActualizar = $db->prepare($sqlActualizarEstado);
                $stmtActualizar->execute([$unidadFisicaId]);

                // Obtener datos del activo para notificación
                $sqlActivo = "SELECT inv.nombre, f.codigo, f.serial 
                              FROM inventario_fisico f
                              JOIN inventario inv ON f.id_inventario = inv.id_inventario
                              WHERE f.id = ?";
                $stmtActivo = $db->prepare($sqlActivo);
                $stmtActivo->execute([$unidadFisicaId]);
                $activo = $stmtActivo->fetch(PDO::FETCH_ASSOC);

                // Crear notificación PARA EL USUARIO (dirigida específicamente a él)
                $notificacion = new \App\Models\Notificacion($db);
                $notificacion->crear(
                    'prestamo',
                    'Préstamo Asignado a tu Nombre',
                    "Se te ha asignado el activo {$activo['nombre']} (Código: {$activo['codigo']}, SN: {$activo['serial']}). Fecha de retorno: {$_POST['fecha_fin']}. Motivo: {$_POST['motivo']}",
                    'media',
                    $idPrestamo,
                    'prestamo',
                    $usuarioResponsableCedula // ✅ Notificación dirigida al usuario
                );

                // Crear notificación PARA ADMINISTRADORES/OPERADORES LOGÍSTICOS
                $notificacion->crear(
                    'prestamo',
                    'Nuevo Préstamo Registrado',
                    "Activo {$activo['nombre']} (SN: {$activo['serial']}) asignado a {$nombreResponsable} hasta el {$_POST['fecha_fin']}",
                    'media',
                    $idPrestamo,
                    'prestamo'
                    // NULL = visible para administradores y operadores logísticos
                );

                $bitacora = new \App\Models\Auditoria($db);
                $bitacora->crear(
                    'CREAR',
                    "Nuevo préstamo creado para {$activo['nombre']} (SN: {$activo['serial']}) asignado a {$nombreResponsable} (Cédula: {$usuarioResponsableCedula})",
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
                $sqlPrestamo = "SELECT p.id_activo_fisico, p.usuario_responsable, p.responsable,
                                       inv.nombre as nombre_activo, f.codigo, f.serial
                                FROM prestamo p
                                JOIN inventario_fisico f ON p.id_activo_fisico = f.id
                                JOIN inventario inv ON f.id_inventario = inv.id_inventario
                                WHERE p.id_prestamo = ?";
                $stmtPrestamo = $db->prepare($sqlPrestamo);
                $stmtPrestamo->execute([$idPrestamo]);
                $prestamo = $stmtPrestamo->fetch(PDO::FETCH_ASSOC);

                if (!$prestamo) {
                    throw new Exception("Préstamo no encontrado");
                }

                // Devolver la unidad física a estado disponible
                $sqlDevolver = "UPDATE inventario_fisico SET estado = 1 WHERE id = ?";
                $stmtDevolver = $db->prepare($sqlDevolver);
                $stmtDevolver->execute([$prestamo['id_activo_fisico']]);

                // Actualizar estado del préstamo
                $sql = "UPDATE prestamo SET estado = 'finalizado' WHERE id_prestamo = ?";
                $stmt = $db->prepare($sql);
                $stmt->execute([$idPrestamo]);

                // Notificar al usuario que su préstamo fue finalizado
                if ($prestamo['usuario_responsable']) {
                    $notificacion = new \App\Models\Notificacion($db);
                    $notificacion->crear(
                        'sistema',
                        'Préstamo Finalizado',
                        "Tu préstamo del activo {$prestamo['nombre_activo']} (Código: {$prestamo['codigo']}) ha sido finalizado y devuelto correctamente.",
                        'baja',
                        $idPrestamo,
                        'prestamo',
                        $prestamo['usuario_responsable'] // ✅ Notificación al usuario
                    );
                }

                $bitacora = new \App\Models\Auditoria($db);
                $bitacora->crear(
                    'EDITAR',
                    "Préstamo #$idPrestamo finalizado. Unidad física ID {$prestamo['id_activo_fisico']} devuelta por {$prestamo['responsable']}",
                    'PRESTAMOS'
                );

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

    public function obtenerUnidadesDisponibles()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id_inventario'])) {
            $db = (new Database())->getConnection();
            $idInventario = $_GET['id_inventario'];

            $sql = "SELECT id, codigo, serial, nombre_activo 
                    FROM inventario_fisico 
                    WHERE id_inventario = ? AND estado = 1
                    ORDER BY codigo";

            $stmt = $db->prepare($sql);
            $stmt->execute([$idInventario]);
            $unidades = $stmt->fetchAll(PDO::FETCH_ASSOC);

            header('Content-Type: application/json');
            echo json_encode($unidades);
            exit;
        }
    }
}
