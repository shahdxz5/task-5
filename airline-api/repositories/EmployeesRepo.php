<?php
function GetAllEmployeesRepo($conn){
    $query="SELECT * FROM employees ORDER BY employee_id DESC";
    $getAll=$conn->prepare($query);
    $getAll->execute();
    return $getAll->fetchAll(PDO::FETCH_ASSOC);
}

function GetEmployeeByIdRepo($conn , $id){
    $query="SELECT * FROM employees WHERE employee_id = ?";
    $getById=$conn->prepare($query);
    $getById->execute([$id]);
    return $getById->fetch(PDO::FETCH_ASSOC);
}

function GetEmployeeByNameRepo($conn , $name){
    $query="SELECT * FROM employees WHERE name LIKE ?";
    $getByName=$conn->prepare($query);
    $getByName->execute(["%$name%"]);
    return $getByName->fetchAll(PDO::FETCH_ASSOC);
}

function UpdateEmployeeRepo($conn , $id , $name , $birth_date , $gender , $position , $airline_id){
    $update=$conn->prepare("UPDATE employees SET name=? , birth_date=? , gender=? , position=? , airline_id=? WHERE employee_id=?");
    $update->execute([$name, $birth_date, $gender, $position, $airline_id, $id]);
    return $update->rowCount() >0;
}

function DeleteEmployeeRepo($conn , $id){
    $delete=$conn->prepare("DELETE FROM employees WHERE employee_id=?");
    $delete->execute([$id]);
    return $delete->rowCount() >0;
}

function CreateEmployeeRepo($conn, $name, $birth_date, $gender, $position, $airline_id) {
    $stmt = $conn->prepare("INSERT INTO employees (name, birth_date, gender, position, airline_id) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$name, $birth_date, $gender, $position, $airline_id]);
    return $conn->lastInsertId();
}