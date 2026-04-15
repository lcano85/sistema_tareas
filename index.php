<?php
require __DIR__ . '/config/database.php';
require __DIR__ . '/app/core/Database.php';
require __DIR__ . '/app/core/Controller.php';
require __DIR__ . '/app/core/Model.php';
require __DIR__ . '/app/repositories/IRepository.php';
require __DIR__ . '/app/repositories/Repository.php';

spl_autoload_register(function ($class) {
    $paths = [
        __DIR__ . '/app/controllers/' . $class . '.php',
        __DIR__ . '/app/services/' . $class . '.php',
        __DIR__ . '/app/repositories/' . $class . '.php',
        __DIR__ . '/app/models/' . $class . '.php'
    ];

    foreach ($paths as $path) {
        if (file_exists($path)) {
            require_once $path;
            return;
        }
    }
});

session_start();

$route = $_GET['route'] ?? 'login';

$publicRoutes = ['login', 'logout'];
if (!in_array($route, $publicRoutes) && empty($_SESSION['user'])) {
    header('Location: index.php?route=login');
    exit;
}

switch ($route) {
    case 'login':
        $controller = new AuthController();
        $controller->login();
        break;
    case 'logout':
        $controller = new AuthController();
        $controller->logout();
        break;
    case 'board':
        $controller = new DashboardController();
        $controller->index();
        break;
    case 'task_create':
    case 'task_edit':
        $controller = new TaskController();
        $controller->form();
        break;
    case 'task_save':
        $controller = new TaskController();
        $controller->save();
        break;
    case 'task_view':
        $controller = new TaskController();
        $controller->detail();
        break;
    case 'task_move':
        $controller = new TaskController();
        $controller->move();
        break;
    case 'task_delete':
        $controller = new TaskController();
        $controller->delete();
        break;
    case 'comment_save':
        $controller = new CommentController();
        $controller->save();
        break;
    case 'admin_users':
    case 'admin_edit_user':
    case 'admin_teams':
    case 'admin_columns':
        $controller = new AdminController();
        $controller->manage();
        break;
    case 'admin_save_user':
    case 'admin_save_team':
    case 'admin_save_column':
    case 'admin_update_column_order':
        $controller = new AdminController();
        $controller->save();
        break;
    default:
        header('HTTP/1.0 404 Not Found');
        echo 'Página no encontrada';
        break;
}
