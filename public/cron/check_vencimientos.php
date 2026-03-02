<?php
require_once __DIR__ . '/../src/Models/Database.php';
require_once __DIR__ . '/../src/Models/Notificacion.php';
require_once __DIR__ . '/../src/Models/Configuracion.php';
require_once __DIR__ . '/../src/Tasks/NotificacionVencida.php';

use App\Tasks\NotificacionVencida;

echo "[" . date('Y-m-d H:i:s') . "] Iniciando verificación de vencimientos...\n";

$resultado = NotificacionVencida::ejecutar();

echo "Notificaciones creadas:\n";
echo "- Préstamos vencidos: {$resultado['prestamos_vencidos']}\n";
echo "- Préstamos por vencer: {$resultado['prestamos_por_vencer']}\n";
echo "- Alquileres vencidos: {$resultado['alquileres_vencidos']}\n";
echo "- Alquileres por vencer: {$resultado['alquileres_por_vencer']}\n";
echo "Total: " . array_sum($resultado) . " notificaciones\n";
echo "-----------------------------------\n";