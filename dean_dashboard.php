<?php
/**
 * DEAN DASHBOARD: Fetch alumni data & summary metrics
 * Source: tracer_responses
 */

error_reporting(0);
ini_set('display_errors', 0);

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

// DB Connection
$conn = new mysqli("localhost", "root", "", "alumni_tracer", 3306);
if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "Connection failed"]);
    exit;
}

// Get program from query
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

// Map database rows
while ($row = $result->fetch_assoc()) {
    $employment = strtolower($row['employment_status'] ?? 'unemployed');

    $alumni[] = [
        'id' => intval($row['id']),
        'full_name' => $row['full_name'] ?? "Anonymous",
        'program' => $row['program'] ?? "",
        'batch_year' => $row['batch_year'] ?? "",
        'employment_status' => $row['employment_status'] ?? "Unemployed",
        'industry' => $row['industry'] ?? "",
        'employer' => $row['employer'] ?? "",
        'salary' => floatval($row['salary'] ?? 0),
    ];

    $totalAlumni++;
    if ($employment === 'employed') {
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

// Return JSON
echo json_encode([
    "alumni" => $alumni,
    "summary" => $summary
]);

$stmt->close();
$conn->close();
?>