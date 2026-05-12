<?php
// Database connection details
$servername = "localhost";
$username = "vip2";
$password = "Talitonsilva1212@";
$database = "vip2";

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>