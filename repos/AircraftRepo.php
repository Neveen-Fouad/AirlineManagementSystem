<?php
function GetAll($connection) {
    $query = "SELECT * FROM aircraft";
    $get_all = $connection->prepare($query);
    $get_all->execute();
    return $get_all->fetchAll(PDO::FETCH_ASSOC);
}

function Create($connection, $model, $capacity, $AirlineId) {
    $query = "INSERT INTO aircraft VALUES (null, ?, ?, ?)";
    $create = $connection->prepare($query);
    return $create->execute([$model, $capacity, $AirlineId]);
}