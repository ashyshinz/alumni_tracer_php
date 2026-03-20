<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include 'db.php';

$sql = "SELECT * FROM announcements WHERE is_deleted = 0 ORDER BY id DESC";
$result = $conn->query($sql);

$announcements = [];

if ($result) {
    while($row = $result->fetch_assoc()) {
        $announcements[] = [
            "id" => $row['id'],
            "title" => $row['title'] ?? "No Title",
            "description" => $row['content'] ?? "No Details",
            "category" => $row['category'] ?? "General",
            "created_at" => $row['created_at'] ?? "",
        ];
    }
    echo json_encode($announcements);
} else {
    echo json_encode(["status" => "error", "message" => $conn->error]);
}

$conn->close();
?>