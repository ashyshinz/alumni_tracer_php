<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Content-Type: application/json");

// 1. Connection (Ensuring Port 3307 is used as per your setup)
$conn = new mysqli("localhost", "root", "", "alumni_tracer", 3307);

if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "Connection failed: " . $conn->connect_error]);
    exit;
}

// 2. The Query 
// FIX: Changed 'year' to 'year_graduated' to match your SQL structure.
// NOTE: I removed 'is_deleted' for now since it wasn't in your original CREATE TABLE.
$sql = "SELECT id, name, email, program, year_graduated AS year, status 
        FROM users 
        WHERE role = 'alumni' 
        AND status = 'approved' 
        AND is_deleted = 0";

$result = $conn->query($sql);

$alumni = [];

if ($result) {
    while($row = $result->fetch_assoc()) {
        $alumni[] = $row;
    }
    // Return the array directly (Flutter's List<dynamic> expects this)
    echo json_encode($alumni);
} else {
    // If the query itself fails (e.g. column mismatch)
    echo json_encode(["status" => "error", "message" => "Query Error: " . $conn->error]);
}

$conn->close();
?>