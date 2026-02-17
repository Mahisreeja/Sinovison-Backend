<?php
include "conn.php";
header("Content-Type: application/json");

// Read values from POST or JSON input
$raw = file_get_contents("php://input");
$data = json_decode($raw, true);

if (!is_array($data)) {
    $data = $_POST;
}

$fullName = trim($data["full_name"] ?? "");
$email = trim($data["email"] ?? "");
$age = trim($data["age"] ?? "");
$gender = trim($data["gender"] ?? "");
$password = $data["password"] ?? "";
$confirmPassword = $data["confirm_password"] ?? "";

// Basic Validation
if (empty($fullName) || empty($email) || empty($password) || empty($age) || empty($gender)) {
    echo json_encode(["status" => "error", "message" => "All fields are required"]);
    exit;
}

if ($password !== $confirmPassword) {
    echo json_encode(["status" => "error", "message" => "Passwords do not match"]);
    exit;
}

// Check if email exists
$checkStmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");

if (!$checkStmt) {
    echo json_encode(["status" => "error", "message" => "Database error: Users table might be missing"]);
    exit;
}
mysqli_stmt_bind_param($checkStmt, "s", $email);
mysqli_stmt_execute($checkStmt);
mysqli_stmt_store_result($checkStmt);

if (mysqli_stmt_num_rows($checkStmt) > 0) {
    echo json_encode(["status" => "error", "message" => "Email already registered"]);
    exit;
}
mysqli_stmt_close($checkStmt);

// Hash Password
$passwordHash = password_hash($password, PASSWORD_DEFAULT);

// Insert User
$stmt = mysqli_prepare($conn, "INSERT INTO users (full_name, email, age, gender, password_hash) VALUES (?, ?, ?, ?, ?)");

if (!$stmt) {
    echo json_encode(["status" => "error", "message" => "Database error: Failed to prepare registration"]);
    exit;
}
mysqli_stmt_bind_param($stmt, "sssss", $fullName, $email, $age, $gender, $passwordHash);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode(["status" => "success", "message" => "Registration successful"]);
} else {
    echo json_encode(["status" => "error", "message" => "Registration failed: " . mysqli_error($conn)]);
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>
