<?php
// config/database.php

$servername = "localhost";
$username = "root";       
$password = "";            
$dbname = "primecare_db";  

try {
    // Create connection
    $conn = new mysqli($servername, $username, $password, $dbname);
    
    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    // Set charset to UTF-8
    $conn->set_charset("utf8mb4");
    
    // Enable error reporting for development (disable in production)
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    
} catch (Exception $e) {
    error_log("Database connection failed: " . $e->getMessage());
    die("Database connection error. Please try again later.");
}

// Optional: Set timezone
date_default_timezone_set('Asia/Manila'); // Change to your timezone

// Close connection function
function closeConnection($conn) {
    $conn->close();
}

return $conn;
?>