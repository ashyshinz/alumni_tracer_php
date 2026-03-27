<?php
/**
 * FETCH SUBMISSIONS FOR DEAN DASHBOARD
 * Supports program filtering and summary metrics
 */

error_reporting(0);
ini_set('display_errors', 0);

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

$conn = new mysqli("localhost", "root", "", "alumni_tracer", 3306);
if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "Connection failed"]);
    exit;
}

// Optional program filter
$program = $_GET['program'] ?? "";

// Prepare SQL
if (!empty($program)) {
    $stmt = $conn->prepare("SELECT * FROM tracer_responses WHERE program = ? ORDER BY id DESC");
    $stmt->bind_param("s", $program);
} else {
    $stmt = $conn->prepare("SELECT * FROM tracer_responses ORDER BY id DESC");
}

$stmt->execute();
$result = $stmt->get_result();
$alumni = [];
$totalAlumni = 0;
$employed = 0;
$unemployed = 0;

while ($row = $result->fetch_assoc()) {
    $row['id'] = intval($row['id']);
    $row['age'] = intval($row['age']);
    $row['satisfaction'] = intval($row['satisfaction']);
    $row['contact_number'] = $row['contact_number'] ?? "";
    $row['full_name'] = $row['full_name'] ?? "Anonymous";
    $row['program'] = $row['program'] ?? "";
    $alumni[] = $row;

    $totalAlumni++;
    if (strtolower($row['employment_status'] ?? '') == 'employed') {
        $employed++;
    } else {
        $unemployed++;
    }
}

// Prepare summary
$summary = [
    "total_alumni" => $totalAlumni,
    "employment_rate" => $totalAlumni > 0 ? round(($employed / $totalAlumni) * 100) : 0,
    "unemployment_rate" => $totalAlumni > 0 ? round(($unemployed / $totalAlumni) * 100) : 0,
    "submissions" => $totalAlumni
];

echo json_encode([
    "alumni" => $alumni,
    "summary" => $summary
]);

$stmt->close();
$conn->close();
?>