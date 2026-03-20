<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

// Use port 3307 as seen in your phpMyAdmin screenshot
$conn = new mysqli("localhost", "root", "", "alumni_tracer", 3307); 

if ($conn->connect_error) {
    echo json_encode(["error" => "Connection failed"]);
    exit;
}

// 1. Summary Cards
// Only count alumni who are NOT deleted
$totalAlumni = $conn->query("SELECT COUNT(*) as c FROM users WHERE role='alumni' AND is_deleted = 0")->fetch_assoc()['c'] ?? 0;
$pendingUsers = $conn->query("SELECT COUNT(*) as c FROM users WHERE status='pending'")->fetch_assoc()['c'] ?? 0;
$tracerSubmissions = $conn->query("SELECT COUNT(*) as c FROM tracer_responses")->fetch_assoc()['c'] ?? 0;
$employedCount = $conn->query("SELECT COUNT(*) as c FROM tracer_responses WHERE employment_status='Employed'")->fetch_assoc()['c'] ?? 0;
$rate = $tracerSubmissions > 0 ? round(($employedCount / $tracerSubmissions) * 100) : 0;

// 2. Bar Chart
$batchQuery = "SELECT year_graduated, 
                ROUND((COUNT(CASE WHEN employment_status = 'Employed' THEN 1 END) / COUNT(*)) * 100) as rate 
                FROM tracer_responses 
                GROUP BY year_graduated 
                ORDER BY year_graduated DESC LIMIT 5";
$batchResult = $conn->query($batchQuery);
$batchData = [];
if ($batchResult) {
    while($row = $batchResult->fetch_assoc()) {
        $batchData[] = ["year" => $row['year_graduated'], "rate" => (int)$row['rate']];
    }
}

// 3. Pie Chart
$industryQuery = "SELECT sector, COUNT(*) as count FROM tracer_responses GROUP BY sector";
$industryResult = $conn->query($industryQuery);
$industryData = [];
if ($industryResult) {
    while($row = $industryResult->fetch_assoc()) {
       $industryData[] = ["industry" => $row['sector'] ?: "Other", "value" => (int)$row['count']];
    }
}

// 4. Recent Activity
$activityQuery = "SELECT full_name, submitted_at FROM tracer_responses ORDER BY submitted_at DESC LIMIT 5";
$activityResult = $conn->query($activityQuery);
$recentActivity = [];
if ($activityResult) {
    while($row = $activityResult->fetch_assoc()) {
        $recentActivity[] = [
            "title" => $row['full_name'], 
            "time" => $row['submitted_at'],
            "type" => "Tracer"           
        ];
    }
}

// 5. ✅ FIXED: Latest Registrations (Alumni Only + Email + Year)
// Use 'role' instead of 'course' since 'course' does not exist in your DB
$regQuery = "SELECT name, role, status, email, year_graduated 
             FROM users 
             WHERE role = 'alumni' 
             ORDER BY id DESC LIMIT 5"; 

$regResult = $conn->query($regQuery);
$latestUsersList = [];

if ($regResult) {
    while($row = $regResult->fetch_assoc()) {
        $latestUsersList[] = [
            "name" => $row['name'] ?? 'Unknown',
            "status" => $row['status'] ?? 'Pending',
            "email" => (!empty($row['email'])) ? $row['email'] : 'No Email',
            // Map the database 'role' to the 'course' key for your Flutter UI
            "course" => $row['role'] ?? 'Alumni', 
            "year" => $row['year_graduated'] ?? 'N/A' 
        ];
    }
}

echo json_encode([
    "summary" => [
        "total_alumni" => (int)$totalAlumni,
        "pending_users" => (int)$pendingUsers,
        "tracer_submissions" => (int)$tracerSubmissions,
        "employment_rate" => (int)$rate
    ],
    "chart_data" => $batchData,
    "industries" => $industryData,
    "recent_activity" => $recentActivity,
    "latest_users" => $latestUsersList
]);

$conn->close();
?>