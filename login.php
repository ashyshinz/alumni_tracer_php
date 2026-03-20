<?php
// 1. HEADERS - MUST BE AT THE VERY TOP
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

// Handle pre-flight request from browser
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    exit;
}

header("Content-Type: application/json");
include "db.php"; 

// 2. GET DATA
$json = file_get_contents("php://input");
$data = json_decode($json, true);

if (!$data) {
    echo json_encode(["status" => "error", "message" => "No data received"]);
    exit;
}

$email = trim($data['email']);
$password = $data['password'];

// 3. QUERY
$stmt = $conn->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($user = $result->fetch_assoc()) {
    // 4. PLAIN TEXT CHECK
    if ($password === $user['password']) {
        if ($user['status'] !== 'approved') {
            echo json_encode(["status" => "error", "message" => "Account pending approval"]);
        } else {
            echo json_encode([
                "status" => "success",
                "role" => $user['role'],
                "name" => $user['name']
            ]);
        }
    } else {
        echo json_encode(["status" => "error", "message" => "Wrong password"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "User not found"]);
}
?>