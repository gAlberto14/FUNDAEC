<?php
require_once __DIR__ . '/../src/Models/Database.php';
require_once __DIR__ . '/../src/Models/Notificacion.php';
require_once __DIR__ . '/../src/Tasks/NotificacionVencida.php';

use App\Tasks\NotificacionVencida;

$resultado = NotificacionVencida::ejecutar();

echo "Notificaciones creadas:\n";
echo "- Préstamos vencidos: {$resultado['prestamos_vencidos']}\n";
echo "- Alquileres por vencer: {$resultado['alquileres_por_vencer']}\n";