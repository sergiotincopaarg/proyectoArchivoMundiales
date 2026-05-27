<?php
session_start();

require_once __DIR__ . '/controllers/PageController.php';

$section = $_GET['seccion'] ?? 'inicio';
$controller = new PageController();

switch ($section) {
    case 'inicio':
        $controller->inicio();
        break;
    case 'mundiales':
        $controller->mundiales();
        break;
    case 'selecciones':
        $controller->selecciones();
        break;
    case 'ranking':
        $controller->ranking();
        break;
    case 'login':
        $controller->login();
        break;
    case 'autenticar':
        $controller->autenticar();
        break;
    case 'logout':
        $controller->logout();
        break;
    case 'admin':
        $controller->admin();
        break;
    case 'guardar-mundial':
        $controller->guardarMundial();
        break;
    case 'actualizar-mundial':
        $controller->actualizarMundial();
        break;
    case 'eliminar-mundial':
        $controller->eliminarMundial();
        break;
    case 'datos-json':
        $controller->datosJson();
        break;
    case 'datos-xml':
        $controller->datosXml();
        break;
    case 'buscar-mundiales':
        $controller->buscarMundiales();
        break;
    default:
        http_response_code(404);
        $controller->notFound();
        break;
}
