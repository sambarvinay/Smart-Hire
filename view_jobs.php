<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();
include '../db_connect.php';

if (!isset($_SESSION['user_id'])) {
    die("No jobs matched");
}

$seeker_id = intval($_SESSION['user_id']);

// ✅ Get the latest resume for this seeker
$resRow = $conn->query("SELECT id FROM resumes WHERE id = $seeker_id ORDER BY created_at DESC LIMIT 1")->fetch_assoc();
if (!$resRow) {
    echo "<p style='color:red; text-align:center;'>No resume found. Please upload your resume first.</p>";
    exit;
}

$resume_id = intval($resRow['id']);

// ✅ Fetch matching jobs based on ATS score
$sql = "
SELECT j.*, sjm.ats_score, sjm.seeker_id
FROM seeker_job_match sjm
JOIN jobs j ON j.id = sjm.job_id
WHERE sjm.seeker_id = $seeker_id
  AND sjm.ats_score >= COALESCE(j.required_ats, 0)
ORDER BY sjm.ats_score DESC
";

$result = $conn->query($sql);

if (!$result) {
    die("DB error: " . $conn->error);
}

// ✅ If no matching jobs found
if ($result->num_rows === 0) {
    echo "<h3 style='text-align:center; color:#555; margin-top:40px;'>No jobs Matched</h3>";
    exit;
}

// ✅ Display matched jobs
while ($job = $result->fetch_assoc()) {
    echo "<div class='job-card' style='border:1px solid #ccc; border-radius:8px; padding:15px; margin:10px auto; width:80%; background:#fafafa;'>";
    echo "<h3>" . htmlspecialchars($job['title']) . 
         " <small style='color:green;'>(" . intval($job['ats_score']) . "% match)</small></h3>";
    echo "<p>" . nl2br(htmlspecialchars($job['description'])) . "</p>";
    if (!empty($job['matched_keywords'])) {
        echo "<p><strong>Matched keywords:</strong> " . htmlspecialchars($job['matched_keywords']) . "</p>";
    }
   echo "<a href='apply_job.php?job_id=" . intval($job['id']) . "&resume_id=" . intval($resume_id) . "' 
      onclick=\"return confirm('Are you sure you want to apply for this job?');\"
      style='display:inline-block; padding:8px 12px; background:#007bff; color:#fff; border-radius:5px; text-decoration:none;'>Apply</a>";

    echo "</div>";
}
?>
