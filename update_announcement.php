<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') exit(0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id    = $_POST['id'] ?? "";
    $title = $_POST['title'] ?? "";
    $desc  = $_POST['description'] ?? ""; 
    $cat   = $_POST['category'] ?? "";

    if (!empty($id) && !empty($title)) {
        $sql = "UPDATE announcements 
                SET title = ?, description = ?, category = ?
                WHERE id = ?";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssi", $title, $desc, $cat, $id);

        if ($stmt->execute()) {
            echo json_encode(["status" => "success", "message" => "Announcement updated successfully"]);
        } else {
            echo json_encode(["status" => "error", "message" => $stmt->error]);
        }
        $stmt->close();
    } else {
        echo json_encode(["status" => "error", "message" => "ID and Title are required"]);
    }
}

$conn->close();
?>