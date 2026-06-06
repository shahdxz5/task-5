<?php
require_once __DIR__ . '/../repositories/AircraftRepo.php';
require_once __DIR__ . '/../repositories/airlineRepo.php';
require_once __DIR__ . '/../helpers/response.php';

function GetAircraft($conn)
{
    $result = GetAllAircraftRepo($conn);

    if ($result) {
        response(200, "aircraft retrieved", $result);
    } else {
        response(404, "no aircraft found");
    }
}

function CreateAircraft($conn)
{
    $body = getRequestBody();

    if (empty($body)) {
        response(400, "all fields required");
    }

    $model = $body["model"] ?? null;
    $capacity = $body["capacity"] ?? null;
    $airline_id = $body["airline_id"] ?? null;
    $crew = $body["crew"] ?? null;

    if (!$model || !$capacity || !$airline_id) {
        response(400, "missing required fields");
    }

    if (!is_numeric($capacity) || $capacity <= 0) {
        response(400, "capacity must be a positive number");
    }

    $airline = GetAirlineByIdRepo($conn, $airline_id);

    if ($airline == null) {
        response(404, "airline not found");
    }

    $conn->beginTransaction();

    $crew_id = null;

    if ($crew) {

        if (
            empty($crew["major_pilot"]) ||
            empty($crew["assistant_pilot"]) ||
            empty($crew["hostess1"]) ||
            empty($crew["hostess2"])
        ) {
            $conn->rollBack();
            response(400, "invalid crew data");
        }

        $crew_id = CreateCrewRepo(
            $conn,
            $crew["major_pilot"],
            $crew["assistant_pilot"],
            $crew["hostess1"],
            $crew["hostess2"]
        );
    }

    $newId = CreateAircraftRepo(
        $conn,
        $model,
        $capacity,
        $airline_id,
        $crew_id
    );

    $conn->commit();

    $aircraft = GetAircraftByIdRepo($conn, $newId);

    response(201, "aircraft created", $aircraft);
}
