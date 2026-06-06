<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../controllers/EmployeesController.php';

$path = $_SERVER["PATH_INFO"] ?? "/";
$method = $_SERVER["REQUEST_METHOD"];

if ($method == "GET" && ($path == "/employees" || $path == "/") && isset($_GET["name"])) {
    GetEmployeesByName($connection);
} elseif ($method == "POST" && ($path == "/employees" || $path == "/")) {
    CreateEmployee($connection);
} else {
    response(405, "Method not allowed");
}

