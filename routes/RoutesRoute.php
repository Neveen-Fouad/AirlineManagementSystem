<?php
require_once "../db.php";
require_once "../controllers/RoutesController.php";
$method = $_SERVER['REQUEST_METHOD'];
$path_info = $_SERVER['PATH_INFO'];

if ($method == "GET" && $path_info == "/routes") {
    GetRoutes($connection);
} 
elseif ($method == "POST" && $path_info == "/routes") {
    CreateRoutes($connection);
}
elseif ($method == "POST" && $path_info == "/assign_route") {
    AssignRoute($connection);
}