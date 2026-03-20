<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
include "db.php";

// Removed 'year' because it doesn't exist in your table yet
$sql = "SELECT id, name, email, program, year_graduated FROM users WHERE status='pending'";
$result = mysqli_query($conn, $sql);

$users = [];
while ($row = mysqli_fetch_assoc($result)) {
    $users[] = $row;
}

echo json_encode($users);
?>