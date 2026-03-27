<?php
header("Content-Type: application/json");
include "db.php";

if (!isset($_GET['alumni_id'])) {
    echo json_encode(["submitted" => false]);
    exit;
}

$alumni_id = intval($_GET['alumni_id']);

// Check if alumni already submitted tracer
$sql = "SELECT COUNT(*) as count FROM tracer_responses WHERE alumni_id = ?";
$stmt = $conn->prepare($sql);

$stmt->bind_param("i", $alumni_id);
$stmt->execute();

$result = $stmt->get_result();
$row = $result->fetch_assoc();

if ($row['count'] > 0) {
    echo json_encode(["submitted" => true]);
} else {
    echo json_encode(["submitted" => false]);
}

$conn->close();
?>