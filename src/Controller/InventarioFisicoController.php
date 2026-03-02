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

        $sql_fisicos = "SELECT iv.*, m.mar_nombre, u.nombre_ubicacion, c.nombre_categoria, ei.nombre as nombre_estado FROM inventario_fisico iv 
        JOIN marca m ON iv.marca = m.mar_id
        JOIN inventario i ON iv.id_inventario = i.id_inventario
        JOIN ubicacion u ON i.id_ubicacion = u.id_ubicacion
        JOIN categorias_equipos c ON iv.id_categoria = c.id_categoria
        JOIN estado_inventario ei ON iv.estado = ei.id
        JOIN tipo_inventario ti ON i.tipo_inventario = ti.id_tipo_inv
        WHERE i.activo = 1
        AND i.tipo_inventario = 1";

        $inventario_fisico = $db->query($sql_fisicos)->fetchAll(PDO::FETCH_ASSOC);
        //   $estados = $db->query("SELECT * FROM estado_inventario")->fetchAll(PDO::FETCH_ASSOC);
        $modelos = $db->query("SELECT * FROM modelo_marca")->fetchAll(PDO::FETCH_ASSOC);
        $marcas = $db->query("SELECT * FROM marca")->fetchAll(PDO::FETCH_ASSOC);
        $categorias = $db->query("SELECT * FROM categorias_equipos")->fetchAll(PDO::FETCH_ASSOC);
        $ubicaciones = $db->query("SELECT * FROM ubicacion")->fetchAll(PDO::FETCH_ASSOC);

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

                // 1. Insertar en tabla inventario
                $sqlInventario = "INSERT INTO inventario (nombre, tipo_inventario, id_ubicacion, activo, fecha_creacion) 
                              VALUES (?, 1, ?, 1, NOW())";

                $stmtInventario = $db->prepare($sqlInventario);
                $stmtInventario->execute([
                    $_POST['nombre_inventario'],
                    $_POST['id_ubicacion']
                ]);

                $id_inventario = $db->lastInsertId();
                $iva = 19;
                $iva = 19;
                // 2. Insertar en tabla inventario_fisico
                $sqlFisico = "INSERT INTO inventario_fisico 
              (nombre_activo, serial, estado, fecha_incorporacion, fecha_baja, 
               valor_unitario, id_categoria, id_inventario, marca, modelo, codigo, stock, iva) 
              VALUES (?, ?, 1, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

                $stmtFisico = $db->prepare($sqlFisico);




                $stmtFisico->execute([
                    $_POST['nombre_activo'],
                    $_POST['serial'] ?: null,
                    $_POST['fecha_incorporacion'],
                    $_POST['fecha_baja'] ?: null,
                    $_POST['valor_unitario'] ?: null,
                    $_POST['id_categoria'],
                    $id_inventario,
                    $_POST['marca'],
                    $_POST['modelo'],
                    $_POST['codigo'] ?: null,

                    $_POST['stock'],

                    $iva

                ]);
                $bitacora = new \App\Models\Auditoria($db);
                $bitacora->crear(
                    'CREAR',
                    "Nuevo activo físico creado: {$_POST['nombre_activo']} (ID: $id_inventario)",
                    'INVENTARIO_FISICO'
                );
                            $stockActual = $_POST['stock'];
            $umbralCritico = $config->getUmbralStockCritico();
            
            // Si el stock está por debajo del umbral configurado
            if ($stockActual <= $umbralCritico) {
                $notificacion->crear(
                    'alerta',
                    'Stock Crítico Detectado',
                    "El activo {$_POST['nombre_activo']} tiene solo {$stockActual} unidades disponibles. Umbral crítico: {$umbralCritico}",
                    'alta',
                    $id_inventario,
                    'inventario_fisico'
                );
                
                // Si está configurado para notificar al director
                if ($config->obtener('stock_notificar_director')) {
                    // Aquí podrías enviar un email adicional
                    // $this->enviarEmailDirector(...);
                }
            }
                $db->commit();
                header("Location: /inventario/fisico?success=1");
                exit;
            } catch (\Exception $e) {
                $db->rollBack();
                header("Location: /inventario/fisico?error=" . urlencode($e->getMessage()));
                exit;
            }
        }
    }
}
