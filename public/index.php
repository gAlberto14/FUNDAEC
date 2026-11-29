<?php
session_start();
mb_internal_encoding('UTF-8');
header('Content-Type: text/html; charset=UTF-8');

spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $base_dir = __DIR__ . '/../src/';
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) return;
    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
    if (file_exists($file)) require $file;
});

date_default_timezone_set(getenv('APP_TIMEZONE') ?: 'America/Bogota');

$full_route = $_SERVER['REQUEST_URI'] ?? '/';
$route = explode('?', $full_route)[0];

// Tarea programada protegida por token (cron externo gratuito: cron-job.org, GitHub Actions, etc.)
if ($route === '/cron/vencimientos') {
    header('Content-Type: application/json; charset=UTF-8');

    $expectedToken = trim((string) getenv('CRON_TOKEN'));
    $receivedToken = (string) ($_GET['token'] ?? $_SERVER['HTTP_X_CRON_TOKEN'] ?? '');

    if ($expectedToken === '' || !hash_equals($expectedToken, $receivedToken)) {
        http_response_code(403);
        echo json_encode(['success' => false, 'error' => 'No autorizado']);
        exit;
    }

    try {
        $resultado = \App\Tasks\NotificacionVencida::ejecutar();
        echo json_encode([
            'success' => true,
            'resultado' => $resultado,
            'total' => array_sum($resultado),
        ]);
    } catch (Throwable $e) {
        error_log('[CRON] ' . $e->getMessage());
        http_response_code(500);
        echo json_encode(['success' => false, 'error' => 'No fue posible ejecutar la tarea']);
    }
    exit;
}

if ($route === '/auth/login' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller = new \App\Controller\AuthController();
    $controller->login(); 
    exit;
}

if ($route === '/logout') {
    session_unset();
    session_destroy();
    header("Location: /");
    exit;
}

if (!isset($_SESSION['user_id'])) {
    include __DIR__ . '/../src/View/Login.php';
    exit;
}
if (!isset($_SESSION['user_role'])) {
    session_unset();
    session_destroy();
    header("Location: /?error=sesion");
    exit;
}

$rolAcceso = mb_strtoupper(trim((string) ($_SESSION['user_role'] ?? '')), 'UTF-8');
$accesoPqrsRutas = in_array($rolAcceso, ['ADMINISTRADOR', 'RECURSOS HUMANOS'], true);
$accesoUsuariosRutas = in_array($rolAcceso, ['ADMINISTRADOR', 'RECURSOS HUMANOS'], true);
$accesoConfiguracionRutas = ($rolAcceso === 'ADMINISTRADOR');

ob_start(); //Tener el contenido para colocarlo en el master layout

//Si la condicional va hacia una vista no se le coloca exit
//Pero si es un proceso interno que no lleva hacia ningun lado de la pagina entonces si se le coloca exit

if ($route === '/' || $route === '/index.php') {
    $dashboard = new \App\Controller\DashboardController();
    $dashboard->index();
    $modulo = "Panel de Control";
} 

elseif ($route === '/usuarios') {
    if (!$accesoUsuariosRutas) {
        http_response_code(403);
        header("Location: /");
        exit;
    }
    $controller = new \App\Controller\UsuarioController();
    $controller->index();
    $modulo = "Control de Usuarios";
}

elseif($route === '/inventario/digital') {
    $controller = new \App\Controller\InventarioDigitalController();
    $controller->index();
    $modulo = "Software y Licencias";
}

else if($route === '/inventario/fisico') {
    $controller = new \App\Controller\InventarioFisicoController();
    $controller->index();
    $modulo = "Gestion de Inventario";
}

else if($route === '/alquileres') {
    $controller = new \App\Controller\AlquilerController();
    $controller->index();
    $modulo = "Alquileres";
}
elseif ($route === '/notificaciones') {
    $controller = new \App\Controller\NotificacionController();
    $controller->index();
    $modulo = "Centro de Notificaciones";
}
elseif ($route === '/pqrs') {
    if (!$accesoPqrsRutas) {
        http_response_code(403);
        header("Location: /");
        exit;
    }
    $controller = new \App\Controller\PqrsController();
    $controller->index();
    $modulo = "PQRS y Solicitudes";
}

