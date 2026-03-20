<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
include "db.php";

// Flutter sends data via POST body
$id = $_POST['id'] ?? null;
$action = $_POST['action'] ?? 'approved'; // 'approved' or 'rejected'

if (!$id) {
    echo json_encode(["status" => "error", "message" => "No ID provided"]);
    exit;
}

// Dynamically set the status based on which button was clicked
$sql = "UPDATE users SET status='$action' WHERE id='$id'";

if (mysqli_query($conn, $sql)) {
    echo json_encode(["success" => true, "status" => "success"]);
} else {
    echo json_encode(["success" => false, "status" => "error"]);
}
?>