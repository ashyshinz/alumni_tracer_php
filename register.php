<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') { exit; }

header("Content-Type: application/json");
include "db.php";

// 1. Read the input stream
$json = file_get_contents("php://input");

// 2. Decode the JSON (Only do this once!)
$data = json_decode($json, true);

// 3. Extract fields safely
$name     = trim($data['name'] ?? '');
$email    = trim($data['email'] ?? '');
$password = $data['password'] ?? '';
$program  = trim($data['program'] ?? '');
$year     = trim($data['year_graduated'] ?? '');

// Validate all fields
if (empty($name) || empty($email) || empty($password) || empty($program) || empty($year)) {
    echo json_encode(["status" => "error", "message" => "Missing fields"]);
    exit;
}

// Check if email already exists
$check = $conn->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
$check->bind_param("s", $email);
$check->execute();
$result = $check->get_result();

if ($result->num_rows > 0) {
    echo json_encode(["status" => "error", "message" => "Email already registered"]);
    exit;
}

// Insert new user as 'pending'
$insert = $conn->prepare(
    "INSERT INTO users (name, email, password, program, year_graduated, status, role) VALUES (?, ?, ?, ?, ?, 'pending', 'alumni')"
);
$insert->bind_param("sssss", $name, $email, $password, $program, $year);

if ($insert->execute()) {
    echo json_encode([
        "status" => "success",
        "message" => "Registration successful. Wait for admin approval.",
        "userId" => $insert->insert_id,
        "role" => "alumni"
    ]);
} else {
    echo json_encode(["status" => "error", "message" => "Database error: " . $conn->error]);
}

$conn->close();
?>