elseif ($route === '/prestamos') {
    $controller = new \App\Controller\PrestamoController();
    $controller->index();
    $modulo = "Registro de Préstamos";
}
elseif ($route === '/calendar') {
    $controller = new \App\Controller\CalendarController();
    $controller->index();
    $modulo = "Epicentro Operativo";
}
elseif ($route === '/auditoria') {
    $controller = new \App\Controller\AuditoriaController();
    $controller->index();
    $modulo = "Bitácora de Auditoría";
}
elseif ($route === '/reportes') {
    $controller = new \App\Controller\ReporteController();
    $controller->index();
    $modulo = "Reportes Operativos";
}
elseif ($route === '/configuracion') {
    if (!$accesoConfiguracionRutas) {
        http_response_code(403);
        header("Location: /");
        exit;
    }
    $controller = new \App\Controller\ConfiguracionController();
    $controller->index();
    $modulo = "Configuración General";
}
elseif ($route === '/economico') {
    $controller = new \App\Controller\ReporteEconomicoController();
    $controller->index();
    $modulo = "Análisis Económico";
}
elseif ($route === '/perfil'){
    $controller = new \App\Controller\PerfilController();
    $controller->index();
}
elseif ($route === '/perfil/datos' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller = new \App\Controller\PerfilController();
    $controller->actualizarDatos();
    exit;
}
elseif ($route === '/perfil/password' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller = new \App\Controller\PerfilController();
    $controller->actualizarPassword();
    exit;
}
elseif ($route === '/buscar') {
    $dashboard = new \App\Controller\DashboardController();
    $dashboard->buscar();
    exit;
}

elseif ($route === '/actualizar-estado') {
    $dashboard = new \App\Controller\DashboardController();
    $dashboard->actualizarEstado();
    exit;
}

elseif ($route === '/usuarios/guardar') {
    if (!$accesoUsuariosRutas) {
        http_response_code(403);
        header("Location: /");
        exit;
    }
    $controller = new \App\Controller\UsuarioController();
    $controller->guardar();
    exit; 
}

elseif ($route === '/usuarios/cambiarEstado') {
    if (!$accesoUsuariosRutas) {
        http_response_code(403);
        header("Location: /");
        exit;
    }
    $controller = new \App\Controller\UsuarioController();
    $controller->cambiarEstado();
    exit; 
}

elseif ($route === '/roles/guardar') {
    if (!$accesoUsuariosRutas) {
        http_response_code(403);
        header("Location: /");
        exit;
    }
    $controller = new \App\Controller\RolController();
    $controller->guardarRol();
    exit; 
}

elseif($route === '/roles/actualizar') {
    if (!$accesoUsuariosRutas) {
        http_response_code(403);
        header("Location: /");
        exit;
    }
    $controller = new \App\Controller\RolController();
    $controller->actualizarRol();
    exit; 
}

elseif ($route === '/permisos/guardar') {
    if (!$accesoUsuariosRutas) {
        http_response_code(403);
        header("Location: /");
        exit;
    }
    $controller = new \App\Controller\PermisoController();
    $controller->guardarPermiso();
    exit; 
}

elseif($route === '/permisos/actualizar') {
    if (!$accesoUsuariosRutas) {
        http_response_code(403);
        header("Location: /");
        exit;
    }
    $controller = new \App\Controller\PermisoController();
    $controller->actualizarPermiso();
    exit; 
}
elseif ($route === '/inventario/fisico/guardar') {
    $controller = new \App\Controller\InventarioFisicoController();
    $controller->guardarActivoFisico();
    exit; 
}
elseif ($route === '/inventario/fisico/buscar-perifericos') {
    $controller = new \App\Controller\InventarioFisicoController();
    $controller->buscarPerifericos();
    exit;
}
else if($route === '/inventario/digital/guardar') {
    $controller = new \App\Controller\InventarioDigitalController();
    $controller->guardarActivoDigital();
    exit;
}

