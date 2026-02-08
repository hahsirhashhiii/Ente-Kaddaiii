<?php
// Database Configuration
$servername = "localhost";
$username = "root";
$password = ""; 
$dbname = "fashion_db";

// Create Connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check Connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set Charset to UTF-8 for special characters
mysqli_set_charset($conn, "utf8");
?>
