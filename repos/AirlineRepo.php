<?php
function GetAll($connection) {
    $query = "SELECT * FROM airlines";
    $get_all = $connection->prepare($query);
    $get_all->execute();
    return $get_all->fetchAll(PDO::FETCH_ASSOC);
}

function GetById($connection, $id) {
    $query = "SELECT * FROM airlines WHERE id = ?";
    $get_by_id = $connection->prepare($query);
    $get_by_id->execute([$id]);
    return $get_by_id->fetch(PDO::FETCH_ASSOC);
}

function GetByName($connection, $name) {
    $query = "SELECT * FROM airlines WHERE name = ?";
    $get_by_name = $connection->prepare($query);
    $get_by_name->execute([$name]);
    return $get_by_name->fetch(PDO::FETCH_ASSOC);
}

function Create($connection, $name, $phone, $balance, $address, $contact_person) {
    $query = "INSERT INTO airlines VALUES (null,?, ?, ?, ?, ?)";
    $create = $connection->prepare($query);
    return $create->execute([$name, $phone, $balance, $address, $contact_person]);
}

function Update($connection, $id, $name, $phone, $balance, $address, $contact_person) {
    $query = "UPDATE airlines SET name = ?, phone = ?, balance = ?, address = ?, contact_person = ? WHERE id = ?";
    $update = $connection->prepare($query);
    $update->execute([$name, $phone, $balance, $address, $contact_person, $id]);
    return $update->rowCount() > 0;
}

function Delete($connection, $id) {
    $query = "DELETE FROM airlines WHERE id = ?";
    $delete = $connection->prepare($query);
    $delete->execute([$id]);
    return $delete->rowCount() > 0;
}
?>