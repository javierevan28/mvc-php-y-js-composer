<?php

require_once __DIR__ . '/../controllers/UsuarioController.php';

$controller = new UsuarioController();

$accion = $_GET['action'] ?? 'index';

switch ($accion) {

    case 'crear':
        $controller->crear();
        break;

    case 'editar':
        $controller->editar();
        break;

    case 'eliminar':
        $controller->eliminar();
        break;

    case 'index':
    default:
        $controller->index();
        break;
}