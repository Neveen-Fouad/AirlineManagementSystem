<?php
require_once "../repos/TransactionsRepo.php";
require_once "../helper/response.php";

function GetTransactions($connection) {
    $transactions = GetAllTransactions($connection);
    response(200, "Transactions retrieved successfully", $transactions);
}

function CreateTransaction($connection) {
    $data = json_decode(file_get_contents("php://input"), true);

    $airline_id = $data['airline_id'];
    $type = $data['type'];
    $amount = $data['amount'];
    $description = $data['description'];
    $date = $data['date'];

    if (empty($airline_id) || empty($type) || empty($amount) || empty($description) || empty($date)) {
        response(422, "Please fill all required fields");
    }
    if ($type !== 'buy' && $type !== 'sell') {
        response(400, "Type must be exactly 'buy' or 'sell'");
    }

    $result = ProcessTransaction($connection, $airline_id, $type, $amount, $description, $date);

    if ($result) {
            response(201, "Success: Transaction recorded and airline balance updated.");
        }
    else {
        response(500, "Transaction Failed: ");
    }
}

function GetSummary($connection) {
    $summary = GetTransactionsSummary($connection);
    response(200, "Transactions summary retrieved successfully", $summary);
}