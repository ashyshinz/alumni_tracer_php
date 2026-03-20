<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

// Adjust port 3307/3306 as needed for your specific XAMPP setup
$conn = new mysqli("localhost", "root", "", "alumni_tracer", 3307);

if ($conn->connect_error) {
    die(json_encode(["error" => "Connection failed: " . $conn->connect_error]));
}

/**
 * 💡 STRATEGY: 
 * We use 'title' as the main name shown in the UI.
 * We use 'type' to determine the icon in Flutter.
 */
$sql = "
    /* 1. Tracer Submissions - Shows Alumni Name */
    (SELECT 
        'Tracer' as type, 
        full_name as title, 
        submitted_at as time 
     FROM tracer_responses)
    
    UNION ALL

    /* 2. Announcements - Shows who posted it (or a generic 'Admin') */
    (SELECT 
        'Announcement' as type, 
        'System Announcement' as title, 
        created_at as time 
     FROM announcements)

    UNION ALL

    /* 3. Verifications - Shows the name of the verified user */
    (SELECT 
        'Verification' as type, 
        name as title, 
        updated_at as time 
     FROM users 
     WHERE status='Verified')

    ORDER BY time DESC";

$result = $conn->query($sql);
$activities = [];

if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $activities[] = $row;
    }
}

echo json_encode($activities);
$conn->close();
?>