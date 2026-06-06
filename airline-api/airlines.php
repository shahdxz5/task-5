<?php
header('Content-Type: application/json');
require_once __DIR__ . '/helpers/response.php';
require_once __DIR__ . '/controllers/AirlinesController.php';
$method     = $_SERVER['REQUEST_METHOD'];
$controller = new AirlinesController();

try {
    switch ($method) {
        case 'GET':
            if (isset($_GET['id'])) {
                $controller->getById((int)$_GET['id']);
            } elseif (isset($_GET['name'])) {
                $controller->getByName(trim($_GET['name']));
            } else {
                $controller->getAll();
            }
            break;

        case 'POST':
            $controller->create();
            break;

        case 'PATCH':
            if (!isset($_GET['id'])) error(400, 'Missing airline id in query string');
            $controller->update((int)$_GET['id']);
            break;

        case 'DELETE':
            if (!isset($_GET['id'])) error(400, 'Missing airline id in query string');
            $controller->delete((int)$_GET['id']);
            break;

        default:
            error(405, 'Method not allowed');
    }
} catch (Throwable $e) {
    error(500, 'Unexpected error: ' . $e->getMessage());
}
