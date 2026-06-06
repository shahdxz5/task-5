<?php
require_once __DIR__ . '/../repositories/EmployeesRepo.php';
require_once __DIR__ . '/../repositories/airlineRepo.php';
require_once __DIR__ . '/../helpers/response.php';

function GetEmployeesByName($conn)
{
    $name = $_GET["name"] ?? null;

    if (!$name) {
        response(400, "name is required");
    }

    $employees = GetEmployeeByNameRepo($conn, $name);

    if ($employees) {
        response(200, "employees retrieved", $employees);
    } else {
        response(404, "no employee found");
    }
}
function CreateEmployee($conn)
{
    $body = getRequestBody();

    if (empty($body)) {
        response(400, "all fields required");
    }
    $name = $body['name'] ?? null;
    $birth_date = $body['birth_date'] ?? null;
    $gender = isset($body['gender']) ? strtolower($body['gender']) : null;
    $position = $body['position'] ?? null;
    $airline_id = $body['airline_id'] ?? null;

   
    if (!$name || !$birth_date || !$gender || !$position || !$airline_id) {
        response(400, "missing required fields");
    }
    $allowedGenders = ["male", "female", "other"];
    $airline = GetAirlineByIdRepo($conn, $airline_id);

    if ($airline == null) {
        response(404, "airline not found");
    }

    $newId = CreateEmployeeRepo(
        $conn,
        $name,
        $birth_date,
        $gender,
        $position,
        $airline_id
    );

    $employee = GetEmployeeByIdRepo($conn, $newId);

    response(201, "employee created", $employee);
}