<?php
include 'db_connect.php';
include 'ats_score_function.php';
header('Content-Type: application/json; charset=utf-8');

ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();

// Get provider_id from session
$provider_id = isset($_SESSION['provider_id']) ? intval($_SESSION['provider_id']) : 0;

if ($provider_id === 0) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'You are not logged in as a provider.']);
    exit;
}

// ✅ Check approval status
// ✅ Check approval status
$approvalCheck = $conn->prepare("SELECT approval_status FROM provider_details WHERE id = ?");
$approvalCheck->bind_param("i", $provider_id);
$approvalCheck->execute();
$approvalRes = $approvalCheck->get_result();

if($approvalRes->num_rows === 0){
    http_response_code(403);
    echo json_encode([
        'success' => false,
        'message' => 'Provider not found.'
    ]);
    exit;
}

$row = $approvalRes->fetch_assoc();
if(intval($row['approval_status']) !== 1){
    http_response_code(403); // Forbidden
    echo json_encode([
        'success' => false,
        'message' => 'Admin has not approved your request.'
    ]);
    exit;
}


// Fetch POST inputs
$title = isset($_POST['title']) ? trim($_POST['title']) : '';
$description = isset($_POST['description']) ? trim($_POST['description']) : '';
$skills = isset($_POST['skills']) ? trim($_POST['skills']) : '';
$eligibility = isset($_POST['eligibility']) ? trim($_POST['eligibility']) : '';
$experience = isset($_POST['experience']) ? trim($_POST['experience']) : '';
$salary = isset($_POST['salary']) ? trim($_POST['salary']) : '';
$required_ats = isset($_POST['required_ats']) ? intval($_POST['required_ats']) : 0;

// Validate required fields
if ($title === '' || $skills === '') {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Missing required fields.'
    ]);
    exit;
}

// Insert job with provider_id
$stmt = $conn->prepare("INSERT INTO jobs (provider_id, title, description, skills, eligibility, experience, salary, required_ats) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param('issssssi', $provider_id, $title, $description, $skills, $eligibility, $experience, $salary, $required_ats);
$stmt->execute();

$job_id = $stmt->insert_id;
$stmt->close();

// ATS calculation for all resumes
$resumeQuery = "SELECT id, resume_path FROM resumes";
$resumeResult = $conn->query($resumeQuery);
if ($resumeResult && $resumeResult->num_rows > 0) {
    $insStmt = $conn->prepare("INSERT INTO seeker_job_match (seeker_id, job_id, ats_score, matched_keywords) VALUES (?, ?, ?, ?)");
    while ($resume = $resumeResult->fetch_assoc()) {
        $userId = intval($resume['id']); 
        $resumePath = $resume['resume_path'];
        $resumeText = file_exists($resumePath) ? file_get_contents($resumePath) : '';
        $jobData = ['skills'=>$skills, 'description'=>$description];
        $scoreData = calculateATS($resumeText, $jobData);
		$score = $scoreData['score'];
		$matched = implode(",", $scoreData['matched']); 
        $insStmt->bind_param('iids', $userId, $job_id, $score, $matched);
        $insStmt->execute();
    }
    $insStmt->close();
}

echo json_encode([
    'success' => true,
    'message' => 'Job posted and ATS scores computed successfully.',
    'job_id' => $job_id,
    'redirect' => 'recruiter-dashboard.php'
]);

$conn->close();
?>
