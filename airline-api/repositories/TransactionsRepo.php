<?php

function GetAllTransactions($conn){
   $query="SELECT * FROM transactions ORDER BY transaction_id DESC";
    $getAll=$conn->prepare($query);
    $getAll->execute();
    return $getAll->fetchAll(PDO::FETCH_ASSOC);
}

function GetTransactionById($conn , $id){
     $query="SELECT * FROM transactions WHERE transaction_id = ?";
    $getById=$conn->prepare($query);
    $getById->execute([$id]);
    return $getById->fetch(PDO::FETCH_ASSOC);
}
   
function UpdateAirlineBalance($conn , $id , $newBalance){
    $update=$conn->prepare("UPDATE airlines SET current_balance = ? WHERE airline_id = ?");
    $update->execute([$newBalance, $id]);
    return $update->rowCount() >0;
}

function DeleteTransaction($conn , $id){
    $delete=$conn->prepare("DELETE FROM transactions WHERE transaction_id = ?");
    $delete->execute([$id]);
    return $delete->rowCount() >0;
}