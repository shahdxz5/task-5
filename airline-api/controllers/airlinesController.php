<?php
require __DIR__ . "/../repositories/airlineRepo.php";
require __DIR__ . "/../helpers/response.php";
function GetAirlines($connection)
{
    if (isset($_GET["name"])) {
        $name = $_GET["name"];
        $result = GetAirlineByNameRepo($connection, $name);
    } else {
        $result = GetAllAirlinesRepo($connection);
    }
    if ($result) {
        response(200, "airlines retrieved successfully", $result);
    } else {
        response(404, "no airlines to get");
    }
}

function GetAirlineById($connection)
{
    $id = $_GET["id"];

    $airline = GetAirlineByIdRepo($connection, $id);

    if ($airline == null) {
        response(404, "airline not found");
    }
    response(200, "airline retrieved", $airline);
}

function UpdateAirline($connection)
{
    $id = $_GET["id"];

    $data = json_decode(file_get_contents("php://input"), true);

    if (empty($data)) {
        response(400, "all fields required");
    }
     $airline = GetAirlineByIdRepo($connection, $id);

    if ($airline == null) {
        response(404, "airline not found");
    }

    $name = $data["airline_name"] ?? $airline["airline_name"];
    $address = $data["address"] ?? $airline["address"];
    $contact_person = $data["contact_person"] ?? $airline["contact_person"];
    $phone_number = $data["phone_number"] ?? $airline["phone_number"];
    $current_balance = $data["current_balance"] ?? $airline["current_balance"];

    $result = UpdateAirlineRepo($connection,$id, $name, $address, $contact_person,$phone_number,$current_balance);

    if ($result) {
        response(200, "airline updated");
    } else {
        response(500, "airline couldn't be updated");
    }
}

function DeleteAirline($connection)
{
    $id = $_GET["id"];

    try {
        $result = DeleteAirlineRepo($connection, $id);

        if ($result) {
            response(200, "airline deleted");
        } else {
            response(404, "airline not found");
        }
    } catch (PDOException $e) {
        if ($e->getCode() == '23000' || strpos($e->getMessage(), '1451') !== false) {
            response(400, "Cannot delete airline: it has associated aircraft, employees, or transactions.");
        }
        response(500, "Database error: " . $e->getMessage());
    }
}

function CreateAirline($connection)
{
    $body = getRequestBody();
    if (empty($body)) {
        response(400, "all fields required");
    }
    $name = $body["airline_name"] ?? null;
    $address = $body["address"] ?? null;
    $contact_person = $body["contact_person"] ?? null;
    $phone_number = $body["phone_number"] ?? null;
    $current_balance = $body["current_balance"] ?? 0;

    if (!$name || !$address || !$contact_person || !$phone_number) {
        response(400, "missing required fields");
    }

    $newId = CreateAirlineRepo($connection, $name, $address, $contact_person, $phone_number, $current_balance);
    if ($newId) {
        $airline = GetAirlineByIdRepo($connection, $newId);
        response(201, "airline created", $airline);
    } else {
        response(500, "airline couldn't be created");
    }
}