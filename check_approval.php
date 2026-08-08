<?php
session_start();
include 'db_connect.php'; // make sure this connects to your database

header('Content-Type: application/json');

if (!isset($_SESSION['provider_id'])) {
    echo json_encode(["status" => "error", "message" => "Not logged in"]);
    exit;
}

$provider_id = intval($_SESSION['provider_id']);

// Fetch approval status
$sql = "SELECT approval_status FROM provider_details WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $provider_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    if ($row['approval_status'] == 1) {
        echo json_encode(["status" => "approved"]);
    } else {
        echo json_encode(["status" => "not_approved"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Provider not found"]);
}

$stmt->close();
$conn->close();
?>
