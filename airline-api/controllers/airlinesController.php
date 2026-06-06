<?php
require __DIR__ . "/../repositories/airlineRepo.php";
require __DIR__ . "/../helper/response.php";
function GetAirlines($connection)
{
    if (isset($_GET["name"])) {
        $name = $_GET["name"];
        $result = GetAirlinesByName($connection, $name);
    } else {
        $result = GetAllAirlines($connection);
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

    $result = DeleteAirlineRepo($connection, $id);

    if ($result) {
        response(200, "airline deleted");
    } else {
        response(500, "airline cannot be deleted");
    }
}