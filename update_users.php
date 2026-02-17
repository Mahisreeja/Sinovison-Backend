<?php
require "conn.php";

$email = $_POST["email"];
$full_name = $_POST["full_name"];
$age = $_POST["age"];
$gender = $_POST["gender"];

$sql = "UPDATE users SET full_name = '$full_name', age = '$age', gender = '$gender' WHERE email = '$email'";

if ($conn->query($sql) === TRUE) {
    echo "Update successful";
} else {
    echo "Error updating record: " . $conn->error;
}

$conn->close();
?>
