<?php

function GetAllTransactionsRepo($conn)
{
    $query = "SELECT * FROM transactions ORDER BY transaction_id DESC";
    $getAll = $conn->prepare($query);
    $getAll->execute();
    return $getAll->fetchAll(PDO::FETCH_ASSOC);
}

function GetTransactionByIdRepo($conn, $id)
{
    $query = "SELECT * FROM transactions WHERE transaction_id = ?";
    $getById = $conn->prepare($query);
    $getById->execute([$id]);
    return $getById->fetch(PDO::FETCH_ASSOC);
}

function UpdateAirlineBalanceRepo($conn, $id, $newBalance)
{
    $update = $conn->prepare("UPDATE airlines SET current_balance = ? WHERE airline_id = ?");
    $update->execute([$newBalance, $id]);
    return $update->rowCount() > 0;
}

function DeleteTransactionRepo($conn, $id)
{
    $delete = $conn->prepare("DELETE FROM transactions WHERE transaction_id = ?");
    $delete->execute([$id]);
    return $delete->rowCount() > 0;
}

function GetTransactionsSummaryRepo($conn)
{
    $query = "SELECT transaction_type, COUNT(*) as count, SUM(amount) as total_amount FROM transactions GROUP BY transaction_type";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function GetAirlineForTransactionRepo($conn, $airline_id)
{
    $query = "SELECT * FROM airlines WHERE airline_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->execute([$airline_id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function CreateTransactionRepo($conn, $body)
{
    $query = "INSERT INTO transactions (transaction_type, amount, description, transaction_date, airline_id) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->execute([
        $body['transaction_type'],
        $body['amount'],
        $body['description'] ?? '',
        $body['transaction_date'] ?? date('Y-m-d'),
        $body['airline_id']
    ]);
    return $conn->lastInsertId();
}