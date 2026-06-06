<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../controllers/RouteController.php';

$path = $_SERVER["PATH_INFO"] ?? "/";
$method = $_SERVER["REQUEST_METHOD"];
if ($method == "GET" && $path == "/routes") {
    GetAllRoutes($connection);
} elseif ($method == "POST" && $path == "/routes") {
    CreateRoute($connection);

} elseif ($method == "POST" && $path == "/assign-route") {
    AssignRouteToAircraft($connection);
} else {
    response(405, "Method not allowed");
}