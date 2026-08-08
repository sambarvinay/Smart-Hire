<?php
include 'db_connect.php';
include 'ats_calculator.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

// ✅ Step 1: Check if template is selected
if (!isset($_SESSION['template'])) {
    header("Location: select_template.php");
    exit;
}
//if (!isset($_SESSION['user_id'])) {
//    die("User ID session not set. Please login again.");
//}
$template = $_SESSION['template'];
$template_path = "templates/$template.html";

// ✅ Step 2: Check if template exists
if (!file_exists($template_path)) {
    die("Template not found at: $template_path");
}

// ✅ Step 3: Load and replace placeholders
$html = file_get_contents($template_path);
foreach ($_POST as $key => $value) {
    $safeValue = nl2br(htmlspecialchars($value));
    $html = str_replace('{{' . $key . '}}', $safeValue, $html);
}

// ✅ Step 4: Ensure uploads folder exists
if (!is_dir("uploads/resumes")) {
    mkdir("uploads/resumes", 0777, true);
}

// ✅ Step 5: Save generated file
$namePart = isset($_POST['name']) ? strtolower(str_replace(' ', '_', $_POST['name'])) : 'resume';
$file_name = $namePart . "_" . time() . ".html";
$output_path = "uploads/resumes/" . $file_name;
file_put_contents($output_path, $html);

// ✅ Step 6: Prepare data for DB
$user_id = $_SESSION['user_id']; // make sure you store user ID on login
$sql = "SELECT userName, email FROM user_details WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($candidate_name, $email);
$stmt->fetch();
$stmt->close();

// If for some reason values are null, set fallback
$candidate_name = $candidate_name ?? 'Unknown';
$email = $email ?? 'Not Provided';
// ✅ Step 7: Save record to DB
$sql = "INSERT INTO resumes (id, candidate_name, email, template_name, resume_path)
        VALUES (?, ?,  ?, ?, ?)
        ON DUPLICATE KEY UPDATE
            candidate_name = VALUES(candidate_name),
            email = VALUES(email),
            template_name = VALUES(template_name),
            resume_path = VALUES(resume_path)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("issss", $user_id, $candidate_name, $email, $template, $output_path);
$stmt->execute();
$stmt->close();
// ✅ Step 8: Run ATS scoring for all jobs
// make sure this file defines calculateATS($resumeText, $jobDescription)
// Fetch all jobs
$jobsResult = $conn->query("SELECT id, description, required_ats FROM jobs");
if ($jobsResult && $jobsResult->num_rows > 0) {
    // Read resume text safely
    $resumeText = '';
    if (file_exists($output_path)) {
        $resumeText = file_get_contents($output_path);
    }

    // Prepare insert/update query
    $insertMatch = $conn->prepare("
        INSERT INTO seeker_job_match (seeker_id, job_id, ats_score, matched_keywords)
		VALUES (?, ?, ?, ?)
		ON DUPLICATE KEY UPDATE 
		ats_score = VALUES(ats_score),
		matched_keywords = VALUES(matched_keywords)
    ");

    while ($job = $jobsResult->fetch_assoc()) {
        $jobId = intval($job['id']);
        $jobDescription = $job['description'] ?? '';

        // Calculate ATS
        $scoreData = calculateATS($resumeText, $job);
        $score = $scoreData['score'];
        $matched = implode(",", $scoreData['matched']);

        // Insert/update match score
        $insertMatch->bind_param('iids', $user_id, $jobId, $score, $matched);
        $insertMatch->execute();
    }

    $insertMatch->close();
}


$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Resume Generated</title>
  <style>
    body { font-family: Arial, sans-serif; text-align: center; padding: 50px; background: #f9f9f9; }
    iframe { border: 1px solid #ccc; width: 60%; height: 1000px; border-radius: 8px; }
    a, button { display: inline-block; margin-top: 15px; padding: 10px 15px; background: #007bff; color: white; text-decoration: none; border-radius: 5px; border: none; cursor: pointer; }
    a:hover, button:hover { background: #0056b3; }
  </style>
</head>
<body>
  <h2>✅ Your Resume Has Been Generated & Saved to Database!</h2>
  <iframe src="<?= htmlspecialchars($output_path) ?>"></iframe><br>
  <button onclick="window.print()">🖨️ Print / Save as PDF</button>
</body>
</html>
