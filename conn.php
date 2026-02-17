<?php
error_reporting(0);
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sinovision";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    header("Content-Type: application/json");
    echo json_encode(["status" => "error", "message" => "Database connection failed"]);
    exit;
}
?>
