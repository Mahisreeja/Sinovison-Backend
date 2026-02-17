<?php
error_reporting(0);
include "conn.php";
header("Content-Type: application/json");

// Read report ID from POST
$reportId = $_POST["report_id"] ?? "";

if (empty($reportId)) {
    echo json_encode(["status" => "error", "message" => "Report ID is required"]);
    exit;
}

// 1. Get the image path before deleting the record
$getPathStmt = mysqli_prepare($conn, "SELECT image_path FROM reports WHERE id = ?");

if (!$getPathStmt) {
    echo json_encode(["status" => "error", "message" => "Database error: Failed to prepare get path"]);
    exit;
}

mysqli_stmt_bind_param($getPathStmt, "i", $reportId);
mysqli_stmt_execute($getPathStmt);
$result = mysqli_stmt_get_result($getPathStmt);

if ($row = mysqli_fetch_assoc($result)) {
    $imagePath = $row["image_path"];
    
    // 2. Delete the database record
    $deleteStmt = mysqli_prepare($conn, "DELETE FROM reports WHERE id = ?");
    if (!$deleteStmt) {
        echo json_encode(["status" => "error", "message" => "Database error: Failed to prepare delete"]);
        exit;
    }
    
    mysqli_stmt_bind_param($deleteStmt, "i", $reportId);
    
    if (mysqli_stmt_execute($deleteStmt)) {
        // 3. Delete the actual file from storage
        if (file_exists($imagePath)) {
            unlink($imagePath);
        }
        
        echo json_encode(["status" => "success", "message" => "Report deleted successfully"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to delete from database"]);
    }
    
    mysqli_stmt_close($deleteStmt);
} else {
    echo json_encode(["status" => "error", "message" => "Report not found"]);
}

mysqli_stmt_close($getPathStmt);
mysqli_close($conn);
?>
