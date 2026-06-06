<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../controllers/EmployeeController.php';

$path = $_SERVER["PATH_INFO"] ?? "/";
$method = $_SERVER["REQUEST_METHOD"];

if ($method == "GET" && $path == "/employees" && isset($_GET["name"])) {
    GetEmployeeByName($connection);
} elseif ($method == "POST" && $path == "/employees") {
    CreateEmployee($connection);
} else {
    response(405, "Method not allowed");
}
