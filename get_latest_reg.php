<?php
include 'db.php';
header('Content-Type: application/json');

// Pull the extra columns and filter for alumni
$sql = "SELECT name, role, status, email, year_graduated 
        FROM users 
        WHERE role = 'alumni' 
        ORDER BY id DESC"; // No LIMIT here so it shows everyone

$result = $conn->query($sql);
$users = [];

if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $users[] = [
            "name" => $row['name'] ?? 'Unknown',
            "status" => $row['status'] ?? 'Pending',
            "email" => $row['email'] ?? 'No Email',
            "course" => $row['role'] ?? 'N/A', 
            "year" => $row['year_graduated'] ?? 'N/A'
        ];
    }
}

echo json_encode($users);
?>