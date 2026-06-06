<?php

$host = "localhost";
$user = "root";
$dbname = "Task5";
$pass   = '';

try {
    $connection = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    $connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
} catch(PDOException $err) {
    echo "Connection failed: " . $err->getMessage();
}

?>