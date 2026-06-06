<?php
require_once "../repos/EmployeeRepo.php";
require_once "../helper/response.php";

function GetEmployeesByName($connection){
      $name = $_GET["search"];
      $result = GetByName($connection,$name);
    if($result){
    response(200, "employees retrieved successfully" , $result);
    }else{
       response(404, " no employees to get" );
    }
}
 function CreateEmployee($connection){
    $data = json_decode(file_get_contents("php://input"), true);
    $name = $data["name"];
    $position = $data["position"];
    $gender = $data["gender"];
    $airline_id = $data["airline_id"];
    if(empty($name) || empty($position) || empty($gender) || empty($airline_id)){
        response(422, "Please fill all required fields");
    }
    $result = CreateEmp($connection, $name, $position, $gender, $airline_id);
    if ($result) {
        response(201, "Employee created successfully");
    } else {
        response(500, "Failed to create employee");
    }
    }