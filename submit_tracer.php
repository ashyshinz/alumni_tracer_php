<?php
/**
 * UPDATED TRACER FORM SUBMISSION
 */

// 1. SILENCE HTML ERRORS (This stops the "Unexpected token <" error)
error_reporting(0); 
ini_set('display_errors', 0);

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

$host = "localhost";
$user = "root";
$pass = "";
$db   = "alumni_tracer"; 
$port = 3307; // Ensure this is correct for your XAMPP/MySQL

$conn = new mysqli($host, $user, $pass, $db, $port);

if ($conn->connect_error) {
    echo json_encode(["success" => false, "message" => "DB Connection failed"]);
    exit();
}

try {
    $json = file_get_contents('php://input');
    $data = json_decode($json, true);

    if (empty($data)) {
        throw new Exception("No data received.");
    }

    // Capture fields
    $alumni_id          = intval($data['alumni_id'] ?? 0);
    $full_name          = $data['full_name'] ?? ''; 
    $sex                = $data['sex'] ?? '';
    $age                = intval($data['age'] ?? 0);
    $civil_status       = $data['civil_status'] ?? '';
    $address            = $data['address'] ?? '';
    $contact_number        = $data['contact_number'] ?? ''; 
    $year_graduated     = $data['year_graduated'] ?? '';
    $honors             = $data['honors'] ?? '';
    $pre_grad_exp       = $data['pre_grad_experience'] ?? '';
    $study_mode         = $data['study_mode'] ?? '';
    $emp_status         = $data['employment_status'] ?? '';
    $unemp_reason       = $data['unemployment_reason'] ?? '';
    $first_job_timing   = $data['first_job_timing'] ?? '';
    $first_job_related  = $data['first_job_related'] ?? '';
    $emp_type           = $data['employment_type'] ?? '';
    $job_title          = $data['job_title'] ?? '';
    $company_name       = $data['company_name'] ?? '';
    $sector             = $data['sector'] ?? '';
    $country            = $data['country'] ?? '';
    $income_range       = $data['income_range'] ?? '';
    $job_related        = $data['job_related'] ?? '';
    $not_related_reason = $data['not_related_reason'] ?? '';
    $job_duration       = $data['job_duration'] ?? '';
    $promotion          = $data['promotion'] ?? '';
    $want_more_hours    = $data['want_more_hours'] ?? '';
    $more_hours_reason  = $data['more_hours_reason'] ?? '';
    $class              = $data['classification'] ?? '';
    $satisfaction       = intval($data['satisfaction'] ?? 3);

    // SQL - Verify your table name here!
    $sql = "INSERT INTO tracer_responses 
            (alumni_id, full_name, sex, age, civil_status, address, contact_number, 
             year_graduated, honors, pre_grad_experience, study_mode, employment_status, 
             unemployment_reason, first_job_timing, first_job_related, employment_type, 
             job_title, company_name, sector, country, income_range, job_related, 
             not_related_reason, job_duration, promotion, want_more_hours, 
             more_hours_reason, classification, satisfaction) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    if (!$stmt) { throw new Exception("Prepare Error: " . $conn->error); }

    // FIXED: Corrected type string (exactly 29 characters to match 29 columns)
    // i = int (3 total), s = string (26 total)
    $types = "ississssssssssssssssssssssssi"; 
    
    $stmt->bind_param($types, 
        $alumni_id, $full_name, $sex, $age, $civil_status, $address, $contact_number,
        $year_graduated, $honors, $pre_grad_exp, $study_mode, $emp_status,
        $unemp_reason, $first_job_timing, $first_job_related, $emp_type,
        $job_title, $company_name, $sector, $country, $income_range, $job_related,
        $not_related_reason, $job_duration, $promotion, $want_more_hours,
        $more_hours_reason, $class, $satisfaction
    );

    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "Success!"]);
    } else {
        throw new Exception("Execute Error: " . $stmt->error);
    }

} catch (Exception $e) {
    echo json_encode(["success" => false, "message" => $e->getMessage()]);
} finally {
    if(isset($stmt)) $stmt->close();
    $conn->close();
}
?>