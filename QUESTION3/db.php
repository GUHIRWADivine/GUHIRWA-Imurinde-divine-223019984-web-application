<?php
// db.php - Database Connection

$host = 'localhost';
$dbname = 'horizon_hotel';   // Change if you used a different database name
$username = 'root';          // Change if you have a different MySQL user
$password = '';              // Put your MySQL password here (empty for XAMPP/WAMP default)

try {
    $conn = new mysqli($host, $username, $password, $dbname);
    
    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    // Set charset
    $conn->set_charset("utf8mb4");
    
} catch (Exception $e) {
    die("Database connection error: " . $e->getMessage());
}
?>