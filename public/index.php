<?php
mb_internal_encoding('UTF-8');
header('Content-Type: text/html; charset=UTF-8');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: strict-origin-when-cross-origin');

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

$esHttps = (!empty($_SERVER['HTTPS']) && strtolower((string) $_SERVER['HTTPS']) !== 'off')
    || strtolower((string) ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https'
    || (int) ($_SERVER['SERVER_PORT'] ?? 0) === 443;

$cookieSecureEnv = strtolower(trim((string) getenv('SESSION_COOKIE_SECURE')));
if ($cookieSecureEnv === '' || $cookieSecureEnv === 'auto') {
    $cookieSecure = $esHttps;
} else {
    $cookieSecure = filter_var($cookieSecureEnv, FILTER_VALIDATE_BOOLEAN);
}

ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');
ini_set('session.cookie_httponly', '1');
ini_set('session.gc_maxlifetime', '86400');

session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'domain' => '',
    'secure' => $cookieSecure,
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_name('SGI_SESSION');
session_start();

$cerrarSesion = static function (): void {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires' => time() - 42000,
            'path' => $params['path'],
            'domain' => $params['domain'],
            'secure' => $params['secure'],
            'httponly' => $params['httponly'],
            'samesite' => $params['samesite'] ?? 'Lax',
        ]);
    }
    session_destroy();
};

$full_route = $_SERVER['REQUEST_URI'] ?? '/';
$route = explode('?', $full_route)[0];

$metodoHttp = strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET'));
if (!in_array($metodoHttp, ['GET', 'HEAD', 'OPTIONS'], true)) {
    if (!\App\Security\Csrf::validateRequest()) {
        http_response_code(419);

        $esAjax = strtolower((string) ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '')) === 'xmlhttprequest'
            || stripos((string) ($_SERVER['HTTP_ACCEPT'] ?? ''), 'application/json') !== false;

        if ($esAjax) {
            header('Content-Type: application/json; charset=UTF-8');
            echo json_encode([
                'success' => false,
                'message' => 'La sesion expiro o el formulario perdio validez. Recargue la pagina e intente de nuevo.',
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        if ($route === '/auth/login') {
            header('Location: /?error=csrf');
            exit;
        }

        echo '<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><title>Sesion expirada</title></head>'
            . '<body style="font-family: sans-serif; padding: 2rem;"><h1>Sesion expirada</h1>'
            . '<p>El formulario perdio validez. Recargue la pagina e intente de nuevo.</p>'
            . '<p><a href="/">Volver al inicio</a></p></body></html>';
        exit;
    }
}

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
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header("Location: /");
        exit;
    }

    $cerrarSesion();
    header("Location: /");
    exit;
}

if ($route === '/privacidad') {
    include __DIR__ . '/../src/View/Privacidad.php';
    exit;
}

$esAjaxRequest = strtolower((string) ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '')) === 'xmlhttprequest'
    || stripos((string) ($_SERVER['HTTP_ACCEPT'] ?? ''), 'application/json') !== false;

if (!isset($_SESSION['user_id'])) {
    if ($esAjaxRequest) {
        http_response_code(401);
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode(['success' => false, 'message' => 'La sesión no está activa.']);
        exit;
    }

    include __DIR__ . '/../src/View/Login.php';
    exit;
}
if (!isset($_SESSION['user_role'])) {
    $cerrarSesion();

    if ($esAjaxRequest) {
        http_response_code(401);
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode(['success' => false, 'message' => 'La sesión no es válida.']);
        exit;
    }

    header("Location: /?error=sesion");
    exit;
}

$tiempoMaximoSesion = max(5, (int) ($_SESSION['session_timeout_minutes'] ?? 60));
if (isset($_SESSION['last_activity'])
    && (time() - (int) $_SESSION['last_activity']) > ($tiempoMaximoSesion * 60)
) {
    $cerrarSesion();

    if ($esAjaxRequest) {
        http_response_code(401);
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode(['success' => false, 'message' => 'La sesión expiró por inactividad.']);
        exit;
    }

    header("Location: /?error=sesion");
    exit;
}
$_SESSION['last_activity'] = time();

