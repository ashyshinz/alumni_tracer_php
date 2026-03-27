<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

// Handle preflight 'OPTIONS' request
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    exit;
}

header("Content-Type: application/json");
$host = "localhost";
$user = "root";
$password = "";
$database = "alumni_tracer"; // 👉 change if your DB name is different
$port = 3306; // ✅ your MySQL port

$conn = mysqli_connect($host, $user, $password, $database, $port);

if (!$conn) {
    die(json_encode([
        "status" => "error",
        "message" => "Database connection failed"
    ]));
}
?>