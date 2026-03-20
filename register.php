<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') { exit; }

header("Content-Type: application/json");
include "db.php";

$data = json_decode(file_get_contents("php://input"), true);

if (!$data || !isset($data['name']) || !isset($data['email']) || !isset($data['password']) 
    || !isset($data['program']) || !isset($data['year_graduated'])) {
    
    echo json_encode(["status" => "error", "message" => "Missing fields"]);
    exit;
}

$name = trim($data['name']);
$email = trim($data['email']);
$password = $data['password']; // Plain text
$program = trim($data['program']);
$year = trim($data['year_graduated']);

// Check if email already exists
$check = $conn->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
$check->bind_param("s", $email);
$check->execute();
if ($check->get_result()->num_rows > 0) {
    echo json_encode(["status" => "error", "message" => "Email already registered"]);
    exit;
}

// Insert new user as 'pending'
$insert = $conn->prepare("INSERT INTO users (name, email, password, program, year_graduated, status, role) VALUES (?, ?, ?, ?, ?, 'pending', 'alumni')");
$insert->bind_param("sssss", $name, $email, $password, $program, $year);

if ($insert->execute()) {
    echo json_encode(["status" => "success", "message" => "Registration successful. Wait for approval."]);
} else {
    echo json_encode(["status" => "error", "message" => "Database error"]);
}
?>