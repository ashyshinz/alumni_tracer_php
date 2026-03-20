<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

$conn = new mysqli("localhost", "root", "", "alumni_tracer", 3307); 

if ($conn->connect_error) {
    echo json_encode(["error" => "Connection failed"]);
    exit;
}

$program = isset($_GET['program']) ? $_GET['program'] : 'BSIT';
$batch = isset($_GET['batch']) ? $_GET['batch'] : '2024';
$status = isset($_GET['status']) ? $_GET['status'] : 'All Status';

// --- UPDATED WITH CORRECT COLUMN NAMES ---
$query = "SELECT u.id, 
          u.name as full_name, 
          u.year_graduated, 
          ts.employment_status, 
          ts.company_name, 
          ts.job_related 
          FROM users u 
          LEFT JOIN tracer_submissions ts ON u.id = ts.alumni_id 
          WHERE u.role = 'alumni' AND u.is_deleted = 0";

if ($program !== 'All') {
    $query .= " AND u.program = '" . $conn->real_escape_string($program) . "'";
}
if ($batch !== 'All') {
    $query .= " AND u.year_graduated = '" . $conn->real_escape_string($batch) . "'";
}
if ($status !== 'All Status') {
    $query .= " AND ts.employment_status = '" . $conn->real_escape_string($status) . "'";
}

$result = $conn->query($query);

$alumni_list = [];
$total_graduates = 0;
$employed_count = 0;
$job_aligned_count = 0;

if ($result) {
    while($row = $result->fetch_assoc()) {
        $total_graduates++;
        if ($row['employment_status'] === 'Employed') $employed_count++;
        if ($row['job_related'] === 'Yes') $job_aligned_count++;

        $alumni_list[] = [
            "name" => $row['full_name'],
            "year" => $row['year_graduated'],
            "status" => $row['employment_status'] ?? 'Not Submitted',
            "company" => $row['company_name'] ?? 'N/A',
            "alignment" => ($row['job_related'] === 'Yes')
        ];
    }
}

$emp_rate = $total_graduates > 0 ? round(($employed_count / $total_graduates) * 100, 1) : 0;
$job_alignment = $employed_count > 0 ? round(($job_aligned_count / $employed_count) * 100) : 0;

echo json_encode([
    "summary" => [
        "total_graduates" => $total_graduates,
        "employed" => $employed_count,
        "employment_rate" => $emp_rate . "%",
        "job_alignment" => $job_alignment . "%"
    ],
    "alumni" => $alumni_list
]);

$conn->close();
?>