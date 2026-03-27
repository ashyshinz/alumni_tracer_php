<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    exit(0);
}

$host = "localhost";
$user = "root";
$pass = "";
$db   = "alumni_tracer";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    echo json_encode(["status"=>"error","message"=>"Database connection failed"]);
    exit;
}

$raw = file_get_contents("php://input");

$data = json_decode($raw, true);

if (!$data) {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid JSON input",
        "raw" => $raw
    ]);
    exit;
}

/* ===============================
   INSERT MAIN DATA
================================ */

$sql = "INSERT INTO bsit_tracer (
name, age, sex, civil_status, address, contact,
year_graduated, honors, pre_graduation_experience, study_mode,
employment_status, unemployment_reason,
time_first_job, first_job_related,
employment_type, job_title, company, sector, country, income,
job_related, not_related_reason,
current_job_duration, promoted, want_more_hours, more_hours_reason,
classification, job_satisfaction,
further_study, study_program, study_institution, study_type, study_related,
licensure_taken, licensure_result, cpd_attended,
peo1, peo2, peo3,
curriculum, faculty, practicum, resources, guidance, career_services, admin_services, overall_satisfaction,
recommendation, institution_reputation, alumni_participation,
feedback_competencies, feedback_instruction, feedback_career,
consent_agreed, date_submitted
) VALUES (
?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?
)";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    echo json_encode(["status"=>"error","message"=>$conn->error]);
    exit;
}

/* ===============================
   SAFE TYPE HANDLING
================================ */

$stmt->bind_param(
"ssssssssssssssssssssssssssssssdddddddddddsssssss",
$data['name'],
$data['age'],
$data['sex'],
$data['civil_status'],
$data['address'],
$data['contact'],
$data['year_graduated'],
$data['honors'],
$data['pre_graduation_experience'],
$data['study_mode'],

$data['employment_status'],
$data['unemployment_reason'],
$data['time_first_job'],
$data['first_job_related'],
$data['employment_type'],
$data['job_title'],
$data['company'],
$data['sector'],
$data['country'],
$data['income'],
$data['job_related'],
$data['not_related_reason'],
$data['current_job_duration'],
$data['promoted'],
$data['want_more_hours'],
$data['more_hours_reason'],
$data['classification'],

(float)$data['job_satisfaction'],
$data['further_study'],
$data['study_program'],
$data['study_institution'],
$data['study_type'],
$data['study_related'],
$data['licensure_taken'],
$data['licensure_result'],
$data['cpd_attended'],

(float)$data['peo1'],
(float)$data['peo2'],
(float)$data['peo3'],
(float)$data['curriculum'],
(float)$data['faculty'],
(float)$data['practicum'],
(float)$data['resources'],
(float)$data['guidance'],
(float)$data['career_services'],
(float)$data['admin_services'],
(float)$data['overall_satisfaction'],

(float)$data['recommendation'],
$data['institution_reputation'],
$data['alumni_participation'],

$data['feedback_competencies'],
$data['feedback_instruction'],
$data['feedback_career'],
$data['consent_agreed'],
$data['date_submitted']
);

if (!$stmt->execute()) {
    echo json_encode(["status"=>"error","message"=>$stmt->error]);
    exit;
}

$tracer_id = $conn->insert_id;

/* ===============================
   INSERT SKILLS
================================ */

if (!empty($data['skills']) && is_array($data['skills'])) {

    $skill_stmt = $conn->prepare(
        "INSERT INTO bsit_skills (tracer_id, skill_name) VALUES (?,?)"
    );

    foreach ($data['skills'] as $skill) {
        $skill_stmt->bind_param("is", $tracer_id, $skill);
        $skill_stmt->execute();
    }
}

/* ===============================
   SUCCESS RESPONSE
================================ */

echo json_encode([
    "status" => "success",
    "message" => "Tracer submitted successfully",
    "tracer_id" => $tracer_id
]);

$conn->close();
?>