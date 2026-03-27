<?php

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../controllers/UsuarioController.php';

session_start();

$accion = $_GET['accion'] ?? 'index';
$controller = new UsuarioController();

switch ($accion) {
    case 'index':
        $controller->index();
        break;
    case 'create':
        $controller->create();
        break;
    case 'edit':
        $controller->edit();
        break;
    case 'show':
        $controller->show();
        break;
    case 'delete':
        $controller->delete();
        break;
    default:
        $controller->index();
        break;
}
