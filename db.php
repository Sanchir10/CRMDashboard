<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "crm";

// Step 1: Connect without selecting DB first
$conn = new mysqli($servername, $username, $password);

// Check initial connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Step 2: Create DB if it doesn't exist
$sql = "CREATE DATABASE IF NOT EXISTS `$database`";
if ($conn->query($sql) !== true) {
    die("Error creating database: " . $conn->error);
}

// Step 3: Select the database
$conn->select_db($database);
?>