elseif ($route === '/alquileres/guardar') {
    $controller = new \App\Controller\AlquilerController();
    $controller->guardar();
    exit;
}

elseif ($route === '/alquileres/cambiarEstado') {
    $controller = new \App\Controller\AlquilerController();
    $controller->cambiarEstado();
    exit;
}

elseif ($route === '/prestamos/guardar') {
    $controller = new \App\Controller\PrestamoController();
    $controller->guardar();
    exit;
}

elseif ($route === '/calendar/operaciones/guardar' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller = new \App\Controller\CalendarController();
    $controller->guardarOperacion();
    exit;
}

elseif ($route === '/calendar/operaciones/actualizar' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller = new \App\Controller\CalendarController();
    $controller->actualizarOperacion();
    exit;
}

elseif ($route === '/calendar/operaciones/eliminar' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller = new \App\Controller\CalendarController();
    $controller->eliminarOperacion();
    exit;
}

elseif ($route === '/prestamos/finalizar') {
    $controller = new \App\Controller\PrestamoController();
    $controller->finalizar();
    exit;
}

elseif ($route === '/notificaciones/marcarLeida') {
    $controller = new \App\Controller\NotificacionController();
    $controller->marcarLeida();
    exit;
}

elseif ($route === '/notificaciones/marcarTodasLeidas') {
    $controller = new \App\Controller\NotificacionController();
    $controller->marcarTodasLeidas();
    exit;
}

elseif ($route === '/notificaciones/eliminar') {
    $controller = new \App\Controller\NotificacionController();
    $controller->eliminar();
    exit;
}

elseif ($route === '/notificaciones/checkVencimientos') {
    $controller = new \App\Controller\NotificacionController();
    $controller->checkVencimientos();
    exit;
}
elseif ($route === '/reportes/exportar') {
    $controller = new \App\Controller\ReporteController();
    $controller->exportarExcel();
    exit;
}
elseif ($route === '/reportes/api/datos') {
    $controller = new \App\Controller\ReporteController();
    $controller->obtenerDatosGrafico();
    exit;
}

elseif ($route === '/configuracion/guardar' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$accesoConfiguracionRutas) {
        http_response_code(403);
        header("Location: /");
        exit;
    }
    $controller = new \App\Controller\ConfiguracionController();
    $controller->guardar();
    exit;
}
elseif ($route === '/economico/pdf') {
    $controller = new \App\Controller\ReporteEconomicoController();
    $controller->exportarPDF();
    exit;
}
elseif ($route === '/prestamos/unidades-disponibles') {
    $controller = new \App\Controller\PrestamoController();
    $controller->obtenerUnidadesDisponibles();
    exit;
}
elseif ($route === '/inventario/fisico/unidades-disponibles') {
    $controller = new \App\Controller\InventarioFisicoController();
    $controller->obtenerUnidadesDisponibles();
    exit;
}
elseif ($route === '/alquileres/unidades-disponibles') {
    $controller = new \App\Controller\AlquilerController();
    $controller->obtenerUnidadesDisponibles();
    exit;
}
else if($route === '/pqrs/crear'){
    $controller = new \App\Controller\PqrsController();
    $controller->crear();
    exit;
}
elseif ($route === '/pqrs/gestionar') {
    $controller = new \App\Controller\PqrsController();
    $controller->gestionar();
    exit;
}
elseif ($route === '/pqrs/detalle') {
    $controller = new \App\Controller\PqrsController();
    $controller->detalle();
    exit;
}
else {
    http_response_code(404);
    echo "Página no encontrada";
    exit;
}
$content = ob_get_clean(); //Guardar el modulo a mostrar

include __DIR__ . '/../src/View/Layout/Master.php';
?>
