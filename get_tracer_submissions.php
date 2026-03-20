<?php
/**
 * FETCH SUBMISSIONS
 * Path: /alumni_php/get_tracer_submissions.php
 */

// Silence HTML errors to prevent "Unexpected token <" in Flutter
error_reporting(0);
ini_set('display_errors', 0);

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

// Using your specific port 3307
$conn = new mysqli("localhost", "root", "", "alumni_tracer", 3307);

if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "Connection failed"]);
    exit;
}

// Selecting all records, ordered by latest first
$sql = "SELECT * FROM tracer_responses ORDER BY id DESC";

$result = $conn->query($sql);
$submissions = [];

if ($result) {
    while($row = $result->fetch_assoc()) {
        // --- Numeric Conversions ---
        $row['id'] = isset($row['id']) ? intval($row['id']) : 0;
        $row['age'] = isset($row['age']) ? intval($row['age']) : 0;
        $row['satisfaction'] = isset($row['satisfaction']) ? intval($row['satisfaction']) : 0;
        
        // --- String Safety Fixes ---
        // This ensures "contact_number" exists in the JSON even if NULL in DB
        $row['contact_number'] = $row['contact_number'] ?? "";
        $row['full_name'] = $row['full_name'] ?? "Anonymous";
        
        $submissions[] = $row;
    }
    echo json_encode($submissions);
} else {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => $conn->error]);
}

$conn->close();
?>