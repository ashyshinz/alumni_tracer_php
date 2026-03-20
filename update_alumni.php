<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
include "db.php";

// 1. Read the raw POST data from the request body
$json = file_get_contents('php://input');

// 2. Decode the JSON into an associative array
$data = json_decode($json, true);

// 3. Check if the keys exist before using them to avoid warnings
$id = isset($data['id']) ? $data['id'] : null;
$status = isset($data['status']) ? $data['status'] : null;
$program = isset($data['program']) ? $data['program'] : null;

if ($id && $status && $program) {
    // Use prepared statements or escape strings to prevent SQL Injection
    $id = mysqli_real_escape_string($conn, $id);
    $status = mysqli_real_escape_string($conn, $status);
    $program = mysqli_real_escape_string($conn, $program);

    $sql = "UPDATE users SET status='$status', program='$program' WHERE id='$id'";

    if (mysqli_query($conn, $sql)) {
        echo json_encode(["success" => true]);
    } else {
        echo json_encode(["success" => false, "error" => mysqli_error($conn)]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Missing required fields"]);
}
?>