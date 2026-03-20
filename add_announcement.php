<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

include 'db.php';

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $json = file_get_contents('php://input');
    $data = json_decode($json, true);

    $title    = $data['title'] ?? "";
    $content  = $data['description'] ?? ""; // Mapping Flutter 'description' to DB 'content'
    $cat      = $data['category'] ?? "General";

    if (!empty($title) && !empty($content)) {
        // Ensure column names match image_c39662.png
        $sql = "INSERT INTO announcements (title, content, category, is_deleted) 
                VALUES (?, ?, ?, 0)";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $title, $content, $cat);
        
        if ($stmt->execute()) {
            echo json_encode(["status" => "success", "message" => "Posted!"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Database Error: " . $stmt->error]);
        }
        $stmt->close();
    } else {
        echo json_encode(["status" => "error", "message" => "Title and description are required."]);
    }
} else {
    // This message will show instead of a blank white screen when visiting in a browser
    echo json_encode([
        "status" => "info",
        "message" => "The API is active. Please send a POST request from Flutter to add data."
    ]);
}

$conn->close();
?>