<?php

function GetByName($connection, $name) {
    $query = "SELECT * FROM employees WHERE name LIKE ?";
    $get_by_name = $connection->prepare($query);
    $get_by_name->execute(["%$name%"]);
    return $get_by_name->fetchAll(PDO::FETCH_ASSOC);
}

function CreateEmp($connection, $name, $position, $gender, $airline_id) {
    $query = "INSERT INTO employees VALUES (NULL, ?, ?,NULL, ?, ?)";
    $create = $connection->prepare($query);
    return $create->execute([$name, $position, $gender, $airline_id]);
}