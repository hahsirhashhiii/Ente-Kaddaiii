<?php
// Database connection variables
$host = "127.0.0.1"; // Use 127.0.0.1 for KSWEB compatibility
$user = "root";      // Default username
$pass = "root";          // Default password is empty
$db   = "fashion_hub_db"; // Your database name

// Create connection
$conn = mysqli_connect($host, $user, $pass, $db);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
