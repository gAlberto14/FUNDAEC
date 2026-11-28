<?php
namespace App\Controller;

use App\Models\Inventario;
use App\Models\Database;
use PDO;
use App\Models\Configuracion;
use App\Models\Notificacion;

class InventarioFisicoController
{
   public function index()
{
    $db = (new Database())->getConnection();

    // Query optimizado: agrupa por inventario y muestra resumen
    $sql_fisicos = "SELECT 
                        i.id_inventario,
                        i.nombre as nombre_inventario,
                        i.stock_total,
                        MAX(m.mar_nombre) as mar_nombre,
                        COALESCE(
                            GROUP_CONCAT(DISTINCT CONCAT_WS(' / ', mun.nombre, s.nombre, p.nombre, a.nombre) SEPARATOR ' | '),
                            'Sin ubicación'
                        ) as nombre_ubicacion,
                        MAX(c.nombre_categoria) as nombre_categoria,
                        COUNT(f.id) as unidades_totales,
                        COUNT(CASE WHEN f.estado = 1 THEN 1 END) as unidades_disponibles,
                        COUNT(CASE WHEN f.estado = 2 THEN 1 END) as unidades_mantenimiento,
                        COUNT(CASE WHEN f.estado = 3 THEN 1 END) as unidades_baja,
                        GROUP_CONCAT(DISTINCT f.codigo ORDER BY f.codigo SEPARATOR ', ') as codigos,
                        GROUP_CONCAT(DISTINCT f.serial ORDER BY f.serial SEPARATOR ', ') as seriales
                    FROM inventario i
                    JOIN inventario_fisico f ON i.id_inventario = f.id_inventario
                    LEFT JOIN marca m ON f.marca = m.mar_id
                    LEFT JOIN areas a ON a.id_area = COALESCE(f.id_area, i.id_area)
                    LEFT JOIN pisos p ON p.id_piso = a.id_piso
                    LEFT JOIN sedes s ON s.id = p.id_sede
                    LEFT JOIN municipios mun ON mun.id_municipio = s.id_municipio
                    JOIN categorias_equipos c ON f.id_categoria = c.id_categoria
                    WHERE i.activo = 1 AND i.tipo_inventario = 1
                    GROUP BY i.id_inventario, i.nombre, i.stock_total
                    ORDER BY i.id_inventario DESC";

    $inventario_fisico = $db->query($sql_fisicos)->fetchAll(PDO::FETCH_ASSOC);
    
    $modelos = $db->query("SELECT * FROM modelo_marca WHERE activo = 1 ORDER BY mod_nombre")->fetchAll(PDO::FETCH_ASSOC);
    $marcas = $db->query("SELECT * FROM marca WHERE activo = 1 ORDER BY mar_nombre")->fetchAll(PDO::FETCH_ASSOC);
    $categorias = $db->query(
        "SELECT c.id_categoria, c.nombre_categoria, p.nombre AS nombre_padre
         FROM categorias_equipos c
         JOIN categorias p ON p.id_categoria = c.id_categoria_padre
         WHERE c.activo = 1 AND c.id_categoria_padre = 1
         ORDER BY c.nombre_categoria"
    )->fetchAll(PDO::FETCH_ASSOC);
    $ubicaciones = $db->query(
        "SELECT a.id_area, a.nombre AS nombre_area, p.nombre AS nombre_piso,
                s.nombre AS nombre_sede, m.nombre AS nombre_municipio
         FROM areas a
         JOIN pisos p ON p.id_piso = a.id_piso
         JOIN sedes s ON s.id = p.id_sede
         JOIN municipios m ON m.id_municipio = s.id_municipio
         WHERE a.activo = 1
         ORDER BY m.nombre, s.nombre, p.nombre, a.nombre"
    )->fetchAll(PDO::FETCH_ASSOC);

    $currentView = 'inventarios';

    include __DIR__ . '/../View/InventarioFisico.php';
}

    public function guardarActivoFisico()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $db = (new Database())->getConnection();
            $config = Configuracion::getInstance($db);
            $notificacion = new Notificacion($db);
            
