<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../controllers/AircraftController.php';

$path = $_SERVER["PATH_INFO"] ?? "/";
$method = $_SERVER["REQUEST_METHOD"];

if ($method == "GET" && $path == "/aircraft") {
    GetAllAircraft($connection);
} elseif ($method == "POST" && $path == "/aircraft") {
    CreateAircraft($connection);
} else {
    response(405, "Method not allowed");
}