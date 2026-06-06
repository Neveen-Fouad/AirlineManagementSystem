<?php
require_once "../db.php";
require_once "../controllers/AircraftController.php";
$method = $_SERVER['REQUEST_METHOD'];
$path = $_SERVER['PATH_INFO'];
if ($method == "GET" && $path == "/aircraft") {
    GetAllAircrafts($connection);
}
elseif ($method == "POST" && $path == "/aircraft") {
    CreateAircraft($connection);
}