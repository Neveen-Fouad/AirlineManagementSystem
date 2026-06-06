<?php
function GetAllTransactions($connection) {
    $query = "SELECT * FROM transactions";
    $get_all = $connection->prepare($query);
    $get_all->execute();
    return $get_all->fetchAll(PDO::FETCH_ASSOC);
}

function ProcessTransaction($connection, $airline_id, $type, $amount, $description, $date) {
    try {
        $connection->beginTransaction();
        $checkAirline = $connection->prepare("SELECT id, balance FROM airlines WHERE id = ?");
        $checkAirline->execute([$airline_id]);
        if ($checkAirline->rowCount() == 0) {
            response(404, "Airline not found");
        }
        $airline = $checkAirline->fetch(PDO::FETCH_ASSOC);
        if ($type === 'buy' && $airline['balance'] < $amount) {
            response(400, "Insufficient funds for this transaction");
        }
        $insertQuery = "INSERT INTO transactions (airline_id, type, amount, description, date) VALUES (?, ?, ?, ?, ?)";
        $insert = $connection->prepare($insertQuery);
        $insert->execute([$airline_id, $type, $amount, $description, $date]);

        if ($type === 'sell') {
            $updateQuery = "UPDATE airlines SET balance = balance + ? WHERE id = ?";
        } else {
            $updateQuery = "UPDATE airlines SET balance = balance - ? WHERE id = ?";
        }
        $update = $connection->prepare($updateQuery);
        $update->execute([$amount, $airline_id]);

        $connection->commit();
        return true;

    } catch (Exception $e) {
       echo  $e->getMessage();
      $connection->rollback();
    }
}

function GetTransactionsSummary($connection){
    $query = "SELECT 
        airline_id,
        SUM(IF(type = 'buy', amount, 0)) AS total_buy,
        SUM(IF(type = 'sell', amount, 0)) AS total_sell
       FROM transactions
       GROUP BY airline_id";
    $get_summary = $connection->prepare($query);
    $get_summary->execute();
    return $get_summary->fetchAll(PDO::FETCH_ASSOC);

}