<?php

function GetAllRoutesRepo($conn){
    $query="SELECT * FROM routes ORDER BY route_id DESC";
    $getAll=$conn->prepare($query);
    $getAll->execute();
    return $getAll->fetchAll(PDO::FETCH_ASSOC);
}

function GetRouteByIdRepo($conn , $id){
    $query="SELECT * FROM routes WHERE route_id = ?";
    $getById=$conn->prepare($query);
    $getById->execute([$id]);
    return $getById->fetch(PDO::FETCH_ASSOC);
}

function UpdateRouteRepo($conn , $id , $origin , $destination , $distance , $classification){
    $update=$conn->prepare("UPDATE routes SET origin=? , destination=? , distance=? , classification=? WHERE route_id=?");
    $update->execute([$origin, $destination, $distance, $classification, $id]);
    return $update->rowCount() >0;
}

function DeleteRouteRepo($conn , $id){
    $delete=$conn->prepare("DELETE FROM routes WHERE route_id=?");
    $delete->execute([$id]);
    return $delete->rowCount() >0;
}

function CreateRouteRepo($conn, $origin, $destination, $distance, $classification) {
    $insert = $conn->prepare("INSERT INTO routes (origin, destination, distance, classification) VALUES (?, ?, ?, ?)");
    $insert->execute([$origin, $destination, $distance, $classification]);
    return $conn->lastInsertId();
}

function AssignAircraftToRouteRepo($conn, $aircraft_id, $route_id, $departure_datetime, $arrival_datetime, $passengers_count, $ticket_price) {
    $insert = $conn->prepare("INSERT INTO aircraft_routes (aircraft_id, route_id, departure_datetime, arrival_datetime, passengers_count, ticket_price) VALUES (?, ?, ?, ?, ?, ?)");
    $insert->execute([$aircraft_id, $route_id, $departure_datetime, $arrival_datetime, $passengers_count, $ticket_price]);
    return $conn->lastInsertId();
}