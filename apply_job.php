<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();
include '../db_connect.php';

if (!isset($_SESSION['user_id'])) {
    die("Not logged in");
}

$seeker_id = intval($_SESSION['user_id']);
$job_id = isset($_GET['job_id']) ? intval($_GET['job_id']) : 0;
$resume_id = isset($_GET['resume_id']) ? intval($_GET['resume_id']) : 0;

if ($job_id === 0 || $resume_id === 0) {
    die("Invalid job or resume ID.");
}

// ✅ Fetch the resume path for this seeker
$resQuery = $conn->prepare("SELECT resume_path FROM resumes WHERE id = ?");
$resQuery->bind_param("i", $resume_id);
$resQuery->execute();
$resQuery->bind_result($resume_path);
$resQuery->fetch();
$resQuery->close();

if (empty($resume_path)) {
    die("Resume not found.");
}
$stmt = $conn->prepare("SELECT provider_id FROM jobs WHERE id = ?");
$stmt->bind_param("i", $job_id);
$stmt->execute();
$stmt->bind_result($job_provider_id);
$stmt->fetch();
$stmt->close();

$stmt = $conn->prepare("INSERT INTO notifications(user_id, message) VALUES (?, ?)");
$msg = "New applicant applied for your job";
$stmt->bind_param("is", $job_provider_id, $msg);
$stmt->execute();
// ✅ Check if already applied
$check = $conn->prepare("SELECT id FROM applications WHERE job_id = ? AND user_id = ?");
$check->bind_param("ii", $job_id, $seeker_id);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    echo "<script>alert('You have already applied for this job.'); window.location.href='view_jobs.php';</script>";
    exit;
}
$check->close();

// ✅ Insert new application
$stmt = $conn->prepare("INSERT INTO applications (job_id, user_id, resume_path) VALUES (?, ?, ?)");
$stmt->bind_param("iis", $job_id, $seeker_id, $resume_path);
$conn->query("INSERT INTO notifications(user_id,message) 
VALUES ($job_provider_id,'New applicant applied')");
if ($stmt->execute()) {
    echo "<script>alert('Application submitted successfully!'); window.location.href='view_jobs.php';</script>";
} else {
    echo "<script>alert('Failed to submit application. Try again.'); window.location.href='view_jobs.php';</script>";
}
$stmt->close();
$conn->close();

// 🔔 Notify recruiter

// get recruiter id
$stmt = $conn->prepare("SELECT provider_id FROM jobs WHERE id = ?");
$stmt->bind_param("i", $job_id);
$stmt->execute();
$stmt->bind_result($provider_id);
$stmt->fetch();
$stmt->close();

// insert notification
$msg = "New applicant applied for your job";

$stmt = $conn->prepare("INSERT INTO notifications(user_id, message) VALUES (?, ?)");
$stmt->bind_param("is", $provider_id, $msg);
$stmt->execute();
?>
