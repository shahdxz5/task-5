<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../controllers/RoutesController.php';

$path = $_SERVER["PATH_INFO"] ?? "/";
$method = $_SERVER["REQUEST_METHOD"];

if ($method == "GET" && ($path == "/routes" || $path == "/")) {
    GetAllRoutes($connection);
} elseif ($method == "POST" && ($path == "/routes" || $path == "/")) {
    CreateRoute($connection);
} elseif ($method == "POST" && ($path == "/assign-route" || $path == "/assign-route")) {
    AssignRouteToAircraft($connection);
} else {
    response(405, "Method not allowed");
}