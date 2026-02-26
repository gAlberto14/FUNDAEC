<?php
session_start(); 


spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $base_dir = __DIR__ . '/../src/';
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) return;
    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
    if (file_exists($file)) require $file;
});

$full_route = $_SERVER['REQUEST_URI'] ?? '/';
$route = explode('?', $full_route)[0];


if ($route === '/auth/login' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller = new \App\Controller\AuthController();
    $controller->login(); 
    exit;
}

if ($route === '/logout') {
    session_destroy();
    header("Location: /");
    exit;
}

if (!isset($_SESSION['user_id'])) {
    include __DIR__ . '/../src/View/login.php';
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

else if($route === '/alquiler') {
    $controller = new \App\Controller\AlquilerController();
    $controller->index();
    $modulo = "Alquileres";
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
    $controller = new \App\Controller\UsuarioController();
    $controller->guardar();
    exit; 
}

elseif ($route === '/usuarios/cambiarEstado') {
    $controller = new \App\Controller\UsuarioController();
    $controller->cambiarEstado();
    exit; 
}

elseif ($route === '/roles/guardar') {
    $controller = new \App\Controller\RolController();
    $controller->guardarRol();
    exit; 
}

elseif($route === '/roles/actualizar') {
    $controller = new \App\Controller\RolController();
    $controller->actualizarRol();
    exit; 
}

elseif ($route === '/permisos/guardar') {
    $controller = new \App\Controller\PermisoController();
    $controller->guardarPermiso();
    exit; 
}

elseif($route === '/permisos/actualizar') {
    $controller = new \App\Controller\PermisoController();
    $controller->actualizarPermiso();
    exit; 
}
elseif ($route === '/inventario/fisico/guardar') {
    $controller = new \App\Controller\InventarioFisicoController();
    $controller->guardarActivoFisico();
    exit; 
}
else if($route === '/inventario/digital/guardar') {
    $controller = new \App\Controller\InventarioDigitalController();
    $controller->guardarActivoDigital();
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