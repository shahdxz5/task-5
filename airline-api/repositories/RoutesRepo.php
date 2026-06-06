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