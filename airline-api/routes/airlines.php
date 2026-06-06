<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../controllers/AirlineController.php';

$path = $_SERVER["PATH_INFO"] ?? "/";
$method = $_SERVER["REQUEST_METHOD"];

if ($method == "GET" && $path == "/airlines") {
    GetAllAirlines($connection);
} elseif ($method == "GET" && $path == "/airlines" && isset($_GET["id"])) {
    GetAirlineById($connection);
} elseif ($method == "GET" && $path == "/airlines" && isset($_GET["name"])) {
    GetAirlineByName($connection);
} elseif ($method == "POST" && $path == "/airlines") {
    CreateAirline($connection);
} elseif ($method == "PATCH" && $path == "/airlines" && isset($_GET["id"])) {
    UpdateAirline($connection);
} elseif ($method == "DELETE" && $path == "/airlines" && isset($_GET["id"])) {
    DeleteAirline($connection);
} else {
    response(405, "Method not allowed");
}
