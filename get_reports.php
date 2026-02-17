<?php
include "conn.php";
header("Content-Type: application/json");

$userEmail = $_GET["user_email"] ?? "";

if (empty($userEmail)) {
    echo json_encode(["status" => "error", "message" => "Email is required"]);
    exit;
}

$stmt = mysqli_prepare($conn, "SELECT id, image_path, analysis_result, confidence, created_at FROM reports WHERE user_email = ? ORDER BY created_at DESC");

if (!$stmt) {
    echo json_encode(["status" => "error", "message" => "Database error: Reports table might be missing"]);
    exit;
}

mysqli_stmt_bind_param($stmt, "s", $userEmail);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$reports = [];
while ($row = mysqli_fetch_assoc($result)) {
    // Ensure numerical values are correctly typed
    $row['id'] = (int)$row['id'];
    $row['confidence'] = (double)$row['confidence'];
    $reports[] = $row;
}

echo json_encode(["status" => "success", "reports" => $reports]);

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>
