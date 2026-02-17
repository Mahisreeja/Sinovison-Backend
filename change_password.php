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
$old_password = $data["old_password"] ?? "";
$new_password = $data["new_password"] ?? "";

// Validation
if ($email === "" || $old_password === "" || $new_password === "") {
    echo json_encode([
        "status" => "error",
        "message" => "All fields are required"
    ]);
    exit;
}

// Check if user exists and get current password hash
$stmt = mysqli_prepare(
    $conn,
    "SELECT id, password_hash FROM users WHERE email = ?"
);
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (!$user = mysqli_fetch_assoc($result)) {
    echo json_encode([
        "status" => "error",
        "message" => "User not found"
    ]);
    exit;
}

// Verify old password
if (!password_verify($old_password, $user["password_hash"])) {
    echo json_encode([
        "status" => "error",
        "message" => "Incorrect old password"
    ]);
    exit;
}

// Hash new password
$new_password_hash = password_hash($new_password, PASSWORD_DEFAULT);

// Update password in database
$update_stmt = mysqli_prepare(
    $conn,
    "UPDATE users SET password_hash = ? WHERE id = ?"
);
mysqli_stmt_bind_param($update_stmt, "si", $new_password_hash, $user["id"]);

if (mysqli_stmt_execute($update_stmt)) {
    echo json_encode([
        "status" => "success",
        "message" => "Password changed successfully"
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Failed to update password"
    ]);
}
?>
