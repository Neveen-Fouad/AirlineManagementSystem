<?php

REQUIRE_ONCE "../db.php";
REQUIRE_ONCE "../controllers/TransactionsController.php";
$method = $_SERVER['REQUEST_METHOD'];
$path = $_SERVER['PATH_INFO'];

if ($method == "GET" && $path == "/transactions") {
    GetTransactions($connection);
}
elseif ($method == "POST" && $path == "/transactions") {
    CreateTransaction($connection);
}
elseif ($method == "GET" && $path == "/transactions_summary") {
    GetSummary($connection);
}