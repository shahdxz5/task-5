<?php
require_once __DIR__ . '/../repositories/RoutesRepo.php';
require_once __DIR__ . '/../repositories/AircraftRepo.php';
require_once __DIR__ . '/../helpers/response.php';

function GetAllRoutes($conn)
{
    $routes = GetAllRoutesRepo($conn);

    if ($routes) {
        response(200, "routes retrieved", $routes);
    } else {
        response(404, "no routes found");
    }
}

function CreateRoute($conn)
{
    $body = getRequestBody();

    if (empty($body)) {
        response(400, "all fields required");
    }

    $origin = $body['origin'] ?? null;
    $destination = $body['destination'] ?? null;
    $distance = $body['distance'] ?? null;
    $classification = $body['classification'] ?? null;

    if (!$origin || !$destination || !$distance || !$classification) {
        response(400, "missing required fields");
    }

    $newId = CreateRouteRepo($conn, $origin, $destination, $distance, $classification);

    if ($newId) {
        $route = GetRouteByIdRepo($conn, $newId);
        response(201, "route created", $route);
    } else {
        response(500, "route couldn't be created");
    }
}

function AssignAircraftToRoute($conn)
{
    $body = getRequestBody();

    if (empty($body)) {
        response(400, "all fields required");
    }

    $aircraft_id = $body['aircraft_id'] ?? null;
    $route_id = $body['route_id'] ?? null;
    $departure_datetime = $body['departure_datetime'] ?? null;
    $arrival_datetime = $body['arrival_datetime'] ?? null;
    $passengers_count = $body['passengers_count'] ?? 0;
    $ticket_price = $body['ticket_price'] ?? 0;

    if (!$aircraft_id || !$route_id || !$departure_datetime || !$arrival_datetime) {
        response(400, "missing required fields");
    }

    // Verify aircraft exists
    $aircraft = GetAircraftByIdRepo($conn, $aircraft_id);
    if (!$aircraft) {
        response(404, "aircraft not found");
    }

    // Verify route exists
    $route = GetRouteByIdRepo($conn, $route_id);
    if (!$route) {
        response(404, "route not found");
    }

    $newId = AssignAircraftToRouteRepo($conn, $aircraft_id, $route_id, $departure_datetime, $arrival_datetime, $passengers_count, $ticket_price);

    if ($newId) {
        response(201, "aircraft successfully assigned to route", ["assignment_id" => $newId]);
    } else {
        response(500, "could not assign aircraft to route");
    }
}

function AssignRouteToAircraft($conn)
{
    AssignAircraftToRoute($conn);
}
