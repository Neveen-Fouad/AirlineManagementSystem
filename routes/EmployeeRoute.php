<?php
require_once "../db.php";
require_once "../controllers/EmployeeController.php";

$method = $_SERVER['REQUEST_METHOD'];
$path = $_SERVER['PATH_INFO'];

if ($method == "GET" && $path == "/employees" && isset($_GET['search'])) {
    GetEmployeesByName($connection);
}
elseif ($method == "POST" && $path == "/employees") {
    CreateEmployee($connection);
} 