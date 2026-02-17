<?php
error_reporting(0);
include "conn.php";
header("Content-Type: application/json");

// Read values from POST
$email = $_POST["email"] ?? "";
$full_name = $_POST["full_name"] ?? "";
$age = $_POST["age"] ?? "";
$gender = $_POST["gender"] ?? "";

if (empty($email) || empty($full_name)) {
    echo json_encode(["status" => "error", "message" => "Missing required fields"]);
    exit;
}

// Update User using prepared statement
$stmt = mysqli_prepare($conn, "UPDATE users SET full_name = ?, age = ?, gender = ? WHERE email = ?");

if (!$stmt) {
    echo json_encode(["status" => "error", "message" => "Database error: Failed to prepare update"]);
    exit;
}

mysqli_stmt_bind_param($stmt, "ssss", $full_name, $age, $gender, $email);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode([
        "status" => "success",
        "message" => "Profile updated successfully",
        "user" => [
            "full_name" => $full_name,
            "email" => $email,
            "age" => $age,
            "gender" => $gender
        ]
    ]);
} else {
    echo json_encode(["status" => "error", "message" => "Update failed: " . mysqli_error($conn)]);
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>
