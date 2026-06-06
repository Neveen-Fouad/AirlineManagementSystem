<?php
require_once "../repos/RoutesRepo.php";
require_once "../helper/response.php";

function GetRoutes($connection) {
    $routes = GetAllRoutes($connection);
    response(200, "Routes retrieved successfully", $routes);
}

function CreateRoutes($connection) {
    $data = json_decode(file_get_contents("php://input"), true);
    $origin = $data['origin'];
    $destination = $data['destination'];
    $distance = $data['distance'];
    $classification = $data['classification'];
    
    if (empty($origin) || empty($destination) || empty($distance) || empty($classification)) {
        response(422, "Please fill all required fields");
    }
    if($classification != "Domestic" && $classification != "International") {
        response(422, "Classification must be either domestic or international");
    }
    
    $result = CreateRoute($connection, $origin, $destination, $distance, $classification);

    if ($result) {
        response(201, "Route created successfully");
    } else {
        response(500, "Route could not be created");
    }
}

function AssignRoute($connection) {
    $data = json_decode(file_get_contents("php://input"), true);
    $aircraft_id = $data['aircraft_id'];
    $route_id = $data['route_id'];
    $dep_datetime = $data['dep_datetime'];
    $arriv_datetime = $data['arriv_datetime'];
    $ticket_price = $data['ticket_price'];
    $no_of_passengers = $data['no_of_passengers'];

    if (empty($aircraft_id) || empty($route_id) || empty($dep_datetime) || empty($arriv_datetime) || empty($ticket_price) || empty($no_of_passengers)) {
        response(422, "Please fill all required fields");
    }
    
    $result = AssignAircraftToRoute($connection, $aircraft_id, $route_id, $dep_datetime, $arriv_datetime, $ticket_price, $no_of_passengers);

    if ($result) {
        response(201, "Aircraft assigned to route successfully");
    } else {
        response(500, "Could not assign aircraft to route");
    }
}