try {
    $dbSesion = (new \App\Models\Database())->getConnection();
    $cuentaActual = (new \App\Models\Auth($dbSesion))->estadoCuenta((int) $_SESSION['user_id']);
} catch (\Throwable $e) {
    error_log('[SESION] ' . $e->getMessage());
    http_response_code(503);

    if ($esAjaxRequest) {
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode([
            'success' => false,
            'message' => 'No fue posible validar la sesión. Intente de nuevo.',
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    echo '<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><title>Servicio no disponible</title></head>'
        . '<body style="font-family: sans-serif; padding: 2rem;"><h1>Servicio no disponible</h1>'
        . '<p>No fue posible validar la sesión. Intente de nuevo en unos minutos.</p>'
        . '<p><a href="/">Volver al inicio</a></p></body></html>';
    exit;
}

$rolActualizado = $cuentaActual
    ? mb_strtoupper(trim((string) ($cuentaActual['rol_nombre'] ?? '')), 'UTF-8')
    : '';

if (!$cuentaActual || (int) ($cuentaActual['estado'] ?? 0) !== 1 || $rolActualizado === '') {
    $cerrarSesion();

    if ($esAjaxRequest) {
        http_response_code(401);
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode(['success' => false, 'message' => 'La sesión no está activa.']);
        exit;
    }

    header("Location: /?error=sesion");
    exit;
}

$_SESSION['user_role'] = $rolActualizado;
$rolVistaActualizado = mb_convert_case(mb_strtolower($rolActualizado, 'UTF-8'), MB_CASE_TITLE, 'UTF-8');
$_SESSION['user_role_view'] = str_replace(' Y ', ' y ', $rolVistaActualizado);

$rolAcceso = mb_strtoupper(trim((string) ($_SESSION['user_role'] ?? '')), 'UTF-8');
$accesoPqrsRutas = \App\Security\Permisos::permite($rolAcceso, '/pqrs', 'GET');
$accesoUsuariosRutas = \App\Security\Permisos::permite($rolAcceso, '/usuarios', 'GET');
$accesoConfiguracionRutas = \App\Security\Permisos::permite($rolAcceso, '/configuracion', 'GET');

// P1-04: un unico punto de control evita que las vistas o los POST queden abiertos
// a roles que solo deberian consultar.
if (!\App\Security\Permisos::permite($rolAcceso, $route, $metodoHttp)) {
    http_response_code(403);

    if ($esAjaxRequest) {
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode([
            'success' => false,
            'message' => 'No tiene permisos para realizar esta acción.',
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    echo '<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><title>Acceso denegado</title></head>'
        . '<body style="font-family: sans-serif; padding: 2rem;"><h1>Acceso denegado</h1>'
        . '<p>Su rol no tiene permisos para este módulo o acción.</p>'
        . '<p><a href="/">Volver al inicio</a></p></body></html>';
    exit;
}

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
    $modulo = "Gestión de Inventario";
}
elseif ($route === '/catalogos') {
    $controller = new \App\Controller\CatalogoController();
    $controller->index();
    $modulo = "Catálogos Maestros";
}
elseif ($route === '/traslados') {
    $controller = new \App\Controller\TrasladoController();
    $controller->index();
    $modulo = "Traslados de Activos";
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

elseif ($route === '/usuarios/actualizar') {
    if (!$accesoUsuariosRutas) {
        http_response_code(403);
        header("Location: /");
        exit;
    }
    $controller = new \App\Controller\UsuarioController();
    $controller->actualizar();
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
elseif ($route === '/inventario/fisico/actualizar') {
    $controller = new \App\Controller\InventarioFisicoController();
    $controller->actualizarActivoFisico();
    exit;
}
elseif ($route === '/inventario/fisico/novedad') {
    $controller = new \App\Controller\InventarioFisicoController();
    $controller->registrarNovedad();
    exit;
}
elseif ($route === '/inventario/fisico/eliminar') {
    $controller = new \App\Controller\InventarioFisicoController();
    $controller->eliminarActivoFisico();
    exit;
}
elseif ($route === '/catalogos/guardar') {
    $controller = new \App\Controller\CatalogoController();
    $controller->guardar();
    exit;
}
elseif ($route === '/catalogos/eliminar') {
    $controller = new \App\Controller\CatalogoController();
    $controller->eliminar();
    exit;
}
elseif ($route === '/traslados/guardar') {
    $controller = new \App\Controller\TrasladoController();
    $controller->guardar();
    exit;
}
elseif ($route === '/auditoria/exportar') {
    $controller = new \App\Controller\AuditoriaController();
    $controller->exportar();
    exit;
}
elseif ($route === '/inventario/fisico/siguiente-serial') {
    $controller = new \App\Controller\InventarioFisicoController();
    $controller->obtenerSiguienteSerial();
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

elseif ($route === '/notificaciones/marcarRevisada') {
    $controller = new \App\Controller\NotificacionController();
    $controller->marcarRevisada();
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
elseif ($route === '/notificaciones/detalle') {
    $controller = new \App\Controller\NotificacionController();
    $controller->detalleReferencia();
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
elseif ($route === '/economico/imprimir') {
    $controller = new \App\Controller\ReporteEconomicoController();
    $controller->imprimir();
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
