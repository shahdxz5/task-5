<?php
function GetAllAirlinesRepo($conn){
    $query="SELECT * FROM airlines ORDER BY airline_id DESC";
    $getAll=$conn->prepare($query);
    $getAll->execute();
    return $getAll->fetchAll(PDO::FETCH_ASSOC);
}
function GetAirlineByIdRepo($conn , $id){
    $query="SELECT * FROM airlines WHERE airline_id = ?";
    $getById=$conn->prepare($query);
    $getById->execute([$id]);
    return $getById->fetch(PDO::FETCH_ASSOC);
}
function GetAirlineByNameRepo($conn , $name){
    $query="SELECT * FROM airlines WHERE airline_name LIKE ?";
    $getByName=$conn->prepare($query);
    $getByName->execute(["%$name%"]);
    return $getByName->fetchAll(PDO::FETCH_ASSOC);
}
function UpdateAirlineRepo($conn , $id , $name , $address , $contact_person , $phone_number , $current_balance){
    $update=$conn->prepare("UPDATE airlines SET airline_name=? , address=? , contact_person=? , phone_number=? , current_balance=? WHERE airline_id=?");
    $update->execute([$name, $address, $contact_person, $phone_number, $current_balance, $id]);
    return $update->rowCount() >0;
}
function DeleteAirlineRepo($conn , $id){
    $delete=$conn->prepare("DELETE FROM airlines WHERE airline_id=?");
    $delete->execute([$id]);
    return $delete->rowCount() >0;
}

function CreateAirlineRepo($conn, $name, $address, $contact_person, $phone_number, $current_balance) {
    $stmt = $conn->prepare("INSERT INTO airlines (airline_name, address, contact_person, phone_number, current_balance) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$name, $address, $contact_person, $phone_number, $current_balance]);
    return $conn->lastInsertId();
}