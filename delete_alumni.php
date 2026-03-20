<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

// Update these to match your DB settings
$conn = new mysqli("localhost", "root", "", "alumni_tracer", 3307);

if ($conn->connect_error) {
    echo json_encode(["success" => false, "message" => "Connection failed"]);
    exit;
}

// 1. Try to get ID from standard POST
$id = isset($_POST['id']) ? $_POST['id'] : null;

// 2. If POST is empty, try to get ID from JSON input (raw body)
if (!$id) {
    $json = file_get_contents('php://input');
    $data = json_decode($json, true);
    $id = isset($data['id']) ? $data['id'] : null;
}

if ($id) {
    // Sanitize the ID to prevent SQL injection
    $id = $conn->real_escape_string($id);
    
    // SOFT DELETE: Update the is_deleted flag instead of deleting the row
    $sql = "UPDATE users SET is_deleted = 1 WHERE id = '$id'";

    if ($conn->query($sql) === TRUE) {
        echo json_encode(["success" => true, "message" => "Alumni archived"]);
    } else {
        echo json_encode(["success" => false, "message" => "Error: " . $conn->error]);
    }
} else {
    echo json_encode(["success" => false, "message" => "No ID provided"]);
}

$conn->close();
?>