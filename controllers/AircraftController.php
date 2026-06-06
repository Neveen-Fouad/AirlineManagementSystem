<?php
require_once "../repos/AircraftRepo.php";
require_once "../helper/response.php";
function GetAllAircrafts($connection) {
    $aircrafts = GetAll($connection);
    response(200, "Aircrafts retrieved successfully", $aircrafts);
}
function CreateAircraft($connection) {
    $data = json_decode(file_get_contents("php://input"), true);
    $model = $data['model'];
    $capacity = $data['capacity'];
    $AirlineId = $data['airline_id'];
    if (empty($model) || empty($capacity) || empty($AirlineId)) {
        response(422, "Please fill all required fields");
    }
    $result = Create($connection, $model, $capacity, $AirlineId);

    if ($result) {
        response(201, "Aircraft created successfully");
    } else {
        response(500, "Aircraft could not be created");
    }
}
