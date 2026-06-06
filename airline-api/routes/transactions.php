<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../controllers/TransactionController.php';

$path = $_SERVER["PATH_INFO"] ?? "/";
$method = $_SERVER["REQUEST_METHOD"];

if ($method == "GET" && $path == "/transactions") {
    GetAllTransactions($connection);
} elseif ($method == "POST" && $path == "/transactions") {
    CreateTransaction($connection); 

} elseif ($method == "GET" && $path == "/transactions/summary") {
    GetTransactionsSummary($connection);
} else {
    response(405, "Method not allowed");
}