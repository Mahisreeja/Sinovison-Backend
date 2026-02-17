<?php
error_reporting(0);
include "conn.php";
header("Content-Type: application/json");

// Read JSON input
$raw = file_get_contents("php://input");
$data = json_decode($raw, true);

// Fallback to POST form-data
if (!is_array($data)) {
    $data = $_POST;
}

// Validate request method
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid request method"
    ]);
    exit;
}

// Read values
$email = trim($data["email"] ?? "");
$password = $data["password"] ?? "";

// Validation
if ($email === "" || $password === "") {
    echo json_encode([
        "status" => "error",
        "message" => "Email and password are required"
    ]);
    exit;
}

// Check user - ADDED age and gender to SELECT
$stmt = mysqli_prepare(
    $conn,
    "SELECT id, full_name, password_hash, age, gender FROM users WHERE email = ?"
);
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (!$user = mysqli_fetch_assoc($result)) {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid email or password"
    ]);
    exit;
}

// Verify password
if (!password_verify($password, $user["password_hash"])) {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid email or password"
    ]);
    exit;
}

// Start session
session_start();
$_SESSION["user_id"] = $user["id"];
$_SESSION["full_name"] = $user["full_name"];

// Return user data including age and gender
echo json_encode([
    "status" => "success",
    "message" => "Login successful",
    "user" => [
        "id" => $user["id"],
        "full_name" => $user["full_name"],
        "email" => $email,
        "age" => $user["age"],
        "gender" => $user["gender"]
    ]
]);
?>
