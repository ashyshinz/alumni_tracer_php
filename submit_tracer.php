<?php
require_once "db.php";
header("Content-Type: application/json");


// READ RAW BODY
$rawData = file_get_contents("php://input");

// DEBUG (optional)
// file_put_contents("debug.txt", $rawData);

$input = json_decode($rawData, true);

if (!is_array($input)) {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid JSON data",
        "received" => $rawData
    ]);
    exit;
}
// GET USER ID FROM FLUTTER
$user_id = $input['user_id'] ?? null;

if (!$user_id) {
    echo json_encode([
        "status" => "error",
        "message" => "Missing user_id"
    ]);
    exit;
}

// GET USER INFO FROM USERS TABLE
$stmt = $conn->prepare("SELECT name, program, year_graduated FROM users WHERE id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    echo json_encode([
        "status" => "error",
        "message" => "User not found"
    ]);
    exit;
}

// PREVENT DOUBLE SUBMISSION
$stmt = $conn->prepare("SELECT id FROM tracer_responses WHERE user_id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$check = $stmt->get_result();

if ($check->num_rows > 0) {
    echo json_encode([
        "status" => "error",
        "message" => "You already submitted the tracer form."
    ]);
    exit;
}

// AUTO USER DATA
$name = $user['name'];
$program = $user['program'];
$year_graduated = $user['year_graduated'];
$batch = $year_graduated;

// PERSONAL
$sex = $input['sex'] ?? null;
$age = $input['age'] ?? null;
$civil_status = $input['civil_status'] ?? null;
$address = $input['address'] ?? null;
$contact = $input['contact'] ?? null;
$honors_awards = $input['honors'] ?? null;
$pre_grad_exp = $input['preGrad'] ?? null;
$study_mode = $input['studyMode'] ?? null;

// EMPLOYMENT
$employment_status = $input['employment'] ?? null;
$unemployed_reason = $input['unemploymentReason'] ?? null;
$time_to_first_job = $input['firstJob'] ?? null;
$first_job_related = $input['firstRelated'] ?? null;
$job_type = $input['empType'] ?? null;
$job_title = $input['jobTitle'] ?? "N/A";
$employer = $input['company'] ?? "N/A";
$sector = $input['sector'] ?? null;
$country = $input['country'] ?? null;
$monthly_income = $input['income'] ?? "None";
$related_job = $input['jobRelated'] ?? null;
$underutilized_reason = $input['notRelatedReason'] ?? null;
$employment_classification = $input['classification'] ?? null;

// PEO SCORES
$peos = [];
for ($i = 1; $i <= 11; $i++) {
    $peos[$i] = $input["peo$i"] ?? null;
}

// SATISFACTION
$satisfactions = [];
for ($i = 1; $i <= 8; $i++) {
    $satisfactions[$i] = $input["satisfaction$i"] ?? null;
}

// IMAGE / REPUTATION
$recommendation = $input['recommendation'] ?? null;
$reputation = $input['reputation'] ?? null;
$alumni_participation = $input['alumni'] ?? null;

// FEEDBACK
$feedback_1 = $input['feedback1'] ?? "";
$feedback_2 = $input['feedback2'] ?? "";
$feedback_3 = $input['feedback3'] ?? "";

// CONSENT
$is_agreed = isset($input['isAgreed']) ? 1 : 0;
$signature = $input['signature'] ?? null;
$date_submitted = date("Y-m-d");

// INSERT DATA
// Count the question marks: there should be exactly 54.
$stmt = $conn->prepare("
INSERT INTO tracer_responses (
    user_id, program, batch, name, sex, age, civil_status, address, contact, year_graduated,
    honors_awards, pre_grad_exp, study_mode, employment_status, unemployed_reason,
    time_to_first_job, first_job_related, job_type, job_title, employer, sector, country,
    monthly_income, related_job, underutilized_reason, employment_classification,
    peo_1, peo_2, peo_3, peo_4, peo_5, peo_6, peo_7, peo_8, peo_9, peo_10, peo_11,
    satisfaction_1, satisfaction_2, satisfaction_3, satisfaction_4, satisfaction_5,
    satisfaction_6, satisfaction_7, satisfaction_8,
    recommendation, reputation, alumni_participation,
    feedback_1, feedback_2, feedback_3,
    is_agreed, signature, date_submitted
)
VALUES (
    ?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?
)
");

// There are 54 variables here. 
// Types: i (integer), s (string). 
// The string below has 54 characters.
$types = "issssisiss" . "ssssssssss" . "ssssiiiiii" . "iiiiiissss" . "sssissis"; 
// Note: Adjusted the types to better match your specific INT vs VARCHAR columns.
$skills_array = $input['skills'] ?? [];
$skills_used = is_array($skills_array) ? implode(", ", $skills_array) : "None";


$stmt->bind_param(
    "issssisississsssssssssssssssssssssssssssssssssssssisss", // Exactly 54 characters
    $user_id, $program, $batch, $name, $sex, $age, $civil_status, $address, $contact, $year_graduated,
    $honors_awards, $pre_grad_exp, $study_mode, $employment_status, $unemployed_reason,
    $time_to_first_job, $first_job_related, $job_type, $job_title, $employer, $sector, $country,
    $monthly_income, $related_job, $underutilized_reason, $employment_classification,
    $peos[1], $peos[2], $peos[3], $peos[4], $peos[5], $peos[6], $peos[7], $peos[8], $peos[9], $peos[10], $peos[11],
    $satisfactions[1], $satisfactions[2], $satisfactions[3], $satisfactions[4], $satisfactions[5],
    $satisfactions[6], $satisfactions[7], $satisfactions[8],
    $recommendation, $reputation, $alumni_participation,
    $feedback_1, $feedback_2, $feedback_3,
    $is_agreed, $signature, $date_submitted
);
if ($stmt->execute()) {
    echo json_encode([
        "status" => "success",
        "message" => "Tracer form submitted successfully!"
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => $stmt->error
    ]);
}
?>