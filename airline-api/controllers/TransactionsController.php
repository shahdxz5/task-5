<?php

require_once __DIR__ . '/../repositories/TransactionsRepo.php';
require_once __DIR__ . '/../helpers/response.php';

function GetAllTransactions($conn)
{
    $transactions = GetAllTransactionsRepo($conn);

    if ($transactions) {
        response(200, "transactions retrieved", $transactions);
    } else {
        response(404, "no transactions found");
    }
}

function GetTransactionsSummary($conn)
{
    $summary = GetTransactionsSummaryRepo($conn);

    if ($summary) {
        response(200, "summary retrieved", $summary);
    } else {
        response(404, "no data found");
    }
}
function CreateTransaction($conn)
{
    $body = getRequestBody();

    if (empty($body)) {
        response(400, "all fields required");
    }
    $type = $body['transaction_type'];
    $amount = $body['amount'];
    $airline_id = $body['airline_id'];

    if (!$type || !$amount || !$airline_id) {
        response(400, "missing required fields");
    }

    $conn->beginTransaction();

    $airline = GetAirlineForTransactionRepo($conn, $airline_id);

    if ($airline == null) {
        $conn->rollBack();
        response(404, "airline not found");
    }

    $currentBalance = $airline["current_balance"];

    if ($type == "book") {
        $newBalance = $currentBalance + $amount;
    } else { 
        if ($currentBalance < $amount) {
            $conn->rollBack();
            response(400, "insufficient balance for refund");
        }

        $newBalance = $currentBalance - $amount;
    }
    $body["transaction_type"] = $type;
    $newId = CreateTransactionRepo($conn, $body);
    UpdateAirlineBalanceRepo($conn, $airline_id, $newBalance);

    $conn->commit();

    $transaction = GetTransactionByIdRepo($conn, $newId);

    response(201, "transaction created", $transaction);
}

    