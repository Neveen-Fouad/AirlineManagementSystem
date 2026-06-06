<?php
function GetAllRoutes($connection) {
    $query = "SELECT * FROM routes";
    $get_all = $connection->prepare($query);
    $get_all->execute();
    return $get_all->fetchAll(PDO::FETCH_ASSOC);
}


function CreateRoute($connection, $origin, $destination, $distance, $classification) {
    $query = "INSERT INTO routes VALUES (null,?, ?, ?, ?)";
    $create = $connection->prepare($query);
    return $create->execute([$origin, $destination, $distance, $classification]);
}

function AssignAircraftToRoute($connection,$aircraft_id, $route_id, $dep_datetime, $arriv_datetime,$ticket_price,$no_of_passengers) {
    $query = "INSERT INTO aircraft_routes VALUES (NULL,?, ?, ?, ?, ?, ?)";
    $assign = $connection->prepare($query);
    return $assign->execute([$route_id, $aircraft_id, $dep_datetime, $arriv_datetime, $ticket_price, $no_of_passengers]);
}