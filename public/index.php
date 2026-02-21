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

elseif ($route === '/usuarios') {
    $controller = new \App\Controller\UsuarioController();
    $controller->index();
    $modulo = "Control de Usuarios";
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

$content = ob_get_clean(); //Guardar el modulo a mostrar

include __DIR__ . '/../src/View/Layout/Master.php';
?>