<?php
$servername = "localhost";
$username   = "root";        // default sa XAMPP
$password   = "";            // default empty
$dbname     = "coffee_shop"; // pangalan ng DB mo

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
