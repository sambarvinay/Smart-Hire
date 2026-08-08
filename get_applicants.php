<?php
session_start();
header('Content-Type: application/json');
include 'db_connect.php';

if (!isset($_SESSION['provider_id'])) {
    echo json_encode(["status" => "error", "message" => "Not logged in"]);
    exit;
}

$provider_id = intval($_SESSION['provider_id']);

$sql = "
SELECT a.id AS application_id, j.title AS job_title, u.userName AS applicant_name, 
       u.email, a.applied_at, a.resume_path
FROM applications a
JOIN jobs j ON a.job_id = j.id
JOIN user_details u ON a.user_id = u.id
WHERE j.provider_id = ?
ORDER BY a.applied_at DESC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $provider_id);
$stmt->execute();
$result = $stmt->get_result();

$applicants = [];
while ($row = $result->fetch_assoc()) {
    $applicants[] = $row;
}

if (count($applicants) > 0) {
    echo json_encode(["status" => "success", "applicants" => $applicants]);
} else {
    echo json_encode(["status" => "error", "message" => "No applicants found"]);
}

$stmt->close();
$conn->close();
?>
