<?php
include "conn.php";
header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode(["status" => "error", "message" => "Invalid request method"]);
    exit;
}

$userEmail = $_POST["user_email"] ?? "";
$analysisResult = $_POST["analysis_result"] ?? "";
$confidence = $_POST["confidence"] ?? "";

if (empty($userEmail) || empty($analysisResult) || !isset($_FILES["image"])) {
    echo json_encode(["status" => "error", "message" => "Missing required fields"]);
    exit;
}

// Handle File Upload
$targetDir = "uploads/";
if (!file_exists($targetDir)) {
    mkdir($targetDir, 0777, true);
}

$fileName = time() . "_" . basename($_FILES["image"]["name"]);
$targetFilePath = $targetDir . $fileName;
$fileType = pathinfo($targetFilePath, PATHINFO_EXTENSION);

// Allow certain file formats
$allowTypes = array('jpg', 'png', 'jpeg', 'gif');
if (in_array(strtolower($fileType), $allowTypes)) {
    // Upload file to server
    if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFilePath)) {
        // Insert record into database
        $stmt = mysqli_prepare($conn, "INSERT INTO reports (user_email, image_path, analysis_result, confidence, created_at) VALUES (?, ?, ?, ?, NOW())");
        
        if (!$stmt) {
            echo json_encode(["status" => "error", "message" => "Database error: Reports table might be missing"]);
            exit;
        }
        mysqli_stmt_bind_param($stmt, "sssd", $userEmail, $targetFilePath, $analysisResult, $confidence);
        
        if (mysqli_stmt_execute($stmt)) {
            echo json_encode(["status" => "success", "message" => "Report uploaded successfully", "image_path" => $targetFilePath]);
        } else {
            echo json_encode(["status" => "error", "message" => "Database insertion failed: " . mysqli_error($conn)]);
        }
        mysqli_stmt_close($stmt);
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to upload image"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Only JPG, JPEG, PNG, & GIF files are allowed"]);
}

mysqli_close($conn);
?>
