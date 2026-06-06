<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../controllers/TransactionsController.php';

$path = $_SERVER["PATH_INFO"] ?? "/";
$method = $_SERVER["REQUEST_METHOD"];

if ($method == "GET" && ($path == "/transactions" || $path == "/")) {
    GetAllTransactions($connection);
} elseif ($method == "POST" && ($path == "/transactions" || $path == "/")) {
    CreateTransaction($connection); 
} elseif ($method == "GET" && ($path == "/transactions/summary" || $path == "/summary")) {
    GetTransactionsSummary($connection);
} else {
    response(405, "Method not allowed");
}