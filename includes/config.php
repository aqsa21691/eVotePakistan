<?php

// ================================
// Database Configuration
// ================================

$host = "localhost";
$dbname = "evotepakistan";
$username = "root";
$password = "";

// ================================
// Create Database Connection
// ================================

try {

    $conn = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8",
        $username,
        $password
    );

    // Enable Exception Mode
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

}
catch(PDOException $e){

    die("Database Connection Failed : " . $e->getMessage());

}

?>