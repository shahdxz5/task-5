<?php
function GetAllAircraftRepo($conn){
    $query="SELECT * FROM aircraft ORDER BY aircraft_id DESC";
    $getAll=$conn->prepare($query);
    $getAll->execute();
    return $getAll->fetchAll(PDO::FETCH_ASSOC);
}

function GetAircraftByIdRepo($conn , $id){
    $query="SELECT * FROM aircraft WHERE aircraft_id = ?";
    $getById=$conn->prepare($query);
    $getById->execute([$id]);
    return $getById->fetch(PDO::FETCH_ASSOC);
}

function UpdateAircraftRepo($conn , $id , $model , $capacity , $airline_id){
    $update=$conn->prepare("UPDATE aircraft SET model=? , capacity=? , airline_id=? WHERE aircraft_id=?");
    $update->execute([$model, $capacity, $airline_id, $id]);
    return $update->rowCount() >0;
}

function DeleteAircraftRepo($conn , $id){
    $delete=$conn->prepare("DELETE FROM aircraft WHERE aircraft_id=?");
    $delete->execute([$id]);
    return $delete->rowCount() >0;
}

function CreateCrewRepo($conn, $major_pilot, $assistant_pilot, $hostess1, $hostess2) {
    $stmt = $conn->prepare("INSERT INTO crews (major_pilot, assistant_pilot, hostess1, hostess2) VALUES (?, ?, ?, ?)");
    $stmt->execute([$major_pilot, $assistant_pilot, $hostess1, $hostess2]);
    return $conn->lastInsertId();
}

function CreateAircraftRepo($conn, $model, $capacity, $airline_id, $crew_id) {
    $stmt = $conn->prepare("INSERT INTO aircraft (model, capacity, airline_id, crew_id) VALUES (?, ?, ?, ?)");
    $stmt->execute([$model, $capacity, $airline_id, $crew_id]);
    return $conn->lastInsertId();
}