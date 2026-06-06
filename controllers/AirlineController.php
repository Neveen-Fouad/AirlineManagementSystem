<?php
require_once "../repos/AirlineRepo.php";
require_once "../helper/response.php";

function GetAllAirlines($connection) {
    $airlines = GetAll($connection);
    response(200, "Airlines retrieved successfully", $airlines);
}

function GetAirlineById($connection) {
    $id = $_GET['id'];
    $airline = GetById($connection, $id);
    
    if ($airline == null) {
        response(404, "Airline not found");
    }
    response(200, "Airline retrieved", $airline);
}

function GetAirlineByName($connection) {
    $name = $_GET['name'];
    $airline = GetByName($connection, $name);

    if ($airline == null) {
        response(404, "Airline not found");
    }
    response(200, "Airline retrieved", $airline);
}

function CreateAirline($connection) {
    $data = json_decode(file_get_contents("php://input"), true);
    $name = $data['name'];
    $phone = $data['phone'];
    $balance = $data['balance'];
    $address = $data['address'];
    $contact_person = $data['contact_person'];
    if (empty($name) || empty($phone) || empty($balance) || empty($address) || empty($contact_person)) {
        response(422, "Please fill all required fields");
    }
    $result = Create($connection, $name, $phone, $balance, $address, $contact_person);

    if ($result) {
        response(201, "Airline created successfully");
    } else {
        response(500, "Airline could not be created");
    }
}

// function CreateAirline($connection) {
//     $data = json_decode(file_get_contents("php://input"), true);
//     $name = $data['name'];
//     $phone = $data['phone'];
//     $balance = $data['balance'];
//     $address = $data['address'];
//     $contact_person = $data['contact_person'];
    
//     if (empty($name) || empty($phone) || empty($balance) || empty($address) || empty($contact_person)) {
//         response(422, "Please fill all required fields");
//     }
    
//     try {
//         Create($connection, $name, $phone, $balance, $address, $contact_person);
//          response(201, "Airline created successfully");
//     } catch (PDOException $e) {
//         response(500, "Airline could not be created: " . $e->getMessage());
//     }
// }

function UpdateAirline($connection) {
    $id = $_GET['id'];
    $data = json_decode(file_get_contents("php://input"), true);

    if (empty($data)) {
        response(400, "Please provide at least one field to update");
    }

    $airline = GetById($connection, $id);

    if ($airline == null) {
        response(404, "Airline not found");
    }

    $name = $data['name'] ?? $airline['name'];
    $phone = $data['phone'] ?? $airline['phone'];
    $balance = $data['balance'] ?? $airline['balance'];
    $address = $data['address'] ?? $airline['address'];
    $contact_person = $data['contact_person'] ?? $airline['contact_person'];

    $result = Update($connection, $id, $name, $phone, $balance, $address, $contact_person);

    if ($result) {
        response(200, "Airline updated successfully");
    } else {
        response(500, "Airline couldn't be updated");
    }
    // try {
    //    Update($connection, $id, $name, $phone, $balance, $address, $contact_person);
    //     response(200, "Airline updated successfully");
    // } catch (PDOException $e) {
    //     response(500, "Airline couldn't be updated: " . $e->getMessage());
    // }
}

function DeleteAirline($connection) {
    $id = $_GET['id'];
    
    $result = Delete($connection, $id);
    
    if ($result) {
        response(204, "Airline deleted");
    } else {
        response(500, "Airline could not be deleted or does not exist");
    }
}
?>