<?php
require_once '../src/Models/Database.php';
require_once '../src/Models/Inventario.php';

use App\Models\Database;
use App\Models\Inventario;

$database = new Database();
$db = $database->getConnection();
$inventario = new Inventario($db);
$datos = $inventario->listarTodo();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sist. Inventario</title>
    <style>
        table { width: 100%; border-collapse: collapse; font-family: sans-serif; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #f4f4f4; }
        .estado-1 { color: green; font-weight: bold; } /* Activo */
        .estado-2 { color: orange; font-weight: bold; } /* Mantenimiento */
    </style>
</head>
<body>
    <h1>📋 Equipos en Inventario</h1>
    <table>
        <thead>
            <tr>
                <th>Código</th>
                <th>Equipo</th>
                <th>Marca/Modelo</th>
                <th>Categoría</th>
                <th>Ubicación</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $datos->fetch(PDO::FETCH_ASSOC)): ?>
            <tr>
                <td><?= $row['codigo_inventario'] ?></td>
                <td><?= $row['nombre_inventario'] ?></td>
                <td><?= $row['marca'] . " " . $row['modelo'] ?></td>
                <td><?= $row['nombre_categoria'] ?></td>
                <td><?= $row['nombre_ubicacion'] ?></td>
                <td class="estado-<?= $row['estado'] ?>">
                    <?= $row['estado'] == 1 ? 'Activo' : ($row['estado'] == 2 ? 'Mantenimiento' : 'Baja') ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>