            try {
                $db->beginTransaction();

                $cantidad = min(100, max(1, intval($_POST['cantidad'] ?? 1)));
                $prefijo = strtoupper(trim((string) ($_POST['codigo_prefijo'] ?? 'FD')));
                $prefijo = substr(preg_replace('/[^A-Z0-9]/', '', $prefijo) ?: 'FD', 0, 10);
                $idArea = filter_input(INPUT_POST, 'id_area', FILTER_VALIDATE_INT);

                if (!$idArea) {
                    throw new \Exception('Seleccione una ubicación válida.');
                }

                // 1. Insertar en tabla inventario UNA SOLA VEZ
                $sqlInventario = "INSERT INTO inventario (nombre, tipo_inventario, id_area, stock_total, activo, fecha_creacion)
                                  VALUES (?, 1, ?, ?, 1, NOW())";

                $stmtInventario = $db->prepare($sqlInventario);
                $stmtInventario->execute([
                    $_POST['nombre_inventario'],
                    $idArea,
                    $cantidad  // Stock total
                ]);

                $id_inventario = $db->lastInsertId();

                // 2. Insertar N registros en inventario_fisico (uno por cada unidad)
                $sqlFisico = "INSERT INTO inventario_fisico
                              (nombre_activo, serial, estado, fecha_incorporacion, fecha_baja,
                               valor_unitario, id_categoria, id_inventario, marca, modelo, codigo, iva, vida_util_anos, id_area)
                              VALUES (?, ?, 1, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

                $stmtFisico = $db->prepare($sqlFisico);

                for ($i = 1; $i <= $cantidad; $i++) {
                    // Generar código y serial únicos
                    $codigo = $prefijo . '-' . str_pad($id_inventario, 3, '0', STR_PAD_LEFT) . '-' . str_pad($i, 3, '0', STR_PAD_LEFT);
                    $serial = isset($_POST['serial_' . $i]) && !empty($_POST['serial_' . $i]) 
                              ? $_POST['serial_' . $i] 
                              : 'SN-' . strtoupper(substr(uniqid(), -8));

                    $stmtFisico->execute([
                        $_POST['nombre_activo'] . ($cantidad > 1 ? " #$i" : ''),
                        $serial,
                        $_POST['fecha_incorporacion'],
                        $_POST['fecha_baja'] ?: null,
                        $_POST['valor_unitario'] ?: null,
                        $_POST['id_categoria'],
                        $id_inventario,
                        $_POST['marca'] ?: null,
                        $_POST['modelo'] ?: null,
                        $codigo,
                        19, // IVA
                        $_POST['vida_util_anos'] ?? 5,
                        $idArea
                    ]);
                }

                // 3. Auditoría
                $bitacora = new \App\Models\Auditoria($db);
                $bitacora->crear(
                    'CREAR',
                    "Nuevo lote de activos: {$_POST['nombre_activo']} ($cantidad unidades) - ID Inventario: $id_inventario",
                    'INVENTARIO_FISICO'
                );

                // 4. Notificación si stock es crítico
                $umbralCritico = $config->getUmbralStockCritico();
                
                if ($cantidad <= $umbralCritico) {
                    $notificacion->crear(
                        'alerta',
                        'Stock Crítico Detectado al Crear',
                        "El lote {$_POST['nombre_activo']} se creó con solo {$cantidad} unidades. Umbral crítico: {$umbralCritico}",
                        'alta',
                        $id_inventario,
                        'inventario'
                    );
                }

                $db->commit();
                header("Location: /inventario/fisico?success=1&cantidad=$cantidad");
                exit;
                
            } catch (\Exception $e) {
                $db->rollBack();
                header("Location: /inventario/fisico?error=" . urlencode($e->getMessage()));
                exit;
            }
        }
    }

    public function obtenerUnidadesDisponibles()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id_inventario'])) {
            $db = (new Database())->getConnection();
            $idInventario = $_GET['id_inventario'];

            $sql = "SELECT id, codigo, serial 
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