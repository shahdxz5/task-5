<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../controllers/airlinesController.php';

$path = $_SERVER["PATH_INFO"] ?? "/";
$method = $_SERVER["REQUEST_METHOD"];

if ($method == "GET" && ($path == "/airlines" || $path == "/")) {
    if (isset($_GET["id"])) {
        GetAirlineById($connection);
    } else {
        GetAirlines($connection);
    }
} elseif ($method == "POST" && ($path == "/airlines" || $path == "/")) {
    CreateAirline($connection);
} elseif ($method == "PATCH" && ($path == "/airlines" || $path == "/") && isset($_GET["id"])) {
    UpdateAirline($connection);
} elseif ($method == "DELETE" && ($path == "/airlines" || $path == "/") && isset($_GET["id"])) {
    DeleteAirline($connection);
} else {
    response(405, "Method not allowed");
}

