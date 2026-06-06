<?php
require_once "../db.php"; 
require_once "../controllers/AirlineController.php";

$method = $_SERVER['REQUEST_METHOD'];
$path = $_SERVER['PATH_INFO']; 

if ($method == "GET" && $path == "/airline" && isset($_GET['id'])) {
    GetAirlineById($connection);
} 
elseif ($method == "GET" && $path == "/airline" && isset($_GET['name'])) {
    GetAirlineByName($connection);
}
elseif ($method == "GET" && $path == "/airline") {
    GetAllAirlines($connection);
} 
elseif ($method == "POST" && $path == "/airline") {
    CreateAirline($connection);
} 
elseif ($method == "PATCH" && $path == "/airline" && isset($_GET['id'])) {
    UpdateAirline($connection);
}
elseif ($method == "DELETE" && $path == "/airline" && isset($_GET['id'])) {
    DeleteAirline($connection);
}
?>